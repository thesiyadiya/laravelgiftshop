{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anniversary Collection | GiftShop Premium</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
/* કાર્ડને વ્યવસ્થિત દેખાડવા માટે */
.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 8px;
    padding: 15px;
    height: 100%;
    display: flex;
    flex-direction: column;
    text-align: center;
    transition: transform 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* બટન્સ સેટિંગ */
.product-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto; /* બટન્સને નીચે રાખશે */
    padding-top: 15px;
    gap: 8px;
}

.cart-btn {
    flex: 1;
    background-color: #ff4081;
    color: white;
    border: none;
    padding: 10px 5px;
    border-radius: 5px;
    font-weight: 600;
    cursor: pointer;
}

.wishlist-btn {
    background: white;
    border: 1px solid #ddd;
    color: #ff4081;
    font-size: 22px;
    padding: 2px 12px;
    border-radius: 5px;
    cursor: pointer;
}

/* હોરિઝોન્ટલ સ્ક્રોલબાર હટાવવા માટે */
body {
    overflow-x: hidden;
}

/* બર્થડે ગિફ્ટ જેવું જ કાર્ડ સેટિંગ */
.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 8px;
    padding: 10px;
    height: 100%; /* કાર્ડની હાઈટ સરખી રાખશે */
    display: flex;
    flex-direction: column;
    text-align: center;
}

.img-box {
    height: 180px;
    overflow: hidden;
    margin-bottom: 10px;
}

.img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-title {
    font-size: 14px;
    font-weight: 600;
    height: 40px; /* ટાઈટલ માટે ફિક્સ જગ્યા */
    overflow: hidden;
    margin-bottom: 5px;
}

.price {
    font-size: 16px;
    color: #e91e63;
    font-weight: bold;
    margin-bottom: 10px;
}

.product-actions {
    display: flex;
    gap: 5px;
    margin-top: auto; /* બટન્સને હંમેશા નીચે રાખશે */
}

.cart-btn {
    flex-grow: 1;
    background: #e91e63;
    color: #fff;
    border: none;
    padding: 8px;
    border-radius: 4px;
    font-size: 13px;
}

.wishlist-btn {
    background: #f8f9fa;
    border: 1px solid #ddd;
    padding: 5px 10px;
    border-radius: 4px;
    cursor: pointer;
}

/* ટેક્સ્ટ અને બટન એરિયા */
.product-info {
    padding: 12px;
    flex-grow: 1; /* બાકીની વધારાની જગ્યા આ લઈ લેશે */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-title {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    /* જો નામ લાંબુ હોય તો ૨ લાઈન પછી '...' કરી નાખશે */
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    height: 40px; 
}

.price {
    font-size: 18px;
    color: #e91e63;
    font-weight: bold;
}

.cart-btn {
    width: 100%;
    background: #e91e63;
    color: white;
    border: none;
    padding: 8px;
    border-radius: 4px;
    margin-top: 10px;
    font-weight: 500;
}
/* NAVBAR CONTAINER & STICKY BEHAVIOR */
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















/* NAVBAR BASE */
.main-nav {
  background: #fff;
  border-bottom: 1px solid #eee;
  position: sticky;
  top: 0;
  z-index: 9999;
}

.nav-container {
  max-width: 1400px;
  margin: auto;
  display: flex;
  align-items: center;
  padding: 1px 2px;
}

/* LOGO */
.logo img {
  height: 45px;
}

/* CENTER MENU */
.nav-links {
  list-style: none;
  display: flex;
  gap: 45px;
  margin: 0 auto;
  padding: 0;
}

.nav-links li a {
  text-decoration: none;
  font-size: 15px;
  font-weight: 600;
  color: #333;
}

/* ACTIVE PAGE */
.active-page {
  position: relative;
  color: #d15a6e !important;
}

.active-page::after {
  content: "";
  position: absolute;
  width: 100%;
  height: 2px;
  background: #cd4057;
  bottom: -6px;
  left: 0;
}

/* OCCASIONS */
.parent-highlight {
  color: #d13e56 !important;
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
  z-index: 10000;
}

.nav-dropdown:hover .dropdown-menu-custom {
  display: block;
}

.dropdown-menu-custom li {
  list-style: none;
}

.dropdown-menu-custom li a {
  display: block;
  padding: 10px 15px;
  color: #333;
  text-decoration: none;
}

.dropdown-menu-custom li a:hover {
  background: #f7f7f7;
}

/* ACTIVE DROPDOWN ITEM */
.active-dropdown-item {
  background: #cd4f64;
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
  top: -6px;
  right: -10px;
  background: #c94a6a;
  color: #fff;
  font-size: 10px;
  padding: 2px 6px;
  border-radius: 50%;
}

/* PROFILE */
.profile-circle {
  width: 35px;
  height: 35px;
  background: #cf5151;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}




















        /* Updated Product Card Styles to match birthdaygifts.html */
.product-card {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 8px !important;
  text-align: center;
  height: auto !important;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: .3s;
  position: relative;
}

.product-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,.08);
}

