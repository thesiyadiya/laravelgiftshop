let selectedGiftCard = {
  title: "",
  message: "",
  image: "",
  amount: 2000
};

/* =============================
   GLOBAL STATE
============================= */
let selectedCardImage = "";
let selectedOccasion = "Birthday";

/* =============================
   OCCASION CHANGE
============================= */
function changeOccasion(val) {

  document.getElementById("sampleCards").style.display = "none";
  document.getElementById("anniversaryCards").style.display = "none";
  document.getElementById("congratulationsCards").style.display = "none";

  let container;

  if (val === "Birthday") container = document.getElementById("sampleCards");
  if (val === "Anniversary") container = document.getElementById("anniversaryCards");
  if (val === "Congratulations") container = document.getElementById("congratulationsCards");

  container.style.display = "flex";
  document.getElementById("summaryOccasion").innerText = val;

  // 🔥 auto-select first card
  const firstCard = container.querySelector(".sample-wrap");
  if (firstCard) {
    firstCard.click();
  }
}





/* =============================
   CARD SELECT
============================= */
function selectGiftCard(title, message, image) {

  selectedGiftCard.title = title;
  selectedGiftCard.message = message;
  selectedGiftCard.image = image;

  // Design Your Gift Card update
  document.getElementById("cardTitle").innerText = title;
  document.getElementById("cardMessage").innerText = message;
  document.getElementById("cardPreviewImg").src = image;
}



/* =============================
   TEXT UPDATE
============================= */
function updateText(type, value) {
  if (type === "title")
    document.getElementById("cardTitle").innerText = value;

  if (type === "msg")
    document.getElementById("cardMessage").innerText = value;

  if (type === "from")
    document.getElementById("cardFrom").innerText = "— " + value;
}

/* =============================
   AMOUNT UPDATE
============================= */
function updateAmount(val) {
  selectedGiftCard.amount = Number(val); // 🔥 MISSING PART
  document.getElementById("summaryAmount").innerText = "₹" + val;
}

/* =============================
   ADD TO CART
============================= */
function addGiftCardToCart() {

  let cart = getCart();

  cart.push({
    name: selectedGiftCard.title,
    price: selectedGiftCard.amount,
    qty: 1,
    image: selectedGiftCard.image,
    message: selectedGiftCard.message,
    type: "gift-card"
  });

  saveCart(cart);
  alert("🎁 Gift Card added to cart");
}






function selectGiftCard(imgSrc) {
  selectedCardImage = imgSrc;

  // remove active from all cards
  document.querySelectorAll(".sample-wrap").forEach(card => {
    card.classList.remove("active");
  });

  // add active to clicked card
  event.currentTarget.classList.add("active");

  // apply image to preview
  const bg = document.getElementById("cardBg");
  bg.style.backgroundImage = `url('${imgSrc}')`;
  bg.style.backgroundSize = "cover";
  bg.style.backgroundPosition = "center";
}

function selectSample(img, title, msg, el) {

  // UI active state
  document.querySelectorAll(".sample-wrap")
    .forEach(card => card.classList.remove("active"));

  if (el) el.classList.add("active");

  // Preview text
  document.getElementById("cardTitle").innerText = title;
  document.getElementById("cardMessage").innerText = msg;

  // Preview image
  const bg = document.getElementById("cardBg");
  bg.style.backgroundImage = `url('${img}')`;
  bg.style.backgroundSize = "cover";
  bg.style.backgroundPosition = "center";

  // 🔥 SAVE STATE FOR CART
  selectedGiftCard.title = title;
  selectedGiftCard.message = msg;
  selectedGiftCard.image = img;
}




window.addEventListener("load", () => {
  document.getElementById("occasionSelect").value = "Birthday";
  changeOccasion("Birthday");
});


function printCard() {
  let printContent = document.getElementById("printArea").innerHTML;
  let win = window.open("", "", "width=900,height=600");

  win.document.write(`
    <html>
      <head>
        <title>Gift Card</title>
        <style>
          body { display:flex; justify-content:center; }
        </style>
      </head>
      <body>
        ${printContent}
      </body>
    </html>
  `);

  win.document.close();
  win.focus();
  win.print();
}

function addToCart(btn) {
  let cart = getCart();

  const name = btn.dataset.name;
  const price = Number(btn.dataset.price);
  const image = btn.dataset.image || "";

  const found = cart.find(i => i.name === name);

  if (found) {
    found.qty += 1;
  } else {
    cart.push({ name, price, image, qty: 1 });
  }

  saveCart(cart); // 🔥 this updates navbar instantly
}

function renderCart() {
  const box = document.getElementById("cartItems");
  if (!box) return;

  const cart = getCart();
  box.innerHTML = "";

  let subtotal = 0;

  cart.forEach((item, i) => {
    subtotal += item.price * item.qty;

    box.innerHTML += `
      <div class="cart-row">
        <strong>${item.name}</strong><br>
        ₹${item.price} × ${item.qty}
        <button onclick="changeQty(${i},1)">+</button>
        <button onclick="changeQty(${i},-1)">−</button>
      </div>
    `;
  });

  document.getElementById("subtotal").innerText = subtotal;
  document.getElementById("total").innerText = subtotal;
}

function changeQty(i, d) {
  let cart = getCart();

  cart[i].qty += d;
  if (cart[i].qty <= 0) cart.splice(i, 1);

  saveCart(cart);
  renderCart();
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
   PAGE LOAD
========================= */
document.addEventListener("DOMContentLoaded", () => {
  updateWishlistCount();
  updateCartCount();
});
