<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // ૧. કાર્ટ પેજ બતાવવા માટે
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cartItems = Cart::where('user_id', auth()->id())
                    ->with('product')
                    ->get();

        return view('cart', compact('cartItems'));
    }

    // ૨. નેવબારમાં કાઉન્ટ બતાવવા માટે
    public function getCount()
    {
        $count = auth()->check() ? Cart::where('user_id', auth()->id())->count() : 0;
        return response()->json(['count' => $count]);
    }

    // ૩. પ્રોડક્ટ કાર્ટમાં એડ કરવા માટે (Gifts Page થી)
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Login required'], 401);
        }
    
        $product = Product::find($request->product_id);
    
        if (!$product) {
            return response()->json(['success' => false, 'error' => 'Product not found!'], 404);
        }
    
        // ૧. સ્ટોક ચેક કરો
        if ($product->stock <= 0) {
            return response()->json(['success' => false, 'error' => 'Sorry, this item is Out of Stock!'], 400);
        }
    
        // ૨. પહેલા ચેક કરો કે આ પ્રોડક્ટ કાર્ટમાં છે કે નહીં
        $cartItem = Cart::where('user_id', auth()->id())
                        ->where('product_id', $request->product_id)
                        ->first();
    
        $currentQtyInCart = $cartItem ? $cartItem->quantity : 0;
    
        // ૩. સ્ટોક લિમિટ ચેક કરો
        if (($currentQtyInCart + 1) > $product->stock) {
            return response()->json([
                'success' => false, 
                'error' => "Only $product->stock item(s) available. You already have $currentQtyInCart in your bag."
            ], 400);
        }
    
        // ૪. અગત્યનો ફેરફાર: DB::raw ના બદલે સીધી વેલ્યુ આપો
        if ($cartItem) {
            // જો પ્રોડક્ટ હોય તો તેની ક્વોન્ટિટીમાં ૧ ઉમેરો
            $cartItem->quantity = $currentQtyInCart + 1;
            $cartItem->save();
        } else {
            // જો નવી પ્રોડક્ટ હોય તો ૧ ક્વોન્ટિટી સાથે એડ કરો
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => 1
            ]);
        }
    
        return response()->json(['success' => true, 'message' => 'Product added to bag successfully!']);
    }

    // ૪. કાર્ટ પેજ પર ક્વોન્ટિટી વધારવા કે ઘટાડવા માટે (+/-)
    public function updateQuantity(Request $request, $id)
    {
        $cartItem = Cart::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
    
        if ($request->action === 'increase') {
            $cartItem->increment('quantity');
        } elseif ($request->action === 'decrease' && $cartItem->quantity > 1) {
            $cartItem->decrement('quantity');
        }
    
        return redirect()->back()->with('success', 'Quantity updated!');
    }

    // ૫. Cart માંથી Wishlist માં મોકલવા માટે
    public function moveToWishlist($id) 
    {
        $cartItem = Cart::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $cartItem->product_id
        ]);

        $cartItem->delete();
        return redirect()->back()->with('success', 'Product moved to Wishlist!');
    }

    // ૬. સિંગલ આઈટમ રીમુવ કરવા માટે
    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)->where('user_id', auth()->id())->first();
        if ($cartItem) { $cartItem->delete(); }
        return redirect()->back()->with('success', 'Item removed');
    }

    // ૭. આખું કાર્ટ ખાલી કરવા માટે
    public function clear()
    {
        Cart::where('user_id', auth()->id())->delete();
        return redirect()->back()->with('success', 'Cart cleared successfully!');
    }

    // ૮. ચેકઆઉટ પેજ
    public function checkout()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        return view('checkout', compact('cartItems'));
    }
    public function addToWishlist(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Login required'], 401);
        }
    
        $wishlist = \App\Models\Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id
        ]);
    
        return response()->json([
            'success' => true, 
            'message' => 'Added to wishlist successfully!'
        ]);
    }







}