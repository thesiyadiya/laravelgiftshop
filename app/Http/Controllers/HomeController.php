<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        // બધી પ્રોડક્ટ્સ જે Available છે
        $allProducts = Product::where('status', 'Available')->get();
    
        // ૧. Trending Gifts માટે (તમારા ટેબલમાં 'type' કોલમમાં 'gift' લખેલું છે)
        $trendingGifts = Product::where('type', 'gift')
                                ->where('status', 'Available')
                                ->take(4)
                                ->get();
    
        // ૨. Best Sellers માટે (અત્યારે હું status 'Available' વાળી લઉં છું, તમે તમારી જરૂરત મુજબ શરત બદલી શકો)
        $bestSellers = Product::where('status', 'Available')
                          ->orderBy('id', 'desc') 
                          ->skip(4) // Trending માં આવી ગઈ હોય એના સિવાયની લેવા માટે
                          ->take(4)
                          ->get();

        // ૩. Hampers માટે (તમારા ટેબલમાં 'type' માં 'hamper' હોય તો તે ચેક કરી લેવું)
        $hampers = Product::where('type', 'hamper')
                      ->where('status', 'Available')
                      ->take(4)
                      ->get();
    
        return view('index', compact('trendingGifts', 'bestSellers', 'hampers'));
    }
}
