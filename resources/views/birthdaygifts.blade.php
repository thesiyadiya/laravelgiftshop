{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Boutique | GiftShop Premium</title>
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>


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










        /* Create the underline for the active Occasions link */
.nav-links li a.active-page {
    position: relative;
    color: #d15a6e !important; /* Ensure the text is pink */
}

.nav-links li a.active-page::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 2px;           /* Thickness of the underline */
    background-color: #cd4057; /* Underline color */
    bottom: -5px;          /* Distance below the text */
    left: 0;
    border-radius: 2px;    /* Optional: rounds the edges of the line */
}

/* Optional: Add a hover effect for other links to show a similar line */

/* Layout Alignment to match Index.html */
.nav-container {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    padding: 10px 20px;
}

.logo-section { flex: 1; display: flex; justify-content: flex-start; }
.nav-right { flex: 1; display: flex; justify-content: flex-end; gap: 20px; align-items: center; }

/* The Menu (Center) */
.nav-links {
    flex: 2;
    display: flex;
    justify-content: center;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 45px; /* Same gap as Index */
}

.nav-links li a {
    font-size: 15px; /* Same font size as Index */
    font-weight: 600;
    color: #333;
    text-decoration: none;
}

/* HIGHLIGHTS */
.parent-highlight {
    color: #d13e56 !important; /* Occasions text color */
}

.dropdown-menu-custom li a.active-dropdown-item {
    background-color: #cd4f64 !important; /* Birthday pink background */
    color: white !important;
    font-weight: bold;
    border-radius: 4px;
}

/* Profile Circle */
.profile-circle {
    width: 35px;
    height: 35px;
    background: #d83939;
    color: #a75361;
    border: 1px solid #be5566;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}








/* Updated Product Card Styles from gifts.html */
.product-card {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 8px;
  text-align: center;
  height: 100%;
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
  margin-bottom: 0px;
  overflow: hidden;
  height: 130px; /* Ensures consistent height */
}

.img-box img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

.product-title {
  font-size: 14px;
  font-weight: 600;
  margin: 5px 0 2px 0 !important;
  height: 20px; /* Allows for 2 lines of text */
  overflow: hidden;
  line-height: 1.2;
}

.price {
  display: inline-block;
  font-size: 14px;
  font-weight: 500;
  color: #333;
  margin-bottom: 5px;
}


      /* NAVBAR BASE */
.main-nav {
    background: #ffffff;
    border-bottom: 1px solid #eee;
    padding: 15px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
}

/* LOGO */
.logo img {
    height: 45px;
    width: auto;
}






/* RIGHT SECTION (Icons & Buttons) */
.nav-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.nav-icon {
    text-decoration: none;
    color: #333;
    font-size: 20px;
    position: relative;
    display: flex;
    align-items: center;
}

.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: var(--premium-pink);
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 50%;
}

/* BUTTONS */
.btn-outline-custom {
    padding: 8px 20px;
    border: 1px solid var(--premium-pink);
    color: var(--premium-pink);
    text-decoration: none;
    border-radius: 50px;
    font-size: 14px;
    transition: 0.3s;
}

.btn-outline-custom:hover {
    background: var(--premium-pink);
    color: #fff;
}

.btn-fill-custom {
    padding: 8px 20px;
    background: var(--premium-pink);
    color: #fff;
    text-decoration: none;
    border-radius: 50px;
    font-size: 14px;
    border: 1px solid var(--premium-pink);
    transition: 0.3s;
}

.btn-fill-custom:hover {
    background: #a83854;
    border-color: #a83854;
}
        :root {
            --premium-pink: #c94a6a;
            --soft-cream: #fffaf7;
            --dark-accent: #2f2f2f;
        }

        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; color: #333; }

        /* --- HERO STYLES --- */
       /* Unique Hero Container */
.bday-hero-unique {
    padding: 60px 0;
    background: #fff;
}

.hero-content-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 400px;
}

