<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GiftShop | Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
 
  

<!-- ================= NAVBAR ================= -->
<nav class="main-nav">
  <div class="nav-container">
    <a href="index.html" class="logo">
      <img src="{{asset('assets/images/giftshop.png')}}" alt="GiftShop">
    </a>

    <ul class="nav-links">
    <li>
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
    Home
  </a>
</li>



  
  <li>
    <a href="{{ url('/gifts') }}" class="{{ Request::is('gifts*') ? 'active' : '' }}">Gifts</a>
  </li>
  
  <li>
    <a href="{{ url('/hampers') }}" class="{{ Request::is('hampers*') ? 'active' : '' }}">Hampers</a>
  </li>
  
  <li><a href="{{ url('/gift-cards') }}" class="{{ Request::is('gift-cards*') ? 'active' : '' }}">Gift Cards</a></li>
  <li><a href="{{ url('/gift-finder') }}" class="{{ Request::is('gift-finder*') ? 'active' : '' }}">Gift Finder</a></li>
  
  <li class="nav-dropdown">
    <a href="#" class="{{ Request::is('birthdaygifts*') || Request::is('anniversary*') ? 'active' : '' }}">
      Occasions <i class="bi bi-chevron-down"></i>
    </a>
    <ul class="dropdown-menu-custom">
  <li>
    <a href="{{ url('/birthdaygifts') }}" class="{{ Request::is('birthdaygifts') ? 'active' : '' }}">Birthday</a>
  </li>

  <li>
    <a href="{{ url('/anniversarygifts') }}" class="{{ Request::is('anniversarygifts') ? 'active' : '' }}">Anniversary</a>
  </li>

  <li>
    <a href="{{ url('/festivalgifts') }}" class="{{ Request::is('festivalgifts') ? 'active' : '' }}">Festivals</a>
  </li>

  <li>
    <a href="{{ url('/flower&cakegifts') }}" class="{{ Request::is('flower&cakegifts') ? 'active' : '' }}">Flowers & Cakes</a>
  </li>

  <li>
    <a href="{{ url('/weddinggifts') }}" class="{{ Request::is('weddinggifts') ? 'active' : '' }}">Wedding</a>
  </li>

  <li>
    <a href="{{ url('/customgifts') }}" class="{{ Request::is('customgifts') ? 'active' : '' }}">Custom Gifts</a>
  </li>
</ul>
  </li>
</ul>

<div class="nav-right">
    @auth
        @php
            // આ ક્વેરી બહુ ફાસ્ટ હોય છે
            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
            $wishCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
        @endphp
        <a href="{{ url('/wishlist') }}" class="nav-icon">
            <i class="bi bi-suit-heart heart-bigger"></i> 
            <span id="wishlistCount" class="badge-count" style="{{ $wishCount > 0 ? 'display:flex' : 'display:none' }}">{{ $wishCount }}</span>
        </a>
        <a href="{{ url('/cart') }}" class="nav-icon">
            <i class="bi bi-cart3"></i> 
            <span id="cartCount" class="badge-count" style="{{ $cartCount > 0 ? 'display:flex' : 'display:none' }}">{{ $cartCount }}</span>
        </a>
    @else
        <a href="{{ url('/wishlist') }}" class="nav-icon"><i class="bi bi-suit-heart heart-bigger"></i></a>
        <a href="{{ url('/cart') }}" class="nav-icon"><i class="bi bi-cart3"></i></a>
    @endauth


      <div class="dropdown" id="userProfileMain">
  <button class="btn border-0 d-flex align-items-center p-0" type="button" data-bs-toggle="dropdown">
    <div class="profile-circle">
      <i class="fas fa-user"></i>
    </div>
  </button>
  
  <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
  @auth
    {{-- લોગિન હોય ત્યારે આ દેખાશે --}}
    <li class="px-3 py-2 border-bottom">
      <p class="mb-0 small text-muted">Account</p>
      <p class="mb-0 fw-bold small">{{ Auth::user()->email }}</p>
    </li>
    <li><a class="dropdown-item py-2" href="{{ url('/orders') }}">Order Details</a></li>
    <li><hr class="dropdown-divider"></li>
    <li>
      <form action="{{ route('logout') }}" method="POST" id="logout-form">
        @csrf
        <button type="submit" class="dropdown-item py-2 text-danger">Logout</button>
      </form>
    </li>
  @else
    {{-- લોગિન ન હોય ત્યારે આ દેખાશે --}}
    <li class="px-3 py-2">
      <p class="mb-2 small text-muted text-center">New Customer?</p>
      <a href="{{ url('/login') }}" class="btn btn-sm btn-outline-danger w-100 mb-2">Login</a>
      <a href="{{ url('/register') }}" class="btn btn-sm btn-danger w-100">Register</a>
    </li>
  @endauth
