/* =====================================================
   GLOBAL CART & WISHLIST (SINGLE SOURCE OF TRUTH)
===================================================== */

let cart = JSON.parse(localStorage.getItem("cart")) || [];
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

/* =====================================================
   NAVBAR COUNT UPDATE (SAFE FOR ALL PAGES)
===================================================== */
function updateNavbarCounts() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  const cartCountEl = document.getElementById("cartCount");
  const wishlistCountEl = document.getElementById("wishlistCount");

  // total cart quantity
  let cartQty = 0;
  cart.forEach(item => {
    cartQty += Number(item.qty || 1);
  });

  // 🛒 CART
  if (cartCountEl) {
    if (cartQty > 0) {
      cartCountEl.innerText = cartQty;
      cartCountEl.style.display = "inline-block";
    } else {
      cartCountEl.innerText = "";
      cartCountEl.style.display = "none";
    }
  }

  // ❤️ WISHLIST
  if (wishlistCountEl) {
    if (wishlist.length > 0) {
      wishlistCountEl.innerText = wishlist.length;
      wishlistCountEl.style.display = "inline-block";
    } else {
      wishlistCountEl.innerText = "";
      wishlistCountEl.style.display = "none";
    }
  }
}


/* =====================================================
   WISHLIST TOGGLE (PRODUCT PAGES)
===================================================== */
function toggleWishlist(btn) {
  const item = {
    name: btn.dataset.name,
    price: Number(btn.dataset.price),
    image: btn.dataset.image
  };

  const index = wishlist.findIndex(p => p.name === item.name);

  if (index === -1) {
    wishlist.push(item);
    btn.innerHTML = "❤️";
  } else {
    wishlist.splice(index, 1);
    btn.innerHTML = "♡";
  }

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateNavbarCounts();
}

/* =====================================================
   ADD NORMAL PRODUCT TO CART (GIFTS / HAMPERS)
===================================================== */
function addToCart(btn) {
  const product = {
    name: btn.dataset.name,
    price: Number(btn.dataset.price),
    image: btn.dataset.image,
    qty: 1
  };

  const existing = cart.find(p => p.name === product.name);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push(product);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();
}


/* =====================================================
   CART PAGE RENDER (cart.html)
===================================================== */
function renderCart() {
  const container = document.getElementById("cartItems");
  if (!container) return;

  container.innerHTML = "";

  if (cart.length === 0) {
    container.innerHTML = "<p class='text-muted'>Your cart is empty 😔</p>";
    updateCartSummary();
    return;
  }

  cart.forEach((item, index) => {
    const price = Number(item.price) || 0;
    const qty = Number(item.qty) || 1;

    container.innerHTML += `
      <div class="cart-card mb-3 d-flex gap-3">
        <img src="${item.image}" width="80">
        <div>
          <strong>${item.name}</strong>
          <p>₹${price} × ${qty}</p>
          <button onclick="changeQty(${index},1)">+</button>
          <button onclick="changeQty(${index},-1)">−</button>
          <span onclick="removeCartItem(${index})">Remove</span>
        </div>
      </div>
    `;
  });

  updateCartSummary();
}


function changeQty(index, diff) {
  cart[index].qty += diff;
  if (cart[index].qty <= 0) cart.splice(index, 1);

  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
  updateNavbarCounts();
}


function removeCartItem(index) {
  cart.splice(index, 1);
  saveCart();
}

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
  updateNavbarCounts();
}

function clearCart() {
  if (!confirm("Clear cart?")) return;
  cart = [];
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
  updateNavbarCounts();
}

/* =====================================================
   CART SUMMARY (₹NaN FIXED)
===================================================== */
function updateCartSummary() {
  let subtotal = 0;

  cart.forEach(item => {
    subtotal += (Number(item.price) || 0) * (Number(item.qty) || 1);
  });

  document.getElementById("subtotal").innerText = "₹" + subtotal;
  document.getElementById("total").innerText = "₹" + subtotal;
}



/* =====================================================
   GIFT CARD STATE (IMPORTANT)
===================================================== */
let selectedGiftCard = {
  title: "",
  message: "",
  from: "",
  image: "",
  occasion: "Birthday",
  amount: 500,
  color: "#d14c7b",
  font: "inherit"
};

/* =====================================================
   APPLY SELECTED SAMPLE CARD
===================================================== */
function selectSample(img, title, message) {
  const bg = document.getElementById("cardBg");
  if (bg) {
    bg.style.backgroundImage = `url('${img}')`;
    bg.style.backgroundSize = "cover";
    bg.style.backgroundPosition = "center";
  }

  document.getElementById("cardTitle").innerText = title;
  document.getElementById("cardMessage").innerText = message;

  selectedGiftCard.image = img;
  selectedGiftCard.title = title;
  selectedGiftCard.message = message;
}

