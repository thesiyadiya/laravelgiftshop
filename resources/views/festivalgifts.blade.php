{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festival Collection | GiftShop Premium</title>
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
  
    <style>

        /* આખા પેજ પરથી આડી સ્ક્રોલબાર હટાવવા માટે */
html, body {
    overflow-x: hidden;
    width: 100%;
    margin: 0;
    padding: 0;
}

/* Row ને કન્ટેનરની બહાર જતી રોકવા માટે */
#collection {
    margin-right: 0 !important;
    margin-left: 0 !important;
    width: 100%;
}

/* જો સેક્શનમાં ભૂલથી width: 100vw; લખેલું હોય તો તેને કાઢી નાખવું */
section {
    max-width: 100% !important;
}


.product-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto; /* કાર્ડની નીચેના ભાગમાં બટન્સ સેટ કરશે */
    padding-top: 15px;
    gap: 8px;
}

/* Add to Cart Button Style */
.cart-btn {
    background: transparent !important;
    color: #b92525 !important; /* Your brand red */
    border: 1px solid #e0e0e0 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 11px !important;
    padding: 4px 0 !important;
    border-radius: 6px;
    flex-grow: 1;
    height: 25px; /* Consistent height */
    font-weight: 500;
    transition: all 0.25s ease;
}

.cart-btn:hover {
    background: #b92525 !important;
    color: #fff !important;
    border-color: #b92525 !important;
}

.wishlist-btn {
    background: white;
    border: 1px solid #ddd;
    color: #ff4081;
    font-size: 22px;
    padding: 2px 12px;
    border-radius: 5px;
    cursor: pointer;
    line-height: 1;
    transition: 0.3s;
}

.wishlist-btn.active {
    color: red;
    border-color: red;
}















/* આખા ગ્રીડ માટે */
#collection {
    display: flex;
    flex-wrap: wrap;
}

/* કાર્ડનું મેઈન કન્ટેનર */
.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 10px;
    height: 100%; /* આ સૌથી મહત્વનું છે */
    display: flex;
    flex-direction: column;
    padding: 12px;
    transition: all 0.3s ease;
    position: relative;
}

/* ઈમેજ બોક્સ - હાઈટ ફિક્સ */
.img-box {
    height: 200px !important; 
    width: 100%;
    overflow: hidden;
    border-radius: 8px;
    margin-bottom: 12px;
    background: #f9f9f9;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* ઈમેજ કટ થશે પણ બોક્સની બહાર નહીં જાય */
}

/* ટેક્સ્ટ એરિયા */
.product-info {
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* બાકીની ખાલી જગ્યા આ ભરી દેશે */
}

.product-title {
    font-size: 15px;
    font-weight: 600;
    height: 20px; /* ૨ લાઈન માટે ફિક્સ જગ્યા */
    line-height: 1.4;
    overflow: hidden;
    text-align: center;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* ૨ લાઈન પછી ... કરી દેશે */
    -webkit-box-orient: vertical;
    margin-bottom: 8px;
}

.price {
    font-size: 18px;
    color: #e91e63;
    font-weight: bold;
    text-align: center;
    margin-bottom: 5px;
}

/* બટન સેક્શન - હંમેશા નીચે રહેશે */
.product-actions {
    display: flex;
    gap: 8px;
    margin-top: auto; /* આનાથી બટન નીચે જ રહેશે */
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








/* Container: Keeps button and heart on one line */
.product-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;      
    width: 100%;
    padding: 5px 10px 10px;
}




/* Heart Icon Style (No Circle) */
.wishlist-btn {
    position: static !important; /* Removes absolute positioning from your old style */
    background: none !important;
    border: none !important;
    box-shadow: none !important;
    color: #b92525 !important;
    font-size: 24px !important;
    cursor: pointer;
    padding: 0 !important;
    width: auto !important;
    height: auto !important;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
    line-height: 1;
}

.wishlist-btn:hover {
    transform: scale(1.2);
}