</ul>
</div>
    </div>
  </div>
</nav>

<main>
@yield('content') </main>

<!-- ================= FOOTER ================= -->
<footer class="gift-footer">
  <div class="container">
    <div class="row gy-4">

      <!-- BRAND -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-brand">🎁 GiftShop</h5>
        <p class="footer-desc">
          Delivering happiness with handpicked gifts for every occasion.
          Trusted gifting partner across India.
        </p>
      </div>

      <!-- QUICK LINKS -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="footer-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="gifts.html">Gifts</a></li>
          <li><a href="hampers.html">Hampers</a></li>
          <li><a href="gift-cards.html">Gift Cards</a></li>
          <li><a href="gift-finder.html">Gift Finder</a></li>
        </ul>
      </div>

      <!-- POPULAR CATEGORIES -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Popular Categories</h5>
        <ul class="footer-links">
          <li><a href="birthdaygifts.html">Birthday</a></li>
          <li><a href="anniversary.html">Anniversary</a></li>
          <li><a href="festivals.html">Festival</a></li>
          <li><a href="flowers&cake.html">Flower & Cakes</a></li>
          <li><a href="wedding.html">Wedding</a></li>
          <li><a href="customgift.html">Custom Gifts</a></li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Contact Us</h5>
        <p class="footer-contact">📍 India</p>
        <p class="footer-contact">📞 +91 81412 40814</p>
        <p class="footer-contact">✉️ support@giftshop.com</p>

        <div class="footer-social">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

    </div>

    <hr class="footer-divider">

    <p class="footer-bottom">
      © 2025 <strong>GiftShop</strong>. All Rights Reserved.
    </p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // આ ગ્લોબલ ફંક્શન છે જે ગમે ત્યાંથી કોલ કરી શકાશે
  
    // Cart Count
    function updateBadges() {
    // આ ફક્ત ત્યારે જ રન થશે જ્યારે કોઈ આઈટમ એડ થશે
    fetch("{{ route('cart.count') }}?t=" + Date.now())
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('cartCount');
            if(badge) {
                badge.innerText = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
        });

    fetch("{{ route('wishlist.count') }}?t=" + Date.now())
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('wishlistCount');
            if(badge) {
                badge.innerText = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
        });
}
// DOMContentLoaded માંથી updateBadges કાઢી નાખવું હોય તો કાઢી શકાય
// પેજ લોડ થાય ત્યારે ફંક્શન કોલ કરો
document.addEventListener('DOMContentLoaded', updateBadges);

function saveToDatabaseCart(productId) {
    if (!isLoggedIn) {
        alert("Please login first!");
        window.location.href = "{{ route('login') }}";
        return;
    }

    fetch("{{ url('/add-to-cart') }}", { // route('cart.add') ને બદલે url વાપરો
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network error');
        return response.json();
    })
    .then(data => {
        alert("Product added to cart!");
        updateBadges(); // આ લાઈન નેવબાર અપડેટ કરશે
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Something went wrong. Please try again later.");
    });
}
</script>

  </body>