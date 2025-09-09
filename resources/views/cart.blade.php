@extends('layouts.main')

@section('title', 'Cart')

@section('content')

<style>
.row1 {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
}

/* Left side */
.left-side {
  flex: 1 1 30%;
  min-width: 300px;
}

/* Right side */
.right-side {
  flex: 1 1 30%;
  min-width: 280px;
}

/* Product image */
.product-img {
  width: 150px;
  height: 150px;
  object-fit: cover;
}

/* Recommendations grid */
.recommend-section .row {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 12px; /* also reduce gap if needed */
}

.box-item{
    width:100%;
}

.cardItem {
  border: 2px solid #ccc;   
  border-radius: 8px;      
  background-color:transparent;  
  padding:20px;
  margin: 20px 0;
}




/* Mobile responsive */
@media (max-width: 992px) {
  .row1 {
    flex-direction: column;
  }
  .left-side,
  .right-side {
    flex: 1 1 100%;
  }
}


@media (max-width: 1000px) {
    .recommend-section .row {
        grid-template-columns: repeat(4, 1fr);
        /* On smaller screens: 2 columns */
    }
}
@media (max-width: 768px) {
    .recommend-section .row {
        grid-template-columns: repeat(3, 1fr);
        /* On smaller screens: 2 columns */
    }
}


@media (max-width: 500px) {
    .recommend-section .row {
        grid-template-columns: repeat(2, 1fr);
        /* On smaller screens: 2 columns */
    }
}

</style>


<div class="container my-5">
  <h3 class="mb-4">My Cart</h3>

  <div class="row1">
    <!-- LEFT SIDE -->
    <div class="left-side">

      <!-- Cart Items -->
      <div class="cardItem">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex align-items-center flex-wrap">
            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" class="rounded me-3 product-img" alt="product"/>
            <div>
              <h6 class="mb-1">Enticing petit drop earing</h6>
              <p class="mb-1 fw-bold">₹44,112.11</p>
              <small class="text-muted">₹54,112.11</small>
              <div class="input-group input-group-sm me-2 mt-2" style="width: 80px;">
                <button class="btn btn-outline-secondary" type="button">-</button>
                <input type="text" class="form-control text-center bg-transparent" value="1">
                <button class="btn btn-outline-secondary" style="background-color: #1a3c2d; color:white;" type="button">+</button>
              </div>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="gift1">
                <label class="form-check-label small" for="gift1">
                  Add a Gift Wrap and a message (+₹150)
                </label>
              </div>
            </div>
          </div>
          <button class="btn btn-sm btn-outline-danger mt-2 mt-md-0"><i class="fas fa-trash"></i></button>
        </div>
      </div>

      <!-- Another Cart Item -->
      <div class="cardItem">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
          <div class="d-flex align-items-center flex-wrap">
            <img src="https://cdn.pixabay.com/photo/2017/04/24/07/03/jewelry-2255622_1280.jpg" class="rounded me-3 product-img" alt="product"/>
            <div>
              <h6 class="mb-1">Enticing petit drop earing</h6>
              <p class="mb-1 fw-bold">₹44,112.11</p>
              <small class="text-muted">₹54,112.11</small>
              <div class="input-group input-group-sm me-2 mt-2" style="width: 80px;">
                <button class="btn btn-outline-secondary" type="button">-</button>
                <input type="text" class="form-control text-center bg-transparent" value="1">
                <button class="btn btn-outline-secondary" style="background-color: #1a3c2d; color:white;" type="button">+</button>
              </div>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="gift2">
                <label class="form-check-label small" for="gift2">
                  Add a Gift Wrap and a message (+₹150)
                </label>
              </div>
            </div>
          </div>
          <button class="btn btn-sm btn-outline-danger mt-2 mt-md-0"><i class="fas fa-trash"></i></button>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE (Order Summary) -->
    <div class="right-side">
      <div class="cardItem">
        <h6 class="mb-3">Order Summary:</h6>
        <div class="d-flex justify-content-between mb-2">
          <span>Enticing petit drop earing</span>
          <span>₹44,112.11</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>Enticing petit drop earing</span>
          <span>₹44,112.11</span>
        </div>
        <div class="d-flex justify-content-between border-top pt-2 fw-bold">
          <span>Estimated total:</span>
          <span>₹44,112.11</span>
        </div>
        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="giftWrap">
          <label class="form-check-label small" for="giftWrap">
            Add a Gift Wrap (+₹150)
          </label>
        </div>
        <button class="btn btn-success w-100 mt-3">
          <i class="fas fa-lock"></i> Checkout Securely
        </button>
      </div>
    </div>
  </div>

  <!-- Recommendations OUTSIDE row1 (below on mobile) -->
  <div class="recommend-section mt-5">
    <h5 class="mb-3">Don’t Miss Out</h5>
    <div class="row g-3">
      <div class="col-6 col-md-3 box-item">
        <div class="small-card">
          <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" class="card-img-top rounded mb-2" alt="">
          <p class="mb-1 small">Enticing petit drop earing</p>
          <p class="fw-bold small">₹44,112.11</p>
        </div>
      </div>
      <div class="col-6 col-md-3 box-item">
        <div class="small-card">
          <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" class="card-img-top rounded mb-2" alt="">
          <p class="mb-1 small">Enticing petit drop earing</p>
          <p class="fw-bold small">₹44,112.11</p>
        </div>
      </div>
      <div class="col-6 col-md-3 box-item">
        <div class="small-card">
          <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" class="card-img-top rounded mb-2" alt="">
          <p class="mb-1 small">Enticing petit drop earing</p>
          <p class="fw-bold small">₹44,112.11</p>
        </div>
      </div>
      <div class="col-6 col-md-3 box-item">
        <div class="small-card">
          <img src="https://cdn.pixabay.com/photo/2015/05/31/15/04/plastic-792092_1280.jpg" class="card-img-top rounded mb-2" alt="">
          <p class="mb-1 small">Enticing petit drop earing</p>
          <p class="fw-bold small">₹44,112.11</p>
        </div>
      </div>
    </div>
  </div>
