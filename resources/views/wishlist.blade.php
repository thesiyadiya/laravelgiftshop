{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Luxury Wishlist | GiftGallery</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
      --primary-black: #1a1a1a;
      --accent-red: #d05555;
      --soft-pink: #fff5f5;
    }

    body {
      background-color: #fdfdfd;
      font-family: 'Inter', sans-serif;
      background-image: url('https://www.transparenttextures.com/patterns/confetti.png');
      background-attachment: fixed;
    }

    /* 1. Luxury Page Header */
    .wishlist-hero {
      background: linear-gradient(to bottom, #ffffff, var(--soft-pink));
      padding: 80px 0 50px 0;
      text-align: center;
      border-bottom: 1px solid #eee;
    }

    .wishlist-hero h1 {
      font-weight: 800;
      letter-spacing: -1px;
      color: var(--primary-black);
    }

    /* 2. Enhanced Modern Card */
    .wishlist-card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px); /* Glass effect */
      border-radius: 20px;
      border: 1px solid #f0f0f0;
      padding: 20px;
      transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
      position: relative;
      height: 100%;
      box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .wishlist-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      border-color: var(--accent-red);
    }

    .wishlist-card img {
      width: 100%;
      height: 200px;
      object-fit: contain;
      border-radius: 15px;
      margin-bottom: 15px;
      transition: transform 0.5s ease;
    }

    .wishlist-card:hover img {
      transform: scale(1.05); /* Slight zoom on hover */
    }

    .wishlist-card h6 {
      font-weight: 700;
      height: 40px;
      overflow: hidden;
      margin-bottom: 10px;
    }

    /* 3. Luxury Pricing & Buttons */
    .price {
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--accent-red);
      display: block;
      margin-bottom: 15px;
    }

    .btn-move-cart {
      background: var(--primary-black);
      color: white;
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 50px; /* Pill shape is more modern */
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 1px;
      transition: 0.3s;
    }

    .btn-move-cart:hover {
      background: var(--accent-red);
      box-shadow: 0 8px 20px rgba(208, 85, 85, 0.3);
    }

    /* Close/Remove Button */
    .remove-wishlist {
      position: absolute;
      top: 15px;
      right: 15px;
      background: white;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      cursor: pointer;
      color: #999;
      z-index: 2;
      transition: 0.3s;
    }

    .remove-wishlist:hover {
      background: #ffeded;
      color: #dc3545;
    }

    /* Empty State Style */
    .empty-state {
      padding: 100px 0;
      opacity: 0.8;
    }




    /* Slim Header Styles */
.compact-header {
    background: #fff;
    padding: 20px 0; /* Very small padding */
    border-bottom: 1px solid #eee;
    margin-bottom: 25px; /* Less space before products */
}

.compact-header h4 {
    font-size: 1.2rem; /* Smaller title */
    letter-spacing: -0.5px;
}

/* Adjusting the Grid for a tighter look */
#wishlistGrid {
    margin-top: 10px;
}

/* Make cards slightly smaller to fit better */
.wishlist-card {
    padding: 12px;
}

.wishlist-card img {
    height: 160px; /* Reduced image height for compact feel */
}

.wishlist-card h6 {
    font-size: 0.9rem;
    height: 35px;
}

.btn-move-cart {
    padding: 8px; /* Slimmer buttons */
    font-size: 0.75rem;
}
.badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* Your premium pink color */
    color: white !important;
    font-size: 11px;
    font-weight: bold;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: none; /* Add this to hide the '0' by default */
    align-items: center;
    justify-content: center;
    z-index: 10;
}
  </style>
</head>

<body>

  
<section class="compact-header">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
      <h4 class="fw-bold mb-0 me-3">My Wishlist ❤️</h4>
      <span class="badge rounded-pill bg-light text-dark border">
        <span id="itemCount">{{ count($wishlistItems) }}</span> Items
      </span>
    </div>

    <form action="{{ route('wishlist.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to empty your entire wishlist?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-link text-danger text-decoration-none small p-0">
        <i class="fas fa-trash-alt me-1"></i> Clear List
      </button>
    </form>
  </div>