/* =====================================================
   TEXT UPDATE (GIFT CARD)
===================================================== */
function updateText(type, value) {
  if (type === "title") {
    document.getElementById("cardTitle").innerText = value;
    selectedGiftCard.title = value;
  }

  if (type === "msg") {
    document.getElementById("cardMessage").innerText = value;
    selectedGiftCard.message = value;
  }

  if (type === "from") {
    document.getElementById("cardFrom").innerText = value ? "— " + value : "";
    selectedGiftCard.from = value;
  }
}

/* =====================================================
   COLOR + FONT
===================================================== */
function setTextColor(color) {
  document.querySelectorAll(".card-text").forEach(el => {
    el.style.color = color;
  });

  selectedGiftCard.color = color;

  const dot = document.getElementById("summaryColorDot");
  const name = document.getElementById("summaryColorCode");

  if (dot) dot.style.background = color;
  if (name) name.innerText = getColorName(color);
}

function changeFont(font) {
  document.getElementById("giftCard").style.fontFamily = font;
  selectedGiftCard.font = font;
}

/* =====================================================
   COLOR NAME DETECTION (FIXED)
===================================================== */
function getColorName(hex) {
  hex = hex.toLowerCase();

  if (hex === "#ffffff") return "White";
  if (hex === "#000000" || hex === "#222222") return "Black";
  if (hex.includes("d14c7b") || hex.includes("ff69b4")) return "Pink";
  if (hex.includes("e74c3c")) return "Red";
  if (hex.includes("4a90e2")) return "Blue";

  return "Custom";
}

/* =====================================================
   ADD GIFT CARD TO CART (🔥 MAIN FIX)
===================================================== */
function addSelectedGiftCard() {
  if (!selectedGiftCard.image || !selectedGiftCard.title) {
    alert("Please select a gift card design");
    return;
  }

  cart.push({
    name: selectedGiftCard.title + " Gift Card",
    price: selectedGiftCard.amount,
    image: selectedGiftCard.image,
    qty: 1,
    meta: { ...selectedGiftCard }
  });

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();

  alert("🎁 Gift Card added to cart");
}

/* =====================================================
   PAGE LOAD INIT (ONE TIME ONLY)
===================================================== */
document.addEventListener("DOMContentLoaded", () => {
  updateNavbarCounts();
  renderCart();

  // default pink color
  setTextColor("#d14c7b");
});




/* =====================================================
   CUSTOM HAMPER BUILDER (CLEAN & FINAL)
===================================================== */

let customHamper = {
  title: "",
  box: { name: "", price: 0 },
  items: [],
  addons: [],
  total: 0
};

function openHamperBuilder(title) {
  customHamper = {
    title,
    box: { name: "", price: 0 },
    items: [],
    addons: [],
    total: 0
  };

  document.querySelectorAll("#hamperModal input[type=checkbox]").forEach(cb => {
    cb.checked = false;
  });

  const boxSelect = document.getElementById("hamperBox");
  if (boxSelect) boxSelect.selectedIndex = 0;

  updateHamperTotal();
}

function updateHamperTotal() {
  let total = 0;
  let items = [];

  const boxSelect = document.getElementById("hamperBox");
  if (boxSelect) {
    total += Number(boxSelect.value || 0);
    items.push(boxSelect.options[boxSelect.selectedIndex].text);
    customHamper.box = {
      name: boxSelect.options[boxSelect.selectedIndex].text,
      price: Number(boxSelect.value || 0)
    };
  }

  document
    .querySelectorAll("#hamperModal input[type=checkbox]:checked")
    .forEach(cb => {
      total += Number(cb.value);
      items.push(cb.dataset.name || cb.parentElement.innerText.trim());
    });

  customHamper.items = items;
  customHamper.total = total;

  document.getElementById("hamperTotal").innerText = total;
  document.getElementById("itemCount").innerText = items.length;
}

function addHamperToCart() {
  if (customHamper.items.length < 3) {
    alert("Please select at least 3 items");
    return;
  }

  cart.push({
    name: customHamper.title || "Custom Hamper",
    price: customHamper.total,
    qty: 1,
    type: "custom_hamper",
    details: customHamper
  });

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();

  alert("🎁 Custom Hamper added to cart");
}

/* =====================================================
   GIFT FINDER DATA (SAMPLE – REAL PROJECT READY)
===================================================== */