</div>






























<!-- <div class="sect_head">
    <h3>Cart</h3>
</div> -->

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="cart-page cart-page-one" style=" margin-top: 150px;">
<h1 class="h1">Cart</h1>

    @if(Auth::check()) <!-- User is logged in -->
        @if ($cartItems->isNotEmpty())
        
            <div class="cart-container">
<p class="table_header">Congratulations, your order qualifies for free shipping</p>

                <table class="cart-table">
                    <thead>
                        <tr>
                            <th class="d-flex justify-content-around">
                                <span>Image</span>
                               <span>Name</span>
                                <span>Price</span>
                                </th>
                            <th>Quantity</th>
                            <th>Size </th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                       
                        @foreach ($cartItems as $item)
                        @php
                            $product = is_array($item) ? ($item['product'] ?? null) : ($item->product ?? null);
                            $qty = is_array($item) ? $item['product_qty'] : $item->product_qty;
                        @endphp
                    
                        <tr>
                            <td class="product-info d-flex justify-content-around">
                                @if ($product)
                                    <img src="{{ asset('storage/products/' . $product->image1) }}" class="img-fluid" alt="{{ $product->productName }}">
                                    <p>{{ $product->productName }}</p>
                                    <p class="price">₹{{ number_format($product->discountPrice, 2) }}</p>
                                     <td class="quantity">
                                    <input type="number" value="{{ $item->product_qty }}" min="1" data-id="{{ $item->id }}">
                                    
                                </td>
                                    <td>
                                        {{ $item->size }}  
                                    </td>
                                <td class="subtotal-amount" id="subtotal-{{ $item->id }}">₹{{ number_format($item->product->discountPrice  * $item->product_qty, 2) }}</td>
                                <td class="remove">
                                    <button class="remove-item" data-id="{{ $item->id }}"><i class="fas fa-times"></i></button>
                                </td>
                                @else
                                    <p class="text-danger">Product not available</p>
                                @endif
                            </td>
                            @endforeach
                    </tbody>
                </table>
                <!--<button class="update-cart">Update Cart</button>-->
            </div>
        @else
            <p style="text-align: center;">Your cart is empty.</p>
        @endif
    @else <!-- User is not logged in -->
        <p style="text-align: center;">Your cart is saved in session. <br> Please <a href="/login">log in</a> to view your cart.</p>
        
        @php
            // For guest users, fetch the session cart items
            $guestCart = Session::get('cart', []);
        @endphp
        
        @if (!empty($guestCart))
            <div class="cart-container">
