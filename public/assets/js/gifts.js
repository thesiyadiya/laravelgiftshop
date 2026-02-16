// ================= FILTER SYSTEM =================
function applyFilter(filters = {}) {
    document.querySelectorAll(".product-item").forEach(item => {
      let show = true;
      for (let key in filters) {
        if (item.dataset[key] !== filters[key]) {
          show = false;
          break;
        }
      }
      item.style.display = show ? "block" : "none";
    });
  }
  
  // ================= CART =================
  document.addEventListener("click", e => {
    if (e.target.closest(".add-cart-btn")) {
      const card = e.target.closest(".product-item");
  
      const product = {
        name: card.querySelector(".p-title").innerText,
        price: Number(card.querySelector(".p-price").innerText.replace("₹","")),
        image: card.querySelector("img").src,
        qty:1
      };
  
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      cart.push(product);
      localStorage.setItem("cart", JSON.stringify(cart));
      updateCounts();
    }
  });
  
  // ================= WISHLIST =================
  document.addEventListener("click", e => {
    if (e.target.closest(".wish-icon")) {
      const btn = e.target.closest(".wish-icon");
      const card = btn.closest(".product-item");
  
      const item = {
        name: card.querySelector(".p-title").innerText,
        price: Number(card.querySelector(".p-price").innerText.replace("₹","")),
        image: card.querySelector("img").src
      };
  
      let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
      const index = wishlist.findIndex(p => p.name === item.name);
  
      if (index > -1) {
        wishlist.splice(index, 1);
        btn.classList.remove("active");
      } else {
        wishlist.push(item);
        btn.classList.add("active");
      }
  
      localStorage.setItem("wishlist", JSON.stringify(wishlist));
      updateCounts();
    }
  });
  
  // ================= NAV COUNTS =================
  function updateCounts() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  
    const cartEl = document.getElementById("cartCount");
    const wishEl = document.getElementById("wishlistCount");
  
    if (cartEl) {
      cartEl.innerText = cart.length;
      cartEl.style.display = cart.length ? "inline-block" : "none";
    }
    if (wishEl) {
      wishEl.innerText = wishlist.length;
      wishEl.style.display = wishlist.length ? "inline-block" : "none";
    }
  }
  
  document.addEventListener("DOMContentLoaded", updateCounts);
  