{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowers & Cakes | GiftShop Premium</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
.flower-cake-products {
    overflow-x: hidden; /* આડી સ્ક્રોલબાર રોકવા માટે */
}

#productGrid {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 8px;
    padding: 15px;
    height: 100%;
    display: flex;
    flex-direction: column;
    text-align: center;
}

.product-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 15px;
    gap: 8px;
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












        :root {
            --luxury-gold: #c5a059; /* From anniversary.html */
            --premium-pink: #c94a6a; /* From birthdaygifts.html */
            --soft-ivory: #fcfaf7;
        }

        body { background-color: #fff; font-family: 'Segoe UI', serif; }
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
    border: 2px solid white; /* Creates a clean gap from the icon */
    transition: all 0.3s ease;
}

/* Hide badges if they are empty */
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

        /* --- INTEGRATED GLASS HERO SECTION --- */
        .combo-hero {
            padding: 60px 0;
            background: #fff;
        }
        .hero-content-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 450px;
        }
        .hero-image-box {
            width: 75%;
            margin-left: auto;
            height: 450px;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .hero-image-box img { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; }

        .hero-glass-card {
            position: absolute;
            left: 0;
            width: 480px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px); /* From birthdaygifts.html */
            padding: 50px;
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            z-index: 10;
        }

        /* --- CATEGORY PILLS --- */
        .filter-scroll-wrapper { 
            display: flex; 
            gap: 15px; 
            justify-content: center; 
            padding: 40px 0; 
        }
        .category-pill { 
            background: white; 
            border: 1px solid #ddd; 
            padding: 12px 30px; 
            border-radius: 50px; 
            cursor: pointer; 
            font-weight: 600; 
            transition: 0.3s;
        }
        .category-pill.active { 
            background: var(--premium-pink); 
            color: white; 
            border-color: var(--premium-pink); 
        }

        /* --- PRODUCT CARDS (Hybrid Style) --- */
       /* COMPACT PRODUCT GRID (ANNIVERSARY STYLE) */
#giftGrid .product-card {
    padding: 10px !important;
    height: auto !important;
    min-height: unset !important;
    border-radius: 8px !important;
}

#giftGrid .img-container {
    height: 120px !important;   /* Small height like anniversary.html */
    margin-bottom: 6px !important;
    border-radius: 6px !important;
}

#giftGrid .img-container img {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important; /* Ensures the product is fully visible */
}

#giftGrid h6.fw-normal {
    font-size: 14px !important; /* Smaller title */
    min-height: 32px !important;
    margin: 4px 0 2px !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

#giftGrid .fw-bold.mb-3 {
    font-size: 14px !important;
    margin-bottom: 6px !important;
    color: #333 !important; /* Professional dark gray price */
}

/* MATCHING ANNIVERSARY BUTTON STYLE */
#giftGrid .btn-action {
    background: #cb6963 !important; /* Specific anniversary pink/red */
  color: white !important;
  font-size: 13px !important;     /* Smaller, cleaner font */
  padding: 6px 0 !important;      /* Slimmer button height */
  border-radius: 6px !important;  /* Modern, slightly rounded corners */
  text-transform: none !important; /* Natural text case */
  font-weight: 600 !important;
  width: 100%;
  border: none !important;
  transition: 0.3s ease;
}

#giftGrid .btn-action:hover {
    background: #c5a059 !important; /* Luxury gold from anniversary.html */
    color: white !important;
}









/* Container: Keeps button and heart on one line */
.product-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2px;      
    width: 100%;
    padding: 0 10px 10px; /* Space at the bottom of the card */
}