const giftFinderData = [
  {
    id: 1,
    name: "Chocolate & Rose Box",
    occasion: "Birthday",
    type: "Gift",
    budget: "1000-2000",
    price: 1499,
    image: "assets/images/gift1.jpg"
  },
  {
    id: 2,
    name: "Luxury Perfume Hamper",
    occasion: "Anniversary",
    type: "Hamper",
    budget: "2000+",
    price: 2599,
    image: "assets/images/hamper1.jpg"
  },
  {
    id: 3,
    name: "Celebration Mug",
    occasion: "Congratulations",
    type: "Gift",
    budget: "0-1000",
    price: 499,
    image: "assets/images/mug1.jpg"
  },
  {
    id: 4,
    name: "Digital Gift Card",
    occasion: "Any",
    type: "Gift Card",
    budget: "Any",
    price: 2000,
    image: "assets/images/giftcard1.jpg"
  }
];

/* =====================================================
   FIND GIFTS (FILTER LOGIC)
===================================================== */

function findGifts() {
  const occasion = document.getElementById("occasion").value;
  const budget = document.getElementById("budget").value;
  const type = document.getElementById("giftType").value;
  const sort = document.getElementById("sortPrice")?.value || "";

  let results = giftFinderData.filter(item => {
    return (
      (occasion === "Any" || item.occasion === occasion || item.occasion === "Any") &&
      (budget === "Any" || item.budget === budget || item.budget === "Any") &&
      (type === "Any" || item.type === type)
    );
  });

  if (sort === "low") results.sort((a, b) => a.price - b.price);
  if (sort === "high") results.sort((a, b) => b.price - a.price);

  renderFinderResults(results);
}

/* =====================================================
   RENDER GIFT FINDER RESULTS
===================================================== */

function renderFinderResults(products) {
  const grid = document.getElementById("resultProducts");
  if (!grid) return;

  grid.innerHTML = "";

  if (products.length === 0) {
    grid.innerHTML = `<p class="text-center text-muted">No gifts found 😔</p>`;
    return;
  }

  products.forEach(item => {
    grid.innerHTML += `
      <div class="col-md-4 mb-4">
        <div class="product-card">
          <img src="${item.image}" alt="${item.name}">
          <h6>${item.name}</h6>
          <p class="price">₹${item.price}</p>
          <small>${item.type} • ${item.occasion}</small>

          <button class="btn btn-warning btn-sm mt-2"
            onclick="addFinderItemToCart(${item.id})">
            🛒 Add to Cart
          </button>
        </div>
      </div>
    `;
  });
}

/* =====================================================
   ADD FINDER ITEM TO CART
===================================================== */

function addFinderItemToCart(id) {
  const item = giftFinderData.find(p => p.id === id);
  if (!item) return;

  const existing = cart.find(p => p.name === item.name);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({
      name: item.name,
      price: item.price,
      image: item.image,
      qty: 1
    });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();

  alert("🛒 Added to cart");
}

/* =====================================================
   PAGE INIT (SAFE)
===================================================== */

document.addEventListener("DOMContentLoaded", () => {
  updateNavbarCounts();
});
function updateAmount(value) {
  selectedGiftCard.amount = Number(value);

  const summaryAmount = document.getElementById("summaryAmount");
  if (summaryAmount) {
    summaryAmount.innerText = "₹" + value;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  updateNavbarCounts();
  renderCart();

  // ✅ Default Birthday Card apply
  selectSample(
    "assets/images/Happy Birthday.jpg",
    "Happy Birthday 🎂",
    "Wishing you a day filled with love & joy 💖"
  );

  setTextColor("#d14c7b");
});

function loadCart() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let cartItems = document.getElementById("cartItems");

  if (!cartItems) return;

  cartItems.innerHTML = "";
  let subtotal = 0;

  cart.forEach((item, index) => {
    let price = Number(item.price) || 0;
    let qty = Number(item.qty) || 1;

    subtotal += price * qty;

    cartItems.innerHTML += `
      <div class="cart-item d-flex align-items-center gap-3 mb-3 p-3 border rounded">
        
        <img src="${item.image}" width="90" class="rounded">

        <div class="flex-grow-1">
          <h6 class="mb-1">${item.name}</h6>
          <strong>₹${price}</strong>

          <div class="quantity-box mt-2">
            <button class="qty-btn" onclick="decreaseQty(${index})">−</button>
            <span class="qty-number">${qty}</span>
            <button class="qty-btn" onclick="increaseQty(${index})">+</button>
          </div>
        </div>

      </div>
    `;
  });

  document.getElementById("subtotal").innerText = `₹${subtotal}`;
  document.getElementById("total").innerText = `₹${subtotal}`;
}