.img-box {
  width: 100%;
  aspect-ratio: 1 / 1;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  margin-bottom: 5px;
  overflow: hidden;
  height: 130px; /* Ensures consistent height across the grid */
}

.img-box img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain; /* Prevents image stretching */
}

.product-title {
  font-size: 0.80rem !important;
  font-weight: 600;
  margin: 5px 0 2px 0 !important;
  height: 15px !important;
  overflow: hidden;
  line-height: 1.2 !important;
}

.price {
  display: inline-block;
  font-size: 0.8rem !important;
  font-weight: 700;
  color: #c94a6a; /* Premium Pink color from birthdaygifts.html */
  margin-bottom: 1px !important;
}


/* --- UPDATED BUTTONS TO MATCH GIFTS.HTML --- */

/* Container: Keeps button and heart on one line */
.product-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2px;      
    width: 100%;
    padding: 0 10px 0;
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

/* Heart Icon Style (No Circle) */
.wishlist-btn {
    position: static !important; /* Removes absolute positioning */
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

      .badge-count {
    /* Keep your existing styles (position, background, etc.) */
    display: none; /* Change 'flex' to 'none' here */
    align-items: center;
    justify-content: center;
}
        :root {
            --luxury-gold: #c5a059;
            --deep-black: #1a1a1a;
            --soft-ivory: #fcfaf7;
        }

        body { background-color: #fff; font-family: 'Segoe UI', serif; color: var(--deep-black); }
/* Reduce the gap between the icons */
.nav-right {
    display: flex;
    align-items: center;
    gap: 10px; /* Decreased from 20px to 10px to bring them closer */
    margin-left: 15px;
}

.nav-right a {
    position: relative;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    margin-right: 5px; /* Decreased from 15px to 5px */
}

/* Optional: Adjust icon size for better proportion */
.nav-right i {
    font-size: 20px; /* Slightly smaller to look cleaner with less space */
    color: #333;
}

.badge-count {
    position: absolute;
    top: -8px; 
    right: -12px;
    background-color: #dc5e5e; /* Matches your premium pink theme */
    color: white;
    font-size: 11px;
    font-weight: bold;
    width: 16px; /* Fixed width for perfect circle */
    height: 16px; /* Fixed height for perfect circle */
    border-radius: 50%;
    
    /* FIX: This section centers the number */
    display: flex; 
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 10;
    line-height: 1; /* Prevents text from shifting down */
    padding: 0; /* Ensures padding doesn't push the number off-center */
}

        /* --- PROFESSIONAL HERO SECTION --- */
        .premium-hero {
            height: 80vh;
            background: var(--soft-ivory);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 50px;
        }
        .hero-content { z-index: 5; padding-left: 10%; }
        .hero-title { font-size: 4.5rem; font-weight: 300; line-height: 1; }
        .hero-title span { color: var(--luxury-gold); font-style: italic; }
        
        .hero-image-wrap {
            position: absolute; right: 0; top: 0;
            width: 55%; height: 100%;
            clip-path: polygon(15% 0, 100% 0, 100% 100%, 0% 100%);
        }
        .hero-image-wrap img { width: 100%; height: 100%; object-fit: cover; }

        /* --- RECIPIENT BOXES (MIXED) --- */
        .recipient-box-pro {
            background: #fff; border: 1px solid #eee; padding: 25px; border-radius: 0;
            display: flex; align-items: center; gap: 15px; cursor: pointer; transition: 0.4s;
        }
        .recipient-box-pro:hover { 
            border-color: var(--luxury-gold); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transform: translateY(-5px);
        }
        .pro-icon { font-size: 24px; color: var(--luxury-gold); }
        .main-label { font-weight: 600; display: block; }

        /* --- MILESTONE CIRCLES --- */
        .milestone-circle {
            width: 110px; height: 110px; border: 1px solid #e0e0e0;
            border-radius: 50%; display: flex; flex-direction: column;
            align-items: center; justify-content: center; cursor: pointer;
            transition: 0.4s; background: white;
        }
        .milestone-circle:hover {
            border-color: var(--luxury-gold);
            background: var(--soft-ivory);
        }
        .milestone-circle span { font-weight: bold; font-size: 1.3rem; color: var(--luxury-gold); }

        /* --- PRODUCT CARDS --- */
        .product-card {
            border: none; transition: 0.3s; background: #fff;
            padding: 10px; position: relative;
        }
        .img-container { 
            background: #f4f4f4; overflow: hidden; 
            aspect-ratio: 1/1; margin-bottom: 1px; 
        }
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .product-card:hover img { transform: scale(1.08); }
        
      
        .btn-buy {
            background: rgb(203, 105, 99); color: white;
            border-radius: 0; padding: 10px; width: 100%;
            text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;
        }
        .btn-buy:hover { background: var(--luxury-gold); color: white; }
    </style>
</head>
<body>

    

<style>
    :root {
        --anniv-gold: #c5a059;
        --anniv-dark: #e7e3e3;
    }

    .anniv-compact-hero {
        position: relative;
        height: 60vh; /* Reduced height for a more professional, balanced look */
        min-height: 350px;
        background-color: var(--anniv-dark);
        display: flex;
        align-items: center;
        overflow: hidden;
        color: #fff;
    }

    /* Cinematic Background */
    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.5; /* Subtle and professional */
    }

    /* Gradient overlay to make text pop */
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(116, 114, 114, 0.9) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
        z-index: 2;
    }

    .hero-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 25px;
    }

    .hero-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 5px;
        color: var(--anniv-gold);
        margin-bottom: 15px;
        display: block;
        font-weight: 600;
    }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 5vw, 4rem);
        line-height: 1.1;
        margin-bottom: 20px;
        font-weight: 300;
    }

    .hero-title span {
        display: block;
        color: var(--anniv-gold);
        font-style: italic;
    }

    .hero-lead {
        font-size: 1.05rem;
        max-width: 550px;
        color: rgba(255,255,255,0.7);
        line-height: 1.7;
        margin-bottom: 35px;
        border-left: 2px solid var(--anniv-gold);
        padding-left: 20px;
    }

    .btn-anniv {
        display: inline-block;
        padding: 14px 35px;
        background: var(--anniv-gold);
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s ease;
    }

    

    .btn-anniv:hover {
        background: #fff;
        color: var(--anniv-dark);
        transform: translateY(-3px);
    }
    .milestone-circle.active {
    border-color: var(--luxury-gold) !important;
    background-color: var(--soft-ivory) !important;
    transform: scale(1.1);
}
.milestone-circle:active, .milestone-circle:focus {
    border-color: var(--luxury-gold);
    background: var(--soft-ivory);
    transform: scale(1.05);
}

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
    background: var(--soft-ivory);
    color: var(--luxury-gold);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.pro-text {
    display: flex;
    flex-direction: column;
}