</section>
<div class="container mb-5 mt-4">
<div class="row g-4" id="wishlist-container">
    @if(isset($wishlistItems) && $wishlistItems->count() > 0)
        @foreach($wishlistItems as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <div class="img-wrapper">
                        <img src="{{ asset($item->product->image) }}" class="product-img" alt="{{ $item->product->name }}">
                    </div>
                    <div class="product-info p-3 text-center">
                        <h6 class="product-title mb-1">{{ $item->product->name }}</h6>
                        <p class="product-price mb-3">₹{{ number_format($item->product->price, 2) }}</p>
                        
                        <div class="d-flex gap-2 justify-content-center">
    <button onclick="addToCartDB({{ $item->product_id }})" class="btn btn-dark btn-sm rounded-pill px-3">
        Add to Bag
    </button>
    
    <form action="{{ route('wishlist.remove', $item->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
                            
                    </div>
                </div>
            </div>
        @endforeach
    @else
    <div class="text-center py-5">
    <i class="bi bi-heart display-1 text-muted"></i>
    <h3 class="mt-3 fw-bold">Your Wishlist is Empty!</h3>
    <p class="text-muted">Save your favorite items here to keep track of what you love.</p>
    <a href="{{ route('gifts') }}" class="btn btn-danger px-4 rounded-pill fw-bold mt-2">ADD ITEMS NOW</a>
</div>
    @endif
</div>
</div>

<script>
  // Auth check
 
  function addToCartDB(productId) {
    fetch("{{ url('/add-to-cart') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Product moved to Bag successfully! 🛍️");
            // પેજ રિફ્રેશ કરવાથી તે વિશલિસ્ટમાંથી જતી રહેશે અને કાર્ટમાં દેખાશે
            location.reload(); 
        } else {
            alert("Something went wrong!");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Please Login first!");
    });
}
  function renderWishlist() {
    const box = document.getElementById("wishlistGrid");
    const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    document.getElementById("itemCount").innerText = wishlist.length;
    box.innerHTML = "";

    if (wishlist.length === 0) {
      box.innerHTML = `
        <div class="col-12 text-center empty-state">
          <i class="far fa-heart mb-4" style="font-size: 70px; color: #eee;"></i>
          <h2 class="fw-bold">Your collection is empty</h2>
          <p class="text-muted">Start adding items that speak to you.</p>
          <a href="{{ url('/index') }}" class="btn btn-dark btn-lg rounded-pill px-5 mt-4">Start Shopping</a>
        </div>`;
      return;
    }

    wishlist.forEach((item, i) => {
      box.innerHTML += `
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="wishlist-card">
            <div class="remove-wishlist" onclick="removeItem(${i})">
              <i class="fas fa-times"></i>
            </div>
            <img src="${item.image}" alt="${item.name}">
            <h6>${item.name}</h6>
            <span class="price">₹${item.price}</span>
            <button class="btn-move-cart" onclick="moveToCart(${i})">
              <i class="fas fa-shopping-bag me-2"></i> Add to Bag
            </button>
          </div>
        </div>
      `;
    });
  }

  function removeItem(index) {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    wishlist.splice(index, 1);
    localStorage.setItem("wishlist", JSON.stringify(wishlist));
    renderWishlist();
    updateNavbarCounters();
  }

  function clearWishlist() {
    if(confirm("Are you sure you want to empty your entire wishlist?")) {
      localStorage.setItem("wishlist", "[]");
      renderWishlist();
      updateNavbarCounters(); // <--- Add this line here
    }
  }
  function moveToCart(index) {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const item = wishlist[index];

    const found = cart.find(p => p.name === item.name);
    if (found) {
        found.qty += 1;
    } else {
        cart.push({ ...item, qty: 1 });
    }

    wishlist.splice(index, 1);

    localStorage.setItem("cart", JSON.stringify(cart));
    localStorage.setItem("wishlist", JSON.stringify(wishlist));

    renderWishlist();
    updateNavbarCounters();   // ✅ THIS WAS MISSING

    // optional
    // alert("Added to Bag! ✨");
}

function updateNavbarCounters() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

    const cartElement = document.getElementById('cartCount');
    const wishlistElement = document.getElementById('wishlistCount');

    if (cartElement) {
        const cartTotal = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
        if (cartTotal > 0) {
            cartElement.innerText = cartTotal;
            cartElement.style.display = "flex";
        } else {
            cartElement.style.display = "none";
        }
    }

    if (wishlistElement) {
        if (wishlist.length > 0) {
            wishlistElement.innerText = wishlist.length;
            wishlistElement.style.display = "flex";
        } else {
            wishlistElement.style.display = "none";
        }
    }
}

function addToCart(name, price, image) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const existing = cart.find(item => item.name === name);

    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ name, price, image, qty: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    
    // --- ADD THIS LINE TO FIX YOUR PROBLEM ---
    updateNavbarCounters(); 
    // -----------------------------------------

    alert(name + " added to bag!");
}
// Run on every page load
document.addEventListener("DOMContentLoaded", updateNavbarCounters);
  document.addEventListener("DOMContentLoaded", renderWishlist);
  // At the bottom of your script
document.addEventListener('DOMContentLoaded', () => {
    renderWishlist();
    updateNavbarCounters();
});
</script>

</body>
</html>
@endsection {{-- 3. Content section puro karo --}}