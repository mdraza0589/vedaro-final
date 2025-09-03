@extends('layouts.main')

@section('title', 'Vedaro – Elegant Jewelry Online | Shop Timeless Designs')
@section('meta_description', 'Shop handcrafted jewelry online at Vedaro. Discover elegant rings, necklaces, earrings & timeless designs crafted with premium materials and care.')

<!-- Slick Carousel CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
<link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-...your-integrity..." crossorigin="anonymous" referrerpolicy="no-referrer" />
		<link rel="stylesheet" href="{{ asset('/assets/css/header.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/ourCollectionHome.css') }}">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
		<link rel="stylesheet" href="{{ asset('/assets/css/slider.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/suggestion.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/categoryHome.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/limitedAdditionHome.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/aboutHome.css') }}">
		<link rel="stylesheet" href="{{ asset('/assets/css/featureSection.css') }}">
@section('content')
<!-- SweetAlert2 CDN -->
@if(session('success'))
<div class="success-message">
   {{ session('success') }}
</div>
@endif
@if(!Auth::check())
<div class="success_msgs_home">
   <h1>Welcome, Guest!</h1>
   <p>Please <a href="{{ route('login') }}">log in</a> to access your account.</p>
   @endif
   <button class="close-btn">X</button>
</div>
@php
$activeBanner = $banners->where('is_active', true)->first();
@endphp
@if($activeBanner)

<!-- <section class="d-flex flex-column flex-md-row h-100vh">
   {{-- Image Banner --}}
   @if($activeBanner->type === 'image')



   <div id="imageSection" class="w-100 position-relative h-100vh overflow-hidden">
      {{-- Desktop Banner Image --}}
      <img src="{{ asset('storage/products/' . $activeBanner->file_path) }}"
         class="position-absolute top-0 start-0 w-100 h-100 object-cover d-none d-md-block" alt="Banner Image">
      {{-- Mobile Banner Image --}}
      <img src="{{ asset('assets/images/mobile_home_banner_final.jpg') }}"
         class="position-absolute top-0 start-0 w-100 h-100 object-cover d-block d-md-none" alt="Mobile Banner Image">
      {{-- Banner Text and Button --}}
      <div class="position-absolute start-0 p-4 p-md-5 text-start text-white" style="z-index: 10;bottom:100px">
         <a href="#" class="btn"
            style="border-radius: 0; background-color: #2b2542; color: #fff; padding: 10px 20px; text-transform: uppercase; letter-spacing: 1px;">
         Discover Collection
         </a>
      </div>
   </div>
   @endif
   {{-- Video Banner --}}
   @if($activeBanner->type === 'video')
   <div id="videoSection" class="w-100 position-relative h-100vh">
      <video autoplay muted loop playsinline class="w-100 h-100 object-cover">
         <source src="{{ asset('storage/products/' . $activeBanner->file_path) }}" type="video/mp4">
         Your browser does not support the video tag.
      </video>
      <div class="position-absolute bottom-0 start-0 p-4 p-md-5 text-start text-white" style="z-index: 10">
         <p class="small text-uppercase mb-2">Introducing</p>
         <h2 class="display-5 fw-bold mb-4 mb-md-3">{{ $activeBanner->title }}</h2>
         <a href="#" class="btn" style="border-radius: 0; background-color: #2b2542; color: #fff; padding: 10px 20px; text-transform: uppercase; letter-spacing: 1px;">
         Discover Collection
         </a>
      </div>
   </div>
   @endif
</section> -->

<!-- <section>
            <div class="slider-container" id="slider-container">
        <div class="slider-wrapper" id="slider-wrapper">
        </div>
        <div class="dots-container" id="dots-container">
        </div>
    </div>
        </section> -->


@endif




<section>
      <div class="slider-container">
        <div class="slider" id="slider">
            <!-- Slides will be added dynamically -->
        </div>
        <div class="arrow arrow-left" id="prev"></div>
        <div class="arrow arrow-right" id="next"></div>
        <div class="pagination" id="pagination"></div>
        <div class="slide-counter" id="counter"></div>
        <div class="slider-decoration"></div>
        <div class="slider-decoration-2"></div>
    </div>
</section>


     <section class="collection-section">
        <div class="collection-header">
            <h2>Our Collection</h2>
            <p>Take a look at our new Collections</p>
        </div>

        <div class="collection-banner">
            <img src="https://cdn.pixabay.com/photo/2015/10/01/15/14/beads-967179_1280.jpg" alt="Collection Banner">
        </div>

        <div class="collection-grid">
            <div class="collection-item">
                <img src="https://picsum.photos/id/1011/400/400" alt="Product 1">
            </div>
            <div class="collection-item">
                <img src="https://picsum.photos/id/1012/400/400" alt="Product 2">
            </div>
            <div class="collection-item">
                <img src="https://picsum.photos/id/1013/400/400" alt="Product 3">
            </div>
        </div>
    </section>


<!-- Perfect match -->

     <section class="category-section">
        <div class="category-header">
            <h2>Find your Perfect Match</h2>
            <p>Shop by your choice</p>
        </div>
        <div class="category-grid">
            <div class="category-card" style="background-color: #f4e1e6;">
                <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" alt="Rings">
                <h3>Rings</h3>
            </div>
            <div class="category-card" style="background-color: #fff3e0;">
                <img src="https://cdn.pixabay.com/photo/2015/02/01/16/14/treasure-chest-619762_1280.jpg" alt="Mangalsutra">
                <h3>Mangalsutra</h3>
            </div>
            <div class="category-card" style="background-color: #e6f3f5;">
                <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="Bracelets">
                <h3>Bracelets</h3>
            </div>
            <div class="category-card" style="background-color: #e6f3f5;">
                <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" alt="Pendants">
                <h3>Pendants</h3>
            </div>
            <div class="category-card" style="background-color: #f4e1e6;">
                <img src="https://cdn.pixabay.com/photo/2015/02/01/16/14/treasure-chest-619762_1280.jpg" alt="Necklaces">
                <h3>Necklaces</h3>
            </div>
            <div class="category-card" style="background-color: #e6f3f5;">
                <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" alt="Earrings">
                <h3>Earrings</h3>
            </div>
            <div class="category-card" style="background-color: #d9c2a7;">
                <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" alt="Shop All">
                <h3>Shop All</h3>
            </div>
            <div class="category-card" style="background-color: #d9c2a7;">
                <img src="https://cdn.pixabay.com/photo/2015/02/01/16/14/treasure-chest-619762_1280.jpg" alt="Limited Edition">
                <h3>Limited Edition</h3>
            </div>
        </div>
    </section>