function increaseQty(index) {
  let cart = JSON.parse(localStorage.getItem("cart"));
  cart[index].qty = (cart[index].qty || 1) + 1;
  localStorage.setItem("cart", JSON.stringify(cart));
  loadCart();
}

function decreaseQty(index) {
  let cart = JSON.parse(localStorage.getItem("cart"));
  if (cart[index].qty > 1) {
    cart[index].qty--;
    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
  }
}



function addToCart(item) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  let existing = cart.find(p => p.id === item.id && p.type === item.type);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({
      ...item,
      qty: 1   // 🔴 VERY IMPORTANT
    });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
}
function addToCart(source) {
  let product;

  // CASE 1: button se aaya (dataset)
  if (source.dataset) {
    product = {
      name: source.dataset.name,
      price: Number(source.dataset.price),
      image: source.dataset.image,
      qty: 1
    };
  }
  // CASE 2: object se aaya (gift card / finder / hamper)
  else {
    product = {
      name: source.name,
      price: Number(source.price),
      image: source.image || "",
      qty: source.qty || 1
    };
  }

  if (!product.name || !product.price) {
    alert("❌ Product data missing");
    return;
  }

  const existing = cart.find(p => p.name === product.name);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push(product);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateNavbarCounts();
}


/* ===================== GLOBAL ===================== */
let selectedItems = [];
let hamperTotal = 0;

/* ===================== OPEN MODAL ===================== */
function openHamperBuilder(title) {
  document.querySelector("#hamperModal .modal-title").innerText = title;
  resetHamper();
  let modal = new bootstrap.Modal(document.getElementById("hamperModal"));
  modal.show();
}

/* ===================== RESET ===================== */
function resetHamper() {
  selectedItems = [];
  hamperTotal = parseInt(document.getElementById("hamperBox").value);

  document.getElementById("itemCount").innerText = 0;
  document.getElementById("hamperTotal").innerText = hamperTotal;

  document.getElementById("hamperProducts").innerHTML =
    "<p class='text-muted'>Select a category to see products</p>";

  renderSelectedItems(); // ✅ ADD THIS
}


/* ===================== CATEGORY PRODUCTS ===================== */
function loadHamperProducts(type) {
  let products = {
    chocolate: [
      { name: "Dark Chocolate", price: 199 },
      { name: "Milk Chocolate", price: 179 },
      { name: "Assorted Chocolates", price: 249 }
    ],
    teddy: [
      { name: "Small Teddy", price: 299 },
      { name: "Love Teddy", price: 399 }
    ],
    accessories: [
      { name: "Keychain", price: 149 },
      { name: "Wallet", price: 499 }
    ],
    personalized: [
      { name: "Photo Frame", price: 399 },
      { name: "Custom Mug", price: 299 }
    ]
  };

  let html = "";
  products[type].forEach((p) => {
    html += `
      <div class="col-md-4 mb-3">
        <div class="border rounded p-2 text-center">
          <h6>${p.name}</h6>
          <p>₹${p.price}</p>
          <button class="btn btn-sm btn-danger"
            onclick="addHamperItem('${p.name}', ${p.price})">
            Add
          </button>
        </div>
      </div>
    `;
  });

  document.getElementById("hamperProducts").innerHTML = html;
}

/* ===================== ADD ITEM ===================== */
function addHamperItem(name, price) {
  selectedItems.push({ name, price });
  hamperTotal += price;

  document.getElementById("itemCount").innerText = selectedItems.length;
  document.getElementById("hamperTotal").innerText = hamperTotal;

  renderSelectedItems(); // ✅ ADD THIS
}


/* ===================== BOX CHANGE ===================== */
function updateHamperTotal() {
  hamperTotal = parseInt(document.getElementById("hamperBox").value);

  selectedItems.forEach(item => hamperTotal += item.price);
  document.getElementById("hamperTotal").innerText = hamperTotal;
}

/* ===================== ADDONS ===================== */
function toggleAddon(el) {
  let price = parseInt(el.value);
  if (el.checked) hamperTotal += price;
  else hamperTotal -= price;

  document.getElementById("hamperTotal").innerText = hamperTotal;
}

/* ===================== CART ===================== */
function addHamperToCart() {
  if (selectedItems.length === 0) {
    alert("Please add at least one item!");
    return;
  }

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  cart.push({
    id: Date.now(),
    name: "Custom Hamper",
    items: selectedItems,
    price: hamperTotal
  });

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  alert("🎁 Hamper added to cart!");
}

