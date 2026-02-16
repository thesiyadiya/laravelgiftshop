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
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gift Shop – Full Collection</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- PROJECT CSS -->
<link rel="stylesheet" href="assets/css/style.css">

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
.product-card a {
    color: inherit;
    text-decoration: none;
}
.product-title, .img-box {
    cursor: pointer;
}
.product-title:hover {
    color: #ff3b5c; /* તમારા થીમનો કલર */
}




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

.product-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px; /* બટન અને હાર્ટ વચ્ચે યોગ્ય જગ્યા */
    padding: 10px 5px;
    width: 100%;
}
/* કાર્ડની મેઈન હાઈટ હજુ ઘટાડી */
.product-card {
    background: #fff;
    border: 1px solid #eee !important;
    border-radius: 4px !important;
  
    height: 260px !important; /* કુલ લંબાઈ ઓછી કરી */
    display: flex !important;
    flex-direction: column !important;
}

/* ઈમેજ અને ટાઈટલ વચ્ચેની સ્પેસ ઘટાડવા માટે */
.product-image {
    height: 120px !important; /* ઈમેજ એરિયા નાનો કર્યો */
  
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.product-image img {
    max-height: 110px !important;
    object-fit: contain !important;
}

/* ટાઈટલ સેટિંગ */
.product-info {
    padding: 0 5px !important; /* સાઈડની જગ્યા ઘટાડી */
}

.product-title {
    font-size: 12px !important;
    line-height: 1.0 !important;
    height: 13px !important; /* ફક્ત ૨ લાઈન જગ્યા */
    margin: 0 0 0px 0 !important; /* ઉપર-નીચેની જગ્યા સાવ કાઢી નાખી */
    color: #333 !important;
}

.product-price {
    font-size: 14px !important;
    font-weight: 700 !important;
    margin-bottom: 0px !important;
    margin-top: 0px;
}

/* બટન્સની રો */
.action-container {
    display: flex !important;
    gap: 0px !important;
    margin-top: auto !important; /* બટન્સને નીચે ફિક્સ રાખશે */
}

.add-bag-btn-small {
    flex: 1 !important;
    background: rgb(255, 255, 255)  !important;
    color:rgba(174, 26, 26, 0.85) !important;
    font-size: 13px !important;
    border: none !important;
    padding: 0px 0 !important;
    border-radius: 3px !important;
    text-transform: uppercase;
}

.wish-icon-btn {
    width: 35px !important;
    height: 32px !important;
    border: 1px solid #ddd !important;
    background:  rgb(255, 255, 255) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 3px !important;
}







  /* Update these specific sections in your <style> tag */

.product-card {
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 8px; /* Increased slightly for better look */
  text-align: center;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: .3s;
  position: relative;
}

.img-box {
  height: 100%;
  width: 100%;
  aspect-ratio: 1 / 1; /* This makes the box a perfect square */
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  margin-bottom: 0px;
  overflow: hidden;
}

.img-box img {
  width: 100%;
  height: 100%;
  object-fit: contain; /* Ensures the whole product is visible inside the square */
}

/* Slimmer font and spacing to fit 8 products on screen */
.product-title {
  font-size: 10px; /* Slightly smaller to save vertical space */
  font-weight: 600;
  margin: 1px 0 !important;
  height: 32px; 
  overflow: hidden;
  line-height: 1.2;
}


/* =====================================================
   RESET & BASE
===================================================== */

/* =====================================================
   MEGA NAVBAR
===================================================== */
.mega-nav{
 background:#fff;
 border-bottom:1px solid #ddd;
 position:sticky;
 top:0;
 z-index:1000;
}
.mega-menu{
 max-width:1200px;
 margin:auto;
 display:flex;
 gap:40px;
 justify-content:center;
 padding:12px 20px;
}
.mega-item{
 font-size:13px;
 font-weight:600;
 text-transform:uppercase;
 cursor:pointer;
 color:#333;
}
.mega-item:hover,
.mega-item.active{
 color:#c62828;
}

/* dropdown */
.mega-dropdown{
 display:none;
 position:absolute;
 left:0;
 width:100%;
 background:#fff;
 border-top:1px solid #ddd;
 box-shadow:0 15px 35px rgba(0,0,0,.12);
}
.mega-dropdown.show{
 display:block;
}

.mega-col h4{
 font-size:13px;
 color:#c62828;
 text-transform:uppercase;
 border-bottom:1px solid #eee;
 padding-bottom:6px;
 margin-bottom:10px;
}
.mega-col a{
 display:block;
 font-size:14px;
 color:#444;
 margin:6px 0;
 cursor:pointer;
 text-decoration:none;
}
.mega-col a:hover{
 color:#000;
 font-weight:600;
 padding-left:6px;
}

/* =====================================================
   PRODUCT CARD
===================================================== */

.product-card:hover{
 transform:translateY(-6px);
 box-shadow:0 12px 25px rgba(0,0,0,.08);
}
.product-card h4 {
  margin-bottom: 2px;
}

.img-box {
  height: 130px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
}

.img-box img {
  max-height: 100%;
  max-width: 100%;
  object-fit: contain;
}

/* Container: Keeps everything tight */
.product-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2px;      /* Small gap to give the button more room */
    width: 100%;
    padding: 0 10px 0;
}