<section class="limited-edition">
   <div class="limited-edition-box">

      <div class="limited-edition__header">
         <h2>Limited Edition</h2>
         <p>Shop our exclusive limited edition Jewels.</p>
      </div>
      
      <div class="limited-edition__grid">
         <!-- Left large block -->
         <div class="limited-edition__large">
            <!-- Replace with image or video -->
            <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="Limited Edition" />
         </div>
         
         <!-- Right stacked blocks -->
         <div class="limited-edition__right">
            <div class="limited-edition__small">
               <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="Jewelry 1" />
            </div>
            <div class="limited-edition__small">
               <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="Jewelry 2" />
            </div>
         </div>
      </div>
   </div>
</section>


<section class="suggestions-section">
   <h2 class="header-title-suggestion">Suggestions for you</h2>

  <!-- Top row -->
  <div class="row-container">
    <div class="arrow left" onclick="moveSlide('top', -1)">&#8249;</div>
    <div class="slider-track" id="top-slider">
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
    </div>
    <div class="arrow right" onclick="moveSlide('top', 1)">&#8250;</div>
  </div>

  <!-- Bottom row -->
  <div class="row-container">
    <div class="arrow left" onclick="moveSlide('bottom', -1)">&#8249;</div>
    <div class="slider-track" id="bottom-slider">
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
      <div class="product-card">
        <img src="https://cdn.pixabay.com/photo/2014/04/28/21/59/gem-334066_1280.jpg" alt="">
        <p>Enticing petit drop earing</p>
        <p class="price">₹44,112.11</p>
      </div>
    </div>
    <div class="arrow right" onclick="moveSlide('bottom', 1)">&#8250;</div>
  </div>
</section>




<section class="px-3 py-5">
   <div class="container px-3 px-md-5">
      <div class="row align-items-center g-5">
         <div class="col-md-6">
            <p class="small text-uppercase text-muted fw-semibold mb-2">About VEDARO</p>
            <h2 class="fw-bold text-dark mb-3" style="font-size: 2rem; line-height: 1.3;">
               Sustainably Crafted,<br>
               Eternally Beautiful
            </h2>
            <p class="text-muted mb-4" style="line-height: 1.7;">
               Vedaro was founded by Bhavya Garodia, a young visionary from Rajasthan with an old soul and a deep reverence for timeless beauty. Raised amidst the spiritual richness of Indian tradition and driven by a passion for design, Bhavya envisioned a brand where purity meets purpose. Vedaro was born not just to adorn, but to tell stories — of devotion, detail, and quiet luxury. Each piece reflects his belief: that true elegance lies in simplicity, and meaning is the finest ornament.
            </p>
            <a href="/about">
            <button class="btn border border-dark text-dark text-uppercase px-4 py-2 small fw-semibold" style="transition: 0.3s;">
            About  
            </button>
            </a>
         </div>
         <div class="col-md-6 text-center imageAbout">
            <img src="{{ asset('assets/images/about/about.jpg') }}" alt="VEDARO Store" class="img-fluid rounded shadow-sm" style="max-height: 450px; object-fit: cover;">
         </div>
      </div>
   </div>
</section>



<section class="features-section">
    <div class="feature-box">
      <div class="feature-icon"><i class="fas fa-hands"></i></div>
      <div class="feature-title">Hand Crafted</div>
      <div class="feature-text">
        Every piece is designed with care and handcrafted by skilled artisans using ethically sourced silver.
      </div>
    </div>

    <div class="feature-box">
      <div class="feature-icon"><i class="fas fa-certificate"></i></div>
      <div class="feature-title">Responsible Craftsmanship</div>
      <div class="feature-text">
        We’re committed to climate action through sustainable practices and mindful material choices.
      </div>
    </div>

    <div class="feature-box">
      <div class="feature-icon"><i class="fas fa-infinity"></i></div>
      <div class="feature-title">Timeless Design</div>
      <div class="feature-text">
        Our jewelry blends traditional artistry with modern elegance, made to be worn every day or treasured for years.
      </div>
    </div>
  </section>











