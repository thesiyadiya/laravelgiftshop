<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // ૧. લિસ્ટ બતાવવા માટે
    public function index()
{
    // લોગિન થયેલા યુઝરની જ પ્રોડક્ટ્સ લાવવી અને 'product' રિલેશન લોડ કરવું
    $wishlistItems = Wishlist::where('user_id', auth()->id())
                             ->with('product')
                             ->get();

    return view('wishlist', compact('wishlistItems'));
}
public function getCount() {
    $count = auth()->check() ? \App\Models\Wishlist::where('user_id', auth()->id())->count() : 0;
    return response()->json(['count' => $count]);
}

    // ૨. એડ કે રીમુવ કરવા માટે (Toggle)
    public function toggle(Request $request) {
        $user_id = auth()->id();
        $product_id = $request->product_id;
    
        $exists = Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->first();
    
        if ($exists) {
            $exists->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Wishlist::create([
                'user_id' => $user_id,
                'product_id' => $product_id
            ]);
            return response()->json(['status' => 'added']);
        }
    }
    // WishlistController.php માં છેલ્લે ઉમેરો
public function destroy($id)
{
    $wishlistItem = Wishlist::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
    $wishlistItem->delete();

    return redirect()->back()->with('success', 'Product removed from wishlist!');
}

public function clear()
{
    // લોગીન થયેલ યુઝરની બધી જ વિશલિસ્ટ આઈટમ્સ ડિલીટ કરો
    \App\Models\Wishlist::where('user_id', auth()->id())->delete();

    return redirect()->back()->with('success', 'Wishlist cleared successfully!');
}
}