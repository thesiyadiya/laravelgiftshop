{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Gifts & Hampers | GiftShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>



.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 8px;
    padding: 15px;
    height: 100%;
    display: flex;
    flex-direction: column;
    text-align: center;
    transition: 0.3s;
}

.img-box {
    height: 200px;
    overflow: hidden;
    margin-bottom: 15px;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-title {
    font-size: 16px;
    font-weight: 600;
    height: 45px;
    overflow: hidden;
    margin-bottom: 10px;
}

.price {
    font-size: 18px;
    color: #e91e63;
    font-weight: bold;
    margin-bottom: 15px;
}

.product-actions {
    display: flex;
    gap: 8px;
    margin-top: auto; /* બટન્સને નીચે લાઈનમાં રાખશે */
}

.cart-btn {
    flex: 1;
    background: #e91e63;
    color: white;
    border: none;
    padding: 8px;
    border-radius: 5px;
}





.main-nav {
  position: sticky;
  top: 0;
  z-index: 9999;
  background: #ffffff;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.nav-container {
  max-width: 1300px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  padding: 0 20px;
  height: 40px; /* Adjusted for better visibility */
}

/* 1. LEFT SECTION (LOGO) */
.logo {
  flex: 1; 
  display: flex;
  justify-content: flex-start;
}

.logo img {
  height: 40px; /* Scale logo height */
  width: auto;
}

/* 2. MIDDLE SECTION (MENU) */
.nav-links {
  display: flex;
  list-style: none;
  gap: 30px;
  margin: 0;
  padding: 0;
}

.nav-links li a {
  font-size: 16px;
  font-weight: 300;
  text-decoration: none;
  color: #4f4f4f;
  transition: all 0.3s ease;
  display: inline-block;
}

.nav-links li a:hover, 
.nav-links li a.active {
  color: #ff3b5c;
  transform: translateY(-2px);
}

/* 3. RIGHT SECTION (ICONS & PROFILE) */
.nav-right {
  flex: 1;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 20px;
}

.nav-icon {
  position: relative;
  text-decoration: none;
  color: #4f4f4f;
  font-size: 20px;
}

.badge-count {
  position: absolute;
  top: -8px;
  right: -10px;
  background: #ff3b5c;
  color: white;
  border-radius: 50%;
  padding: 2px 6px;
  font-size: 10px;
  font-weight: bold;
}

.profile-circle {
  width: 30px;
  height: 30px;
  background: #d74d64; /* Matching red/pink theme */
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
}

/* 4. OCCASIONS DROPDOWN LOGIC */
.nav-dropdown {
  position: relative;
}

.dropdown-menu-custom {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 220px;
  background: #fff;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  display: none; /* Hidden by default */
  list-style: none;
  padding: 8px 0;
  border-radius: 6px;
  z-index: 10001;
}

.nav-dropdown:hover .dropdown-menu-custom {
  display: block; /* Show on hover */
}

.dropdown-menu-custom li a {
  display: block;
  padding: 10px 18px;
  color: #333;
  text-decoration: none;
  font-weight: 500;
  font-size: 14px;
}

.dropdown-menu-custom li a:hover {
  background: #fff1f2;
  color: #ff3b5c;
}

/* Fix for gap between link and menu to prevent accidental closing */
.dropdown-menu-custom::before {
  content: "";
  position: absolute;
  top: -10px;
  left: 0;
  width: 100%;
  height: 10px;
}






        /* Shared Styles from gifts.html and hampers.html */
        body { font-family: 'Segoe UI', sans-serif; background: #fafafa; }
        .main-nav { background: #fff; border-bottom: 1px solid #eee; padding: 15px 0; position: sticky; top: 0; z-index: 1000; }
        /* Styling for Navbar Wishlist and Cart Count Badges */
/* Styling for Circular Navbar Badges */
/* Reduce the gap between the icons */
   /* NAVBAR */
   .main-nav {
  background: #fff;
  border-bottom: 1px solid #eee;
  position: sticky;
  top: 0;
  z-index: 9999;
}

.nav-container {
  max-width: 1300px;
  margin: auto;
  display: flex;
  align-items: center;
  padding: 1px 2px;
}

/* LOGO */
.logo img {
  height: 45px;
}

/* MENU */
.nav-links {
  list-style: none;
  display: flex;
  gap: 85px;
  margin: 0 auto;
  padding: 0;
}

.nav-links li a {
  text-decoration: none;
  font-size: 16px;
  font-weight: 600;
  color: #333;
  position: relative;
}

/* ACTIVE PAGE (Occasions) */
.active-page {
  color: #c74258 !important;
}

.active-page::after {
  content: "";
  position: absolute;
  width: 100%;
  height: 3px;
  background: #c63b52;
  bottom: -8px;
  left: 0;
  border-radius: 2px;
}

/* DROPDOWN */
.nav-dropdown {
  position: relative;
}

.dropdown-menu-custom {
  position: absolute;
  top: 100%;
  left: 0;
  background: #fff;
  min-width: 220px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  display: none;
}

.nav-dropdown:hover .dropdown-menu-custom {
  display: block;
}

.dropdown-menu-custom li a {
  display: block;
  padding: 10px 15px;
  text-decoration: none;
  color: #333;
}

.dropdown-menu-custom li a:hover {
  background: #f7f7f7;
}

/* ACTIVE FESTIVAL */
.active-dropdown-item {
  background: #c9455b;
  color: #fff !important;
  font-weight: 600;
}

/* RIGHT ICONS */
.nav-right {
  display: flex;
  align-items: center;
  gap: 18px;
}

.nav-icon {
  font-size: 20px;
  color: #333;
  position: relative;
}
/* Container: Keeps button and heart on one line */
.product-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2px;      
    width: 100%;
    padding: 0 10px 10px;
}

/* Add to Cart Button Style */
.cart-btn {
    background: transparent !important;
    color: #b92525 !important; 
    border: 1px solid #e0e0e0 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 11px !important;
    padding: 4px 0 !important;
    border-radius: 6px;
    flex-grow: 1;
    height: 25px; 
    font-weight: 500;
    transition: all 0.25s ease;
}

.cart-btn:hover {
    background: #b92525 !important;
    color: #fff !important;
    border-color: #b92525 !important;
}

/* Heart Icon Style (No Circle) */
.wishlist-btn {
    position: static !important; 
    background: none !important;
    border: none !important;
    box-shadow: none !important;
    color: #b92525 !important;
    font-size: 23px !important;
    cursor: pointer;
    padding: 0 !important;
    width: auto !important;
    height: auto !important;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
}

.wishlist-btn.active {
    color: #c94a6a !important; 
    transform: scale(1.2);
}
.badge-count {
    position: absolute;
    top: -5px;
    right: -8px;
    background-color: #b92525; /* Your brand red */
    color: white;
    font-size: 10px;
    font-weight: bold;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white; /* Clean gap from icon */
    z-index: 10;
}

/* Hide the badge if the count is zero */
.badge-count:empty, 
.badge-count[data-count="0"] {
    display: none;
}

/* PROFILE ICON FIX */
.profile-circle {
  width: 38px;
  height: 38px;
  background: #d0566a;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.profile-circle i {
  color: #fff;
  font-size: 18px;
  line-height: 1;
}

        /* Custom Section Header */
      /* --- COMPACT UNIQUE HEADER --- */
/* --- NEW HERO SECTION STYLES --- */
.custom-gift-hero {
    position: relative;
    padding: 30px 0;
    overflow: hidden;
    color: white; /* Default text color for the hero */
}

/* Background Image and Dark Overlay */
.hero-bg-overlay {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(rgba(82, 81, 81, 0.6), rgba(188, 156, 156, 0.6)), url('assets/images/gifts/customegift2.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed; /* Parallax effect */
    z-index: 1;
}

.hero-container-content {
    position: relative;
    z-index: 2; /* Keeps content above the background */
}

.hero-badge {
    display: inline-block;
    background: rgba(255, 75, 43, 0.2);
    color: #ff4b2b;
    padding: 7px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 75, 43, 0.4);
}

.hero-main-title {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 20px;
}

.script-text {
    color: #ff4b2b;
    font-style: italic;
    font-weight: 400;
}

.highlight-box {
    background: #ff4b2b;
    color: white;
    padding: 0 15px;
    border-radius: 8px;
    display: inline-block;
}

.hero-sub-text {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 30px;
    max-width: 550px;
}

.hero-trust-tags {
    display: flex;
    gap: 20px;
    font-size: 0.95rem;
    font-weight: 600;
}

/* Decorative Visual Circle */
.hero-visual-circle {
    width: 320px;
    height: 320px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(5px);
    border-radius: 50%;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.inner-circle {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: #ff4b2b;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    
    /* ADD THESE LINES */
    background-image: url('assets/images/gifts/customegift2.jpg'); /* Put your image link here */
    background-size: cover;       /* This makes the image fill the circle */
    background-position: center;  /* This centers the image */
    background-repeat: no-repeat;
    overflow: hidden;             /* Ensures nothing spills out of the circle */
}
/* Floating Animations */
.floating-icon, .floating-icon-2 {
    position: absolute;
    background: white;
    width: 55px; height: 55px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #333; font-size: 1.3rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    animation: heroFloat 4s ease-in-out infinite;
}

.floating-icon { top: 10%; right: 10%; }
.floating-icon-2 { bottom: 10%; left: 10%; animation-delay: 2s; }

@keyframes heroFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

        /* Hamper Builder styling from hampers.html */
        .builder-section { padding: 60px 0; }
        .builder-box { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .builder-items, .builder-summary { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        
        /* Product Card styling from gifts.html */
        .product-card { background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 15px; text-align: center; transition: .3s; }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.08); }


        /* Wishlist heart overlay */
.wishlist-btn-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
    background: white;
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 10;
    transition: 0.3s;
    color: #888;
}

.wishlist-btn-overlay:hover {
    transform: scale(1.1);
    color: #dc3545;
}

.wishlist-btn-overlay.active {
    color: #dc3545;
}

/* Ensure card handles position:relative for the heart */
/* COMPACT PRODUCT GRID (MATCHING ANNIVERSARY STYLE) */
.product-card {
    padding: 10px !important;
    height: auto !important;
    min-height: unset !important;
    border-radius: 8px !important;
    border: none !important; /* Cleaner look from anniversary.html */
}

/* Image container sizing to match 120px height */
.product-card img {
    height: 120px !important; 
    width: 100% !important;
    object-fit: contain !important; /* Ensure product is fully visible */
    margin-bottom: 6px !important;
    background: #ffffff;
    border-radius: 6px;
}

/* Typography adjustments */
.product-card h5 {
    font-size: 14px !important;
    min-height: 32px !important;
    margin: 4px 0 2px !important;
    font-weight: 600;
}

.product-card .text-danger {
    font-size: 14px !important;
    margin-bottom: 6px !important;
    color: #333 !important; /* Professional dark gray price */
}

/* MATCHING ANNIVERSARY BUTTON STYLE */
.btn-premium-cart {
    background: #cb6963 !important; /* Specific anniversary red-pink color */
    color: white !important;
    font-size: 13px !important;
    padding: 6px 0 !important;
    border-radius: 6px !important; /* From pill to modern rounded square */
    text-transform: none !important;
    letter-spacing: normal !important;
    font-weight: 600 !important;
    box-shadow: none !important; /* Remove heavy shadow for clean look */
    width: 100%;
}

.btn-premium-cart:hover {
    background: #c5a059 !important; /* Luxury gold hover effect */
    transform: translateY(-2px);
}
    </style>
</head>
<body>

    
      

<header class="custom-gift-hero">
    <div class="hero-bg-overlay"></div> <div class="container hero-container-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="fas fa-magic me-2"></i> Design Your Own Magic
                </div>
                <h1 class="hero-main-title">
                    Gifts with <br>
                    <span class="script-text">Your Personal</span> 
                    <span class="highlight-box">Touch</span>
                </h1>
                <p class="hero-sub-text">
                    Don't just send a package; send a story. Customize everything from 
                    <strong>Names and Dates</strong> to <strong>Personal Photos</strong> 
                    on our premium handcrafted collection.
                </p>
                <div class="hero-trust-tags">
                    <span><i class="fas fa-check-circle"></i> Permanent Printing</span>
                    <span><i class="fas fa-star text-warning"></i> 5-Star Quality</span>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="hero-visual-circle">
                    <div class="inner-circle">
                         <i class="fas fa-pen-nib floating-icon"></i>
                         <i class="fas fa-camera floating-icon-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="container my-5">
    <section class="builder-section">
    <h2 class="text-center mb-4">Build Your Custom Hamper</h2>
    <div class="builder-box">
        <div class="builder-items">
            <h4>1. Choose Your Items</h4>
            
            <div class="builder-item">
                <input type="checkbox" data-name="Photo Mug" data-price="499"> Photo Mug (₹499)
            </div>
            <div class="builder-item">
                <input type="checkbox" data-name="Photo Frame" data-price="899"> Photo Frame (₹899)
            </div>

            <div class="builder-item">
                <input type="checkbox" data-name="Dark Chocolate Premium" data-price="299"> Dark Chocolate Premium (₹299)
            </div>
            <div class="builder-item">
                <input type="checkbox" data-name="Cute Teddy Bear" data-price="499"> Cute Teddy Bear (₹499)
            </div>
            <div class="builder-item">
                <input type="checkbox" data-name="Valentine Teddy" data-price="799"> Valentine Teddy (₹799)
            </div>
            <div class="builder-item">
                <input type="checkbox" data-name="Assorted Chocolates" data-price="499"> Assorted Chocolates (₹499)
            </div>
        </div>

        <div class="builder-summary">
            <h4>2. Your Hamper Summary</h4>
            <ul id="selected-list" class="list-unstyled">
                </ul>
            <hr>
            <div class="builder-total fw-bold mb-3">Total: ₹<span id="total-price">0</span></div>
            <button class="btn btn-danger w-100" onclick="addCustomHamperToCart()">Add Custom Hamper to Cart</button>
        </div>
    </div>
</section>
<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Top Personalized Gifts</h2>
        <p class="text-muted">Unique gifts crafted specifically for your loved ones</p>
        <hr style="width: 50px; border: 2px solid #ff4b2b; margin: auto;">
    </div>

    <div class="tab-content" id="pills-tabContent">
        
        <div class="tab-pane fade show active" id="pills-gifts" role="tabpanel">
        <section class="py-0 bg-light">
    <div class="container">
    <section class="custom-products py-0">

        <div class="row g-4" id="customGrid">
            @foreach($products as $product)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <div class="img-box">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <h4 class="product-title">{{ $product->name }}</h4>
                    <div class="price">₹{{ number_format($product->price) }}</div>
                    
                    <div class="product-actions">
                        {{-- Add to Cart --}}
                        <button class="cart-btn" onclick="addToCart({
                            id: '{{ $product->id }}', 
                            name: '{{ $product->name }}', 
                            price: {{ $product->price }}, 
                            image: '{{ asset($product->image) }}'
                        })">Add to Cart</button>

                        {{-- Wishlist --}}
                        <button class="wishlist-btn" onclick="toggleWishlist({
                            id: '{{ $product->id }}', 
                            name: '{{ $product->name }}', 
                            price: {{ $product->price }}, 
                            image: '{{ asset($product->image) }}'
                        }, this)">
                            ♡
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
    
                <div class="col-md-3">
                    <div class="product-card ">
                        <img src="assets/images/gifts/Personalized Mug.jpg" class="img-fluid" alt="Photo Mug">
                        <h5 class="mt-2">Personalized Photo Mug</h5>
                        <p class="text-danger fw-bold">₹499</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Personalized Photo Mug', price:499, image:'assets/images/gifts/Personalized Mug.jpg'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Photo Mug', price:499, image:'assets/images/gifts/Personalized Mug.jpg'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-3">
                    <div class="product-card position-relative">
                        <img src="assets/images/gifts/Photo Frame.jpg" class="img-fluid" alt="Photo Frame">
                        <h5 class="mt-2">Custom Photo Frame</h5>
                        <p class="text-danger fw-bold">₹899</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Personalized Photo Mug', price:499, image:'assets/images/gifts/Personalized Mug.jpg'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Photo Mug', price:499, image:'assets/images/gifts/Personalized Mug.jpg'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-3">
                    <div class="product-card position-relative">
                        <img src="assets/images/gifts/Personalized Cushion.webp" class="img-fluid" alt="Cushion">
                        <h5 class="mt-2">Personalized Cushion</h5>
                        <p class="text-danger fw-bold">₹599</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Personalized Cushion', price:599, image:'assets/images/gifts/Personalized Cushion.webp'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Cushion', price:599, image:'assets/images/gifts/Personalized Cushion.webp'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-3">
                    <div class="product-card position-relative">
                        <img src="assets/images/gifts/Custom Name Plate.jpg" class="img-fluid" alt="Name Plate">
                        <h5 class="mt-2">Custom Name Plate</h5>
                        <p class="text-danger fw-bold">₹1299</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Custom Name Plate', price:1299, image:'assets/images/gifts/Custom Name Plate.jpg'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Custom Name Plate', price:1299, image:'assets/images/gifts/Custom Name Plate.jpg'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-3">
                    <div class="product-card position-relative">
                        <img src="assets/images/gifts/Birthday Photo Frame.jpg" class="img-fluid" alt="Birthday Frame">
                        <h5 class="mt-2">Birthday Photo Frame</h5>
                        <p class="text-danger fw-bold">₹799</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Birthday Photo Frame', price:799, image:'assets/images/gifts/Birthday Photo Frame.jpg'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Birthday Photo Frame', price:799, image:'assets/images/gifts/Birthday Photo Frame.jpg'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-3">
                    <div class="product-card position-relative">
                        <img src="assets/images/gifts/Wedding Photo Frame.webp" class="img-fluid" alt="Wedding Frame">
                        <h5 class="mt-2">Wedding Photo Frame</h5>
                        <p class="text-danger fw-bold">₹1499</p>
                        <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Wedding Photo Frame', price:1499, image:'assets/images/gifts/Wedding Photo Frame.webp'})">
                                <i class="fas fa-cart-plus me-2"></i> Add To Cart
                            </button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Wedding Photo Frame', price:1499, image:'assets/images/gifts/Wedding Photo Frame.webp'}, this)">
                                ♡
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-hampers" role="tabpanel">
            <div class="row">
                <div class="col-lg-8">
                    <div class="builder-items shadow-sm p-4 bg-white rounded">
                        <h4 class="border-bottom pb-2">Step 1: Build Your Hamper</h4>
                        <div class="builder-item d-flex justify-content-between py-2 border-bottom">
                            <label><input type="checkbox" data-name="Chocolates" data-price="500"> Premium Chocolates</label>
                            <span>₹500</span>
                        </div>
                        <div class="builder-item d-flex justify-content-between py-2 border-bottom">
                            <label><input type="checkbox" data-name="Teddy" data-price="400"> Small Teddy</label>
                            <span>₹400</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="builder-summary shadow-sm p-4 bg-white rounded border-top border-danger border-4">
                        <h4>Summary</h4>
                        <ul id="selected-list" class="list-unstyled"></ul>
                        <hr>
                        <h5 class="d-flex justify-content-between">Total: <span>₹<span id="total-price">0</span></span></h5>
                        <button class="btn btn-danger w-100 mt-3">Add Hamper to Cart</button>
                    </div>
                </div>
            </div>
        </div>
