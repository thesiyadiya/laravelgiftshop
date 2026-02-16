<!--ALTER TABLE `products` AUTO_INCREMENT = 56; -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Product Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    @media print {
        /* સાઇડબાર, બટન્સ અને ફોર્મ પ્રિન્ટમાં ન દેખાય તે માટે */
        aside, button, #productFormContainer, .mb-6 {
            display: none !important;
        }
        main {
            margin: 0;
            padding: 0;
            width: 100%;
        }
        table {
            width: 100%;
            border: 1px solid #000;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
    }
</style>

</head>

<body class="bg-pink-50 text-gray-800">

<div class="flex min-h-screen">
  <aside class="w-64 bg-white shadow-xl">
    <div class="p-5 border-b">
      <h1 class="text-xl font-bold text-pink-600">🎁 GiftShop Admin</h1>
      <p class="text-xs text-gray-500">Management Panel</p>
    </div>
    <nav class="p-4 text-sm space-y-1">
      <a href="{{ route('admin.admin-dashboard') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
        <i class="fa-solid fa-gauge"></i> Dashboard
      </a>
      <a href="{{ route('admin.admin-products') }}" class="flex items-center gap-3 p-2 rounded-lg bg-pink-100 text-pink-700 font-semibold">
        <i class="fa-solid fa-box"></i> Products
      </a>
      <a href="#" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
        <i class="fa-solid fa-tags"></i> Offers
      </a>
      <a href="{{ route('admin.admin-orders') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
        <i class="fa-solid fa-cart-shopping"></i> Orders
      </a>
      <a href="#" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
        <i class="fa-solid fa-users"></i> Customers
      </a>

      <div>
        <button onclick="toggleSettings()" class="w-full flex items-center justify-between p-2 rounded-lg hover:bg-gray-100">
          <span class="flex items-center gap-3">
            <i class="fa-solid fa-gear"></i> Settings
          </span>
          <i class="fa-solid fa-chevron-down text-xs"></i>
        </button>
        <div id="settingsMenu" class="ml-7 mt-2 space-y-2 hidden">
          <a href="#" class="block p-2 rounded-lg bg-pink-50 text-pink-600 font-medium">
            <i class="fa-solid fa-layer-group mr-2"></i> Category & Type
          </a>
        </div>
      </div>

      <a href="#" class="flex items-center gap-3 p-2 rounded-lg hover:bg-red-50 text-red-600 mt-10">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </nav>
  </aside>
  <main class="flex-1 p-8">
    <div class="max-w-5xl mx-auto">
      
      @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
      @endif
      <div class="mb-6 flex items-center justify-between">
    <button onclick="toggleProductForm()" id="toggleBtn" class="bg-pink-600 text-white px-6 py-2 rounded-lg font-bold shadow-md hover:bg-pink-700 transition flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Add New Product
    </button>
    
       
    
    
        <div class="flex gap-3">
        <button onclick="openFilterModal()" title="Filter" class="bg-blue-600 text-white w-10 h-10 rounded-lg shadow-md hover:bg-blue-700 transition flex items-center justify-center">
            <i class="fa-solid fa-filter"></i>
        </button>

        <button onclick="generatePDFReport()" title="View Report" class="bg-purple-600 text-white w-10 h-10 rounded-lg shadow-md hover:bg-indigo-700 transition flex items-center justify-center">
    <i class="fa-solid fa-file-invoice"></i>
</button>
<button onclick="exportToCSV()" title="Export CSV" class="bg-emerald-500 text-white w-10 h-10 rounded-full shadow hover:bg-emerald-600 transition flex items-center justify-center">
            <i class="fa-solid fa-file-export"></i>
        </button>
