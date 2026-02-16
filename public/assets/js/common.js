

document.addEventListener("DOMContentLoaded", () => {
  const currentPage =
    window.location.pathname.split("/").pop() || "index.html";

  document.querySelectorAll(".nav-links a").forEach(link => {
    const linkPage = link.getAttribute("href");

    link.classList.remove("active");

    if (linkPage === currentPage) {
      link.classList.add("active");
    }
  });
});


// ================= SAFE STORAGE HELPERS =================
function getCart() {
  try {
    return JSON.parse(localStorage.getItem("cart")) || [];
  } catch {
    return [];
  }
}

function getWishlist() {
  try {
    return JSON.parse(localStorage.getItem("wishlist")) || [];
  } catch {
    return [];
  }
}

// ================= GLOBAL STATE =================
let cart = getCart();
let wishlist = getWishlist();

// ================= ADD TO CART =================
function addToCart(btn) {
  if (!btn) return;

  const name = btn.dataset.name;
  const price = Number(btn.dataset.price);
  const image = btn.dataset.image || "";

  if (!name || !price) {
    alert("Product data missing");
    return;
  }

  const found = cart.find(p => p.name === name);
  if (found) found.qty++;
  else cart.push({ name, price, image, qty: 1 });

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  alert("Added to cart ✅");
}

// ================= WISHLIST =================
function toggleWishlist(btn) {
  if (!btn) return;

  const name = btn.dataset.name;
  const price = Number(btn.dataset.price);
  const image = btn.dataset.image || "";

  const index = wishlist.findIndex(p => p.name === name);
  if (index > -1) wishlist.splice(index, 1);
  else wishlist.push({ name, price, image });

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
}

// ================= NAV COUNTS =================
function updateNavbarCounts() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  const cartCountEl = document.getElementById("cartCount");
  const wishlistCountEl = document.getElementById("wishlistCount");

  if (cartCountEl) {
    if (cart.length > 0) {
      cartCountEl.innerText = cart.length;
      cartCountEl.style.display = "inline-block";
    } else {
      cartCountEl.style.display = "none";
    }
  }

  if (wishlistCountEl) {
    if (wishlist.length > 0) {
      wishlistCountEl.innerText = wishlist.length;
      wishlistCountEl.style.display = "inline-block";
    } else {
      wishlistCountEl.style.display = "none";
    }
  }
}

document.addEventListener("DOMContentLoaded", updateNavbarCounts);

function updateCartCount() {
  const el = document.getElementById("cartCount");
  if (!el) return;

  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const count = cart.reduce((sum, i) => sum + (i.qty || 1), 0);

  if (count > 0) {
    el.innerText = count;
    el.style.display = "inline-block";
  } else {
    el.innerText = "";
    el.style.display = "none";
  }
}

function updateWishlistCount() {
  const el = document.getElementById("wishlistCount");
  if (!el) return;

  const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  if (wishlist.length > 0) {
    el.innerText = wishlist.length;
    el.style.display = "inline-block";
  } else {
    el.innerText = "";
    el.style.display = "none";
  }
}


document.addEventListener("DOMContentLoaded", () => {
  updateWishlistCount();
  updateCartCount();
});