<!--Banner section Ends -->
<!-- <section class="carousel" aria-label="hero banner carousel" style="margin-bottom: 50px;">
   <button class="previous-button is-control">
   <span class="fas fa-angle-left" aria-hidden="true"></span>
   <span class="sr-only">Previous slide</span>
   </button>
   <div class="slides">
      @foreach ($limitedEditionBanners as $index => $banner)
      <div class="slide position-relative" role="group" aria-label="slide {{ $index + 1 }} of {{ $limitedEditionBanners->count() }}">
         <img src="{{ asset('storage/products/' . $banner->image) }}" class="background-image w-100" alt="{{ $banner->title }}" style="height: 600px; filter: brightness(0.5);">
         <div class="limited-content-overlay position-absolute top-0 start-0 w-100 h-100 d-flex text-white" style="background: rgba(0,0,0,0.6); gap: 3rem;">
            <div class="banner-text-container p-4 d-flex flex-column justify-content-center" style="flex: 1; max-width: 40%;">
               <h2 class="banner-title mb-3 fs-3rem fw-bold text-uppercase ls-2">{{ $banner->title }}</h2>
               <p class="banner-description mb-4" style="font-size: 1.5rem;">
                  {{ $banner->description ?? 'To Make It Happen!' }}
               </p>
               <a href="/limited_edition" class="btn-view-all btn btn-warning btn-lg rounded-pill px-4 py-2 fw-semibold border-0 align-self-center">View All Offers</a>
            </div>
            @if($banner->products->isNotEmpty())
            <div class="product-cards-container d-flex flex-nowrap gap-4 p-3"
               >
               @foreach($banner->products->take(5) as $product)
               <a href="{{ url('/product_details/' . urlencode($product->productName)) }}" class="product-card text-decoration-none text-white d-flex flex-column align-items-center rounded" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); transition: transform 0.3s ease, box-shadow 0.3s ease; width: 220px; padding: 1rem; overflow: hidden;">
                  <div class="img-container mb-2" style="width: 100%; height: 200px; overflow: hidden; border-radius: 1rem; position: relative;">
                     <img src="{{ asset('storage/products/' . $product->image1) }}" alt="{{ $product->productName }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                     @if($product->add_timer && $product->timer_end_at)
                     <div class="countdown-timer small fw-bold" style="z-index:9999; position:absolute;top:0px;width:100%;left: 0; background: red;" data-end-time="{{ \Carbon\Carbon::parse($product->timer_end_at)->timestamp }}">
                        <span class="time-remaining">--:--:--</span>
                     </div>
                     @endif
                  </div>
                  <h5 class="product-name mt-3 mb-2" style="font-size: 1rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin: 0; width: 100%; text-align: center;">
                     {{ $product->productName }}
                  </h5>
               </a>
               @endforeach
            </div>
            @endif
         </div>
      </div>
      @endforeach
   </div>
   <button class="next-button is-control">
   <span class="fas fa-angle-right" aria-hidden="true"></span>
   <span class="sr-only">Next slide</span>
   </button>
</section> -->
{{-- product section --}}


<!-- <section class="position-relative w-100 mb-4" style="padding: 0;">
   <button onclick="scrollToLeft()" class="btn position-absolute start-0 top-50 translate-middle-y px-2 py-2 shadow-sm" style="z-index: 10; background-color: #1c1b33; color: white;">
   <i class="fas fa-chevron-left"></i>
   </button>
   <button onclick="scrollToRight()" class="btn position-absolute end-0 top-50 translate-middle-y px-2 py-2 shadow-sm" style="z-index: 10; background-color: #1c1b33; color: white;">
   <i class="fas fa-chevron-right"></i>
   </button>
   <div id="scrollContainer" class="d-flex flex-nowrap overflow-auto scroll-smooth" style="gap: 12px; padding: 0 12px; -ms-overflow-style: none; scrollbar-width: none;">
      @foreach($products as $product)
      <a href="{{ url('/product_details/' . urlencode($product->productName)) }}" class="text-decoration-none text-dark">
         <div class="card product-card bg-white shadow-sm">
            <div class="badge-wrapper">
               @if($product->add_timer == 1)
               <span class="product-badge limited-badge">
               <i class="fas fa-star me-1"></i>
               Limited Edition
               </span>
               @endif
               <span class="product-badge {{ $product->current_stock ? 'in-stock-badge' : 'out-stock-badge' }}">
               <i class="fas {{ $product->current_stock ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
               {{ $product->current_stock ? 'In Stock' : 'Out of Stock' }}
               </span>
            </div>
            <div class="product-img-wrapper">
               <img src="{{ asset('storage/products/' . $product->image1) }}" class="img-front" alt="{{ $product->productName }}">
               @if($product->image2)
               <img src="{{ asset('storage/products/' . $product->image2) }}" class="img-back" alt="{{ $product->productName }} Hover">
               @else
               <img src="{{ asset('storage/products/' . $product->image1) }}" class="img-back" alt="{{ $product->productName }} Hover">
               @endif
               @if($product->current_stock > 0)
               <div class="lock-icon add-to-cart-btn" id="add-to-cart-{{ $product->id }}" data-product-id="{{ $product->id }}" style="{{ ($product->add_timer && $product->timer_end_at) ? 'display: none;' : '' }}">
                  <i class="fa-solid fa-lock text-white small"></i>
               </div>
               @endif
            </div>
            <div class="card-body px-2 py-3">
               <h6 class="product_name">{{ $product->productName }}</h6>
               <div class="d-flex align-items-center justify-content-between mt-2">
                  <div>
                     <span class="discountPrice fw-bold fs-6">₹{{ $product->discountPrice }}</span>
                     @if ($product->discountPercentage != 0)
                     <s class="text-muted text-dark small ms-2">₹{{ $product->price }}</s>
                     @endif
                  </div>
               </div>
               @if($product->colors)
               <div class="d-flex mb-2">
                  @foreach($product->colors as $color)
                  <span class="color-dot" style="background-color: {{ $color }}"></span>
                  @endforeach
               </div>
               @endif
            </div>
            @if($product->total_stock)
            @if($product->add_timer && $product->timer_end_at)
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
            @else
            @endif
         </div>
      </a>
      @endforeach
   </div>
</section> -->



{{-- touch section  --}}
<div class="touch_section">
   <div class="center_wr">
      <div class="touch_inner dis_fl">
         <div class="touch_inner_first">
         </div>
      </div>
   </div>
</div>
</div>
@php
$activeCategories =  $categories->where('active', true); // Get 8 active categories
@endphp
@if($activeCategories)
<!-- <div class="d-flex justify-content-end align-items-center mb-3" style="margin-right: 5px;">
   <a href="{{ route('categories_page') }}" id="toggleCategoryView" class="btn btn-outline-dark btn-sm rounded-pill px-3">
   View All Categories
   </a>