/* This targets the button when the 'active' class is added via JS */
.wishlist-btn.active {
    color: #c94a6a !important; 
    transform: scale(1.2);
}


        :root {
            --festival-orange: #dd717d; /* Festive vibrant orange */
            --festival-purple: #6a0572;
            --soft-glow: #fff9f0;
            --premium-pink: #c94a6a;
        }

        body { background-color: #fdfdfd; font-family: 'Segoe UI', sans-serif; }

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
    position: relative;
    display: inline-block;
    margin-left: 15px;
    color: #333;
    font-size: 22px;
}

.badge-count {
    position: absolute;
    top: -5px;
    right: -10px;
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
    border: 2px solid white;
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

        /* --- FESTIVAL HERO (Mix of Anniversary/Birthday Styles) --- */
        .festival-hero {
            height: 70vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1540333280146-55364816174a?q=80&w=2070');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
            margin-bottom: 50px;
        }
        .hero-title { font-size: 4rem; font-weight: 800; text-shadow: 2px 2px 10px rgba(0,0,0,0.3); }
        .hero-title span { color: var(--festival-orange); }

        /* --- FESTIVAL PILLS --- */
        .filter-scroll-wrapper { display: flex; gap: 15px; overflow-x: auto; padding: 20px 0; scrollbar-width: none; }
        .festival-pill { 
            background: white; border: 1px solid #ddd; padding: 12px 25px; 
            border-radius: 50px; cursor: pointer; white-space: nowrap; 
            font-weight: 600; transition: 0.3s;
        }
        .festival-pill.active { background: var(--festival-orange); color: white; border-color: var(--festival-orange); }

        /* --- PRODUCT CARDS (Consistent with previous files) --- */
      /* COMPACT PRODUCT GRID (MATCHING ANNIVERSARY STYLE) */
#festivalGrid .product-card {
    padding: 10px !important;
    height: auto !important;
    min-height: unset !important;
    border-radius: 8px !important; /* Slightly smaller radius for compact look */
}

#festivalGrid .img-container {
    height: 120px !important;   /* Force small height like anniversary.html */
    margin-bottom: 6px !important;
    background: #f4f4f4;
    border-radius: 6px !important;
}

#festivalGrid .img-container img {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important; /* Ensure product is fully visible */
}

#festivalGrid .fw-bold {
    font-size: 14px !important; /* Smaller title */
    min-height: 32px !important;
    margin: 4px 0 2px !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

#festivalGrid .text-muted {
    font-size: 14px !important;
    margin-bottom: 6px !important;
    color: #333 !important; /* Making price more visible */
    font-weight: 600;
}

#festivalGrid .btn-buy {
    background: #cb6963; /* The specific reddish-pink from anniversary.html */
    color: white;
    border: none;
    width: 100%;
    font-weight: 600;
    transition: 0.3s;
    
    /* Exact Anniversary Compact Specs */
    font-size: 13px !important;
    padding: 6px 0 !important;
    border-radius: 6px !important;
    text-transform: none;
}

/* --- COMPACT UNIQUE FESTIVAL HERO --- *//* --- FULL WIDTH & DECREASED HEIGHT HERO --- */
/* --- UNIQUE GLASS BANNER HERO --- */
.festival-glass-banner {
    width: 100%;
    height: 320px; /* Specific low height for a sleek look */
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    background: #000; /* Base color for image backup */
}

/* 1. Background Image with Blur */
.banner-bg-image {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: url('https://image.slidesdocs.com/responsive-images/background/cartoon-yellow-food-colored-flag-harvest-festival-powerpoint-background_9d5d38a6c0__960_540.jpg');
    background-size: cover;
    background-position: center;
    filter: blur(4px) brightness(0.7); /* Subtle blur makes it unique */
    transform: scale(1.1); /* Prevents white edges from blur */
}

/* 2. Glass Overlay Effect */
.banner-glass-overlay {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.05); /* Very slight tint */
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
}

/* 3. Horizontal Flex Layout */
.content-flex-layout {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    padding: 0 40px;
}

.text-side { flex: 1.5; }
.desc-side { flex: 1; border-left: 1px solid rgba(255,255,255,0.2); padding-left: 40px; }

