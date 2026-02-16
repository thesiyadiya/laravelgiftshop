
// ================== GLOBAL CART & WISHLIST ==================
let cart = JSON.parse(localStorage.getItem("cart")) || [];

let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

// UPDATE COUNTS
function updateCounts() {
  document.querySelectorAll("#cartCount").forEach(el=>{
    el.innerText = cart.length;
  });
  document.querySelectorAll("#wishlistCount").forEach(el=>{
    el.innerText = wishlist.length;
  });
}
let cartCount = 0;





// TOGGLE WISHLIST
function toggleWishlist(btn) {
  let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

  let item = {
    name: btn.dataset.name,
    price: btn.dataset.price,
    image: btn.dataset.image
  };

  let index = wishlist.findIndex(i => i.name === item.name);

  if (index === -1) {
    wishlist.push(item);
    btn.classList.add('active');
  } else {
    wishlist.splice(index, 1);
    btn.classList.remove('active');
  }

  localStorage.setItem('wishlist', JSON.stringify(wishlist));
  document.getElementById('wishlistCount').innerText = wishlist.length;
}





/* gifts.html*/


/* hamers.html*/
let selectedHamperItems = [];
let selectedAddOns = [];
let selectedBox = {
  name: "Festival Box",
  price: 199
};

let currentHamper = "";

function openHamperBuilder(name){
  currentHamper = name;
  document.getElementById("hamperTitle").innerText = name;
  document.getElementById("hamperTotal").innerText = 0;
  document.getElementById("itemCount").innerText = 0;

  document.querySelectorAll("#hamperModal input[type=checkbox]")
    .forEach(cb => cb.checked = false);

  //new bootstrap.Modal(document.getElementById("hamperModal")).show();
}

function updateHamperTotal(){
  let total = 0;
  let count = 0;

  document.querySelectorAll("#hamperModal input[type=checkbox]:checked")
    .forEach(cb => {
      total += parseInt(cb.value);
      count++;
    });

  document.getElementById("hamperTotal").innerText = total;
  document.getElementById("itemCount").innerText = count;
}

function addHamperToCart() {
  const hamper = {
    type: "custom-hamper",
    box: selectedBox.name,
    items: selectedHamperItems,
    addons: selectedAddOns,
    total: Number(document.getElementById("hamperTotal").innerText)
  };

  cart.push(hamper);
  localStorage.setItem("cart", JSON.stringify(cart));

  alert("🎁 Custom Hamper added to cart!");
}




document.querySelectorAll('.category-menu a').forEach(link => {
  link.addEventListener('click', function () {
    document.querySelectorAll('.category-menu a')
      .forEach(a => a.classList.remove('active'));
    this.classList.add('active');
  });
});

//let hamperModal = new bootstrap.Modal(document.getElementById('hamperModal'));

function openHamperBuilder(name) {
  document.querySelectorAll('#hamperModal input[type="checkbox"]').forEach(cb => cb.checked = false);
  document.getElementById('hamperTotal').innerText = 0;
  document.getElementById('itemCount').innerText = 0;
  hamperModal.show();
}

function updateHamperTotal() {
  let total = 0;
  let items = 0;

  // Box price
  total += parseInt(document.getElementById('hamperBox').value);

  // Selected items
  document.querySelectorAll('#hamperModal input[type="checkbox"]:checked').forEach(cb => {
    total += parseInt(cb.value);
    items++;
  });

  document.getElementById('hamperTotal').innerText = total;
  document.getElementById('itemCount').innerText = items;
}

function addHamperToCart() {
  if (parseInt(document.getElementById('itemCount').innerText) < 3) {
    alert('Please select at least 3 items for the hamper.');
    return;
  }

  alert('🎁 Custom Hamper added to cart successfully!');
  hamperModal.hide();
}

/* =========================
   CUSTOM HAMPER LOGIC
========================= */

let customHamper = {
  title: "",
  items: [],
  total: 0
};

function openHamperBuilder(title) {
  customHamper = { title, items: [], total: 0 };

  document.querySelectorAll('#hamperModal input[type="checkbox"]').forEach(c => c.checked = false);
  document.getElementById("hamperBox").selectedIndex = 0;

  updateHamperTotal();

 // new bootstrap.Modal(document.getElementById('hamperModal')).show();
}

