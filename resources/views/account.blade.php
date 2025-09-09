@extends('layouts.main')

@section('content')

    <style>
        /* Using a standard font since custom fonts from local files are not supported */
       /* Using a standard font since custom fonts from local files are not supported */
body {
    font-family: sans-serif;
    background-color: #f2ecdd;
    color: #0f2a1d;
    margin: 0;
    padding: 0;
}
.account-container-main {
    display: flex;
    justify-content: center;
}

/* The main container for the entire page */
.account-container {
    display: flex;
    flex-direction: column; /* Stacks vertically on smaller screens */
    width: 100%;
    max-width: 1300px;
    padding: 20px;
    gap: 20px;
}

/* Media query for larger screens (e.g., tablets and desktops) */
@media (min-width: 768px) {
    .account-container {
        flex-direction: row; /* Switches to a row layout */
        padding: 40px;
        gap: 40px;
    }
}

/* Sidebar styling */
.sidebar-acc {
    width: 100%; /* Takes full width on mobile */
    border-bottom: 1px solid #ddd;
    padding-bottom: 20px;
}

/* Adjusts sidebar for desktop view */
@media (min-width: 768px) {
    .sidebar-acc {
        width: 250px;
        border-bottom: none;
        border-right: 1px solid #ddd;
    }
}

.sidebar-acc h2 {
    margin-bottom: 30px;
}

.menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu li {
    border-bottom: 1px solid #ddd;
}

.menu li:first-child {
    border-top: 1px solid #ddd;
}

.menu a {
    display: block;
    padding: 15px;
    text-decoration: none;
    color: #0f2a1d;
}

.menu a.active {
    background-color: #0f2a1d;
    color: #f2ecdd;
    border-radius: 10px;
}

/* Main content area */
.content {
    flex: 1;
    overflow-y: auto; /* Enables vertical scrolling for the content area */
    padding-top: 20px;
}

/* Hides all content sections by default */
.content-section {
    display: none;
}

/* Shows the active content section */
.content-section.active {
    display: block;
}

.content h3 {
    margin-bottom: 20px;
}

/* Form layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr; /* Single column on mobile */
    gap: 15px;
}

/* Switches to a two-column grid on larger screens */
@media (min-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-size: 12px;
    margin-bottom: 5px;
}

.form-group input {
    padding: 8px;
    border: 1px solid #0f2a1d;
    border-radius: 5px;
    background-color: #f2ecdd;
    color: #0f2a1d;
    font-size: 14px;
}

/* Media query to revert to larger font sizes on desktop */
@media (min-width: 768px) {
    .form-group label {
        font-size: 14px;
    }
    .form-group input {
        font-size: 16px;
        padding: 10px;
    }
}

/* Edit button styling */
.btn-edit {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #0f2a1d;
    color: #f2ecdd;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-edit:hover {
    opacity: 0.9;
}

.btn-container-in {
    margin: 20px 0;
}

/* Order section styling */
.order-tabs {
    display: flex;
    justify-content: flex-start;
    margin-bottom: 20px;
    background-color: #e2d9c4;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #ccc;
}

.order-tab {
    padding: 10px 20px;
    cursor: pointer;
    font-weight: bold;
    color: #666;
    transition: background-color 0.3s, color 0.3s;
    width: 50%;
    text-align: center;
}

.order-tab.active {
    background-color: #0f2a1d;
    color: #f2ecdd;
}

