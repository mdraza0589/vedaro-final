@extends('layouts.main')

@section('title', 'Limited Edition')

@section('content')
<link rel="stylesheet" href="{{ asset('/assets/css/limitedEdition.css') }}">
<main class="mainContainer">
  <div class="main-wrapper">
    <section class="limited-edition-section">
      <div class="text-content">
        <h1>Vedaro Limited Edition</h1>
        <p>
          Vedaro’s Limited Edition is not just jewelry — it’s a statement of rarity.
          Each design is handcrafted in exclusive numbers, blending timeless artistry
          with modern elegance. Once gone, never again.
        </p>
      </div>
      <div class="image-content">
        <img
          src="https://cdn.pixabay.com/photo/2025/02/06/17/42/snow-9388109_1280.jpg"
          alt="Limited Edition Rings"
        />
      </div>
    </section>

    <section class="product-grid">
      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

     <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>
      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>


      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>


    </section>

    <div class="custom-section">
      <img
        src="https://cdn.pixabay.com/photo/2012/11/19/07/09/ring-66598_1280.jpg"
        alt="Box Image"
      />
    </div>

    <section class="product-grid">
     <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>


      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>


      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <span class="badge">Limited edition</span>
          <span class="wishlist">♡</span>
          <img
            src="https://cdn.pixabay.com/photo/2022/08/30/18/14/diamond-7421669_1280.png"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="price">₹{{ number_format($product->price ?? 0, 2) }}/-</span>
                        <span class="old-price">₹54,112.11</span>
                    </div>
                    <button class="add-to-cart">Add to cart</button>
                </div>
        </div>
      </div>


      
    </section>
  </div>

</main>

@endsection