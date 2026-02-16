document.addEventListener("DOMContentLoaded", () => {

    // Generate random order ID
    const orderId = "GS" + Math.floor(100000 + Math.random() * 900000);
    document.getElementById("orderId").innerText = orderId;
  
    // Get order data from localStorage
    const checkoutData = JSON.parse(localStorage.getItem("checkoutData")) || {};
  
    document.getElementById("orderAmount").innerText =
      checkoutData.total || "0";
  
    document.getElementById("paymentMethod").innerText =
      checkoutData.payment || "Cash on Delivery";
  
    document.getElementById("deliveryAddress").innerText =
      checkoutData.address || "Not provided";
  
    // Clear cart after successful order
    localStorage.removeItem("cart");
  
    if (typeof updateCartCount === "function") {
      updateCartCount();
    }
  });
  