.main-label {
    font-weight: 700;
    font-size: 14px;
    color: #2f2f2f;
    line-height: 1.2;
}

.sub-label {
    font-size: 10px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.recipient-box-pro:hover, 
.recipient-box-pro.active {
    border-color: var(--luxury-gold);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(197, 160, 89, 0.1);
}

.recipient-box-pro.active .pro-icon {
    background: var(--luxury-gold);
    color: #fff;
}
</style>

<header class="anniv-compact-hero">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=2070" alt="Anniversary Love">
    </div>
    <div class="hero-overlay"></div>

    <div class="hero-container">
        <span class="hero-label">The Celebration of Us</span>
        <h1 class="hero-title">
            Honor Your <span>Everlasting Story</span>
        </h1>
        <p class="hero-lead">
            From the paper of your first year to the gold of your fiftieth, explore our 
            signature collection of curated gifts for the journey you share.
        </p>
        <div class="hero-cta">
            <a href="#collection" class="btn-anniv">Explore Anniversary Gifts</a>
        </div>
    </div>
</header>
<div class="container py-4">
    <div class="d-flex align-items-center mb-3">
        <h5 class="fw-bold m-0" style="color: #2f2f2f;">Shop By Recipient</h5>
        <div style="height: 1px; background: #eee; flex-grow: 1; margin-left: 20px;"></div>
    </div>
    
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3 col-lg-2">
            <div class="recipient-box-pro filter-card active" onclick="filterProducts({occasion:'anniversary'}, this)">
                <div class="pro-icon"><i class="bi bi-grid-fill"></i></div>
                <div class="pro-text">
                    <span class="main-label">All Gifts</span>
                    <span class="sub-label">Collection</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-lg-2">
            <div class="recipient-box-pro filter-card" onclick="filterProducts({occasion:'anniversary', forWhom:'him'}, this)">
                <div class="pro-icon"><i class="bi bi-person-standing"></i></div>
                <div class="pro-text">
                    <span class="main-label">For Him</span>
                    <span class="sub-label">Gentleman</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-lg-2">
            <div class="recipient-box-pro filter-card" onclick="filterProducts({occasion:'anniversary', forWhom:'her'}, this)">
                <div class="pro-icon"><i class="bi bi-person-standing-dress"></i></div>
                <div class="pro-text">
                    <span class="main-label">For Her</span>
                    <span class="sub-label">Lady</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-lg-2">
            <div class="recipient-box-pro filter-card" onclick="filterProducts({occasion:'anniversary', forWhom:'couple'}, this)">
                <div class="pro-icon"><i class="bi bi-people"></i></div>
                <div class="pro-text">
                    <span class="main-label">For Couple</span>
                    <span class="sub-label">Perfect Pair</span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3 col-lg-2">
            <div class="recipient-box-pro filter-card" onclick="filterProducts({occasion:'anniversary', forWhom:'parents'}, this)">
                <div class="pro-icon"><i class="bi bi-house-heart"></i></div>
                <div class="pro-text">
                    <span class="main-label">For Parents</span>
                    <span class="sub-label">Keepsakes</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="anniversary-products py-5">
    <div class="container"> {{-- આ સાઈડમાં સ્પેસ આપશે --}}
        <div class="row g-4" id="productGrid"> {{-- g-4 થી કાર્ડ્સ વચ્ચે સરખી ગેપ રહેશે --}}
            @foreach($products as $product)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
                 data-sub="{{ strtolower($product->sub_category) }}" 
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
                            id: '{{$product->id}}', 
                            name: '{{$product->name}}', 
                            price: {{$product->price}}, 
                            image: '{{asset($product->image)}}'
                        })">Add to Cart</button>

                        {{-- Wishlist (ડાયનેમિક ડેટા સાથે) --}}
                        <button class="wishlist-btn" onclick="toggleWishlist({
                            id: '{{$product->id}}',
                            name: '{{$product->name}}', 
                            price: {{$product->price}}, 
                            image: '{{asset($product->image)}}'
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



    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="25th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Designer Wedding Cake.jpg" alt="Designer Wedding Cake">
            </div>
            <h4 class="product-title">Designer Wedding Cake</h4>
            <div class="price">₹1,499</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Designer Wedding Cake', price:1499, image:'assets/images/wedding-cake.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Designer Wedding Cake', price:1499, image:'assets/images/wedding-cake.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Wedding Photo Frame.webp" alt="Wedding Photo Frame">
            </div>
            <h4 class="product-title">Wedding Photo Frame</h4>
            <div class="price">₹1,299</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Wedding Photo Frame', price:1299, image:'assets/images/wedding-frame.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Wedding Photo Frame', price:1299, image:'assets/images/wedding-frame.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="10th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Couple Showpiece.webp" alt="Couple Showpiece">
            </div>
            <h4 class="product-title">Couple Showpiece</h4>
            <div class="price">₹1,599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Couple Showpiece', price:1599, image:'assets/images/couple-showpiece.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Showpiece', price:1599, image:'assets/images/couple-showpiece.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Couple Teddy Set.avif" alt="Couple Teddy Set">
            </div>
            <h4 class="product-title">Couple Teddy Set</h4>
            <div class="price">₹1,099</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Couple Teddy Set', price:1099, image:'assets/images/couple-teddy.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Teddy Set', price:1099, image:'assets/images/couple-teddy.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="25th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Couple Watch Set.webp" alt="Couple Watch Set">
            </div>
            <h4 class="product-title">Couple Watch Set</h4>
            <div class="price">₹2,999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Couple Watch Set', price:2999, image:'assets/images/couple-watch.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Couple Watch Set', price:2999, image:'assets/images/couple-watch.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="her" data-sub="10th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/White Orchid Bouquet.webp" alt="White Orchid Bouquet">
            </div>
            <h4 class="product-title">White Orchid Bouquet</h4>
            <div class="price">₹999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'White Orchid Bouquet', price:999, image:'assets/images/white-orchid.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'White Orchid Bouquet', price:999, image:'assets/images/white-orchid.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="parents" data-sub="50th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Luxury Showpiece.jpg" alt="Luxury Showpiece">
            </div>
            <h4 class="product-title">Luxury Showpiece</h4>
            <div class="price">₹1,499</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Luxury Showpiece', price:1499, image:'assets/images/luxury-showpiece.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Luxury Showpiece', price:1499, image:'assets/images/luxury-showpiece.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="parents" data-sub="25th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Custom Name Plate.jpg" alt="Custom Name Plate">
            </div>
            <h4 class="product-title">Custom Name Plate</h4>
            <div class="price">₹899</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Custom Name Plate', price:899, image:'assets/images/name-plate.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Custom Name Plate', price:899, image:'assets/images/name-plate.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="her" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Red Rose Bouquet.jpg" alt="Red Rose Bouquet">
            </div>
            <h4 class="product-title">Red Rose Bouquet</h4>
            <div class="price">₹999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Red Rose Bouquet', price:999, image:'assets/images/red-rose-bouquet.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Red Rose Bouquet', price:999, image:'assets/images/red-rose-bouquet.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Valentine Teddy.jpg" alt="Valentine Teddy">
            </div>
            <h4 class="product-title">Valentine Teddy</h4>
            <div class="price">₹799</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Valentine Teddy', price:799, image:'assets/images/valentine-teddy.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Valentine Teddy', price:799, image:'assets/images/valentine-teddy.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="10th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Premium Chocolate Gift.jpg" alt="Premium Chocolate Gift">
            </div>
            <h4 class="product-title">Premium Chocolate Gift</h4>
            <div class="price">₹599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Premium Chocolate Gift', price:599, image:'assets/images/premium-chocolates.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Premium Chocolate Gift', price:599, image:'assets/images/premium-chocolates.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Chocolate Bliss Hamper.jpg" alt="Chocolate Bliss Hamper">
            </div>
            <h4 class="product-title">Chocolate Bliss Hamper</h4>
            <div class="price">₹999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Chocolate Bliss Hamper', price:999, image:'assets/images/chocolate-bliss.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Bliss Hamper', price:999, image:'assets/images/chocolate-bliss.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="10th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Luxury Chocolate Hamper.jpg" alt="Luxury Chocolate Hamper">
            </div>
            <h4 class="product-title">Luxury Chocolate Hamper</h4>
            <div class="price">₹1,999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Luxury Chocolate Hamper', price:1999, image:'assets/images/luxury-chocolate.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Luxury Chocolate Hamper', price:1999, image:'assets/images/luxury-chocolate.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="her" data-sub="1st">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Rose Delight Hamper.jpg" alt="Rose Delight Hamper">
            </div>
            <h4 class="product-title">Rose Delight Hamper</h4>
            <div class="price">₹1,199</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Rose Delight Hamper', price:1199, image:'assets/images/rose-delight.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Rose Delight Hamper', price:1199, image:'assets/images/rose-delight.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="her" data-sub="25th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Orchid Elegance Hamper.jpeg" alt="Orchid Elegance Hamper">
            </div>
            <h4 class="product-title">Orchid Elegance Hamper</h4>
            <div class="price">₹1,599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Orchid Elegance Hamper', price:1599, image:'assets/images/orchid-elegance.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Orchid Elegance Hamper', price:1599, image:'assets/images/orchid-elegance.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-occasion="anniversary" data-for="couple" data-sub="50th">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Romance Combo.webp" alt="Romance Combo Hamper">
            </div>
            <h4 class="product-title">Romance Combo Hamper</h4>
            <div class="price">₹2,199</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Romance Combo Hamper', price:2199, image:'assets/images/romance-combo.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Romance Combo Hamper', price:2199, image:'assets/images/romance-combo.jpg'}, this)">
                ♡
            </button>
            </div>
        </div>
    </div>
