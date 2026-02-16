{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
@php
    if(!isset($wishlistIds)) {
        $wishlistIds = auth()->check() 
            ? \App\Models\Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray() 
            : [];
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta charset="UTF-8">
<title>Gift Hampers | Gift Shop</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Dancing+Script&family=Great+Vibes&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<!-- SAME CSS AS GIFTS.HTML -->
<style>
/* ================= COMMON ================= */
body{font-family:Arial,Helvetica,sans-serif;background:#fafafa}
a{text-decoration:none}



/* ================= MEGA NAV ================= */
.mega-nav{background:#fff;border-bottom:1px solid #eee;position:relative}
.mega-menu{max-width:1200px;margin:auto;display:flex;gap:30px;padding:10px}
.mega-item{cursor:pointer;font-weight:600}
.mega-dropdown{display:none;position:absolute;left:0;width:100%;background:#fff;border-top:1px solid #eee}
.mega-dropdown-inner{max-width:1200px;margin:auto;padding:20px;display:flex;gap:40px}
.mega-dropdown a{display:block;color:#444;margin-bottom:6px}

/* ================= SIDEBAR ================= */
.category-menu{background:#fff;border:1px solid #eee;border-radius:8px;padding:15px}
.category-parent>a{display:flex;justify-content:space-between;font-weight:600;color:#333;padding:10px 0}
.subcategory{display:none;padding-left:15px}
.subcategory a{display:block;color:#666;padding:5px 0}

/* ================= PRODUCT CARD ================= */

.product-card:hover{
 transform:translateY(-6px);
 box-shadow:0 12px 25px rgba(0,0,0,.08);
}
.product-card h4 {
  margin-bottom: 2px;
}

.img-box {
  height: 110px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
}

.img-box img {
  max-height: 90%;
  max-width: 100%;
  object-fit: contain;
}

/* Only the Heart - No Box, No Border, No Circle */
.wishlist-btn {
  position: static !important;
    background: none !important;      /* Removes the background color */
    border: none !important;          /* Removes the black/grey border */
    box-shadow: none !important;      /* Removes any shadow or circle effect */
    color: #b92525 !important;        /* Your brand red */
    font-size: 19px !important;       /* Adjust this to make heart bigger/smaller */
    cursor: pointer;
    padding: 0 !important;            /* Removes inner space */
    width: auto !important;           /* Only as wide as the heart */
    height: auto !important;          /* Only as tall as the heart */
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;       /* Smooth hover effect */
}

/* Optional: Make the heart slightly bigger when you hover over it */
.wishlist-btn:hover {
    transform: scale(1.2);
    color:#b92525 !important;
}
.product-title{
 font-size:14px;
 font-weight:600;
 margin-bottom: 0 !important;
 padding-bottom: 0;
 margin:0 0 0;
 height:15px;
 overflow:hidden;
 line-height: 1;
}
.price{
  display: inline-block;
  margin-top: 0;
  padding-top: 0;
  line-height: 1;
  font-size: 10px;
  font-weight: 500;
}
.price span {
  line-height: 1;
  padding: 0;
  margin: 0;
}
.product-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 2px;            /* Narrow gap */
    margin-top: 0px;     /* Minimal top margin */
    padding-bottom: 2px; /* Minimal bottom margin */
}
/* SAME ADD TO CART AS GIFTS.HTML */
.cart-btn{
  background: transparent;
  color: #b92525;
  border: 1px solid #e0e0e0;

  font-size: 11px;
  padding: 4px 0;
  border-radius: 6px;

  width: 70%;
  margin: 6px auto 0;

  font-weight: 500;
  transition: all 0.25s ease;
}

.cart-btn:hover{
  background: #b92525;
  color: #fff;
  border-color: #b92525;
}





/* ================= GRID ================= */
@media(min-width:992px){
.col-lg-3{flex:0 0 25%;max-width:25%}
}


/* ===== BUILD YOUR OWN HAMPER ===== */
/* Compact Banner Styling */
.premium-banner {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 20px;
    padding: 20px 35px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    transition: all 0.3s ease;
}

/* Adds a subtle red glow effect on hover */
.premium-banner:hover {
    box-shadow: 0 10px 40px rgba(185, 37, 37, 0.08);
    transform: translateY(-2px);
    border-color: #fceaea;
}

/* Background decoration */
.banner-circle {
    position: absolute;
    top: -50px;
    right: -20px;
    width: 120px;
    height: 120px;
    background: rgba(185, 37, 37, 0.03);
    border-radius: 50%;
    z-index: 0;
}

.bg-soft-danger {
    background-color: #fff5f5;
    font-size: 10px;
    letter-spacing: 1px;
    font-weight: 800;
}

.btn-dark-red {
    background: #b92525;
    color: white;
    font-size: 14px;
    font-weight: 600;
    padding: 12px 28px;
    border: none;
    transition: 0.3s;
}

.btn-dark-red:hover {
    background: #8e1c1c;
    color: white;
    box-shadow: 0 5px 15px rgba(185, 37, 37, 0.3);
}

.image-holder {
    filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0px); }
}

/* Responsive adjustment */
@media (max-width: 768px) {
    .premium-banner {
        flex-direction: column;
        text-align: center;
        padding: 25px;
        gap: 20px;
    }
}








/* 1. Bridge the gap between menu and dropdown so it doesn't close */
.mega-parent {
  padding-bottom: 15px !important; 
  margin-bottom: -15px !important;
}

/* 2. Force the pointer hand icon on all menu items */
.mega-toggle, 
.mega-col a, 
.mega-card {
  cursor: pointer !important;
}

/* 3. Ensure the dropdown is on the very top layer */
.mega-dropdown {
  z-index: 9999 !important;
  pointer-events: auto !important;
}

.mega-inner {
  max-width: 1200px;
  margin: auto;
  padding: 40px 0;
  display: flex;
  justify-content: center; /* 🔥 center content */
}

.mega-col {
  min-width: 260px;
}




/* ===== MEGA NAV FIX ===== */
.mega-nav {
  background: #fff;
  border-bottom: 1px solid #eee;
  position: relative;
}

.mega-menu {
  max-width: 1200px;
  margin: auto;
  display: flex;
  justify-content: center;
  gap: 35px;
  padding: 12px 0;
  list-style: none;
}

.mega-parent {
  position: static; /* 🔥 VERY IMPORTANT */
}

.mega-toggle {
  cursor: pointer;
  font-weight: 600;
  color: #333;
}

.mega-dropdown {
  display: none;
  position: absolute;
  left: 0;
  top: 100%;
  width: 100%;
  background: #fff;
  border-top: 1px solid #eee;
  z-index: 999;
}

.mega-dropdown.show {
  display: block;
}

.mega-inner {
  max-width: 1200px;
  margin: auto;
  padding: 30px 0;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
}

.mega-col h4 {
  font-size: 16px;
  margin-bottom: 10px;
}

.mega-col a {
  display: block;
  color: #555;
  margin-bottom: 6px;
}


.mega-parent.active > .mega-toggle {
  color: #c62828;
  border-bottom: 3px solid #c62828;
}

.mega-toggle {
  padding: 8px 6px;
  display: inline-block;
}

/* dropdown full width */
.mega-dropdown {
  position: absolute;
  left: 0;
  top: 100%;
  width: 100%;
  background: #fff;
  border-top: 1px solid #eee;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  z-index: 999;
}

/* centered content */
.mega-inner {
  max-width: 1200px;
  margin: auto;
  padding: 35px 20px;

  display: grid;
  grid-template-columns: 2fr 1.2fr 1fr; /* 🔥 SAME AS SCREENSHOT */
  gap: 60px;
}

/* column headings */
.mega-col h4 {
  color: #c62828;
  font-size: 14px;
  font-weight: 700;
  margin-bottom: 15px;
  text-transform: uppercase;
}

/* links */
.mega-col a {
  display: block;
  color: #333;
  margin-bottom: 10px;
  font-size: 15px;
}

/* empty column just space */
.mega-col.empty {
  pointer-events: none;
}

/* active menu highlight */
.mega-toggle.active {
  color: #c62828;
  border-bottom: 2px solid #c62828;
  padding-bottom: 6px;
}

.mega-col h4 {
  position: relative;
  padding-bottom: 10px;
  margin-bottom: 18px;
}

.mega-col h4::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 100px;              /* line length */
  height: 2px;
  background: #e0e0e0;      /* light grey */
}

.mega-col a {
  position: relative;
  padding-left: 0;
  transition: all 0.25s ease;
}

/* arrow hidden by default */
.mega-col a::before {

  position: absolute;
  left: -18px;
  opacity: 0;
  color: #c62828;
  transition: all 0.25s ease;
}

/* hover effect */
.mega-col a:hover {
  color: #c62828;
  padding-left: 6px;
  font-weight: 600;
}

/* show arrow */
.mega-col a:hover::before {
  opacity: 1;
  left: 0;
}






/* FULL WIDTH DROPDOWN */
.mega-dropdown {
  position: absolute;
  left: 0;
  top: 100%;
  width: 100%;
  background: #fff;
  display: none;
  box-shadow: 0 15px 35px rgba(0,0,0,.15);
  z-index: 999;
}

.mega-parent:hover .mega-dropdown {
  display: block;
}

/* CONTENT ALIGNMENT */
.mega-inner {
  max-width: 1400px;
  margin: auto;
  padding: 35px 40px;
  display: flex;
  align-items: flex-start;
  gap: 50px;
}

/* LEFT TEXT */
.mega-text {
  width: 260px;
  flex-shrink: 0;
}

/* RIGHT IMAGES – HORIZONTAL */
.mega-images {
  display: flex;
  gap: 20px;
  flex: 1;
  justify-content: space-between;
}

/* IMAGE CARD */
.mega-card {
  flex: 1;
  max-width: 240px;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  cursor: pointer;
}

.mega-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

/* RED LABEL */
.mega-card span {
  position: absolute;
  bottom: 0;
  width: 100%;
  background: #ff2e2e;
  color: #fff;
  text-align: center;
  padding: 10px 0;
  font-weight: 600;
}

/* HOVER EFFECT */
.mega-card:hover img {
  transform: scale(1.05);
  transition: .4s;
}
/* Update this in your <style> section */
  .badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* Your brand color */
    color: white !important;
    font-size: 11px;
    font-weight: bold;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: none; /* 🔥 Hidden by default */
    align-items: center;
    justify-content: center;
    padding: 2px;
    z-index: 10;
}
.badge-count {
  display: none !important;
}

.badge-count:not(:empty) {
  display: flex !important;
}












/* Styling for the Builder Tabs to match your theme */
#pills-tab .nav-link {
    background: #f8f9fa;
    color: #333;
    font-weight: 600;
    font-size: 14px;
    border: 1px solid #eee;
    padding: 8px 20px;
}

#pills-tab .nav-link.active {
    background: #b92525 !important; /* Your brand red */
    color: #fff !important;
    border-color: #b92525 !important;
}

/* Custom Item Cards inside the builder */
.builder-card {
    transition: all 0.3s ease;
    border: 1px solid #eee !important;
    cursor: pointer;
}

.builder-card:hover {
    border-color: #b92525 !important;
    transform: translateY(-3px);
}

.builder-card.selected {
    border: 2px solid #b92525 !important;
    background-color: #fffafa;
}

/* Custom Scrollbar */
#builderItemGrid::-webkit-scrollbar { width: 5px; }
#builderItemGrid::-webkit-scrollbar-thumb { background: #b92525; border-radius: 10px; }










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
  height: 50px; /* Adjusted for better visibility */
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
</style>
</head>

<body>



<!-- ========== MEGA NAVBAR ========== -->
<div class="mega-nav">
  <ul class="mega-menu">


<!-- BIRTHDAY -->
<li class="mega-parent">
  <a class="mega-toggle">🎂 Birthday ▾</a>

  <div class="mega-dropdown">
    <div class="mega-inner">

      <!-- LEFT TEXT -->
      <div class="mega-text">
        <div class="mega-col">
          <h4>Birthday Gifts</h4>
          <a href="javascript:void(0)" onclick="filterProducts({ occasion:'birthday', forWhom:'him' })">For Him</a>
          <a href="javascript:void(0)" onclick="filterProducts({ occasion:'birthday', forWhom:'her' })">For Her</a>
          <a href="javascript:void(0)" onclick="filterProducts({ occasion:'birthday', forWhom:'kids' })">For Kids</a>
          <a href="javascript:void(0)" onclick="filterProducts({ occasion:'birthday' })">All Birthday Hampers</a>
      </div>
      </div>

      <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/hampers/Premium Chocolate Hamper.jpg">
          <span>Chocolate Hampers</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/hampers/Corporate Chocolate Hamper.jpg">
          <span>Flower Hampers</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/hampers/Corporate Treat Combo.webp">
          <span>Kids Hampers</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/hampers/Rose Delight Hamper.jpg">
          <span>Luxury Hampers</span>
        </div>
      </div>
      

    </div>
  </div>
</li>

    <!-- WEDDING -->
    <li class="mega-parent">
      <a class="mega-toggle">💍 Wedding ▾</a>

      <div class="mega-dropdown">
        <div class="mega-inner">

          <div class="mega-text">
          <div class="mega-col">
            <h4>Wedding Gifts</h4>
            <a onclick="filterProducts({ occasion:'wedding' })">Wedding Hampers</a>
            <a onclick="filterProducts({ occasion:'anniversary' })">Anniversary Hampers</a>
            <a onclick="filterProducts({ occasion:'wedding', sub:'Dry Fruits' })">Dry Fruit Hampers</a>
          </div>
          </div>

          <div class="mega-images">
            <div class="mega-card">
              <img src="assets/images/hampers/Classic Dry Fruit Hamper.webp">
              <span>Dry Fruit</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Mixed Bloom Hamper.png">
              <span>Flower Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Romantic Roses Hamper.jpg">
              <span>Rose Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Orchid Elegance Hamper.jpeg">
              <span>Luxury Hampers</span>
            </div>
          </div>

        </div>
      </div>
    </li>

    <!-- FESTIVAL -->
    <li class="mega-parent">
      <a class="mega-toggle">🪔 Festival ▾</a>

      <div class="mega-dropdown">
        <div class="mega-inner">
          <div class="mega-text">
          <div class="mega-col">
            <h4>Festival Gifts</h4>
            <a onclick="filterProducts({ occasion:'diwali' })">Diwali</a>
            <a onclick="filterProducts({ occasion:'rakhi' })">Rakhi</a>
            <a onclick="filterProducts({ occasion:'christmas' })">Christmas</a>
          </div>
          </div>

          <div class="mega-images">
            <div class="mega-card">
              <img src="assets/images/hampers/Traditional Mithai Hamper.jpg">
              <span>Traditional Mithai Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Festive Sweet Hamper.jpg">
              <span>Festive Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Luxury Chocolate Hamper.jpg">
              <span>Chocolate Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Premium Sweet Box Hamper.jpg">
              <span>Sweets Hampers</span>
            </div>
          </div>

          
        </div>
      </div>
    </li>

    <!-- LOVE -->
    <li class="mega-parent">
      <a class="mega-toggle">❤️ Love ▾</a>

      <div class="mega-dropdown">
        <div class="mega-inner">
          <div class="mega-text">
          <div class="mega-col">
            <h4>Love Gifts</h4>
            <a onclick="filterProducts({ occasion:'valentine' })">Valentine</a>
            <a onclick="filterProducts({ occasion:'anniversary' })">Anniversary</a>
          </div>
          </div>

          <div class="mega-images">
            <div class="mega-card">
              <img src="assets/images/hampers/Romance Combo.webp">
              <span>Love Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Romantic Roses Hamper.jpg">
              <span>Flower Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Orchid Elegance Hamper.jpeg">
              <span>Orchid Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Chocolate & Flowers Combo.webp">
              <span>Chocolate Hampers</span>
            </div>
          </div>


        </div>
      </div>
    </li>

    <!-- CORPORATE -->
    <li class="mega-parent">
      <a class="mega-toggle">🏢 Corporate ▾</a>

      <div class="mega-dropdown">
        <div class="mega-inner">
          <div class="mega-text">
          <div class="mega-col">
            <h4>Corporate Gifts</h4>
            <a onclick="filterProducts({ occasion:'corporate' })">All Corporate Hampers</a>
          </div>
          </div>

          <div class="mega-images">
            <div class="mega-card">
              <img src="assets/images/hampers/Corporate Chocolate Hamper.jpg">
              <span>Chocolate Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Orchid Elegance Hamper.jpeg">
              <span>Flower Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Premium Sweet Box Hamper.jpg">
              <span>Kids Hampers</span>
            </div>
          
            <div class="mega-card">
              <img src="assets/images/hampers/Corporate Treat Combo.webp">
              <span>Luxury Hampers</span>
            </div>
          </div>


        </div>
      </div>
    </li>

  </ul>
</div>

<section id="custom-builder-section" class="py-4 border-bottom bg-light">
  <div class="container">
      <div id="builderTeaser" class="premium-banner d-flex align-items-center justify-content-between">
          <div class="banner-circle"></div>
          <div class="d-flex align-items-center position-relative">
              <div class="image-holder me-3 d-none d-lg-block">
                  <img src="https://cdn-icons-png.flaticon.com/512/3081/3081840.png" alt="Gift" width="50">
              </div>
              <div>
                  <span class="badge bg-soft-danger text-danger mb-1" style="font-size: 9px;">CUSTOMIZE</span>
                  <h5 class="fw-bold mb-0">Build Your Own Perfect Hamper</h5>
                  <p class="text-muted mb-0 small">Pick a box, add items, and we'll gift wrap it for you.</p>
              </div>
          </div>
          <button class="btn btn-dark-red rounded-pill px-4" onclick="showFullBuilder()">
              Start Building <i class="bi bi-magic ms-1"></i>
          </button>
      </div>

      <div id="actualBuilder" class="d-none mt-4 p-4 bg-white rounded-4 shadow-sm border">
          <div class="d-flex justify-content-between align-items-center mb-4">
              <h4 class="fw-bold m-0 text-danger">Hamper Artistry</h4>
              <button class="btn btn-sm btn-outline-secondary rounded-circle" onclick="hideFullBuilder()"><i class="bi bi-x-lg"></i></button>
          </div>

          <div class="row">
              <div class="col-lg-8">
                  <ul class="nav nav-pills mb-4" id="pills-tab">
                      <li class="nav-item">
                          <button class="nav-link active rounded-pill me-2" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1">1. Choose Box</button>
                      </li>
                      <li class="nav-item">
                          <button class="nav-link rounded-pill" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2">2. Add Products</button>
                      </li>
                  </ul>

                  <div class="tab-content" id="pills-tabContent">
                      <div class="tab-pane fade show active" id="step1">
                          <div class="row g-3" id="builderBoxGrid">
                              </div>
                      </div>
                      <div class="tab-pane fade" id="step2">
                          <div class="row g-3 overflow-auto" id="builderItemGrid" style="max-height: 450px; padding: 5px;">
                              </div>
                      </div>
                  </div>
              </div>

              <div class="col-lg-4">
                  <div class="card border-0 bg-light p-3 sticky-top" style="top: 20px; border-radius: 15px;">
                      <h6 class="fw-bold border-bottom pb-2 mb-3">Your Selection</h6>
                      <div id="builderSummary" class="small mb-3" style="min-height: 100px;">
                          <p class="text-muted text-center py-4">Select a box to begin...</p>
                      </div>
                      <div class="d-flex justify-content-between h5 fw-bold text-danger border-top pt-3">
                          <span>Total:</span>
                          <span>₹<span id="builderGrandTotal">0</span></span>
                      </div>
                      <button class="btn btn-dark-red w-100 py-3 mt-3 rounded-pill fw-bold" onclick="finalizeCustomHamper()">
                          Add Custom Hamper to Cart
                      </button>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>
  <!-- ================= PAGE LAYOUT ================= -->
<div class="container mt-4">
  <div class="row">

    <!-- ========== LEFT SIDEBAR ========== -->
    <div class="col-lg-3 col-md-4 mb-4">

      <h5 class="fw-bold mb-3">HAMPER CATEGORIES</h5>

      <ul class="list-unstyled category-menu">

        <!-- All -->
        <li class="category-parent">
          <a onclick="filterProducts({type:'hamper'})">
            🎁 All Hampers
          </a>
        </li>

        <!-- Chocolate Hampers -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">
            🍫 Chocolate Hampers <span>▾</span>
          </a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({sub:'Chocolate'})">Chocolate Box</a></li>
            <li><a onclick="filterProducts({sub:'Premium Chocolate'})">Premium Chocolate</a></li>
          </ul>
        </li>

        <!-- Dry Fruit Hampers -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">
            🥜 Dry Fruit Hampers <span>▾</span>
          </a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({sub:'Dry Fruits'})">Classic Dry Fruits</a></li>
            <li><a onclick="filterProducts({sub:'Premium Dry Fruits'})">Premium Dry Fruits</a></li>
          </ul>
        </li>

        <!-- Flower Hampers -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">
            🌸 Flower Hampers <span>▾</span>
          </a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({sub:'Rose'})">Rose Hampers</a></li>
            <li><a onclick="filterProducts({sub:'Mixed Flowers'})">Mixed Flowers</a></li>
          </ul>
        </li>

        <!-- Sweet Hampers -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">
            🍬 Sweet Hampers <span>▾</span>
          </a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({sub:'Indian Sweets'})">Indian Sweets</a></li>
            <li><a onclick="filterProducts({sub:'Dry Cake'})">Dry Cake</a></li>
          </ul>
        </li>

        <!-- Build Your Own -->
        <li class="category-parent">
          <a onclick="openHamperBuilder()">
            🛠 Build Your Own Hamper
          </a>
        </li>

      </ul>
    </div>

    <!-- ========== PRODUCT GRID START ========== -->
    <div class="col-md-9">
    <div class="row g-3" id="productGrid">
        @foreach($products as $product)
        <div class="product-item col-lg-3 col-md-4 col-sm-6 mb-4" 
             data-type="{{ strtolower($product->type) }}" 
             data-occasion="{{ strtolower($product->occasion) }}"
             data-forwhom="{{ strtolower($product->forWhom) }}"
             data-sub="{{ strtolower($product->sub) }}">
            
            <div class="product-card text-center p-2 h-100 border rounded shadow-sm bg-white">
                <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none text-dark">
                <div class="img-box overflow-hidden" onclick="window.location.href='{{ route('product.show', $product->id) }}'" style="cursor: pointer;">
    <img src="{{ asset($product->thumbnail) }}" 
         class="w-full h-64 object-cover transition-transform duration-300 hover:scale-110 rounded-t-lg shadow-sm"
         alt="{{ $product->name }}"
         onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
</div>
                    <h4 class="product-title mt-2 mb-1" style="font-size: 16px; font-weight: 600; height: 40px; overflow: hidden;">
                        {{ $product->name }}
                    </h4>
                </a>
                
                <div class="price  fw-bold mb-2">
                    <span>₹{{ $product->price }}</span>
                </div>

                <div class="product-actions mt-auto d-flex gap-2 justify-content-center">
                    <button class="btn btn-sm btn-danger cart-btn flex-grow-1 fw-bold" 
                        onclick="handleAddToCart({{ $product->id }}, {{ $product->stock }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ asset($product->image) }}')">
                        ADD TO BAG
                    </button>
                    
                    <button class="btn btn-sm btn-outline-danger wishlist-btn" 
                        onclick="toggleWishlist('{{ $product->id }}', '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ asset($product->image) }}', this)">
                        <i class="{{ in_array($product->id, $wishlistIds) ? 'bi bi-heart-fill' : 'bi bi-heart' }}"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="hamperModal" tabindex="-1" aria-hidden="true">
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Configuration for Boxes
const hamperBoxes = [
    { id: 'bx1', name: 'Luxury Wooden Tray', price: 450, img: 'assets/images/hampers/box1.jpg' },
    { id: 'bx2', name: 'Elegant Velvet Box', price: 350, img: 'assets/images/hampers/box2.jpg' },
    { id: 'bx3', name: 'Traditional Basket', price: 250, img: 'assets/images/hampers/box3.jpg' }
];

let myHamperBase = null;
let myHamperItems = [];

function showFullBuilder() {
    document.getElementById('builderTeaser').classList.add('d-none');
    document.getElementById('actualBuilder').classList.remove('d-none');
    initBuilderContent();
}

function hideFullBuilder() {
    document.getElementById('builderTeaser').classList.remove('d-none');
    document.getElementById('actualBuilder').classList.add('d-none');
}

function initBuilderContent() {
    // Render Boxes (Step 1)
    const boxGrid = document.getElementById('builderBoxGrid');
    boxGrid.innerHTML = hamperBoxes.map(box => `
        <div class="col-6 col-md-4">
            <div class="card h-100 p-2 text-center builder-card ${myHamperBase?.id === box.id ? 'selected' : ''}" onclick="selectBaseBox('${box.id}')">
                <img src="${box.img}" class="img-fluid mb-2 rounded" style="height:80px; object-fit:cover;">
                <p class="small fw-bold mb-1">${box.name}</p>
                <span class="text-danger small">₹${box.price}</span>
            </div>
        </div>
    `).join('');

    // Render Items (Step 2) - Pulling from your real products on the page
    const itemGrid = document.getElementById('builderItemGrid');
    itemGrid.innerHTML = "";
    document.querySelectorAll('.product-item').forEach(prod => {
        const name = prod.querySelector('.product-title').innerText;
        const price = parseInt(prod.querySelector('.price').innerText.replace(/[^\d]/g, ''));
        const img = prod.querySelector('img').src;

        itemGrid.innerHTML += `
            <div class="col-6 col-md-4">
                <div class="card h-100 p-2 text-center builder-card">
                    <img src="${img}" class="mx-auto mb-2" style="height:50px; width:auto; object-fit:contain;">
                    <p style="font-size:11px;" class="fw-bold mb-1">${name}</p>
                    <p class="text-danger small mb-2" style="font-size:10px;">₹${price}</p>
                    <button class="btn btn-sm btn-outline-danger py-0" style="font-size:10px;" onclick="toggleItemSelection('${name}', ${price}, this)">Add</button>
                </div>
            </div>
        `;
    });
}

function selectBaseBox(id) {
    myHamperBase = hamperBoxes.find(b => b.id === id);
    // Refresh UI
    initBuilderContent(); 
    // Auto move to step 2
    const step2Tab = new bootstrap.Tab(document.getElementById('step2-tab'));
    step2Tab.show();
    updateHamperSummary();
}

function toggleItemSelection(name, price, btn) {
    const idx = myHamperItems.findIndex(i => i.name === name);
    if (idx > -1) {
        myHamperItems.splice(idx, 1);
        btn.innerText = "Add";
        btn.classList.replace('btn-danger', 'btn-outline-danger');
    } else {
        myHamperItems.push({ name, price });
        btn.innerText = "Remove";
        btn.classList.replace('btn-outline-danger', 'btn-danger');
    }
    updateHamperSummary();
}

function updateHamperSummary() {
    const summaryDiv = document.getElementById('builderSummary');
    const totalSpan = document.getElementById('builderGrandTotal');
    let total = 0;
    let html = "";

    if (myHamperBase) {
        total += myHamperBase.price;
        html += `<div class="d-flex justify-content-between fw-bold mb-2"><span>${myHamperBase.name}</span> <span>₹${myHamperBase.price}</span></div>`;
    }

    myHamperItems.forEach(item => {
        total += item.price;
        html += `<div class="d-flex justify-content-between text-muted mb-1"><span>+ ${item.name}</span> <span>₹${item.price}</span></div>`;
    });

    summaryDiv.innerHTML = (myHamperBase || myHamperItems.length > 0) ? html : '<p class="text-muted text-center py-4">Select a box to begin...</p>';
    totalSpan.innerText = total;
}

function finalizeCustomHamper() {
  if (!myHamperBase) {
    alert("Please select a box!");
    return;
  }
  if (myHamperItems.length === 0) {
    alert("Please add at least one gift!");
    return;
  }

  const total = parseInt(document.getElementById("builderGrandTotal").innerText);

  const product = {
    name: `Custom Hamper (${myHamperBase.name})`,
    price: total,
    image: myHamperBase.img,
    qty: 1
  };

  const existing = cart.find(p => p.name === product.name);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push(product);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();

  alert("Custom Hamper added to cart 🎁");
  window.location.href = "{{ ('/Hampers') }}";
}






  const builderList = document.getElementById("builderList");
  const builderTotal = document.getElementById("builderTotal");
 
  
  document.querySelectorAll(".builder-item input").forEach(item => {
    item.addEventListener("change", () => {
      selectedItems = [];
      let total = 0;
      builderList.innerHTML = "";
  
      document.querySelectorAll(".builder-item input:checked")
        .forEach(chk => {
          const name = chk.dataset.name;
          const price = parseInt(chk.dataset.price);
          selectedItems.push({ name, price });
          total += price;
  
          const li = document.createElement("li");
          li.textContent = `${name} - ₹${price}`;
          builderList.appendChild(li);
        });
  
      builderTotal.textContent = total;
    });
  });
  
  function addCustomHamper() {
    if (selectedItems.length === 0) {
      alert("Please select at least one item");
      return;
    }
  
    addToCart({
      dataset: {
        name: "Custom Hamper",
        price: builderTotal.textContent,
        image: "images/custom-hamper.jpg"
      }
    });
  }

  /**********************
  MEGA NAVBAR DROPDOWN
***********************/

/**********************
  LEFT SIDEBAR DROPDOWN
***********************/
function toggleSub(el) {
  const sub = el.nextElementSibling;
  document.querySelectorAll(".subcategory").forEach(s => {
    if (s !== sub) s.style.display = "none";
  });
  sub.style.display = sub.style.display === "block" ? "none" : "block";
}

/**********************
  PRODUCT FILTER (GLOBAL)
  Used by:
  - Mega Navbar
  - Sidebar
***********************/
function filterProducts(criteria) {
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const cardContainer = product.closest('.col-lg-3, .col-md-4, .col-sm-6');
        const occasion = (product.dataset.occasion || "").toLowerCase();
        const forWhom = (product.dataset.for || "").toLowerCase();

        let isMatch = true;

        if (criteria.occasion && !occasion.includes(criteria.occasion.toLowerCase())) isMatch = false;
        if (criteria.forWhom && !forWhom.includes(criteria.forWhom.toLowerCase())) isMatch = false;

        if (isMatch) {
            cardContainer.style.display = "block";
        } else {
            cardContainer.style.display = "none";
        }
    });
}

