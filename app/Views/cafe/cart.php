<?php
// Cart Page View: app/Views/cafe/cart.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --green:#06c167;
    --gray:#f6f6f6;
    --border:#e5e5e5;
    --danger:#e11d48;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:system-ui}
body{background:#fff;color:#111}

/* NAVBAR */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    background:#fff;
    padding:16px 6%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid var(--border);
}
.logo{font-size:22px;font-weight:800}
.nav-right a{margin-left:18px;font-weight:600}

/* PAGE */
.cart-page{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:30px;
    padding:40px 6%;
}
.cart-title{
    font-size:28px;
    margin-bottom:20px;
}

/* CART ITEM */
.cart-item{
    display:flex;
    gap:16px;
    padding:16px;
    border:1px solid var(--border);
    border-radius:14px;
    margin-bottom:18px;
}
.cart-item img{
    width:110px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}
.cart-info{flex:1}
.cart-info h4{font-size:16px;margin-bottom:4px}
.cart-info p{font-size:14px;color:#666}

.cart-actions{
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    align-items:flex-end;
}

/* QTY */
.qty-box{
    display:flex;
    align-items:center;
    border:1px solid var(--border);
    border-radius:30px;
    overflow:hidden;
}
.qty-box button{
    width:36px;
    height:36px;
    border:none;
    background:#fff;
    font-size:18px;
    cursor:pointer;
}
.qty-box span{
    width:36px;
    text-align:center;
    font-weight:700;
}

/* REMOVE */
.remove-btn{
    background:none;
    border:none;
    color:var(--danger);
    font-size:18px;
    cursor:pointer;
}

/* SUMMARY */
.summary{
    border:1px solid var(--border);
    border-radius:16px;
    padding:20px;
    height:fit-content;
    position:sticky;
    top:90px;
}
.summary h3{margin-bottom:16px}
.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}
.total{
    font-size:20px;
    font-weight:800;
}
.checkout-btn{
    width:100%;
    margin-top:14px;
    padding:14px;
    border:none;
    border-radius:30px;
    background:var(--green);
    color:#fff;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:60px;
    border:1px solid var(--border);
    border-radius:16px;
}

