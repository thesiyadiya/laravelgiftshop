@extends('layouts.app')

@section('content')
<style>
    :root {
        --pink-primary:rgb(241, 72, 100);
        --pink-hover: #e03450;
    }
    .text-pink { color: var(--pink-primary); }
    .btn-pink { background-color: var(--pink-primary); border-color: var(--pink-primary); color: white; }
    .btn-pink:hover { background-color: var(--pink-hover); border-color: var(--pink-hover); color: white; }
    .btn-outline-pink { color: var(--pink-primary); border-color: var(--pink-primary); }
    .btn-outline-pink:hover { background-color: var(--pink-primary); color: white; }
    /* નેવબારની આસપાસની જગ્યા ઘટાડવા માટે */
.main-nav {
    background-color: #ffffff !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 5px 0 !important; /* અહીં 10px ને બદલે 5px કરો */
}


.nav-container {
    max-width: 1300px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    height: 50px !important; /* ફિક્સ હાઈટ આપવાથી બધું એક લાઈનમાં ઉપર આવી જશે */
}
    /* લોગોની સાઈઝ અહીં સુધારી છે */
   .logo img {
    height: 45px !important; /* લોગોની હાઈટ થોડી ઘટાડો જેથી તે ઉપર દેખાય */
    width: auto;
    display: block;
}
    
.main-prod-img {
    transition: transform 0.3s ease;
    max-height: 500px; /* ઉંચાઈ થોડી ઘટાડી */
    width: auto;       /* width ઓટોમેટિક રાખવી */
    max-width: 100%;   /* કન્ટેનરની બહાર ન જાય તે માટે */
    object-fit: contain; /* ઈમેજ પ્રોપર ફિટ થશે */
    margin: 0 auto;
}
    .main-prod-img:hover { transform: scale(1.02); }
    
    /* નેવબાર અને કન્ટેન્ટ વચ્ચે જગ્યા માટે */
    .detail-container { margin-top: 30px; margin-bottom: 50px; }
</style>

<div class="container detail-container">
    <div class="row bg-white p-4 shadow-sm rounded">
    <div class="col-md-6 text-center border-end d-flex align-items-center justify-content-center" style="min-height: 500px;">
    <img src="{{ asset($product->image) }}" 
         class="main-prod-img rounded shadow-sm" 
         alt="{{ $product->name }}">
</div>

        <div class="col-md-6 ps-md-5">
        <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: transparent; padding: 0;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('gifts') }}" class="text-decoration-none text-muted">Gifts</a></li>
            <li class="breadcrumb-item active text-pink" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>
            
            <h1 class="display-6 fw-bold text-dark">{{ $product->name }}</h1>
            <p class="text-muted small">Category: {{ $product->category }} | Sub-category: {{ $product->sub_category }}</p>
            
            <div class="d-flex align-items-center mb-4 mt-3">
                <span class="h2 text-pink fw-bold mb-0">₹{{ number_format($product->price) }}</span>
                <span class="ms-3 text-muted text-decoration-line-through">₹{{ number_format($product->price + 200) }}</span>
                <span class="ms-3 badge bg-success">Special Offer</span>
            </div>

            <hr>
            
            <h5 class="fw-bold mt-4">Product Description:</h5>
<p class="text-secondary" style="line-height: 1.6;">
    {{ $product->description ?? 'No description available for this beautiful gift item.' }}
</p>

@if($product->stock <= 0)
    <div class="alert alert-warning d-flex align-items-center mt-3 shadow-sm" role="alert" style="border-radius: 10px; border-left: 5px solid #ffc107;">
        <i class="bi bi-info-circle-fill me-3 h4 mb-0"></i>
        <div>
            <strong>Currently unavailable!</strong><br>
            Click the button below to request restock. We will prioritize your request!
        </div>
    </div>
@endif
            <div class="mt-5 d-grid gap-3 d-md-flex">
    @if($product->stock > 0)
        {{-- સ્ટોક હોય ત્યારે --}}
        <button class="btn btn-lg btn-outline-pink px-5 py-3 flex-grow-1" onclick="addToBagAndRedirect({{ $product->id }})">
            <i class="bi bi-cart-plus me-2"></i> Add to Bag
        </button>
                    
        <button class="btn btn-lg btn-pink px-5 py-3 text-white flex-grow-1" onclick="orderNow({{ $product->id }})">
            Order Now
        </button>
    @else
        {{-- સ્ટોક 0 હોય ત્યારે 'Request Stock' બટન --}}
        <button class="btn btn-lg btn-outline-pink px-5 py-3 flex-grow-1 fw-bold" onclick="requestStock({{ $product->id }})">
    <i class="bi bi-bell-fill me-2"></i> Request to Add Stock
</button>
    @endif
</div>
            
            <div class="mt-5 bg-light p-3 rounded">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <i class="bi bi-truck text-pink h4"></i>
                        <p class="small mb-0 mt-1">Free Delivery over ₹999</p>
                    </div>
                    <div class="col-6">
                        <i class="bi bi-arrow-repeat text-pink h4"></i>
                        <p class="small mb-0 mt-1">7 Days Return</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    function requestStock(productId) {
    @auth
        // અહીં તમે AJAX કોલ કરી શકો છો જે ડેટાબેઝમાં એન્ટ્રી કરે કે આ યુઝરને આ પ્રોડક્ટ જોઈએ છે
        alert("Your request for stock update has been received! We will notify you soon.");
        
        // જો તમારે બેકએન્ડમાં ડેટા મોકલવો હોય તો:
        /*
        fetch("{{ url('/request-stock') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ product_id: productId })
        });
        */
    @else
        alert("Please login first to request stock update.");
        window.location.href = "{{ route('login') }}";
    @endauth
}
    function orderNow(productId) {
    @auth
        fetch("{{ url('/add-to-cart') }}", {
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
        .then(response => response.json())
        .then(data => {
            // સફળતાપૂર્વક એડ થયા પછી સીધું Checkout પેજ પર મોકલી આપો
            window.location.href = "{{ url('/checkout') }}"; 
        })
        .catch(error => {
            window.location.href = "{{ url('/checkout') }}";
        });
    @else
        alert("Please login first to order!");
        window.location.href = "{{ route('login') }}";
    @endauth
}
function addToBagAndRedirect(productId) {
    // પહેલા ચેક કરો કે યુઝર લોગિન છે કે નહીં
    @auth
        fetch("{{ url('/add-to-cart') }}", {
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
            // સફળતાપૂર્વક એડ થયા પછી કાર્ટ પેજ પર મોકલી આપો
            window.location.href = "{{ url('/cart') }}"; 
        })
        .catch(error => {
            console.error('Error:', error);
            // જો એરર આવે તો પણ તમે કાર્ટ પેજ પર મોકલી શકો છો
            window.location.href = "{{ url('/cart') }}";
        });
    @else
        // જો યુઝર લોગિન ન હોય તો
        alert("Please login first to add items to bag!");
        window.location.href = "{{ route('login') }}";
    @endauth
}
</script>