</div> -->
<!-- <section class="container-fluid mainContainer p-3 mb-5">
   <div class="categories-slider-container position-relative">
      <div class="categories-slider row gap-4 gx-2 gy-3 flex-nowrap">
         @foreach($activeCategories as $category)
         <div class="col-4 col-md-2 position-relative category-tile p-1 flex-shrink-0">
            <div class="category-image-container rounded-4 h-100 overflow-hidden">
               <img src="{{ $category->image ? asset('storage/products/' . $category->image) : 'https://via.placeholder.com/600x800?text=No+Image' }}"
                  alt="{{ $category->name }}" class="w-100 h-100 rounded-4 category-img" style="object-fit: cover; min-height:110px;">
               <div class="category-overlay d-flex align-items-center justify-content-center rounded-4">
                  <a href="{{ route('product.show', ['id' => $category->id]) }}"
                     class="category-name text-white text-decoration-none text-uppercase fw-bold">
                  {{ $category->name }}
                  </a>
               </div>
            </div>
         </div>
         @endforeach
      </div>
      <button class="slider-prev position-absolute top-50 start-0 translate-middle-y bg-white border-0 rounded-circle shadow p-2" aria-label="Previous">
      <i class="fas fa-chevron-left"></i>
      </button>
      <button class="slider-next position-absolute top-50 end-0 translate-middle-y bg-white border-0 rounded-circle shadow p-2" aria-label="Next">
      <i class="fas fa-chevron-right"></i>
      </button>
   </div>
</section> -->
@endif
{{-- Home Categories Section --}}
@foreach($homeCategories as $category)
<section class="position-relative w-100 mb-5" style="padding: 0;">
   <div class="d-flex align-items-center mb-4">
      <div class="me-2" style="width: 5px; height: 30px; background-color: #0d6efd;"></div>
      <h3 class="mb-0 text-primary fw-bold">
         {{ $category->name ?? 'Products' }}
      </h3>
   </div>
   <div class="position-relative">
      <button class="scroll-btn scroll-btn-left" onclick="scrollProducts('left', 'scrollContainer-{{ $category->id }}')">
      <i class="fas fa-chevron-left"></i>
      </button>
      <div id="scrollContainer-{{ $category->id }}" 
         class="d-flex flex-nowrap overflow-auto scroll-smooth" 
         style="gap: 12px; padding: 0 12px; -ms-overflow-style: none; scrollbar-width: none;">
         @forelse($category->products as $product)
         <a href="{{ url('/product_details/' . urlencode($product->productName)) }}" class="text-decoration-none text-dark">
            <div class="card product-card bg-white shadow-sm">
               <div class="badge-wrapper">
                  @if($product->add_timer == 1)
                  <span class="product-badge limited-badge">
                  <i class="fas fa-star me-1"></i> Limited Edition
                  </span>
                  @endif
                  <span class="product-badge {{ $product->current_stock ? 'in-stock-badge' : 'out-stock-badge' }}">
                  {{ $product->current_stock ? 'In Stock' : 'Out of Stock' }}
                  </span>
               </div>
               <div class="product-img-wrapper">
                  <img src="{{ asset('storage/products/' . $product->image1) }}" class="img-front" alt="{{ $product->productName }}">
                  <img src="{{ asset('storage/products/' . ($product->image2 ?? $product->image1)) }}" class="img-back" alt="{{ $product->productName }} Hover">
                  @if( $product->current_stock > 0 && ( !$product->add_timer || ($product->timer_end_at && \Carbon\Carbon::parse($product->timer_end_at)->isPast())))
                  <div class="lock-icon add-to-cart-btn" 
                     id="add-to-cart-{{ $product->id }}" 
                     data-product-id="{{ $product->id }}">
                     <i class="fa-solid fa-lock text-white small"></i>
                  </div>
                  @endif
               </div>
               <div class="card-body px-2 py-3">
                  <h6 class="product_name">{{ $product->productName }}</h6>
                  <div class="d-flex align-items-center justify-content-between mt-2">
                     <div>
                        <span class="discountPrice fw-bold fs-6">₹{{ $product->discountPrice }}</span>
                        @if ($product->discountPercentage != 0)
                        <s class="text-muted text-dark small ms-2">₹{{ $product->price }}</s>
                        @endif
                     </div>
                  </div>
               </div>
               @if($product->total_stock)
               @if($product->add_timer && $product->timer_end_at)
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
               @else
               @endif
            </div>
         </a>
         @empty
         <p class="text-muted">No products available in this category.</p>
         @endforelse
      </div>
      <button class="scroll-btn scroll-btn-right" onclick="scrollProducts('right', 'scrollContainer-{{ $category->id }}')">
      <i class="fas fa-chevron-right"></i>
      </button>
   </div>
</section>
@endforeach



{{--  Home Categories Section End... --}}
<section class="position-relative d-none d-flex align-items-center justify-content-center px-3"
   style="
   background-image: url({{ asset('assets/images/our_commitement.jpg') }});
   background-size: cover;
   background-position: center;
   background-repeat: no-repeat;
   height: 80vh;
   ">
</section>
{{-- video sectionstart --}}
<!-- <section class="position-relative w-100" style="height: 80vh">
   <video autoplay="" muted="" loop="" playsinline="" src="https://cdn.pixabay.com/video/2020/02/15/32387-392248830_tiny.mp4" alt="Model with Necklace" class="w-100 h-100 object-cover"></video>