</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
   
       
    // 1. FILTER FUNCTIONALITY
   function filterProducts({occasion = null, forWhom = null, sub = null}) {
    const products = document.querySelectorAll('.product-item');
    
    // Update active UI state for milestone circles
    if (sub) {
        document.querySelectorAll('.milestone-circle').forEach(c => c.style.borderColor = '#e0e0e0');
        event.currentTarget.style.borderColor = 'var(--luxury-gold)';
    }

    products.forEach(product => {
        let isVisible = true;

        // 1. Filter by Occasion (Anniversary)
        if (occasion && product.getAttribute('data-occasion') !== occasion) {
            isVisible = false;
        }

        // 2. Filter by Recipient (Couple, Him, Her, Parents)
        if (forWhom && product.getAttribute('data-for') !== forWhom) {
            isVisible = false;
        }

        // 3. Filter by Milestone Year (The fix for your current issue)
        if (sub && product.getAttribute('data-sub') !== sub) {
            isVisible = false;
        }

        product.style.display = isVisible ? "block" : "none";
    });

    // Scroll to collection to show results
    document.getElementById('collection').scrollIntoView({ behavior: 'smooth' });
}



    // 3. WISHLIST LOGIC
    document.addEventListener('DOMContentLoaded', () => {
    // 1. Initial Badge Update
    updateNavbarCounts();

    // 2. Fill hearts for items already in wishlist
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-card').forEach(card => {
        const productName = card.querySelector('.product-title').innerText;
        const heartBtn = card.querySelector('.wishlist-btn');
        if (wishlist.some(item => item.name === productName)) {
            heartBtn.classList.add('active');
            heartBtn.innerText = "♥"; // Filled heart
        }
    });
});