/**********************
  ADD TO CART
***********************/
let cart = JSON.parse(localStorage.getItem("cart")) || [];
// --- PRODUCT ACTION LOGIC ---


/**********************
  CART COUNT
***********************/

updateCartCount();

/**********************
  WISHLIST
***********************/
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];


// --- ADD TO CART LOGIC ---







function handleAddToCart(productId, stock) {
    // 1. Check if stock is 0
    if (stock <= 0) {
        Swal.fire({
            icon: 'error',
            title: 'Out of Stock',
            text: 'Sorry, this item is currently unavailable!',
            confirmButtonColor: '#d33'
        });
        return false;
    }

    // 2. If stock is available, call your database saving function
    // (તમારું જે જૂનું ફંક્શન હતું તે અહીં કોલ થશે)
    saveToDatabaseCart(productId);
}


// તમારું ઓરિજિનલ addToCart ફંક્શન
function addToCart(productId, name, price, image) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch("{{ route('cart.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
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
            alert(name + " added to bag!");
            // નેવબારના બેજ અપડેટ કરવા માટે
            if (typeof updateNavbarCounts === "function") {
                updateNavbarCounts();
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateCartCount() {
  const count = cart.reduce((sum, p) => sum + p.qty, 0);
  const el = document.getElementById("cartCount");

  if (!el) return;

  if (count > 0) {
    el.textContent = count;
  } else {
    el.textContent = ""; // 🔥 removes 0
  }
}

updateCartCount();
/* ===============================
   WISHLIST
================================ */

function toggleWishlist(id, name, price, image, btnElement) {
    @auth
        const icon = btnElement.querySelector('i');
        
        fetch("{{ route('wishlist.toggle') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ product_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'added') {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
            } else {
                icon.classList.replace('bi-heart-fill', 'bi-heart');
            }
            updateNavbarCounts(); // Navbar ma count update karva mate
        });
    @else
        window.location.href = "{{ route('login') }}";
    @endauth
}