.tradition-tag {
    font-size: 0.8rem;
    letter-spacing: 6px;
    color: #ffd700;
    font-weight: 700;
    margin-bottom: 10px;
}

.pure-spirit-title {
    font-size: 3.2rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    margin: 0;
}

.gold-gradient {
    background: linear-gradient(90deg, #ffd700, #ff8c00);
    --webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-style: italic;
}

.spirit-desc {
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    margin-bottom: 20px;
    line-height: 1.5;
}

.btn-festive-pill {
    background: #ffd700;
    color: #000;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.85rem;
    transition: 0.3s;
    display: inline-block;
}

.btn-festive-pill:hover {
    background: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* Mobile Adjustments */
@media (max-width: 992px) {
    .festival-glass-banner { height: auto; padding: 50px 0; }
    .content-flex-layout { flex-direction: column; text-align: center; gap: 20px; }
    .desc-side { border-left: none; padding-left: 0; }
    .pure-spirit-title { font-size: 2.2rem; }
}

/* Premium Filter Cards */
.recipient-box-pro {
    background: #fff;
    border: 1px solid #eee;
    padding: 15px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.recipient-box-pro:hover, .recipient-box-pro.active {
    border-color: #dd717d; /* Your festival orange color */
    background: #fff9f0;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(221, 113, 125, 0.1);
}

.pro-icon {
    width: 45px;
    height: 45px;
    background: #f8f9fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #dd717d;
}

.recipient-box-pro.active .pro-icon {
    background: #dd717d;
    color: #fff;
}

.main-label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    color: #333;
}

.sub-label {
    font-size: 11px;
    color: #888;
}
    </style>
</head>
<body>

   
    <header class="festival-glass-banner">
        <div class="banner-bg-image"></div>
        
        <div class="banner-glass-overlay">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-11 col-xl-10">
                        <div class="content-flex-layout">
                            <div class="text-side">
                                <p class="tradition-tag">TRADITION & CULTURE</p>
                                <h1 class="pure-spirit-title">
                                    Gifting the <span class="gold-gradient">Pure Festival</span> Spirit.
                                </h1>
                            </div>
                            
                            <div class="desc-side">
                                <p class="spirit-desc">
                                    More than just objects; we deliver <strong>Joy, Light, and Warmth</strong>. 
                                    Explore artisanal hampers curated for a season of togetherness.
                                </p>
                                <a href="#festivalGrid" class="btn-festive-pill">Shop the Collection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container py-4">
        <div class="d-flex align-items-center mb-3">
            <h5 class="fw-bold m-0" style="color: #2f2f2f;">Shop By Festival</h5>
            <div style="height: 1px; background: #eee; flex-grow: 1; margin-left: 20px;"></div>
        </div>
        
        <div class="row g-3 mb-5">
            <div class="col-6 col-md-2">
                <div class="recipient-box-pro filter-card active" onclick="filterFestivals('all', this)">
                    <div class="pro-icon"><i class="bi bi-grid-fill"></i></div>
                    <div class="pro-text"><span class="main-label">All</span><span class="sub-label">Collection</span></div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="recipient-box-pro filter-card" onclick="filterFestivals('diwali', this)">
                    <div class="pro-icon"><i class="bi bi-fire"></i></div>
                    <div class="pro-text"><span class="main-label">Diwali</span><span class="sub-label">Lights</span></div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="recipient-box-pro filter-card" onclick="filterFestivals('raksha bandhan', this)">
                    <div class="pro-icon"><i class="bi bi-heart-fill"></i></div>
                    <div class="pro-text"><span class="main-label">Rakhi</span><span class="sub-label">Sibling Love</span></div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="recipient-box-pro filter-card" onclick="filterFestivals('holi', this)">
                    <div class="pro-icon"><i class="bi bi-palette-fill"></i></div>
                    <div class="pro-text"><span class="main-label">Holi</span><span class="sub-label">Colors</span></div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="recipient-box-pro filter-card" onclick="filterFestivals('christmas', this)">
                    <div class="pro-icon"><i class="bi bi-tree-fill"></i></div>
                    <div class="pro-text"><span class="main-label">Christmas</span><span class="sub-label">Joy</span></div>
                </div>
            </div>
        </div>
    </div>
        <div class="row g-4" id="festivalGrid">

            <div class="container-fluid px-4 py-5">
                <div class="row g-4">
            
               













                <section class="festival-products py-5">
    <div class="container"> <div class="row g-4" id="collection">
            @foreach($products as $product)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 festival-item" data-type="{{ strtolower($product->type) }}">
                <div class="product-card">
                    <div class="img-box">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <h4 class="product-title">{{ $product->name }}</h4>
                    <div class="price">₹{{ number_format($product->price) }}</div>
                    
                    <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({id:'{{$product->id}}', name:'{{$product->name}}', price:{{$product->price}}, image:'{{asset($product->image)}}'})">
                            Add to Cart
                        </button>
                        <button class="wishlist-btn" onclick="toggleWishlist({id:'{{$product->id}}', name:'{{$product->name}}', price:{{$product->price}}, image:'{{asset($product->image)}}'}, this)">
                            ♡
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="christmas">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Assorted Chocolate.jpg" alt="Assorted Chocolates">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Assorted Chocolates</h6>
                                                <p class="text-muted mb-2">₹1,150</p>
                                                
                                                <div class="product-actions">
                                                    <button class="cart-btn-style" onclick="addToCart({name:'Assorted Chocolates', price:1150,image:'assets/images/gifts/Assorted Chocolate.jpg'})">
                                                        Add to Cart
                                                    </button>
                                                    <button class="wishlist-btn" onclick="toggleWishlist({name:'Assorted Chocolates', price:1150,image:'assets/images/gifts/Assorted Chocolate.jpg'}, this)">
                                                        ♡
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="christmas">
                                        <div class="product-card"> 
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Premium Chocolate Gift.jpg" alt="Premium Chocolate Gift">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Premium Chocolate Gift</h6>
                                                <p class="text-muted mb-3">₹2,499</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Premium Chocolate Gift', price:2499,image:'assets/images/gifts/Premium Chocolate Gift.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Premium Chocolate Gift', price:2499,image:'assets/images/gifts/Premium Chocolate Gift.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="christmas">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Black Forest Cake.jpg" alt="Black Forest Cake">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Black Forest Cake</h6>
                                                <p class="text-muted mb-3">₹850</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Black Forest Cake', price:850,image:'assets/images/gifts/Black Forest Cake.jpg')">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Black Forest Cake', price:850,image:'assets/images/gifts/Black Forest Cake.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="holi">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Valentine Teddy.jpg" alt="Valentine Teddy">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Valentine Teddy</h6>
                                                <p class="text-muted mb-3">₹1,200</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Valentine Teddy', price:1200,image:'assets/images/gifts/Valentine Teddy.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Valentine Teddy', price:1200,image:'assets/images/gifts/Valentine Teddy.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="holi">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Soft Teddy Toy.jpg" alt="Soft Teddy Toy">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Soft Teddy Toy</h6>
                                                <p class="text-muted mb-3">₹799</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Soft Teddy Toy', price:799,image:'assets/images/gifts/Soft Teddy Toy.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Soft Teddy Toy', price:799,image:'assets/images/gifts/Soft Teddy Toy.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="diwali">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Mixed Flower Basket.jpg" alt="Mixed Flower Basket">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Mixed Flower Basket</h6>
                                                <p class="text-muted mb-3">₹1,599</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Mixed Flower Basket', price:1599,image:'assets/images/gifts/Mixed Flower Basket.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Mixed Flower Basket', price:1599,image:'assets/images/gifts/Mixed Flower Basket.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="raksha bandhan">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Rakhi Chocolate Combo.jpg" alt="Rakhi Wallet Gift">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Rakhi Chocolate Gift</h6>
                                                <p class="text-muted mb-3">₹1,899</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Rakhi Wallet Gift', price:1899,image:'assets/images/gifts/Rakhi Chocolate Combo.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Rakhi Wallet Gift', price:1899,image:'assets/images/gifts/Rakhi Chocolate Combo.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="diwali">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Personalized Cushion.webp" alt="Personalized Cushion">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Personalized Cushion</h6>
                                                <p class="text-muted mb-3">₹650</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Personalized Cushion', price:650,image:'assets/images/gifts/Personalized Cushion.webp'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Cushion', price:650,image:'assets/images/gifts/Personalized Cushion.webp'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="col-lg-3 col-md-6 festival-item" data-type="diwali">
                                        <div class="product-card">
                                            <div class="img-container">
                                                <img src="assets/images/gifts/Wall Art Decor.jpg" alt="Wall Art Decor">
                                            </div>
                                            <div class="text-center">
                                                <h6 class="fw-bold">Wall Art Decor</h6>
                                                <p class="text-muted mb-3">₹2,400</p>
                                                <div class="product-actions">
                                                <button class="cart-btn-style" onclick="addToCart({name:'Wall Art Decor', price:2400,image:'assets/images/gifts/Wall Art Decor.jpg'})">Add to Cart</button>
                                                <button class="wishlist-btn" onclick="toggleWishlist({name:'Wall Art Decor', price:2400,image:'assets/images/gifts/Wall Art Decor.jpg'}, this)">
                                                    ♡
                                                </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            

                                    
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="diwali christmas">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/darkchocolate.jpg" alt="Dark Chocolate Premium">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Dark Chocolate Premium</h6>
                                                        <p class="text-muted mb-3">₹1,299</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Dark Chocolate Premium', price:1299,image:'assets/images/gifts/darkchocolate.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Dark Chocolate Premium', price:1299,image:'assets/images/gifts/darkchocolate.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="holi christmas">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/milkchocolate.jpg" alt="Milk Chocolate Box">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Milk Chocolate Box</h6>
                                                        <p class="text-muted mb-3">₹850</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Milk Chocolate Box', price:850,image:'assets/images/gifts/milkchocolate.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Milk Chocolate Box', price:850,image:'assets/images/gifts/milkchocolate.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="christmas diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/Chocolate Truffle Cake.webp" alt="Chocolate Truffle Cake">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Chocolate Truffle Cake</h6>
                                                        <p class="text-muted mb-3">₹950</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Chocolate Truffle Cake', price:950,image:'assets/images/gifts/Chocolate Truffle Cake.webp'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Truffle Cake', price:950,image:'assets/images/gifts/Chocolate Truffle Cake.webp'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="holi diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/Red Rose Bouquet.jpg" alt="Red Rose Bouquet">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Red Rose Bouquet</h6>
                                                        <p class="text-muted mb-3">₹599</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Red Rose Bouquet', price:599,image:'assets/images/gifts/Red Rose Bouquet.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Red Rose Bouquet', price:599,image:'assets/images/gifts/Red Rose Bouquet.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="raksha bandhan">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Luxury Chocolate Hamper.jpg" alt="Rakhi Chocolate Combo">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Rakhi Chocolate Combo</h6>
                                                        <p class="text-muted mb-3">₹1,450</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Rakhi Chocolate Combo', price:1450,image:'assets/images/hampers/Luxury Chocolate Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Rakhi Chocolate Combo', price:1450,image:'assets/images/hampers/Luxury Chocolate Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/Decorative Diya Set.jpg" alt="Decorative Diya Set">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Decorative Diya Set</h6>
                                                        <p class="text-muted mb-3">₹499</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Decorative Diya Set', price:499,image:'assets/images/gifts/Decorative Diya Set.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Decorative Diya Set', price:499,image:'assets/images/gifts/Decorative Diya Set.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="diwali christmas">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/gifts/Decorative Table Lamp.jpg" alt="Decorative Table Lamp">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Decorative Table Lamp</h6>
                                                        <p class="text-muted mb-3">₹1,850</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Decorative Table Lamp', price:1850,image:'assets/images/gifts/Decorative Table Lamp.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Decorative Table Lamp', price:1850,image:'assets/images/gifts/Decorative Table Lamp.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    


















                                            <div class="col-lg-3 col-md-6 festival-item" data-type="christmas diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Chocolate Bliss Hamper.jpg" alt="Chocolate Bliss Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Chocolate Bliss Hamper</h6>
                                                        <p class="text-muted mb-3">₹999</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Chocolate Bliss Hamper', price:999,image:'assets/images/hampers/Chocolate Bliss Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Bliss Hamper', price:999,image:'assets/images/hampers/Chocolate Bliss Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="christmas">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Premium Chocolate Hamper.jpg" alt="Premium Chocolate Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Premium Chocolate Hamper</h6>
                                                        <p class="text-muted mb-3">₹1,299</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Premium Chocolate Hamper', price:1299,image:'assets/images/hampers/Premium Chocolate Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Premium Chocolate Hamper', price:1299,image:'assets/images/hampers/Premium Chocolate Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Dry Cake Hamper.png" alt="Classic Dry Fruit Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Classic Dry Fruit Hamper</h6>
                                                        <p class="text-muted mb-3">₹1,599</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Classic Dry Fruit Hamper', price:1599,image:'assets/images/hampers/Dry Cake Hamper.png'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Classic Dry Fruit Hamper', price:1599,image:'assets/images/hampers/Dry Cake Hamper.png'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="holi diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Rose Delight Hamper.jpg" alt="Rose Delight Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Rose Delight Hamper</h6>
                                                        <p class="text-muted mb-3">₹1,199</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Rose Delight Hamper', price:1199,image:'assets/images/hampers/Rose Delight Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Rose Delight Hamper', price:1199,image:'assets/images/hampers/Rose Delight Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="diwali raksha bandhan">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Traditional Mithai Hamper.jpg" alt="Traditional Mithai Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Traditional Mithai Hamper</h6>
                                                        <p class="text-muted mb-3">₹1,299</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Traditional Mithai Hamper', price:1299,image:'assets/images/hampers/Traditional Mithai Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Traditional Mithai Hamper', price:1299,image:'assets/images/hampers/Traditional Mithai Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3 col-md-6 festival-item" data-type="christmas diwali">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Festive Sweet Hamper.jpg" alt="Festive Combo Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Festive Combo Hamper</h6>
                                                        <p class="text-muted mb-3">₹2,699</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Festive Combo Hamper', price:2699,image:'assets/images/hampers/Festive Sweet Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Festive Combo Hamper', price:2699,image:'assets/images/hampers/Festive Sweet Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            

                                            <div class="col-lg-3 col-md-6 festival-item" data-type="birthday,corporate">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Corporate Chocolate Hamper.jpg" alt="Corporate Chocolate Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Corporate Chocolate Hamper</h6>
                                                        <p class="text-muted mb-3">₹1499</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Corporate Chocolate Hamper', price:1499,image:'assets/images/hampers/Corporate Chocolate Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Corporate Chocolate Hamper', price:1499,image:'assets/images/hampers/Corporate Chocolate Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-6 festival-item" data-type="anniversary,valentine">
                                                <div class="product-card">
                                                    <div class="img-container">
                                                        <img src="assets/images/hampers/Luxury Chocolate Hamper.jpg" alt="Luxury Chocolate Hamper">
                                                    </div>
                                                    <div class="text-center">
                                                        <h6 class="fw-bold">Luxury Chocolate Hamper</h6>
                                                        <p class="text-muted mb-3">₹1999</p>
                                                        <div class="product-actions">
                                                        <button class="cart-btn-style" onclick="addToCart({name:'Luxury Chocolate Hamper', price:1999,image:'assets/images/hampers/Luxury Chocolate Hamper.jpg'})">Add to Cart</button>
                                                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Luxury Chocolate Hamper', price:1999,image:'assets/images/hampers/Luxury Chocolate Hamper.jpg'}, this)">
                                                            ♡
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            




                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            </div>

            
    </div>

    <script>// --- WISHLIST LOGIC ---
      function toggleWishlist(product, btn) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const index = wishlist.findIndex(item => item.name === product.name);

    if (index > -1) {
        wishlist.splice(index, 1);
        btn.classList.remove('active');
        btn.innerText = "♡"; // Empty heart
    } else {
        wishlist.push(product);
        btn.classList.add('active');
        btn.innerText = "♥"; // Filled heart
    }

    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateNavbarCounts();
}

// Ensure on page load, the correct heart symbol is shown
document.addEventListener('DOMContentLoaded', () => {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.querySelector('.fw-bold').innerText;
        const btn = card.querySelector('.wishlist-btn');
        if (btn && wishlist.some(item => item.name === name)) {
            btn.classList.add('active');
            btn.innerText = "♥";
        }
    });
});
        
        // --- CART LOGIC ---
        function addToCart(product) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart.push(product);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateNavbarCounts();
            alert(product.name + " added to cart!");
        }
        
        // --- REFRESH COUNTS ---
       // Update the red badges in the navigation bar
       function updateNavbarCounts() {
    // 1. Get data from local storage (or empty array if none exists)
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    // 2. Calculate Total Cart Items (sum of quantities)
    const totalCartItems = cart.reduce((total, item) => total + (item.quantity || 1), 0);

    // 3. Update the UI numbers
    const cartBadge = document.getElementById('cart-count');
    const wishlistBadge = document.getElementById('wishlist-count');

    if (cartBadge) {
        cartBadge.innerText = totalCartItems;
        // Optional: Hide badge if count is 0
        cartBadge.style.display = totalCartItems > 0 ? 'flex' : 'none';
    }

    if (wishlistBadge) {
        wishlistBadge.innerText = wishlist.length;
        // Optional: Hide badge if count is 0
        wishlistBadge.style.display = wishlist.length > 0 ? 'flex' : 'none';
    }
}

