<?php

/* =========================================
   YOUTH STORE - PUBLIC SHOP PAGE
   Saint John Catholic Church System
   -----------------------------------------
   - Displays products
   - Handles categories dynamically
   - Supports discounts
   - Cart handled in JS
   - Checkout via WhatsApp
========================================= */

include 'includes/db.php';
include 'includes/header.php';

/* =========================================
   FETCH ACTIVE CATEGORIES (ONLY WITH PRODUCTS)
========================================= */
$categories = $conn->query("
    SELECT DISTINCT c.*
    FROM youth_categories c
    INNER JOIN youth_products p ON p.category_id = c.id
    WHERE c.is_active = 1 AND p.is_active = 1
");

/* =========================================
   FETCH ALL ACTIVE PRODUCTS
========================================= */
$products = $conn->query("
    SELECT p.*, c.name AS category_name
    FROM youth_products p
    LEFT JOIN youth_categories c ON c.id = p.category_id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
");
?>

<!-- =========================================
     PAGE STYLES
========================================= -->
<style>
body {
    background: #FDF5E6;
    font-family: 'Roboto', sans-serif;
}

/* HERO SECTION */
.hero {
    text-align: center;
    padding: 30px 20px;
}

.hero h1 {
    color: #5D0011;
    margin-bottom: 5px;
}

.hero p {
    color: #444;
}

/* CATEGORY FILTERS */
.categories {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    padding: 10px;
}

.cat-btn {
    background: #5D0011;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.9rem;
}

.cat-btn:hover {
    background: #7a0018;
}

/* PRODUCT GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 20px;
}

/* PRODUCT CARD */
.card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
}

/* IMAGE */
.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* CONTENT */
.card-body {
    padding: 12px;
}

.title {
    font-weight: bold;
    margin-bottom: 5px;
}

/* PRICES */
.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.85rem;
}

.new-price {
    color: #5D0011;
    font-weight: bold;
    font-size: 1.1rem;
}

/* BUTTON */
.add-btn {
    margin-top: 10px;
    background: #D4AF37;
    border: none;
    padding: 8px;
    width: 100%;
    cursor: pointer;
    font-weight: bold;
    border-radius: 6px;
}

/* CART BUTTON */
.cart-float {
    position: fixed;
    bottom: 160px;
    right: 20px;
    background: #5D0011;
    color: white;
    padding: 12px 16px;
    border-radius: 30px;
    cursor: pointer;
    z-index: 9997;
}

/* CART PANEL */
.cart-panel {
    position: fixed;
    right: 20px;
    bottom: 220px;
    width: 320px;
    max-height: 60vh;
    background: white;
    box-shadow: -3px 0 10px rgba(0,0,0,0.2);
    padding: 15px;
    overflow-y: auto;
    display: none;
    border-radius: 16px;
    z-index: 10000;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
.cart-box{
    position: fixed;
    bottom: 140px;
    right: 20px;
    z-index: 999;
}

</style>

<!-- =========================================
     HERO SECTION
========================================= -->
<div class="hero">
    <h1>Youth Ministry Store</h1>
    <p>Support the youth through your purchases</p>
</div>

<!-- =========================================
     CATEGORY FILTERS
========================================= -->
<div class="categories">
    <button class="cat-btn" onclick="filterProducts('all')">All</button>

    <?php while($cat = $categories->fetch_assoc()): ?>
        <button class="cat-btn" onclick="filterProducts('<?= $cat['id'] ?>')">
            <?= htmlspecialchars($cat['name']) ?>
        </button>
    <?php endwhile; ?>
</div>

<!-- =========================================
     PRODUCT GRID
========================================= -->
<div class="grid" id="productGrid">

<?php while($p = $products->fetch_assoc()): ?>

    <?php
        // FINAL PRICE LOGIC
        $finalPrice = !empty($p['discount_price']) ? $p['discount_price'] : $p['price'];
    ?>

    <div class="card product" data-category="<?= $p['category_id'] ?>">

        <!-- PRODUCT IMAGE -->
        <img src="admin/uploads/youth_store/<?= htmlspecialchars($p['image']) ?>">

        <div class="card-body">

            <!-- TITLE -->
            <div class="title"><?= htmlspecialchars($p['name']) ?></div>

            <!-- PRICES -->
            <?php if(!empty($p['discount_price'])): ?>
                <div class="old-price">KSh <?= number_format($p['price']) ?></div>
            <?php endif; ?>

            <div class="new-price">KSh <?= number_format($finalPrice) ?></div>

            <!-- DESCRIPTION -->
            <p><?= htmlspecialchars($p['description']) ?></p>

            <!-- ADD TO CART -->
            <button class="add-btn"
                onclick="addToCart(
                    <?= $p['id'] ?>,
                    '<?= addslashes($p['name']) ?>',
                    <?= $finalPrice ?>
                )">
                Add to Cart
            </button>

        </div>
    </div>