/* Image box that takes up the right side */
.hero-image-box {
    width: 70%;
    margin-left: auto;
    height: 400px;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.hero-image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* THE UNIQUE ELEMENT: The Glass Card */
.hero-glass-card {
    position: absolute;
    left: 0;
    width: 450px;
    background: rgba(230, 213, 213, 0.85);
    backdrop-filter: blur(15px); /* Frosted glass effect */
    padding: 40px;
    border-radius: 25px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    z-index: 2;
}

.unique-title {
    font-size: 3rem;
    font-weight: 900;
    color: #2d3436;
    line-height: 1.1;
    margin-bottom: 15px;
}

.unique-title span {
    color: #c94a6a; /* Your signature pink */
    background: linear-gradient(to right, #c94a6a, #ff7675);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Boutique-style Button */
.btn-unique {
    display: inline-block;
    background: #2d3436; /* Dark slate for contrast */
    color: white;
    padding: 12px 30px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-unique:hover {
    background: #c94a6a;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(201, 74, 106, 0.2);
    color: white;
}

.mesh-badge {
    background: #ffeef2;
    color: #c94a6a;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 15px;
    display: inline-block;
}

/* Responsive adjustment for Mobile */
@media (max-width: 768px) {
    .hero-image-box { width: 100%; height: 300px; }
    .hero-glass-card { 
        position: relative; 
        width: 100%; 
        margin-top: -50px; 
        padding: 30px;
    }
}
        /* --- RECIPIENT BOXES --- */
        .recipient-box-pro {
            background: #fff; border: 1px solid #f2f2f2; padding: 15px; border-radius: 12px;
            display: flex; align-items: center; gap: 12px; cursor: pointer; transition: 0.3s;
        }
        .pro-icon {
            width: 45px; height: 45px; background: var(--soft-cream); color: var(--premium-pink);
            border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .main-label { font-weight: 700; font-size: 14px; color: var(--dark-accent); display: block; }
        .sub-label { font-size: 10px; color: #999; text-transform: uppercase; }
        .recipient-box-pro:hover { border-color: var(--premium-pink); transform: translateY(-3px); box-shadow: 0 5px 15px rgba(201, 74, 106, 0.1); }
        .recipient-box-pro:hover .pro-icon { background: var(--premium-pink); color: #fff; }

        /* --- SHOP BY AGE CUSTOM STYLES --- */
        .text-pink { color: var(--premium-pink); }
        .age-card { transition: 0.3s; border: none; }
        .age-card:hover { transform: scale(1.02); }

        /* --- PILLS & CARDS --- */
        .filter-scroll-wrapper { display: flex; gap: 15px; overflow-x: auto; padding: 20px 0; scrollbar-width: none; }
        .category-pill { background: white; border: 1px solid #ddd; padding: 10px 20px; border-radius: 50px; cursor: pointer; white-space: nowrap; font-weight: 600; }
        .category-pill.active { background: var(--premium-pink); color: white; border-color: var(--premium-pink); }
        .bday-card { background: white; border-radius: 20px; overflow: hidden; border: 1px solid #eee; transition: 0.4s; height: 100%; }
        .img-wrapper { height: 250px; overflow: hidden; }
        .img-wrapper img { width: 100%; height: 100%; object-fit: cover; }


        .active-filter {
    border-color: #c94a6a !important;
    background-color: #fffafb !important;
    box-shadow: 0 4px 10px rgba(201, 74, 106, 0.1);
}
.filter-card { cursor: pointer; transition: 0.3s ease; }
.filter-card:hover { transform: translateY(-3px); }

/* Professional Wishlist Button Styling */
/* Ensure the image container allows absolute positioning */
.img-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 10px 10px 0 0; /* Match card corners */
}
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
/* This targets the button when the 'active' class is added via JS */
.wishlist-btn.active {
    color: #c94a6a !important; /* Your signature pink/red color */
    transform: scale(1.2);
    font-weight: bold;
}
/* Ensure Icons are Black/Dark Grey */
.nav-right a {
    text-decoration: none;
    color: #333 !important; /* Forces the icon to be dark instead of blue */
    font-size: 22px;
    position: relative;
    display: flex;
    align-items: center;
}

/* Ensure Badges are Red/Pink and Circular */
.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* This is your --premium-pink */
    color: white;
    font-size: 11px;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    z-index: 10;
}





    /* Square Grid Setup */
    .bday-card {
        background: white;
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        padding: 6px;
        height: 90%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .bday-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    /* THE SQUARE IMAGE FIX */
    .img-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1; /* Forces square shape */
        background: #f9f9f9;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        margin-bottom: 10px;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Fills square perfectly */
    }

    /* Text & Price Styling */
    .bday-card h6 {
        font-size: 0.75rem;
        font-weight: 600;
        height: 34px; /* Fixes title to 2 lines */
        overflow: hidden;
        margin-bottom: 4px;
        text-align: center;
        color: #333;
    }

    .text-pink {
        color: #c94a6a;
        font-weight: 700;
        font-size: 0.9rem;
        text-align: center;
        margin-bottom: 10px;
    }

    .btn-add-cart {
        background: #c94a6a;
        color: white;
        border: none;
        width: 100%;
        padding: 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-top: auto;
    }

    .wishlist-btn {
        position: absolute; top: 8px; right: 8px;
        background: white; border: none; width: 28px; height: 28px;
        border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        color: #ccc; display: flex; align-items: center; justify-content: center;
        z-index: 5;
    }
    .wishlist-btn.active i { color: #c94a6a; }






.img-wrapper {
    width: 100%;
    /* aspect-ratio ને 1/1 થી બદલીને 4/3 અથવા 3/2 કરો */
    aspect-ratio: 1 / 1; 
    background: #f9f9f9;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    margin-bottom: 5px; /* ગેપ ઓછો કરવા માટે */
}

.img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* આનાથી ઇમેજ ખેંચાશે નહીં પણ બરાબર સેટ થશે */
}

/* કાર્ડની ઊંચાઈ પણ ઓછી કરો */
.bday-card {
    padding: 8px !important;
    height: auto !important; /* height: 100% કાઢી નાખવું જો કાર્ડ બહુ લાંબુ લાગતું હોય */
}

/* પ્રોડક્ટનું નામ નાનું કરવા માટે */
.bday-card h6 {
    font-size: 0.80rem !important; /* ફોન્ટ સાઈઝ ઘટાડી */
    height: 15px !important; /* નામ માટેની જગ્યા ફિક્સ કરી */
    line-height: 1.2 !important;
    margin-bottom: 0px !important;
}

/* કિંમત (Price) નાની કરવા માટે */
.text-pink {
    font-size: 0.8rem !important;
    margin-bottom: 1px !important;
    
}

/* બટનને નાનું અને કોમ્પેક્ટ કરવા માટે */
.btn-add-cart {
    padding: 4px 0 !important; /* બટનની જાડાઈ ઘટાડી */
    font-size: 10px !important; /* બટનના અક્ષર નાના કર્યા */
    border-radius: 4px !important;
}




/* NAVBAR FIX */
.main-nav {
  position: sticky;
  top: 0;
  z-index: 9999;
}

/* OCCASIONS DROPDOWN FIX */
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
  display: none;
  z-index: 10001;
}

.nav-dropdown:hover .dropdown-menu-custom,
.dropdown-menu-custom:hover {
  display: block;
}

.dropdown-menu-custom::before {
  content: "";
  position: absolute;
  top: -10px;
  left: 0;
  width: 100%;
  height: 10px;
}


.nav-links a.active {
  color: #d63384;
  font-weight: 600;
}

.dropdown-menu-custom a.active {
  background: #f5f5f5;
  color: #d63384;
  font-weight: 600;
}

    </style>
</head>
<body>

    
      
  <header class="bday-hero-unique">
    <div class="container">
        <div class="hero-content-wrapper">
            <div class="hero-image-box">
                <img src="assets/images/gifts/gift.jpg" alt="Birthday Gifts">
            </div>

            <div class="hero-glass-card">
                <div class="mesh-badge">✨ Handpicked</div>
                <h1 class="unique-title">Premium <br><span>Birthday Gifts</span></h1>
                <p>Make their special day unforgettable with our exclusive collection of curated treasures.</p>
                <div class="mt-4">
                    <a href="#productGrid" class="btn-unique">Explore Collection</a>
                </div>
            </div>
        </div>
    </div>
</header>

    <div class="container py-4">
      <div class="d-flex align-items-center mb-3">
          <h5 class="fw-bold m-0" style="color: #2f2f2f;">Shop By Recipient</h5>
          <div style="height: 1px; background: #eee; flex-grow: 1; margin-left: 20px;"></div>
      </div>
      <div class="row g-3 mb-5">
          <div class="col-6 col-md-3">
              <div class="recipient-box-pro filter-card" onclick="setMasterFilter('for', 'him', this)">
                  <div class="pro-icon"><i class="bi bi-person-standing"></i></div>
                  <div class="pro-text"><span class="main-label">For Him</span><span class="sub-label">Gentleman</span></div>
              </div>
          </div>
          <div class="col-6 col-md-3">
              <div class="recipient-box-pro filter-card" onclick="setMasterFilter('for', 'her', this)">
                  <div class="pro-icon"><i class="bi bi-person-standing-dress"></i></div>
                  <div class="pro-text"><span class="main-label">For Her</span><span class="sub-label">Lady</span></div>
              </div>
          </div>
          <div class="col-6 col-md-3">
              <div class="recipient-box-pro filter-card" onclick="setMasterFilter('for', 'kids', this)">
                  <div class="pro-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 256 256">
                    <rect width="256" height="256" fill="none"></rect>
                    <circle cx="128" cy="48" r="24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></circle>
                    <path d="M96,104v48a8,8,0,0,0,8,8h12v56a8,8,0,0,0,8,8h8a8,8,0,0,0,8,-8V160h12a8,8,0,0,0,8,-8V104a16,16,0,0,0,-16,-16H112A16,16,0,0,0,96,104Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"></path>
                </svg>
                  </div>
                  <div class="pro-text"><span class="main-label">For Kids</span><span class="sub-label">Little Ones</span></div>
              </div>
          </div>
          <div class="col-6 col-md-3">
              <div class="recipient-box-pro filter-card" onclick="setMasterFilter('for', 'couple', this)">
                  <div class="pro-icon"><i class="bi bi-people"></i></div>
                  <div class="pro-text"><span class="main-label">For Couple</span><span class="sub-label">Perfect Pair</span></div>
              </div>
          </div>
      </div>
  
    
      <div class="filter-scroll-wrapper mb-4">
          <div class="category-pill active" onclick="setMasterFilter('type', 'all', this)">All Gifts</div>
          <div class="category-pill" onclick="setMasterFilter('type', 'cakes', this)">Cakes</div>
          <div class="category-pill" onclick="setMasterFilter('type', 'combos', this)">Combos</div>
          <div class="category-pill" onclick="setMasterFilter('type', 'personalized', this)">Personalized</div>
      </div>

      <div class="row g-4" id="productGrid">
    @foreach($products as $product)
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
         data-sub="{{ strtolower($product->sub_category) }}" 
         data-for="{{ strtolower($product->forWhom) }}">
        <div class="product-card">
            <div class="img-box">
                <a href="{{ route('product.details', $product->id) }}">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                </a>
            </div>
            
            <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark">
                <h4 class="product-title">{{ $product->name }}</h4>
            </a>
            
            <div class="price">₹{{ number_format($product->price) }}</div>
            
            <div class="product-actions">
    <button type="button" class="cart-btn" onclick="addToBag({{ $product->id }})">
        Add to Bag
    </button>

    <button type="button" class="wishlist-btn" onclick="addToWishlist({{ $product->id }})">
        <i class="fa-regular fa-heart"></i>
    </button>
</div>
        </div>
    </div>
    @endforeach
</div>

        
    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="cakes" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Butterscotch Cake.webp" alt="Butterscotch Bliss Cake">
            </div>
            <h4 class="product-title">Butterscotch Bliss Cake</h4>
            <div class="price">₹749</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Butterscotch Cake', price:749, image:'assets/images/cake2.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Butterscotch Cake', price:749, image:'assets/images/cake2.jpg'}, this)">♡</button>
            </div>
        </div>
    </div>




    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="her,him">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Personalized Photo Mug.png" alt="Personalized Photo Mug">
            </div>
            <h4 class="product-title">Personalized Photo Mug</h4>
            <div class="price">₹399</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Personalized Mug', price:399, image:'assets/images/mug1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Personalized Mug', price:399, image:'assets/images/mug1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="combos" data-for="her">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Red Rose Bouquet.jpg" alt="Red Rose Bouquet">
            </div>
            <h4 class="product-title">Red Rose Bouquet</h4>
            <div class="price">₹599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Rose Bouquet', price:599, image:'assets/images/flowers1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Rose Bouquet', price:599, image:'assets/images/flowers1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="kids">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Soft Teddy Toy.jpg" alt="Cute Teddy Bear">
            </div>
            <h4 class="product-title">Cute Teddy Bear</h4>
            <div class="price">₹599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Teddy Bear', price:599, image:'assets/images/teddy1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Teddy Bear', price:599, image:'assets/images/teddy1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="combos" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Chocolate Bliss Hamper.jpg" alt="Chocolate Bliss Hamper">
            </div>
            <h4 class="product-title">Chocolate Bliss Hamper</h4>
            <div class="price">₹999</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Chocolate Hamper', price:999, image:'assets/images/hamper1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Chocolate Hamper', price:999, image:'assets/images/hamper1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="him">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Men Classic Watch.avif" alt="Men Classic Watch">
            </div>
            <h4 class="product-title">Men Classic Watch</h4>
            <div class="price">₹1299</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Classic Watch', price:1299, image:'assets/images/watch1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Classic Watch', price:1299, image:'assets/images/watch1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="couple">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Custom Photo Frame.webp" alt="Custom Photo Frame">
            </div>
            <h4 class="product-title">Custom Photo Frame</h4>
            <div class="price">₹499</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Photo Frame', price:499, image:'assets/images/frame1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Photo Frame', price:499, image:'assets/images/frame1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="combos" data-for="her">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Chocolate & Flowers Combo.webp" alt="Flowers & Cake Combo">
            </div>
            <h4 class="product-title">Flowers & Chocolate Combo</h4>
            <div class="price">₹1249</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Flowers & Cake', price:1249, image:'assets/images/combo1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Flowers & Cake', price:1249, image:'assets/images/combo1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="combos" data-for="kids">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Birthday Photo Frame.jpg" alt="Birthday Photo Frame">
            </div>
            <h4 class="product-title">Birthday Photo Frame</h4>
            <div class="price">₹849</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Birthday Photo Frame', price:849, image:'assets/images/combo2.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Birthday Photo Frame', price:849, image:'assets/images/combo2.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="him">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Pen.jpg" alt="Name Engraved Pen">
            </div>
            <h4 class="product-title">Name Engraved Pen</h4>
            <div class="price">₹450</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Engraved Pen', price:450, image:'assets/images/personalized1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Engraved Pen', price:450, image:'assets/images/personalized1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Personalized Cushion.webp" alt="Photo LED Cushion">
            </div>
            <h4 class="product-title">Photo  Cushion</h4>
            <div class="price">₹699</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'LED Cushion', price:699, image:'assets/images/personalized2.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'LED Cushion', price:699, image:'assets/images/personalized2.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="cakes" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Black Forest Cake.jpg" alt="Black Forest Cake">
            </div>
            <h4 class="product-title">Black Forest Cake</h4>
            <div class="price">₹599</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Black Forest Cake', price:599, image:'assets/images/cake5.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Black Forest Cake', price:599, image:'assets/images/cake5.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>



    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="him">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Leather Wallet.jpg" alt="Leather Men's Wallet">
            </div>
            <h4 class="product-title">Leather Men's Wallet</h4>
            <div class="price">₹899</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Leather Wallet', price:899, image:'assets/images/wallet1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Leather Wallet', price:899, image:'assets/images/wallet1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="personalized" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/gifts/Decorative Table Lamp.jpg" alt="Rotating Photo Lamp">
            </div>
            <h4 class="product-title">Rotating Photo Lamp</h4>
            <div class="price">₹1499</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Photo Lamp', price:1499, image:'assets/images/lamp1.jpg'})">Add to Cart</button>
            <button class="wishlist-btn" onclick="toggleWishlist({name:'Photo Lamp', price:1499, image:'assets/images/lamp1.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-type="combos" data-for="all">
        <div class="product-card">
            <div class="img-box">
                <img src="assets/images/hampers/Rose Delight Hamper.jpg" alt="Mega Birthday Box">
            </div>
            <h4 class="product-title">Mega Birthday Box</h4>
            <div class="price">₹2499</div>
            <div class="product-actions">
            <button class="cart-btn" onclick="addToCart({name:'Mega Birthday Box', price:2499, image:'assets/images/combo3.jpg'})">Add to Cart</button>
                 <button class="wishlist-btn" onclick="toggleWishlist({name:'Mega Birthday Box', price:2499, image:'assets/images/combo3.jpg'}, this)">♡</button>
        </div>
        </div>
    </div>

    
</div>
          </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ૧. Add to Bag (Cart) ફંક્શન
function addToBag(productId) {
    fetch("{{ route('cart.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => {
        if (response.status === 401) {
            window.location.href = "{{ route('login') }}";
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Added to Bag!',
                text: 'Product has been added to your shopping bag.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            Swal.fire('Error', data.error || 'Something went wrong!', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Unable to add product to bag.', 'error');
    });
}

// ૨. Add to Wishlist ફંક્શન
function addToWishlist(productId) {
    fetch("{{ route('wishlist.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => {
        if (response.status === 401) {
            window.location.href = "{{ route('login') }}";
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            Swal.fire({
                icon: 'success',
                title: data.message, // 'Added to Wishlist' અથવા 'Removed'
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
            
            // જો હાર્ટનો આઈકોન લાલ કરવો હોય તો અહીં બટનનો ક્લાસ બદલી શકાય
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
    <script>
       

      

       let currentFilters = {
    for: 'all',
    type: 'all'
};

function setMasterFilter(category, value, element) {
    // Active class update
    if (category === 'for') {
        document.querySelectorAll('.recipient-box-pro').forEach(el => el.classList.remove('active-filter'));
        element.classList.add('active-filter');
    } else {
        document.querySelectorAll('.category-pill').forEach(el => el.classList.remove('active'));
        element.classList.add('active');
    }

    currentFilters[category] = value;
    applyFilters();
}

function applyFilters() {
    const products = document.querySelectorAll('.product-item');
    
    products.forEach(product => {
        const productFor = product.getAttribute('data-for').toLowerCase();
        const productType = product.getAttribute('data-type').toLowerCase();
        
        const forMatch = currentFilters.for === 'all' || productFor.includes(currentFilters.for) || productFor === 'all';
        const typeMatch = currentFilters.type === 'all' || productType === currentFilters.type;

        if (forMatch && typeMatch) {
            product.style.display = "block";
        } else {
            product.style.display = "none";
        }
    });
}

        // 1. DATA: Add your products from gifts.html and hampers.html here

// Current filter state





// 1. Initialize the filter state
let currentFilters = { for: 'all', age: 'all', type: 'all' };

/**
 * Main function to handle clicks on Recipient, Age, and Category filters.
 */
function setMasterFilter(key, value, element) {
    // UI: Manage active buttons by removing 'active' classes from siblings
    const parent = element.closest('.row') || element.parentElement;
    parent.querySelectorAll('.active-filter, .active').forEach(el => {
        el.classList.remove('active-filter', 'active');
    });

    // Toggle Logic: If clicking the same filter again, reset to 'all'
    if (currentFilters[key] === value && value !== 'all') {
        currentFilters[key] = 'all';
    } else {
        currentFilters[key] = value;
        // Add the appropriate active class based on the filter type
        element.classList.add(key === 'type' ? 'active' : 'active-filter');
    }

    // Apply the combined filtering logic
    applyHTMLFilters();
}

/**
 * Loops through all products and checks if they match all active filters.
 */
 function applyHTMLFilters() {
    const products = document.querySelectorAll('.product-item');
    
    products.forEach(item => {
        // Get tags and split them by comma
        const itemFor = (item.getAttribute('data-for') || '').split(',');
        const itemAge = (item.getAttribute('data-age') || '').split(',');
        const itemType = item.getAttribute('data-type') || 'all';

        // NEW LOGIC:
        // Match if: Filter is 'all' OR the tag specifically matches OR the tag is 'all'
        const matchFor = (currentFilters.for === 'all' || itemFor.includes(currentFilters.for) || itemFor.includes('all'));
        const matchAge = (currentFilters.age === 'all' || itemAge.includes(currentFilters.age) || itemAge.includes('all'));
        
        // Category filter (Cakes, Combos, etc.) usually remains strict
        const matchType = (currentFilters.type === 'all' || itemType === currentFilters.type);

        if (matchFor && matchAge && matchType) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
// Initial Run: Ensure all products are shown correctly when the page loads
document.addEventListener('DOMContentLoaded', () => {
    applyHTMLFilters();
});


// Initialize cart from localStorage so it persists across pages
let cart = JSON.parse(localStorage.getItem('giftCart')) || [];
let wishlist = JSON.parse(localStorage.getItem('giftWishlist')) || [];

// --- Add to Cart Function ---

// --- Save to LocalStorage ---
function saveCart() {
    localStorage.setItem('giftCart', JSON.stringify(cart));
}


// 1. Match the storage key used in your other JS files
const STORAGE_KEY = 'cart'; 

// 2. Updated addToCart function to match common.js expectations
function addToCart(product) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.push(product);
    localStorage.setItem('cart', JSON.stringify(cart));
    alert(product.name + " added to cart!");
    updateNavbarCounts(); // જો નેવબારમાં કાઉન્ટ બતાવતા હોય તો
}

function toggleWishlist(product, element) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const index = wishlist.findIndex(item => item.id === product.id);

    if (index === -1) {
        wishlist.push(product);
        element.classList.add('active');
        element.innerText = "♥";
    } else {
        wishlist.splice(index, 1);
        element.classList.remove('active');
        element.innerText = "♡";
    }
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateNavbarCounts();
}

// 3. Updated updateNavbarCounts to match common.js logic
function updateNavbarCounts() {
    // 1. Get data from localStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    
    // 2. Select the Badge Elements by ID
    const cartBadge = document.getElementById('cartCount');
    const wishlistBadge = document.getElementById('wishlistCount');
    
    // 3. Update Cart Badge
    if (cartBadge) {
        // Calculate total quantity of items in cart
        const totalQty = cart.reduce((sum, item) => sum + (Number(item.qty) || 1), 0);
        cartBadge.innerText = totalQty;
        // Show only if count > 0
        cartBadge.style.display = totalQty > 0 ? "flex" : "none";
    }
    
    // 4. Update Wishlist Badge
    if (wishlistBadge) {
        const totalWish = wishlist.length;
        wishlistBadge.innerText = totalWish;
        // Show only if count > 0
        wishlistBadge.style.display = totalWish > 0 ? "flex" : "none";
    }
}

// Initialize counts when page loads
document.addEventListener('DOMContentLoaded', updateNavbarCounts);

// Simple Toast Notification helper
function showToast(message) {
    const toast = document.createElement('div');
    toast.style.cssText = "position:fixed; bottom:20px; right:20px; background:#c94a6a; color:white; padding:12px 25px; border-radius:50px; z-index:9999; box-shadow:0 4px 15px rgba(0,0,0,0.2);";
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Run on page load
document.addEventListener('DOMContentLoaded', () => {
    updateNavbarCounts();
});




// Update the existing updateNavbarCounts to include wishlist
function updateNavbarCounts() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    
    const cartBadge = document.getElementById('cartCount');
    const wishlistBadge = document.getElementById('wishlistCount');
    
    if (cartBadge) {
        cartBadge.innerText = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
        cartBadge.style.display = cart.length > 0 ? "inline-block" : "none";
    }
    
    if (wishlistBadge) {
        wishlistBadge.innerText = wishlist.length;
        wishlistBadge.style.display = wishlist.length > 0 ? "inline-block" : "none";
    }
}
function createProductCard(product) {
    return `
    <div class="col">
        <div class="product-card">
            <img src="${product.image}" alt="${product.name}">
            <h4>${product.name}</h4>
            <div class="price">₹${product.price}</div>
            <button class="btn-add-cart" onclick="addToCart('${product.name}', ${product.price}, '${product.image}')">
                Add to Cart
            </button>
        </div>
    </div>`;
}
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

document.addEventListener('DOMContentLoaded', () => {
    applyHTMLFilters();
    updateNavbarCounts();

    // Check which products are already in the wishlist and fill their hearts
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-item').forEach(item => {
        const productName = item.querySelector('.product-title').innerText;
        const btn = item.querySelector('.wishlist-btn');
        
        if (wishlist.some(fav => fav.name === productName)) {
            btn.classList.add('active');
            btn.innerText = "♥"; // Set to solid if already in wishlist
        }
    });
});
document.addEventListener('DOMContentLoaded', () => {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    document.querySelectorAll('.product-item').forEach(item => {
        const productName = item.querySelector('.product-title').innerText;
        const btn = item.querySelector('.wishlist-btn');
        
        // જો નામ મેચ થાય તો હાર્ટ લાલ કરી દો
        if (wishlist.some(fav => fav.name === productName)) {
            btn.classList.add('active');
            btn.innerText = "♥"; 
        }
    });
});
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/common.js"></script>
    <script src="assets/js/cart.js"></script> 
    <script src="{{ asset('assets/js/common.js') }}"></script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}