{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding Gallery | GiftShop Premium</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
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
            --wedding-navy: #a14e4e;
            --royal-gold: #b8926a;
            --champagne: #f7f1e3;
            --soft-white: #ffffff;
        }

        

        /* --- STICKY NAVIGATION --- */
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

/* Navbar Badge Style */
.badge-count {
    position: absolute;
    top: -5px;
    right: -8px;
    background-color: #b92525;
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

        /* --- UNIQUE WEDDING HERO --- */
        .wedding-hero {
            height: 70vh;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=2069') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-align: center;
            color: white;
            margin-bottom: 80px;
        }

        .hero-float-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 0;
            border: 1px solid var(--royal-gold);
            max-width: 600px;
            color: var(--wedding-navy);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            transform: translateY(100px);
        }

        /* --- ELEGANT RECIPIENT BOXES --- */
        .recipient-circle {
            text-align: center;
            cursor: pointer;
            transition: 0.4s;
            padding: 20px;
        }

        .icon-wrap {
            width: 80px; height: 80px;
            background: var(--champagne);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
            color: var(--royal-gold);
            transition: 0.4s;
            border: 1px solid transparent;
        }

        .recipient-circle:hover .icon-wrap {
            background: var(--wedding-navy);
            color: white;
            transform: rotateY(180deg);
        }

        /* --- PRODUCT CARDS --- */
        .wedding-card {
            border: none;
            background: white;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .img-zoom-wrap {
            overflow: hidden;
            aspect-ratio: 4/5;
            position: relative;
        }

        .wedding-card img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s; }
        .wedding-card:hover img { transform: scale(1.1); }

        .wishlist-btn {
            position: absolute; top: 15px; right: 15px;
            background: white; border: none; border-radius: 50%;
            width: 35px; height: 35px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 10; color: #ccc;
        }
        .wishlist-btn.active { color: #e74c3c; }

        .btn-wedding {
            background: var(--wedding-navy);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.75rem;
            transition: 0.3s;
        }
        .btn-wedding:hover { background: var(--royal-gold); }

       /* Container for the icons */
.nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* Force icons to be black and remove underline */
.nav-right a {
    text-decoration: none !important;
    color: #333 !important; 
    font-size: 22px;
    position: relative;
    display: flex;
    align-items: center;
}

/* Red Circular Badges */
.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* Your --premium-pink */
    color: white !important;
    font-size: 11px;
    font-weight: bold;
    padding: 0;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex; /* Centers the number inside the circle */
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid white; /* Adds a clean border like the screenshot */
}

/* Premium Filter Cards Styling */
.recipient-box-pro {
    background: #fff;
    border: 1px solid #f2f2f2;
    padding: 15px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: 0.3s;
}

.pro-icon {
    width: 45px;
    height: 45px;
    background: var(--champagne); /* Matching your wedding theme color */
    color: var(--wedding-navy);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.main-label {
    font-weight: 700;
    font-size: 14px;
    color: #2f2f2f;
    display: block;
}

.sub-label {
    font-size: 10px;
    color: #999;
    text-transform: uppercase;
}

/* Hover and Active Interaction */
.recipient-box-pro:hover, 
.recipient-box-pro.active {
    border-color: var(--wedding-navy);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(161, 78, 78, 0.1);
}

.recipient-box-pro.active .pro-icon,
.recipient-box-pro:hover .pro-icon {
    background: var(--wedding-navy);
    color: #fff;
}

/* COMPACT PRODUCT GRID (MATCHING ANNIVERSARY STYLE) */
#productGrid .product-card {
    padding: 10px !important;
    height: auto !important;
    min-height: unset !important;
    border-radius: 8px !important; /* Slightly more modern corner radius */
}

#productGrid .img-zoom-wrap {
    height: 120px !important;   /* Matches small height from anniversary.html */
    margin-bottom: 6px !important;
    aspect-ratio: unset !important; /* Overriding 4/5 for compact look */
}

#productGrid .img-zoom-wrap img {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important; /* Ensures the product image is not cropped */
}

#productGrid h6.fw-normal {
    font-size: 14px !important; /* Consistent small font */
    min-height: 32px !important;
    margin: 4px 0 2px !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

#productGrid .fw-bold.mb-3 {
    font-size: 14px !important;
    margin-bottom: 6px !important;
    color: #333 !important; /* Professional dark gray for prices */
}

/* MATCHING ANNIVERSARY BUTTON STYLE */
#productGrid .btn-wedding {
    background: #cb6963 !important; /* Specific anniversary red-pink color */
    color: white !important;
    font-size: 13px !important;
    padding: 6px 0 !important;
    border-radius: 6px !important;
    text-transform: none !important;
    letter-spacing: normal !important;
    font-weight: 600 !important;
}

#productGrid .btn-wedding:hover {
    background: #c5a059 !important; /* Luxury gold hover effect */
}
    </style>