function updateWishlistCount() {
  const el = document.getElementById("wishlistCount");

  if (!el) return;

  if (wishlist.length > 0) {
    el.textContent = wishlist.length;
  } else {
    el.textContent = ""; // 🔥 removes 0
  }
}

updateWishlistCount();
/* ===============================
   PAGE LOAD STATE
================================ */

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".wishlist-btn").forEach(btn => {
    const name = btn.dataset.name;
    if (wishlist.find(p => p.name === name)) {
      btn.classList.add("active");
      btn.innerHTML = "♥";
    }
  });
});
/* ===============================
   PRODUCT FILTER SYSTEM
================================ */
function filterProducts({type=null, sub=null, occasion=null, forWhom=null}) {
  document.querySelectorAll(".product-item").forEach(p => {
    let show = true;

    if (type && p.dataset.type !== type) show = false;
    if (sub && p.dataset.sub !== sub) show = false;

    if (occasion) {
      const occ = p.dataset.occasion?.split(",") || [];
      if (!occ.includes(occasion)) show = false;
    }

    if (forWhom && p.dataset.for !== forWhom) show = false;

    p.style.display = show ? "block" : "none";
  });
}




if (occasion || forWhom) {
  filterProducts({
    occasion: occasion,
    forWhom: forWhom
  });
}





























