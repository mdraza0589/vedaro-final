@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
		<link rel="stylesheet" href="{{ asset('/assets/css/ourCollectionHome.css') }}">
        <link rel="stylesheet" href="{{ asset('/assets/css/limitedEdition.css') }}">
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "Elegant Gold Ring",
  "image": [
    "https://www.vedaro.com/images/products/gold-ring.jpg"
  ],
  "description": "Handcrafted elegant gold ring from Vedaro with timeless design.",
  "sku": "RING-001",
  "brand": {
    "@type": "Brand",
    "name": "Vedaro"
  },
  "offers": {
    "@type": "Offer",
    "url": "https://www.vedaro.com/rings/elegant-gold-ring",
    "priceCurrency": "INR",
    "price": "4999",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition"
  }
}
</script>

<div class="container-fluid-shop">
    <!-- Breadcrumb -->
    <div class="row">
        <div class="col-12">
            <h6 class="breadcrumb-text">
                Home > Product
            </h6>
        </div>
    </div>

    <!-- Sidebar (commented out) -->
    <!-- 
    <aside class="col-md-3">
        <div class="p-3 border rounded bg-light">
            <h5 class="mb-4 text-uppercase text-center" style="font-weight: bold; color: #b08d57;">Jewellery Categories</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="{{route('shop')}}" class="text-decoration-none text-dark">All Category Products</a>
                    <span class="badge bg-warning text-dark rounded-pill">New</span>
                </li>
                @foreach($categories as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('product.show', ['id' => $cat->id]) }}" class="text-decoration-none text-dark">
                            {{ $cat->name }}
                        </a>
                        <span class="badge bg-warning text-dark rounded-pill">New</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
    -->

    <!-- Banner -->
    <div class="collection-banner mb-4">
        <img src="https://cdn.pixabay.com/photo/2015/10/01/15/14/beads-967179_1280.jpg" 
             alt="Collection Banner" 
             class="banner-img">
    </div>

    <!-- Sort Button -->
    <div class="mb-3 text-start">
        <button class="sort-btn">
            <div>Sort by</div>
            <i class="fa-solid fa-sort"></i>
        </button>
    </div>

    <!-- Title -->
    <div class="row">
        <div class="col-12">
            <h4 class="section-title">
                @if(request('category'))
                    {{ $currentCategoryName ?? 'Selected Category' }} Products
                @endif
            </h4>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="row row-cols-2 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($products as $product)

        <!-- Old product card (commented out for reference) -->
        <!--
        <div class="col all-cards">
            <a href="{{ url('/product_details/' . urlencode($product->productName)) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm position-relative">
                    <img src="{{ asset('storage/products/' . $product->image1) }}" 
                         alt="{{ $product->productName }}" 
                         class="img-front">

                    <div class="card-body text-start">
                        <h6 class="card-title text-uppercase" style="color:#b08d57; font-size:14px;">
                            {{ $product->name }}
                        </h6>
                        <p class="small text-dark fw-bold mb-2">
                            ₹{{ number_format($product->price, 2) }} /- 
                        </p>
                    </div>

                    <div class="card-footer border-0 d-flex gap-2 w-100">
                        @if($product->current_stock > 0)
                            @if($product->add_timer && $product->timer_end_at && now()->lt($product->timer_end_at))
                            @else
                                <div class="d-flex gap-2 w-100">
                                    <form id="purchaseButtons-{{ $product->id }}" class="w-100">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="product_qty" value="1">
                                        <button type="submit" class="add-to-cart btn btn-outline-dark w-100 btn-sm">
                                            Add Cart
                                        </button>
                                    </form>
                                    <form action="{{ route('checkout.single', $product->id) }}" method="GET" class="w-100">
                                        <button type="submit" class="btn btn-dark w-100 btn-sm">
                                            Buy Now
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <form action="{{ url('/product_details/' . urlencode($product->productName)) }}" method="GET" class="w-100">
                                <button type="submit" class="btn btn-warning w-100 btn-sm">
                                    Prebook on WhatsApp
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($product->total_stock && $product->add_timer && $product->timer_end_at)
                        <div class="timer-container" id="timer-{{ $product->id }}"
                             data-end-time="{{ \Carbon\Carbon::parse($product->timer_end_at)->timestamp }}">
                            <div class="timer-part">
                                <span class="timer-value days">00</span>
                                <span class="timer-label">Days</span>
                            </div>
                            <div class="timer-part">
                                <span class="timer-value hours">00</span>
                                <span class="timer-label">Hrs</span>
                            </div>
                            <div class="timer-part">
                                <span class="timer-value minutes">00</span>
                                <span class="timer-label">Mins</span>
                            </div>
                            <div class="timer-part">
                                <span class="timer-value seconds">00</span>
                                <span class="timer-label">Secs</span>
                            </div>
                        </div>
                    @endif
                </div>
            </a>
        </div>
        -->

        <!-- New responsive card -->
        <div class="col">
            <div class="card h-100">
                <div class="card-img-wrapper">
                    <img src="{{ asset('storage/products/' . $product->image1) }}" alt="{{ $product->productName }}">
                    <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                </div>
                <h3>{{ $product->name ?? 'Product' }}</h3>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
            </div>
        </div>

        @empty
        <div class="col-12">
            <p class="text-muted">No products found in this category.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Styling -->
