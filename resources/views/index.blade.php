{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')

{{-- 2. Content section suru karo --}}
@section('content')
<style>
/* The Container */
.nav-container {
  max-width: 1300px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  padding: 0 20px;
  height: 40px;
}

/* 1. Left Section (Logo) */
.logo {
  flex: 1; /* Takes up 1/3 of the space */
  display: flex;
  justify-content: flex-start;
}

/* 2. Middle Section (Menu) */
/* 1. Control the GAP between the menu items */


/* 2. Increase the FONT SIZE of the links */
.nav-links li a {
    font-size: 16px;         /* Increased size for better visibility */
    font-weight: 300;        /* Bold look */
    text-decoration: none;
    color: #4f4f4f;
    transition: all 0.3s ease;
    display: inline-block;
}

/* 3. Add a hover effect to make it look interactive */
.nav-links li a:hover {
    color: #ff3b5c;
    transform: translateY(-2px); /* Slight lift on hover */
}

/* 3. Right Section (Icons) */
.nav-right {
  flex: 1; /* Takes up 1/3 of the space */
  display: flex;
  justify-content: flex-end; /* Pushes icons to the far right */
  align-items: center;
  gap: 20px;
}

/* Reset for the dropdown button to remove extra Bootstrap space */
.nav-right .btn {
  padding: 0;
  margin-left: 5px;
}















.finder-box-common{
  max-width:1200px;
  margin:40px auto;
  background:#fdeaea;
  border:2px solid #ff3b5c;
  border-radius:22px;
  padding:40px 50px;
}


/* COMMON */
/* Change this in your <style> section */
.finder-screen {
  display: none;       /* This removes the hidden space entirely */
  padding: 20px 0;     /* This reduces the huge gap above and below the box */
  text-align: center;
  opacity: 0;
  transform: translateX(40px);
  transition: all .4s ease;
}

.finder-screen.active {
  display: block !important; /* This only takes up space when the screen is visible */
  opacity: 1;
  transform: translateX(0);
}

/* 1. Remove outer section gaps */
.gift-finder-wrapper {
    padding-top: 0px !important;    /* Removes space at the very top */
    padding-bottom: 0px !important; /* Removes space at the very bottom */
    margin-top: 0px !important;
}

/* 2. Tighten the Progress Bar area */
.finder-progress {
    margin-top: 0px !important;     /* Pulls bar to the top */
    margin-bottom: 0px !important; /* Reduces gap between bar and "Step 1 of 4" */
    padding: 0 !important;
}

.progress-text {
    margin: 3px 0 10px 0 !important; /* Tightens the "Step 1 of 4" text spacing */
}

/* 3. Tighten the Content Card (Screen 1) */
.screen1-box {
    margin-top: 0px !important;     /* Pulls the pink box closer to the progress bar */
    padding: 5px !important;       /* Reduces internal white space inside the box */
}

/* 4. Remove default heading/paragraph margins that push elements apart */
.screen1-text h2 {
    margin-top: 0 !important; 
}

.screen1-text p {
    margin-bottom: 0 !important;
}

/* SCREEN 1 */
.screen1-box{
  background:#fdeaea;
  border:2px solid #ff3b5c;
  border-radius:22px;
  padding:20px 25px;
  display:flex;
  align-items:center;
  justify-content: space-between;
  min-height: 320px;
  overflow: hidden; 
  gap:20px;
}

.screen1-text{
  flex:1.3;
}

.screen1-text h2{
  font-size:42px;
  color:#e11d48;
  font-weight:700;
}

.screen1-text p{
  font-size:18px;
  color:#475569;
  margin-top:8px;
}


.screen1-image{
  flex:1;
  height: 100%;       /* 🔥 REQUIRED */
  background-image: url("assets/images/giftfind.png");
  background-repeat: no-repeat;    /* ❗ VERY IMPORTANT */
  background-size: contain;        /* 🔥 CUT NAHI HOGA */
  background-position: right center;
  display:flex;
  justify-content:center;
}

.screen1-image img{
  width:260px;
  height:auto;
  object-fit:contain;
}

.screen1-btn{
  flex:0.8;
  text-align:right;
}

.screen1-btn button{
  background:#e11d48;
  color:#fff;
  border:none;
  padding:16px 32px;
  font-size:18px;
  border-radius:14px;
  cursor:pointer;
}

/* SCREEN 2 */
.center-title{
  text-align:center;
  font-size:32px;
  margin-bottom:30px;
}

.recipient-grid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:20px;
}

.recipient-card{
  border:1px solid #cbd5e1;
  border-radius:16px;
  padding:30px 10px;
  text-align:center;
  cursor:pointer;
  background:#fff;
}

.recipient-card i{
  font-size:38px;
  color:#475569;
  display:block;
  margin-bottom:10px;
}

.recipient-card span{
  font-size:16px;
  font-weight:500;
}

/* SCREEN 1 WRAPPER */
.finder-screen{
  padding: 50px 0;
  text-align: center;
}

.finder-screen h2{
  font-size: 32px;
  margin-bottom: 30px;
}

.relation-grid{
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px,1fr));
  gap: 20px;
  max-width: 900px;
  margin: auto;
}

.relation-grid div{
  padding: 18px;
  border: 2px solid #eee;
  border-radius: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
  background: #fff;
}

.relation-grid div:hover{
  background: #d1001c;
  color: #fff;
  border-color: #d1001c;
}



/* MAIN HERO BOX */
.screen1-box {
  max-width: 1200px;
  margin: 40px auto;
  background: #fdecee;
  border: 2px solid #f43f5e;
  border-radius: 24px;
  height: 150px;          /* 👈 BOX CHHOTA */
  padding: 40px 60px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;

  padding: 40px 50px;
  gap: 30px;
}

/* TEXT */
.screen1-text {
  flex: 1;
}

.screen1-text h2 {
  font-size: 42px;
  color: #e11d48;
  margin-bottom: 10px;
}

.screen1-text p {
  font-size: 18px;
  color: #374151;
}

/* IMAGE WRAPPER */
.screen1-image{
  flex: 1;
  height: 100%;          /* 🔥 FULL BOX HEIGHT */
  display: flex;
  align-items: center;
  justify-content: flex-end;
}



.screen1-image img{
  max-height: 500%;           /* 🔥 IMAGE BOX KE ANDAR FULL */
  width: auto;
  max-width: 100%;
  object-fit: contain;  /* ❗ CUT NA HO */
}


/* BUTTON */
.screen1-btn {
  flex: 0.5;
  text-align: right;
}

.screen1-btn button {
  background: #e11d48;
  color: #fff;
  border: none;
  padding: 14px 30px;
  font-size: 16px;
  border-radius: 30px;
  cursor: pointer;
}
@media (max-width: 768px) {
  .screen1-box {
    flex-direction: column;
    text-align: center;
  }

  .screen1-btn {
    text-align: center;
  }
}


/* SCREEN 2 BACKGROUND */
.screen2-box{
  background:#fdeaea;           /* IGP pink */
  border:2px solid #ff3b5c;
  border-radius:22px;
  padding:40px 50px;
}

/* ICON CARDS */
.recipient-grid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:20px;
  margin-top:30px;
}

.recipient-card{
  background:#fff;
  border:1px solid #cbd5e1;
  border-radius:16px;
  padding:25px 10px;
  text-align:center;
  cursor:pointer;
  transition:.2s;
}

.recipient-card:hover{
  border-color:#e11d48;
  transform:translateY(-4px);
}

.recipient-card img{
  width:56px;
  height:56px;
  object-fit:contain;
  margin-bottom:12px;
}

