function renderWishlist() {
  const box = document.getElementById("wishlistGrid");
  const clearBtn = document.getElementById("clearWishlistBtn");
  if (!box) return;

  // Retrieve latest data from localStorage
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  box.innerHTML = "";

  if (wishlist.length === 0) {
    // 1. Hide the "Clear Wishlist" button if the list is already empty
    if (clearBtn) clearBtn.style.display = "none";

    // 2. Show the attractive Empty State message
    box.innerHTML = `
      <div class="col-12 text-center py-5">
        <div class="empty-state">
          <i class="bi bi-heart text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
          <h3 class="mt-3 fw-bold">Your wishlist is empty ❤️</h3>
          <p class="text-muted">Explore our collection and save items you love!</p>
          <a href="gifts.html" class="btn btn-danger rounded-pill px-4 mt-2">Go Shopping</a>
        </div>
      </div>`;
    return;
  }

  // If items exist, show the Clear button and render the products
  if (clearBtn) clearBtn.style.display = "block";

  wishlist.forEach((item, i) => {
    box.innerHTML += `
      <div class="col-md-3 mb-3">
        <div class="product-card p-3 shadow-sm border rounded">
          <img src="${item.image}" class="img-fluid rounded mb-2" style="height:200px; width:100%; object-fit:cover;">
          <h6 class="fw-bold text-truncate">${item.name}</h6>
          <p class="text-danger fw-bold">₹${item.price}</p>
          <div class="d-grid gap-2">
            <button onclick="moveWishlistToCart(${i})" class="btn btn-warning btn-sm">
              🛒 Move to Cart
            </button>
            <button onclick="removeFromWishlist(${i})" class="btn btn-link btn-sm text-muted">Remove</button>
          </div>
        </div>
      </div>`;
  });
}

// Function to Clear Everything
function clearWishlist() {
  if (confirm("Are you sure you want to remove all items from your wishlist?")) {
    localStorage.removeItem("wishlist"); // Clear storage
    
    // Update navbar count if function exists
    if (typeof updateWishlistCount === "function") updateWishlistCount();
    
    renderWishlist(); // Refresh UI to show "Empty" message
  }
}

// Function to remove a single item
function removeFromWishlist(index) {
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  wishlist.splice(index, 1);
  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  
  if (typeof updateWishlistCount === "function") updateWishlistCount();
  renderWishlist();
}

document.addEventListener("DOMContentLoaded", renderWishlist);

function moveWishlistToCart(i) {
  const item = wishlist[i];
  if (!item) return;

  const found = cart.find(p => p.name === item.name);
  if (found) found.qty++;
  else cart.push({ ...item, qty: 1 });

  wishlist.splice(i, 1);

  localStorage.setItem("cart", JSON.stringify(cart));
  localStorage.setItem("wishlist", JSON.stringify(wishlist));

  updateCartCount();
  updateWishlistCount();
  renderWishlist();
}

document.addEventListener("DOMContentLoaded", renderWishlist);