<style>
.container-fluid-shop {
  max-width: 1200px;
  margin: auto;
  padding: 20px;
}

/* Breadcrumb */
.breadcrumb-text {
  text-align: left;
  font-size: 12px;
  margin-bottom: 15px;
  color: #666;
}

/* Banner */
.collection-banner .banner-img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 20px;
}

/* Sort button */
.sort-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 14px;
  background-color: #f4efe1;
  border: 1px solid #2c3b32;
  border-radius: 8px; 
  color: #2c3b32; 
  font-size: 14px;
  font-family: "MyCustomFont", sans-serif;
  cursor: pointer;
  transition: all 0.3s ease;
}
.sort-btn i { font-size: 10px; }
.sort-btn:hover { background-color: #e9e4d6; }

/* Section Title */
.section-title {
  color: #b08d57;
  font-weight: bold;
  text-transform: uppercase;
  margin-bottom: 20px;
}

/* Cards */
.card {
  background-color: transparent;
  border: none;
  width: 100%;
  cursor: pointer;
}
.card img {
  width: 100%;
  height: 230px;
  border-radius: 10px;
  object-fit: cover;
  display: block;
}
.card h3 {
  font-size: 16px;
  margin: 10px 0 5px;
  color: #2c3b32;
  font-weight: 500;
}

/* Wishlist icon */
.wishlist {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #e3efd39c;
  border-radius: 50%;
  padding: 8px;
  font-size: 14px;
  color: #444;
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  width: 30px;
  height: 30px;
  display: flex;
  justify-content: center;
  align-items: center;
}
.card-img-wrapper {
  position: relative;
}

/* Timer */
.timer-container {
  width: 100%;
  padding: 0.5rem;
  grid-template-columns: repeat(4, 1fr);
  gap: 0.5rem;
  text-align: center;
  display: grid;
  position: absolute;
  bottom: 8px;
  z-index: 9;
  border: none !important;
  backdrop-filter: blur(20px);
}
.timer-part {
  display: flex;
  flex-direction: column;
  align-items: center;
  background: #ffffffad;
}
.timer-value {
  font-size: 1rem;
  font-weight: 700;
  color: #6b46c1;
}
.timer-label {
  font-size: 0.65rem;
  text-transform: uppercase;
  color: #b7791f;
  letter-spacing: 0.05em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .card img { height: 180px; }
  .card h3 { font-size: 14px; }
}
</style>

<!-- Scripts -->
<script>
    function updateCountdownTimers() {
    const now = new Date().getTime();
    document.querySelectorAll('.timer-container').forEach(timerContainer => {
        const productId = timerContainer.id.replace('timer-', '');
        const endTimeAttribute = timerContainer.dataset.endTime;
        const addToCartButton = document.getElementById(`add-to-cart-${productId}`);

        if (!endTimeAttribute) {
            timerContainer.style.display = 'none';
            if (addToCartButton) addToCartButton.style.display = 'flex';
            return;
        }

        const endTime = parseInt(endTimeAttribute) * 1000;
        const distance = endTime - now;

        if (distance < 0) {
            timerContainer.style.display = 'none';
            if (addToCartButton) addToCartButton.style.display = 'flex';
        } else {
            timerContainer.style.display = 'grid';
            if (addToCartButton) addToCartButton.style.display = 'none';

            const days = Math.floor(distance / (1000*60*60*24));
            const hours = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
            const minutes = Math.floor((distance % (1000*60*60)) / (1000*60));
            const seconds = Math.floor((distance % (1000*60)) / 1000);

            timerContainer.querySelector('.days').textContent = String(days).padStart(2,'0');
            timerContainer.querySelector('.hours').textContent = String(hours).padStart(2,'0');
            timerContainer.querySelector('.minutes').textContent = String(minutes).padStart(2,'0');
            timerContainer.querySelector('.seconds').textContent = String(seconds).padStart(2,'0');
        }
    });
}
updateCountdownTimers();
setInterval(updateCountdownTimers, 1000);
</script>

<script>
$(document).on('submit', 'form[id^="purchaseButtons-"]', function(e) {
    e.preventDefault();
    let form = $(this);
    let formData = form.serialize();
    $.ajax({
        type: "POST",
        url: "{{ route('cart.add') }}",
        data: formData,
        success: function(response) {
            Swal.fire({ icon:'success', title:'Added!', text: response.message ?? 'Product added to cart.', timer:1500, showConfirmButton:false });
            updateCartCount();
        },
        error: function(xhr) {
            Swal.fire({ icon:'error', title:'Oops...', text: xhr.responseJSON?.message ?? 'Something went wrong!' });
        }
    });
});
function updateCartCount() {
    $.ajax({
        url: "{{ route('cart.count') }}",
        type: "GET",
        success: function(data) { $('#cart-count').text(data.count); }
    });
}
</script>
@endsection
