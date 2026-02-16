<!DOCTYPE html>
<html lang="en">
<head>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
    <meta charset="UTF-8">
    <title>Sign In | GiftGallery</title>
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


    

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

   
        .brand-logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
            display: block;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
            border-color: var(--accent-color);
        }

        .btn-auth {
            background: var(--primary-color);
            color: #fff;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            transition: transform 0.2s ease, background 0.2s ease;
            border: none;
        }

        .btn-auth:hover {
            background: #222;
            transform: translateY(-1px);
            color: white;
        }

        .social-btn {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 10px;
            width: 100%;
            background: white;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.2s;
        }

        .social-btn:hover {
            background: #fdfdfd;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #aaa;
            margin: 20px 0;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }

        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }

        /* Fix for the input-group alignment */
.input-group .form-control {
    border-right: none; /* Remove right border of input */
}

.input-group-text {
    border-left: none; /* Remove left border of icon box */
    border-color: #e0e0e0;
    color: #666;
    transition: all 0.3s ease;
}

/* Maintain focus effect on the whole group */
.input-group:focus-within .form-control,
.input-group:focus-within .input-group-text {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
}
.btn-google-real {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    border: 1px solid #333333; /* Dark border like the image */
    border-radius: 4px; /* Flatter corners for a modern look */
    padding: 12px;
    font-size: 14px;
    font-weight: 700;
    color: #000000;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: background-color 0.2s;
    width: 100%;
}

.btn-google-real:hover {
    background-color: #f8f9fa;
    cursor: pointer;
}

.btn-google-real img {
    width: 20px;
    margin-right: 12px;
}



/*.navbar {
    z-index: 1000; /* Keeps navbar above the gift illustrations */
  /*  box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}

.login-container {
    padding-top: 80px; /* Prevents the navbar from covering your login box */
/*} */
    </style>
</head>

<body>
  <!--
  <nav class="navbar navbar-light bg-white border-bottom fixed-top px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.html" style="font-size: 22px;">
            🎁 GiftGallery
        </a>
        <div class="d-flex align-items-center">
            <a href="index.html" class="text-decoration-none text-dark small fw-bold me-3">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>
        </div>
    </div>
</nav> 

<div class="bg-illustration"></div> -->
<div class="login-container px-3">
    <div class="auth-card">
        <a href="{{ url('/') }}" class="brand-logo">🎁 GiftGallery</a>
        
        <h3 class="text-center mb-1">Welcome Back</h3>
        <p class="text-center text-muted mb-4">Please enter your details to sign in.</p>

     
          <div class="mb-3">
            <div id="g_id_onload"
                 data-client_id="YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com"
                 data-context="signin"
                 data-ux_mode="popup"
                 data-callback="handleGoogleResponse"
                 data-auto_prompt="false">
            </div>
        
            <button class="btn-google-real w-100" onclick="triggerGoogleLogin()">
                <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google Logo">
                LOGIN WITH GOOGLE
            </button>
        </div>
        <div class="divider">or continue with email</div>

        <form id="loginForm" onsubmit="return false;">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" id="loginEmail" class="form-control" placeholder="name@company.com" required>
            </div>

            <div class="mb-3">
              <div class="d-flex justify-content-between">
                  <label class="form-label">Password</label>
                  <a href="#" class="text-danger text-decoration-none small fw-bold" onclick="forgotPassword()">Forgot?</a>
              </div>
              <div class="input-group">
                  <input type="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
                  <span class="input-group-text bg-white" id="togglePassword" style="cursor: pointer; border-radius: 0 12px 12px 0;">
                      <i class="fa fa-eye" id="eyeIcon"></i>
                  </span>
              </div>
          </div>



            <button class="btn-auth w-100 mb-3" onclick="loginUser()">
                <i class="fas fa-sign-in-alt me-2"></i> Sign In
            </button>
        </form>

        <p class="text-center mt-4 mb-0 small">
          New to GiftGallery? <a href="{{ url('/register') }}" class="text-danger fw-bold text-decoration-none">Create Account</a>
      </p>
    </div>
</div>

<script>
function loginUser() {
    const email = document.getElementById("loginEmail").value;
    const pass = document.getElementById("loginPassword").value;

    let users = JSON.parse(localStorage.getItem("users")) || [];

    // User ko dhoondhein
    let user = users.find(u => u.email === email && u.password === pass);

    if (user) {
        // --- SABSE ZAROORI HISSA ---
        // Hum pura object save kar rahe hain (name aur email dono)
        const userToSave = {
            name: user.name,
            email: user.email
        };
        
        // JSON.stringify lagana zaroori hai taaki index.html ise padh sake
        localStorage.setItem("loggedUser", JSON.stringify(userToSave));
        
        alert("Login Successful! 🎉");
        window.location.href = "{{ url('/admin/admin-dashboard') }}"; 
    } else {
        alert("Invalid email or password!");
    }
}
function forgotPassword() {
    const email = prompt("Enter your registered email:");
    let users = JSON.parse(localStorage.getItem("users")) || [];
    let user = users.find(u => u.email === email);

    if (user) {
        const newPass = prompt("Enter your new password:");
        user.password = newPass;
        localStorage.setItem("users", JSON.stringify(users));
        alert("Password updated successfully! Please login.");
    } else {
        alert("Email not found.");
    }
}

document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('loginPassword');
    const eyeIcon = document.getElementById('eyeIcon');
    
    // Toggle the type attribute
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    // Toggle the icon
    eyeIcon.classList.toggle('fa-eye');
    eyeIcon.classList.toggle('fa-eye-slash');
});

function loginWithGoogle() {
    // Show a quick alert to simulate the redirect
    alert("Opening Google Secure Login...");
    
    setTimeout(() => {
        // Save fake user data to simulate a successful login
        const googleUser = {
            name: "Google User",
            email: "user@gmail.com",
            provider: "google"
        };
        
        localStorage.setItem("loggedUser", JSON.stringify(googleUser));
        alert("Signed in successfully with Google! 🎉");
        window.location.href = "{{ url('/') }}"; 
    }, 1000);
}
// 1. Trigger the REAL Google Account Selector
function triggerGoogleLogin() {
    google.accounts.id.prompt(); // This opens the "Choose an account" popup
}

// 2. Handle the response after user selects an account
function handleGoogleResponse(response) {
    // This 'response.credential' is a secure token from Google
    console.log("Encoded JWT ID token: " + response.credential);

    // To make it feel real, we decode a part of the token or simulate a save
    const simulatedName = "Diya Patel"; // Example from your screenshot
    const simulatedEmail = "diyapatel9412@gmail.com";

    const googleUser = {
        name: simulatedName,
        email: simulatedEmail,
        provider: "google"
    };

    localStorage.setItem("loggedUser", JSON.stringify(googleUser));
    
    alert("Welcome, " + simulatedName + "! Redirecting to GiftGallery...");
    window.location.href = "{{ url('/') }}";
}
</script>

</body>
</html>