.order-card {
    background-color: #f5f2e8;
    border-radius: 15px;
    padding: 10px 30px;
    margin-bottom: 20px;
    display: flex;
    flex-direction: row; /* Stacks elements vertically on smaller screens */
    gap: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

@media (min-width: 500px) {
    .order-card {
        flex-direction: row; /* Switches to row on larger screens */
    }
}

.order-card img {
    width: 100px;
    height: 100px;
    border-radius: 10px;
    object-fit: cover;
}

.order-details {
    flex-grow: 1;
}

.order-details h4 {
    margin: 0 0 5px 0;
    font-size: 16px;
}

.order-details p {
    margin: 0;
    font-size: 14px;
    color: #666;
}

.order-details .price {
    font-size: 16px;
    font-weight: bold;
    color: #0f2a1d;
}

.order-details .old-price {
    text-decoration: line-through;
    color: #aaa;
    font-size: 14px;
    margin-left: 5px;
}

.order-actions {
    display: flex;
    gap: 10px;
    flex-direction: row; /* Arranges buttons side-by-side on mobile */
    align-items: center;
    justify-content: center;
}

@media (min-width: 500px) {
    .order-actions {
        flex-direction: column; /* Switches to vertical on larger screens */
        align-items: flex-end;
    }
   
}

.order-btn {
    padding: 6px 10px;
    border-radius: 8px;
    cursor: pointer;
    border: 1px solid #0f2a1d;
    font-size: 10px;
}

.track-btn {
    background-color: #0f2a1d;
    color: #f2ecdd;
}

.cancel-btn {
    background-color: transparent;
    color: #0f2a1d;
}

.view-details {
    font-size: 12px;
    color: #0f2a1d;
    text-decoration: none;
    align-self: flex-start;
    margin-top: 5px;
}

@media (min-width: 500px) {
    .view-details {
        align-self: center;
    }
    .order-tab{
        font-size:0.8rem;
    }
    
}

@media (max-width: 500px) {
     .order-details .price{
        font-size:10px
    }
    .order-details h4{
        font-size:12px
        
    }
    .btn-container-in{
        margin:10px;
    display: flex;
    gap: 10px;
    }
    .order-card img{
        width: 80px;
    }
}


    </style>

    <div class="account-container-main">
        <div class="account-container">
            <div class="sidebar-acc">
                <h2>My Account</h2>
                <ul class="menu">
                    <li><a href="#" class="nav-link active" data-section="personal-info">Personal Information</a></li>
                    <li><a href="#" class="nav-link" data-section="my-orders">My orders</a></li>
                    <li><a href="#" class="nav-link" data-section="favorite">Favorite</a></li>
                    <li><a href="#" class="nav-link" data-section="cart">Cart</a></li>
                    <li><a href="#" class="nav-link" data-section="sign-out">Sign out</a></li>
                </ul>
            </div>

            <div class="content">
                <div id="personal-info" class="content-section active">
                    <h3>Personal Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" value="Vasanth" disabled>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" value="Kumar V" disabled>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="vasanth@gmail.com" disabled>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" value="+91 9876543210" disabled>
                        </div>
                        <div class="form-group">
                            <label>Flat</label>
                            <input type="text" value="11/88a, Radha Illam" disabled>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" value="Nall Road" disabled>
                        </div>
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" value="Sirumugai, Coimbatore" disabled>
                        </div>
                        <div class="form-group">
                            <label>State</label>
                            <input type="text" value="Tamil Nadu" disabled>
                        </div>
                        <div class="form-group">
                            <label>Pin Code</label>
                            <input type="text" value="641302" disabled>
                        </div>
                    </div>
                    <button class="btn-edit" id="editBtn">✏ Edit</button>
                </div>

                <div id="my-orders" class="content-section">
                    <div class="order-tabs">
                        <div class="order-tab active" data-tab="current-order">Current Order</div>
                        <div class="order-tab" data-tab="previous-purchase">Previous Purchase</div>
                    </div>

                    <div id="current-order" class="order-tab-content active">
                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2021/06/22/21/20/ring-6357278_1280.jpg" alt="Product Image">
                            <div class="order-details">
                                <h4>Enticing petit drop earing</h4>
                                <p><span class="price">₹44,112.11</span> <span class="old-price">₹54,112.11</span></p>
                                <div class="btn-container-in">
                                    <button class="order-btn track-btn">Track Shipment</button>
                                    <button class="order-btn cancel-btn">Cancel Order</button>
                                </div>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>

                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2018/05/08/16/11/gold-ring-with-eye-3383363_1280.png" alt="Product Image">
                            <div class="order-details">
                                <h4>Enchanting Gold Ring</h4>
                                <p><span class="price">₹44,112.11</span> <span class="old-price">₹54,112.11</span></p>
                                <div class="btn-container-in">
                                    <button class="order-btn track-btn">Track Shipment</button>
                                    <button class="order-btn cancel-btn">Cancel Order</button>
                                </div>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>

                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2016/11/29/03/40/amethyst-1867160_1280.jpg" alt="Product Image">
                            <div class="order-details">
                                <h4>Stunning Amethyst Pendant</h4>
                                <p><span class="price">₹44,112.11</span> <span class="old-price">₹54,112.11</span></p>
                                <div class="btn-container-in">
                                    <button class="order-btn track-btn">Track Shipment</button>
                                    <button class="order-btn cancel-btn">Cancel Order</button>
                                </div>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>
                    </div>

                    <div id="previous-purchase" class="order-tab-content" style="display: none;">
                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2016/11/29/03/40/amethyst-1867160_1280.jpg" alt="Product Image">
                            <div class="order-details">
                                <h4>Stunning Amethyst Pendant</h4>
                                <p>Order Placed: 17 July 2025</p>
                                <p>Order Number: 106-89716282-898902</p>
                                <p>Delivered: 21 July 2025</p>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>
                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2021/06/22/21/20/ring-6357278_1280.jpg" alt="Product Image">
                            <div class="order-details">
                                <h4>Enticing petit drop earing</h4>
                                <p>Order Placed: 17 July 2025</p>
                                <p>Order Number: 106-89716282-898902</p>
                                <p>Delivered: 21 July 2025</p>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>
                        <div class="order-card">
                            <img src="https://cdn.pixabay.com/photo/2018/05/08/16/11/gold-ring-with-eye-3383363_1280.png" alt="Product Image">
                            <div class="order-details">
                                <h4>Enchanting Gold Ring</h4>
                                <p>Order Placed: 17 July 2025</p>
                                <p>Order Number: 106-89716282-898902</p>
                                <p>Delivered: 21 July 2025</p>
                            </div>
                            <div class="order-actions">
                                <a href="#" class="view-details">view details</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="favorite" class="content-section">
                    <h3>Favorite Items</h3>
                    <p>You have no saved favorite items.</p>
                </div>

                <div id="cart" class="content-section">
                    <h3>Your Cart</h3>
                    <p>Your cart is empty.</p>
                </div>

                <div id="sign-out" class="content-section">
                    <h3>Sign Out</h3>
                    <p>Are you sure you want to sign out?</p>
                    <button class="btn-edit" onclick="window.location.href='/logout'">Sign Out</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Logic to switch content sections
            const navLinks = document.querySelectorAll('.nav-link');
            const contentSections = document.querySelectorAll('.content-section');
            
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const sectionId = link.getAttribute('data-section');

                    // Remove active class from all links and sections
                    navLinks.forEach(nav => nav.classList.remove('active'));
                    contentSections.forEach(section => section.classList.remove('active'));

                    // Add active class to clicked link and corresponding section
                    link.classList.add('active');
                    document.getElementById(sectionId).classList.add('active');
                });
            });

            // Logic to toggle "Edit" mode for personal info
            const editBtn = document.getElementById("editBtn");
            const inputs = document.querySelectorAll("#personal-info .form-group input");

            if (editBtn) {
                editBtn.addEventListener("click", () => {
                    const isDisabled = inputs[0].disabled;
                    inputs.forEach(input => input.disabled = !isDisabled);
                    editBtn.textContent = isDisabled ? "💾 Save" : "✏ Edit";
                });
            }
            
            // Logic for switching between order tabs
            document.querySelectorAll('.order-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    
                    // Remove active class from all tabs
                    document.querySelectorAll('.order-tab').forEach(t => t.classList.remove('active'));
                    // Hide all tab content
                    document.querySelectorAll('.order-tab-content').forEach(c => c.style.display = 'none');
                    
                    // Add active class to clicked tab
                    tab.classList.add('active');
                    // Show the corresponding tab content
                    document.getElementById(tabId).style.display = 'block';
                });
            });
        });

    </script>
@endsection