/* MOBILE */
@media(max-width:900px){
    .cart-page{grid-template-columns:1fr}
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

<!-- NAVBAR -->
<header class="navbar">
    <!-- LOGO -->
    <a href="<?= base_url('/') ?>" class="logo" style="display:flex; align-items:center; gap:10px; text-decoration:none; color:inherit;">
        <img src="<?= $logo ?>" alt="<?= esc($siteName) ?>" style="height:60px; width:60px; border-radius:10px;">
        <span><?= esc($siteName) ?></span>
    </a>

    <div class="nav-right">
        <a href="<?= base_url('menu') ?>">Menu</a>
        <a href="<?= base_url('menu/cart') ?>">
            <i class="fas fa-cart-shopping"></i>
            (<span id="cart-count"><?= session('cart_count') ?? 0 ?></span>)
        </a>
    </div>
</header>



<?php if(empty($cartItems)): ?>
<div class="cart-page">
    <div class="empty">
        <h2>Your cart is empty ☕</h2><br>
        <button class="checkout-btn" onclick="location.href='<?= base_url('menu') ?>'">
            Browse Menu
        </button>
    </div>
</div>
<?php else: ?>

<div class="cart-page">

<!-- LEFT -->
<div>
<h2 class="cart-title">Your Order</h2>

<?php $grandTotal=0; foreach($cartItems as $item):
$itemTotal=$item['price']*$item['quantity'];
$grandTotal+=$itemTotal; ?>

<div class="cart-item" id="row-<?= $item['cart_id'] ?>">
    <img src="<?= base_url('uploads/'.$item['image']) ?>">

    <div class="cart-info">
        <h4><?= esc($item['name']) ?></h4>
        <p>LKR <?= $item['price'] ?></p>
        <p><strong>LKR <span class="item-total"><?= $itemTotal ?></span></strong></p>
    </div>

    <div class="cart-actions">
        <div class="qty-box">
            <button onclick="updateQty(<?= $item['cart_id'] ?>,'minus')">−</button>
            <span id="qty-<?= $item['cart_id'] ?>"><?= $item['quantity'] ?></span>
            <button onclick="updateQty(<?= $item['cart_id'] ?>,'plus')">+</button>
        </div>

        <button class="remove-btn" onclick="removeItem(<?= $item['cart_id'] ?>)">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</div>

<?php endforeach; ?>
</div>

<!-- RIGHT -->
<!-- RIGHT -->
<div class="summary">
    <h3>Summary</h3>
    <div class="summary-row">
        <span>Total</span>
        <span class="total">LKR <span id="grand-total"><?= $grandTotal ?></span></span>
    </div>

    <!-- Banner for processing fee -->
    <div id="processing-banner" style="display:none; margin-top:15px; padding:12px; border-radius:12px; font-weight:600; text-align:center;"></div>

    <button class="checkout-btn" onclick="goCheckout()">
        Go to checkout
    </button>
</div>


</div>
<?php endif; ?>


<script>
function goCheckout(){
<?php if(session()->has('logged_in')): ?>
    window.location.href = "<?= base_url('menu/checkout') ?>";
<?php else: ?>
    window.location.href = "<?= base_url('login?redirect=cart') ?>";
<?php endif; ?>
}
</script>

<script>
function updateQty(cartId, action){
    fetch("<?= base_url('menu/updateQty') ?>",{
        method:"POST",
        headers:{
            "X-Requested-With":"XMLHttpRequest",
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:`cart_id=${cartId}&action=${action}`
    })
    .then(res=>res.json())
    .then(data=>{
        console.log(data); // debug: check server response
        if(data.status==='success'){
            const row = document.getElementById('row-'+cartId);
            const qtySpan = document.getElementById('qty-'+cartId);
            const itemTotalSpan = row.querySelector('.item-total');

            if(data.qty === 0){
                row.remove(); // remove row if qty is 0
            } else {
                qtySpan.innerText = data.qty;
                itemTotalSpan.innerText = data.itemTotal;
            }

            // Update grand total and cart count
            const grandTotalEl = document.getElementById('grand-total');
            const cartCountEl = document.getElementById('cart-count');
            grandTotalEl.innerText = data.grandTotal;
            cartCountEl.innerText = data.cartCount;

            // Optional: if cart is empty now, show empty message
            if(data.cartCount === 0){
                document.querySelector('.cart-page').innerHTML = `
                    <div class="empty">
                        <h2>Your cart is empty ☕</h2><br>
                        <button class="checkout-btn" onclick="location.href='<?= base_url('menu') ?>'">
                            Browse Menu
                        </button>
                    </div>
                `;
            }
        }
    })
    .catch(err=>{
        console.error('Error updating quantity:', err);
    });
}

function removeItem(cartId){
    fetch("<?= base_url('menu/removeItem') ?>",{
        method:"POST",
        headers:{
            "X-Requested-With":"XMLHttpRequest",
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:`cart_id=${cartId}`
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            const row = document.getElementById('row-'+cartId);
            row.remove();

            document.getElementById('grand-total').innerText = data.grandTotal;
            document.getElementById('cart-count').innerText = data.cartCount;

            // Show empty message if cart is now empty
            if(data.cartCount === 0){
                document.querySelector('.cart-page').innerHTML = `
                    <div class="empty">
                        <h2>Your cart is empty ☕</h2><br>
                        <button class="checkout-btn" onclick="location.href='<?= base_url('menu') ?>'">
                            Browse Menu
                        </button>
                    </div>
                `;
            }
        }
    })
    .catch(err=>{
        console.error('Error removing item:', err);
    });
}
</script>

<script>
// Use dynamic rates from Super Admin settings
let processingLow  = <?= $settings['processing_fee_low'] ?? 3 ?>;    // ≤5000
let processingHigh = <?= $settings['processing_fee_high'] ?? 2.5 ?>; // >5000

// Show processing fee banner based on grand total
function showProcessingBanner() {
    const grandTotalEl = document.getElementById('grand-total');
    const banner = document.getElementById('processing-banner');
    const total = parseFloat(grandTotalEl.innerText);

    let feePercent, message;

    if (total > 5000) {
        feePercent = processingHigh;
        message = `✅ Orders above LKR 5000: Processing fee is ${feePercent}%`;
        banner.style.background = "#e6fffa";  // light green
        banner.style.color = "#065f46";       // dark green
        banner.style.border = "1px solid #10b981";
    } else {
        feePercent = processingLow;
        message = `⚠ Orders below or equal LKR 5000: Processing fee is ${feePercent}%`;
        banner.style.background = "#fff7ed";  // light orange
        banner.style.color = "#9a3412";       // dark orange
        banner.style.border = "1px solid #f97316";
    }

    banner.innerText = message;
    banner.style.display = "block";
}

// Initial call
showProcessingBanner();

// Update banner dynamically if cart changes
function updateBannerAfterCartChange(grandTotal) {
    document.getElementById('grand-total').innerText = grandTotal;
    showProcessingBanner();
}
</script>


</body>
</html>
