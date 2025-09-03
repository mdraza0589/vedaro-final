<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Page</title>
  <style>
    /* #0f2a1d -dark ...... #f2ecdd - light */

    *{
      padding:0;
      margin:0;
      box-sizing: border-box;
    }
    body {
      background:#f2ecdd;
      margin: 0;
      /* padding: 20px; */
      line-height: 1.6;
      /* REMOVED: height: 100vh; and overflow: hidden; */
    }
    .main-container-product{
      display: flex;
      gap: 60px;
      /* REMOVED: height: calc(100vh - 40px); */
      padding:80px 140px;
    }
    
    /* Fixed Gallery Section */
    .product-gallery-container {
      flex: 0 0 40%;
      max-width: 500px;
      position: sticky;
      top: 20px; /* Added top spacing */
      align-self: flex-start; /* Added to prevent height issues */
      height: auto;
    }

    /* Product Section */
    .product-section {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .product-gallery {
      width: 100%;
    }

    .main-image {
      width: 100%;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .main-image img {
      width: 100%;
      display: block;
      border-radius: 10px;
      object-fit: cover;
    }

    .thumbnail-row {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      flex-wrap: wrap;
    }

    .thumbnail {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      overflow: hidden;
      cursor: pointer;
      border: 2px solid transparent;
      transition: border-color 0.3s;
    }

    .thumbnail:hover {
      border-color: #0d261c;
    }

    .thumbnail img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Scrollable Content Section */
    

    .product-details {
      width: 100%;
      padding: 20px;
      border-radius: 10px;
    }

    .product-details h1 {
      font-size: 24px;
      margin-bottom: 10px;
      color: #0d261c;
    }

    .price {
      font-size: 24px;
      font-weight: bold;
      color: #111;
    }

    .old-price {
      text-decoration: line-through;
      color: #777;
      font-size: 16px;
      margin-left: 10px;
    }

    .stock {
      color: #0f2a1d;
      margin: 10px 0;
      font-weight: 700;
    }

    .size-box {
      display: inline-block;
      border: 1px solid #111;
      padding: 8px 15px;
      border-radius: 5px;
      margin: 15px 0;
      cursor: pointer;
    }

    .features {
      display: flex;
      gap: 20px;
      margin: 20px 0;
      font-size: 14px;
      color: #222;
      flex-wrap: wrap;
    }

    .feature {
      text-align: center;
      padding: 10px;
      border-radius: 8px;
      min-width: 90px;
    }

    .pincode-check {
      margin: 20px 0;
      display: flex;
      border:3px solid #0f2a1d;
      border-radius:10px;
      overflow:hidden;
    }

    .pincode-input {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px 0 0 5px;
      outline: none;
    }

    .check-btn {
      padding: 10px 15px;
      background: #0f2a1d;
      color: white;
      border: none;
      border-radius: 0 5px 5px 0;
      cursor: pointer;
      transition: background 0.3s;
    }

    .check-btn:hover {
      background: #1a3d30;
    }

    .gift-wrap {
      margin: 10px 0;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .action-buttons {
      display: flex;
      gap: 10px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .buy-btn, .cart-btn {
      flex: 1;
      padding: 12px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      min-width: 120px;
      transition: all 0.3s;
    }

    .buy-btn {
      background: #0f2a1d;
      color: white;
      border: none;
    }

    .buy-btn:hover {
      background: #1a3d30;
    }

    .cart-btn {
      background: white;
      color: #111;
      border: 1px solid #0f2a1d;
    }

    .cart-btn:hover {
      background: #f7f7f7;
    }

    /* Extra Details */
    .extra-details {
      max-width: 100%;
      margin: 40px 0;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .detail-box {
      background: #ede7da;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .detail-box h2 {
      margin-top: 0;
      font-size: 18px;
      margin-bottom: 10px;
      color: #0d261c;
    }

    .detail-box ul {
      margin: 0;
      padding-left: 20px;
    }

    .detail-box li {
      margin-bottom: 8px;
    }

    /* Similar Products */
    .similar-products-wrapper {
      max-width: 100%;
      margin: 40px 0;
    }

    .similar-products-right h2 {
      font-size: 18px;
      margin-bottom: 20px;
      color: #0d261c;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    
    .product-card {
      text-align: center;
      width: 177px;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      max-width: 100%;
      min-height:100%;
      border-radius:12px;
    }

    .product-card h3 {
      font-size: 14px;
      margin: 5px 0;
      color: #333;
    }

    .product-card .price {
      font-weight: bold;
      color: #1a3c2d;
      margin-right: 10px;
    }


    .product-card .old-price {
        text-decoration: line-through;
        color: #888;
      }


      .product-card-img{
        width: 177px;
        height:177px;
      }




    .product-card button {
      margin-top: 10px;
      padding: 8px;
      width: 100%;
      border: 1px solid #111;
      border-radius: 5px;
      background: transparent;
      cursor: pointer;
      transition: all 0.3s;
    }

    .product-card button:hover {
      background: #0d261c;
      color: white;
    }

    /* Reviews Section */
    .reviews-section {
      background: #f4efe3;
      padding: 40px 20px;
      margin: 40px 0;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .reviews-container {
      width: 100%;
      max-width: 900px;
      margin: 0 auto;
    }

    .reviews-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .reviews-header h2 {
      font-size: 20px;
      color: #222;
    }

    .reviews-header .stars {
      color: #f5a623;
      margin-left: 15px;
      font-size: 18px;
    }

    .write-review {
      background: transparent;
      border: 1px solid #222;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
    }

    .write-review:hover {
      background: #0d261c;
      color: white;
      border-color: #0d261c;
    }

    .reviews-slider {
      display: flex;
      align-items: center;
      gap: 15px;
      overflow-x: auto;
      padding: 10px 0;
    }

    .review-card {
      background: #f9f6ef;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      min-width: 180px;
      text-align: center;
    }

    .review-card h4 {
      font-size: 16px;
      margin-bottom: 5px;
      color: #0d261c;
    }

    .review-card .date {
      font-size: 12px;
      color: #777;
      margin-bottom: 8px;
    }

    .review-card .stars {
      color: #f5a623;
      margin-bottom: 10px;
    }

    .review-nav {
      background: transparent;
      border: none;
      font-size: 20px;
      cursor: pointer;
      min-width: 30px;
      color: #0d261c;
    }

    .size-container {
      color: #0d2e1c;
    }

    .size-title {
      font-size: 16px;
      margin-bottom: 10px;
    }

  .size-options {
    display: flex;
    gap: 20px;
  }

.size-btn {
  width: 60px;
  height: 60px;
  border: 2px solid #0f2a1d;
  background: transparent;
  color: #0f2a1d;
  font-size: 20px;
  font-weight: 500;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s ease;
}

.size-btn:hover {
  border-color: #2a4d35;
}

.size-btn.active {
  background: #0f2a1d;
  color: #f2ecdd;
}



    /* Media Queries */
    @media (max-width: 1024px) {
      .main-container-product {
        flex-direction: column;
        padding:10px;
      }
      
      .product-gallery-container {
        position: relative;
        max-width: 100%;
        margin-bottom: 20px;
      }
    }

    @media (max-width: 768px) {
      .product-section {
        flex-direction: column;
      }
      .thumbnail {
        width: 50px;
        height: 50px;
      }
      .pincode-check {
        /* flex-direction: column; */
        border: 3px solid #0f2a1d;
        height: 40px;
        border-radius: 10px;
        overflow: hidden;
      }
      .pincode-input {
        max-width: 100%;
        /* margin-bottom: 10px; */
      }
      .action-buttons {
        /* flex-direction: column; */
      }
      .buy-btn, .cart-btn {
        width: 100%;
      }
      .reviews-header {
        flex-direction: column;
        gap: 10px;
      }
    }

    @media (max-width: 480px) {
      .thumbnail-row {
        justify-content: center;
      }
      .features {
        justify-content: center;
      }
      body {
        padding: 10px;
      }
      .product-card-img{
        width:150px;
        height:150px
      }
      .product-card{
        width: 150px;
      }
    }




    .similar-products-wrapper {
  padding: 10px \0px;
}

.similar-products-right h2 {
  margin-bottom: 20px;
  font-size: 24px;
  text-align: center;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* exactly 2 columns */
  gap: 20px;
  justify-items: center;
}


  </style>
</head>
<body>

  <div class="main-container-product">
    <!-- Fixed Gallery Section -->
    <div class="product-gallery-container">
      <div class="product-section">
        <div class="product-gallery">
          <div class="main-image">
            <img src="https://cdn.pixabay.com/photo/2011/11/16/11/28/earrings-10332_1280.jpg" alt="Product">
          </div>
          <div class="thumbnail-row">
            <div class="thumbnail"><img src="https://cdn.pixabay.com/photo/2019/12/15/05/03/ring-4696382_1280.jpg" alt=""></div>
            <div class="thumbnail"><img src="https://cdn.pixabay.com/photo/2017/06/18/14/47/bindi-2416039_1280.jpg" alt=""></div>
            <div class="thumbnail"><img src="https://cdn.pixabay.com/photo/2015/10/01/15/14/beads-967179_1280.jpg" alt=""></div>
            <div class="thumbnail"><img src="https://cdn.pixabay.com/photo/2011/11/16/11/28/earrings-10332_1280.jpg" alt=""></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Scrollable Content Section -->
    <div class="product-content">
      <div class="product-details">
        <h1>Enticing petit drop earing</h1>
        <div>
          <span class="price">₹44,112.11</span>
          <span class="old-price">₹54,112.11</span>
        </div>
        <div class="stock">Hurry up! Only 1 item(s) in stock.</div>

        <div class="size-container">
          <p class="size-title">Size</p>
          <div class="size-options">
            <button class="size-btn active">10</button>
            <button class="size-btn">12</button>
            <button class="size-btn">14</button>
            <button class="size-btn">16</button>
          </div>
        </div>


        <div class="size-box">Free Size</div>
        <div class="features">
          <div class="feature"><p>6 Months<br>Warranty</p></div>
          <div class="feature"><p>Lifetime<br>Plating</p></div>
          <div class="feature"><p>925<br>Silver</p></div>
        </div>
        <div class="pincode-check">
          <input type="text" class="pincode-input" placeholder="Pincode">
          <button class="check-btn">Check</button>
        </div>
        <div class="gift-wrap">
          <input type="checkbox" id="gift">
          <label for="gift">add a Gift Wrap (+₹50 for gift wrap)</label>
        </div>
        <div class="action-buttons">
          <button class="buy-btn">Buy now</button>
          <button class="cart-btn">Add to Cart</button>
        </div>
      </div>

      <!-- Extra Details Section -->
      <div class="extra-details">
        <div class="detail-box">
          <h2>Product Details</h2>
          <ul>
            <li>925 Hallmarked Pure Silver Jewellery</li>
            <li>Rhodium Polish for long-lasting shine & protection</li>
            <li>Diamond Zirconia (A++ Quality)</li>
            <li>Ring Diameter: 1.72 cm</li>
            <li>Ring Size: Indian – 14</li>
            <li>Fixed Size</li>
            <li>Comes with Vedaro luxury box & authenticity card</li>
            <li>Content: Ring</li>
            <li>Net Qty – 1 unit</li>
          </ul>
        </div>
        <div class="detail-box">
          <h2>Shipping Details</h2>
          <ul>
            <li>Free express shipping</li>
            <li>Replacement on damaged product</li>
            <li>2nd Floor, Amba Tower, Near Chirawa Court, Chirawa, Rajasthan – 333026</li>
          </ul>
        </div>
      </div>

      <!-- Similar Products Section -->
      <div class="similar-products-wrapper">
        <div class="similar-products-right">
          <h2>Similar Products</h2>
          <div class="product-grid">
            <div class="product-card">
              <div class="product-card-img">
                <img src="https://cdn.pixabay.com/photo/2011/11/16/11/28/earrings-10332_1280.jpg" alt="">
              </div>
              <h3>Enticing petit drop earing</h3>
              <div>
                <span class="price">₹44,112.11</span>
                <span class="old-price">₹54,112.11</span>
              </div>
              <button>Add to Cart</button>
            </div>
            <div class="product-card">
              <div class="product-card-img">
              <img src="https://cdn.pixabay.com/photo/2014/10/24/08/09/diamond-500872_1280.jpg" alt="">
              </div>
              <h3>Enticing petit drop earing</h3>
              <div>
                <span class="price">₹44,112.11</span>
                <span class="old-price">₹54,112.11</span>
              </div>
              <button>Add to Cart</button>
            </div>
            <div class="product-card">
              <div class="product-card-img">
              <img src="https://cdn.pixabay.com/photo/2023/05/23/09/23/cameo-8012321_1280.jpg" alt="">
              </div>
              <h3>Enticing petit drop earing</h3>
              <div>
                <span class="price">₹44,112.11</span>
                <span class="old-price">₹54,112.11</span>
              </div>
              <button>Add to Cart</button>
            </div>
            <div class="product-card">
              <div class="product-card-img">
              <img src="https://cdn.pixabay.com/photo/2023/05/23/09/23/cameo-8012321_1280.jpg" alt="">
              </div>
              <h3>Enticing petit drop earing</h3>
              <div>
                <span class="price">₹44,112.11</span>
                <span class="old-price">₹54,112.11</span>
              </div>
              <button>Add to Cart</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Customer Reviews Section -->
      <section class="reviews-section">
        <div class="reviews-container">
          <div class="reviews-header">
            <h2>Customer Reviews</h2>
            <div class="stars">★★★★★</div>
            <button class="write-review">Write Review</button>
          </div>
          <div class="reviews-slider">
            <button class="review-nav prev">&lt;</button>
            <div class="review-card">
              <h4>Albert</h4>
              <p class="date">12/7/2025</p>
              <div class="stars">★★★★★</div>
              <p>Love this design!</p>
            </div>
            <div class="review-card">
              <h4>John</h4>
              <p class="date">12/7/2025</p>
              <div class="stars">★★★★★</div>
              <p>Love this design!</p>
            </div>
            <div class="review-card">
              <h4>Meera</h4>
              <p class="date">12/7/2025</p>
              <div class="stars">★★★★★</div>
              <p>Love this design!</p>
            </div>
            <button class="review-nav next">&gt;</button>
          </div>
        </div>
      </section>
      
    </div>
  </div>

</body>
</html>