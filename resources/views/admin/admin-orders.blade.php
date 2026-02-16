<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Order Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-pink-50 text-gray-800">

<div class="flex min-h-screen">
    <aside class="w-64 bg-white shadow-xl fixed h-full">
        <div class="p-5 border-b">
            <h1 class="text-xl font-bold text-pink-600">🎁 GiftShop Admin</h1>
            <p class="text-xs text-gray-500">Management Panel</p>
        </div>
        <nav class="p-4 text-sm space-y-1">
            <a href="{{ route('admin.admin-dashboard') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-gauge w-5 text-gray-500"></i> Dashboard
            </a>
            <a href="{{ route('admin.admin-products') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-box w-5 text-gray-500"></i> Products
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-users w-5 text-gray-500"></i> Customers
            </a>
            <a href="{{ route('admin.admin-orders') }}" class="flex items-center gap-3 p-2 rounded-lg bg-pink-100 text-pink-700 font-semibold transition">
                <i class="fa-solid fa-cart-shopping w-5"></i> Orders
            </a>
        </nav>
    </aside>

    <main class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center mb-8 bg-white p-6 rounded-xl shadow-sm border border-pink-100">
            <div>
                <h2 class="text-2xl font-bold text-gray-700">Order Management</h2>
                <p class="text-sm text-gray-400">Track and manage all customer purchases</p>
            </div>
            <div class="flex gap-3">
                <button class="bg-pink-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-pink-700 transition shadow-lg shadow-pink-200">
                    <i class="fa-solid fa-file-export mr-2"></i> Export Data
                </button>
            </div>
        </header>

        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-pink-100">
            <div class="p-5 border-b bg-gray-50/50 flex justify-between items-center">
                <h3 class="font-bold text-gray-700 uppercase text-xs tracking-wider">All Orders</h3>
                <div class="relative">
                    <i class="fa-solid fa-search absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                    <input type="text" placeholder="Search by ID or Name..." class="pl-9 pr-4 py-2 bg-white border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-pink-300 outline-none w-64">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-[11px] font-bold">
                        <tr>
                            <th class="p-4 border-b">Order ID</th>
                            <th class="p-4 border-b">Customer Name</th>
                            <th class="p-4 border-b">Date</th>
                            <th class="p-4 border-b">Total Price</th>
                            <th class="p-4 border-b text-center">Status</th>
                            <th class="p-4 border-b text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($orders as $order)
                        <tr class="hover:bg-pink-50/40 transition">
                            <td class="p-4 font-bold text-pink-600">#ORD-{{ $order->id }}</td>
                            <td class="p-4 font-medium text-gray-700">
    {{ $order->user_name ?? 'Guest User' }}