</div>
</div>
</div>


      <div id="productFormContainer" class="hidden bg-white rounded-xl shadow-md p-6 mb-8">
        <h2 id="formTitle" class="text-xl font-bold text-pink-600 mb-4 border-b pb-2">Add New Product</h2>
        
        <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4 text-sm">
          @csrf
          <input type="hidden" name="_method" id="methodField" value="POST">
          <input type="hidden" id="editIndex" name="editIndex" value="-1">
          
          <div>
            <label class="block mb-1 font-semibold">Select Type (Gifts/Hampers)</label>
            
            <select name="level1" id="level1" onchange="updateLevel2()" class="w-full border rounded-lg p-2 outline-pink-500" required>
    <option value="">-- Choose --</option>
    <option value="gift">Gifts</option> 
       <option value="hamper">Hampers</option> <option value="gift-cards">Gift Cards</option>
</select>
          </div>

          <div class="mb-4" id="category_container"> <label class="block text-sm font-medium mb-1">Category</label>
    <select name="level2" id="level2" onchange="updateLevel3()" class="w-full border p-2 rounded">
        <option value="">-- Choose Category --</option>
    </select>
</div>

<div class="mb-4" id="sub_category_container"> <label class="block text-sm font-medium mb-1">Sub-category</label>
    <select name="level3" id="level3" class="w-full border p-2 rounded">
        <option value="">-- Choose Sub-category --</option>
    </select>
</div>

          <div>
            <label class="block mb-1 font-semibold">Product Name</label>
            <input type="text" name="prodName" id="prodName" class="w-full border rounded-lg p-2" required>
          </div>

          <div>
            <label class="block mb-1 font-semibold">Price (₹)</label>
            <input type="number" name="prodPrice" id="prodPrice" class="w-full border rounded-lg p-2" required>
           
          </div>
          <div>
    <label class="block mb-1 font-semibold">Stock Quantity</label>
    <input type="number" name="prodStock" id="prodStock" class="w-full border rounded-lg p-2" placeholder="Ex: 50" required>
</div>
        

<div class="mb-4">
    <label class="block text-sm font-semibold mb-1 text-gray-700">Product Image</label>
    <input type="file" name="prodImage" id="prodImage" class="w-full border rounded-lg p-2" accept="image/*">
    
    <input type="hidden" name="prodLargeBase64" id="prodLargeBase64">
    <input type="hidden" name="prodThumbnail" id="prodThumbnail">
    
    <input type="hidden" name="realFileName" id="realFileName"> 
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Product Status</label>
    <select name="status" class="w-full p-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-300 outline-none bg-white">
        <option value="Available">Available (સ્ટોકમાં છે)</option>
        <option value="Not Available">Not Available (સ્ટોક ખાલી)</option>
        <option value="Discontinue">Discontinue (બંધ કરી દેવી)</option>
    </select>
</div>
          <div class="col-span-2 border-t pt-4">
    <label class="block text-sm font-medium mb-3 text-gray-700">Applicable Occasions</label>
    
    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
        
        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="birthday" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Birthday</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="anniversary" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Anniversary</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="festival" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Festival</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="flowers&cake" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Flowers & Cake</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="wedding" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Wedding</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer group">
            <input type="checkbox" name="occasion[]" value="customgifts" class="w-4 h-4 rounded text-pink-500 border-gray-300 focus:ring-pink-500">
            <span class="group-hover:text-pink-600">Custom Gifts</span>
        </label>
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
        <label class="flex items-center gap-2 cursor-pointer group border-l pl-4 border-pink-200">
    <input type="checkbox" name="occasion[]" value="all" id="selectAllOccasions" onclick="toggleAllOccasions(this)" class="w-4 h-4 rounded text-blue-600 border-gray-300 focus:ring-blue-500">
    <span class="font-bold text-blue-600 group-hover:text-blue-800">All Occasions</span>
</label>
</div>
    </div>
