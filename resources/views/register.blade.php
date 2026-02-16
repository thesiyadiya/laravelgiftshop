<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account | GiftShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> 
      :root {
          --primary-color: #111111;
          --accent-color: #dc3545;
          --bg-gradient: linear-gradient(135deg, #fffcfc 0%, #f9d8d8 100%);
      }
  
      body {
          margin: 0;
          padding: 0;
          min-height: 100vh;
          display: flex;
          align-items: center;
          justify-content: center;
          font-family: 'Inter', sans-serif;
          
          /* 1. Base Gradient & Texture */
          background-color: #fdfdfd;
          background-image: 
              url('https://www.transparenttextures.com/patterns/cubes.png'), 
              var(--bg-gradient);
          
          position: relative;
          overflow-x: hidden;
      }
  
      /* 2. Decorative Gift Elements (Floating Background) */
      body::before {
          content: "🎁";
          position: absolute;
          font-size: 120px;
          bottom: 5%;
          left: -2%;
          opacity: 0.20; /* Very subtle */
          transform: rotate(-15deg);
          filter: grayscale(20%);
      }
  
      body::after {
          content: "🛍️";
          position: absolute;
          font-size: 100px;
          top: 5%;
          right: -2%;
          opacity: 0.20; /* Very subtle */
          transform: rotate(15deg);
      }
  
      /* 3. The Login Card Container (Ensuring it pops against the background) */
      .auth-card {
          max-width: 450px;
          width: 100%;
          background: #ffffff;
          padding: 40px;
          border-radius: 20px;
          /* Softer shadow for a cleaner look */
          box-shadow: 0 15px 35px rgba(0,0,0,0.06);
          z-index: 10;
          position: relative;
      }
  
      /* Keep all your other existing button and input styles here... */
  
        :root { --primary: #111; --accent: #dc3545; --bg: #f8f9fa; }
        body { background-color: var(--bg); font-family: 'Inter', sans-serif; }
        .auth-card { max-width: 480px; width: 100%; background: #fff; padding: 40px; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.08); margin: auto; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e0e0e0; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1); border-color: var(--accent); }
        .btn-auth { background: var(--primary); color: #fff; border-radius: 12px; padding: 14px; font-weight: 600; border: none; width: 100%; transition: 0.3s; }
        .btn-auth:hover { background: #222; transform: translateY(-1px); }
        .brand-logo { font-size: 24px; font-weight: 800; color: var(--primary); text-decoration: none; display: block; text-align: center; margin-bottom: 20px; }
       /* .navbar {
    z-index: 1000; /* Keeps navbar above the gift illustrations */
    /*box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}

.login-container {
    padding-top: 80px; /* Prevents the navbar from covering your login box */
/*}*/
    </style>
</head>
<body class="d-flex align-items-center vh-100">
  <!--<nav class="navbar fixed-top bg-white border-bottom px-4">
      <div class="container-fluid">
          <a class="navbar-brand fw-bold" href="index.html">🎁 GiftGallery</a>
          <a href="index.html" class="btn btn-outline-dark btn-sm rounded-pill px-3">
              Exit to Shop
          </a>
      </div>
  </nav>-->
<div class="container">
    <div class="auth-card">
        <a href="{{ url('/index') }}" class="brand-logo">🎁 GiftGallery</a>
        <h3 class="text-center mb-1">Create Account</h3>
        <p class="text-center text-muted mb-4">Join us for a better shopping experience.</p>
        <form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
    </div>

    <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
    </div>

    <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
    </div>

    <div class="mb-3 text-start">
        <label class="form-label fw-semibold">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
    </div>

    <button type="submit" class="btn-auth w-100">Create Account</button>
</form>


        <p class="text-center mt-4 mb-0 small">
            Already have an account? <a href="{{ url('/login') }}" class="text-danger fw-bold text-decoration-none">Sign In</a>
        </p>
    </div>
</div>

<script>
function handleRegister(e) {
    e.preventDefault();
    const name = document.getElementById("regName").value;
    const email = document.getElementById("regEmail").value;
    const password = document.getElementById("regPassword").value;

    let users = JSON.parse(localStorage.getItem("users")) || [];

    // Validation: Check if user exists
    if (users.find(u => u.email === email)) {
        alert("This email is already registered! Please login.");
        return;
    }

    // Save user
    users.push({ name, email, password });
    localStorage.setItem("users", JSON.stringify(users));

    alert("Account created successfully! 🎉");
    window.location.href = "{{ url('/login') }}";
}
</script>
</body>
</html>