</td>
                            <td class="p-4 text-gray-500">
                                {{ date('d M, Y', strtotime($order->created_at)) }}
                            </td>
                            <td class="p-4 font-bold text-gray-800">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td class="p-4 text-center">
    <select onchange="updateOrderStatus({{ $order->id }}, this)" 
        class="status-dropdown border rounded-full px-3 py-1 text-[11px] font-bold outline-none cursor-pointer
        {{ $order->status == 'Delivered' ? 'bg-green-100 text-green-700' : '' }}
        {{ $order->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
        {{ $order->status == 'Cancelled' ? 'bg-red-100 text-red-700' : '' }}
        {{ $order->status == 'Processing' ? 'bg-blue-100 text-blue-700' : '' }}">
        <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>Processing</option>
        <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
        <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
</td>
                            <td class="p-4 text-center space-x-2">
                            <button onclick="viewOrderDetails({{ json_encode($order) }})" class="text-blue-500 hover:bg-blue-50 p-2 rounded-full transition" title="View Details">
    <i class="fa-solid fa-eye text-sm"></i>
</button>
                                <button onclick="deleteOrder({{ $order->id }})" class="text-red-500 hover:bg-red-50 p-2 rounded-full transition" title="Delete Order">
    <i class="fa-solid fa-trash text-sm"></i>
</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
function updateOrderStatus(orderId, selectElement) {
    const newStatus = selectElement.value;
    
    // UI કલર તાત્કાલિક બદલવા માટે
    updateStatusColor(selectElement);

    // ડેટાબેઝમાં સેવ કરવા માટે Fetch API
    fetch(`/admin/orders/update-status/${orderId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Status updated successfully!');
        } else {
            alert('Error updating status');
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateStatusColor(select) {
    select.classList.remove('bg-green-100', 'text-green-700', 'bg-yellow-100', 'text-yellow-700', 'bg-red-100', 'text-red-700', 'bg-blue-100', 'text-blue-700');

    if (select.value === 'Delivered') select.classList.add('bg-green-100', 'text-green-700');
    else if (select.value === 'Pending') select.classList.add('bg-yellow-100', 'text-yellow-700');
    else if (select.value === 'Cancelled') select.classList.add('bg-red-100', 'text-red-700');
    else if (select.value === 'Processing') select.classList.add('bg-blue-100', 'text-blue-700');
}
function deleteOrder(orderId) {
    if(confirm('Are you sure you want to delete this order?')) {
        fetch(`/admin/orders/delete/${orderId}`, {
            method: "DELETE",
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                location.reload(); // પેજ રિફ્રેશ થશે
            }
        });
    }
}
// પેજ લોડ થાય ત્યારે બધા ડ્રોપડાઉનનો કલર પહેલેથી સેટ કરી દેવો
document.querySelectorAll('.status-dropdown').forEach(updateStatusColor);
document.querySelector('input[placeholder="Search by ID or Name..."]').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});


function deleteOrder(orderId) {
    if(confirm('Are you sure you want to delete this order?')) {
        fetch(`/admin/orders/delete/${orderId}`, {  // આ URL web.php સાથે મેચ થવી જોઈએ
            method: "DELETE",
            headers: { 
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Order deleted successfully!');
                location.reload(); 
            } else {
                alert('Failed to delete order.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
function viewOrderDetails(order) {
    // મુખ્ય વિગતો સેટ કરો
    let content = `
        <div class="mb-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
            <p><strong>Order ID:</strong> <span class="text-pink-600">#ORD-${order.id}</span></p>
            <p><strong>Customer:</strong> ${order.user_name || 'Guest'}</p>
            <p><strong>Mobile:</strong> ${order.mobile}</p>
            <p><strong>Address:</strong> ${order.address}</p>
            <p class="mt-2 pt-2 border-t"><strong>Total Amount:</strong> <span class="text-lg font-bold text-gray-800">₹${parseFloat(order.total_amount).toLocaleString()}</span></p>
        </div>
        <div id="itemsLoading" class="text-pink-600 font-bold italic animate-pulse py-4 text-center">
            <i class="fa-solid fa-spinner fa-spin mr-2"></i> Loading products...
        </div>
        <div id="itemsList"></div>
    `;
    
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('orderModal').classList.remove('hidden');

    // AJAX થી પ્રોડક્ટ્સ મંગાવો
    fetch(`/admin/orders/${order.id}/items`)
        .then(res => res.json())
        .then(items => {
            // અહીં સુધારો: itemsLoading ને છુપાવો
            const loadingDiv = document.getElementById('itemsLoading');
            if (loadingDiv) {
                loadingDiv.style.display = 'none';
            }

            let itemsHtml = '<h4 class="font-bold border-b pb-2 mb-4 text-pink-600 uppercase text-xs tracking-wider">Ordered Products:</h4>';
            
            if (!items || items.length === 0) {
                itemsHtml += '<p class="text-gray-400 text-center py-4 text-sm">No products found in this order.</p>';
            } else {
                items.forEach(item => {
                    itemsHtml += `
                        <div class="flex items-center justify-between text-sm mb-4 border-b border-dashed border-gray-100 pb-3 last:border-0">
                            <div class="flex items-center gap-3">
                                <img src="${item.image}" alt="${item.product_name}" 
                                     class="w-12 h-12 rounded-lg object-cover shadow-sm border border-gray-100"
                                     onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                
                                <div>
                                    <p class="font-bold text-gray-800 leading-tight">${item.product_name}</p>
                                    <p class="text-[10px] text-gray-500 mt-1">ID: #PROD-${item.product_id} | Qty: x${item.quantity}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-pink-600 block">₹${item.price}</span>
                                <span class="text-[10px] text-gray-400">Total: ₹${item.price * item.quantity}</span>
                            </div>
                        </div>`;
                });
            }
            document.getElementById('itemsList').innerHTML = itemsHtml;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('itemsLoading').innerHTML = '<span class="text-red-500">Failed to load products.</span>';
        });
}

function closeModal() {
    document.getElementById('orderModal').classList.add('hidden');
}

// મોડલની બહાર ક્લિક કરવાથી બંધ થાય તે માટે
window.onclick = function(event) {
    const modal = document.getElementById('orderModal');
    if (event.target == modal) {
        closeModal();
    }
}
function viewOrderDetails(order) {
    // પહેલા મુખ્ય માહિતી (નામ, ફોન, એડ્રેસ) બતાવો
    let content = `
        <div class="mb-4">
            <p><strong>Order ID:</strong> #ORD-${order.id}</p>
            <p><strong>Customer:</strong> ${order.user_name || 'Guest'}</p>
            <p><strong>Mobile:</strong> ${order.mobile}</p>
            <p><strong>Address:</strong> ${order.address}</p>
            <p><strong>Total:</strong> ₹${parseFloat(order.total_amount).toLocaleString()}</p>
        </div>
        <div id="itemsLoading" class="text-pink-600 font-bold italic">Loading products...</div>
        <div id="itemsList"></div>
    `;
    
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('orderModal').classList.remove('hidden');

    // હવે AJAX થી પ્રોડક્ટ્સ મંગાવો
    fetch(`/admin/orders/${order.id}/items`)
    .then(res => res.json())
    .then(items => {
        // ભૂલ અહીં હતી: loader ની જગ્યાએ આ લાઈન લખો
        const loadingDiv = document.getElementById('itemsLoading');
        if(loadingDiv) loadingDiv.classList.add('hidden');

        let itemsHtml = '<h4 class="font-bold border-b pb-2 mb-4 text-pink-600">Ordered Products:</h4>';
        
        if(items.length === 0) {
            itemsHtml += '<p class="text-gray-400 text-center py-4">No products found.</p>';
        }

        items.forEach(item => {
            itemsHtml += `
                <div class="flex items-center justify-between text-sm mb-4 border-b border-dashed pb-3">
                    <div class="flex items-center gap-3">
                        <img src="${item.image}" alt="${item.product_name}" 
                             class="w-12 h-12 rounded-lg object-cover shadow-sm border border-pink-100"
                             onerror="this.src='/no-image.png'"> <div>
                            <p class="font-bold text-gray-800">${item.product_name}</p>
                            <p class="text-xs text-gray-500">ID: #${item.product_id} | Qty: ${item.quantity}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-pink-600 block">₹${item.price}</span>
                        <span class="text-[10px] text-gray-400">Per Unit</span>
                    </div>
                </div>`;
        });
        document.getElementById('itemsList').innerHTML = itemsHtml;
    });
}
</script>
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-lg shadow-2xl">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 class="text-xl font-bold text-gray-800">Order Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <div id="modalContent" class="space-y-3 text-sm">
            </div>
        <div class="mt-6 text-right">
            <button onclick="closeModal()" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">Close</button>
        </div>
    </div>
</div>
</body>
</html>