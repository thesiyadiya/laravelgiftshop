<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;   // User Model import karvu zaruri che
use App\Models\Order;  // Order Model import karvu (jo banavyu hoy to)
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard mate
    public function dashboard() {
        return view('admin.admin-dashboard');
    }

    // Users (Customers) manage karva mate
    public function manageUsers() {
        $users = User::all(); 
        return view('admin.users', compact('users'));
    }

    // Orders manage karva mate
   // AdminController.php માં manageOrders ફંક્શન આ રીતે હોવું જોઈએ:


// AdminController.php માં
public function store(Request $request) {
    // ૧. મુખ્ય ઓર્ડર સેવ કરો
    $order = new \App\Models\Order();
    $order->user_id = auth()->id();
    $order->full_name = $request->full_name;
    $order->mobile = $request->mobile;
    $order->address = $request->address;
    $order->total_amount = $request->total_amount;
    $order->status = 'Pending';
    $order->save();

    // ૨. કાર્ટમાંથી આઈટમ્સ મેળવો અને તેને OrderItem ટેબલમાં સેવ કરો
    $cartItems = \App\Models\Cart::where('user_id', auth()->id())->get();

    foreach ($cartItems as $item) {
        \App\Models\OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $item->product_id,
            'quantity'   => $item->quantity,
            'price'      => $item->product->price ?? 0, // ખાતરી કરો કે Product મોડલ સાથે સંબંધ છે
        ]);
    }

    // ૩. ઓર્ડર સેવ થયા પછી કાર્ટ ખાલી કરો
    \App\Models\Cart::where('user_id', auth()->id())->delete();

    return response()->json(['success' => true, 'message' => 'Order Placed!']);
}
public function userOrders() {
    // ફક્ત લોગિન યુઝરના જ ઓર્ડર લાવો
    $orders = \App\Models\Order::where('user_id', auth()->id())
                ->latest()
                ->get();

    return view('orders', compact('orders'));
}
public function updateStatus(Request $request, $id) {
    $order = Order::find($id);
    if($order) {
        $order->status = $request->status;
        $order->save();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false], 404);
}
public function manageOrders() {
    $orders = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->select('orders.*', 'users.name as user_name') 
        ->orderBy('orders.created_at', 'desc')
        ->get();

    return view('admin.admin-orders', compact('orders'));
}// આ ફંક્શન એડમિન કંટ્રોલરમાં ઉમેરો
public function getOrderItems($id) {
    $items = \App\Models\OrderItem::with('product')
                ->where('order_id', $id)
                ->get()
                ->map(function($item) {
                    return [
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name ?? 'Product Deleted',
                        'image' => ($item->product && $item->product->image) ? asset($item->product->image) : 'https://placehold.co/100x100?text=No+Image',
                        'quantity' => $item->quantity,
                        'price' => $item->price
                    ];
                });
    return response()->json($items);
}
public function destroy($id)
{
    try {
        $product = Product::findOrFail($id);

        // પ્રોડક્ટ સાથે જોડાયેલી કાર્ટ આઈટમ્સ અને ઓર્ડર આઈટમ્સ ચેક કરો
        // જો તમે ઈચ્છો કે પ્રોડક્ટ ડીલીટ થાય તો પહેલા તેની સાથે જોડાયેલ ડેટા હટાવવો પડે
        // અથવા તેને 'Soft Delete' કરી શકાય.
        
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            // અહીં $e->getMessage() લખવાથી ખબર પડશે કે અસલી એરર શું છે
            'message' => 'Error: ' . $e->getMessage() 
        ], 500);
    }
}
}