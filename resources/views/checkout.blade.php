<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Secure Checkout | GiftGallery</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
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

    .checkout-card {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      border: 1px solid #eee;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .form-label { font-weight: 700; font-size: 0.85rem; color: #444; text-transform: uppercase; }
    
    .form-control {
      border-radius: 12px;
      padding: 12px 15px;
      border: 1.5px solid #ececec;
    }

    .form-control:focus {
      border-color: var(--accent-red);
      box-shadow: 0 0 0 4px rgba(208, 85, 85, 0.1);
    }

    /* Error Styling */
    .form-control:invalid:focus {
      border-color: #dc3545;
    }

    .payment-method-box {
      border: 2px solid var(--primary-black);
      background: #f8f9fa;
      border-radius: 15px;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .btn-place-order {
      background: var(--primary-black);
      color: white;
      border: none;
      width: 100%;
      padding: 16px;
      border-radius: 50px;
      font-weight: 800;
      letter-spacing: 1px;
      margin-top: 25px;
      transition: 0.4s;
    }

    .btn-place-order:hover {
      background: var(--accent-red);
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(208, 85, 85, 0.3);
    }
  </style>
</head>
<body>

<nav class="navbar bg-white border-bottom sticky-top py-3">
  <div class="container">
    <a href="{{ ('/index') }}" class="navbar-brand">
      <img src="assets/images/giftshop.png" alt="Logo" height="40">
    </a>
    <span class="fw-bold text-muted small"><i class="fas fa-lock me-1"></i> SECURE CHECKOUT</span>
  </div>
</nav>

<div class="container my-5">
  <div class="row g-5">
    
    <div class="col-lg-7">
      <div class="checkout-card">
        <h4 class="fw-bold mb-4">Delivery Address</h4>
        
        <form id="checkoutForm" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" id="fullName" class="form-control" placeholder="Enter name" required minlength="3" pattern="^[a-zA-Z\s]+$">
              <div class="invalid-feedback">Please enter at least 3 letters.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Mobile Number</label>
              <input type="text" id="mobileNumber" class="form-control" placeholder="10-digit number" 
                     maxlength="10" required 
                     oninput="this.value = this.value.replace(/[^0-9]/g, '');">
              <div class="small text-muted" id="mobileCounter">0 / 10</div>
            </div>

            <div class="col-12">
              <label class="form-label">Full Address</label>
              <textarea id="billingAddress" class="form-control" rows="3" placeholder="Flat, House no, Building, Area" required minlength="10"></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">City</label>
              <input type="text" id="city" class="form-control" required minlength="2" pattern="^[a-zA-Z\s]+$">
            </div>

            <div class="col-md-6">
              <label class="form-label">Pincode</label>
              <input type="text" id="pincode" class="form-control" placeholder="6-digit Pincode" 
                     maxlength="6" required 
                     oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>
          </div>

          <h4 class="fw-bold mt-5 mb-3">Payment Method</h4>
          <div class="payment-method-box">
            <div>
              <i class="fas fa-truck me-2"></i>
              <span class="fw-bold">Cash on Delivery (COD)</span>
              <p class="small text-muted mb-0">No hidden charges.</p>
            </div>
            <i class="fas fa-check-circle text-success fs-4"></i>
          </div>
          
          <button type="button" onclick="placeOrder(event)" class="btn btn-dark w-100 py-3 rounded-pill fw-bold">
    CONFIRM & PLACE ORDER
</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="checkout-card">
        <h5 class="fw-bold mb-4">Your Order</h5>
        <div id="orderItems">
    @php $total = 0; @endphp
    @foreach($cartItems as $item)
        @php $total += ($item->product->price * $item->quantity); @endphp
        <div class="d-flex justify-content-between mb-2">
            <span class="text-truncate" style="max-width: 180px;">
                {{ $item->product->name }} (x{{ $item->quantity }})
            </span>
            <b>₹{{ number_format($item->product->price * $item->quantity, 2) }}</b>
        </div>
    @endforeach
</div>
<hr>
<div class="d-flex justify-content-between mb-4">
    <h5 class="fw-bold">Total Amount</h5>
    <h4 class="fw-bold text-dark" id="grandTotal">₹{{ number_format($total, 2) }}</h4>
</div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // ૧. મોબાઇલ નંબર કાઉન્ટર માટે
    const mobileInput = document.getElementById('mobileNumber');
    const mobileCounter = document.getElementById('mobileCounter');
    
    if(mobileInput && mobileCounter) {
        mobileInput.addEventListener('input', function() {
            mobileCounter.innerText = this.value.length + " / 10";
        });
    }
});

// ૨. ફાઈનલ ઓર્ડર પ્લેસ કરવા માટેનું ફંક્શન
function placeOrder(event) {
    // ફોર્મ સબમિટ થતું અટકાવવા
    if(event) event.preventDefault();

    // બધી વેલ્યુ મેળવો (તમારા Input IDs ચેક કરી લેજો)
    const fullName = document.getElementById("fullName").value.trim();
    const mobile = document.getElementById("mobileNumber").value.trim();
    const address = document.getElementById("billingAddress").value.trim(); // આ સાચું છે
    const city = document.getElementById("city").value.trim();
    const pincode = document.getElementById("pincode").value.trim();
    
    // Total Amount મેળવો
    const grandTotal = document.getElementById("grandTotal").innerText.replace('₹', '').replace(',', '').trim();

    // વેલિડેશન
    if(!fullName || mobile.length !== 10 || !address || !city || pincode.length !== 6) {
        alert("Please fill all details correctly!");
        return;
    }

    // ડેટા જે સર્વર પર મોકલવાનો છે
    const orderData = {
        full_name: fullName,
        mobile: mobile,
        address: address + ", " + city + " - " + pincode,
        total_amount: grandTotal,
        _token: "{{ csrf_token() }}" 
    };

    // બટનને લોડિંગ સ્ટેટમાં મૂકો
    const btn = event.target;
    btn.disabled = true;
    btn.innerText = "Processing...";

    fetch("{{ route('orders.store') }}", {
        method: "POST",
        headers: { 
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(orderData)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success || data.message) {
            alert("🎉 Order placed successfully!");
            localStorage.removeItem("cart"); // લોકલ કાર્ટ સાફ કરો
            window.location.href = "{{ url('/orders') }}"; // ઓર્ડર પેજ પર જાઓ
        } else {
            alert("Error: " + (data.error || "Something went wrong"));
            btn.disabled = false;
            btn.innerText = "CONFIRM & PLACE ORDER";
        }
    })
    .catch(err => {
        console.error("Error:", err);
        alert("Server Error! Check Console.");
        btn.disabled = false;
        btn.innerText = "CONFIRM & PLACE ORDER";
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>