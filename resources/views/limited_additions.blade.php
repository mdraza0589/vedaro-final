<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Vedaro Limited Edition</title>
  <style>
    body {
      display: flex;
      justify-content: center;
      background-color:#f2ecdd;
    }

     .main-wrapper {
            width: 100%;
            max-width: 1200px;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .limited-edition-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            max-width: 100%;
            margin: auto;
            flex-wrap: wrap;
            margin-bottom: 20px;
            width: 100%;
            background:transparent;
        }

        .price-container{
                display: flex;
    justify-content: space-between;
    align-items: center;
        }

    .text-content {
      max-width: 450px;
      flex: 1 1 300px;
    }

    .text-content h1 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .text-content p {
      font-size: 18px;
      line-height: 1.7;
    }

    .image-content img {
      width: 100%;
      max-width: 600px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      display: block;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }

    .product-card {
      background: transparent;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
      padding-bottom: 15px;
      display: flex;
      flex-direction: column;
    }

    .product-image {
      position: relative;
      width: 100%;
      height: 300px;
      overflow: hidden;
      flex-shrink: 0;
    }

    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background: #a52a2a;
      color: #fff;
      font-size: 12px;
      font-weight: bold;
      padding: 4px 10px;
      border-radius: 6px;
      user-select: none;
    }

    .wishlist {
      position: absolute;
      top: 12px;
      right: 12px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 50%;
      width: 34px;
      height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 18px;
      color: #555;
      user-select: none;
      transition: color 0.3s ease;
    }

    .wishlist:hover {
      color: #a52a2a;
    }

    .product-info {
      padding: 15px;
      text-align: left;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-info h3 {
          font-size: 18px;
    margin: 10px 0 5px;
    color: #2c3b32;
    font-weight: normal;
    }

    .price {
      font-size: 18px;
      font-weight: bold;
      color: #000;
    }
    .price-containe{
        display: flex;
    justify-content: space-between;
    align-items: center;
    }

    .old-price {
      text-decoration: line-through;
      color: #888;
      font-size: 14px;
      margin-left: 8px;
    }

    .add-to-cart {
      display: inline-block;
    margin-top: 12px;
    padding: 6px 12px;
    border: 1px solid #2c3b32;
    border-radius: 8px;
    background: transparent;
    color: #2c3b32;
    font-size: 12px;
    cursor: pointer;
    transition: 0.3s ease;
        width: fit-content;
    }

    .add-to-cart:hover {
      background: #000;
      color: #fff;
    }

    /* single section */

    .custom-section {
      width: 100%;
      max-width: 1200px;
      height: 280px;
      border: 2px solid #009cff;
      border-radius: 8px;
      overflow: hidden; /* ensures image stays inside rounded corners */
      margin: 40px auto;
    }

    .custom-section img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* crop and fit nicely */
      display: block;
    }

    @media (max-width: 768px) {
      .limited-edition-section {
        flex-direction: column;
        text-align: center;
      }

      .text-content {
        max-width: 100%;
        flex: none;
      }

      .image-content img {
        width: 100%;
        max-width: 400px;
      }
    }
  </style>
</head>
<body>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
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
            src="https://cdn.pixabay.com/photo/2023/05/23/09/23/pearl-8012322_1280.jpg"
            alt="Serapha"
          />
        </div>
        <div class="product-info">
          <h3>Serapha</h3>
          <div class="price-container">
            <div>
                <span class="price">₹44,112/-</span>
                <span class="old-price">₹54,112/-</span>
            </div>
            <button class="add-to-cart">Add to cart</button>
            </div>
        </div>
      </div>

      
    </section>
  </div>
</body>
</html>





