</div>
          <div class="col-span-2">
            <label class="block mb-1 font-semibold">Description</label>
            <textarea name="prodDesc" id="prodDesc" class="w-full border rounded-lg p-2" rows="2"></textarea>
          </div>

          <div class="col-span-2 text-right space-x-2">
            <button type="button" id="cancelBtn" onclick="resetForm()" class="hidden bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Cancel</button>
            <button type="submit" id="submitBtn" class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">Add Product</button>
          </div>
        </form>
      </div>
      
      <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <h3 class="p-4 font-bold text-pink-600 border-b">Inventory</h3>
        <table class="w-full text-left border-collapse">
          <thead class="bg-pink-600 text-white text-sm">
            <tr>
              <th class="p-3">Image</th>
              <th class="p-3">Name</th>
              <th class="p-3">Price</th>
              <th class="p-3">Stock</th>
              <th class="p-3">Type</th>
              <th class="p-3">Status</th>
              <th class="p-3">Actions</th>
            </tr>
          </thead>
          <tbody>
  @isset($products)
    @foreach($products as $product)
      <tr class="border-b hover:bg-gray-50 text-sm product-row" 
          data-type="{{ $product->type }}" 
          data-category="{{ $product->category }}" 
          data-subcategory="{{ $product->sub_category }}" 
          data-occasion="{{ is_array($product->occasion) ? implode(',', $product->occasion) : $product->occasion }}">
          
        <td class="hidden export-data">{{ $product->id }}</td> 

        <td class="px-4 py-3">
          <div class="flex items-center gap-3">
            <img src="{{ asset($product->thumbnail ?? $product->image) }}" class="w-12 h-12 object-cover rounded shadow">
          </div>
        </td>

        <td class="p-3 font-medium prod-name export-data">{{ $product->name }}</td>
        <td class="hidden export-data">{{ asset($product->image) }}</td>
    <td class="hidden export-data">{{ asset($product->thumbnail) }}</td>
        <td class="p-3 text-pink-600 font-bold export-data">₹{{ $product->price }}</td>
        
        <td class="p-3 export-data">
    @if($product->stock <= 5)
        <span class="text-red-600 font-bold italic">
            Low Stock: {{ $product->stock }}
        </span>
    @else
        <span class="text-green-600">
            In Stock: {{ $product->stock }}
        </span>
    @endif
</td>

        <td class="p-3 export-data">{{ $product->type }}</td>
        <td class="p-3">
    @if($product->status == 'Available')
        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Available</span>
    @elseif($product->status == 'Not Available')
        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Not Available</span>
    @else
        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Discontinued</span>
    @endif
</td>
        <td class="hidden export-data">{{ $product->description }}</td> 
        <td class="hidden export-data">{{ $product->category }}</td> 
        <td class="hidden export-data">
        {{ is_array($product->occasion) ? implode(', ', $product->occasion) : $product->occasion }}
    </td>
        <td class="hidden export-data">{{ $product->sub_category }}</td> 
       

        <td class="p-3">
          <div class="flex items-center gap-3">
            <button onclick='editProduct(@json($product))' class="text-blue-600 hover:text-blue-800">
                <i class="fa-solid fa-pen-to-square"></i>
            </button>
            <button onclick="deleteProduct({{ $product->id }})" class="text-red-600 hover:text-red-800">
    <i class="fa-solid fa-trash"></i>
</button>
            </div>
        </td>
      </tr>
    @endforeach
  @endisset
  <div id="noDataMessage" class="hidden flex flex-col items-center justify-center py-10">
    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" class="w-24 opacity-50 mb-4" alt="No data">
    <p class="text-gray-500 font-medium text-lg">Oops! No products match your filter.</p>
    <button onclick="resetFilterss()" class="mt-2 text-pink-600 hover:underline text-sm">
    Clear all filters
</button>
</div>
</tbody>
        </table>
      </div>
      </div>
  </main>
</div>

<script>
// ૧. મોડલ ખોલવા અને બંધ કરવા માટે
function openFilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
}

function closeFilterModal() {
    document.getElementById('filterModal').classList.add('hidden');
}