</section> -->
{{-- video section end --}}
{{-- other section start --}}
{{-- other section end --}}
{{-- heavy product  --}}
{{--
<section class="position-relative d-flex align-items-center justify-content-center px-3 client_exclusive"
   style="
   background-image: url({{ asset('assets/images/about/Client_Exclusive.jpg') }});
   background-size: cover;
   background-position: center;
   background-repeat: no-repeat;
   height: 80vh;
   margin-bottom:20px;
   ">
</section>
--}}
{{-- heavy product end --}}
{{-- categories  products show section --}}
<!-- <section class="container-fluid px-3 px-lg-5 py-5 bg-[#fdfaf6] text-[#1c1b33]">
   <div class="row g-5">
      @foreach($featuredProducts as $product)
      <div class="col-lg-12 d-flex flex-column flex-lg-row gap-4">
         <div class="d-flex flex-column flex-md-row gap-3 ">
            <div class="d-flex flex-md-column gap-3 overflow-auto order-1 order-md-0 images-slides thumb-image">
               @if($product->image1)
               <img onclick="changeMainImage(this.src)" src="{{ asset('storage/products/' . $product->image1) }}" alt="featured product image" class="img-fluid border cursor-pointer flex-shrink-0" style="width: 80px; height: 120px; object-fit: cover;">
               @endif
               @if($product->image12)
               <img onclick="changeMainImage(this.src)" src="{{ asset('storage/products/' . $product->image2) }}" alt="featured product image" class="img-fluid border cursor-pointer flex-shrink-0" style="width: 80px; height: 120px; object-fit: cover;">
               @endif
               @if($product->image3)
               <img onclick="changeMainImage(this.src)" src="{{ asset('storage/products/' . $product->image3) }}" alt="featured product image" class="img-fluid border cursor-pointer flex-shrink-0" style="width: 80px; height: 120px; object-fit: cover;">
               @endif
            </div>
            <div class="flex-grow-1 order-0 order-md-1 imageMain">
               <img id="mainImage" src="{{ asset('storage/products/' . $product->image1) }}" alt="featured main image" class="img-fluid border transition-all duration-300 w-100" style="height: 500px; object-fit: cover;">
            </div>
         </div>
         <div class="flex-grow-1 f-product-des">
            <p class="small text-uppercase tracking-widest text-muted mb-2">New</p>
            <h2 class="fs-2 fw-semibold mb-2">{{ $product->productName }}</h2>
            @php
            $price = number_format($product->price, 2);
            $discountPrice = $product->discountPrice ? number_format($product->discountPrice, 2) : null;
            @endphp
            <p class="fs-5 mb-1">
               @if($discountPrice)
               <span class="text-success fw-bold">₹{{ $discountPrice }}</span>
               @else
               ${{ $price }} USD
               @endif
            </p>
            <p class="small text-muted mb-4">Taxes included.</p>
            <p class="small mb-4" style="text-align:justify">
               {!! nl2br(e($product->productDescription1)) !!}
            </p>
            <div class="mb-4">
               <input type="text" class="form-control border-bottom border-secondary bg-transparent py-1"
                  style="border-top: none; border-left: none; border-right: none; border-radius: 0;">
            </div>
            <button class="btn bg-[#1c1b33] text-white w-100 py-2 fw-medium mb-3 hover:bg-[#14132a]">
            ADD TO CART
            </button>
            <a href="{{ url('/product_details/' . urlencode($product->productName)) }}" class="btn btn-outline-dark w-100 py-2 fw-medium mb-3">
            View Details
            </a>
            <div class="alert alert-warning small rounded mb-4" role="alert">
               ❤️ Order now to receive in time for special occasions!
            </div>
         </div>
      </div>
      @endforeach
   </div>
</section> -->
{{-- golden jwellery start --}}
{{-- Vedaro about  start --}}


<!-- <section class="bg-white px-3 py-5" style="background-color: #FDFBF9;">
   <div class="container px-3 px-md-5">
      <div class="row align-items-center g-5">
         <div class="col-md-6">
            <p class="small text-uppercase text-muted fw-semibold mb-2">About VEDARO</p>
            <h2 class="fw-bold text-dark mb-3" style="font-size: 2rem; line-height: 1.3;">
               Sustainably Crafted,<br>
               Eternally Beautiful
            </h2>
            <p class="text-muted mb-4" style="line-height: 1.7;">
               Vedaro was founded by Bhavya Garodia, a young visionary from Rajasthan with an old soul and a deep reverence for timeless beauty. Raised amidst the spiritual richness of Indian tradition and driven by a passion for design, Bhavya envisioned a brand where purity meets purpose. Vedaro was born not just to adorn, but to tell stories — of devotion, detail, and quiet luxury. Each piece reflects his belief: that true elegance lies in simplicity, and meaning is the finest ornament.
            </p>
            <a href="/about">
            <button class="btn border border-dark text-dark text-uppercase px-4 py-2 small fw-semibold" style="transition: 0.3s;">
            About  
            </button>
            </a>
         </div>
         <div class="col-md-6 text-center imageAbout">
            <img src="{{ asset('assets/images/about/about.jpg') }}" alt="VEDARO Store" class="img-fluid rounded shadow-sm" style="max-height: 450px; object-fit: cover;">
         </div>
      </div>
   </div>
</section> -->


