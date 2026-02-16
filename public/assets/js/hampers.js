let selectedItems = [];
let hamperTotal = 0;

/* =========================
   MODAL OPEN
========================= */
function openHamperBuilder(title) {
  document.querySelector("#hamperModal .modal-title").innerText = title;

  selectedItems = [];

  const boxSelect = document.getElementById("hamperBox");
  const price = Number(boxSelect.value);
  const name = boxSelect.options[boxSelect.selectedIndex].text.split("–")[0].trim();


  selectedItems.push({
    name,
    price,
    type: "box"
  });

  recalcHamper();

  let modal = new bootstrap.Modal(document.getElementById("hamperModal"));
  modal.show();
}


/* =========================
   LOAD PRODUCTS
========================= */
function loadHamperProducts(type) {
  const products = {
    chocolate: [
      { name: "Dark Chocolate", price: 199 },
      { name: "Milk Chocolate", price: 179 }
    ],
    teddy: [
      { name: "Small Teddy", price: 299 },
      { name: "Love Teddy", price: 399 }
    ],
    accessories: [
      { name: "Wallet", price: 499 },
      { name: "Keychain", price: 149 }
    ],
    personalized: [
      { name: "Photo Frame", price: 399 },
      { name: "Custom Mug", price: 299 }
    ]
  };

  let html = "";
  products[type].forEach(p => {
    html += `
      <div class="col-md-4 mb-3">
        <div class="border p-2 text-center rounded">
          <h6>${p.name}</h6>
          <p>₹${p.price}</p>
          <button class="btn btn-sm btn-danger"
            onclick="addHamperItem('${p.name}', ${p.price}, 'product')">
            Add
          </button>
        </div>
      </div>`;
  });

  document.getElementById("hamperProducts").innerHTML = html;
}

/* =========================
   ADD ITEM / ADDON
========================= */
function addHamperItem(name, price, type) {
  selectedItems.push({ name, price, type });
  recalcHamper();
}

/* =========================
   ADD-ON TOGGLE
========================= */
function toggleAddon(cb) {
  const name = cb.dataset.name;
  const price = Number(cb.value);

  if (cb.checked) {
    selectedItems.push({ name, price, type: "addon" });
  } else {
    selectedItems = selectedItems.filter(i => i.name !== name);
  }

  recalcHamper();
}

/* =========================
   RE-CALCULATE TOTAL
========================= */
function recalcHamper() {
  hamperTotal = selectedItems.reduce((t, i) => t + i.price, 0);

  document.getElementById("itemCount").innerText = selectedItems.length;
  document.getElementById("hamperTotal").innerText = hamperTotal;

  renderSelectedItems();
}

/* =========================
   RENDER SUMMARY
========================= */
function renderSelectedItems() {
  const list = document.getElementById("selectedItemsList");

  if (selectedItems.length === 0) {
    list.innerHTML = `<li class="list-group-item text-muted">No items selected</li>`;
    return;
  }

  list.innerHTML = selectedItems.map((item, i) => `
    <li class="list-group-item d-flex justify-content-between align-items-center">
      <span>
        ${item.type === "box" ? "<strong>" + item.name + "</strong>" : item.name}
      </span>
      <span>
        ₹${item.price}
        <span onclick="removeHamperItem(${i})" style="cursor:pointer;margin-left:10px">✕</span>
      </span>
    </li>
  `).join("");
}


/* =========================
   REMOVE ITEM
========================= */
function removeHamperItem(i) {
  selectedItems.splice(i, 1);
  recalcHamper();
}

/* =========================
   ADD TO CART
========================= */
function addHamperToCart() {
  if (selectedItems.length === 0) {
    alert("Please select items first");
    return;
  }

  cart.push({
    name: "Custom Hamper",
    price: hamperTotal,
    qty: 1,
    items: selectedItems
  });

  saveCart(cart);

  alert("🎁 Hamper added to cart");

  bootstrap.Modal.getInstance(
    document.getElementById("hamperModal")
  ).hide();
}


function changeHamperBox(select) {
  // remove old box
  selectedItems = selectedItems.filter(i => i.type !== "box");

  const price = Number(select.value);
  const name = select.options[select.selectedIndex].text;

  selectedItems.unshift({
    name,
    price,
    type: "box"
  });

  recalcHamper();
}


/* =========================
   STORAGE HELPERS
========================= */
function getWishlist() {
  return JSON.parse(localStorage.getItem("wishlist")) || [];
}

function saveWishlist(wishlist) {
  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
}

function getCart() {
  return JSON.parse(localStorage.getItem("cart")) || [];
}

function saveCart(cart) {
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
}

/* =========================
   NAVBAR COUNTS
========================= */
function updateWishlistCount() {
  const el = document.getElementById("wishlistCount");
  if (el) el.innerText = getWishlist().length;
}

function updateCartCount() {
  const cart = getCart();
  const count = cart.reduce((s, i) => s + (i.qty || 1), 0);
  const el = document.getElementById("cartCount");
  if (el) el.innerText = count;
}

/* =========================
   TOGGLE WISHLIST (❤️)
========================= */
function toggleWishlist(btn) {
  const name = btn.dataset.name;
  const price = Number(btn.dataset.price);
  const image = btn.dataset.image;

  let wishlist = getWishlist();
  const index = wishlist.findIndex(i => i.name === name);

  if (index > -1) {
    wishlist.splice(index, 1);
    btn.classList.remove("active");
  } else {
    wishlist.push({ name, price, image });
    btn.classList.add("active");
  }

  saveWishlist(wishlist);
}
/* =========================
   SAVE HAMPER TO WISHLIST ❤️
========================= */
function saveHamperToWishlist() {
  if (selectedItems.length === 0) {
    alert("Please select items first");
    return;
  }

  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  wishlist.push({
    name: "Custom Hamper",
    price: hamperTotal,
    image: "assets/images/hamper.png",
    items: selectedItems
  });

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();

  alert("❤️ Hamper added to wishlist");
}

/* =========================
   PAGE LOAD
========================= */
document.addEventListener("DOMContentLoaded", () => {
  updateWishlistCount();
  updateCartCount();
});
