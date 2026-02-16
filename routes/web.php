<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\OrderController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gifts', [ProductController::class, 'gifts'])->name('gifts');
// Juni route kadhi ne aa navi nakho
Route::get('/hampers', [ProductController::class, 'hampers'])->name('hampers');
Route::get('/hampers', function () { return view('hampers'); });

// web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    
    // બીજા એવા પેજ જે લોગિન વગર ન દેખાવા જોઈએ
    Route::post('/add-to-cart', [CartController::class, 'store']);
    Route::post('/add-to-wishlist', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

});
// Cart Routes (Auth middleware ની અંદર)
Route::middleware(['auth'])->group(function () {
    Route::get('/cart-count', [CartController::class, 'getCount'])->name('cart.count');
    Route::get('/wishlist-count', [WishlistController::class, 'getCount'])->name('wishlist.count');
   
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
    Route::post('/add-to-wishlist', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
// Cart Count મેળવવા માટેનો રૂટ

Route::get('/cart/count', [CartController::class, 'getCount'])->name('cart.count');
    // --- આ બે રૂટ્સ ખાસ ઉમેરો ---
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
   // web.php માં આ લાઇન શોધો અને સુધારો
Route::post('/cart/move-to-wishlist/{id}', [CartController::class, 'moveToWishlist'])->name('cart.move-to-wishlist');
    
});
// web.php માં આ લાઇન શોધો અથવા ઉમેરો

    // આ લાઈન ખાસ ઉમેરો
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store');
    Route::post('/cart/add', [CartController::class, 'store'])->middleware('auth');
 // આ લાઈન તમારા web.php માં ઉમેરો
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'store'])->name('cart.add');
Route::post('/add-to-cart', [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add')->middleware('auth');

Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index')->middleware('auth');


// Wishlist માટે
Route::get('/cart-count', [CartController::class, 'getCount'])->name('cart.count');


Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'destroy'])->name('wishlist.remove');

Route::get('/gift-cards', [ProductController::class, 'showGiftCards'])->name('gift-cards.index');
Route::get('/gift-finder', function () { return view('gift-finder'); });
Route::get('/birthdaygifts', [ProductController::class, 'showBirthdayGifts'])->name('birthday.gifts');
Route::get('/anniversarygifts', [ProductController::class, 'showAnniversaryGifts'])->name('anniversary.gifts');
Route::get('/festivalgifts', [ProductController::class, 'showFestivalGifts'])->name('festival.gifts');
Route::get('/flower&cakegifts', [ProductController::class, 'showFlowerCakeGifts'])->name('flower.cake.gifts');
Route::get('/weddinggifts', [ProductController::class, 'showWeddingGifts'])->name('wedding.gifts');
Route::get('/customgifts', [ProductController::class, 'showCustomGifts'])->name('custom.gifts');

// Login Routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Register Routes
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::get('/orders', [AdminController::class, 'userOrders'])->name('orders.index')->middleware('auth');
Route::get('/hampers', function () {
    // Fetch all products that are 'hampers'
    $products = Product::where('type', 'hamper')->get(); 
    
    // Pass the variable to the view
    return view('hampers', ['products' => $products]);
});
Route::get('/admin/admin-dashboard', function () {
    return view('admin.admin-dashboard'); 
})->name('admin.admin-dashboard');
Route::get('/admin/admin-products', function () {
    return view('admin.admin-product'); 
})->name('admin.admin-products');

Route::get('/admin', function () {
    return view('admin.index'); 
})->name('admin.index');


// Admin Product Page (View)
Route::get('/admin/admin-products', function () {
    return view('admin.admin-product'); 
})->name('admin.admin-products');

// Save Product Data (Action)
Route::post('/admin/admin-products/store', [ProductController::class, 'store'])->name('products.store');
Route::get('/admin/admin-products', [ProductController::class, 'adminIndex'])->name('admin.admin-products');

// Baki ni badhi /hampers vali routes delete kari ne fakt aa rakho
Route::get('/hampers', [ProductController::class, 'showHampers'])->name('hampers');




// Admin Routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.admin-dashboard');
Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.users');
Route::get('/admin/admin-orders', [AdminController::class, 'manageOrders'])->name('admin.admin-orders');


Route::middleware('auth')->group(function () {
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/cart/update-quantity/{id}', [CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
});

// એડમિન પેનલમાં ઓર્ડરની આઈટમ્સ મેળવવા માટે
Route::get('/admin/orders/{id}/items', [AdminController::class, 'getOrderItems']);

Route::get('/admin/orders', [AdminController::class, 'manageOrders'])->name('admin.admin-orders');
Route::post('/admin/orders/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
// Delete માટે
Route::delete('/admin-products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::put('/admin-products/{id}', [ProductController::class, 'update'])->name('products.update');
// ઓર્ડર ડિલીટ કરવા માટેનો રૂટ
Route::delete('/admin/orders/delete/{id}', [AdminController::class, 'destroyOrder'])->name('admin.orders.delete');


Route::get('/product/{id}', 'App\Http\Controllers\ProductController@show')->name('product.show');



// Wishlist માં પ્રોડક્ટ એડ કરવા માટેનો રૂટ
Route::post('/wishlist/add', [App\Http\Controllers\CartController::class, 'addToWishlist'])->name('wishlist.store');

Route::delete('/wishlist/clear', [WishlistController::class, 'clear'])->name('wishlist.clear');



// web.php માં આ પ્રકારનો રૂટ હોવો જોઈએ
Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'show'])->name('product.details');
// web.php માં
Route::get('/product-details/{id}', [ProductController::class, 'show'])->name('product.details');