{{-- Vedaro about  ends --}}
{{--FAQ Section --}}
<!-- <section class="faq-section py-5">
   <div class="container">
      <h2 class="text-center mb-5">Frequently Asked Questions</h2>
      <div class="accordion" id="faqAccordion">
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingOne">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
               Why is Vedaro jewellery priced higher than regular silver jewellery?
               </button>
            </h3>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Each Vedaro piece is handcrafted using pure 925 silver and finished with exceptional detailing. We don’t mass produce — our collections are limited edition, and we work with skilled artisans to ensure every piece is a work of art. You're not just buying jewellery — you're investing in craftsmanship, purity, and timeless design.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingTwo">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
               Is your jewellery made of pure silver?
               </button>
            </h3>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Yes. All our pieces are crafted from hallmarked 925 sterling silver — the highest grade used in fine jewellery — and come with a purity certificate.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingThree">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
               What makes Vedaro different from other silver brands?
               </button>
            </h3>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Vedaro blends spirituality, luxury, and limited-edition craftsmanship. We focus on creating rare, meaningful designs — each piece tells a story. We do not follow trends, we create timeless symbols of emotion, tradition, and elegance.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingFour">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
               Why don’t you offer heavy discounts?
               </button>
            </h3>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Vedaro is a premium brand built on value and quality, not markdowns. We price our jewellery honestly from the beginning — ensuring fair pay to artisans and unmatched quality to our customers. Our products hold their worth.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingFive">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
               Do you offer customization or personalization?
               </button>
            </h3>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Currently, we offer limited customization options for select pieces. If you're looking for something specific, reach out to us — we love creating meaningful pieces when possible.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingSix">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
               Can I return or exchange my order if I change my mind?
               </button>
            </h3>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Since every Vedaro piece is handcrafted and made in limited quantities, we do not accept returns or exchanges for change of mind.
                  <br><br>
                  However, if your product arrives damaged, we’re here to help — but we require an unboxing video and clear photo evidence shared with us within 24 hours of delivery. This helps us maintain authenticity and ensure fair practices for all customers.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingSeven">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
               Is Vedaro jewellery suitable for daily wear?
               </button>
            </h3>
            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Yes, many of our designs are crafted for durability and comfort. However, like all fine jewellery, proper care ensures longevity — avoid harsh chemicals, perfumes, and excessive moisture.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingEight">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
               How many pieces are made in each design?
               </button>
            </h3>
            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Most Vedaro designs are part of a Limited Edition series, with only a few pieces ever made. Once sold out, they’re not restocked — making them rare and collectible.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingNine">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
               Do you offer gift packaging?
               </button>
            </h3>
            <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  Absolutely. Every Vedaro order is delivered in luxury-ready packaging with a spiritual touch — perfect for gifting, with no extra charge.
               </div>
            </div>
         </div>
         <div class="accordion-item mb-3 border-0">
            <h3 class="accordion-header" id="headingTen">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
               Where are you based and do you ship internationally?
               </button>
            </h3>
            <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                  We’re proudly based in India and ship worldwide. Wherever you are, a piece of Vedaro can reach you.
               </div>
            </div>
         </div>
      </div>
   </div>
</section> -->
{{-- vedaro detailing  --}}


<!-- <section class=" py-5 px-3" style="background-color: #FDF1E7;">
   <div class="container mx-auto row g-4 text-center" style="max-width: 1140px">
      <div class="col-12 col-md-4 d-flex flex-column align-items-center">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#1E1E3F] mb-3" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l8.5 5.1L20 7M3 17l8.5-5.1L20 17M3 12l8.5 5.1L20 12"></path>
         </svg>
         <h3 class="fs-5 fw-medium text-[#1E1E3F] mb-2">
            Handcrafted Quality
         </h3>
         <p class="text-muted">
            Every piece is designed with care and handcrafted by skilled artisans using ethically sourced silver.
         </p>
      </div>
      <div class="col-12 col-md-4 d-flex flex-column align-items-center">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#1E1E3F] mb-3" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20zM2 12h20"></path>
         </svg>
         <h3 class="fs-5 fw-medium text-[#1E1E3F] mb-2">
            Responsible Craftsmanship
         </h3>
         <p class="text-muted">
            We’re committed to climate action through sustainable practices and mindful material choices.
         </p>
      </div>
      <div class="col-12 col-md-4 d-flex flex-column align-items-center">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-[#1E1E3F] mb-3" width="32" height="32" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 6
               3.5 4 5.5 4c1.54 0 3.04.99 3.57 2.36h1.87C13.46 4.99
               14.96 4 16.5 4 18.5 4 20 6 20 8.5c0 3.78-3.4 6.86-8.55
               11.54L12 21.35z"></path>
         </svg>
         <h3 class="fs-5 fw-medium text-[#1E1E3F] mb-2">Timeless Design</h3>
         <p class="text-muted">
            Our jewelry blends traditional artistry with modern elegance, made to be worn every day or treasured for years.
         </p>
      </div>
   </div>
</section> -->



</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="{{ asset('assets/js/home.js') }}"></script>
<script>
   // Countdown timer function
   function updateCountdownTimers() {
       const now = new Date().getTime();
   
       document.querySelectorAll('.timer-container').forEach(timerContainer => {
           const productId = timerContainer.id.replace('timer-', '');
           const endTimeAttribute = timerContainer.dataset.endTime;
           const addToCartButton = document.getElementById(`add-to-cart-${productId}`);
   
           // If no end time is set, hide the timer and show the "Add to Cart" button.
           if (!endTimeAttribute || endTimeAttribute === '') {
               timerContainer.style.display = 'none';
               if (addToCartButton) {
                   addToCartButton.style.display = 'flex'; // Use flex since it's a lock-icon with text
               }
               return;
           }
   
           const endTime = parseInt(endTimeAttribute) * 1000;
           const distance = endTime - now;
   
           if (distance < 0) {
               // Timer has ended
               timerContainer.style.display = 'none';
               if (addToCartButton) {
                   addToCartButton.style.display = 'flex'; // Show "Add to Cart" button
               }
           } else {
               // Timer is running
               timerContainer.style.display = 'grid'; // Show the timer grid
               if (addToCartButton) {
                   addToCartButton.style.display = 'none'; // Hide "Add to Cart" button
               }
   
               const days = Math.floor(distance / (1000 * 60 * 60 * 24));
               const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
               const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
               const seconds = Math.floor((distance % (1000 * 60)) / 1000);
   
               timerContainer.querySelector('.days').textContent = String(days).padStart(2, '0');
               timerContainer.querySelector('.hours').textContent = String(hours).padStart(2, '0');
               timerContainer.querySelector('.minutes').textContent = String(minutes).padStart(2, '0');
               timerContainer.querySelector('.seconds').textContent = String(seconds).padStart(2, '0');
           }
       });
   }
   
   // Initialize and update timers every second
   updateCountdownTimers();
   setInterval(updateCountdownTimers, 1000);
</script>
<script>
   document.addEventListener("DOMContentLoaded", function () {
   const timers = document.querySelectorAll(".countdown-timer");
   
   timers.forEach(timer => {
       const timeEl = timer.querySelector(".time-remaining");
       const endTime = parseInt(timer.dataset.endTime);
   
       const updateTimer = () => {
           const now = Math.floor(Date.now() / 1000);
           let remaining = endTime - now;
   
           if (remaining <= 0) {
               timeEl.textContent = "Now Available for Sale";
               return;
           }
   
           const d = Math.floor(remaining / 86400);
           const h = Math.floor((remaining % 86400) / 3600);
           const m = Math.floor((remaining % 3600) / 60);
           const s = remaining % 60;
   
           timeEl.textContent = `${d}d ${h.toString().padStart(2, '0')}h ${m.toString().padStart(2, '0')}m ${s.toString().padStart(2, '0')}s`;
   
           setTimeout(updateTimer, 1000);
       };
   
       updateTimer();
   });
   });
</script>
<script>
   $(document).ready(function () {
   $('.add-to-cart-btn').on('click', function (e) {
      e.preventDefault();
   
      var productId = $(this).data('product-id');
   
      $.ajax({
          url: '{{ route("cart.add") }}',
          type: 'POST',
          data: {
              product_id: productId,
              product_qty: 1, // default quantity
              _token: '{{ csrf_token() }}'
          },
          success: function (response) {
              if (response.success) {
                  Swal.fire({
                      icon: 'success',
                      title: 'Added!',
                      text: response.message,
                      timer: 1500,
                      showConfirmButton: false
                  });
                     // 🔁 Update cart count after success
                      updateCartCount();
              }
          },
          error: function (xhr) {
              let errorMessage = "Something went wrong!";
              if (xhr.responseJSON && xhr.responseJSON.message) {
                  errorMessage = xhr.responseJSON.message;
              }
   
              Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: errorMessage,
              });
          }
      });
   });
   });
   
     function updateCartCount() {
      $.ajax({
          url: '/cart/count',
          method: 'GET',
          dataType: 'json',
          success: function (response) {
              if (response.cartCount !== undefined) {
                  $('#cart-count').text(response.cartCount);
              }
          },
          error: function () {
              console.error('Failed to update cart count.');
          }
      });
   }