// ૨. ફિલ્ટર એપ્લાય કરવાનું મેઈન લોજિક
// ફિલ્ટર એપ્લાય કરવાનું મેઈન લોજિક
function applyFilters() {
    // મોડલમાંથી વેલ્યુ મેળવો
    const nameInput = document.getElementById("modalSearchName").value.toLowerCase().trim();
    const typeInput = document.getElementById("modalFilterType").value.toLowerCase().trim();
    const catInput = document.getElementById("modalFilterCat").value.toLowerCase().trim();
    const subInput = document.getElementById("modalFilterSubCat").value.toLowerCase().trim();
    const occasionInput = document.getElementById("modalFilterOccasion").value.toLowerCase().trim();

    let visibleCount = 0;
    const tableRows = document.querySelectorAll(".product-row");
    
    tableRows.forEach(row => {
        // ટેબલ રો માંથી ડેટા મેળવો
        const pName = row.querySelector(".prod-name").innerText.toLowerCase().trim();
        const pType = (row.getAttribute("data-type") || "").toLowerCase().trim();
        const pCat = (row.getAttribute("data-category") || "").toLowerCase().trim();
        const pSub = (row.getAttribute("data-subcategory") || "").toLowerCase().trim();
        const pOccasion = (row.getAttribute("data-occasion") || "").toLowerCase().trim();

        // દરેક ફિલ્ડ માટે કન્ડિશન ચેક કરો
        const matchesName = nameInput === "" || pName.includes(nameInput);
        const matchesType = typeInput === "" || pType === typeInput;
        const matchesCat = catInput === "" || pCat === catInput;
        const matchesSub = subInput === "" || pSub === subInput;
        const matchesOccasion = occasionInput === "" || pOccasion.includes(occasionInput);

        // જો બધી કન્ડિશન સાચી હોય તો જ રો બતાવો
        if (matchesName && matchesType && matchesCat && matchesSub && matchesOccasion) {
            row.style.display = "";
            visibleCount++; // એક પ્રોડક્ટ મળી
        } else {
            row.style.display = "none";
        }
    });
    // મેસેજ બતાવવાનું લોજિક
    const noDataMsg = document.getElementById("noDataMessage");
    const tableElement = document.querySelector("table");

    if (visibleCount === 0) {
        noDataMsg.classList.remove("hidden"); // મેસેજ બતાવો
        tableElement.classList.add("hidden"); // ટેબલ છુપાવો
    } else {
        noDataMsg.classList.add("hidden");    // મેસેજ છુપાવો
        tableElement.classList.remove("hidden"); // ટેબલ બતાવો
    }
    closeFilterModal();
}
function resetFilterss() {
    // આ કોડ આખું પેજ ફરીથી લોડ (Refresh) કરશે
    window.location.reload();
}
// ૩. ફિલ્ટર ક્લિયર કરવા માટે
function resetFilters() {
    // 1. બધા જ ઇનપુટ્સ અને ડ્રોપડાઉન ક્લિયર કરો
    document.getElementById("modalSearchName").value = "";
    document.getElementById("modalFilterType").value = "";
    document.getElementById("modalFilterOccasion").value = "";
    
    // Category અને Sub-category ડ્રોપડાઉન રિસેટ કરો
    const catSelect = document.getElementById("modalFilterCat");
    const subCatSelect = document.getElementById("modalFilterSubCat");
    
    if (catSelect) catSelect.innerHTML = '<option value="">-- Choose Category --</option>';
    if (subCatSelect) subCatSelect.innerHTML = '<option value="">-- Choose Sub-category --</option>';

    // 2. ટેબલની બધી જ રો (Rows) ને ફરીથી બતાવો
    const tableRows = document.querySelectorAll(".product-row");
    tableRows.forEach(row => {
        row.style.display = ""; 
    });

    // 3. "No Data Message" છુપાવો અને ટેબલ બતાવો
    const noDataMsg = document.getElementById("noDataMessage");
    const inventoryTable = document.querySelector("table");

    if (noDataMsg) {
        noDataMsg.classList.add("hidden"); // મેસેજ છુપાવો
        noDataMsg.style.display = "none";  // સેફ્ટી માટે display none પણ કરો
    }
    
    if (inventoryTable) {
        inventoryTable.classList.remove("hidden"); // ટેબલ બતાવો
        inventoryTable.style.display = "table";    // ટેબલને પાછું ટેબલ ફોર્મેટમાં બતાવો
    }

    // 4. ફિલ્ટર મોડલ બંધ કરો
    closeFilterModal();
}