.recipient-card span{
  font-size:15px;
  font-weight:500;
  color:#334155;
}
/* MAIN SCREEN */
#screen1{
  width: 100%;
}




/* ===== FINDER COMMON ===== */
.finder-screen {
  padding: 70px 20px;
  text-align: center;
}



.finder-title {
  font-size: 32px;
  font-weight: 700;
}

.finder-sub {
  opacity: 0.9;
  margin-bottom: 40px;
}

/* ===== GRID ===== */
.finder-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 25px;
  max-width: 1000px;
  margin: auto;
}

/* ===== CARD ===== */
.finder-card {
  background: #fff;
  color: #333;
  border-radius: 14px;
  overflow: hidden;
  cursor: pointer;
  transition: 0.3s ease;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.finder-card img {
  width: 100%;
  height: 140px;
  object-fit: cover;
}

.finder-card span {
  display: block;
  padding: 12px;
  font-weight: 600;
}

.finder-card:hover {
  transform: translateY(-6px);
}

.finder-screen{
  opacity:0;
  transform:translateX(40px);
  transition:all .4s ease;
}

.finder-screen.active{
  opacity:1;
  transform:translateX(0);
}


.back-btn{
  background:none;
  border:none;
  color:#e11d48;
  font-weight:600;
  cursor:pointer;
  margin-bottom:20px;
}
/* ===== PROGRESS BAR ===== */
.finder-progress{
  max-width:1200px;
  margin:0 auto 30px;
}

.progress-track{
  width:100%;
  height:3px;
  background:#ffd1d9;
  border-radius:10px;
  overflow:hidden;
}

.progress-fill{
  height:100%;
  width:25%; /* Step 1 */
  background:#e11d48;
  transition:width .4s ease;
}

.progress-text{
  margin-top:4px;
  font-size:14px;
  color:#555;
}
/* ===== FEATURED / BEST SELLER PRODUCT CARD ===== */
.product-card{
  background:#fff;
  border-radius:18px;
  padding:7px;
  text-align:center;
  position:relative;
  transition:all .3s ease;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  height:50%;
}

/* HOVER EFFECT */
.product-card:hover{
  transform:translateY(-8px);
  box-shadow:0 18px 40px rgba(225,29,72,0.25);
}

/* PRODUCT IMAGE */
.product-card img{
  width:100%;
  height:100px;
  object-fit:cover;
  border-radius:14px;
  margin-bottom:6px;
}

/* PRODUCT NAME */
.product-card h5{
  font-size:9px;
  font-weight:600;
  color:#1f2937;
  margin:5px 0 3px;
}

/* PRICE */
.product-card p{
  font-size:18px;
  font-weight:700;
  color:#e11d48;
  margin-bottom:6px;
}

/* CART BUTTON */
.product-card .cart-btn,
.product-card button{
  background:#be536a;
  color:#fff;
  border:none;
  padding:5px 7px;
  font-size:14px;
  border-radius:10px;
  cursor:pointer;
  margin:2px;
}

/* WISHLIST BUTTON */
.product-card .wishlist-btn{
  background:#fff;
  color:#b52c4a;
  border:1px solid #b94d65;
  width:38px;
  height:28px;
  border-radius:50%;
  font-size:16px;
  line-height:36px;
}

.product-card .wishlist-btn:hover{
  background:#b06978;
  color:#fff;
}


@media(max-width:768px){

.recipient-grid{
  grid-template-columns:repeat(2,1fr);
}

.finder-grid{
  grid-template-columns:repeat(2,1fr);
}

.finder-card img{
  height:110px;
}

.screen1-box{
  flex-direction:column;
  text-align:center;
  height:auto;
}

.screen1-image img{
  max-height:180px;
}

}





/* Gift Card Teaser Styles */
.gift-card-teaser {
  background: linear-gradient(to right, #fff5f8, #ffffff);
  overflow: hidden;
}

.teaser-preview-wrapper {
  position: relative;
  padding: 20px;
}

.mini-gift-card {
  width: 100%;
  max-width: 400px;
  height: 220px;
  background: #d14c7b; /* Match your pink theme */
  border-radius: 15px;
  position: relative;
  box-shadow: 0 15px 35px rgba(209, 76, 123, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  margin: 0 auto;
  transform: rotate(-3deg);
  transition: transform 0.3s ease;
}

.mini-gift-card:hover {
  transform: rotate(0deg) scale(1.05);
}

.mini-card-content {
  text-align: center;
  font-family: 'Pacifico', cursive; /* Using the fonts from your gift-card.html */
  padding: 20px;
}

.preview-title { font-size: 1.5rem; margin-bottom: 10px; }
.preview-msg { font-size: 0.9rem; opacity: 0.9; }

.floating-sticker, .floating-sticker-2 {
  position: absolute;
  font-size: 2.5rem;
  color: #ffc107;
  animation: float 3s ease-in-out infinite;
}

.floating-sticker { top: 10%; left: 10%; }
.floating-sticker-2 { bottom: 10%; right: 10%; animation-delay: 1.5s; }

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}



.text-pink { color: #d14c7b; }

.basket-preview-container {
    position: relative;
    text-align: center;
    border: 1px solid #fce4ec;
}

.step-num-circle {
    width: 40px;
    height: 40px;
    background: #d14c7b;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.preview-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ffc107;
    font-size: 10px;
    padding: 3px 10px;
    border-radius: 20px;
    font-weight: bold;
}

/* Floating Animation */
.floating-items .item-icon {
    position: absolute;
    font-size: 2rem;
    animation: floatAnim 4s infinite ease-in-out;
    opacity: 0.8;
}

.i1 { top: 10%; left: 10%; animation-delay: 0s; }
.i2 { top: 10%; right: 10%; animation-delay: 1s; }
.i3 { bottom: 40%; left: 5%; animation-delay: 2s; }
.i4 { bottom: 40%; right: 5%; animation-delay: 3s; }

@keyframes floatAnim {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.btn-filll {
    background: #d14c7b;
    color: white !important;
    padding: 12px 30px;
    border-radius: 50px;
    transition: 0.3s;
    border: none;
}
.btn-filll:hover {
    background: #a33b60;
    transform: translateY(-3px);
}


@keyframes slideIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.finder-screen.active {
  display: block;
  animation: slideIn 0.5s ease forwards;
}









/* Container height and spacing */
.premium-nav-hub {
    background: #ffffff;
    overflow: hidden;
}

/* Artistic Floating Circles */
.art-circle-1 {
    position: absolute;
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
    border-radius: 50%;
    top: -50px;
    left: -20px;
    z-index: 1;
    filter: blur(40px);
    opacity: 0.6;
}

.art-circle-2 {
    position: absolute;
    width: 200px;
    height: 200px;
    background: #d14c7b;
    border-radius: 50%;
    bottom: -30px;
    right: 50px;
    z-index: 1;
    opacity: 0.1;
}

.featured-glass-content {
    position: relative;
    z-index: 2; /* Sits above circles */
}

.text-pink-glow {
    color: #d14c7b;
    text-shadow: 0 0 15px rgba(209, 76, 123, 0.2);
}

.bg-pink-gradient {
    background: linear-gradient(90deg, #d14c7b, #e91e63);
    color: white;
}

/* Premium Pill Item Styles */
.nav-pill-item {
    display: flex;
    align-items: center;
    background: white;
    padding: 15px 25px;
    border-radius: 100px; /* Pill Shape */
    text-decoration: none;
    color: inherit;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid #f1f1f1;
    position: relative;
}

.pill-img-wrapper {
    width: 70px;
    height: 70px;
    position: relative;
}

.pill-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.pill-badge-mini {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #d14c7b;
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    border: 2px solid white;
}

.pill-icon-arrow {
    margin-left: auto;
    font-size: 32px;
    color: #eee;
    transition: 0.3s;
}

/* Interactive Hover States */
.nav-pill-item:hover {
    transform: translateX(15px) scale(1.02);
    border-color: #d14c7b;
    box-shadow: 0 20px 40px rgba(209, 76, 123, 0.15) !important;
}

.nav-pill-item:hover .pill-icon-arrow {
    color: #d14c7b;
    transform: rotate(-90deg); /* Points down/sideways on hover */
}

.btn-main-pro {
    background: #d14c7b;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 10px 20px rgba(209, 76, 123, 0.2);
    transition: 0.3s;
}



/* Title Artistic Circle */
.title-bg-circle {
    position: absolute;
    width: 130px;
    height: 130px;
    background: rgba(198, 40, 40, 0.05); /* Very light red */
    border-radius: 50%;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 0;
}

.text-pink-glow {
    color: #c62828;
    text-shadow: 0 0 10px rgba(198, 40, 40, 0.1);
}

/* Premium Product Card */
.product-card-premium {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid #f0f0f0;
}

.premium-img-box {
    position: relative;
    height: 200px;
    background: #fdfdfd;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.premium-img-box img {
    max-height: 80%;
    max-width: 80%;
    object-fit: contain;
    transition: 0.5s;
}

/* Hover Action Icons */
.premium-actions {
    position: absolute;
    top: 15px;
    right: -50px; /* Hidden initially */
    display: flex;
    flex-direction: column;
    gap: 10px;
    transition: 0.4s;
}

.product-card-premium:hover .premium-actions {
    right: 15px; /* Slides in from right */
}

.product-card-premium:hover .premium-img-box img {
    transform: scale(1.1);
}

.p-action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: white;
    color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.p-action-btn:hover {
    background: #c62828;
    color: white;
}

.product-card-premium:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}

/* Trending Section Line */
.trending-line {
    height: 2px;
    background: linear-gradient(90deg, #c62828, transparent);
    flex-grow: 1;
    margin: 0 40px;
    opacity: 0.3;
}

/* Dark Card Styling */
.trending-card-dark {
    background: #262626;
    border-radius: 15px;
    overflow: hidden;
    transition: 0.4s;
    border: 1px solid #333;
}

.trending-img-container {
    position: relative;
    height: 220px;
    background: #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
}

.trending-img-container img {
    max-height: 90%;
    max-width: 90%;
    object-fit: contain;
    transition: 0.6s ease;
}

/* Tool Overlays (Hidden by default) */
.trending-overlay-tools {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    opacity: 0;
    transition: 0.3s;
}

.trending-card-dark:hover .trending-overlay-tools {
    opacity: 1;
}

.trending-card-dark:hover .trending-img-container img {
    transform: scale(1.1) rotate(2deg);
}

.t-icon-btn {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    border: none;
    background: #c62828;
    color: white;
    font-size: 18px;
    transform: translateY(20px);
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.trending-card-dark:hover .t-icon-btn {
    transform: translateY(0);
}

.t-icon-btn:hover {
    background: white;
    color: #c62828;
}

.trending-card-dark:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    border-color: #c62828;
}





















/* Hero Hamper Styling */
.hamper-hero-card {
    position: relative;
    height: 440px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}
.hamper-hero-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}
.hamper-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, transparent 60%);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 30px;
}
.hamper-hero-card:hover img { transform: scale(1.08); }

/* List Item Styling */
.hamper-list-item {
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 15px;
    padding: 12px;
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}
.h-list-img {
    width: 85px;
    height: 85px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
}
.h-list-img img { width: 100%; height: 100%; object-fit: cover; }
.h-list-body { padding-left: 15px; flex-grow: 1; }

.hamper-list-item:hover {
    transform: translateX(8px);
    border-color: #c62828;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05) !important;
}

/* Mini Control Buttons */
.btn-mini-cart, .btn-mini-wish {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: none;
    font-size: 13px;
    transition: 0.3s;
}
.btn-mini-cart { background: #c62828; color: white; }
.btn-mini-wish { background: #f8f9fa; color: #444; }
.btn-mini-cart:hover { background: #333; }




/* Change this in your CSS */
.hero-section {
  padding: 30px 0; /* Reduced from likely 100px+ */
  min-height: auto; /* Allow it to be shorter */
}

.hero-content h1 {
  font-size: 32px; /* Slightly smaller to save space */
}


/* Container & Card Design */
.builder-card-premium {
  height: 300px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 40px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    z-index: 2;
}

.text-pink-gradient {
    background: linear-gradient(45deg, #ff077b, #d42568);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Floating Background Shapes */
.design-circle {
    position: absolute;
    border-radius: 50%;
    z-index: 1;
    filter: blur(50px);
}
.circle-1 { width: 200px; height: 200px; background: #ffe4e6; top: -50px; left: -50px; }
.circle-2 { width: 150px; height: 150px; background: #fff1f2; bottom: -30px; right: 10%; }

/* Image Animation */
.main-basket-img {
    filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1));
    transition: transform 0.5s ease;
}
.basket-animation-container:hover .main-basket-img {
    transform: scale(1.05) rotate(-2deg);
}

/* Steps Styling */
.design-steps-grid {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.step-item {
    text-align: center;
    font-weight: 600;
    font-size: 0.85rem;
}
.step-icon {
    width: 35px;
    height: 35px;
    background: #c96565;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 8px;
    box-shadow: 0 4px 10px rgba(255, 7, 123, 0.3);
}
.step-line {
    flex-grow: 1;
    height: 2px;
    background: #eee;
    margin: 0 15px;
    margin-bottom: 25px;
}

/* Button Design */
.btn-gradient-launch {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(45deg, #cf5252, #be2f2f);
    color: white !important;
    padding: 15px 30px;
    border-radius: 50px;
    font-weight: bold;
    font-size: 1.1rem;
    transition: 0.3s all ease;
    border: none;
}
.btn-gradient-launch:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(212, 37, 104, 0.4);
}

/* Glass Badge */
.custom-badge-glass {
    background: rgba(255, 7, 123, 0.05);
    border: 1px dashed #d10e0e;
    border-radius: 15px;
    color: #bd2f2f;
}










.text-pink {
  color: #d42568;
}

#hampers-home-section .product-card-premium {
  border-radius: 12px;
  overflow: hidden;
  transition: 0.3s ease;
}

#hampers-home-section .premium-img-box {
  background: #f8f8f8;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

#hampers-home-section .premium-img-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Make it look neat on hover */
#hampers-home-section .product-card-premium:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.btn-outline, .btn-filll {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 16px;       /* Horizontal padding makes them look consistent */
    border-radius: 50px;     /* Rounded pill shape */
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 2px solid #d43f58;
}

.btn-outline {
    background: transparent;
    color: #ca334c;
    margin-right: 10px;
}

.btn-filll {
    background: #c64e62;
    color: white;
}

/* Hover: Fill the outline one, lighten the filled one */
.btn-outline:hover {
    background: #a13648;
    color: white;
}

.btn-filll:hover {
    background: #a31831;
    border-color: #a63449;
}













.hero-slider {
    position: relative;
    width: 100%;
    height: 65vh;
    overflow: hidden;
}

.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    z-index: 1;
}

.hero-slide.active {
    opacity: 1;
    z-index: 2;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(231, 220, 220, 0.45);
}

.hero-content {
    position: relative;
    z-index: 3;
    color: white;
    text-align: center;
    padding: 20px;
    max-width: 800px;
}

/* Occasion Grid Styling */
.occasion-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin: 20px auto;
    max-width: 500px;
}

.occasion-grid a {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid white;
    color: white;
    padding: 10px;
    border-radius: 5px;
    font-size: 0.9rem;
    transition: 0.3s;
}

.occasion-grid a:hover {
    background: white;
    color: #333;
}

/* Slide Label (Slide 2) */
.slide-label {
    background: #ff4757;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    margin-bottom: 10px;
    display: inline-block;
}

/* Dots Styling */
.slider-dots {
    position: absolute;
    bottom: 30px;
    width: 100%;
    text-align: center;
    z-index: 10;
}

.dot {
    height: 12px;
    width: 12px;
    background: rgba(255,255,255,0.5);
    border-radius: 50%;
    display: inline-block;
    margin: 0 6px;
    cursor: pointer;
}

.dot.active {
    background: white;
    transform: scale(1.3);
}

@media (max-width: 600px) {
    .occasion-grid { grid-template-columns: repeat(2, 1fr); }
    .hero-content h1 { font-size: 2rem; }
}









/* 1. THE KEN BURNS EFFECT (Zooming Background) */
@keyframes kenburns {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}

.hero-slide.active {
    opacity: 1;
    z-index: 2;
    animation: kenburns 10s ease-out forwards;
}

/* 2. TEXT ANIMATION SYSTEM */
.animate-up {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.2, 1, 0.3, 1);
}

.active .animate-up {
    opacity: 1;
    transform: translateY(0);
}

.delay-1 { transition-delay: 0.2s; }
.delay-2 { transition-delay: 0.4s; }
.delay-3 { transition-delay: 0.6s; }

/* 3. GLASSMORPHISM STYLE */
.glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white !important;
}

.glass-card h4, .glass-card b { color: #b41212cc; }

/* 4. THE UNIQUE GRID */
.glass-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-top: 30px;
}

.grid-item {
    background: rgba(199, 55, 55, 0.1);
    padding: 20px;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    transition: 0.3s;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.grid-item i { font-size: 1.5rem; margin-bottom: 8px; color: #c93f3f; }

.grid-item:hover {
    background: #ff4757;
    transform: translateY(-5px);
    border-color: #ff4757;
}

/* BUTTONS */
.main-btn {
    background: #ce747b;
    border: none;
    padding: 15px 40px;
    border-radius: 50px;
    box-shadow: 0 8px 20px rgba(255, 71, 87, 0.3);
}

.text-link {
    color: white;
    margin-left: 20px;
    text-decoration: underline;
    font-weight: 500;
}


/* Update these specific classes in your <style> section */

.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: flex-start; /* Changed from center to move content left */
    padding-left: 10%;           /* Added padding to prevent text from hitting the edge */
    opacity: 0;
    transition: opacity 1s ease-in-out;
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 3;
    color: white;
    text-align: left;           /* Changed from center to align text left */
    padding: 20px;
    max-width: 800px;
}

/* Also update the occasion grid and other centered elements if needed */
.occasion-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin: 20px 0;             /* Changed 'auto' to '0' to align grid left */
    max-width: 500px;
}


@media (max-width: 600px) {
    .hero-slide {
        justify-content: center;
        padding-left: 0;
    }
    .hero-content {
        text-align: center;
    }
    .occasion-grid {
        margin: 20px auto;
    }
}h1 { font-size: 40px; }
h2 { font-size: 32px; }
h3 { font-size: 24px; }
p  { font-size: 15–16px; }
.product-title { font-size: 14px; }









.profile-circle {
  width: 30px;
  height: 30px;
  background: #d74d64; /* Matching your red/pink theme */
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
}

.dropdown-item:hover {
  background-color: #fff1f2;
  color: #e11d48;
}





.dropdown-menu-custom {
  position: absolute;
  top: 40px;
  left: 0;
  background: #fff;
  min-width: 220px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  display: none;
  list-style: none;
  padding: 8px 0;
  border-radius: 6px;
  z-index: 1000;
}

.dropdown-menu-custom li a {
  display: block;
  padding: 10px 18px;
  color: #333;
  text-decoration: none;
  font-weight: 500;
}

.dropdown-menu-custom li a:hover {
  background: #f5f5f5;
  color: #d63384; /* match your theme */
}


/* NAVBAR FIX */
.main-nav {
  position: sticky;
  top: 0;
  z-index: 9999;
}

/* OCCASIONS DROPDOWN FIX */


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



/* Update this section in index.blade.php */
.nav-links {
    display: flex;
    list-style: none;
    /* Reduce gap from 85px to something smaller like 35px or 40px */
    gap: 35px; 
    margin: 0 auto;
    padding: 0;
    align-items: center; /* Keeps text and chevron icon centered */
}

/* Ensure the dropdown list item behaves like other links */
.nav-dropdown {
    display: flex;
    align-items: center;
    position: relative;
}

.nav-dropdown > a {
    display: flex;
    align-items: center;
    gap: 5px; /* Space between "Occasions" text and the arrow icon */
    text-decoration: none;
    color: #4f4f4f;
    font-size: 16px;
    font-weight: 300;
}
/* Base link color (Gray) */
.nav-links li a {
    text-decoration: none;
    color: #4f4f4f; 
    font-weight: 500;
    padding: 10px 0;
    transition: 0.3s;
    position: relative;
}

/* Highlight style: Only applies when the class 'active' is present */
.nav-links li a.active {
    color: #c62828 !important; /* Brand Red */
}

/* Underline effect for the active link */
.nav-links li a.active::after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: #c62828;
}

/* Hover effect */
.nav-links li a:hover {
    color: #c62828;
}

</style>
<!-- ================= CATEGORY BAR ================= -->
<section class="icon-category-bar">
  <a href="{{ ('/birthdaygifts') }}" class="icon-category">
    <i class="bi bi-gift"></i>
    <span>Birthday Gifts</span>
  </a>

  <a href="{{ ('/anniversarygifts') }}" class="icon-category">
    <i class="bi bi-heart"></i>
    <span>Anniversary</span>
  </a>

  <a href="{{ ('/festivalgifts') }}" class="icon-category">
    <i class="bi bi-stars"></i>
    <span>Festivals</span>
  </a>

  <a href="{{ ('/flower&cakegifts') }}" class="icon-category">
    <i class="bi bi-cake2"></i>
    <span>Flowers & Cake</span>
  </a>

  <a href="{{ ('/weddinggifts') }}" class="icon-category">
    <i class="bi bi-people"></i>
    <span>Wedding</span>
  </a>

  <a href="{{ ('/customgifts') }}" class="icon-category">
    <i class="bi bi-pencil-square"></i>
    <span>Custom Gifts</span>
  </a>
</section>



<!-- ================= HERO SECTION ================= -->
<!-- HERO SECTION -->
<!--section class="hero-section">
  <div class="hero-content">

    <h1>
      Make Every <br>
      Moment <span>Special</span>
    </h1>

    <p class="hero-desc">
      Thoughtfully curated gifts for birthdays, weddings & unforgettable moments.
    </p>

    <div class="hero-card">
      <h4>🎯 Not sure what to gift?</h4>
      <p>
        Let us help you find the <b>perfect gift</b> based on the occasion,
        relationship & budget.
      </p>
      <a href="recommendation.html" class="outline-btn">
        Get Gift Recommendations →
      </a>
    </div>

    <a href="gifts.html" class="main-btn">Explore Gifts</a>

    <p class="hero-trust">
      🔒 Secure Payment | ⭐ Trusted by 10,000+ Customers
    </p>

  </div>
</section-->




<section class="hero-slider">

 <section class="hero-slider">
  <div class="hero-slide active" style="background-image:url('assets/images/silde1.jpg')">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      
      <h1 class="animate-up">
        Make Every <br>
        Moment <span>Special</span>
      </h1>

      <p class="hero-desc animate-up delay-1">
        Thoughtfully curated gifts for birthdays, weddings & unforgettable moments.
      </p>

      <div class="hero-card animate-up delay-2">
        <h4>🎯 Not sure what to gift?</h4>
        <p>
          Let us help you find the <b>perfect gift</b> based on the occasion,
          relationship & budget.
        </p>
        <a href="{{ url('/gift-finder') }}" class="outline-btn" style="color: white; border-color: white;">
          Get Gift Suggestion →
        </a>
      </div>

      <div class="btn-group animate-up delay-3">
        <a href="{{ url('/gifts') }} " class="main-btn">Explore Gifts</a>
      </div>

      <p class="hero-trust animate-up delay-3">
        🔒 Secure Payment | ⭐ Trusted by 10,000+ Customers
      </p>

    </div>
  </div>
</section>



  <div class="hero-slide" style="background-image:url('assets/images/silde2.png')">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="slide-label">Custom Creation</span>
      <h1>Make Your Own <br> <span>Gift Hamper</span></h1>
      <p>Select the box, choose the treats, and create a unique gift they'll love.</p>
      <a href="{{ url('/hampers') }}" class="main-btn">Start Building Your Hamper</a>
    </div>
  </div>

  <div class="hero-slide" style="background-image:url('assets/images/silde3.jpg')">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <div class="hero-card">
        <h3>🎯 Gift Finder</h3>
        <p>Take the guesswork out of gifting. Tell us the occasion and budget, and we'll do the rest.</p>
        <a href="{{ url('/gift-finder') }}" class="outline-btn">Find the Perfect Gift →</a>
      </div>
    </div>
  </div>

  <div class="hero-slide" style="background-image:url('assets/images/silde4.webp')">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1>Instant Happiness: <br> <span>Gift Cards</span></h1>
      <p>The perfect last-minute gift. Delivered instantly to their email.</p>
      <a href="{{ url('/gift-cards') }}" class="main-btn">Shop Gift Cards</a>
    </div>
  </div>






  <div class="hero-slide" style="background-image:url('assets/images/silde5.jpeg')">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="animate-up">Gifts for <span>Every Chapter</span></h1>
      <p class="animate-up delay-1">Select an occasion to see our curated picks</p>
      
      <div class="glass-grid animate-up delay-2">
        <a href="{{ url('/birthdaygifts') }}" class="grid-item">
          <i class="bi bi-cake2"></i> <span>Birthday</span>
        </a>
        <a href="{{ url('/anniversarygifts') }}" class="grid-item">
          <i class="bi bi-heart-fill"></i> <span>Anniversary</span>
        </a>
        <a href="{{ url('/festivalgifts') }}" class="grid-item">
          <i class="bi bi-stars"></i> <span>Festivals</span>
        </a>
        <a href="{{ url('/flower&cakegifts') }}" class="grid-item">
          <i class="bi bi-flower1"></i> <span>Flowers</span>
        </a>
        <a href="{{ url('/weddinggifts') }}" class="grid-item">
          <i class="bi bi-person-hearts"></i> <span>Wedding</span>
        </a>
        <a href="{{ url('/customgifts') }}" class="grid-item">
          <i class="bi bi-pencil-square"></i> <span>Custom</span>
        </a>
      </div>
    </div>
  </div>

  <div class="slider-dots">
    <span class="dot active" onclick="changeSlide(0)"></span>
    <span class="dot" onclick="changeSlide(1)"></span>
    <span class="dot" onclick="changeSlide(2)"></span>
    <span class="dot" onclick="changeSlide(3)"></span>
    <span class="dot" onclick="changeSlide(4)"></span>
    </div>

</section>
<section id="trending-section" class="py-5 bg-light overflow-hidden">
  <div class="container">
    
    <div class="position-relative mb-5 text-center">
      <div class="title-bg-circle" style="background: rgba(255, 7, 123, 0.1);"></div>
      <h2 class="display-6 fw-bold position-relative">Trending <span style="color: #d42568;">Gifts</span></h2>
      <p class="text-muted position-relative">Explore the latest gifts that everyone is buying right now.</p>
    </div>

    <div class="row g-4 justify-content-center">
    @foreach($trendingGifts as $product)
<div class="col-6 col-lg-3">
    <div class="product-card-premium shadow-sm">
        <div class="premium-img-box">
            <a href="{{ route('product.details', $product->id) }}">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </a>
            
            <div class="premium-actions">
                {{-- Wishlist Button --}}
                <button type="button" class="p-action-btn" onclick="addToWishlist({{ $product->id }})">
                    <i class="fa-regular fa-heart"></i>
                </button>
                
                {{-- Add to Cart Button --}}
                <button type="button" class="p-action-btn" onclick="addToBag({{ $product->id }})">
                    <i class="fa-solid fa-cart-plus"></i>
                </button>
            </div>
        </div>

        <div class="p-3 text-center">
            <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark">
                <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                <div class="text-danger fw-bold">₹{{ number_format($product->price) }}</div>
            </a>
        </div>
    </div>
</div>
@endforeach
</div>
  </div>
</section>



<section class="premium-nav-hub py-5">
  <div class="container">
    <div class="row align-items-center" style="min-height: 315px;">
      
      <div class="col-lg-6 position-relative mb-5 mb-lg-0">
        <div class="art-circle-1"></div>
        <div class="art-circle-2"></div>
        
        <div class="featured-glass-content">
          <span class="badge rounded-pill bg-pink-gradient mb-3">Curated Store</span>
          <h2 class="display-5 fw-bold mb-3">Featured <br><span class="text-pink-glow">Gifts</span></h2>
          <p class="text-muted lead-sm">Discover our hand-picked selection of premium treasures and seasonal favorites.</p>
          <div class="mt-4">
             <a href="{{ url('/gifts') }}" class="btn-main-pro">View All Collection <i class="bi bi-arrow-right-short"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="pill-stack">
          
          <a href="#best-sellers-section" class="nav-pill-item shadow-lg mb-4">
            <div class="pill-img-wrapper">
              <img src="assets/images/best-seller-thumb.jpg" alt="Best Sellers">
              <div class="pill-badge-mini"><i class="bi bi-star-fill"></i></div>
            </div>
            <div class="pill-info ms-4">
              <h5 class="fw-bold mb-0">Best Sellers</h5>
              <p class="small text-muted mb-0">Our community's most-loved gifts.</p>
            </div>
            <div class="pill-icon-arrow">
              <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
          </a>

          <a href="#trending-section" class="nav-pill-item shadow-lg">
            <div class="pill-img-wrapper">
              <img src="assets/images/trending-thumb.jpg" alt="Trending">
              <div class="pill-badge-mini bg-warning"><i class="bi bi-fire"></i></div>
            </div>
            <div class="pill-info ms-4">
              <h5 class="fw-bold mb-0">Trending Gifts</h5>
              <p class="small text-muted mb-0">What everyone is buying right now.</p>
            </div>
            <div class="pill-icon-arrow">
              <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
          </a>

        </div>
      </div>

    </div>
  </div>
</section>



<section class="vivid-prism py-2">
  <div class="container">
      <div class="vivid-wrapper">
          <a href="{{ url('/anniversarygifts') }}" class="vivid-item" style="--brand: #c5a059;">
              <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=500" alt="Anniversary">
              <div class="vivid-overlay">
                  <span class="vivid-label">Anniversary</span>
              </div>
          </a>

          <a href="{{ url('/birthdaygifts') }}" class="vivid-item" style="--brand: #c94a6a;">
              <img src="https://images.unsplash.com/photo-1530103043960-ef38714abb15?q=80&w=500" alt="Birthday">
              <div class="vivid-overlay">
                  <span class="vivid-label">Birthday</span>
              </div>
          </a>

          <a href="{{ url('/festivalgifts') }}" class="vivid-item" style="--brand: #dd717d;">
              <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=500" alt="Festivals">
              <div class="vivid-overlay">
                  <span class="vivid-label">Festivals</span>
              </div>
          </a>

          <a href="{{ url('/flower&cakegifts') }}" class="vivid-item" style="--brand: #f78fb3;">
              <img src="https://images.unsplash.com/photo-1464333086629-f9382ad10e0c?q=80&w=500" alt="Flowers">
              <div class="vivid-overlay">
                  <span class="vivid-label">Flowers</span>
              </div>
          </a>

          <a href="{{ url('/weddinggifts') }}" class="vivid-item" style="--brand: #b8926a;">
              <img src="https://images.unsplash.com/photo-1513278974582-3e1b4a4fa21e?q=80&w=500" alt="Wedding">
              <div class="vivid-overlay">
                  <span class="vivid-label">Wedding</span>
              </div>
          </a>

          <a href="{{ url('/customgifts') }}" class="vivid-item" style="--brand: #ff4b2b;">
              <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=500" alt="Custom">
              <div class="vivid-overlay">
                  <span class="vivid-label">Custom</span>
              </div>
          </a>
      </div>
  </div>
</section>

<style>
.vivid-wrapper {
  display: flex;
  height: 80px; /* Extremely compact */
  width: 100%;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.vivid-item {
  position: relative;
  flex: 1;
  text-decoration: none !important;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
  /* Geometric Shard Cut */
  clip-path: polygon(15% 0, 100% 0, 85% 100%, 0% 100%);
  margin-right: -3%; /* Overlap effect */
}

/* Flatten outer edges */
.vivid-item:first-child { clip-path: polygon(0 0, 100% 0, 85% 100%, 0 100%); }
.vivid-item:last-child { clip-path: polygon(15% 0, 100% 0, 100% 100%, 0 100%); margin-right: 0; }

.vivid-item img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0.9; /* High visibility colorful images */
  filter: saturate(1.2); /* Boost colors */
  transition: all 0.6s ease;
}

.vivid-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.25); /* Subtle dark layer to keep text readable */
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2;
  transition: background 0.4s ease;
}