</head>
<body>

    

    <header class="wedding-hero">
        <div class="hero-float-card">
            <small style="letter-spacing: 4px; text-transform: uppercase; color: var(--royal-gold);">Curated Collections</small>
            <h1 class="display-4 fw-light my-3">The Wedding Boutique</h1>
            <p class="text-muted">Celebrate the union of love with timeless gifts and handcrafted hampers designed for the perfect couple.</p>
            <a href="#collection" class="btn border-dark rounded-0 px-4 mt-3">Discover Gifts</a>
        </div>
    </header>

    <div class="container py-4">
        <div class="d-flex align-items-center mb-3">
            <h5 class="fw-bold m-0" style="color: #2f2f2f;">Shop By Recipient</h5>
            <div style="height: 1px; background: #eee; flex-grow: 1; margin-left: 20px;"></div>
        </div>
        
        <div class="row g-3 mb-5">
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterProducts('bride', this)">
                    <div class="pro-icon"><i class="bi bi-gem"></i></div>
                    <div class="pro-text">
                        <span class="main-label">For The Bride</span>
                        <span class="sub-label">Elegant Gifts</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterProducts('groom', this)">
                    <div class="pro-icon"><i class="bi bi-watch"></i></div>
                    <div class="pro-text">
                        <span class="main-label">For The Groom</span>
                        <span class="sub-label">Classy Choice</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterProducts('couple', this)">
                    <div class="pro-icon"><i class="bi bi-people-fill"></i></div>
                    <div class="pro-text">
                        <span class="main-label">For The Couple</span>
                        <span class="sub-label">Perfect Pair</span>
                    </div>
                </div>
            </div>
    
            <div class="col-6 col-md-3">
                <div class="recipient-box-pro filter-card" onclick="filterProducts('hampers', this)">
                    <div class="pro-icon"><i class="bi bi-gift"></i></div>
                    <div class="pro-text">
                        <span class="main-label">Wedding Hampers</span>
                        <span class="sub-label">Grand Bundles</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="container py-5" id="productGrid"id="collection">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-light">Wedding <span style="color:var(--royal-gold)">Essentials</span></h2>
                <div style="width: 50px; height: 2px; background: var(--royal-gold);"></div>
            </div>
        </div>            

        <section class="wedding-products py-5">
    <div class="container">
        <div class="row g-4" id="collection">
            @foreach($products as $product)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
                 data-for="{{ strtolower($product->forWhom) }}">
                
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

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4" id="productGrid">
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Women Stylish Watch.webp" alt="Women Stylish Watch" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Women's Stylish Gold Watch</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹3,499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Women Stylish Watch', price:3499, image:'assets/images/gifts/Women Stylish Watch.webp'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Women Stylish Watch', price:3499, image:'assets/images/gifts/Women Stylish Watch.webp'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Pink Rose Bunch.jpg" alt="Pink Rose Bunch" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Elegant Pink Rose Bunch</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹899</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Pink Rose Bunch', price:899,image:'assets/images/gifts/Pink Rose Bunch.jpg'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Pink Rose Bunch', price:899,image:'assets/images/gifts/Pink Rose Bunch.jpg'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    
                
    
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Personalized Cushion.webp" alt="Personalized Cushion" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">"Bride to Be" Luxury Cushion</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹599</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Bride to Be Cushion', price:599,image:'assets/images/gifts/Personalized Cushion.webp'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Bride to Be Cushion', price:599,image:'assets/images/gifts/Personalized Cushion.webp'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Designer Wedding Cake.jpg" alt="Designer Wedding Cake" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Designer Tiered Wedding Cake</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹2,499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Designer Wedding Cake', price:2499,image:'assets/images/gifts/Designer Wedding Cake.jpg'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Designer Wedding Cake', price:2499,image:'assets/images/gifts/Designer Wedding Cake.jpg'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/White Orchid Bouquet.webp" alt="White Orchid Bouquet" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Exotic White Orchid Bouquet</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,299</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'White Orchid Bouquet', price:1299,image:'assets/images/gifts/White Orchid Bouquet.webp'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'White Orchid Bouquet', price:1299,image:'assets/images/gifts/White Orchid Bouquet.webp'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="col-lg-3 col-md-6 product-item" data-for="bride">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Luxury Showpiece.jpg" alt="Luxury Showpiece" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Crystal Swan Showpiece</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,899</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Crystal Showpiece', price:1899,image:'assets/images/gifts/Luxury Showpiece.jpg'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Crystal Showpiece', price:1899,image:'assets/images/gifts/Luxury Showpiece.jpg'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
    





                <div class="col-lg-3 col-md-6 product-item" data-for="groom">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/gifts/Men Classic Watch.avif" alt="Men Classic Watch" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Men's Timeless Classic Watch</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹3,999</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Men Classic Watch', price:3999,image:'assets/images/gifts/Men Classic Watch.avif'})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Men Classic Watch', price:3999,image:'assets/images/gifts/Men Classic Watch.avif'}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="groom">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/leather-wallet.jpg" alt="Leather Wallet" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Premium Tan Leather Wallet</h6>
                           
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,299</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Leather Wallet', price:1299,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Leather Wallet', price:1299,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="groom">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/men-analog-watch.jpg" alt="Men Analog Watch" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Sophisticated Analog Watch</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹2,499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Men Analog Watch', price:2499,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Men Analog Watch', price:2499,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="groom">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/photo-mug.jpg" alt="Personalized Photo Mug" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Groom's Personalized Photo Mug</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Personalized Photo Mug', price:499,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Photo Mug', price:499,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>












                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/couple-showpiece.jpg" alt="Couple Showpiece" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Everlasting Love Showpiece</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹2,499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Couple Showpiece', price:2499,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Showpiece', price:2499,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/couple-watch.jpg" alt="Couple Watch Set" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Premium His & Hers Watch Set</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹5,999</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Couple Watch Set', price:5999,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Watch Set', price:5999,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/couple-teddy.jpg" alt="Couple Teddy Set" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Wedding Bride & Groom Teddy</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,599</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Couple Teddy Set', price:1599,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Teddy Set', price:1599,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/wall-art.jpg" alt="Wall Art Decor" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Infinite Love Wall Art</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,899</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Wall Art Decor', price:1899,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Wall Art Decor', price:1899,image:''}, this)">
                                ♡
                            </button>
                        </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/wedding-frame.jpg" alt="Wedding Photo Frame" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Grand Wedding Gallery Frame</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,299</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Wedding Photo Frame', price:1299,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Wedding Photo Frame', price:1299,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="couple">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/couple-cake.jpg" alt="Designer Wedding Cake" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Deluxe 2-Tier Celebration Cake</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹2,999</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Couple Wedding Cake', price:2999,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Wedding Cake', price:2999,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>





                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/chocolate-bliss.jpg" alt="Chocolate Bliss Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Chocolate Bliss Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,299</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Chocolate Bliss Hamper', price:1299,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Bliss Hamper', price:1299,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/luxury-chocolate.jpg" alt="Luxury Chocolate Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Luxury Chocolate Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,899</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Luxury Chocolate Hamper', price:1899,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Luxury Chocolate Hamper', price:1899,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/romantic-roses.jpg" alt="Romantic Roses Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Romantic Roses Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,499</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Romantic Roses Hamper', price:1499,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Romantic Roses Hamper', price:1499,image:''}, this)">
                                ♡
                            </button>
                        </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/dry-fruit-hamper.jpg" alt="Classic Dry Fruit Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Classic Dry Fruit Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹999</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Classic Dry Fruit Hamper', price:999,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Classic Dry Fruit Hamper', price:999,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/mithai-hamper.jpg" alt="Traditional Mithai Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Traditional Mithai Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹799</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Traditional Mithai Hamper', price:799,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Traditional Mithai Hamper', price:799,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/sweet-box.jpg" alt="Premium Sweet Box Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Premium Sweet Box Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,199</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Premium Sweet Box Hamper', price:1199,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Premium Sweet Box Hamper', price:1199,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/mixed-bloom.jpg" alt="Mixed Bloom Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Mixed Bloom Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹1,599</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Mixed Bloom Hamper', price:1599,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Mixed Bloom Hamper', price:1599,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/dry-cake.jpg" alt="Dry Cake Hamper" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Dry Cake Hamper</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹649</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Dry Cake Hamper', price:649,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Dry Cake Hamper', price:649,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 product-item" data-for="hampers">
                    <div class="product-card p-3 shadow-sm border rounded">
                        <div class="img-zoom-wrap mb-3">
                            <img src="assets/images/choco-flower.jpg" alt="Chocolate & Flowers Combo" class="img-fluid rounded">
                        </div>
                        <div class="text-center">
                            <h6 class="fw-normal">Chocolate & Flowers Combo</h6>
                            <p class="fw-bold mb-3" style="color: var(--royal-gold);">₹2,199</p>
                            <div class="product-actions">
                            <button class="cart-btn" onclick="addToCart({name:'Chocolate & Flowers Combo', price:2199,image:''})">Add to Cart</button>
                            <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate & Flowers Combo', price:2199,image:''}, this)">
                                ♡
                            </button>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
    </main>

    <script>
 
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

document.addEventListener('DOMContentLoaded', () => {
    updateNavbarCounts();
    // Pre-fill hearts if already in wishlist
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

        // Function for category filtering
        function filterProducts(category) {
            const products = document.querySelectorAll('.product-item');
            products.forEach(product => {
                const productCategory = product.getAttribute('data-for');
                if (category === 'all' || productCategory === category) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
            document.getElementById('collection').scrollIntoView({ behavior: 'smooth' });
        }
    
        // Initialize counts and heart icons when the page loads
    
        function filterProducts(category, element) {
    // 1. Update UI: Manage the 'active' class on the new cards
    document.querySelectorAll('.recipient-box-pro').forEach(card => {
        card.classList.remove('active');
    });
    
    // Add active class if the function was called by clicking a card
    if (element) {
        element.classList.add('active');
    }

    // 2. Existing Filter Logic: Find and display products
    const products = document.querySelectorAll('.product-item');
    products.forEach(product => {
        const productCategory = product.getAttribute('data-for');
        if (category === 'all' || productCategory === category) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });

    // Optional: Smooth scroll to collection after filtering
    const collection = document.getElementById('collection');
    if (collection) {
        collection.scrollIntoView({ behavior: 'smooth' });
    }
}
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}