<p class="table_header">Congratulations, your order qualifies for free shipping</p>

                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($guestCart as $item)
                            @php
                                $product = App\Models\Product::find($item['product_id']);
                            @endphp
                            @if ($product)
                                <tr>
                                    <td class="product-info">
                                        <img src="{{ asset('storage/products/' . $product->image1) }}" style="margin-left:5px;" class="img-fluid" alt="{{ $product->productName }}">
                                        <div>
                                            <p>{{ $product->productName }}</p>
                                            <p class="price">₹{{ number_format($product->discountPrice , 2) }}</p>
                                            <p>Metal: White Gold</p>
                                        </div>
                                    </td>
                                    <td class="quantity">
                                        <input type="number" value="{{ $item['product_qty'] }}" min="1" data-id="{{ $item['product_id'] }}">
                                    </td>
                                    <td class="subtotal-amount" id="subtotal-{{ $item['product_id'] }}">₹{{ number_format($product->price * $item['product_qty'], 2) }}</td>
                                    <td class="remove">
                                        <button class="remove-item" data-id="{{ $item['product_id'] }}"><i class="fas fa-times"></i></button>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align: center;">Your cart is empty.</p>
        @endif
    @endif
</div>

<!-- Coupon section -->
<div class="cart-page">
    <div class="coupon-section">
        <label for="coupon-code">Coupon:</label>
        <input type="text" id="coupon-code" placeholder="Enter Coupon Code">
        <button class="apply-coupon coupon">Apply Coupon</button>
    </div>
</div>

<!-- Cart totals -->
<div class="cart-page">
    <div class="cart-totals">
        <h3>Cart totals</h3>
        <p class="subtotal_l">
            <span>Subtotal</span>
            <span class="subtotal-amount" id="subtotal-amount">₹{{ number_format($subtotal, 2) }}</span>
        </p>
        <div class="subtotal_l">
            <span>Shipping</span>
            <div>
                <span id="shipping-cost">Flat Rate: ₹{{ number_format($shippingCost, 2) }}</span>
            </div>
        </div>
        <div class="subtotal_l">
            <span style="font-weight:600;">Total</span>
            <div>
                <span id="total-amount" style="font-weight:600;">₹{{ number_format($total, 2) }}</span>
            </div>
        </div>
    </div>
    <a href="/checkout" class="apply-coupon proceed">Proceed To Checkout</a>
</div>



@php
    $giftProduct->product_image1 = asset('storage/products/' . $giftProduct->product_image1);
