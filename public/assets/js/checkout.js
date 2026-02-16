document.addEventListener("DOMContentLoaded", () => {
    updateWishlistCount();
    updateCartCount();
    loadOrderSummary();
  });
  
  /* =============================
     LOAD ORDER SUMMARY
  ============================= */
  function loadOrderSummary() {
    const cart = getCart();
    const list = document.getElementById("orderItems");
  
    let subtotal = 0;
    list.innerHTML = "";
  
    if (cart.length === 0) {
      alert("Your cart is empty 🛒");
      window.location.href = "cart.html";
      return;
    }
  
    cart.forEach(item => {
      const price = item.price * (item.qty || 1);
      subtotal += price;
  
      list.innerHTML += `
        <li class="list-group-item d-flex justify-content-between">
          <span>${item.name} × ${item.qty || 1}</span>
          <strong>₹${price}</strong>
        </li>
      `;
    });
  
    document.getElementById("subtotal").innerText = subtotal;
    document.getElementById("total").innerText = subtotal;
  }
  
  /* =============================
     PLACE ORDER
  ============================= */
  document.getElementById("checkoutForm").addEventListener("submit", function (e) {
    e.preventDefault();
  
    const fullname = document.getElementById("fullname").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const city = document.getElementById("city").value.trim();
    const pincode = document.getElementById("pincode").value.trim();
  
    const paymentMethod = document.querySelector('input[name="payment"]:checked')?.value;
  
    if (!fullname || !phone || !address || !city || !pincode) {
      alert("Please fill all delivery details");
      return;
    }
  
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
  
    const totalAmount = cart.reduce(
      (sum, item) => sum + item.price * item.qty,
      0
    );
  
    const orderData = {
      orderId: "ORD" + Date.now(),
      total: totalAmount,
      payment: paymentMethod,
      address: `${fullname}, ${phone}, ${address}, ${city} - ${pincode}`,
      items: cart,
      date: new Date().toLocaleString()
    };
  
    // SAVE CURRENT ORDER
    localStorage.setItem("checkoutData", JSON.stringify(orderData));
  
    // SAVE ORDER HISTORY
    const orders = JSON.parse(localStorage.getItem("orders")) || [];
    orders.push(orderData);
    localStorage.setItem("orders", JSON.stringify(orders));
  
    // CLEAR CART
    localStorage.removeItem("cart");
  
    window.location.href = "ordersuccess.html";
  });
  
  