/* Small Add to Cart Box */
.cart-btn {
    white-space: nowrap;      /* Forces text to stay on one line */
    overflow: hidden;         /* Prevents text from spilling out */
    text-overflow: ellipsis;  /* Adds '...' if the text is way too long */
    font-size: 13px !important; /* Slightly smaller font to ensure it fits */
    padding: 0 2px !important;  /* Reduces side padding to save space */
    display: flex;
    align-items: center;
    justify-content: center;
    height: 20px;             /* Consistent height */
    flex-grow: 1;             /* Lets it take up the available space */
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
/* Adjusting the Cart Button to share the row */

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
.cart-btn{
  background: transparent;        /* no heavy color */
  color: #b92525;                 /* brand color only for text */
  border: 1px solid #e0e0e0;       /* soft border */
  
  font-size: 11px;                /* smaller text */
  padding: 4px 0;                 /* less height */
  border-radius: 6px;

  width: 70%;                     /* NOT full width */
  margin: 6px auto 0;             /* centered */

  font-weight: 500;
  transition: all 0.25s ease;
}

.cart-btn:hover{
  background: #b92525;
  color: #fff;
  border-color: #b92525;
}

/* =====================================================
   SIDEBAR
===================================================== */
.category-menu{
 background:#fff;
 border:1px solid #eee;
 border-radius:8px;
 padding:15px;
}
.category-parent>a{
 display:flex;
 justify-content:space-between;
 align-items:center;
 font-weight:600;
 padding:10px 0;
 cursor:pointer;
 text-decoration:none;
 color:#333;
}
.subcategory{
 display:none;
 padding-left:15px;
}
.subcategory a{
 display:block;
 font-size:14px;
 color:#666;
 padding:4px 0;
 cursor:pointer;
 text-decoration:none;
}
.subcategory a:hover{
 color:#c62828;
}


/* LEFT TEXT */
.mega-text {
  display: grid;
  grid-template-columns: 1fr 1fr; /* Birthday Gifts | For */
  gap: 40px;
}

.mega-col h4 {
  color: #e11c2a;
  font-size: 15px;
  margin-bottom: 10px;
  padding-bottom: 6px;
  border-bottom: 2px solid #eee;
}

.mega-col a {
  display: block;
  padding: 6px 0;
  color: #222;
  cursor: pointer;
  font-size: 14px;
}

.mega-col a:hover {
  color: #e11c2a;
  font-weight: 600;
}




/* RIGHT IMAGES – HORIZONTAL */


/* IMAGE CARD */
.mega-images {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.mega-card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  cursor: pointer;
  box-shadow: 0 6px 18px rgba(0,0,0,.08);
  transition: .3s;
}

.mega-card img {
  width: 100%;
  height: 170px;
  object-fit: cover;
}

.mega-card span {
  display: block;
  padding: 10px;
  text-align: center;
  font-weight: 600;
}

.mega-card:hover {
  transform: translateY(-6px);
}



.mega-dropdown-inner {
  max-width: 1400px;
  margin: auto;
  padding: 35px 40px;

  display: grid;
  grid-template-columns: 520px 1fr; /* LEFT TEXT + RIGHT IMAGES */
  gap: 40px;
}

@media (max-width: 992px) {
  .mega-dropdown-inner {
    grid-template-columns: 1fr;
  }

  .mega-text {
    grid-template-columns: 1fr 1fr;
  }

  .mega-images {
    grid-template-columns: repeat(2, 1fr);
  }
}
















.quantity-control {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border-radius: 50px;
    width: fit-content;
    padding: 2px;
    border: 1px solid #e0e0e0;
}

.quantity-control button {
    width: 28px;
    height: 28px;
    border: none;
    background: white;
    border-radius: 50%;
    font-weight: bold;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.quantity-control button:hover {
    background: #ffc107;
    color: white;
}

.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a;
    color: white !important;
    font-size: 11px;
    font-weight: bold;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    /* CHANGE THIS LINE */
    display: none; 
    align-items: center;
    justify-content: center;
    z-index: 10;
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
<!-- =====================================================
     MAIN NAVBAR (PROJECT SAME)
===================================================== -->


<!-- =====================================================
     MEGA NAVBAR
===================================================== -->
<div class="mega-nav">
  <div class="mega-menu">

    <div class="mega-item" onclick="filterProducts({})">
      All Gifts
    </div>

    <div class="mega-item" data-target="m-birthday">
      Birthday ▾
    </div>

    <div class="mega-item" data-target="m-festival">
      Festival ▾
    </div>

    <div class="mega-item" data-target="m-wedding">
      Wedding ▾
    </div>

    <div class="mega-item" data-target="m-flowers">
      Flowers & Cakes ▾
    </div>

    <div class="mega-item" data-target="m-personal">
      Personalized ▾
    </div>

  </div>

  <!-- 🎂 BIRTHDAY -->
  <div class="mega-dropdown" id="m-birthday">
    <div class="mega-dropdown-inner">
      <div class="mega-text">
      <div class="mega-col">
        <h4>Birthday Gifts</h4>
        <a onclick="filterProducts({category:'birthday'})">All Birthday Gifts</a>
        <a onclick="filterProducts({type:'cake'})">Birthday Cakes</a>
        <a onclick="filterProducts({type:'teddy'})">Soft Toys</a>
        <a onclick="filterProducts({type:'chocolate'})">Chocolates</a>
      </div>
      <div class="mega-col">
        <h4>For</h4>
        <a onclick="filterProducts({occasion:'birthday', forWhom:'him'})">For Him</a>
<a onclick="filterProducts({occasion:'birthday', forWhom:'her'})">For Her</a>
<a onclick="filterProducts({occasion:'birthday', forWhom:'both'})">Universal Gifts</a>

      </div>
      </div>

      <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/gifts/Butterscotch Cake.jpg">
          <span>Chocolate Gift</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Premium Chocolate Gift.jpg">
          <span>Flower Gift</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Soft Teddy Toy.jpg">
          <span>Kids Gift</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Birthday Photo Frame.jpg">
          <span>Luxury Hampers</span>
        </div>
      </div>

    </div>
  </div>

  <!-- 🎉 FESTIVAL -->
  <div class="mega-dropdown" id="m-festival">
    <div class="mega-dropdown-inner">
      <div class="mega-text">
      <div class="mega-col">
        <h4>Festival Gifts</h4>
        <a onclick="filterProducts({category:'festival'})">All Festival Gifts</a>
        <a onclick="filterProducts({occasion:'diwali'})">Diwali Gifts</a>
<a onclick="filterProducts({occasion:'rakhi'})">Rakhi Gifts</a>
<a onclick="filterProducts({occasion:'valentine'})">Valentine Gifts</a>

      </div>
      <div class="mega-col">
        <h4>Popular</h4>
        <a onclick="filterProducts({type:'cake'})">Festival Cakes</a>
        <a onclick="filterProducts({type:'flowers'})">Flowers</a>
        <a onclick="filterProducts({type:'chocolate'})">Chocolates</a>
      </div>
      </div>

        <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/gifts/Assorted Chocolate.jpg">
          <span>Chocolates</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Rakhi Chocolate Combo.jpg">
          <span>Rakhi Chocolate combo</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Rakhi Wallet Gift.jpg">
          <span>Rakhi Wallet combo</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Decorative Diya Set.jpg">
          <span>Decorative Diyaset</span>
        </div>
      </div>


    </div>
  </div>

  <!-- 💍 WEDDING -->
  <div class="mega-dropdown" id="m-wedding">
    <div class="mega-dropdown-inner">
      <div class="mega-text">
      <div class="mega-col">
        <h4>Wedding Gifts</h4>
        <a onclick="filterProducts({category:'wedding'})">All Wedding Gifts</a>
        <a onclick="filterProducts({type:'flowers'})">Flower Bouquets</a>
        <a onclick="filterProducts({type:'chocolate'})">Premium Chocolates</a>
      </div>
      <div class="mega-col">
        <h4>Special</h4>
        <a onclick="filterProducts({occasion:'wedding', type:'photo-frame'})">
          Photo Frames
        </a>
        
        <a onclick="filterProducts({occasion:'wedding', type:'showpiece'})">
          Showpieces
        </a>
        
      </div>
      </div>

        <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/gifts/Designer Wedding Cake.jpg">
          <span>Designer Wedding Cake</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/White RoseBouquet.jpg">
          <span>Flower Bouquet</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Wedding Photo Frame.webp">
          <span>Wedding photo-frame</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Custom Name Plate.jpg">
          <span>Custom Nameplate</span>
        </div>
      </div>


    </div>
  </div>

  <!-- 🌹 FLOWERS & CAKES -->
  <div class="mega-dropdown" id="m-flowers">
    <div class="mega-dropdown-inner">
      <div class="mega-text">
      <div class="mega-col">
        <h4>Cakes</h4>
        <a onclick="filterProducts({type:'cake'})">All Cakes</a>
        <a onclick="filterProducts({sub:'Chocolate Cake'})">Chocolate Cake</a>
        <a onclick="filterProducts({sub:'Butterscotch Cake'})">Butterscotch Cake</a>
      </div>
      <div class="mega-col">
        <h4>Flowers</h4>
        <a onclick="filterProducts({type:'flowers'})">All Flowers</a>
        <a onclick="filterProducts({sub:'Rose Bouquet'})">Rose Bouquet</a>
        <a onclick="filterProducts({sub:'Mixed Flowers'})">Mixed Flowers</a>
      </div>
      </div>

        <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/gifts/Mixed Flower Basket.jpg">
          <span>Mixed Flower Basket</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Black Forest Cake.jpg">
          <span>Black Forest cake</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/White Orchid Bouquet.webp">
          <span>White Orchid Bouquet </span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Chocolate Truffle Cake.webp">
          <span>Chocolate Cake</span>
        </div>
      </div>


    </div>
  </div>

  <!-- 🎁 PERSONALIZED -->
  <div class="mega-dropdown" id="m-personal">
    <div class="mega-dropdown-inner">
      <div class="mega-text">
      <div class="mega-col">
        <h4>Personalized Gifts</h4>
        <a onclick="filterProducts({type:'personalized'})">All Personalized</a>
        <a onclick="filterProducts({sub:'Photo Mug'})">Photo Mug</a>
        <a onclick="filterProducts({sub:'Photo Frame'})">Photo Frame</a>
        <a onclick="filterProducts({type:'personalized'})">
          Personalized Gifts
        </a>
        
      </div>
      </div>

        <!-- RIGHT IMAGES -->
      <div class="mega-images">
        <div class="mega-card">
          <img src="assets/images/gifts/Personalized Photo Mug.png">
          <span>Photo Mug</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Personalized Cushion.webp">
          <span>Personalized Cushion</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Custom Photo Frame.webp">
          <span>Kids Hampers</span>
        </div>
      
        <div class="mega-card">
          <img src="assets/images/gifts/Wedding Photo Frame.webp">
          <span>Luxury Hampers</span>
        </div>
      </div>


    </div>
  </div>

</div>
<!-- =====================================================
     MAIN CONTAINER START
===================================================== -->
<div class="container mt-3">
  <div class="row">

    <!-- =============================
         LEFT SIDEBAR
    ============================= -->
    <div class="col-lg-3 col-md-4 mb-3">

      <h5 class="fw-bold mb-3">CATEGORIES</h5>

      <ul class="list-unstyled category-menu">

        <!-- ALL -->
        <li class="category-parent">
          <a onclick="filterProducts({})">🛍️ All Products</a>
        </li>

        <!-- CHOCOLATE -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">🍫 Chocolates <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'chocolate'})">All Chocolates</a></li>
            <li><a onclick="filterProducts({sub_category:'Dark Chocolate'})">Dark Chocolate</a></li>
            <li><a onclick="filterProducts({sub_category:'Milk Chocolate'})">Milk Chocolate</a></li>
          </ul>
        </li>

        <!-- CAKES -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">🎂 Cakes <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'cake'})">All Cakes</a></li>
            <li><a onclick="filterProducts({sub_category:'Chocolate Cake'})">Chocolate Cake</a></li>
            <li><a onclick="filterProducts({sub_category:'Butterscotch Cake'})">Butterscotch Cake</a></li>
          </ul>
        </li>

        <!-- FLOWERS -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">🌹 Flowers <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'flowers'})">All Flowers</a></li>
            <li><a onclick="filterProducts({sub_category:'Rose Bouquet'})">Rose Bouquet</a></li>
            <li><a onclick="filterProducts({sub_category:'Mixed Flowers'})">Mixed Flowers</a></li>
          </ul>
        </li>

        <!-- TEDDY -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">🧸 Teddy <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'teddy'})">All Teddy</a></li>
            <li><a onclick="filterProducts({sub_category:'Small Teddy'})">Small Teddy</a></li>
            <li><a onclick="filterProducts({sub_category:'Big Teddy'})">Big Teddy</a></li>
          </ul>
        </li>

        <!-- ACCESSORIES -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">👜 Accessories <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'accessories'})">All Accessories</a></li>
            <li><a onclick="filterProducts({sub_category:'Wallet'})">Wallet</a></li>
            <li><a onclick="filterProducts({sub_category:'Belt'})">Belt</a></li>
            <li><a onclick="filterProducts({sub_category:'Sunglasses'})">Sunglasses</a></li>
          </ul>
        </li>

        <!-- PERSONALIZED -->
        <li class="category-parent">
          <a onclick="toggleSub(this)">🎁 Personalized <span>▾</span></a>
          <ul class="subcategory">
            <li><a onclick="filterProducts({category:'personalized'})">All Personalized</a></li>
            <li><a onclick="filterProducts({sub_category:'Photo Mug'})">Photo Mug</a></li>
            <li><a onclick="filterProducts({sub_category:'Photo Frame'})">Photo Frame</a></li>
          </ul>
        </li>

      </ul>
    </div>



    
    <!-- =============================
         PRODUCT GRID START
    ============================= -->
   
<!-- =============================
     PRODUCTS START
============================= -->

<div class="col-md-9">
<div class="row g-2" id="productGrid">
    @foreach($products as $product)
    <div class="product-item col-lg-3 col-md-4 col-sm-6 mb-3" 
         data-category="{{ $product->category }}" 
         data-type="{{ $product->type }}" 
         data-occasion="{{ $product->occasion }}"
         data-forwhom="{{ $product->forWhom }}"
         data-sub-category="{{ $product->sub_category }}">
        
        <div class="product-card">
        <div class="img-box overflow-hidden" onclick="window.location.href='{{ route('product.show', $product->id) }}'" style="cursor: pointer;">
    <img src="{{ asset($product->thumbnail) }}" 
         class="w-full h-64 object-cover transition-transform duration-300 hover:scale-110 rounded-t-lg shadow-sm"
         alt="{{ $product->name }}"
         onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
</div>

            <div class="product-info">
                <h4 class="product-title" onclick="window.location.href='{{ route('product.show', $product->id) }}'" style="cursor: pointer;">
                    {{ $product->name }}
                </h4>
                
                <div class="price">₹{{ number_format($product->price) }}</div>
                
                <div class="product-actions">
                <button class="cart-btn" onclick="handleAddToCart({{ $product->id }}, {{ $product->stock }})">
    ADD TO BAG
</button>

                    <button class="wishlist-btn" 
    onclick="toggleWishlist({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ asset($product->image) }}', this)">
    <i class="bi {{ in_array($product->id, $wishlistIds) ? 'bi-heart-fill text-danger' : 'bi-heart' }} heart-icon-{{ $product->id }}"></i>
</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
</div>
</div>
</div>
</div>
</div>

<!-- ================= END FOOTER ================= -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ૧. આ ફંક્શન Navbar ના નંબર અપડેટ કરશે



// SweetAlert2 CDN (જો તમારા પ્રોજેક્ટમાં ન હોય તો આ લાઈન ઉપર ઉમેરવી)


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

// તમારું અસલી ફંક્શન જે ડેટાબેઝમાં એડ કરે છે
function saveToDatabaseCart(productId) {
    fetch("{{ route('cart.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(async response => {
        const data = await response.json();
        if (response.ok && data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Added!',
                text: 'Product added to your bag.',
                timer: 1500,
                showConfirmButton: false
            });
            updateNavbarCounts();
        } else {
            // Aa line "Something went wrong" ne badle Controller no error (Out of Stock) batavse
            Swal.fire({
                icon: 'warning',
                title: 'Limit Exceeded',
                text: data.error || 'Sorry, cannot add more of this item.',
                confirmButtonColor: '#db2777'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Network error, please try again.', 'error');
    });
}


  // Blade દ્વારા લોગિન સ્ટેટને JS વેરીએબલમાં સેવ કરો
const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};


function addToWishlist(productId, button) {
    const icon = button.querySelector('i');

    fetch("{{ route('wishlist.toggle') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ id: productId })
    })
    .then(response => {
        if (response.status === 401) throw new Error('Unauthenticated');
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            if (data.action === 'added') {
                icon.classList.remove('bi-suit-heart');
                icon.classList.add('bi-heart-fill', 'text-danger');
            } else {
                icon.classList.remove('bi-heart-fill', 'text-danger');
                icon.classList.add('bi-suit-heart');
            }
            updateBadges();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Please login first!");
    });
}
function addToCart(id, name, price, image) {
    const authCheck = {{ Auth::check() ? 'true' : 'false' }};

    if (!authCheck) {
        alert("Please login first!");
        window.location.href = "{{ route('login') }}";
        return;
    }

    // ડેટાબેઝમાં સેવ કરવા માટે Fetch API નો ઉપયોગ
    fetch("{{ url('/cart/add') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: id,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // સર્વર પર સેવ થઈ ગયા પછી LocalStorage પણ અપડેટ કરો (Navbar માટે)
            updateLocalCart(id, name, price, image);
            alert(name + " ડેટાબેઝ અને કાર્ટમાં ઉમેરાઈ ગયું છે!");
        }
    })
    .catch(error => console.error('Error:', error));
}