.vivid-label {
  color: #fff;
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  text-shadow: 0 1px 3px rgba(0,0,0,0.4);
  transition: all 0.3s ease;
}

/* INTERACTION */
.vivid-item:hover {
  flex: 2.2; /* Expand wider */
  clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%) !important; /* Square up */
  z-index: 5;
}

.vivid-item:hover img {
  opacity: 1;
  transform: scale(1.1);
}

.vivid-item:hover .vivid-overlay {
  background: rgba(0,0,0,0); /* Remove overlay on hover for full brightness */
}

.vivid-item:hover .vivid-label {
  font-size: 12px;
  background: var(--brand); /* Text highlight matches the page color */
  padding: 2px 12px;
  border-radius: 20px;
}

/* Mobile Tweaks */
@media (max-width: 768px) {
  .vivid-wrapper { height: 65px; overflow-x: auto; }
  .vivid-item { min-width: 90px; }
  .vivid-label { font-size: 8px; }
}
</style>





<section id="best-sellers-section" class="py-5 bg-white overflow-hidden">
  <div class="container">
    <div class="position-relative mb-5 text-center">
      <div class="title-bg-circle"></div>
      <h2 class="display-6 fw-bold position-relative">Our <span class="text-pink-glow">Best Sellers</span></h2>
      <p class="text-muted position-relative">The most-loved treasures from our community this month.</p>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach($bestSellers as $product)
      <div class="col-6 col-lg-3">
        <div class="product-card-premium shadow-sm">
          <div class="premium-img-box">
            <a href="{{ route('product.details', $product->id) }}">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </a>
            
            <div class="premium-actions">
                {{-- Wishlist Button --}}
                <button type="button" class="p-action-btn" onclick="addToWishlist({{ $product->id }})">
                    <i class="fa-regular fa-heart"></i>
                </button>
                
                {{-- Add to Cart Button --}}
                <button type="button" class="p-action-btn" onclick="addToBag({{ $product->id }})">
                    <i class="fa-solid fa-cart-plus"></i>
                </button>
            </div>
          </div>

          <div class="p-3 text-center">
            <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark">
              <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
              <div class="text-danger fw-bold">₹{{ number_format($product->price) }}</div>
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<section class="hamper-builder-cta py-3" style="background: #fffafa; overflow: hidden;">
  <div class="container position-relative">
    
    <div class="design-circle circle-1"></div>
    <div class="design-circle circle-2"></div>

    <div class="builder-card-premium shadow-lg p-3 p-md-4">
      <div class="row align-items-center">
        
        <div class="col-lg-5 text-center">
          <div class="basket-animation-container p-4">
            <div class="floating-gift-icon"><i class="fa-solid fa-gift"></i></div>
            <img src="assets/images/giftshop.png" class="img-fluid main-basket-img" alt="Basket">
            <div class="floating-items">
              <span class="item-icon i1">💍</span>
              <span class="item-icon i2">🎉</span>
              <span class="item-icon i3">🎂</span>
              <span class="item-icon i4">🎁</span>
            </div>
            <div class="mt-4 p-3 custom-badge-glass">
              <i class="fa-solid fa-wand-magic-sparkles me-2"></i>
              <span class="small fw-bold text-uppercase">Build Your Own Custom Gift Box</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6 ps-lg-4 mt-3 mt-lg-0">
          <h6 class="text-pink fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">Personalized</h6>
          <h2 class="display-9 fw-bold mb-2">Make Your Own <span class="text-pink-gradient">Hamper</span></h2>
          <p class="text-muted mb-1">Craft a unique gift box tailored perfectly for your loved ones in three simple steps.</p>
          
          <div class="design-steps-grid mb-4">
            <div class="step-item">
              <div class="step-icon">1</div>
              <span>Choose Box</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
              <div class="step-icon">2</div>
              <span>Add Gifts</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
              <div class="step-icon">3</div>
              <span>Ship it!</span>
            </div>
          </div>

          <a href="{{ url('/hampers') }}#start-building" class="btn-gradient-launch shadow-sm text-decoration-none">
            Start Building Now <i class="bi bi-arrow-right-short ms-2"></i>
          </a>
        </div>

      </div>
    </div>
  </div>