</section>
</div>
    </div>
</div>

<script>
    // 1. HAMPER BUILDER LOGIC
    const checkboxes = document.querySelectorAll('.builder-item input');
    const totalDisplay = document.getElementById('total-price');
    const listDisplay = document.getElementById('selected-list');

    checkboxes.forEach(box => {
        box.addEventListener('change', () => {
            let total = 0;
            listDisplay.innerHTML = '';
            checkboxes.forEach(b => {
                if(b.checked) {
                    total += parseInt(b.dataset.price);
                    let li = document.createElement('li');
                    li.textContent = b.dataset.name + " (₹" + b.dataset.price + ")";
                    listDisplay.appendChild(li);
                }
            });
            totalDisplay.textContent = total;
        });
    });

    // 2. NAVBAR UPDATE LOGIC
    function updateNavbarCounts() {
    // 1. Get data from localStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    // 2. Calculate Total Cart Items (Summing up quantities)
    const totalCartItems = cart.reduce((total, item) => total + (item.quantity || 1), 0);

    // 3. Update the UI
    const cartBadge = document.getElementById('cart-count');
    const wishlistBadge = document.getElementById('wishlist-count');

    if (cartBadge) {
        cartBadge.innerText = totalCartItems;
        // Show/Hide logic
        cartBadge.style.display = totalCartItems > 0 ? 'flex' : 'none';
    }

    if (wishlistBadge) {
        wishlistBadge.innerText = wishlist.length;
        // Show/Hide logic
        wishlistBadge.style.display = wishlist.length > 0 ? 'flex' : 'none';
    }
}