/**********************
  BUILD YOUR OWN HAMPER
***********************/


document.querySelectorAll(".builder-item input").forEach(chk => {
  chk.addEventListener("change", updateBuilder);
});

function updateBuilder() {
  selectedItems = [];
  let total = 0;

  const list = document.getElementById("builderList");
  const totalBox = document.getElementById("builderTotal");
  if (!list || !totalBox) return;

  list.innerHTML = "";

  document.querySelectorAll(".builder-item input:checked").forEach(chk => {
    const item = {
      name: chk.dataset.name,
      price: parseInt(chk.dataset.price)
    };
    selectedItems.push(item);
    total += item.price;

    const li = document.createElement("li");
    li.textContent = `${item.name} - ₹${item.price}`;
    list.appendChild(li);
  });

  totalBox.textContent = total;
}

function addCustomHamper() {
  if (selectedItems.length === 0) {
    alert("Please select at least one item");
    return;
  }

  const price = document.getElementById("builderTotal").textContent;

  addToCart({
    dataset: {
      name: "Custom Hamper",
      price: price,
      image: "images/custom-hamper.jpg"
    }
  });

  alert("Custom Hamper added to cart 🎁");
}

/**********************
  ON LOAD DEFAULT
***********************/
filterProducts({ type: "hamper" });








