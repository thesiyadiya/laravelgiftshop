const orders = JSON.parse(localStorage.getItem("orders")) || [];
const box = document.getElementById("orderList");

if (orders.length === 0) {
  box.innerHTML = "<p style='text-align:center'>No orders placed yet.</p>";
} else {
  orders.reverse().forEach(order => {
    box.innerHTML += `
      <div class="order-card">
        <h4>Order ID: ${order.orderId}</h4>
        <p><strong>Date:</strong> ${order.date}</p>
        <p><strong>Total:</strong> ₹${order.total}</p>
        <p><strong>Payment:</strong> ${order.payment}</p>
        <p><strong>Address:</strong> ${order.address}</p>
        <hr>
      </div>
    `;
  });
}