// IMPORTANT: Run this whenever the page loads
document.addEventListener('DOMContentLoaded', updateNavbarCounts);
        
        // --- FILTER LOGIC ---
        function filterFestivals(festival, element) {
            document.querySelectorAll('.festival-pill').forEach(p => p.classList.remove('active'));
            element.classList.add('active');
        
            const items = document.querySelectorAll('.festival-item');
            items.forEach(item => {
                const itemType = item.getAttribute('data-type') || "";
                if (festival === 'all' || itemType.includes(festival)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        function filterFestivals(festival, element) {
    // Remove active class from all cards
    document.querySelectorAll('.recipient-box-pro').forEach(p => p.classList.remove('active'));
    // Add to the clicked one
    element.classList.add('active');

    const items = document.querySelectorAll('.festival-item');
    items.forEach(item => {
        const itemType = item.getAttribute('data-type') || "";
        if (festival === 'all' || itemType.includes(festival)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
        // Run on page load
        document.addEventListener('DOMContentLoaded', updateNavbarCounts);
        function checkLoginStatus() {
  const data = localStorage.getItem("loggedUser");
  const guest = document.getElementById("loggedOutItems");
  const user = document.getElementById("loggedInItems");
  const email = document.getElementById("dropdownEmailText");

  if (data) {
    const userData = JSON.parse(data);
    if(guest) guest.style.display = "none";
    if(user) user.style.display = "block";
    if(email) email.innerText = userData.email;
  } else {
    if(guest) guest.style.display = "block";
    if(user) user.style.display = "none";
  }
}

document.addEventListener("DOMContentLoaded", checkLoginStatus);

function logout() {
  localStorage.removeItem("loggedUser");
  alert("Logged out successfully!");
  window.location.reload();
}


document.addEventListener('DOMContentLoaded', () => {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.festival-item').forEach(item => {
        const productTitle = item.querySelector('.product-title').innerText;
        const btn = item.querySelector('.wishlist-btn');
        
        if (wishlist.some(fav => fav.name === productTitle)) {
            btn.classList.add('active');
            btn.innerText = "♥"; // ભરેલું હાર્ટ
        }
    });
});
    </script>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>

@endsection {{-- 3. Content section puro karo --}}