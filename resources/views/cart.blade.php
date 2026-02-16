{{-- 1. Pehla Master Layout ne connect karo --}}
@extends('layouts.app')


{{-- 2. Content section suru karo --}}
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Bag | GiftGallery</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .heart-icon {
    transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

/* જ્યારે હાર્ટ Fill થાય ત્યારે મોટું અને લાલ દેખાય */
.bi-heart-fill {
    color: #dc3545 !important;
    transform: scale(1.2);
    display: inline-block;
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









    /* FIX: Make remove (X) button clickable */
.cart-item-card button {
    position: relative;
    z-index: 10;
    pointer-events: auto;
}

/* Prevent parent layers from blocking clicks */
.cart-item-card::before,
.cart-item-card::after {
    pointer-events: none;
}
/* Close button fix */
.cart-item-card .btn-light {
    position: relative;
    z-index: 20;
    pointer-events: auto;
}
.cart-item-card {
    position: relative;
}

    :root {
      --primary-black: #111111;
      --accent-red: #d05555;
      --bg-soft: #fdfdfd;
    }

    body {
      background-color: var(--bg-soft);
      font-family: 'Inter', sans-serif;
      background-image: url('https://www.transparenttextures.com/patterns/confetti.png');
      background-attachment: fixed;
    }

    /* 1. Compact Luxury Header */
    .compact-header {
      background: #fff;
      padding: 20px 0;
      border-bottom: 1px solid #eee;
      margin-bottom: 30px;
    }

    /* 2. Modern Cart Item Styling */
    .cart-item-card {
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 15px;
      border: 1px solid #eee;
      transition: 0.3s;
      display: flex;
      align-items: center;
    }

    .cart-item-card:hover {
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
      border-color: var(--accent-red);
    }

    .cart-img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      border-radius: 12px;
      background: #f9f9f9;
      margin-right: 20px;
    }

    .item-details h6 { font-weight: 700; margin-bottom: 5px; }
    .item-price { color: var(--accent-red); font-weight: 800; }

    /* Quantity Controls */
    .qty-control {
      display: flex;
      align-items: center;
      background: #f4f4f4;
      border-radius: 50px;
      padding: 5px 15px;
    }
    .qty-btn { border: none; background: none; font-weight: bold; padding: 0 10px; cursor: pointer; }

    /* 3. Luxury Order Summary */
    .summary-card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px;
      border: 1px solid #eee;
      position: sticky;
      top: 100px;
    }

    .btn-checkout {
      background: var(--primary-black);
      color: white;
      border-radius: 50px;
      padding: 14px;
      font-weight: 700;
      width: 100%;
      border: none;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: 0.3s;
    }

    .btn-checkout:hover {
      background: var(--accent-red);
      box-shadow: 0 10px 20px rgba(208, 85, 85, 0.2);
    }
    .badge-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #c94a6a; /* Pink theme */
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


<section class="compact-header bg-light py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Shopping Bag 🛍️</h4>
        <div class="container mt-3">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>
        {{-- ડેટાબેઝમાંથી કાર્ટ ખાલી કરવા માટે ફોર્મ --}}
        @if(isset($cartItems) && $cartItems->count() > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('શું તમે આખું કાર્ટ ખાલી કરવા માંગો છો?')">
                @csrf
                <button type="submit" class="btn btn-link text-danger text-decoration-none small">
                    <i class="fas fa-trash-alt me-1"></i> Clear Cart
                </button>
            </form>
        @endif
    </div>
</section>
<div class="container mb-5">
    <div class="row g-4">
        {{-- LEFT SIDE: Item List --}}
        <div class="col-lg-8">
            <div class="cart-card p-4 shadow-sm bg-white rounded" id="cart-items-container">
                @if(isset($cartItems) && $cartItems->count() > 0)
                    @foreach($cartItems as $item)
                        <div class="cart-item d-flex align-items-center py-3 border-bottom">
                            <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="cart-img rounded me-3" style="width: 100px; height: 100px; object-fit: cover;">
                            
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $item->product->name }}</h6>
                                <p class="text-muted small mb-1">Price: ₹{{ number_format($item->product->price, 2) }}</p>
                                
                                <div class="d-flex align-items-center my-2">
    {{-- Minus Button --}}
    <form action="{{ route('cart.updateQuantity', $item->id) }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="action" value="decrease">
        <button type="submit" class="btn btn-sm btn-outline-dark px-2 py-0" style="width: 30px; height: 30px;">-</button>
    </form>

    
                                    <span class="mx-3 fw-bold">{{ $item->quantity }}</span>

                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="btn btn-sm btn-outline-dark px-2 py-0" style="width: 30px;">+</button>
                                    </form>
                                </div>

                                <p class="fw-bold text-dark mb-2">Subtotal: ₹{{ number_format($item->product->price * $item->quantity, 2) }}</p>

                                <form action="{{ route('cart.move-to-wishlist', $item->id) }}" method="POST" class="d-inline move-to-wishlist-form">
    @csrf
    <button type="button" onclick="quickMove(this)" class="btn btn-light btn-sm border rounded-pill px-3 text-secondary mt-2 hover-shadow">
        <i class="bi bi-heart heart-icon text-danger me-1"></i> 
        <span class="btn-text">Move to Wishlist</span>
    </button>
</form>
                            </div>

                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                @else
                    {{-- Empty Cart Message --}}
                    <div class="text-center py-5">
    <i class="bi bi-bag-x display-1 text-muted"></i>
    <h3 class="mt-3 fw-bold">Your Bag is Empty!</h3>
    <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
    <a href="{{ route('gifts') }}" class="btn btn-danger px-4 rounded-pill fw-bold">SHOP NOW</a>
</div>
                @endif
            </div>
        </div>

       


        {{-- RIGHT SIDE: Order Summary --}}
        <div class="col-lg-4">
            <div class="summary-card p-4 shadow-sm bg-white rounded position-sticky" style="top: 100px;">
                <h5 class="fw-bold mb-4 border-bottom pb-2">Order Summary</h5>
                
                @php
                    $total = $cartItems ? $cartItems->sum(fn($i) => $i->product->price * $i->quantity) : 0;
                @endphp

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>₹{{ number_format($total, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Delivery</span>
                    <span class="text-success">FREE</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Total</h5>
                    <h5 class="fw-bold text-danger">₹{{ number_format($total, 2) }}</h5>
                </div>

                <a href="{{ route('checkout') }}" class="btn btn-dark w-100 py-3 rounded-pill fw-bold {{ $total == 0 ? 'disabled' : '' }}">
    PROCEED TO CHECKOUT
</a>
                <p class="text-center text-muted small mt-3 mb-0">🔒 100% Secure Payments</p>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@endsection
<script>
  function quickMove(button) {
    const form = button.closest('form');
    const icon = button.querySelector('.heart-icon');
    const text = button.querySelector('.btn-text');

    // ૧. હાર્ટને તરત જ લાલ રંગથી ભરી દો (Fill)
    icon.classList.remove('bi-heart');
    icon.classList.add('bi-heart-fill');
    
    // ૨. બટનને આછું કરો અને ટેક્સ્ટ બદલો જેથી લાગે કે પ્રોસેસ થાય છે
    button.style.opacity = "0.7";
    button.classList.add('disabled');
    text.innerText = "Moving...";

    // ૩. ૨૦૦-૩૦૦ મિલીસેકન્ડ પછી ફોર્મ સબમિટ કરો (જેથી યુઝર હાર્ટ ભરાયેલું જોઈ શકે)
    setTimeout(() => {
        form.submit();
    }, 300);
}</script>