</section>


<section id="hampers-preview-section" class="py-5 bg-light overflow-hidden">
  <div class="container">
    <div class="position-relative mb-5 text-center">
      <div class="title-bg-circle"></div>
      <h2 class="display-6 fw-bold position-relative">Exquisite <span class="text-pink-glow">Gift Hampers</span></h2>
      <p class="text-muted position-relative">Perfectly curated collections for your most cherished moments.</p>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach($hampers as $product)
      <div class="col-6 col-lg-3">
        <div class="product-card-premium shadow-sm">
          <div class="premium-img-box">
            <a href="{{ route('product.details', $product->id) }}">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </a>
            
            <div class="premium-actions">
                {{-- Wishlist Button --}}
                <button type="button" class="p-action-btn" onclick="addToWishlist({{ $product->id }})">
                    <i class="fa-regular fa-heart"></i>
                </button>
                
                {{-- Add to Cart Button --}}
                <button type="button" class="p-action-btn" onclick="addToBag({{ $product->id }})">
                    <i class="fa-solid fa-cart-plus"></i>
                </button>
            </div>
          </div>
          <div class="p-3 text-center">
            <a href="{{ route('product.details', $product->id) }}" class="text-decoration-none text-dark">
                <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                <div class="text-danger fw-bold">₹{{ number_format($product->price) }}</div>
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-5">
      <a href="{{ url('/hampers') }}" class="btn btn-outline-danger rounded-pill px-5 fw-bold shadow-sm">Explore All Hampers</a>
    </div>
  </div>