function updateLocalCart(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const index = cart.findIndex(item => item.id == id);
    if (index > -1) { cart[index].qty += 1; } 
    else { cart.push({ id, name, price, image, qty: 1 }); }
    localStorage.setItem('cart', JSON.stringify(cart));
    updateNavbarCounts();
}
/* ===============================
   GLOBAL STORAGE HELPERS
================================ */
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

updateCartCount();
updateWishlistCount();

// CSRF Token સેટઅપ
const csrfToken = "{{ csrf_token() }}";



// ૨. Navbar ના આંકડા પેજ લોડ વખતે અપડેટ કરવા
// જૂનો કોડ બદલીને આ રીતે લખો
// gifts.blade.php માં લાઇન 1199 થી 1206 બદલો
async function updateCountsOnLoad() {
    try {
        const response = await fetch("{{ url('/cart-count') }}");
        if (response.ok) {
            const data = await response.json();
            const cartBadge = document.getElementById('cartCount');
            if(data.count > 0 && cartBadge) {
                cartBadge.innerText = data.count;
                cartBadge.style.display = 'flex';
            }
        }
    } catch (error) {
        console.error("Cart count error:", error);
    }
}

document.addEventListener('DOMContentLoaded', updateCountsOnLoad);
function showAllProducts() {
  document.querySelectorAll(".product-item").forEach(p => {
    p.style.display = "block";
  });
  closeMegaDropdowns();
}