function updateHamperTotal() {
  let total = 0;
  let items = [];

  const box = document.getElementById("hamperBox");
  total += parseInt(box.value);
  items.push(box.options[box.selectedIndex].text);

  document.querySelectorAll('#hamperModal input[type="checkbox"]:checked')
    .forEach(item => {
      total += parseInt(item.value);
      items.push(item.parentElement.innerText.trim());
    });

  customHamper.total = total;
  customHamper.items = items;

  document.getElementById("hamperTotal").innerText = total;
  document.getElementById("itemCount").innerText = items.length;
}

function addHamperToCart() {


  cart.push({
    name: customHamper.title || "Custom Hamper",
    price: customHamper.total,
    details: customHamper.items,
    type: "custom_hamper"
  });

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();

  alert("🎁 Custom Hamper Added to Cart!");
 // bootstrap.Modal.getInstance(document.getElementById('hamperModal')).hide();
}


/* ================= CUSTOM HAMPER BUILDER ================= */


/* Load products category-wise */
function loadHamperProducts(category) {
  const grid = document.getElementById("hamperProducts");
  grid.innerHTML = "";

  const items = allProducts.filter(p => p.category === category);

  items.forEach(p => {
    grid.innerHTML += `
      <div class="col-md-6 mb-3">
        <div class="gift-option d-flex justify-content-between align-items-center">
          <div>
            <strong>${p.name}</strong><br>
            <small>₹${p.price}</small>
          </div>
          <button class="btn btn-sm btn-danger" onclick="addToHamper(${p.id})">
            Add
          </button>
        </div>
      </div>
    `;
  });
}

/* Add selected product */
function addToHamper(id) {
  const product = allProducts.find(p => p.id === id);
  selectedHamperItems.push(product);
  updateHamperSummary();
}

/* Update summary */
function updateHamperSummary() {
  let total = 0;
  selectedHamperItems.forEach(i => total += i.price);

  document.getElementById("itemCount").innerText = selectedHamperItems.length;
  document.getElementById("hamperTotal").innerText = total;
}

function updateBox() {
  const box = document.getElementById("hamperBox");
  const selected = box.options[box.selectedIndex];

  selectedBox.name = selected.dataset.name;
  selectedBox.price = Number(selected.value);

  updateHamperSummary();
}

function toggleAddon(el) {
  const price = Number(el.value);

  if (el.checked) {
    selectedAddOns.push(price);
  } else {
    selectedAddOns = selectedAddOns.filter(p => p !== price);
  }

  updateHamperSummary();
}
function addToHamper(id) {
  const product = allProducts.find(p => p.id === id);
  selectedHamperItems.push(product);
  updateHamperSummary();
}
function updateHamperSummary() {
  let total = 0;

  // box price
  total += selectedBox.price;

  // gifts
  selectedHamperItems.forEach(item => total += item.price);

  // addons
  selectedAddOns.forEach(price => total += price);

  // UI update
  document.getElementById("itemCount").innerText = selectedHamperItems.length;
  document.getElementById("hamperTotal").innerText = total;

  // OPTIONAL: show box name
  document.getElementById("hamperBoxName").innerText = selectedBox.name;
}

function saveHamperToWishlist() {
  const hamper = {
    type: "custom-hamper",
    box: selectedBox.name,
    items: selectedHamperItems,
    total: document.getElementById("hamperTotal").innerText
  };

  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  wishlist.push(hamper);
  localStorage.setItem("wishlist", JSON.stringify(wishlist));

  updateWishlistCount(); // ✅ navbar update
  alert("❤️ Custom Hamper saved to wishlist!");
}


function updateWishlistCount() {
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  const countEl = document.getElementById("wishlistCount");

  if (countEl) {
    countEl.innerText = wishlist.length;
  }
}



