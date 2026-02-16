<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem; // આ મોડલ બનાવવું પડશે
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'mobile' => 'required',
            'address' => 'required',
            'total_amount' => 'required',
        ]);
    
        DB::beginTransaction();
        try {
            // ૧. ઓર્ડર બનાવો
            $order = new Order();
            $order->user_id = Auth::id();
            $order->full_name = $request->full_name;
            $order->mobile = $request->mobile;
            $order->address = $request->address;
            $order->total_amount = $request->total_amount;
            $order->status = 'Pending';
            $order->save();
    
            // ૨. કાર્ટમાંથી ડેટા લાવો
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
    
            if ($cartItems->isEmpty()) {
                throw new \Exception("Cart is empty!");
            }
    
            // ૩. દરેક આઈટમને OrderItem ટેબલમાં સેવ કરો
         // OrderController.php ના store ફંક્શનમાં લૂપની અંદર આ રીતે લખો:
         foreach ($cartItems as $item) {
            // ૧. ફરીથી ચેક કરો કે ઓર્ડર વખતે સ્ટોક છે કે નહીં (સિક્યોરિટી માટે)
            if ($item->product->stock < $item->quantity) {
                throw new \Exception("Sorry, " . $item->product->name . " just went out of stock!");
            }
    
            // ૨. Order Item સેવ કરો
            \App\Models\OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
    
            // ૩. સ્ટોક ઘટાડો (Decrement) - આ લાઈન ડેટાબેઝમાં સ્ટોક ઓછો કરશે
            $item->product->decrement('stock', $item->quantity);
        }
    
        // ૪. કાર્ટ ખાલી કરો
        Cart::where('user_id', Auth::id())->delete();
    
        DB::commit();
        return response()->json(['success' => true, 'message' => 'Order Placed Successfully!']);
    
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
    
           
    }

    // યુઝર માટે ઓર્ડર લિસ્ટ બતાવવા માટે
    public function index()
{
    // with('items.product') લખવું જરૂરી છે જેથી પ્રોડક્ટના નામ મળે
    $orders = Order::with('items.product')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
    return view('orders', compact('orders'));
}
}