// --- TOGGLE WISHLIST ---
function toggleWishlist(product, buttonElement) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const index = wishlist.findIndex(item => item.name === product.name);

    if (index > -1) {
        wishlist.splice(index, 1);
        buttonElement.classList.remove('active');
        buttonElement.innerText = "♡";
        showToast("Removed from Wishlist");
    } else {
        wishlist.push({
            name: product.name,
            price: Number(product.price),
            image: product.image || ""
        });
        buttonElement.classList.add('active');
        buttonElement.innerText = "♥";
        showToast("Added to Wishlist ❤️");
    }

    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateNavbarCounts();
}

// --- ADD TO CART ---
function addToCart(product) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const index = cart.findIndex(item => item.name === product.name);

    if (index > -1) {
        cart[index].qty += 1;
    } else {
        cart.push({ ...product, qty: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateNavbarCounts();
    showToast(`${product.name} added to cart! 🍰`);
}

// --- UPDATE BADGES ---
function updateNavbarCounts() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    const cartBadge = document.getElementById('cartCount');
    const wishlistBadge = document.getElementById('wishlistCount');

    if (cartBadge) {
        const totalQty = cart.reduce((sum, item) => sum + (Number(item.qty) || 1), 0);
        cartBadge.innerText = totalQty;
        cartBadge.style.display = totalQty > 0 ? "flex" : "none";
    }

    if (wishlistBadge) {
        wishlistBadge.innerText = wishlist.length;
        wishlistBadge.style.display = wishlist.length > 0 ? "flex" : "none";
    }
}

// Simple Toast function (if not already in your file)
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}


    document.addEventListener('DOMContentLoaded', updateNavbarCounts);