</section>
























<section class="gift-finder-wrapper">
<!-- ===== PROGRESS BAR ===== -->
<div class="finder-progress">
  <div class="progress-track">
    <div class="progress-fill" id="progressFill"></div>
  </div>
  <p class="progress-text" id="progressText">Step 1 of 4</p>
</div>

  <!-- SCREEN 1 -->
<div class="finder-screen active" id="screen1">
    <div class="screen1-box">

      <div class="screen1-text">
        <h2>Find The Perfect Gift</h2>
        <p>Discover Gifts by Recipient, Relationships & Occasions.</p>
      </div>

      <div class="screen1-image">
        <img src="assets/images/giftfind.png" alt="Gift">
      </div>

      <div class="screen1-btn">
        <button onclick="startSearch()">START SEARCH</button>

      </div>

    </div>
  </div>

  <!-- SCREEN 2 -->
<div class="finder-screen" id="screen2">

  <div class="screen2-box">

    <h2 class="center-title">Choose Recipient</h2>

    <div class="recipient-grid">

      <div class="recipient-card" onclick="loadRelations('men')">
        <span>Men</span>
      </div>
      
      
      <div class="recipient-card" onclick="loadRelations('women')">
        <img src="images/icons/women.png">
        <span>Women</span>
      </div>
      
      <div class="recipient-card" onclick="loadRelations('teens')">
        <img src="images/icons/teens.png">
        <span>Teens</span>
      </div>
      
      <div class="recipient-card" onclick="loadRelations('kids')">
        <img src="images/icons/kids.png">
        <span>Kids</span>
      </div>
      
      <div class="recipient-card" onclick="loadRelations('couples')">
        <img src="images/icons/couples.png">
        <span>Couples</span>
      </div>
      
      <button class="back-btn" onclick="goBack()">← Back</button>


    </div>

  </div>

