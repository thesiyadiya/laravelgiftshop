{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gift Finder | GiftShop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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















   
    /* Step 1: Hero Search Section */
    .hero-finder-bg {
        background: linear-gradient(rgba(162, 147, 147, 0.6), rgba(139, 125, 125, 0.6)), url('https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=2000&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        padding: 100px 0;
        padding-top: 90px !important;
        border-radius: 0 0 40px 40px;
        text-align: center;
        color: white;
    }

    .finder-glass-card {
        background: var(--glass);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        margin-top: -60px; /* Overlaps the hero */
        border: 1px solid rgba(255,255,255,0.3);
    }

    .form-label { color: #555; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }

    /* Step 2: Product Grid */
    .product-card {
        background: white;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: 0.4s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
/* Reduced height and smaller text for more compact cards */
.product-img-wrapper { 
    height: 180px; /* Reduced from 250px */
    overflow: hidden; 
    position: relative; 
}

.price-text { 
    font-size: 1.1rem; /* Reduced from 1.4rem */
    font-weight: 800; 
    color: var(--primary); 
}

h5.fw-bold {
    font-size: 1rem; /* Makes the title smaller to save space */
    margin-bottom: 0.5rem !important;
}

.p-4 {
    padding: 1rem !important; /* Reduces inner padding of the card */
}
    .product-card img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .product-card:hover img { transform: scale(1.1); }

   

    .btn-action {
        background: var(--primary);
        color: white;
        border: none;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-action:hover { background: #e0304e; box-shadow: 0 5px 15px rgba(255, 59, 92, 0.3); }



</style>
</head>
<body>


<div class="hero-finder-bg">
  <div class="container">
      <h1 class="display-4 fw-bold">Find the Perfect Gift</h1>
      <p class="lead opacity-75">Personalized recommendations in seconds</p>
  </div>
</div>

<div class="container mb-5">
  <div class="finder-glass-card mx-auto col-lg-10">
      <div class="row g-3 align-items-end">
          <div class="col-md-3">
              <label class="form-label">Recipient</label>
              <select class="form-select border-0 bg-light p-3 rounded-3" id="finderPerson">
                  <option value="all">Everyone</option>
                  <option value="men">For Him</option>
                  <option value="women">For Her</option>
                  <option value="kids">For Kids</option>
              </select>
          </div>
          <div class="col-md-3">
              <label class="form-label">Occasion</label>
              <select class="form-select border-0 bg-light p-3 rounded-3" id="finderOccasion">
                  <option value="all">Any Occasion</option>
                  <option value="birthday">Birthday</option>
                  <option value="anniversary">Anniversary</option>
                  <option value="congratulations">Congratulations</option>
              </select>
          </div>
          <div class="col-md-3">
              <label class="form-label">Max Budget (₹)</label>
              <select class="form-select border-0 bg-light p-3 rounded-3" id="finderBudget">
                  <option value="5000">Up to ₹5000</option>
                  <option value="2000">Up to ₹2000</option>
                  <option value="1000">Up to ₹1000</option>
              </select>
          </div>
          <div class="col-md-3">
              <button class="btn btn-action w-100 py-3" onclick="findGifts()">
                  <i class="bi bi-search me-2"></i>Find Gifts
              </button>
          </div>
      </div>
  </div>
</div>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold" id="resultTitle">Trending Gifts</h2>
      <span class="text-muted" id="itemCount">Select filters to refine</span>
  </div>

  <div class="row g-4" id="productGrid">
      </div>
</div>
</div> 

<div class="container py-5 my-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold">How the Gift Finder Works</h2>
        <p class="text-muted">Finding the perfect present is now as easy as 1-2-3</p>
    </div>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-person-check-fill fs-2 text-danger"></i>
                </div>
                <h5 class="fw-bold">Select Recipient</h5>
                <p class="text-muted small">Tell us who the gift is for and the special occasion you're celebrating.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-sliders fs-2 text-danger"></i>
                </div>
                <h5 class="fw-bold">Set Your Budget</h5>
                <p class="text-muted small">Input your price range so we can show you the best value options from our shop.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-gift-fill fs-2 text-danger"></i>
                </div>
                <h5 class="fw-bold">Instant Matches</h5>
                <p class="text-muted small">Our system scans <b>{{ url('/gifts') }}</b> and <b>{{ url('/hampers') }}</b> to give you instant results.</p>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="d-flex justify-content-between ...">
        </div>
        </div>

<script>
  // 1. Unified Product Database (Combined from Gifts and Hampers)
  const allProducts = [
      // --- DATA FROM GIFTS.HTML ---
      { id: 1, type: "gift", name: "Red Rose Bouquet", price: 999, person: "men", occasion: "anniversary", img: "assets/images/gifts/Red Rose Bouquet.jpg" },
      { id: 2, type: "gift", name: "Birthday Photo Frame", price: 699, person: "women", occasion: "birthday", img: "assets/images/gifts/Birthday Photo Frame.jpg" },
      { id: 3, type: "gift", name: "Valentine Teddy", price: 799, person: "women", occasion: "anniversary", img: "assets/images/gifts/Valentine Teddy.jpg" },
      { id: 4, type: "gift", name: "Classic Fountain Pen", price: 950, person: "men", occasion: "congratulations", img: "assets/images/gifts/pen.jpg" },

      // --- DATA FROM HAMPERS.HTML ---
      { id: 101, type: "hamper", name: "Romance Combo", price: 2199, person: "all", occasion: "anniversary", img: "assets/images/hampers/Romance Combo.webp" },
      { id: 102, type: "hamper", name: "Chocolate Bliss Hamper", price: 3200, person: "kids", occasion: "congratulations", img: "assets/images/hampers/Chocolate Bliss Hamper.jpg" },
      { id: 103, type: "hamper", name: "Rose Delight Hamper", price: 3299, person: "all", occasion: "birthday", img: "assets/images/hampers/Rose Delight Hamper.jpg" },
      { id: 104, type: "hamper", name: "Mixed Bloom Hamper", price: 1399, person: "men", occasion: "birthday", img: "assets/images/hampers/Mixed Bloom Hamper.png" }
  ];

  // 2. Display Function
  function displayProducts(products) {
    const grid = document.getElementById('productGrid');
    grid.innerHTML = '';
    
    products.forEach(p => {
        // Changed col-lg-4 to col-lg-3 for 4 items per row
        grid.innerHTML += `
            <div class="col-lg-3 col-md-6 mb-4"> 
                <div class="product-card h-100">
                    <div class="product-img-wrapper">
                        <img src="${p.img}" alt="${p.name}">
                    </div>
                    <div class="p-3">
                        <p class="text-muted small mb-1" style="font-size: 0.7rem;">
                            ${p.person.toUpperCase()} • ${p.occasion.toUpperCase()}
                        </p>
                        <h6 class="fw-bold mb-2">${p.name}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price-text">₹${p.price}</span>
                            <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="addToCart('${p.name}', ${p.price})">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>`;
    });
}

  // 3. Filter Logic
  function findGifts() {
      const person = document.getElementById('finderPerson').value;
      const occasion = document.getElementById('finderOccasion').value;
      const budget = parseInt(document.getElementById('finderBudget').value);
      
      // ADD THIS to your HTML form if you want to filter by Gift vs Hamper
      const typeSelect = document.getElementById('finderType');
      const type = typeSelect ? typeSelect.value : 'all';

      const filtered = allProducts.filter(p => {
          const mPerson = (person === 'all' || p.person === person);
          const mOccasion = (occasion === 'all' || p.occasion === occasion);
          const mBudget = (p.price <= budget);
          const mType = (type === 'all' || p.type === type);
          
          return mPerson && mOccasion && mBudget && mType;
      });

      document.getElementById('resultTitle').innerText = "Personalized Recommendations";
      displayProducts(filtered);
      
      // Scroll to results
      window.scrollTo({ top: 450, behavior: 'smooth' });
  }

  // Load everything on start
  window.onload = () => displayProducts(allProducts);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/common.js"></script>
<script src="assets/js/cart.js"></script>
<script src="assets/js/wishlist.js"></script>
</body>
</html>
@endsection {{-- 3. Content section puro karo --}}