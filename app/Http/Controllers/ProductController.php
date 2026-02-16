<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // ફાઈલ હેન્ડલિંગ માટે ટોચ પર ઉમેરવું
use App\Http\Controllers\ProductController;
use Illuminate\Support\Str;


class ProductController extends Controller {
    // Gifts પેજ માટે

    public function gifts()
    {
        // 'Discontinue' સિવાયની બધી જ પ્રોડક્ટ્સ (Available + Not Available) લાવો
        $products = Product::where('type', 'gift')
                           ->where('status', '!=', 'Discontinue') 
                           ->get(); 
    
        $wishlistIds = [];
        if (auth()->check()) {
            $wishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                            ->pluck('product_id')
                            ->toArray();
        }
    
        return view('gifts', compact('products', 'wishlistIds'));
    }
    public function hampers()
{
    $products = Product::where('type', 'hamper')
                       ->where('status', '!=', 'Discontinue') 
                       ->get(); 

    $wishlistIds = [];
    if (auth()->check()) {
        $wishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->pluck('product_id')
                        ->toArray();
    }

    return view('hampers', compact('products', 'wishlistIds'));
}

    // Home પેજ માટે (અમુક પ્રોડક્ટ્સ બતાવવા)
    //public function index() {
        //$products = Product::all(); // Fetches all products from your SQL table
      //  return view('gifts', compact('products'));
    //}
    public function index() {
        $products = Product::where('status', '!=', 'Discontinue')->get(); 
        return view('index', compact('products'));
    }
    
// ProductController.php માં ઉમેરો
// ProductController.php માં adminIndex મેથડ આ રીતે અપડેટ કરો
public function adminIndex() {
    // all() ની જગ્યાએ latest() વાપરવાથી નવી એડ કરેલી પ્રોડક્ટ સૌથી ઉપર આવશે
    $products = \App\Models\Product::latest()->get(); 
    return view('admin.admin-product', compact('products'));
}
// ... baki no code same rehse ...

public function store(Request $request)
{
    $product = new Product();
    $product->type = $request->level1; 
    $product->category = $request->level2;
    $product->sub_category = $request->level3;
    $product->name = $request->prodName;
    $product->price = $request->prodPrice;
    $product->stock = $request->prodStock;
    $product->status = $request->status;
    $product->description = $request->prodDesc;

    if ($request->filled('prodLargeBase64') && $request->filled('prodThumbnail')) {
        $destinationPath = public_path('images/products/');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // --- ફેરફાર અહીં છે ---
        $originalFileName = $request->realFileName ? pathinfo($request->realFileName, PATHINFO_FILENAME) : 'product';
        $safeName = \Illuminate\Support\Str::slug($originalFileName);
        $timestamp = time();

        // મોટી ઈમેજ (Original) સેવ કરો
        $largeName = 'original_' . $safeName . '_' . $timestamp . '.jpg';
        $largeData = $request->prodLargeBase64;
        $largeImage = str_replace(['data:image/jpeg;base64,', ' '], ['', '+'], $largeData);
        File::put($destinationPath . $largeName, base64_decode($largeImage));
        $product->image = 'images/products/' . $largeName;

        // થંબનેલ સેવ કરો
        $thumbName = 'thumb_' . $safeName . '_' . $timestamp . '.jpg';
        $thumbData = $request->prodThumbnail;
        $thumbImage = str_replace(['data:image/jpeg;base64,', ' '], ['', '+'], $thumbData);
        File::put($destinationPath . $thumbName, base64_decode($thumbImage));
        $product->thumbnail = 'images/products/' . $thumbName;
        // -----------------------
    }

    $product->save();
    return redirect()->back()->with('success', 'Product added successfully!');
}
public function update(Request $request, $id) {
    $product = Product::findOrFail($id);
    
    $product->name = $request->prodName;
    $product->price = $request->prodPrice;
    $product->stock = $request->prodStock;
    $product->status = $request->status;
    $product->description = $request->prodDesc;

    if ($request->filled('prodLargeBase64') && $request->filled('prodThumbnail')) {
        $destinationPath = public_path('images/products/');
        
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }
        if ($product->thumbnail && File::exists(public_path($product->thumbnail))) {
            File::delete(public_path($product->thumbnail));
        }

        // --- ફેરફાર અહીં છે ---
        $originalFileName = $request->realFileName ? pathinfo($request->realFileName, PATHINFO_FILENAME) : 'product';
        $safeName = \Illuminate\Support\Str::slug($originalFileName);
        $timestamp = time();

        // નવી મોટી ઈમેજ સેવ કરો
        $largeName = 'original_' . $safeName . '_' . $timestamp . '.jpg';
        $largeImage = str_replace(['data:image/jpeg;base64,', ' '], ['', '+'], $request->prodLargeBase64);
        File::put($destinationPath . $largeName, base64_decode($largeImage));
        $product->image = 'images/products/' . $largeName;

        // નવી થંબનેલ સેવ કરો
        $thumbName = 'thumb_' . $safeName . '_' . $timestamp . '.jpg';
        $thumbImage = str_replace(['data:image/jpeg;base64,', ' '], ['', '+'], $request->prodThumbnail);
        File::put($destinationPath . $thumbName, base64_decode($thumbImage));
        $product->thumbnail = 'images/products/' . $thumbName;
        // -----------------------
    }