</script>
<!--script for the home categories products shows-->
<script>
   function scrollProducts(direction, containerId) {
       const container = document.getElementById(containerId);
       const scrollAmount = 300; // Adjust this value to control scroll distance
       
       if (direction === 'left') {
           container.scrollBy({
               left: -scrollAmount,
               behavior: 'smooth'
           });
       } else {
           container.scrollBy({
               left: scrollAmount,
               behavior: 'smooth'
           });
       }
   }
</script>
<!--script for categories scrolling section -->
<script>
   document.addEventListener('DOMContentLoaded', function() {
       const slider = document.querySelector('.categories-slider');
       const prevBtn = document.querySelector('.slider-prev');
       const nextBtn = document.querySelector('.slider-next');
       
       // Calculate scroll amount (width of one category tile)
       function getScrollAmount() {
           const tile = document.querySelector('.category-tile');
           return tile ? tile.offsetWidth : 200;
       }
       
       // Previous button click
       prevBtn.addEventListener('click', function() {
           slider.scrollBy({
               left: -getScrollAmount(),
               behavior: 'smooth'
           });
       });
       
       // Next button click
       nextBtn.addEventListener('click', function() {
           slider.scrollBy({
               left: getScrollAmount(),
               behavior: 'smooth'
           });
       });
       
       // Hide/show arrows based on scroll position
       slider.addEventListener('scroll', function() {
           prevBtn.style.display = slider.scrollLeft > 0 ? 'block' : 'none';
           nextBtn.style.display = slider.scrollLeft < (slider.scrollWidth - slider.clientWidth) ? 'block' : 'none';
       });
       
       // Initialize arrow visibility
       slider.dispatchEvent(new Event('scroll'));
   });
</script>



