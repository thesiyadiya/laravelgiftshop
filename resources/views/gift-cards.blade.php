{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gift Cards | GiftShop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Dancing+Script&family=Great+Vibes&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>
<style>

.gift-card-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.btn-pill-cart {
    background-color: #000;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-pill-cart:hover {
    background-color:rgb(199, 29, 86); /* પિંક હોવર */
}

.card-action-wrapper {
    display: flex;
    align-items: center;
}

.wishlist-icon-btn i {
    transition: transform 0.2s;
}

.wishlist-icon-btn:hover i {
    transform: scale(1.2);
}






  .product-card {
    transition: all 0.3s ease;
    background: #fff;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.1) !important;
}

.text-pink-600 {
    color: #e91e63 !important; /* તમારી થીમનો પિંક કલર */
}

.card-img {
    transition: transform 0.5s ease;
}

.product-card:hover .card-img {
    transform: scale(1.05);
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






/* Drag-and-drop & Layout Fixes */









.overlay-img{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  width:120px;
  cursor:move;
  z-index:5;
}





/* The main container for the label, icon, and dropdown */
.occasion-select-wrap {
    display: flex;         /* Forces horizontal row */
    align-items: center;   /* Centers icon and text vertically */
    gap: 19px;             /* Adds clear space between icon and text */
    background: #fff;
    padding: 15px 15px;
    border-radius: 50px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #eee;
    width: fit-content;
}

/* The Gift Icon specifically */
.occasion-select-wrap i {
    color: #eb6186;
    font-size: 1.2rem;
    position: static;      /* FIX: Removes overlapping position */
    margin: 0;             /* Resets any old margins */
}

/* The Dropdown Menu */
.custom-select {
    border: none !important;
    background: transparent !important;
    font-weight: 700;
    padding: 0 !important;
    width: auto;
    cursor: pointer;
}





.occasion-select-wrap select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  padding-right: 38px;
  cursor: pointer;
}

/* ▼ arrow */
.occasion-select-wrap::after {
  content: "˅";
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 18px;
  color: #c59d5f;
  pointer-events: none;
}

.sample-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  cursor: pointer;
}



/* 👇 TEXT UNDER CARD */
.card-title {
  margin-top: 12px;
  min-height: 24px; /* keeps all rows aligned */
  font-size: 16px;
  font-weight: 600;
  text-align: center;
  color: #222;
}


/* optional hover polish */
.sample-wrap:hover .card-title {
  color: #c59d5f;
}
.sample-overlay {
  position: absolute;
  inset: 0;
  border-radius: 16px;
}.sample-wrap {
  position: relative;
  height: 100%;
}

.draggable-text {
    cursor: move;
    border: 1px solid transparent;
    padding: 2px;
}
/* This will show a dashed box around the text you are currently editing */
.draggable-text.selected-for-edit {
    border: 1px dashed #007bff;
    background: rgba(0, 123, 255, 0.05);
}