const params = new URLSearchParams(window.location.search);
const occasion = params.get("occasion");
const forWhom = params.get("for");

if (occasion || forWhom) {
  filterProducts({
    occasion: occasion,
    forWhom: forWhom
  });
}

document.querySelectorAll(".product-card").forEach(card=>{
  const cardOccasion = card.dataset.occasion;
  if(occasion && cardOccasion !== occasion){
    card.style.display = "none";
  }
});


document.querySelectorAll(".mega-toggle").forEach(toggle => {
  toggle.addEventListener("click", function (e) {
    e.preventDefault();
    e.stopPropagation();

    document.querySelectorAll(".mega-dropdown").forEach(d => {
      d.style.display = "none";
    });
    document.querySelectorAll(".mega-toggle").forEach(t => {
      t.classList.remove("active");
    });

    this.classList.add("active");
    this.nextElementSibling.style.display = "block";
  });
});

/* click outside close */
document.addEventListener("click", () => {
  document.querySelectorAll(".mega-dropdown").forEach(d => {
    d.style.display = "none";
  });
  document.querySelectorAll(".mega-toggle").forEach(t => {
    t.classList.remove("active");
  });
});



let currentHamperItems = [];





function refreshSummary() {
    const boxSelect = document.getElementById("hamperBox");
    const list = document.getElementById("selectedItemsList");
    const totalDisplay = document.getElementById("modalTotal");
    
    let total = parseInt(boxSelect.value);
    let html = `<li class="d-flex justify-content-between mb-2 fw-bold">
                  <span>Box: ${boxSelect.options[boxSelect.selectedIndex].getAttribute('data-name')}</span>
                  <span>₹${boxSelect.value}</span>
                </li>`;

    currentHamperItems.forEach(item => {
        total += item.price;
        html += `<li class="d-flex justify-content-between mb-1">
                   <span>+ ${item.name}</span>
                   <span>₹${item.price}</span>
                 </li>`;
    });

    list.innerHTML = html;
    totalDisplay.innerText = total;
}