<script>
        // Initialize slider with data
        const sliderData = [
            {
                src: "https://cdn.pixabay.com/photo/2015/03/13/14/44/bracelet-671789_1280.jpg",
                title: "Slide 1",
                alt: "Slide 1"
            },
            {
                src: "https://cdn.pixabay.com/photo/2015/02/01/16/14/treasure-chest-619762_1280.jpg",
                title: "Slide 2",
                alt: "Slide 2"
            },
            {
                src: "https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg",
                title: "Slide 3",
                alt: "Slide 3"
            },
            {
                src: "https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg",
                title: "Slide 4",
                alt: "Slide 4"
            }
        ];

        const slider = document.getElementById('slider');
        const pagination = document.getElementById('pagination');
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');
        const counter = document.getElementById('counter');
        
        // Create slides
        sliderData.forEach((slide, index) => {
            const slideElement = document.createElement('div');
            slideElement.classList.add('slide');
            slideElement.innerHTML = `
                <img src="${slide.src}" alt="${slide.alt}">
                <div class="slide-title">${slide.title}</div>
            `;
            slider.appendChild(slideElement);
        });
        
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;
        let currentIndex = 0;
        let isTransitioning = false;

        // Clone first and last slides for infinite effect
        const firstClone = slides[0].cloneNode(true);
        const lastClone = slides[totalSlides - 1].cloneNode(true);
        
        firstClone.classList.add('clone');
        lastClone.classList.add('clone');
        
        slider.appendChild(firstClone);
        slider.insertBefore(lastClone, slides[0]);
        
        const allSlides = document.querySelectorAll('.slide');
        const totalAllSlides = allSlides.length;

        // Create pagination dots
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (i === currentIndex) dot.classList.add('active');
            dot.addEventListener('click', () => {
                if (!isTransitioning) {
                    goToSlide(i);
                }
            });
            pagination.appendChild(dot);
        }

        const dots = document.querySelectorAll('.dot');

        // Function to update slider position and UI
        function updateSlider() {
            const slideWidth = slides[0].offsetWidth + 25; // slide width + gap
            const containerWidth = slider.parentElement.offsetWidth;
            const offset = containerWidth / 2 - slideWidth / 2;
            
            // If we're at the cloned first slide (index 0), jump to the real last slide
            if (currentIndex === 0) {
                setTimeout(() => {
                    isTransitioning = true;
                    slider.style.transition = 'none';
                    currentIndex = totalSlides;
                    slider.style.transform = `translateX(${-currentIndex * slideWidth + offset}px)`;
                    
                    setTimeout(() => {
                        slider.style.transition = 'transform 0.6s';
                        isTransitioning = false;
                    }, 50);
                }, 600);
            }
            
            // If we're at the cloned last slide (index totalSlides + 1), jump to the real first slide
            else if (currentIndex === totalAllSlides - 1) {
                setTimeout(() => {
                    isTransitioning = true;
                    slider.style.transition = 'none';
                    currentIndex = 1;
                    slider.style.transform = `translateX(${-currentIndex * slideWidth + offset}px)`;
                    
                    setTimeout(() => {
                        slider.style.transition = 'transform 0.6s 0.46, 0.45, 0.94)';
                        isTransitioning = false;
                    }, 50);
                }, 600);
            }
            
            // Update the transform
            slider.style.transform = `translateX(${-currentIndex * slideWidth + offset}px)`;

            // Update active slide and dots
            allSlides.forEach((slide, index) => {
                const realIndex = getRealIndex(index);
                slide.classList.toggle('active', realIndex === currentIndex);
            });

            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === getRealIndex(currentIndex));
            });

            // Update counter
            counter.textContent = `${getRealIndex(currentIndex) + 1} / ${totalSlides}`;
        }

        // Helper function to get the real index (excluding clones)
        function getRealIndex(index) {
            if (index === 0) return totalSlides - 1; // First clone is last slide
            if (index === totalAllSlides - 1) return 0; // Last clone is first slide
            return index - 1; // Adjust for the prepended clone
        }

        // Function to navigate to a specific slide
        function goToSlide(index) {
            currentIndex = index + 1; // Adjust for the prepended clone
            updateSlider();
        }

        // Next and previous navigation
        nextBtn.addEventListener('click', () => {
            if (!isTransitioning) {
                currentIndex++;
                updateSlider();
            }
        });

        prevBtn.addEventListener('click', () => {
            if (!isTransitioning) {
                currentIndex--;
                updateSlider();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!isTransitioning) {
                if (e.key === 'ArrowRight') {
                    currentIndex++;
                    updateSlider();
                } else if (e.key === 'ArrowLeft') {
                    currentIndex--;
                    updateSlider();
                }
            }
        });

        // Initialize slider
        window.addEventListener('load', () => {
            // Start at the first real slide (index 1 because we prepended a clone)
            currentIndex = 1;
            updateSlider();
            
            // Set initial position without animation
            setTimeout(() => {
                const slideWidth = slides[0].offsetWidth + 25;
                const containerWidth = slider.parentElement.offsetWidth;
                const offset = containerWidth / 2 - slideWidth / 2;
                slider.style.transition = 'none';
                slider.style.transform = `translateX(${-currentIndex * slideWidth + offset}px)`;
                
                setTimeout(() => {
                    slider.style.transition = 'transform 0.6s';
                }, 50);
            }, 100);
        });

        // Auto-play functionality with pause on hover
        let autoplayInterval;

        function startAutoplay() {
            autoplayInterval = setInterval(() => {
                if (!isTransitioning) {
                    currentIndex++;
                    updateSlider();
                }
            }, 4000); // Change slide every 4 seconds
        }

        function stopAutoplay() {
            clearInterval(autoplayInterval);
        }

        // Start autoplay
        startAutoplay();

        // Pause autoplay when interacting with slider
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);

        // Handle window resize
        window.addEventListener('resize', () => {
            updateSlider();
        });
    </script>




<script>
   // Optional: Add hover effect enhancement
document.querySelectorAll('.category-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'scale(1.05)';
        card.querySelector('img').style.opacity = 0.9;
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'scale(1)';
        card.querySelector('img').style.opacity = 0.7;
    });
});
</script>







 <script>
    const sliders = {
      top: { index: 0, id: "top-slider" },
      bottom: { index: 0, id: "bottom-slider" }
    };

    const cardWidth = 200; // card width + margin
    const visibleCards = 3; // how many visible at once

    function moveSlide(row, direction) {
      const sliderInfo = sliders[row];
      const slider = document.getElementById(sliderInfo.id);
      const totalCards = slider.querySelectorAll(".product-card").length;
      const maxIndex = totalCards - visibleCards;

      sliderInfo.index += direction;
      if (sliderInfo.index < 0) sliderInfo.index = 0;
      if (sliderInfo.index > maxIndex) sliderInfo.index = maxIndex;

      slider.style.transform = `translateX(${-sliderInfo.index * cardWidth}px)`;
    }
  </script>


@endsection