</div>


<!-- SCREEN 3 : RELATIONSHIP -->
<section id="screen3" class="finder-screen">
  <div class="finder-box-common">
  <h2>Choose Relationship</h2>

  <div class="relation-grid" id="relationGrid">
    <!-- JS se relations yaha aayengi -->
    

  </div>
  </div>
</section>


<!-- ================= SCREEN 4 : OCCASION ================= -->
<section id="screen4" class="finder-screen">
  <div class="finder-box-common">

    <h2 class="center-title">What's the Occasion?</h2>
    <p class="finder-sub">Select an occasion to find the perfect gift</p>

    <div class="finder-grid">

      <div class="finder-card" onclick="goToProducts('birthday')">
        <img src="images/occasion-birthday.jpg">
        <span>Birthday</span>
      </div>

      <div class="finder-card" onclick="goToProducts('anniversary')">
        <img src="images/occasion-anniversary.jpg">
        <span>Anniversary</span>
      </div>

      <div class="finder-card" onclick="goToProducts('wedding')">
        <img src="images/occasion-wedding.jpg">
        <span>Wedding</span>
      </div>

      <div class="finder-card" onclick="goToProducts('festival')">
        <img src="images/occasion-festival.jpg">
        <span>Festival</span>
      </div>

      <div class="finder-card" onclick="goToProducts('valentine')">
        <img src="images/occasion-valentine.jpg">
        <span>Valentine</span>
      </div>

      <div class="finder-card" onclick="goToProducts('corporate')">
        <img src="images/occasion-corporate.jpg">
        <span>Corporate</span>
      </div>
      <button class="back-btn" onclick="goBack()">← Back</button>

    </div>

  </div>