/* ===================== WISHLIST ===================== */
function saveHamperToWishlist() {
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  wishlist.push({
    id: Date.now(),
    name: "Custom Hamper",
    items: selectedItems,
    price: hamperTotal
  });

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
  alert("❤️ Hamper saved to wishlist!");
}

/* ===================== COUNTS ===================== */
function updateCartCount() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  document.getElementById("cartCount").innerText = cart.length;
}

function updateWishlistCount() {
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  document.getElementById("wishlistCount").innerText = wishlist.length;
}

/* ===================== FILTERS ===================== */
function filterProducts(category) {
  document.querySelectorAll(".product-item").forEach(item => {
    item.style.display =
      item.dataset.category === category ? "block" : "none";
  });
}

function showAllProducts() {
  document.querySelectorAll(".product-item").forEach(item => {
    item.style.display = "block";
  });
}

function toggleSub(el) {
  el.nextElementSibling.classList.toggle("show");
}

/* ===================== LOAD COUNTS ===================== */
updateCartCount();
updateWishlistCount();
/* ===================== RENDER SELECTED ITEMS ===================== */
function renderSelectedItems() {
  let list = document.getElementById("selectedItemsList");

  if (selectedItems.length === 0) {
    list.innerHTML =
      `<li class="list-group-item text-muted">No items selected</li>`;
    return;
  }

  let html = "";
  selectedItems.forEach((item, index) => {
    html += `
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>${item.name} – ₹${item.price}</span>
        <button class="btn btn-sm btn-outline-danger"
          onclick="removeHamperItem(${index})">
          ✕
        </button>
      </li>
    `;
  });

  list.innerHTML = html;
}





function moveToCart(index) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  const item = wishlist[index];
  if (!item) return;

  const existing = cart.find(p => p.name === item.name);

  if (existing) {
    existing.qty = (existing.qty || 1) + 1;
  } else {
    cart.push({
      ...item,
      qty: 1
    });
  }

  wishlist.splice(index, 1);

  localStorage.setItem("cart", JSON.stringify(cart));
  localStorage.setItem("wishlist", JSON.stringify(wishlist));

  // 🔥 INSTANT UI UPDATE (NO REFRESH)
  updateNavbarCounts();

  if (typeof renderWishlist === "function") {
    renderWishlist();
  }

  if (typeof renderCart === "function") {
    renderCart();
  }
}



/*wishlist*/



const grid = document.getElementById("wishlistGrid");

function renderWishlist() {
  grid.innerHTML = "";

  if (wishlist.length === 0) {
    grid.innerHTML = `
      <div class="col-12">
        <div class="empty-box">
          <h4>Your wishlist is empty 💔</h4>
          <p class="text-muted">Save gifts & hampers you love</p>
          <a href="gifts.html" class="btn btn-dark mt-3">Browse Gifts</a>
        </div>
      </div>`;
    return;
  }

  wishlist.forEach((item, index) => {
    let image = item.image || "assets/images/placeholder.jpg";
    let price = item.price || 0;

    grid.innerHTML += `
      <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <div class="wishlist-card">

          <img src="${image}">

          <div class="wishlist-body">
            <h6>${item.name || "Custom Hamper"}</h6>

            ${item.items ? `
            <div class="wishlist-items">
              <ul>
                ${item.items.slice(0,3).map(i => `<li>${i.name}</li>`).join("")}
                ${item.items.length > 3 ? `<li class="more-items">+${item.items.length-3} more</li>` : ""}
              </ul>
            </div>` : ""}

            <div class="wishlist-price">₹${price}</div>

            <div class="wishlist-actions">
<button class="soft-cart" onclick="moveToCart(${index})">Move to Cart</button>
<button class="soft-remove" onclick="removeItem(${index})">×</button>
</div>


          </div>

        </div>
      </div>
    `;
  });
}

function moveToCart(index) {
  cart.push(wishlist[index]);
  localStorage.setItem("cart", JSON.stringify(cart));

  wishlist.splice(index, 1);
  localStorage.setItem("wishlist", JSON.stringify(wishlist));

  renderWishlist();
}

function removeItem(index) {
  wishlist.splice(index, 1);
  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  renderWishlist();
}

renderWishlist();
document.addEventListener("DOMContentLoaded", () => {
  updateNavbarCounts();
});



document.addEventListener("DOMContentLoaded", () => {
  updateNavbarCounts();

  if (typeof renderCart === "function") {
    renderCart();
  }

  if (typeof renderWishlist === "function") {
    renderWishlist();
  }
});

