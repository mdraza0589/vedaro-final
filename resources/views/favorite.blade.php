@extends('layouts.main')

@section('content')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('/assets/css/ourCollectionHome.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/limitedEdition.css') }}">


<style>
/* #0f2a1d -dark ...... #f2ecdd - light */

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
  color: ##0f2a1d;
  font-weight: bold;
  text-transform: uppercase;
  margin: 20px 0;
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

.favorite-grid {
  display: grid;
  gap: 1.5rem; /* spacing between items */
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
}

.btn-favorite{
    width: 100%;
    margin:10px 0 ;
}


/* Overlay background */
.sort-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.3);
  backdrop-filter: blur(5px);
  z-index: 99;
  display: none; /* hidden by default */
}

/* Popup container */
.sort-popup {
  position: absolute;
  top: 300px;  /* adjust to your navbar height */
  left: 100px;
  background: #f2ecdd;
  border-radius: 10px;
  padding: 10px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  width: 200px;
  animation: fadeIn 0.3s ease;
}

.sort-popup h6 {
  margin: 0 0 10px;
  font-size: 14px;
  font-weight: bold;
  color: #0f2a1d;
}

.sort-popup ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.sort-popup ul li {
  padding: 8px 10px;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.2s ease;
}

.sort-popup ul li:hover {
  background: #f2ecdd;
}

.sort-popup .close-btn {
  position: absolute;
  top: -24px;
  right: 10px;
  font-size: 24px;
  cursor: pointer;
  color: #0f2a1d;
  font-weight:bold;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}








/* Force exactly 6 columns on large screens */
@media (min-width: 1200px) {
  .favorite-grid {
    grid-template-columns: repeat(6, 1fr);
  }
}

/* On mobile: ensure at least 2 columns */
@media (max-width: 576px) {
  .favorite-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}


/* Responsive adjustments */
@media (max-width: 768px) {
  .card img { height: 180px; }
  .card h3 { font-size: 14px; }
}
</style>

    <section>
        <div class="container-fluid-shop">
            <!-- Breadcrumb -->
            <div class="row">
                <div class="col-12">
                    <h6 class="breadcrumb-text">
                        Home > favorite
                    </h6>
                </div>
            </div>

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
                        category name
                    </h4>
                </div>
            </div>

            <!-- favorite Grid -->
            <div class="favorite-grid">

                <!-- New responsive card -->
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-img-wrapper">
                            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="img">
                            <span class="wishlist"><i class="fa-regular fa-heart"></i></span>
                        </div>
                        <h3>Product Name</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="price">₹555-</span>
                                <span class="old-price">₹54,112.11</span>
                            </div>
                            <button class="add-to-cart btn-favorite">Add to cart</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
            <!-- Sort Popup -->
        <div class="sort-overlay" id="sortOverlay">
        <div class="sort-popup">
            <span class="close-btn" onclick="closeSortPopup()">&times;</span>
            <h6>Sort by</h6>
            <ul>
            <li>New Arrival</li>
            <li>Price: Low to High</li>
            <li>Price: High to Low</li>
            <li>Most Popular</li>
            </ul>
        </div>
        </div>


<script>
    function updateCountdownTimers() {
    const now = new Date().getTime();
    document.querySelectorAll('.timer-container').forEach(timerContainer => {
        const productId = timerContainer.id.replace('timer-', '');
        const endTimeAttribute = timerContainer.dataset.endTime;
        const addToCartButton = document.getElementById(`add-to-cart btn-favorite-${productId}`);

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
  const sortOverlay = document.getElementById('sortOverlay');
  const sortBtn = document.querySelector('.sort-btn');

  sortBtn.addEventListener('click', () => {
    sortOverlay.style.display = 'block';
  });

  function closeSortPopup() {
    sortOverlay.style.display = 'none';
  }

  // Close overlay if clicked outside popup
  sortOverlay.addEventListener('click', (e) => {
    if (e.target === sortOverlay) {
      closeSortPopup();
    }
  });
</script>

@endsection