</section>



</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('startSearchBtn').addEventListener('click', () => {
    const rec = document.getElementById('recipientSelect').value;
    const rel = document.getElementById('relationshipSelect').value;
    const occ = document.getElementById('occasionSelect').value;

    if(!rec || !rel || !occ) {
      alert("Please select all filters");
      return;
    }

    window.location = `{{ url('/gift-list') }}?recipient=${rec}&relationship=${rel}&occasion=${occ}`;
  });
</script>














<!-- ================= GIFT CARD ================= -->
<section class="gift-card-teaser my-5 py-5">
  <div class="container">
    <div class="row align-items-center">
      
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="teaser-preview-wrapper">
          <div class="mini-gift-card">
            <div class="mini-card-bg"></div>
            <div class="mini-card-content">
              <h4 class="preview-title">Happy Birthday!</h4>
              <p class="preview-msg">Your custom message here...</p>
              <span class="preview-from">— From You</span>
            </div>
          </div>
          <div class="floating-sticker"><i class="bi bi-balloon-heart-fill"></i></div>
          <div class="floating-sticker-2"><i class="bi bi-stars"></i></div>
        </div>
      </div>

      <div class="col-lg-6 ps-lg-5">
        <h2 class="fw-bold mb-3">Create a Gift Card <br><span class="text-primary">As Unique As They Are</span></h2>
        <p class="text-muted mb-4">
          Don't just give a gift, give an experience. Use our <strong>Interactive Designer</strong> to choose templates, add custom messages, and pick the perfect amount. 
        </p>
        
        <ul class="feature-list mb-4 list-unstyled">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Choose from 20+ Occasion Templates</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Real-time Message Preview</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Instant Print or Email Delivery</li>
        </ul>

        <div class="d-flex gap-3">
          <a href="{{ url('/gift-cards') }}#create-card" class="btn btn-primary btn-lg px-4 shadow">Start Designing</a>
          <a href="{{ url('/gift-cards') }}" class="btn btn-outline-secondary btn-lg px-4">View All Cards</a>
        </div>
      </div>

    </div>
  </div>
</section>



<!-- ================= SERVICES ================= -->
<section class="trust-features py-5" style="background: #f8f9fa;">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-md-3">
        <i class="bi bi-truck shadow-sm p-3 mb-3 bg-white rounded-circle text-danger fs-3"></i>
        <h6 class="fw-bold">Free Shipping</h6>
        <p class="small text-muted">On all orders above ₹999</p>
      </div>
      <div class="col-md-3">
        <i class="bi bi-clock-history shadow-sm p-3 mb-3 bg-white rounded-circle text-danger fs-3"></i>
        <h6 class="fw-bold">Same Day Delivery</h6>
        <p class="small text-muted">Available in 100+ cities</p>
      </div>
      <div class="col-md-3">
        <i class="bi bi-shield-check shadow-sm p-3 mb-3 bg-white rounded-circle text-danger fs-3"></i>
        <h6 class="fw-bold">Secure Payment</h6>
        <p class="small text-muted">100% safe payment gateway</p>
      </div>
      <div class="col-md-3">
        <i class="bi bi-chat-heart shadow-sm p-3 mb-3 bg-white rounded-circle text-danger fs-3"></i>
        <h6 class="fw-bold">Premium Quality</h6>
        <p class="small text-muted">Hand-picked items only</p>
      </div>
    </div>
  </div>