    // Occasion અપડેટ લોજિક (તમારું જે છે તે જ)
    if ($request->has('occasion')) {
        $product->occasion = (in_array('all', $request->occasion) || count($request->occasion) >= 6) ? 'all' : implode(',', $request->occasion);
    } else {
        $product->occasion = null;
    }

    $product->save();
    return redirect()->back()->with('success', 'Product updated successfully!');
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
// ProductController.php માં

public function showHampers() { // મેથડનું નામ showHampers રાખો
    $products = Product::where('type', 'hamper')
                       ->where('status', '!=', 'Discontinue')
                       ->get();

    $wishlistIds = [];
    if (auth()->check()) {
        $wishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->pluck('product_id')
                        ->toArray();
    }

    return view('hampers', compact('products', 'wishlistIds'));
}
public function birthdayGifts()
{
    // ડેટાબેઝમાંથી બર્થડે ગિફ્ટ્સ લાવો
    $products = Product::where('type', 'birthday')->get(); 

    return view('birthdaygifts', compact('products'));
}
public function showBirthdayGifts() {
    $products = Product::where(function($query) {
        $query->where('occasion', 'LIKE', '%birthday%')
              ->orWhere('occasion', 'LIKE', '%all%');
    })
    ->latest()
    ->get();
    
    return view('birthdaygifts', compact('products'));
}
public function showAnniversaryGifts() {
    // આ ક્વેરી એવી પ્રોડક્ટ્સ લાવશે જેમાં 'anniversary' અથવા 'all' લખેલું હોય
    $products = Product::where(function($query) {
        $query->where('occasion', 'LIKE', '%anniversary%')
              ->orWhere('occasion', 'LIKE', '%all%');
    })
    ->latest()
    ->get();
    
    return view('anniversarygifts', compact('products'));
}
public function showFestivalGifts() {
    // આ ક્વેરી 'festival' અથવા 'all' લખેલું હોય તેવી પ્રોડક્ટ્સ લાવશે
    $products = Product::where(function($query) {
        $query->where('occasion', 'LIKE', '%festival%')
              ->orWhere('occasion', 'LIKE', '%all%');
    })
    ->latest()
    ->get();
    
    return view('festivalgifts', compact('products'));
}
public function showFlowerCakeGifts() {
    // LIKE '%flower&cake%' લખવાથી તે wedding,flower&cake જેવી બધી એન્ટ્રી શોધી લેશે
    $products = Product::where('occasion', 'LIKE', '%flower&cake%')
                       ->latest()
                       ->get();
    
    return view('flower&cakegifts', compact('products'));
}
public function showWeddingGifts() {
    // ફક્ત જે પ્રોડક્ટના occasion માં 'wedding' લખેલું હોય તેને જ લાવશે
    $products = Product::where('occasion', 'LIKE', '%wedding%')
                       ->latest()
                       ->get();
    
    return view('weddinggifts', compact('products'));
}

public function showCustomGifts() {
    // occasion માં ગમે ત્યાં 'custom' શબ્દ હોય તેવી બધી પ્રોડક્ટ્સ લાવશે
    $products = Product::where('occasion', 'LIKE', '%custom%')
                       ->latest()
                       ->get();
    
    return view('customgifts', compact('products'));
}
public function showAllOccasions() {
    // બધી પ્રોડક્ટ્સ લાવો જે કોઈ ને કોઈ પ્રસંગ (occasion) સાથે જોડાયેલી હોય
    $products = Product::whereNotNull('occasion')->latest()->get();
    return view('all_occasions', compact('products'));
}

public function show($id) {
    $product = Product::findOrFail($id); // ID મુજબ પ્રોડક્ટ શોધશે
    
    // જેવી રીતે તમે gifts પેજમાં કરો છો, તેવી જ રીતે wishlist ચેક કરવા માટે
    $wishlistIds = [];
    if (auth()->check()) {
        $wishlistIds = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->pluck('product_id')
                        ->toArray();
    }

    return view('product-detail', compact('product', 'wishlistIds'));
}




}
?>