/* Add to Cart Button Style */
.cart-btn {
    background: transparent !important;
    color: #b92525 !important; /* Brand red */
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

.wishlist-btn:hover {
    transform: scale(1.2);
}

/* Active Heart State */
.wishlist-btn.active {
    color: #c94a6a !important; /* Signature pink */
    transform: scale(1.2);
    font-weight: bold;
}
    </style>
</head>
<body>

   
      
    <style>
        /* UNIQUE SPLIT-WAVE HEADER */
        .fc-split-hero {
            position: relative;
            height: 400px; /* Small height as requested */
            background: #fff;
            overflow: hidden;
            display: flex;
            align-items: center;
        }
    
        /* Left Side: Dynamic Text with unique line-bar */
        .hero-left-content {
            flex: 1;
            padding-left: 8%;
            z-index: 10;
            position: relative;
        }
    
        .boutique-line {
            width: 40px;
            height: 3px;
            background: var(--luxury-gold); /* Using gold from anniversary.html */
            margin-bottom: 20px;
            display: block;
        }
    
        .hero-title-main {
            font-size: 3.2rem;
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1;
            letter-spacing: -1px;
        }
    
        .hero-title-main span {
            display: block;
            background: linear-gradient(90deg, #c94a6a, #ff7675);
            --webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-style: italic; /* Makes it look different from standard headers */
        }
    
        /* Right Side: Masked Image with custom curve */
        .hero-right-visual {
            position: absolute;
            right: 0;
            top: 0;
            width: 55%;
            height: 100%;
            background: #1a1a1a;
            /* Unique Mask: Curved edge instead of rounded corners */
            clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 0% 100%);
            z-index: 5;
        }
    
        .hero-right-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.8;
            transition: transform 1.5s ease;
        }
    
        .fc-split-hero:hover .hero-right-visual img {
            transform: scale(1.05);
        }
    
        /* Floating Badge - Unique to this page */
        .offer-circle {
            position: absolute;
            top: 20%;
            right: 50%;
            width: 90px;
            height: 90px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 10px;
            font-weight: 900;
            line-height: 1.2;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            z-index: 15;
            border: 1px solid #eee;
            transform: translateX(50%);
        }
    
        @media (max-width: 991px) {
            .hero-right-visual { width: 100%; opacity: 0.2; clip-path: none; }
            .hero-left-content { padding-left: 5%; padding-right: 5%; text-align: center; }
            .boutique-line { margin: 0 auto 20px; }
            .offer-circle { right: 10%; top: 10%; }
        }

        .badge-count {
    /* Keep your existing styles (position, background, etc.) */
    display: none; /* Change 'flex' to 'none' here */
    align-items: center;
    justify-content: center;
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
    border-color: var(--premium-pink);
    background: var(--soft-ivory);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(201, 74, 106, 0.1);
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
    color: var(--premium-pink);
}

.recipient-box-pro.active .pro-icon {
    background: var(--premium-pink);
    color: #fff;
}

.main-label {
    display: block;
    font-weight: 700;
    font-size: 14px;
    color: #2f2f2f;
}