/* ===============================
   MEGA NAVBAR DROPDOWN
================================ */

const megaItems = document.querySelectorAll(".mega-item[data-target]");
const megaDropdowns = document.querySelectorAll(".mega-dropdown");

megaItems.forEach(item => {
  item.addEventListener("mouseenter", () => {
    closeMegaDropdowns();
    document.getElementById(item.dataset.target).classList.add("show");
  });
});

document.querySelector(".mega-nav").addEventListener("mouseleave", () => {
  closeMegaDropdowns();
});

function closeMegaDropdowns() {
  megaDropdowns.forEach(d => d.classList.remove("show"));
}

/* ===============================
   SIDEBAR TOGGLE
================================ */

function toggleSub(el) {
  const sub = el.nextElementSibling;
  if (!sub) return;

  sub.style.display = sub.style.display === "block" ? "none" : "block";
}

/* ===============================
   ADD TO CART
================================ */
// ૧. Add to Cart ફંક્શન


// ૨. Wishlist ફંક્શન
function toggleWishlist(id, name, price, image, btn) {
    const icon = btn.querySelector('i');
    
    // AJAX Request
    fetch("{{ route('wishlist.toggle') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json", // આ લાઈન ઉમેરવી જરૂરી છે
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: id
        })
    })
    .then(async response => {
        const data = await response.json();
        if (response.status === 401) {
            alert('તમારું સેશન પૂરું થઈ ગયું છે, મહેરબાની કરીને ફરી લોગિન કરો.');
            window.location.href = "{{ route('login') }}";
            return;
        }
        if (!response.ok) throw new Error(data.message || 'Something went wrong');
        return data;
    })
    .then(data => {
        if (data.status === 'added') {
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill', 'text-danger');
        } else if (data.status === 'removed') {
            icon.classList.remove('bi-heart-fill', 'text-danger');
            icon.classList.add('bi-heart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Wishlist error: ' + error.message);
    });
}
function updateCartCount() {
  // 1. Get the latest data
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const count = cart.reduce((sum, p) => sum + p.qty, 0);
  const el = document.getElementById("cartCount");
  
  if (el) {
    // 2. Update the number
    el.textContent = count > 0 ? count : ""; 
    
    // 3. CRITICAL: Update visibility so it shows without refresh
    if (count > 0) {
      el.style.display = "flex"; // Show red circle
    } else {
      el.style.display = "none"; // Hide if empty
    }
  }
}