// Run on page load
document.addEventListener('DOMContentLoaded', updateNavbarCounts);

// Sync across multiple tabs (If you add an item in one tab, the other updates)
window.addEventListener('storage', updateNavbarCounts);

    // Add specific item to cart immediately
// Function for adding a single item directly to cart
function addToCart(product) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(item => item.name === product.name);
    
    if (existing) {
        existing.qty += 1;
    } else {
        product.qty = 1;
        cart.push(product);
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    updateNavbarCounts();
    alert(product.name + " added to cart!");
}

// Function for toggling wishlist
function toggleWishlist(product, btn) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const index = wishlist.findIndex(item => item.name === product.name);

    if (index > -1) {
        wishlist.splice(index, 1);
        btn.classList.remove('active');
        btn.innerText = "♡";
    } else {
        wishlist.push(product);
        btn.classList.add('active');
        btn.innerText = "♥";
    }
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateNavbarCounts();
}

// Ensure icons reflect wishlist state on page load
document.addEventListener('DOMContentLoaded', () => {
    updateNavbarCounts();
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-card').forEach(card => {
        const title = card.querySelector('.product-title')?.innerText;
        const btn = card.querySelector('.wishlist-btn');
        if (btn && wishlist.some(item => item.name === title)) {
            btn.classList.add('active');
            btn.innerText = "♥";
        }
    });
});