// Run once on load to show Wedding items by default
document.addEventListener("DOMContentLoaded", updateHamperBuilder);


  document.addEventListener("DOMContentLoaded", function () {
    // Check if URL has #start-building
    if (window.location.hash === "#start-building") {
      const hamperModal = new bootstrap.Modal(
        document.getElementById("hamperModal")
      );
      hamperModal.show();
    }
  });



  function updateNavbarCounts() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  const cartCountEl = document.getElementById("cartCount");
  const wishlistCountEl = document.getElementById("wishlistCount");

  // CART
  const cartTotal = cart.reduce((t, i) => t + (i.qty || 1), 0);
  if (cartTotal > 0) {
    cartCountEl.textContent = cartTotal;
  } else {
    cartCountEl.textContent = ""; // 🔥 NO 0
  }

  // WISHLIST
  if (wishlist.length > 0) {
    wishlistCountEl.textContent = wishlist.length;
  } else {
    wishlistCountEl.textContent = ""; // 🔥 NO 0
  }
}


document.addEventListener("DOMContentLoaded", () => {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  const cartCount = document.getElementById("cartCount");
  const wishlistCount = document.getElementById("wishlistCount");

  // Calculate Total Cart Items
  const cartTotal = cart.reduce((t, i) => t + (i.qty || 1), 0);

  // 🔥 Show Cart Badge ONLY if items > 0
  if (cartTotal > 0) {
      cartCount.textContent = cartTotal;
      cartCount.style.display = "flex";
  } else {
      cartCount.style.display = "none";
  }

  // 🔥 Show Wishlist Badge ONLY if items > 0
  if (wishlist.length > 0) {
      wishlistCount.textContent = wishlist.length;
      wishlistCount.style.display = "flex";
  } else {
      wishlistCount.style.display = "none";
  }
});
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/common.js"></script>
  <script src="assets/js/cart.js"></script>
<script src="assets/js/wishlist.js"></script>

  
</body></html>  
@endsection {{-- 3. Content section puro karo --}}