function filterProducts({occasion = null, forWhom = null, sub = null}) {
    const products = document.querySelectorAll('.product-item');

    products.forEach(product => {
        let isVisible = true;

        // Filter by Year (1st, 10th, 25th, 50th)
        if (sub && product.getAttribute('data-sub') !== sub) {
            isVisible = false;
        }

        // Filter by Recipient (Him, Her, etc.)
        if (forWhom && product.getAttribute('data-for') !== forWhom) {
            isVisible = false;
        }

        // Apply visibility
        product.style.display = isVisible ? "block" : "none";
    });

    // Optional: Scroll to collection after clicking
    document.getElementById('collection').scrollIntoView({ behavior: 'smooth' });
}

function filterProducts({occasion = null, forWhom = null, sub = null}, element = null) {
    // UI: Manage active class
    if (element) {
        document.querySelectorAll('.recipient-box-pro').forEach(card => {
            card.classList.remove('active');
        });
        element.classList.add('active');
    }

    const products = document.querySelectorAll('.product-item');

    products.forEach(product => {
        let isVisible = true;

        // Filter by Year
        if (sub && product.getAttribute('data-sub') !== sub) {
            isVisible = false;
        }

        // Filter by Recipient
        if (forWhom && product.getAttribute('data-for') !== forWhom) {
            isVisible = false;
        }

        product.style.display = isVisible ? 'block' : 'none';
    });
}
document.addEventListener('DOMContentLoaded', () => {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-item').forEach(item => {
        const productName = item.querySelector('.product-title').innerText;
        const btn = item.querySelector('.wishlist-btn');
        
        if (wishlist.some(fav => fav.name === productName)) {
            btn.classList.add('active');
            btn.innerText = "♥"; // ભરેલું હાર્ટ
        }
    });
});
    </script>
</body>
</html>


@endsection {{-- 3. Content section puro karo --}}