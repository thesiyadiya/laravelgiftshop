<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders | GiftShop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    :root { --accent: #dc3545; --soft-bg: #f8f9fa; }
    body { background-color: var(--soft-bg); font-family: 'Inter', sans-serif; }
    .order-card { background: #fff; border-radius: 15px; border: none; transition: 0.3s; margin-bottom: 20px; }
    .order-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .item-row { border-top: 1px dashed #eee; padding-top: 8px; margin-top: 8px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">Gift<span class="text-danger">Shop</span></a>
    <div class="d-flex align-items-center">
      <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Back to Home</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="fw-bold mb-4">Your Orders</h2>
  
  <div id="ordersContainer">
    @if($orders->isEmpty())
        <div class="text-center py-5">
            <h3>No orders found!</h3>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="{{ url('/gifts') }}" class="btn btn-danger rounded-pill px-4">Start Shopping</a>
        </div>
    @else
        @foreach($orders as $order)
        <div class="card order-card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span>ORDER #<b>{{ $order->id }}</b></span>
                <span class="badge status-badge 
                    {{ $order->status == 'Delivered' ? 'bg-success' : '' }}
                    {{ $order->status == 'Pending' ? 'bg-warning text-dark' : '' }}
                    {{ $order->status == 'Processing' ? 'bg-primary' : '' }}
                    {{ $order->status == 'Cancelled' ? 'bg-danger' : '' }}">
                    {{ $order->status }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                <div class="col-md-8">
    <p class="mb-1"><strong>Deliver to:</strong> {{ $order->full_name }}</p>
    <p class="mb-1"><strong>Phone:</strong> {{ $order->mobile }}</p>
    <p class="mb-2 text-muted small"><strong>Address:</strong> {{ $order->address }}</p>
    
    <div class="mt-3 border-top pt-2">
        <h6 class="fw-bold small text-muted mb-2">
            <i class="fa-solid fa-gift me-1"></i> Ordered Items:
        </h6>
        
        @foreach($order->items as $item)
    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
        <div class="d-flex align-items-center">
            
            @if($item->product)
                <img src="{{ asset($item->product->image) }}" 
                     alt="{{ $item->product->name }}" 
                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" 
                     class="me-3">
                
                <div>
                    <span class="d-block fw-bold text-dark">{{ $item->product->name }}</span>
                    <small class="text-muted">ID: #{{ $item->product_id }} | Quantity: x{{ $item->quantity }}</small>
                </div>
            @else
                <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; border-radius: 8px;">
                    <i class="fa fa-image text-muted"></i>
                </div>
                <div>
                    <span class="d-block fw-bold text-muted">Product Unavailable</span>
                </div>
            @endif

        </div>
        <span class="fw-bold text-secondary">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
    </div>
@endforeach
    </div>
</div>
                    
                    <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Total: ₹{{ number_format($order->total_amount, 2) }}</h5>
                            <p class="text-muted small">Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light border-0 py-2">
                <small class="text-primary"><i class="fas fa-truck me-1"></i> Cash on Delivery</small>
            </div>
        </div>
        @endforeach
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>