/* Hero Section Enhancements */
.hero-section {
    background: linear-gradient(135deg, #b86a64, #a25755);
}
.hero-section {
    padding: 50px 0;
}


/* Decorative background circle */
.hero-section::before {
    content: '';
    position: absolute;
    top: -10%;
    right: -5%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255,105,180,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.badge-premium {
    display: inline-block;
    padding: 8px 16px;
    background: #ffeef2;
    color: #ff4d7d;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

.hero-content h3 {
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1.2;
    color: #2d3436;
}

.hero-content h3 span {
    color: #eb6186;
    position: relative;
}

.hero-desc {
    font-size: 0.5rem;
    color: #dae2e5;
    margin: 5px 0 10px;
    max-width: 500px;
}

/* Floating Animation for the Card */
.hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
}

.floating-card-wrapper {
    position: relative;
    animation: float 6s ease-in-out infinite;
}

.hero-floating-card {
    width: 320px;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    transform: rotate(5deg);
}

.experience-tag {
    position: absolute;
    bottom: -20px;
    left: -20px;
    background: white;
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    font-weight: 600;
    color: #2d3436;
}

@keyframes float {
    0% { transform: translateY(0px) rotate(5deg); }
    50% { transform: translateY(-20px) rotate(7deg); }
    100% { transform: translateY(0px) rotate(5deg); }
}

.btn-outline-custom {
    padding: 12px 25px;
    border: 2px solid #e1bfc8;
    color: #e8cbd3;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-left: 15px;
    transition: 0.3s;
}

.btn-outline-custom:hover {
    background: #ff4d7d;
    color: white;
}
/* 1. Reduce padding and force height constraints */
.hero-section {
    background: linear-gradient(135deg, #ac6868, #a25755);
    padding: 20px 0; /* Minimal vertical padding */
    height: auto;
    min-height: 300px; /* Prevents it from being too tall */
    display: flex;
    align-items: center;
    overflow: hidden;
}

/* 2. Shrink the decorative circle so it doesn't push boundaries */
.hero-section::before {
    width: 100px; /* Reduced from 400px */
    height: 100px;
    top: -5%;
}

/* 3. Scale down the heading and text */
.hero-content h3 {
    font-size: 1.4rem; /* Smaller font to save vertical space */
    margin-bottom: 8px;
}

.hero-desc {
    font-size: 0.85rem; 
    margin-bottom: 15px;
    max-width: 400px;
}

/* 4. Dramatically reduce the image size */
.hero-visual {
  display: flex;
  align-items: center;      /* ⬅ vertical centering */
  justify-content: center;
  min-height: 260px;        /* ⬅ keeps image balanced */
}

.hero-floating-card {
  width: 260px;             /* ⬅ sweet spot */
  max-width: 100%;
  height: auto;
  object-fit: contain;      /* ⬅ IMPORTANT */
  transform: rotate(4deg);
}
.hero-floating-card {
  box-shadow: 0 18px 45px rgba(0,0,0,0.18);
  border-radius: 20px;
}


/* 5. Tame the animation so it doesn't bounce too high */
@keyframes float {
    0% { transform: translateY(0px) rotate(3deg); }
    50% { transform: translateY(-10px) rotate(5deg); } /* Subtle movement */
    100% { transform: translateY(0px) rotate(3deg); }
}

/* 6. Adjust the experience tag to stay tight to the card */
.experience-tag {
    padding: 6px 12px;
    font-size: 0.75rem;
    bottom: -10px;
    left: -10px;
}

/* Reduce the height of the card preview images */


/* Tighten the text under the cards */
.card-title {
  margin-top: 8px;
  min-height: auto; 
  font-size: 14px; /* Slightly smaller text */
  font-weight: 600;
}

/* Reduce section margins and padding */
.my-5 {
  margin-top: 1.5rem !important; /* Reduced from default Bootstrap my-5 */
  margin-bottom: 1.5rem !important;
}

/* Make the occasion dropdown area more compact */
.occasion-select-wrap select {
  padding: 5px 35px 5px 15px;
  font-size: 0.9rem;
}
@keyframes float {
  0%   { transform: translateY(0) rotate(4deg); }
  50%  { transform: translateY(-6px) rotate(5deg); }
  100% { transform: translateY(0) rotate(4deg); }
}
@media (max-width: 768px) {
  .hero-visual {
    min-height: 220px;
    margin-top: 15px;
  }

  .hero-floating-card {
    width: 220px;
  }
}



/* Vertical Gift Card Frame */
/* Update this block for the Vertical (Portrait) look */
.gift-card-real {
    position: relative;
    width: 100%;
    /* Forced Vertical Shape */
    max-width: 380px; 
    aspect-ratio: 9 / 14; 
    border-radius: 15px;
    
    /* FIX: Stretch image to fill the vertical frame exactly */
    background-size: 100% 100%; 
    background-repeat: no-repeat;
    background-position: center;
    
    overflow: hidden;
    /* Frame styling */
    box-shadow: 0 0 0 10px #fff, 0 10px 30px rgba(0,0,0,0.15); 
    border: 1px solid #ddd;
    margin: 20px auto;
    background-color: #fff;
}

/* Adjust text for vertical layout */
.card-text.title {
    font-size: 1.5rem;
    top: 10%; /* Move higher up */
    left: 5%;
    width: 90%;
    text-align: center;
}

.card-text.message {
    font-size: 1rem;
    top: 40%; /* Move to the center area */
    left: 10%;
    width: 80%;
    text-align: center;
}

.card-text.from {
    font-size: 0.9rem;
    bottom: 8%; /* Move to the very bottom */
    right: 5%;
}
/* Gallery Thumbnail Images */
.gift-card-img {
    width: 100%;
    height: 180px; /* Fixed height for consistency */
    object-fit: contain; /* Shows full image without cutting it off */
    background-color: #f8f8f8; /* Fills empty space if image is weird shape */
    border-radius: 8px;
    padding: 5px;
    transition: transform 0.3s ease;
}

/* Container for the thumbnails to keep them neat */
.sample-wrap, .card {
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 10px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.sample-wrap.active {
    outline: 3px solid #eb6186; /* Highlight selected card */
    border-color: transparent;
}




/* Ensure the stickers scale to the smaller card */
.overlay-img {
    width: 80px; /* Smaller default sticker size */
}







.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* Use your pink/red theme color */
    color: white !important;
    font-size: 11px;
    font-weight: bold;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: none; /* <--- This hides it by default */
    align-items: center;
    justify-content: center;
    padding: 0;
}
/* Container for button and heart */
.card-action-wrapper {
    display: flex;
    align-items: center;
    gap: 15px; /* Space between pill button and heart */
    padding: 15px;
}

/* Pill-shaped Add to Cart button */
.btn-pill-cart {
    flex-grow: 1; /* Makes button take available space */
    border: 1px solid #d0d0d0;
    background: transparent;
    color: #a00000; /* Dark red text */
    padding: 10px 20px;
    border-radius: 50px; /* Force pill shape */
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-pill-cart:hover {
    background-color: #f8f8f8;
    border-color: #a00000;
}

/* Side Heart Icon */
.wishlist-icon-btn {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    font-size: 1.4rem;
    color: #a00000; /* Matches your image */
    display: flex;
    align-items: center;
    transition: transform 0.2s;
}

.wishlist-icon-btn:hover {
    transform: scale(1.1);
}
/* Pill Button Styling */
.btn-pill-cart {
    border: 1px solid #ddd;
    background: #fff;
    color: #a00000;
    border-radius: 50px;
    padding: 8px 20px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-pill-cart:hover {
    background: #fdfdfd;
    border-color: #a00000;
}

/* Wishlist Icon Styling */
.wishlist-icon-btn i {
    font-size: 1.4rem;
    cursor: pointer;
}

.bi-heart-fill {
    color: #d05555 !important; /* Premium red when filled */
}

</style>
<body>



<!-- ================= HERO SECTION ================= -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 hero-content">
        <div class="badge-premium">✨ Premium Gifting Experience</div>
        <h3>
          Gift Cards that <br>
          Make Moments <span>Special</span>
        </h3>
        <p class="hero-desc">
          Design personalized digital gift cards in minutes. Choose from hundreds of exclusive designs for Birthdays, Anniversaries, and more.
        </p>
        <div class="hero-actions">
          <a href="#create-card" class="main-btn">Start Designing <i class="bi bi-arrow-right"></i></a>
          <a href="#buygiftcard" class="btn-outline-custom">Buy Giftcard</a>
        </div>
      </div>
      
      <div class="col-lg-6 hero-visual">
        <div class="floating-card-wrapper">
          <img src="assets/images/gift-card/hbdcard2.png" alt="Gift Card Sample" class="hero-floating-card">
          <div class="experience-tag">
            <i class="bi bi-check-circle-fill"></i> Instantly Delivered
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ================= DESIGN YOUR GIFT CARD (MAIN HERO FEATURE) ================= -->
<!-- ================= OCCASION SECTION ================= -->
<section class="container my-4"> <div class="row mb-3 align-items-center">
  <div class="col-md-7">
    <h4 class="fw-bold mb-1">🎯 Choose Occasion</h4>
    <p class="text-muted small mb-0">Select a design to start customizing</p>
  </div>

  <div class="col-md-5 d-flex justify-content-md-end mt-2 mt-md-0">
    <div class="occasion-select-wrap mb-4">
      <span class="label">Occasion</span>
      
      <i class="bi bi-gift-fill"></i> 
      
      <select class="form-select custom-select" id="occasionSelect" onchange="changeOccasion()">
          <option value="birthday">Birthday</option>
          <option value="anniversary">Anniversary</option>
          <option value="congratulations">Congratulations</option>
      </select>
  </div>
     
  </div>
</div>

<div class="row g-3" id="sampleCards">
  <div class="col-6 col-md-4">
    <div class="sample-wrap active" onclick="selectSample('assets/images/gift-card/happybirthdaycard.jpg', 'Happy Birthday 🎂', 'Wishing you a day filled with love & joy 💖', this, false)">
      <img src="assets/images/gift-card/happybirthdaycard.jpg" class="gift-card-img">
      <div class="card-title">Happy Birthday 🎂</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/birthdaywish.png', 'Birthday Wishes ✨', 'May all your dreams come true 💕', this, false)">
      <img src="assets/images/gift-card/birthdaywish.png" class="gift-card-img">
      <div class="card-title">Birthday Wishes 💖</div>
    </div>
  </div>
  <div class="col-6 col-md-4 d-none d-md-block"> <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/enjoyyourday.png', 'Celebrate Your Day 🎉', 'Cheers to another year of happiness!', this, false)">
      <img src="assets/images/gift-card/enjoyyourday.png" class="gift-card-img">
      <div class="card-title">Celebrate Day 💐</div>
    </div>
  </div>
</div>

<div class="row g-3" id="anniversaryCards" style="display:none;">
  <div class="col-6 col-md-4">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/happyaenivesary.png', 'Happy Anniversary ❤️', 'Celebrating your beautiful journey together.', this, false)">
      <img src="assets/images/gift-card/happyaenivesary.png" class="gift-card-img">
      <div class="card-title">Happy Anniversary ❤️</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/forevertogether.png', 'Forever Together ♾️', 'To many more years of love and laughter.', this, false)">
      <img src="assets/images/gift-card/forevertogether.png" class="gift-card-img">
      <div class="card-title">Forever Together ♾️</div>
    </div>
  </div>
  <div class="col-6 col-md-4 d-none d-md-block">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/wedding.png', 'Wedding Bliss 🔔', 'Wishing you a lifetime of happiness.', this, false)">
      <img src="assets/images/gift-card/wedding.png" class="gift-card-img">
      <div class="card-title">Wedding Bliss 🔔</div>
    </div>
  </div>
</div>
<div class="row g-3" id="congratulationsCards" style="display:none;">
  <div class="col-6 col-md-4">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/congretulations.png', 'Congratulations! 🏆', 'So proud of your amazing achievement!', this, false)">
      <img src="assets/images/gift-card/congretulations.png" class="gift-card-img">
      <div class="card-title">Congratulations! 🏆</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/youdidit.png', 'You Did It! 🎓', 'Hard work pays off. Well done!', this, false)">
      <img src="assets/images/gift-card/youdidit.png" class="gift-card-img">
      <div class="card-title">You Did It! 🎓</div>
    </div>
  </div>
  <div class="col-6 col-md-4 d-none d-md-block">
    <div class="sample-wrap" onclick="selectSample('assets/images/gift-card/bestwishes.png', 'Best Wishes 🌟', 'Success is yours. Keep shining!', this, false)">
      <img src="assets/images/gift-card/bestwishes.png" class="gift-card-img">
      <div class="card-title">Best Wishes 🌟</div>
    </div>
  </div>
</div>
</section>


      <!-- ================= CUSTOM GIFT CARD BUILDER ================= -->
      <section class="container my-5"id="create-card">
        <h3 class="fw-bold mb-4">🎨 Design Your Gift Card</h3>

        <div class="row g-4 align-items-start">


          <!-- CONTROLS -->
          <div class="col-md-4">
            <div class="card p-3 shadow-sm">

              <label class="form-label">Choose Card Design</label>
              <select class="form-select mb-3" id="designSelect" onchange="applyDesign(this.value)">
        <option value="">Select Design</option>

        <!-- Birthday -->
        <option value="birthday_floral">Happy Birthday</option>
        <option value="birthday_wishes">Birthday Wishes</option>
        <option value="celebrate_day">Celebrate Your Day</option>

        <!-- Anniversary -->
        <option value="anniversary_love">Happy Anniversary</option>
        <option value="forever_together">Forever Together</option>

        <!-- Achievement -->
        <option value="well_done">Well Done</option>
        <option value="congratulations">Congratulations</option>

        <!-- General -->
        <option value="thank_you">Thank You</option>
        <option value="best_wishes">Best Wishes</option>
      </select>


        
        <label class="form-label">Add Image / Sticker</label>
<input type="file" class="form-control"
       accept="image/*"
       onchange="uploadOverlayImage(event)">
<!-- PRESET STICKERS -->
<label class="form-label mt-3">🎂 Add Stickers</label>
<div class="d-flex gap-2 mb-3">
  <img src="assets/images/stickers/cake.png" class="sticker-btn" onclick="addSticker(this.src)">
  <img src="assets/images/stickers/anniversary.png" class="sticker-btn" onclick="addSticker(this.src)">
  <img src="assets/images/stickers/congratulations.png" class="sticker-btn" onclick="addSticker(this.src)">
</div>

<!-- RESIZE -->
<label class="form-label">🔄 Resize Image</label>
<input type="range" min="50" max="250" value="120"
       class="form-range mb-3"
       oninput="resizeOverlay(this.value)">

<!-- REMOVE -->
<button class="btn btn-danger w-100"
        onclick="removeOverlayImage()">❌ Remove Image</button>


        <label class="form-label">Title Text</label>
        <input type="text" class="form-control mb-3"
               placeholder="Happy Birthday"
               oninput="updateText('title',this.value)">

        <label class="form-label">Message</label>
        <textarea class="form-control mb-3"
                  placeholder="Wishing you a very happy birthday..."
                  oninput="updateText('msg',this.value)"></textarea>

        <label class="form-label">From</label>
        <input type="text" class="form-control mb-3"
               placeholder="From Diya"
               oninput="updateText('from',this.value)">
               <label class="form-label">Gift Card Amount</label>
               <select class="form-select mb-3" id="giftAmount" onchange="updateAmount(this.value)">
  <option value="500">₹500</option>
  <option value="1000">₹1000</option>
  <option value="2000" selected>₹2000</option>
  <option value="5000">₹5000</option>
</select>

               
               
<div class="text-controls-pannel">
  <h6>Text Settings</h6>
  <p><small class="text-muted">Click text on the card to select it</small></p>
  
  <div class="mb-3">
      <label class="form-label">Color</label>
      <input type="color" class="form-control form-control-color w-100" id="colorPicker" oninput="applyStyle('color', this.value)">
  </div>

  <div class="mb-3">
      <label class="form-label">Font Style</label>
      <select class="form-select" onchange="applyStyle('fontFamily', this.value)">
          <option value="'Pacifico', cursive">Pacifico</option>
          <option value="'Dancing Script', cursive">Dancing Script</option>
          <option value="'Great Vibes', cursive">Great Vibes</option>
          <option value="Arial">Arial</option>
      </select>
  </div>

  <div class="mb-3">
      <label class="form-label">Size</label>
      <input type="range" class="form-range" min="12" max="80" oninput="applyStyle('fontSize', this.value + 'px')">
  </div>
</div>
        
        <input type="color" id="fullColorPicker" hidden oninput="applyFullColor(this.value)">
        
 <div class="alert alert-light border mt-3 small">
  <strong>Summary</strong>
  <ul class="ps-3 mb-0">
    <li>Occasion: <strong id="summaryOccasion">Birthday</strong></li>
    <li>Card Type: <strong id="summaryCardType">Happy Birthday</strong></li>
    <li>Amount: <strong id="summaryAmount">₹2000</strong></li>
    <li>Font Style: <strong id="summaryFont">Pacifico</strong></li>
    <li>
      Text Color:
      <span class="color-dot" id="summaryColorDot"></span>
      <strong id="summaryColorCode">Pink</strong>
    </li>
  </ul>
</div>

        
        <button class="btn btn-success w-100" onclick="printCard()">
          🖨 Print / Save Card
        </button>
        
        <button class="btn btn-warning mt-3" onclick="addGiftCardToCart()">
          🛒 Add Gift Card to Cart
        </button>
        

      </div>
    </div>

    <!-- CARD PREVIEW -->
   <!-- CARD PREVIEW -->
<div class="col-md-8 d-flex justify-content-center">
  <div class="gift-card-real" id="giftCard">

    <div id="cardTitle"
         class="draggable-text card-text title"
         onmousedown="dragStart(event,this)">
      Happy Birthday 🎂
    </div>
    <div id="cardMessage"
         class="draggable-text card-text message"
         onmousedown="dragStart(event,this)">
      Wishing you joy 💖
    </div>

    <div id="cardFrom"
         class="draggable-text card-text from"
         onmousedown="dragStart(event,this)">
      — From Diya
    </div>

    <!-- ONE & ONLY ONE IMAGE -->
    <img id="cardOverlayImage"
         class="overlay-img"
         onmousedown="dragStart(event,this)"
         style="display:none;">
  </div>
</div>

    </div>

  </div>
</section>

<!-- ================= READY MADE GIFT CARDS ================= -->
<section class="container my-5" id="buygiftcard">
  <h3 class="fw-bold mb-4">🎴 Buy Gift Cards</h3>
  
  <div class="row g-4 align-items-start">
  
  <div class="container my-5">
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset($product->image) }}" class="gift-card-img img-fluid" alt="{{ $product->name }}">
                    
                    <div class="p-3">
                        <h6 class="fw-bold">{{ $product->name }}</h6>
                        
                        <p class="text-muted">₹{{ number_format($product->price, 0) }}</p>
                        
                        <div class="card-action-wrapper d-flex align-items-center justify-content-between mt-3">
                            <button class="btn-pill-cart flex-grow-1 me-2" 
                                    onclick="addToCart(this)" 
                                    data-name="{{ $product->name }}" 
                                    data-price="{{ $product->price }}" 
                                    data-image="{{ asset($product->image) }}">
                                Add to Cart
                            </button>
                            
                            <button class="wishlist-icon-btn border-0 bg-transparent" 
                                    onclick="toggleWishlist('{{ $product->name }}', {{ $product->price }}, '{{ asset($product->image) }}', this)">
                                <i class="bi bi-heart fs-4 text-danger"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No Gift Cards Found in Database!</h4>
            </div>
        @endforelse
  
    

  <div class="col-md-4">
  <div class="card">
  <img src="assets/images/gift-card/happybirthdaycard.png" class="gift-card-img">
  <div class="p-3">
  <h6>Birthday Gift Card</h6>
  <p>₹500 – ₹5000</p>
  <div class="card-action-wrapper">
    <button class="btn-pill-cart" onclick="addToCart(this)" 
            data-name="Birthday Gift Card" 
            data-price="500-5000" 
            data-image="assets/images/gift-card/happybirthdaycard.png">
      Add to Cart
    </button>
    <button class="wishlist-icon-btn border-0 bg-transparent" 
                    onclick="toggleWishlist('Birthday Gift Card', 500, 'assets/images/gift-card/happybirthdaycard.png', this)">
                <i class="bi bi-heart"></i>
            </button>
  </div>
  </div>
  </div>
  </div>
  
  <div class="col-md-4">
  <div class="card">
  <img src="assets/images/gift-card/Wedding Gift Card.png" class="gift-card-img">
  <div class="p-3">
  <h6>Wedding Gift Card</h6>
  <p>₹1000 – ₹10000</p>
  <div class="card-action-wrapper">
    <button class="btn-pill-cart" onclick="addToCart(this)" 
            data-name="Wedding Gift Card" 
            data-price="1000-10000" 
            data-image="assets/images/gift-card/Wedding Gift Card.png">
      Add to Cart
    </button>
    
    <button class="wishlist-icon-btn border-0 bg-transparent" 
                    onclick="toggleWishlist('Wedding Gift Card', 1000, 'assets/images/gift-card/Wedding Gift Card.png', this)">
                <i class="bi bi-heart"></i>
            </button>
  </div>
  </div>
  </div>
  </div>
  
  <div class="col-md-4">
  <div class="card">
  <img src="assets/images/gift-card/Festival Gift Card.png" class="gift-card-img">
  <div class="p-3">
  <h6>Festival Gift Card</h6>
  <p>₹500 – ₹7000</p>
  <div class="card-action-wrapper">
    <button class="btn-pill-cart" onclick="addToCart(this)" 
            data-name="Festival Gift Card" 
            data-price="500-7000" 
            data-image="assets/images/gift-card/Festival Gift Card.png">
      Add to Cart
    </button>
    
    <button class="wishlist-icon-btn border-0 bg-transparent" 
                    onclick="toggleWishlist('Festival Gift Card', 500, 'assets/images/gift-card/Festival Gift Card.png', this)">
                <i class="bi bi-heart"></i>
            </button>
  </div>
  </div>
  </div>
  </div>
  </div>
  </section>

<!-- ================= END FOOTER ================= -->

<script>
let selectedTextElement = null;

// Initialize: Add click listeners to all text elements on the card
document.querySelectorAll('.draggable-text').forEach(el => {
    el.addEventListener('click', function() {
        // Remove 'selected' class from others
        document.querySelectorAll('.draggable-text').forEach(t => t.classList.remove('selected-for-edit'));
        
        // Mark this one as selected
        this.classList.add('selected-for-edit');
        selectedTextElement = this;
        
        // Optional: Update the sidebar controls to match the current style of this text
        document.getElementById('colorPicker').value = rgbToHex(window.getComputedStyle(this).color);
    });
});

/**
 * Applies a style ONLY to the selected element
 * @param {string} property - The CSS property (color, fontSize, fontFamily)
 * @param {string} value - The value to set
 */
function applyStyle(property, value) {
    if (selectedTextElement) {
        selectedTextElement.style[property] = value;
    } else {
        alert("Please click on the text on the card first to select it!");
    }
}

// Helper to sync color picker with existing text color
function rgbToHex(rgb) {
    if (!rgb) return "#000000";
    let sep = rgb.indexOf(",") > -1 ? "," : " ";
    rgb = rgb.substr(4).split(")")[0].split(sep);
    let r = (+rgb[0]).toString(16), g = (+rgb[1]).toString(16), b = (+rgb[2]).toString(16);
    if (r.length == 1) r = "0" + r; if (g.length == 1) g = "0" + g; if (b.length == 1) b = "0" + b;
    return "#" + r + g + b;
}
  function setTextColor(color, el) {
  const colorNames = {
    "#d14c7b": "Pink",
    "#222": "Black",
    "#ffffff": "White",
    "#c59d5f": "Gold",
    "#4a90e2": "Blue"
  };

  document.getElementById("cardTitle").style.color = color;
  document.getElementById("cardMessage").style.color = color;
  document.getElementById("cardFrom").style.color = color;

  document.getElementById("summaryColorDot").style.background = color;
  document.getElementById("summaryColorCode").innerText =
    colorNames[color] || color;

  document.querySelectorAll(".color-dot").forEach(d => d.classList.remove("active"));
  el.classList.add("active");
}

 // 1. UPDATE TEXT LIVE
function updateText(type, value) {
    const el = (type === 'title') ? 'cardTitle' : (type === 'msg' ? 'cardMessage' : 'cardFrom');
    const target = document.getElementById(el);
    
    if (value.trim() === "") {
        target.style.display = 'none';
    } else {
        target.style.display = 'block';
        target.innerText = (type === 'from' && value !== "") ? '— ' + value : value;
    }
}

// 2. SELECT DESIGN FROM GALLERY
function selectSample(image, title, message, el) {
    // Remove 'active' from ALL card wraps in every section
    document.querySelectorAll('.sample-wrap').forEach(c => c.classList.remove('active'));
    
    // Add 'active' to the one just clicked
    if(el) el.classList.add('active');

    // Update the big card preview
    const card = document.getElementById('giftCard');
    card.style.backgroundImage = "url('" + image + "')";
    
    // Update labels
    document.getElementById('cardTitle').innerText = title;
    document.getElementById('cardMessage').innerText = message;
    document.getElementById('summaryCardType').innerText = title;
}



// 3. DRAG AND DROP LOGIC
let activeElement = null;
let offset = { x: 0, y: 0 };

function dragStart(e, el) {
    activeElement = el;
    const rect = el.getBoundingClientRect();
    offset.x = e.clientX - rect.left;
    offset.y = e.clientY - rect.top;
    document.addEventListener('mousemove', dragMove);
    document.addEventListener('mouseup', dragEnd);
}

function dragMove(e) {
  if (!activeElement) return;
  const card = document.getElementById('giftCard').getBoundingClientRect();

  activeElement.style.left = (e.clientX - card.left - offset.x) + 'px';
  activeElement.style.top  = (e.clientY - card.top - offset.y) + 'px';
}


function dragEnd() {
    activeElement = null;
    document.removeEventListener('mousemove', dragMove);
    document.removeEventListener('mouseup', dragEnd);
}

function addGiftCardToCart() {
  if (!document.getElementById('cardTitle').innerText.trim()) {
    alert("Please customize your card first 😊");
    return;
  }
  // continue add to cart
}

let overlayImg;
window.onload = () => {
  overlayImg = document.getElementById("cardOverlayImage");
};


/* Upload background image */
function uploadBg(event) {
  const file = event.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = () => {
    document.getElementById("giftCard").style.backgroundImage =
      `url(${reader.result})`;
  };
  reader.readAsDataURL(file);
}



/* Upload sticker / image */
function uploadOverlayImage(event){
  const file = event.target.files[0];
  if(!file) return;

  const reader = new FileReader();
  reader.onload = () => {
    overlayImg.src = reader.result;
    overlayImg.style.display = "block";
  };
  reader.readAsDataURL(file);
}

/* Preset stickers */
function addSticker(src){
  overlayImg.src = src;
  overlayImg.style.display = "block";
}

/* Resize */
function resizeOverlay(val){
  overlayImg.style.width = val + "px";
}

/* Remove */
function removeOverlayImage(){
  overlayImg.style.display = "none";
}

/* Add preset sticker */
function addSticker(src) {
  overlayImg.src = src;
  overlayImg.style.display = "block";
  overlayImg.style.width = "120px";
}

/* Resize sticker */
function resizeOverlay(value) {
  overlayImg.style.width = value + "px";
}

/* Remove sticker */
function removeOverlayImage() {
  overlayImg.style.display = "none";
}




function openColorPicker() {
  document.getElementById("fullColorPicker").click();
}

function applyFullColor(color) {
  document.getElementById("cardTitle").style.color = color;
  document.getElementById("cardMessage").style.color = color;
  document.getElementById("cardFrom").style.color = color;

  document.getElementById("summaryColorDot").style.background = color;
  document.getElementById("summaryColorCode").innerText = color;
}







function updateAmount(value) {
  document.getElementById("summaryAmount").innerText = "₹" + value;
}

function changeOccasion(value) {
    // 1. Update the Summary text for the occasion
    document.getElementById("summaryOccasion").innerText = value;

    // 2. Hide all grids first
    const grids = ["sampleCards", "anniversaryCards", "congratulationsCards"];
    grids.forEach(id => {
        const grid = document.getElementById(id);
        if (grid) grid.style.display = "none";
    });

    // 3. Show the selected grid
    const activeGridId = (value === "Birthday") ? "sampleCards" : 
                       (value === "Anniversary") ? "anniversaryCards" : 
                       "congratulationsCards";
    
    const activeGrid = document.getElementById(activeGridId);
    if (activeGrid) {
        activeGrid.style.display = "flex";

        // 4. FIX: Find the first card in THIS specific grid and click it
        // This ensures the checkmark appears and the big image updates immediately
        const firstCard = activeGrid.querySelector('.sample-wrap');
        if (firstCard) {
            firstCard.onclick(); 
        }
    }
}


function changeFont(font){
  document.getElementById("cardTitle").style.fontFamily = font;
  document.getElementById("cardMessage").style.fontFamily = font;
  document.getElementById("cardFrom").style.fontFamily = font;

  // summary
  document.getElementById("summaryFont").innerText = font;
}
// Part 1: Update the design application logic
function applyDesign(designValue) {
  const card = document.getElementById('giftCard');
  const designMap = {
    'birthday_floral': 'assets/images/gift-card/happybirthdaycard.jpg',
    'birthday_wishes': 'assets/images/gift-card/birthdaywish.png',
    'celebrate_day': 'assets/images/gift-card/enjoyyourday.png',
    'anniversary_love': 'assets/images/gift-card/happyaenivesary.png',
    'forever_together': 'assets/images/gift-card/forevertogether.png',
    'well_done': 'assets/images/gift-card/youdidit.png',
    'congratulations': 'assets/images/gift-card/congretulations.png',
    'thank_you': 'assets/images/gift-card/bestwishes.png', 
    'best_wishes': 'assets/images/gift-card/bestwishes.png'
  };

  const imageUrl = designMap[designValue];
    if (imageUrl) {
        card.style.backgroundImage = `url('${imageUrl}')`;
        /* Force vertical settings on change */
        card.style.aspectRatio = "9 / 14";
        card.style.backgroundSize = "100% 100%";
    }
}

// Part 2: Update the initial page load
window.addEventListener("DOMContentLoaded", () => {
  const card = document.getElementById("giftCard");
  const defaultImg = 'assets/images/gift-card/happybirthdaycard.jpg';
  
  card.style.backgroundImage = `url('${defaultImg}')`;
  card.style.aspectRatio = "9 / 14";
  card.style.backgroundSize = "100% 100%";

  document.getElementById("summaryOccasion").innerText = "Birthday";
  document.getElementById("summaryCardType").innerText = "Happy Birthday 🎂";
});

</script>
<!-- Main JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <!-- agar hai -->
<script>
function printCard() {
  const card = document.getElementById("giftCard");
  const texts = card.querySelectorAll(".draggable-text");
  const cardRect = card.getBoundingClientRect();

  // Fix positions for print
  texts.forEach(el => {
    const rect = el.getBoundingClientRect();
    el.style.left = ((rect.left - cardRect.left) / cardRect.width * 100) + "%";
    el.style.top = ((rect.top - cardRect.top) / cardRect.height * 100) + "%";
    el.style.transform = "none";
  });

  const iframe = document.createElement("iframe");
  iframe.style.display = "none";
  document.body.appendChild(iframe);

  const doc = iframe.contentWindow.document;
  const bg = card.style.backgroundImage;

  doc.open();
  doc.write(`
<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Dancing+Script&family=Great+Vibes&display=swap" rel="stylesheet">
  <style>
    @page { size: 600px 930px; margin: 0; } 
    body { margin: 0; display: flex; justify-content: center; align-items: center; }
    .gift-card-real {
      width: 600px;
      height: 930px;
      background-image: ${bg};
      background-size: 100% 100%;
      background-repeat: no-repeat;
      position: relative;
      -webkit-print-color-adjust: exact;
    }
    .draggable-text { position: absolute !important; }
  </style>
</head>
<body>
  ${card.outerHTML}
</body>
</html>`);
  doc.close();

  iframe.onload = () => {
    iframe.contentWindow.print();
    document.body.removeChild(iframe);
  };
}
function updateNavbarCounters() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    
    const cartCountElement = document.getElementById('cartCount');
    const wishlistCountElement = document.getElementById('wishlistCount');

    // Cart Badge Logic
    if (cartCountElement) {
        const totalItems = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
        if (totalItems > 0) {
            cartCountElement.innerText = totalItems;
            cartCountElement.style.display = 'flex'; // Show badge
        } else {
            cartCountElement.style.display = 'none'; // Hide badge if 0
        }
    }

    // Wishlist Badge Logic
    if (wishlistCountElement) {
        if (wishlist.length > 0) {
            wishlistCountElement.innerText = wishlist.length;
            wishlistCountElement.style.display = 'flex'; // Show badge
        } else {
            wishlistCountElement.style.display = 'none'; // Hide badge if 0
        }
    }
}


// Function to toggle Wishlist (Add/Remove and Fill/Empty Icon)
// Toggle Wishlist: Add/Remove and Fill/Empty Heart
function toggleWishlist(name, price, image, btnElement) {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    const index = wishlist.findIndex(item => item.name === name);
    const icon = btnElement.querySelector('i');

    if (index === -1) {
        // Add to storage
        wishlist.push({ name, price, image });
        // Update Icon to Fill
        icon.classList.remove('bi-heart');
        icon.classList.add('bi-heart-fill');
       
    } else {
        // Remove from storage
        wishlist.splice(index, 1);
        // Update Icon to Empty
        icon.classList.remove('bi-heart-fill');
        icon.classList.add('bi-heart');
        
    }

    localStorage.setItem("wishlist", JSON.stringify(wishlist));
    updateNavbarCounters(); // Refreshes badge without reload
}

// Add to Cart: Reading data-attributes
function addToCart(btn) {
    const name = btn.getAttribute('data-name');
    const price = btn.getAttribute('data-price');
    const image = btn.getAttribute('data-image');

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const existing = cart.find(item => item.name === name);

    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ name, price, image, qty: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    updateNavbarCounters(); // Refreshes badge without reload
    alert(name + " added to bag! 🛒");
}




document.addEventListener("DOMContentLoaded", () => {
    updateNavbarCounters(); //
    
    const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    
    // Find all wishlist buttons and check if their product is in the list
    document.querySelectorAll('.wishlist-icon-btn').forEach(btn => {
        // This regex extracts the name from the onclick string: toggleWishlist('Name', ...)
        const match = btn.getAttribute('onclick').match(/'([^']+)'/);
        const productName = match ? match[1] : null;

        if (productName && wishlist.some(item => item.name === productName)) {
            const icon = btn.querySelector('i');
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill');
        }
    });
});
function addToWishlist(name, price, image, btnElement) {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    const exists = wishlist.find(item => item.name === name);

    if (!exists) {
        wishlist.push({ name, price, image });
        localStorage.setItem("wishlist", JSON.stringify(wishlist));
        
        // 1. Fill the heart icon
        if (btnElement) {
            const icon = btnElement.querySelector('i');
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill');
        }

        updateNavbarCounters();
        alert("Added to wishlist! ❤️");
    } else {
        alert("Already in wishlist!");
    }
}
function addToCart(btn) {
    // Extract data from the button's attributes
    const name = btn.getAttribute('data-name');
    const price = btn.getAttribute('data-price');
    const image = btn.getAttribute('data-image');

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const existing = cart.find(item => item.name === name);

    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ name, price, image, qty: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    
    // Update navbar badge immediately
    updateNavbarCounters(); 
    
    alert(name + " added to bag! 🛒");
}
// Call on load
document.addEventListener('DOMContentLoaded', updateNavbarCounters);
  </script>
  
  
  
</body>
</html>
@endsection {{-- 3. Content section puro karo --}}