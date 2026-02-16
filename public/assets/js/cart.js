function renderCart() {
  const box = document.getElementById("cartItems");
  const subtotalEl = document.getElementById("subtotal");
  const totalEl = document.getElementById("total");
  const clearBtn = document.getElementById("clearCartBtn");
  
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  if (!box || !subtotalEl || !totalEl) return;

  box.innerHTML = "";
  let subtotal = 0;

  if (cart.length === 0) {
    // 1. Hide the "Clear Cart" button if empty
    if (clearBtn) clearBtn.style.display = "none";

    // 2. Show Professional Empty State
    box.innerHTML = `
      <div class="text-center py-5 border rounded bg-white shadow-sm">
        <i class="bi bi-cart-x text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
        <h3 class="mt-3 fw-bold">Your cart is empty 🛒</h3>
        <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
        <a href="gifts.html" class="btn btn-warning rounded-pill px-4 mt-2">Start Shopping</a>
      </div>`;
    
    subtotalEl.innerText = "₹0";
    totalEl.innerText = "₹0";
    return;
  }

  // Show the button if items exist
  if (clearBtn) clearBtn.style.display = "block";

  cart.forEach((item, i) => {
    subtotal += item.price * item.qty;

    box.innerHTML += `
      <div class="cart-row d-flex align-items-center mb-3 p-3 bg-white border rounded shadow-sm">
        <img src="${item.image}" alt="${item.name}" style="width: 80px; height: 80px; object-fit: cover;" class="rounded me-3">
        <div class="flex-grow-1">
          <h6 class="mb-0 fw-bold">${item.name}</h6>
          <small class="text-muted">Price: ₹${item.price}</small>
          <div class="mt-2">
            <button class="btn btn-sm btn-light border" onclick="changeQty(${i},-1)">−</button>
            <span class="mx-2">${item.qty}</span>
            <button class="btn btn-sm btn-light border" onclick="changeQty(${i},1)">+</button>
          </div>
        </div>
        <div class="text-end">
          <span class="fw-bold">₹${item.price * item.qty}</span>
        </div>
      </div>`;
  });

  subtotalEl.innerText = "₹" + subtotal;
  totalEl.innerText = "₹" + subtotal;
}

// Function to clear the entire cart
function clearCart() {
  if (confirm("Are you sure you want to remove all items from your cart?")) {
    localStorage.removeItem("cart");
    
    // Update navbar count if your updateCounts() function exists
    if (typeof updateCounts === "function") updateCounts();
    
    renderCart(); // Refresh the UI immediately
  }
}

function changeQty(i, d) {
  cart[i].qty += d;
  if (cart[i].qty <= 0) cart.splice(i, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  renderCart();
}

function clearCart() {
  cart = [];
  localStorage.setItem("cart", "[]");
  updateCartCount();
  renderCart();
}
function goToCheckout() {
  const cart = getCart();

  if (cart.length === 0) {
    alert("Your cart is empty 🛒");
    return;
  }

  window.location.href = "checkout.html";
}

document.addEventListener("DOMContentLoaded", renderCart);