// Inside your updateNavbarCounts function:
if (cartBadge) {
    cartBadge.innerText = cart.length;
    // Change "inline-block" to "flex"
    cartBadge.style.display = cart.length > 0 ? "flex" : "none";
}

if (wishlistBadge) {
    wishlistBadge.innerText = wishlist.length;
    // Change "inline-block" to "flex"
    wishlistBadge.style.display = wishlist.length > 0 ? "flex" : "none";
}




function checkLoginStatus() {
  const data = localStorage.getItem("loggedUser");
  const guest = document.getElementById("loggedOutItems");
  const user = document.getElementById("loggedInItems");
  const email = document.getElementById("dropdownEmailText");

  if (data) {
    const userData = JSON.parse(data);
    if (guest) guest.style.display = "none";
    if (user) user.style.display = "block";
    if (email) email.innerText = userData.email;
  } else {
    if (guest) guest.style.display = "block";
    if (user) user.style.display = "none";
  }
}

document.addEventListener("DOMContentLoaded", checkLoginStatus);

function logout() {
  localStorage.removeItem("loggedUser");
  alert("Logged out successfully!");
  window.location.reload();
}

function addCustomHamperToCart() {
    const total = parseInt(document.getElementById('total-price').textContent);
    
    // Check if the user actually selected anything
    if (total === 0) {
        alert("Please select at least one item to build your hamper!");
        return;
    }

    // Get the list of selected items
    const selectedItems = [];
    document.querySelectorAll('.builder-item input:checked').forEach(item => {
        selectedItems.push(item.dataset.name);
    });

    // Create the hamper object
    const hamperName = "Custom Hamper (" + selectedItems.join(", ") + ")";
    
    // Add to localStorage cart
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.push({ 
        name: hamperName, 
        price: total, 
        qty: 1, 
        image: 'assets/images/gifts/customegift2.jpg' // Using your hero image as a placeholder
    });
    
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Update navbar and notify user
    updateNavbarCounts();
    alert("Your custom hamper has been added to the cart!");
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}