<?php endwhile; ?>

</div>

<!-- =========================================
     CART BUTTON
========================================= -->
<div class="cart-float" onclick="toggleCart()">
    🛒 Cart (<span id="cartCount">0</span>)
</div>

<!-- =========================================
     CART PANEL
========================================= -->
<div class="cart-panel" id="cartPanel">

    <h3>Your Cart</h3>

    <div id="cartItems"></div>

    <hr>

    <p><b>Total: KSh <span id="cartTotal">0</span></b></p>

    <div class="checkout-form">

        <input type="text" id="custName" placeholder="Your Name" required>
        <input type="text" id="custPhone" placeholder="Phone Number" required>
        <input type="text" id="custLocation" placeholder="Location" required>

    </div>

    <button onclick="checkoutWhatsApp()" class="add-btn">
        Checkout on WhatsApp
    </button>

</div>

<!-- =========================================
     JAVASCRIPT CART SYSTEM
========================================= -->
<script>
/* CART STORAGE */
let cart = JSON.parse(localStorage.getItem('youth_cart')) || {};

/* ADD TO CART */
function addToCart(id, name, price) {

    if (!cart[id]) {
        cart[id] = {name: name, price: price, qty: 1};
    } else {
        cart[id].qty++;
    }

    updateCart();
}

/* UPDATE CART UI */
function updateCart() {

    let count = 0;
    let total = 0;
    let html = "";

    for (let id in cart) {

        let item = cart[id];

        count += item.qty;
        total += item.qty * item.price;

        html += `
            <p>
                ${item.name} x${item.qty}<br>
                KSh ${item.price * item.qty}
                <button onclick="decreaseQty(${id})">-</button>
                <button onclick="increaseQty(${id})">+</button>
            </p>
            <hr>
        `;

        localStorage.setItem('youth_cart', JSON.stringify(cart));
    }

    document.getElementById("cartCount").innerText = count;
    document.getElementById("cartTotal").innerText = total;
    document.getElementById("cartItems").innerHTML = html;
}

/* REMOVE ITEM */
function increaseQty(id) {
    cart[id].qty++;
    updateCart();
}

function decreaseQty(id) {
    if (cart[id].qty > 1) {
        cart[id].qty--;
    } else {
        delete cart[id];
    }
    updateCart();
}

/* TOGGLE CART */
function toggleCart() {
    let panel = document.getElementById("cartPanel");
    panel.style.display = panel.style.display === "block" ? "none" : "block";
}

/* WHATSAPP CHECKOUT */
function checkoutWhatsApp() {

    let name = document.getElementById("custName").value;
    let phone = document.getElementById("custPhone").value;
    let location = document.getElementById("custLocation").value;

    if (!name || !phone || !location) {
        alert("Please fill all details");
        return;
    }

    let message = `🛒 Youth Store Order\n\nName: ${name}\nPhone: ${phone}\nLocation: ${location}\n\n`;

    let total = 0;

    for (let id in cart) {
        let item = cart[id];
        let subtotal = item.qty * item.price;

        message += `- ${item.name} x${item.qty} = KSh ${subtotal}\n`;
        total += subtotal;
    }

    message += `\nTOTAL: KSh ${total}`;

    let url = "https://wa.me/254116268903?text=" + encodeURIComponent(message);

    window.open(url, "_blank");
}

/* CATEGORY FILTER */
function filterProducts(category) {

    let products = document.querySelectorAll(".product");

    products.forEach(p => {

        if (category === 'all') {
            p.style.display = "block";
        } else {
            p.style.display = (p.dataset.category === category) ? "block" : "none";
        }

    });
}
</script>

<?php include 'includes/footer.php'; ?>