.sub-label {
    font-size: 10px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
    </style>
    
    <header class="fc-split-hero">
        <div class="hero-left-content">
            <span class="boutique-line"></span>
            <h1 class="hero-title-main">
                Signature <br>
                <span>Flowers & Cake</span>
            </h1>
            <p class="text-muted mt-3 mb-4" style="max-width: 400px;">
                A curated fusion of botanical beauty and artisanal baking, crafted for life's most sweet celebrations.
            </p>
            <div class="d-flex gap-3">
                <a href="#collection" class="btn btn-dark rounded-0 px-4 py-2" style="font-size: 12px; letter-spacing: 2px;">View All Combos</a>
            </div>
        </div>
    
        <div class="offer-circle">
            <span>FRESHLY<br>BAKED &<br>PICKED</span>
        </div>
    
        <div class="hero-right-visual">
            <img src="assets/images/flowers&cakebg.png" alt="Flower and Cake Pairings">
        </div>
    </header>

    <div class="container py-4">
        <div class="d-flex align-items-center mb-3">
            <h5 class="fw-bold m-0" style="color: #2f2f2f;">Shop By Category</h5>
            <div style="height: 1px; background: #eee; flex-grow: 1; margin-left: 20px;"></div>
        </div>
        
        <div class="row g-3 mb-5">
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card active" onclick="filterItems('all', this)">
                    <div class="pro-icon"><i class="bi bi-grid-fill"></i></div>
                    <div class="pro-text">
                        <span class="main-label">All Items</span>
                        <span class="sub-label">Full Collection</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterItems('flower', this)">
                    <div class="pro-icon"><i class="bi bi-flower1"></i></div>
                    <div class="pro-text">
                        <span class="main-label">Fresh Flowers</span>
                        <span class="sub-label">Handpicked</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterItems('cake', this)">
                    <div class="pro-icon"><i class="bi bi-cake2"></i></div>
                    <div class="pro-text">
                        <span class="main-label">Signature Cakes</span>
                        <span class="sub-label">Freshly Baked</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterItems('flower&cakecombo', this)">
                    <div class="pro-icon"><i class="bi bi-gift"></i></div>
                    <div class="pro-text">
                        <span class="main-label">Combos</span>
                        <span class="sub-label">Perfect Pairs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="container pb-5" id="collection">
        <div class="row g-4" id="giftGrid">
            
           
        <section class="flower-cake-products py-5">
    <div class="container"> {{-- આ સાઈડમાં સ્પેસ આપશે --}}
        <div class="row g-4" id="productGrid">
            @foreach($products as $product)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
                 data-type="{{ strtolower($product->category) }}">
                
                <div class="product-card">
                    <div class="img-box">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <h4 class="product-title">{{ $product->name }}</h4>
                    <div class="price">₹{{ number_format($product->price) }}</div>
                    
                    <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({
                            id: '{{ $product->id }}', 
                            name: '{{ $product->name }}', 
                            price: {{ $product->price }}, 
                            image: '{{ asset($product->image) }}'
                        })">Add to Cart</button>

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


            <div class="col-md-3 product-item" data-type="cake">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Chocolate Truffle Cake.webp" alt="Chocolate Truffle Cake">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Chocolate Truffle Cake</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹849</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Chocolate Truffle Cake', price:849,image:'assets/images/gifts/Chocolate Truffle Cake.webp'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Truffle Cake', price:849,image:'assets/images/gifts/Chocolate Truffle Cake.webp'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 product-item" data-type="cake">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Butterscotch Cake.jpg" alt="Butterscotch Cake">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Classic Butterscotch Cake</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹749</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Butterscotch Cake', price:749,image:'assets/images/gifts/Butterscotch Cake.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Butterscotch Cake', price:749,image:''}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="cake">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Black Forest Cake.jpg" alt="Black Forest Cake">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Premium Black Forest</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹799</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Black Forest Cake', price:799,image:'assets/images/gifts/Black Forest Cake.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Black Forest Cake', price:799,image:'assets/images/gifts/Black Forest Cake.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="cake">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Designer Wedding Cake.jpg" alt="Designer Wedding Cake">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Designer Wedding Cake</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹4,999</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Designer Wedding Cake', price:4999,image:'assets/images/gifts/Designer Wedding Cake.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Designer Wedding Cake', price:4999,image:'assets/images/gifts/Designer Wedding Cake.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Red Rose Bouquet.jpg" alt="Red Rose Bouquet">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Velvet Red Rose Bouquet</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹599</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Red Rose Bouquet', price:599,image:'assets/images/gifts/Red Rose Bouquet.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Red Rose Bouquet', price:599,image:'assets/images/gifts/Red Rose Bouquet.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Mixed Flower Basket.jpg" alt="Mixed Flower Basket">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Exotic Mixed Flower Basket</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹899</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Mixed Flower Basket', price:899,image:'assets/images/gifts/Mixed Flower Basket.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Mixed Flower Basket', price:899,image:'assets/images/gifts/Mixed Flower Basket.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/White Orchid Bouquet.webp" alt="White Orchid Bouquet">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Graceful White Orchids</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1,299</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'White Orchid Bouquet', price:1299,image:'assets/images/gifts/White Orchid Bouquet.webp'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'White Orchid Bouquet', price:1299,image:'assets/images/gifts/White Orchid Bouquet.webp'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Pink Rose Bunch.jpg" alt="Pink Rose Bunch">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Blushing Pink Rose Bunch</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹549</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Pink Rose Bunch', price:549,image:'assets/images/gifts/Pink Rose Bunch.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Pink Rose Bunch', price:549,image:'assets/images/gifts/Pink Rose Bunch.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Red Rose Bouquet.avif" alt="Rose Delight Hamper">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Rose Delight Hamper</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1199</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Rose Delight Hamper', price:1199,image:'assets/images/gifts/Red Rose Bouquet.avif'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Rose Delight Hamper', price:1199,image:'assets/images/gifts/Red Rose Bouquet.avif'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/gifts/Mixed Flower Basket.jpg" alt="Mixed Bloom Hamper">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Mixed Bloom Hamper</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1399</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Mixed Bloom Hamper', price:1399,image:'assets/images/gifts/Mixed Flower Basket.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Mixed Bloom Hamper', price:1399,image:'assets/images/gifts/Mixed Flower Basket.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/hampers/Orchid Elegance Hamper.jpeg" alt="Orchid Elegance Hamper">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Orchid Elegance Hamper</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1599</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Orchid Elegance Hamper', price:1599,image:'assets/images/hampers/Orchid Elegance Hamper.jpeg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Orchid Elegance Hamper', price:1599,image:'assets/images/hampers/Orchid Elegance Hamper.jpeg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/hampers/Romantic Roses Hamper.jpg" alt="Romantic Roses Hamper">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Romantic Roses Hamper</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1799</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Romantic Roses Hamper', price:1799,image:'assets/images/hampers/Romantic Roses Hamper.jpg'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Romantic Roses Hamper', price:1799,image:'assets/images/hampers/Romantic Roses Hamper.jpg'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="cake">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/hampers/Dry Cake Hamper.png" alt="Dry Cake Hamper">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Dry Cake Hamper</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹999</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Dry Cake Hamper', price:999,image:'assets/images/hampers/Dry Cake Hamper.png'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Dry Cake Hamper', price:999,image:'assets/images/hampers/Dry Cake Hamper.png'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 product-item" data-type="flower&cakecombo">
                <div class="product-card">
                    <div class="img-container">
                        <img src="assets/images/hampers/Chocolate & Flowers Combo.webp" alt="Chocolate & Flowers Combo">
                    </div>
                    <div class="text-center">
                        <h6 class="fw-normal">Chocolate & Flowers Combo</h6>
                        <p class="fw-bold mb-3" style="color:var(--premium-pink)">₹1899</p>
                        <div class="product-actions">
                        <button class="cart-btn" onclick="addToCart({name:'Chocolate & Flowers Combo', price:1899,image:'assets/images/hampers/Chocolate & Flowers Combo.webp'})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate & Flowers Combo', price:1899,image:'assets/images/hampers/Chocolate & Flowers Combo.webp'}, this)">
                            ♡
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
       
    // Integrated filtering logic
    function filterItems(type, element) {
        document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
        element.classList.add('active');

        const items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            if (type === 'all' || item.dataset.type === type) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
// --- ADD TO CART ---
function addToCart(product) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(item => item.name === product.name);
    
    if (existing) {
        existing.quantity += 1;
    } else {
        product.quantity = 1;
        cart.push(product);
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateNavbarCounts();
    alert(product.name + " added to cart!");
}

// --- WISHLIST TOGGLE ---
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

// --- SYNC BADGES ---
function updateNavbarCounts() {
    // Retrieve data from localStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    // Calculate total items in cart (summing up quantities)
    const cartTotal = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);

    // Update Wishlist Badge
    const wishlistBadge = document.getElementById('wishlistCount');
    if (wishlistBadge) {
        wishlistBadge.innerText = wishlist.length;
        wishlistBadge.style.display = wishlist.length > 0 ? 'flex' : 'none';
    }

    // Update Cart Badge
    const cartBadge = document.getElementById('cartCount');
    if (cartBadge) {
        cartBadge.innerText = cartTotal;
        cartBadge.style.display = cartTotal > 0 ? 'flex' : 'none';
    }
}

// Ensure it runs as soon as the page loads
document.addEventListener('DOMContentLoaded', updateNavbarCounts);

// Initialize on Load
document.addEventListener('DOMContentLoaded', () => {
    updateNavbarCounts();
    
    // Fill hearts for items already in wishlist
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-card').forEach(card => {
        const title = card.querySelector('.product-title').innerText;
        const btn = card.querySelector('.wishlist-btn');
        if (wishlist.some(item => item.name === title)) {
            btn.classList.add('active');
            btn.innerText = "♥";
        }
    });
});
    function filterItems(category, element) {
    // 1. Update UI: Handle the active state of the cards
    document.querySelectorAll('.recipient-box-pro').forEach(card => {
        card.classList.remove('active');
    });
    element.classList.add('active');

    // 2. Filter Logic: Show/Hide based on 'product-item' class and 'data-type'
    const products = document.querySelectorAll('.product-item');
    
    products.forEach(item => {
        const itemType = item.getAttribute('data-type');
        if (category === 'all' || itemType === category) {
            item.style.display = 'block'; // Show item
        } else {
            item.style.display = 'none';  // Hide item
        }
    });
}
        // Navbar counts synchronization
      
    // --- CART LOGIC ---
// --- CORRECTED CART LOGIC ---


    // --- WISHLIST LOGIC ---
   
    // --- SYNC NAVBAR COUNTS ---


    // --- PERSIST STATE ON LOAD ---
    // This ensures hearts stay red if the item is already in the wishlist

    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}