/* ===============================
   WISHLIST
================================ */


function updateWishlistCount() {
  const el = document.getElementById("wishlistCount");
  if (el) el.textContent = wishlist.length;
}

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
function filterProducts(criteria) {
  const items = document.querySelectorAll('.product-item');

  items.forEach(item => {
    // કાર્ડમાંથી ડેટા મેળવો
    const itemCategory = item.getAttribute('data-category');
    const itemSub = item.getAttribute('data-sub-category'); // અહીં પણ sub_category કરો

    let show = true;

    // Category ચેક કરો
    if (criteria.category && itemCategory !== criteria.category) {
      show = false;
    }

    // Sub Category (Dark Chocolate વગેરે) ચેક કરો
    if (criteria.sub_category && itemSub !== criteria.sub_category) {
      show = false;
    }

    item.style.display = show ? 'block' : 'none';
  });
}



const params = new URLSearchParams(window.location.search);
const occasion = params.get("occasion");
const forWhom = params.get("for");

if (occasion || forWhom) {
  filterProducts({
    occasion: occasion,
    forWhom: forWhom
  });
}
function updateNavbarCounts() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    
    const cartBadge = document.getElementById('cartCount');
    const wishlistBadge = document.getElementById('wishlistCount');
    
    // Update Cart Badge
    if (cartBadge) {
        const cartTotal = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
        if (cartTotal > 0) {
            cartBadge.innerText = cartTotal;
            cartBadge.style.display = "flex"; // Show only if items exist
        } else {
            cartBadge.style.display = "none"; // Hide if empty
        }
    }
    
    // Update Wishlist Badge
    if (wishlistBadge) {
        if (wishlist.length > 0) {
            wishlistBadge.innerText = wishlist.length;
            wishlistBadge.style.display = "flex"; // Show only if items exist
        } else {
            wishlistBadge.style.display = "none"; // Hide if empty
        }
    }
}
// Ensure this runs when the page loads
document.addEventListener('DOMContentLoaded', updateNavbarCounts);

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/common.js"></script>
<script src="assets/js/cart.js"></script>
<script src="assets/js/wishlist.js"></script>
</body>
</html>
@endsection {{-- 3. Content section puro karo --}}