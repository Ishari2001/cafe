<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { font-family:'Segoe UI', sans-serif; background:#f6f6f6; padding:20px; }
.container { max-width:900px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:25px; color:#2c1a0f; }

.section {
    margin-bottom:30px;
    padding:20px;
    border-radius:10px;
    background:#fafafa;
    border:1px solid #eee;
}
.section h3 {
    margin-bottom:15px;
    color:#2c1a0f;
}

.cart-item {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 0;
    border-bottom:1px solid #eee;
}
.cart-item img {
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}
.cart-info {
    flex:1;
    padding-left:15px;
}
.cart-info h4 {
    margin-bottom:5px;
}
.price {
    font-weight:bold;
    color:#d97706;
}
.total-line {
    display:flex;
    justify-content:space-between;
    font-weight:700;
    margin:10px 0;
}
.total-line span { color:#1e3a8a; }

input, textarea, select {
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

.btn-place {
    display:block;
    width:100%;
    padding:14px;
    margin-top:20px;
    border:none;
    background:linear-gradient(90deg,#f97316,#f59e0b);
    color:#fff;
    font-size:18px;
    border-radius:30px;
    cursor:pointer;
    font-weight:700;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
}
.btn-place:hover {
    transform:translateY(-2px);
}

/* Responsive */
@media(max-width:600px){
    .cart-item { flex-direction:column; align-items:flex-start; }
    .cart-item img { margin-bottom:10px; }
}
.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:#2c1a0f;
    border-radius:12px;
    margin-bottom:25px;
}

.navbar .logo {
    color:#fff;
    font-size:20px;
    font-weight:700;
}

.navbar a {
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    font-weight:500;
}

.navbar a:hover {
    text-decoration:underline;
}

</style>
</head>

<body>

<?php
// Ensure $settings is passed from controller
$siteName = $settings['site_name'] ?? 'Café Aroma';
$logo     = !empty($settings['logo'])
            ? base_url('uploads/'.$settings['logo'])
            : base_url('assets/images/logo.jpg');
?>
    <div class="navbar">
    <!-- Logo clickable -->
    <a href="<?= base_url('/') ?>" class="logo" style="display:flex; align-items:center; gap:10px; text-decoration:none; color:inherit;">
        <img src="<?= $logo ?>" alt="<?= esc($siteName) ?>" style="height:60px; width:60px; border-radius:10px;">
        <span><?= esc($siteName) ?></span>
    </a>

    <div>
        <a href="<?= base_url('/') ?>">
            <i class="fas fa-house"></i> Home
        </a>

        <a href="<?= base_url('menu') ?>">
            <i class="fas fa-utensils"></i> Menu
        </a>

        <a href="<?= base_url('menu/cart') ?>">
            <i class="fas fa-utensils"></i> Cart
        </a>
    </div>
</div>


<div class="container">

<h2>Checkout</h2>

<form method="post" action="<?= base_url('checkout/placeOrder') ?>" id="checkoutForm">

    <!-- CUSTOMER DETAILS -->
    <div class="section">
    <h3>👤 Customer Details</h3>
    <p><strong>Name:</strong> <?= esc($user['name'] ?? session('user_name')) ?></p>
    <p><strong>Phone:</strong> <?= esc($user['phone'] ?? '-') ?></p>

    <textarea name="address" placeholder="Delivery Address" rows="3" required></textarea>
</div>


    <!-- CART ITEMS -->
    <div class="section">
        <h3>🛒 Order Items</h3>

        <?php $subtotal = 0; ?>
        <?php foreach($cartItems as $item): ?>
            <?php $total = $item['price'] * $item['quantity']; $subtotal += $total; ?>
            <div class="cart-item">
                <img src="<?= base_url('uploads/'.$item['image']) ?>" alt="<?= esc($item['name']) ?>">
                <div class="cart-info">
                    <h4><?= esc($item['name']) ?></h4>
                    <p class="price">LKR <?= $item['price'] ?> × <?= $item['quantity'] ?> = <?= $total ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Delivery, Tax, Promo -->
        <div class="total-line">
            <span>Order Fee:</span>
            <span id="subtotal"><?= $subtotal ?></span>
        </div>
        <div class="total-line">
            <span>Delivery Fee:</span>
            <span id="deliveryFee">119</span>
        </div>
      <div class="total-line">
    <span>Processing fee:</span>
    <span id="tax">0</span>
</div>

        <div class="total-line">
            <span>Promo Discount:</span>
            <span id="promoDiscount">0</span>
        </div>
        <div class="total-line" style="font-size:20px; margin-top:10px;">
            <span>Total:</span>
            <span id="grandTotal"><?= $subtotal + 50 + round($subtotal*0.05) ?></span>
        </div>
        

        <input type="text" id="promoCode" placeholder="Promo Code (optional)">
        <input type="hidden" name="promo_code" id="promo_code">
<input type="hidden" name="discount_percent" id="discount_percent">
<input type="hidden" name="discount_amount" id="discount_amount">
<input type="hidden" name="final_amount" id="final_amount">

        <button type="button" onclick="applyPromo()" style="margin-top:5px; padding:8px 16px; border:none; border-radius:8px; background:#f59e0b; color:#fff;">Apply Promo</button>
<div style="margin-top:15px;">
    <label><strong>Select Order Date & Time</strong></label>
    <input type="datetime-local" name="delivery_datetime" id="order_time" required>
    <small id="holidayMessage" style="color:red; display:none;">⚠ Selected day is a holiday!</small>
</div>

    </div>

    <!-- PAYMENT -->
    <div class="section">
        <h3>💳 Payment Method</h3>
        <label><input type="radio" name="payment_method" value="cash" checked> Cash</label><br>
        <label><input type="radio" name="payment_method" value="card"> Card</label><br>
        <label><input type="radio" name="payment_method" value="qr"> QR Payment</label>
    </div>

    <button type="submit" class="btn-place">
        <i class="fas fa-credit-card"></i> Place Order
    </button>
</form>
</div>

<script>
let subtotal = <?= $subtotal ?>;
let deliveryFee = 119;
let promoDiscount = 0;
let tax = 0;

// ================= Processing Fee =================
// Use dynamic rates from settings (fallback if not set)
let processingLow  = <?= $settings['processing_fee_low'] ?? 3 ?>;   // % for ≤5000
let processingHigh = <?= $settings['processing_fee_high'] ?? 2.5 ?>; // % for >5000

function calculateProcessingFee() {
    let rate = subtotal > 5000 ? (processingHigh / 100) : (processingLow / 100);
    return Math.round(subtotal * rate);
}

// ================= Update Totals =================
function updateTotals() {

    tax = calculateProcessingFee();

    document.getElementById('tax').innerText = tax;
    document.getElementById('promoDiscount').innerText = promoDiscount;

    let grandTotal = subtotal + deliveryFee + tax - promoDiscount;

    document.getElementById('grandTotal').innerText = grandTotal;

    // hidden inputs for backend
    document.getElementById('discount_amount').value = promoDiscount;
    document.getElementById('final_amount').value = grandTotal;
}

// ================= Apply Promo =================
function applyPromo() {

    let code = document.getElementById('promoCode').value.trim();

    if (!code) {
        alert('Enter promo code');
        return;
    }

    fetch("<?= base_url('checkout/apply-promo') ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: "promo_code=" + code + "&subtotal=" + subtotal
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === 'success') {

            promoDiscount = parseInt(data.discount);

            document.getElementById('promo_code').value = code;
            document.getElementById('discount_percent').value = data.discount_percent ?? 0;

            alert(data.message + " (LKR " + promoDiscount + ")");

        } else {

            promoDiscount = 0;
            alert(data.message);

        }

        updateTotals();
    });
}

// ================= Init =================
updateTotals();
</script>




<script>
const OPEN_HOUR = 9;      // 9 AM
const CLOSE_HOUR = 22;    // 10 PM
const PREP_MINUTES = 30;  // default prep
const holidays = <?= json_encode($holidays) ?>; // {"2026-01-27":"New Year", ...}

window.addEventListener('load', function () {
    const orderTime = document.getElementById('order_time');
    const holidayMsg = document.getElementById('holidayMessage');
    const checkoutForm = document.getElementById('checkoutForm');
    if (!orderTime) return;

    // ===== Set default datetime (now + prep time) =====
    let now = new Date();
    now.setMinutes(now.getMinutes() + PREP_MINUTES);
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset()); // timezone fix
    orderTime.value = now.toISOString().slice(0,16);
    orderTime.min = orderTime.value;

    // ===== Holiday & Business Hours Check =====
    function checkOrderTime(showAlert = false) {
        const val = orderTime.value;
        if (!val) return false;

        const selectedDate = val.split('T')[0]; // YYYY-MM-DD
        const selected = new Date(val);
        const hour = selected.getHours();

        // Holiday block
        if (holidays.hasOwnProperty(selectedDate)) {
            holidayMsg.innerText = `⚠ Holiday: ${holidays[selectedDate]}. Orders not allowed.`;
            holidayMsg.style.display = 'block';
            if (showAlert) alert(`⚠ Selected date is a holiday: ${holidays[selectedDate]}. Please choose another date.`);
            return false; // ❌ BLOCK order
        } else {
            holidayMsg.style.display = 'none';
        }

        // Past datetime block
        const now = new Date();
        if (selected < now) {
            if (showAlert) alert("Past date & time not allowed");
            return false;
        }

        // Business hours block
        if (hour < OPEN_HOUR || hour >= CLOSE_HOUR) {
            if (showAlert) alert(`Orders allowed only between ${OPEN_HOUR}:00 and ${CLOSE_HOUR}:00`);
            return false;
        }

        return true;
    }

    // Run on input change (optional alert)
    orderTime.addEventListener('change', function() {
        checkOrderTime(true);
    });

    // Form submit validation
    checkoutForm.addEventListener('submit', function(e) {
        if (!checkOrderTime(true)) e.preventDefault();
    });
});
</script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>
