/* =====================================================
   FILTERS.JS
   Used in: gifts.html, hampers.html
===================================================== */



  /* =====================
     FILTER BY SUB CATEGORY
  ===================== */
  function filterSubProducts(sub) {
    const items = document.querySelectorAll(".product-item");
  
    items.forEach(item => {
      const itemSub = item.dataset.sub;
  
      if (itemSub === sub) {
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });
  }
  
  /* =====================
     SHOW ALL PRODUCTS
  ===================== */
  function showAllProducts() {
    document.querySelectorAll(".product-item").forEach(item => {
      item.style.display = "block";
    });
  
    // close all dropdowns
    document.querySelectorAll(".sub-category").forEach(list => {
      list.classList.remove("show");
    });
  }
  
  /* =====================
     AUTO CLOSE DROPDOWN ON CLICK OUTSIDE
  ===================== */
  document.addEventListener("click", function (e) {
    if (!e.target.closest(".category-title")) {
      document.querySelectorAll(".sub-category").forEach(list => {
        list.classList.remove("show");
      });
    }
  });
  

  function toggleSub(el) {
    el.parentElement.classList.toggle("open");
  }
  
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
  