function filterFor(type) {
  const items = document.querySelectorAll('.product-item');

  items.forEach(item => {
    if (type === 'all') {
      item.style.display = 'block';
    } else {
      const forAttr = item.getAttribute('data-for');
      if (forAttr && forAttr.includes(type)) {
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    }
  });
}
/* second navbar*/






















/*gift-card*/


/* ================= GIFT CARD LOGIC (FINAL & CLEAN) ================= */

const cardData = {
  birthday: [
    {
      img: "assets/images/Happy Birthday.jpg",
      title: "Happy Birthday 🎂",
      msg: "Wishing you a day filled with love & joy 💖"
    },
    {
      img: "assets/images/birthday2.jpg",
      title: "Birthday Wishes 💖",
      msg: "May all your dreams come true 💕"
    },
    {
      img: "assets/images/birthday3.jpg",
      title: "Celebrate Your Day 🎉",
      msg: "Celebrate your special day with joy 🎉"
    }
  ],

  anniversary: [
    {
      img: "assets/images/anniversary1.jpg",
      title: "Happy Anniversary 💍",
      msg: "Celebrating love and togetherness 💖"
    },
    {
      img: "assets/images/anniversary2.jpg",
      title: "Forever Together 💕",
      msg: "A beautiful journey of love 💞"
    },
    {
      img: "assets/images/anniversary3.jpg",
      title: "Love & Memories 💐",
      msg: "Cheers to many more years 🥂"
    }
  ],

  congratulations: [
    {
      img: "assets/images/congrats1.jpg",
      title: "Congratulations 🎉",
      msg: "Well deserved success 🌟"
    },
    {
      img: "assets/images/congrats2.jpg",
      title: "You Did It 👏",
      msg: "So proud of your achievement 💪"
    },
    {
      img: "assets/images/congrats3.jpg",
      title: "Best Wishes 🌸",
      msg: "Wishing you continued success 🚀"
    }
  ]
};

function changeOccasion() {
  const occasion = document.getElementById("occasionSelect").value;
  const container = document.getElementById("sampleCards");
  container.innerHTML = "";

  cardData[occasion].forEach((card, index) => {
    container.innerHTML += `
      <div class="col-md-4">
        <div class="sample-wrap ${index === 0 ? "active" : ""}"
          onclick="selectSample(
            '${card.img}',
            '${card.title}',
            '${card.msg}',
            '${occasion}'
          )">
          <img src="${card.img}">
          <div class="sample-overlay">
            <span>${card.title}</span>
          </div>
        </div>
      </div>
    `;
  });

  // auto select first card
  selectSample(
    cardData[occasion][0].img,
    cardData[occasion][0].title,
    cardData[occasion][0].msg,
    occasion
  );
}


// page load default
window.onload = changeOccasion;


/* ================= LOAD SAMPLES ================= */
function loadSamples(occasion) {
  const container = document.getElementById("sampleCards");
  container.innerHTML = "";

  document.getElementById("summaryOccasion").innerText =
    occasion.charAt(0).toUpperCase() + occasion.slice(1);

  samplesData[occasion].forEach((item, index) => {
    const col = document.createElement("div");
    col.className = "col-md-4";

    col.innerHTML = `
      <div class="sample-wrap ${index === 0 ? "active" : ""}">
        <img src="${item.img}">
        <div class="sample-overlay">
          <span>${item.title}</span>
        </div>
      </div>
    `;

    col.querySelector(".sample-wrap").addEventListener("click", () => {
      selectSample(item, col.querySelector(".sample-wrap"));
    });

    container.appendChild(col);
  });

  // default first apply
  selectSample(samplesData[occasion][0], container.querySelector(".sample-wrap"));
}

/* ================= SELECT SAMPLE ================= */


/* ================= TEXT UPDATE ================= */
function updateText(type, value) {
  if (type === "title") document.querySelector(".title").innerText = value;
  if (type === "msg") document.querySelector(".message").innerText = value;
  if (type === "from") document.querySelector(".from").innerText = "— " + value;
}

/* ================= FONT ================= */
function changeFont(font) {
  document.getElementById("giftCard").style.fontFamily = font;
  document.getElementById("summaryFont").innerText = font;
}

/* ================= COLOR ================= */

function setTextColor(color, el = null) {

  // Apply color to card text
  document.getElementById("cardTitle").style.color = color;
  document.getElementById("cardMessage").style.color = color;
  document.getElementById("cardFrom").style.color = color;

  // SUMMARY UPDATE
  const summaryDot = document.getElementById("summaryColorDot");
  const summaryText = document.getElementById("summaryColorCode");

  summaryDot.style.background = color;
  summaryText.textContent = colorNames[color.toLowerCase()] || "Custom";

  // Active dot handling
  document.querySelectorAll(".color-dot").forEach(dot => {
    dot.classList.remove("active");
  });

  if (el) el.classList.add("active");
}


function openColorPicker() {
  document.getElementById("fullColorPicker").click();
}

function applyFullColor(color) {
  document.querySelectorAll(".card-text").forEach(t => t.style.color = color);
  document.getElementById("summaryColorDot").style.background = color;
  document.getElementById("summaryColorCode").innerText = color;
}

/* ================= IMAGE UPLOAD ================= */
function uploadBg(e) {
  const file = e.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = () => {
    document.getElementById("giftCard").style.backgroundImage =
      `url('${reader.result}')`;
  };
  reader.readAsDataURL(file);
}

/* ================= AMOUNT ================= */
function updateAmount(val) {
  document.getElementById("summaryAmount").innerText = "₹" + val;
}

/* ================= PRINT ================= */
function printCard() {
  window.print();
}

/* ================= ADD TO CART (DUMMY) ================= */



/* ================= PAGE LOAD ================= */
window.addEventListener("DOMContentLoaded", function () {
  const defaultCard = document.getElementById("defaultCard");
  if (defaultCard) {
    defaultCard.click();   // 👈 image + text dono set karega
  }
});

function loadSamples(occasion) {
  const birthday = document.getElementById("sampleCards");
  const anniversary = document.getElementById("anniversaryCards");
  const congratulations = document.getElementById("congratulationsCards");

  // hide all first
  birthday.style.display = "none";
  anniversary.style.display = "none";
  congratulations.style.display = "none";

  // remove active class
  document.querySelectorAll(".sample-wrap").forEach(card => {
    card.classList.remove("active");
  });

  // show selected
  if (occasion === "birthday") {
    birthday.style.display = "flex";
  } 
  else if (occasion === "anniversary") {
    anniversary.style.display = "flex";
  } 
  else if (occasion === "congratulations") {
    congratulations.style.display = "flex";
  }
}

function selectSample(img, title, message, el) {

  // remove active
  document.querySelectorAll(".sample-wrap").forEach(card => {
    card.classList.remove("active");
  });

  // add active
  if (el) el.classList.add("active");

  // SET IMAGE
  const bg = document.getElementById("cardBg");
  bg.style.backgroundImage = `url('${img}')`;
  bg.style.backgroundSize = "cover";
  bg.style.backgroundPosition = "center";

  // SET TEXT
  document.getElementById("cardTitle").innerText = title;
  document.getElementById("cardMessage").innerText = message;
}



window.addEventListener("DOMContentLoaded", () => {
  document.querySelector(".sample-wrap").click();
});

window.onload = () => {
  document.querySelector(".sample-wrap.active").click();
};

document.addEventListener("DOMContentLoaded", function () {
  selectSample(
    "assets/images/Happy Birthday.jpg",
    "Happy Birthday 🎂",
    "Wishing you a day filled with love & joy 💖",
    document.getElementById("defaultCard")
  );
});



function uploadOverlayImage(e){
  const file = e.target.files[0];
  if(!file) return;

  const reader = new FileReader();
  reader.onload = () => {
    const img = document.getElementById("cardOverlayImage");
    img.src = reader.result;
    img.hidden = false;
    overlayImg.hidden = false;
  };
  reader.readAsDataURL(file);
}
let overlayImg = document.getElementById("cardOverlayImage");
let isDragging = false;
let offsetX, offsetY;
function addSticker(src){
  overlayImg.src = src;
  overlayImg.hidden = false;
  overlayImg.style.width = "120px";
}
function resizeOverlay(size){
  if(!overlayImg.hidden){
    overlayImg.style.width = size + "px";
  }
}
function removeOverlayImage(){
  overlayImg.src = "";
  overlayImg.hidden = true;
}
overlayImg.addEventListener("mousedown", (e)=>{
  isDragging = true;
  offsetX = e.offsetX;
  offsetY = e.offsetY;
});

document.addEventListener("mousemove", (e)=>{
  if(!isDragging) return;

  const card = document.getElementById("giftCard");
  const rect = card.getBoundingClientRect();

  overlayImg.style.left = (e.clientX - rect.left - offsetX) + "px";
  overlayImg.style.top  = (e.clientY - rect.top  - offsetY) + "px";
});

document.addEventListener("mouseup", ()=>{
  isDragging = false;
});
function selectOccasion(name, btn){

  /* summary update */
  document.getElementById("summaryOccasion").innerText = name;

  /* active button UI */
  document.querySelectorAll(".occasion-btn")
    .forEach(b => b.classList.remove("active"));

  btn.classList.add("active");

  /* load matching cards */
  loadOccasionCards(name);
}
function loadOccasionCards(occasion){

  const cardGroups = document.querySelectorAll(".occasion-cards");

  cardGroups.forEach(group => {
    group.style.display =
      group.dataset.occasion === occasion ? "flex" : "none";
  });

}
function handleOccasionChange(value){
  // 1️⃣ Update Summary
  document.getElementById("summaryOccasion").innerText = value;

  // 2️⃣ Switch sample cards
  document.getElementById("sampleCards").style.display = "none";
  document.getElementById("anniversaryCards").style.display = "none";
  document.getElementById("congratulationsCards").style.display = "none";

  if(value === "Birthday"){
    document.getElementById("sampleCards").style.display = "flex";
  }
  else if(value === "Anniversary"){
    document.getElementById("anniversaryCards").style.display = "flex";
  }
  else if(value === "Congratulations"){
    document.getElementById("congratulationsCards").style.display = "flex";
  }
}
function addSelectedGiftCard(){
  const card = {
    image: document.getElementById("cardBg").style.backgroundImage,
    title: document.getElementById("cardTitle").innerText,
    message: document.getElementById("cardMessage").innerText,
    from: document.getElementById("cardFrom").innerText,
    amount: document.getElementById("summaryAmount").innerText,
    occasion: document.getElementById("summaryOccasion").innerText
  };


  cart.push(card);
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  alert("🎁 Gift Card added to cart!");
}
function printCard(){
  const printContent = document.getElementById("printArea").innerHTML;
  const win = window.open('', '', 'width=900,height=650');

  win.document.write(`
    <html>
      <head>
        <title>Gift Card</title>
        <style>
          body{margin:0;font-family:sans-serif}
          .gift-card-real{width:500px;height:300px}
        </style>
      </head>
      <body>${printContent}</body>
    </html>
  `);

  win.document.close();
  win.focus();
  win.print();
}


function openColorPicker() {
  document.getElementById("fullColorPicker").click();
}

function applyFullColor(color) {
  setTextColor(color);
}
function addSelectedGiftCard() {
  cartCount++;
  updateCartCount();

  // Optional: save to localStorage
  localStorage.setItem("cartCount", cartCount);
}
window.onload = () => {
  cartCount = parseInt(localStorage.getItem("cartCount")) || 0;
  updateCartCount();
}

document.addEventListener("DOMContentLoaded", () => {
  const defaultColor = "#d14c7b";

  // Apply default color everywhere
  setTextColor(defaultColor);

  // Mark pink dot active
  const pinkDot = document.querySelector(
    '.color-dot[style*="#d14c7b"]'
  );
  if (pinkDot) pinkDot.classList.add("active");
});
const colorNames = {
  "#d14c7b": "Pink",
  "#222": "Black",
  "#ffffff": "White",
  "#c59d5f": "Gold",
  "#4a90e2": "Blue"
};

function getColorName(hex) {
  let r = parseInt(hex.substr(1, 2), 16);
  let g = parseInt(hex.substr(3, 2), 16);
  let b = parseInt(hex.substr(5, 2), 16);

  // ⚪ WHITE (strong detection)
  if (r >= 245 && g >= 245 && b >= 245) return "White";

  // ⚫ BLACK
  if (r <= 20 && g <= 20 && b <= 20) return "Black";

  // 🎀 PINK
  if (r > 200 && g < 170 && b > 130) return "Pink";

  // 🔴 RED
  if (r > 200 && g < 100 && b < 100) return "Red";

  // 🔵 BLUE
  if (b > 180 && r < 120 && g < 120) return "Blue";

  // 🟢 GREEN
  if (g > 180 && r < 120 && b < 120) return "Green";

  // 🟡 GOLD / YELLOW
  if (r > 200 && g > 180 && b < 120) return "Gold";

  // 🟣 PURPLE
  if (r > 150 && b > 150 && g < 120) return "Purple";

  return "Custom";
}






















/*gift-finder*/
/* =====================================================
   GIFT FINDER SCRIPT
   File: assets/js/gift-finder.js
===================================================== */
const giftData = [
  {
    id: 1,
    name: "Chocolate & Rose Box",
    occasion: "Birthday",
    type: "Gift",
    budget: "1000-2000",
    price: 1499,
    image: "assets/images/gift1.jpg",
    tag: "Best Seller",
    reason: "Perfect for birthdays with sweet emotions 💖",
    description: "Premium chocolates paired with fresh roses."
  },
  {
    id: 2,
    name: "Luxury Perfume Hamper",
    occasion: "Anniversary",
    type: "Hamper",
    budget: "2000+",
    price: 2599,
    image: "assets/images/hamper1.jpg",
    tag: "Popular",
    reason: "Elegant gift for celebrating togetherness 💍",
    description: "Luxury perfume with premium packaging."
  },
  {
    id: 3,
    name: "Celebration Mug",
    occasion: "Congratulations",
    type: "Gift",
    budget: "0-1000",
    price: 499,
    image: "assets/images/mug1.jpg",
    tag: "New",
    reason: "Simple & meaningful congratulations gift 🎉",
    description: "Printed ceramic mug with celebration quote."
  }
];

/* ---------- SAMPLE DATA (Can be replaced by JSON later) ---------- */


/* ---------- DOM ELEMENTS ---------- */
const occasionSelect = document.getElementById("occasion");
const budgetSelect = document.getElementById("budget");
const typeSelect = document.getElementById("giftType");
const resultContainer = document.getElementById("resultProducts");

/* ---------- INITIAL LOAD ---------- */
document.addEventListener("DOMContentLoaded", () => {
  renderProducts(giftData);
});

/* ---------- FIND GIFTS BUTTON ---------- */
function findGifts() {
  const occasion = occasionSelect.value;
  const budget = budgetSelect.value;
  const type = typeSelect.value;

  let filtered = giftData.filter(item => {
    return (
      (occasion === "Any" || item.occasion === occasion) &&
      (budget === "Any" || item.budget === budget) &&
      (type === "Any" || item.type === type)
    );
  });

  renderProducts(filtered);
}

/* ---------- RENDER PRODUCTS ---------- */
function renderProducts(products) {
  resultContainer.innerHTML = "";

  if (products.length === 0) {
    resultContainer.innerHTML = `
      <div class="col-12 text-center text-muted">
        <p>No gifts found for selected options 😔</p>
      </div>
    `;
    return;
  }

  products.forEach(item => {
    const card = document.createElement("div");
    card.className = "col-md-4 col-sm-6 mb-4";

    card.innerHTML = `
      <div class="product-card">
        <img src="${item.image}" alt="${item.name}">
        <h6>${item.name}</h6>
        <div class="price">₹${item.price}</div>
        <small>${item.type} • ${item.occasion}</small>
        <button class="btn btn-outline-warning btn-sm mt-2"
          onclick="addToCart(${item.id})">
          🛒 Add to Cart
        </button>
      </div>
    `;

    resultContainer.appendChild(card);
  });
}



/* ---------- CART COUNT ON LOAD ---------- */
document.addEventListener("DOMContentLoaded", updateCartCount);




function applyFilters() {
  const occasion = document.getElementById("occasion").value;
  const budget = document.getElementById("budget").value;
  const type = document.getElementById("giftType").value;
  const sort = document.getElementById("sortPrice").value;

  let results = giftData.filter(item => {
    return (
      (occasion === "Any" || item.occasion === occasion) &&
      (budget === "Any" || item.budget === budget) &&
      (type === "Any" || item.type === type)
    );
  });

  if (sort === "low") {
    results.sort((a, b) => a.price - b.price);
  } else if (sort === "high") {
    results.sort((a, b) => b.price - a.price);
  }

  renderResults(results);
}







function applyFilters() {
  const occasion = document.getElementById("occasion").value;
  const budget = document.getElementById("budget").value;
  const type = document.getElementById("giftType").value;
  const sort = document.getElementById("sortPrice").value;

  let results = giftData.filter(item => {
    return (
      (occasion === "Any" || item.occasion === occasion) &&
      (budget === "Any" || item.budget === budget) &&
      (type === "Any" || item.type === type)
    );
  });

  if (sort === "low") {
    results.sort((a, b) => a.price - b.price);
  } else if (sort === "high") {
    results.sort((a, b) => b.price - a.price);
  }

  renderResults(results);
}





function renderResults(products) {
  const container = document.getElementById("resultProducts");
  container.innerHTML = "";

  if (products.length === 0) {
    container.innerHTML = `<p class="text-center">No gifts found 😔</p>`;
    return;
  }

  products.forEach(item => {
    container.innerHTML += `
      <div class="col-md-4 mb-4">
        <div class="product-card">
          <span class="tag">${item.tag}</span>
          <img src="${item.image}">
          <h6>${item.name}</h6>
          <p class="price">₹${item.price}</p>
          <small>${item.reason}</small>

          <div class="d-flex gap-2 mt-2">
            <button class="btn btn-outline-secondary btn-sm"
              onclick="openDetails(${item.id})">
              View
            </button>
            <button class="btn btn-warning btn-sm"
              onclick="addToCart(${item.id})">
              🛒 Add
            </button>
          </div>
        </div>
      </div>
    `;
  });
}
function openDetails(id) {
  const item = giftData.find(g => g.id === id);

  document.getElementById("modalImg").src = item.image;
  document.getElementById("modalName").innerText = item.name;
  document.getElementById("modalDesc").innerText = item.description;
  document.getElementById("modalPrice").innerText = "₹" + item.price;
  document.getElementById("modalReason").innerText = item.reason;

  const modal = new bootstrap.Modal(
    document.getElementById("giftModal")
  );
  modal.show();
}



document.addEventListener("DOMContentLoaded", () => {
  renderResults(giftData);
  updateCartCount();
});




/* ================= SAMPLE DATA ================= */
const finderProducts = [
  {
    name: "Birthday Mug",
    price: 499,
    type: "gift",
    image: "assets/images/gift1.jpg"
  },
  {
    name: "Chocolate Hamper",
    price: 999,
    type: "hamper",
    image: "assets/images/hamper1.jpg"
  },
  {
    name: "Custom Gift Card",
    price: 2000,
    type: "card",
    image: "assets/images/giftcard1.jpg"
  }
];

/* ================= FIND GIFTS ================= */
function findGifts() {
  const types = [];
  if (typeGift.checked) types.push("gift");
  if (typeHamper.checked) types.push("hamper");
  if (typeCard.checked) types.push("card");

  const results = finderProducts.filter(p =>
    types.length === 0 || types.includes(p.type)
  );

  const grid = document.getElementById("resultsGrid");
  grid.innerHTML = "";

  results.forEach(p => {
    grid.innerHTML += `
      <div class="col-md-4">
        <div class="card p-3 shadow-sm">
          <span class="finder-badge">${p.type.toUpperCase()}</span>
          <img src="${p.image}" class="img-fluid mb-2">
          <h6>${p.name}</h6>
          <p>₹${p.price}</p>
          <button class="btn btn-outline-primary w-100"
                  onclick="addFinderToCart('${p.name}',${p.price},'${p.image}')">
            🛒 Add to Cart
          </button>
        </div>
      </div>
    `;
  });

  document.getElementById("finderResults").style.display = "block";
}

/* ================= ADD TO CART ================= */
function addFinderToCart(name, price, image) {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart.push({ name, price, image, qty: 1 });
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
}


/*addtocart*/
function clearCart() {
  if (!confirm("Are you sure you want to clear your cart?")) return;

  localStorage.removeItem("cart");
  loadCart();
  updateCartCount();
}



function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  let total = 0;

  cart.forEach(item => {
    total += item.qty ? Number(item.qty) : 1;
  });

  const cartCount = document.getElementById("cartCount");
  if (cartCount) cartCount.innerText = total;
}


document.addEventListener("DOMContentLoaded", updateCartCount);


 