</section>  



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




<script>
 

 
const relationsData = {

  men: [
    "Husband",
    "Boyfriend",
    "Father",
    "Brother",
    "Friend",
    "Son",
    "Grandfather"
  ],

  women: [
    "Wife",
    "Mother",
    "Girlfriend",
    "Sister",
    "Friend",
    "Daughter",
    "Grandmother"
  ],

  teens: [
    "Girlfriend",
    "Boyfriend",
    "Friend (Boy)",
    "Brother",
    "Friend (Girl)",
    "Sister",
    "Daughter",
    "Son"
  ],

  kids: [
    "Girl",
    "Boy"
  ],

  couples: [
    "Parents",
    "Young Couples",
    "Elderly Couples"
  ]

};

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
        // જો યુઝર લોગિન ન હોય તો Login પેજ પર મોકલી દેશે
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
                showConfirmButton: false,
                timer: 2000,
                toast: true,
                position: 'top-end'
            });
            
            // જો તમારી પાસે નેવબારમાં કાર્ટ કાઉન્ટર હોય, તો તેને અપડેટ કરવા માટે:
            if (typeof updateCartCount === "function") {
                updateCartCount();
            }
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: data.error || 'Something went wrong!'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Unable to add product to bag.', 'error');
    });
}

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
        // જો યુઝર લોગિન ન હોય તો (401 error)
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
                title: 'Added to Wishlist!',
                text: 'Product has been added to your wishlist.',
                showConfirmButton: false,
                timer: 2000,
                toast: true, // આનાથી પોપ-અપ ખૂણામાં નાનું દેખાશે
                position: 'top-end'
            });
        } else if (data) {
            Swal.fire({
                icon: 'info',
                title: 'Note',
                text: data.message || 'Product is already in wishlist'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function goNext(selectedRelation){
  console.log("Selected:", selectedRelation);
  // next screen / redirect later
}



let selectedFor = "";   // men / women / teens / kids / couple

/* Screen-3 se data aata hai */





/* SCREEN-2 → SCREEN-3 */




/* SCREEN-3 → SCREEN-4 */




let selectedRecipient = "";
let selectedRelation = "";
let screenStack = ["screen1"];

/* ===== SHOW SCREEN ===== */
function showOnly(id){
  if(screenStack[screenStack.length-1] !== id){
    screenStack.push(id);
  }

  document.querySelectorAll('.finder-screen').forEach(s=>{
    s.style.display="none";
    s.classList.remove("active");
  });

  const el = document.getElementById(id);
  el.style.display="block";
  setTimeout(()=>el.classList.add("active"),10);
}

/* ===== BACK BUTTON ===== */
function goBack(){
  screenStack.pop();
  const prev = screenStack[screenStack.length-1];
  showOnly(prev);
}

/* ===== PROGRESS ===== */
function updateProgress(step){
  document.getElementById("progressFill").style.width = (step * 25) + "%";
  document.getElementById("progressText").innerText =
    "Step " + step + " of 4";
}

/* ===== SCREEN 1 → 2 ===== */
function startSearch(){
  showOnly("screen2");
  updateProgress(2);
}

/* ===== SCREEN 2 → 3 ===== */
function loadRelations(type){
  selectedRecipient = type;

  const relations = {
    men: ["Husband","Boyfriend","Father","Brother","Friend","Son","Grandfather"],
    women: ["Wife","Mother","Girlfriend","Sister","Friend","Daughter","Grandmother"],
    teens: ["Girlfriend","Boyfriend","Friend (Boy)","Brother","Friend (Girl)","Sister","Daughter","Son"],
    kids: ["Girl","Boy"],
    couples: ["Parents","Young Couples","Elderly Couples"]
  };

  const grid = document.getElementById("relationGrid");
  grid.innerHTML = "";

  relations[type].forEach(rel=>{
    const div = document.createElement("div");
    div.className = "recipient-card";
    div.innerHTML = `<span>${rel}</span>`;
    div.onclick = ()=>selectRelation(rel);
    grid.appendChild(div);
  });

  showOnly("screen3");
  updateProgress(3);
}

/* ===== SCREEN 3 → 4 ===== */
function selectRelation(rel){
  selectedRelation = rel;
  showOnly("screen4");
  updateProgress(4);
}

/* ===== FINAL REDIRECT ===== */
function goToProducts(occasion){
  const page = (occasion === "corporate") ? "{{ url('/hampers') }}" : "{{ url('gifts') }}";

  window.location.href =
    page +
    "?recipient=" + selectedRecipient +
    "&relation=" + selectedRelation +
    "&occasion=" + occasion;
}





function updateTrial(name, price, element) {
    // Update the Summary Text
    document.getElementById('trial-box-name').innerText = name;
    document.getElementById('trial-box-price').innerText = '₹' + price;
    document.getElementById('trial-total').innerText = '₹' + price;

    // Change Active State Visuals
    let options = document.querySelectorAll('.box-opt');
    options.forEach(opt => opt.classList.remove('active'));
    element.classList.add('active');
}






















let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.dot');

function changeSlide(index) {
    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
}

// Auto-play every 6 seconds
setInterval(() => {
    currentSlide = (currentSlide + 1) % slides.length;
    changeSlide(currentSlide);
}, 6000);

function checkLoginStatus() {
  const data = localStorage.getItem("loggedUser");
  const loginBtn = document.getElementById("loginBtn");
  const userProfile = document.getElementById("userProfile");

  if (data) {
    try {
      const loggedUser = JSON.parse(data); // Yahan error handle karein
      
      if (loggedUser && loggedUser.name) {
        if(loginBtn) loginBtn.style.display = "none";
        if(userProfile) userProfile.style.display = "block";
        
        document.getElementById("navUserName").innerText = loggedUser.name.split(' ')[0];
        document.getElementById("dropdownEmail").innerText = loggedUser.email;
      }
    } catch (e) {
      console.error("JSON Error:", e);
      localStorage.removeItem("loggedUser"); // Agar data kharab hai toh delete kar dein
    }
  }
}
// Page load par call karein
document.addEventListener("DOMContentLoaded", checkLoginStatus);

function logout() {
  // Clear user session
  localStorage.removeItem("loggedUser");
  
  // Show a professional message
  alert("Logged out successfully! See you soon.");
  
  // Refresh page to update navbar
  window.location.reload();
}




// Run this when page loads
document.addEventListener("DOMContentLoaded", checkLoginStatus);
function checkLoginStatus() {
  const data = localStorage.getItem("loggedUser");
  const guestDiv = document.getElementById("loggedOutItems");
  const userDiv = document.getElementById("loggedInItems");
  const emailDisplay = document.getElementById("dropdownEmailText");

  if (data) {
    try {
      const loggedUser = JSON.parse(data);
      if (loggedUser) {
        // Show Orders & Logout
        guestDiv.style.display = "none";
        userDiv.style.display = "block";
        emailDisplay.innerText = loggedUser.email;
      }
    } catch (e) {
      localStorage.removeItem("loggedUser");
    }
  } else {
    // Show Login & Register
    guestDiv.style.display = "block";
    userDiv.style.display = "none";
  }
}

// Ensure it runs on load
document.addEventListener("DOMContentLoaded", checkLoginStatus);
</script>
<script src="assets/js/common.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const currentRoute = "{{ request()->route()->getName() }}";

  if (currentRoute === 'home') {
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.classList.remove('active');
    });

    document.querySelector('.nav-links a[href="{{ route('home') }}"]')
      ?.classList.add('active');
  }
});
</script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}