@endphp

	<!-- Success Message Div -->
	<div id="success-message" style=""></div>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    $(document).ready(function () {
        // Initialize variables
        let currentDiscount = 0;
        let currentDiscountPercentage = 0;
        const shippingCost = 0; // Free shipping
        let appliedCouponCode = '';

        // Main function to update all cart totals
        function updateCartTotals() {
            let subtotal = 0;

            // Calculate subtotal from all products (excluding free gift)
            $(".cart-table tbody tr").each(function () {
                // Skip free gift row if it exists
                if ($(this).attr('id') === 'free-gift-product') return;

                const qty = parseFloat($(this).find(".quantity input").val()) || 0;
                const price = parseFloat($(this).find(".price").text().replace(/[₹,]/g, "")) || 0;
                const rowSubtotal = qty * price;

                $(this).find(".subtotal-amount").text(`₹${rowSubtotal.toFixed(2)}`);
                subtotal += rowSubtotal;
            });

            // Calculate total with shipping and discount
            let totalBeforeDiscount = subtotal + shippingCost;
            let total = totalBeforeDiscount - currentDiscount;

            // Handle free gift logic
            if (totalBeforeDiscount > 1000 && !$("#free-gift-product").length) {
                addFreeGift();
            } else if (totalBeforeDiscount <= 1000 && $("#free-gift-product").length) {
                removeFreeGift();
            }

            // Update displayed totals
            $("#subtotal-amount").text(`₹${subtotal.toFixed(2)}`);
            $("#shipping-cost").text(`Flat Rate: ₹${shippingCost.toFixed(2)}`);
            
            // Update or create discount display
            if (currentDiscount > 0) {
                if ($(".discount-row").length === 0) {
                    $(".cart-totals").prepend(`
                        <div class="subtotal_l discount-row">
                            <span>Discount (${appliedCouponCode})</span>
                            <span id="discount-amount">-₹${currentDiscount.toFixed(2)}</span>
                        </div>
                    `);
                } else {
                    $(".discount-row span:first").text(`Discount (${appliedCouponCode})`);
                    $("#discount-amount").text(`-₹${currentDiscount.toFixed(2)}`);
                }
            } else {
                $(".discount-row").remove();
            }
            
            $("#total-amount").text(`₹${total.toFixed(2)}`);

            // Update total in database
            $.ajax({
                url: "/cart/update-total",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    total: total,
                    discount: currentDiscount,
                    coupon_code: appliedCouponCode
                },
                success: function (response) {
                    if (response.success) {
                        console.log("Cart total updated successfully.");
                    }
                },
            });
        }

        // Add free gift to cart
        function addFreeGift() {
            const giftProduct = @json($giftProduct);
            const freeGiftHTML = `
                <tr id="free-gift-product">
                    <td class="product-info d-flex justify-content-around">
                        <img src="${giftProduct.product_image1}" class="img-fluid" alt="${giftProduct.product_name}">
                        <p class="">${giftProduct.product_name}</p>
                        <p class="free_gift">Free Gift</p>
                    </td>
                    <td class="quantity">1</td>
                    <td class="subtotal-amount">₹0.00</td>
                    <td class="remove">
                        <button class="remove-item" disabled><i class="fas fa-times"></i></button>
                    </td>
                </tr>
            `;
            $(".cart-table tbody").append(freeGiftHTML);
            showSuccessMessage("Free gift has been added to your cart!");
        }

        // Remove free gift from cart
        function removeFreeGift() {
            $("#free-gift-product").fadeOut(300, function () {
                $(this).remove();
                showSuccessMessage("Free gift has been removed from your cart.");
            });
        }

        // Show success/error messages
        function showSuccessMessage(message) {
            const successMessageDiv = $("#success-message");
            successMessageDiv.text(message).fadeIn().delay(3000).fadeOut();
        }

        // Quantity change handler
        $(".quantity input").on("input", function () {
            const id = $(this).data("id");
            const quantity = parseFloat($(this).val()) || 0;
            const price = parseFloat($(this).closest("tr").find(".price").text().replace(/[₹,]/g, "")) || 0;
            const productSubtotal = price * quantity;

            $(`#subtotal-${id}`).text(`₹${productSubtotal.toFixed(2)}`);
            updateCartTotals();

            $.ajax({
                url: "/cart/update",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    quantity: quantity,
                    subtotal: productSubtotal
                },
                success: function (response) {
                    if (!response.success) {
                        showSuccessMessage(response.message);
                    }
                },
            });
        });

        // Coupon application handler
        $(".apply-coupon").on("click", function() {
            const couponCode = $("#coupon-code").val().trim();

            if (!couponCode) {
                showSuccessMessage("Please enter a coupon code");
                return;
            }

            $.ajax({
                url: "/cart/apply-coupon",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    coupon_code: couponCode
                },
                success: function(response) {
                    if (response.success) {
                      currentDiscount = parseFloat((response.discount + "").replace(/,/g, "")) || 0;
                        currentDiscountPercentage = parseFloat((response.discount_percentage + "").replace(/,/g, "")) || 0;

                        appliedCouponCode = couponCode;
                        showSuccessMessage(response.message);
                    } else {
                        currentDiscount = 0;
                        currentDiscountPercentage = 0;
                        appliedCouponCode = '';
                        showSuccessMessage(response.message);
                    }
                    updateCartTotals();
                },
                error: function() {
                    currentDiscount = 0;
                    currentDiscountPercentage = 0;
                    appliedCouponCode = '';
                    showSuccessMessage("Error applying coupon. Please try again.");
                    updateCartTotals();
                }
            });
        });

        // Remove item handler
        $(".remove-item").on("click", function () {
            const id = $(this).data("id");
            const itemRow = $(this).closest("tr");

            itemRow.fadeOut(300, function () {
                $(this).remove();
                updateCartTotals();
            });

            $.ajax({
                url: "/cart/remove",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                },
                success: function (response) {
                    if (response.success) {
                        showSuccessMessage("Item removed from cart!");
                    } else {
                        showSuccessMessage(response.message);
                    }
                },
            });
        });

        // Remove coupon handler
        $(document).on("click", ".remove-coupon", function() {
            currentDiscount = 0;
            currentDiscountPercentage = 0;
            appliedCouponCode = '';
            $("#coupon-code").val('');
            showSuccessMessage("Coupon removed successfully.");
            updateCartTotals();
            
            $.ajax({
                url: "/cart/remove-coupon",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                }
            });
        });

        // Initialize cart totals
        updateCartTotals();
    });
</script>



@endsection