// જો કોઈ એક ચેકબોક્સ અન-ટીક કરે, તો "All" વાળું બોક્સ પણ ઓટોમેટિક અન-ટીક થઈ જવું જોઈએ
document.querySelectorAll('input[name="occasion[]"]').forEach(cb => {
    cb.addEventListener('change', () => {
        const allBox = document.getElementById('selectAllOccasions');
        const total = document.querySelectorAll('input[name="occasion[]"]').length;
        const checked = document.querySelectorAll('input[name="occasion[]"]:checked').length;
        
        if (allBox) {
            allBox.checked = (total === checked);
        }
    });
});
  function toggleProductForm() {
        const container = document.getElementById('productFormContainer');
        const toggleBtn = document.getElementById('toggleBtn');
        const formTitle = document.getElementById('formTitle');
        
        if (container.classList.contains('hidden')) {
            container.classList.remove('hidden');
            toggleBtn.innerHTML = '<i class="fa-solid fa-minus"></i> Hide Form';
            toggleBtn.classList.replace('bg-pink-600', 'bg-gray-600');
        } else {
            container.classList.add('hidden');
            toggleBtn.innerHTML = '<i class="fa-solid fa-plus"></i> Add New Product';
            toggleBtn.classList.replace('bg-gray-600', 'bg-pink-600');
            resetForm(); // બંધ કરતી વખતે ડેટા સાફ થઈ જાય
        }
    }

    // ૨. પ્રોડક્ટ એડિટ કરવા માટેનું ફંક્શન
    function editProduct(product) {
    // ૧. જો ફોર્મ છુપાયેલું હોય તો ખોલી નાખો
    const container = document.getElementById('productFormContainer');
    if (container && container.classList.contains('hidden')) {
        toggleProductForm();
    }

    // ૨. ટાઈટલ અને બટનનું લખાણ બદલો
    document.getElementById("formTitle").innerText = "Edit Product";
    document.getElementById("submitBtn").innerText = "Update Product";

    // ૩. ફોર્મની Action અને Method બદલો
    const form = document.getElementById("productForm");
    form.action = "/admin-products/" + product.id; 
    document.getElementById("methodField").value = "PUT";

    // ૪. બેઝિક વિગતો ભરો
    document.getElementById("prodName").value = product.name;
    document.getElementById("prodPrice").value = product.price;
    document.getElementById("prodDesc").value = product.description || "";
    
    // ૫. Select Type (Level 1) સેટ કરો
    // ચેક કરો કે તમારા DB માં 'category' માં શું સ્ટોર થાય છે
    let l1Value = product.type;
    document.getElementById("level1").value = l1Value;
    
    // ૬. ડાયનેમિક કેટેગરી લોડિંગ (મહત્વનો ફેરફાર)
    // પેલા Level 2 ના ઓપ્શન્સ બનાવો અને પછી વેલ્યુ સેટ કરો
    updateLevel2(product.category); 
updateLevel3(product.sub_category);
    // ૭. Occasions (Checkboxes) લોજિક
    document.querySelectorAll('input[name="occasion[]"]').forEach(cb => cb.checked = false);

    if (product.occasion) {
        let selected = [];
        if (product.occasion === 'all') {
            document.querySelectorAll('input[name="occasion[]"]').forEach(cb => cb.checked = true);
        } else {
            // જો ડેટા String હોય તો split કરો, જો Array હોય તો સીધું વાપરો
            selected = Array.isArray(product.occasion) ? product.occasion : product.occasion.split(',');
            selected.forEach(val => {
                let checkbox = document.querySelector(`input[name="occasion[]"][value="${val.trim()}"]`);
                if (checkbox) checkbox.checked = true;
            });
        }
    }
    
    // પેજને ઉપર સ્ક્રોલ કરો
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?')) {
        fetch(`/admin-products/${productId}`, { 
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload(); 
            } else {
                alert('Something went wrong while deleting the product.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
function toggleSettings(){
  document.getElementById('settingsMenu').classList.toggle('hidden');
}

const productStructure = {
  "gift": {
    "Chocolate": ["Dark Chocolate", "Milk Chocolate"],
    "Cake": ["Chocolate Cake", "Butterscotch Cake"],
    "Flowers": ["Rose Bouquet", "Mixed Flower"],
    "Teddy": ["Small Teddy", "Big Teddy"],
    "Accessories": ["Wallet", "Belt", "Sunglasses"],
    "Personalized": ["Photo Mug", "Photo Frame"]
  },
  "hamper": {
    "Chocolate Hamper": ["Chocolate Box", "Premium Chocolate"],
    "Dryfruit Hamper": ["Classic Dryfruit", "Premium Dryfruit"],
    "Flower Hamper": ["Rose Hamper", "Mixed Hamper"],
    "Sweet Hamper": ["Indian Sweets", "Dry Cake"]
  }
};

// મોડલ માટે કેટેગરી અપડેટ કરવા
function updateModalLevel2() {
    const type = document.getElementById("modalFilterType").value;
    const catSelect = document.getElementById("modalFilterCat");
    catSelect.innerHTML = '<option value="">-- Choose Category --</option>';
    
    if (type && productStructure[type]) {
        Object.keys(productStructure[type]).forEach(cat => {
            catSelect.innerHTML += `<option value="${cat}">${cat}</option>`;
        });
    }
}

function updateModalLevel3() {
    const type = document.getElementById("modalFilterType").value;
    const cat = document.getElementById("modalFilterCat").value;
    const subSelect = document.getElementById("modalFilterSubCat");
    subSelect.innerHTML = '<option value="">-- Choose Sub-category --</option>';

    if (type && cat && productStructure[type][cat]) {
        productStructure[type][cat].forEach(sub => {
            subSelect.innerHTML += `<option value="${sub}">${sub}</option>`;
        });
    }
}

// સુધારેલું Reset Filter ફંક્શન
function resetFilters() {
    document.getElementById("modalSearchName").value = "";
    document.getElementById("modalFilterType").value = "";
    document.getElementById("modalFilterCat").value = "";
    document.getElementById("modalFilterSubCat").value = "";
    document.getElementById("modalFilterOccasion").value = "";
    
    // ટેબલ રિસેટ કરવા
    const tableRows = document.querySelectorAll("tbody tr");
    tableRows.forEach(row => row.style.display = "");
}



// ૧. મેઈન ફોર્મ માટે Category અપડેટ કરવા
// ૧. કેટેગરી અપડેટ કરવા માટે
function updateLevel2(selectedVal = "") {
  const l1 = document.getElementById("level1").value;
  const l2Select = document.getElementById("level2");
  const l3Select = document.getElementById("level3");
  const catContainer = document.getElementById("category_container");
  const subCatContainer = document.getElementById("sub_category_container");
  
  l2Select.innerHTML = '<option value="">-- Choose Category --</option>';
  l3Select.innerHTML = '<option value="">-- Choose Sub-category --</option>';

  if (l1 === "gift-cards") {
    catContainer.classList.add("hidden");
    subCatContainer.classList.add("hidden");
    return; 
  } else {
    catContainer.classList.remove("hidden");
    subCatContainer.classList.remove("hidden");
  }

  if (l1 && productStructure[l1]) {
    Object.keys(productStructure[l1]).forEach(cat => {
      // જો એડિટ મોડ હોય તો selectedVal ચેક થશે
      const isSelected = (cat === selectedVal) ? 'selected' : '';
      l2Select.innerHTML += `<option value="${cat}" ${isSelected}>${cat}</option>`;
    });
  }
}

// ૨. સબ-કેટેગરી અપડેટ કરવા માટે
function updateLevel3(selectedVal = "") {
  const l1 = document.getElementById("level1").value;
  const l2 = document.getElementById("level2").value;
  const l3Select = document.getElementById("level3");
  
  l3Select.innerHTML = '<option value="">-- Choose Sub-category --</option>';

  if (l1 && l2 && productStructure[l1][l2]) {
    productStructure[l1][l2].forEach(sub => {
      const isSelected = (sub === selectedVal) ? 'selected' : '';
      l3Select.innerHTML += `<option value="${sub}" ${isSelected}>${sub}</option>`;
    });
  }
}

// ૩. ફોર્મ રિસેટ કરવા માટે (આ પ્રોપર ક્લીન કરશે)
//function resetForm() {
    //document.getElementById("productForm").reset();
    //document.getElementById("productForm").action = "{{ route('products.store') }}";
    //document.getElementById("methodField").value = "POST";
    //document.getElementById("formTitle").innerText = "Add New Product";
   // document.getElementById("submitBtn").innerText = "Add Product";
    
    // ડ્રોપડાઉન અને કન્ટેનર રિસેટ
    //document.getElementById("category_container").classList.remove("hidden");
    //document.getElementById("sub_category_container").classList.remove("hidden");
    //document.getElementById("level2").innerHTML = '<option value="">-- Choose Category --</option>';
  //  document.getElementById("level3").innerHTML = '<option value="">-- Choose Sub-category --</option>';
//}




// Reset Form માં પાછું POST કરી દેવું
function resetForm() {
    const form = document.getElementById("productForm");
    form.reset();
    delete form.dataset.processed; // આ લાઈન ખાસ ઉમેરો
    
    document.getElementById("methodField").value = "POST";
    document.getElementById("formTitle").innerText = "Add New Product";
    document.getElementById("submitBtn").innerText = "Add Product";
    document.getElementById("submitBtn").disabled = false;
}

// --- Modal Logic ---
function openFilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
}

function closeFilterModal() {
    document.getElementById('filterModal').classList.add('hidden');
}


// --- Export CSV Logic ---
function exportToCSV() {
    let rows = document.querySelectorAll("table tr");
    let csv = [];
    
    // હેડર લાઈન જાતે સેટ કરો (તમારા DB ફિલ્ડ મુજબ)
    csv.push('"ID","Name","Image_URL","Thumbnail_URL","Price","Stock","Type","Description","Category","Occasion","Sub-Category"');

    // ડેટા રો માટે લૂપ
    for (let i = 1; i < rows.length; i++) { 
        if (rows[i].style.display === "none") {
            continue; 
        }
        // i=1 થી શરૂ જેથી જૂનું હેડર સ્કીપ થાય
        let rowData = [];
        // માત્ર 'export-data' ક્લાસ વાળા જ સેલ લેશે
        let cols = rows[i].querySelectorAll(".export-data");
        
        if (cols.length > 0) {
            cols.forEach(col => {
                let data = col.innerText.trim();
                rowData.push('"' + data.replace(/"/g, '""') + '"');
            });
            csv.push(rowData.join(","));
        }
    }
    if (csv.length <= 1) {
        alert("No filtered data to export!");
        return;
    }
    
    
    let csvContent = "\ufeff" + csv.join("\n"); // Excel માં ગુજરાતી/સ્પેશિયલ કેરેક્ટર માટે BOM ઉમેર્યું
    let csvFile = new Blob([csvContent], {type: "text/csv;charset=utf-8;"});
    let downloadLink = document.createElement("a");
    downloadLink.download = "Product_Database_Export.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.click();
}

// --- Report (PDF/HTML) Logic ---
function generatePDFReport() {
    // આ ફંક્શન બ્રાઉઝરની પ્રિન્ટ વિન્ડો ખોલશે જે PDF તરીકે સેવ કરવાનો ઓપ્શન આપે છે
    // પ્રિન્ટમાં ફક્ત ટેબલ દેખાય તે માટે CSS અગાઉ આપેલું છે
    window.print();
}
</script>
<div id="filterModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-96 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h3 class="text-xl font-bold text-pink-600">Filter Products</h3>
            <button onclick="closeFilterModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700">Search Product Name</label>
                <input type="text" id="modalSearchName" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-pink-500 outline-none" placeholder="Enter product name...">
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700">Select Type</label>
                <select id="modalFilterType" onchange="updateModalLevel2()" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-pink-500 outline-none">
    <option value="">-- Choose Type --</option>
    <option value="gift">Gifts</option>   
     <option value="hamper">Hampers</option> <option value="gift-cards">Gift Cards</option>
</select>
            </div>

            <div id="modal_cat_container">
                <label class="block text-sm font-semibold mb-1 text-gray-700">Category</label>
                <select id="modalFilterCat" onchange="updateModalLevel3()" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-pink-500 outline-none">
                    <option value="">-- Choose Category --</option>
                </select>
            </div>

            <div id="modal_subcat_container">
                <label class="block text-sm font-semibold mb-1 text-gray-700">Sub-category</label>
                <select id="modalFilterSubCat" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-pink-500 outline-none">
                    <option value="">-- Choose Sub-category --</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700">Occasion</label>
                <select id="modalFilterOccasion" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-pink-500 outline-none">
                    <option value="">-- Choose Occasion --</option>
                    <option value="birthday">Birthday</option>
                    <option value="anniversary">Anniversary</option>
                    <option value="festival">Festival</option>
                    <option value="wedding">Wedding</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <button onclick="resetFilters()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Clear All</button>
            <button onclick="applyFilters()" class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md hover:bg-pink-700">Apply Filter</button>
        </div>
    </div>
</div>
</body>
</html>

<script>
  // ઈમેજ પ્રોસેસ કરવાનું ફંક્શન
  async function processImage(file, targetWidth, targetHeight, quality) {
    return new Promise((resolve) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (event) => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                // આ લાઈન ડાયમેન્શન બદલવા માટે જરૂરી છે
                canvas.width = targetWidth; 
                canvas.height = targetHeight;
                
                const ctx = canvas.getContext('2d');
                // આ ઈમેજને તમે આપેલી સાઈઝમાં ફિટ કરશે
                ctx.drawImage(img, 0, 0, targetWidth, targetHeight);
                
                resolve(canvas.toDataURL('image/jpeg', quality));
            };
        };
    });
}
// ફોર્મ સબમિટ વખતે ઈમેજ પ્રોસેસિંગ
// admin-product.blade.php માં નીચે રહેલા Script ટેગમાં સુધારો
document.getElementById('productForm').addEventListener('submit', async function(e) {
    const imageInput = document.getElementById('prodImage');
    const largeInput = document.getElementById('prodLargeBase64');
    const thumbInput = document.getElementById('prodThumbnail');
    const realFileNameInput = document.getElementById('realFileName'); // આ નવી લાઈન
    const submitBtn = document.getElementById('submitBtn');

    if (imageInput.files.length > 0 && !this.dataset.processed) {
        e.preventDefault(); 
        
        const file = imageInput.files[0];
        
        // ફાઈલનું અસલી નામ હિડન ઈનપુટમાં સેટ કરો
        if(realFileNameInput) realFileNameInput.value = file.name; 

        submitBtn.innerText = "Processing..."; 
        submitBtn.disabled = true;

        try {
            // ... બાકીનો ઈમેજ પ્રોસેસિંગ કોડ જેમ છે તેમ ...
            const mainImageBase64 = await processImage(file, 600, 600, 0.7);
            if(largeInput) largeInput.value = mainImageBase64;

            const thumbImageBase64 = await processImage(file, 300, 300, 0.6);
            if(thumbInput) thumbInput.value = thumbImageBase64;

            this.dataset.processed = "true";
            this.submit(); 
        } catch (error) {
            console.error("Error:", error);
            submitBtn.disabled = false;
        }
    } 
});
</script>