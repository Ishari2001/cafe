<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<style>
:root{
    --bg:#f8fafc;
    --glass:rgba(255,255,255,.75);
    --primary:#6f4e37;
    --accent:#22c55e;
    --dark:#020617;
    --muted:#64748b;
    --radius:22px;
}

*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}
body{background:var(--bg);color:var(--dark);line-height:1.6}
html{scroll-behavior:smooth}

/* ================= NAVBAR ================= */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    padding:14px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    backdrop-filter:blur(14px);
    background:var(--glass);
    border-bottom:1px solid rgba(255,255,255,.5);
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
    font-weight:900;
    font-size:22px;
    color:var(--primary);
}
.logo img{
    width:50px;
    height:50px;
    border-radius:50%;
}

.nav-right{
    display:flex;
    align-items:center;
    gap:18px;
}
.nav-right a{
    text-decoration:none;
    font-weight:600;
    color:var(--dark);
}

/* ================= HERO ================= */
.hero{
    min-height:85vh;
    padding:80px 8%;
    background:
        linear-gradient(120deg,rgba(0,0,0,.65),rgba(0,0,0,.3)),
        url("<?= base_url('assets/images/hero.jpg') ?>") center/cover;
    color:#fff;
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.hero h1{
    font-size:clamp(36px,5vw,60px);
    max-width:580px;
}
.hero p{
    margin:16px 0 28px;
    font-size:18px;
    opacity:.9;
}
.hero a{
    width:max-content;
    padding:14px 36px;
    border-radius:999px;
    background:linear-gradient(135deg,#22c55e,#4ade80);
    color:#fff;
    font-weight:800;
    text-decoration:none;
    box-shadow:0 20px 40px rgba(34,197,94,.4);
}

/* ================= PROMO ================= */
.promo {
    padding:30px 8%;
}

.promo h2 {
    margin-bottom:25px;
    color:#6f4e37;
    font-family:'Inter',sans-serif;
    font-weight:800;
    font-size:24px;
}

.promo-grid {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.promo-box {
    flex:1 1 300px;
    background:linear-gradient(145deg, #a97456, #8b5e3c);
    color:#fff;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    display:flex;
    flex-direction:column;
    transition:transform 0.3s, box-shadow 0.3s;
    cursor:pointer;
}

.promo-box:hover {
    transform:translateY(-8px);
    box-shadow:0 25px 45px rgba(0,0,0,0.25);
}

.promo-box img {
    width:100%;
    height:180px;
    object-fit:cover;
}

.promo-content {
    padding:16px;
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.promo-content h3 {
    margin-bottom:8px;
    font-size:20px;
    font-weight:700;
}

.promo-content p {
    font-size:14px;
    opacity:0.9;
    margin-bottom:12px;
    line-height:1.4;
}

.promo-content small {
    font-size:12px;
    opacity:0.75;
}

.no-promo {
    color:#666;
    font-size:14px;
}

/* Responsive */
@media(max-width:900px) {
    .promo-grid {
        flex-direction:column;
    }
}



/* ================= CATEGORIES ================= */
.categories{
    padding:30px 8%;
    display:flex;
    gap:14px;
    overflow-x:auto;
}
.category{
    padding:12px 26px;
    border-radius:999px;
    background:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}
.category:hover{
    transform:translateY(-4px);
    background:var(--primary);
    color:#fff;
}

/* ================= WHY ================= */
.why{
    background:#fff;
    padding:70px 8%;
}
.why h2{margin-bottom:30px}
.why-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:30px;
}
.why-box{
    background:#f9fafb;
    padding:28px;
    border-radius:var(--radius);
    font-weight:600;
}
.why-box i{
    font-size:28px;
    color:var(--primary);
    margin-bottom:12px;
}

/* ================= MENU ================= */
.menu{
    padding:70px 8% 130px;
    cursor: pointer;
}
.menu h2{margin-bottom:30px}
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:32px;
}
.item{
    background:#fff;
    border-radius:var(--radius);
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,.12);
    transition:.35s;
}
.item:hover{
    transform:translateY(-10px) scale(1.02);
}
.item img{
    width:100%;
    height:190px;
    object-fit:cover;
}
.item-body{
    padding:20px;
}
.item-body h4{font-size:18px}
.price{
    font-weight:800;
    color:var(--primary);
    margin:8px 0 14px;
}
.add-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 24px;
    border-radius:999px;
    background:var(--dark);
    color:#fff;
    text-decoration:none;
    font-weight:700;
}

/* ================= CART ================= */
.cart{
    position:fixed;
    right:28px;
    bottom:28px;
    background:var(--dark);
    color:#fff;
    padding:16px 28px;
    border-radius:999px;
    font-weight:800;
    box-shadow:0 30px 60px rgba(0,0,0,.4);
}

/* ================= FOOTER ================= */
footer{
    background:#020617;
    color:#fff;
    padding:80px 8% 35px;
}
.footer-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:40px;
}
footer p{opacity:.7;margin:6px 0}
.footer-bottom{
    margin-top:30px;
    border-top:1px solid #1e293b;
    padding-top:20px;
    text-align:center;
    opacity:.6;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .hero{text-align:center}
    .hero a{margin:auto}
}
</style>


</head>


<body>

<?php
$settings = $settings ?? [];
$siteName = $settings['site_name'] ?? 'Cafe Aroma';
$logo     = !empty($settings['logo'])
            ? base_url('uploads/' . $settings['logo'])
            : base_url('assets/images/logo.jpg');
?>


<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">
    <img src="<?= $logo ?>" alt="<?= esc($siteName) ?>">
    <?= esc($siteName) ?>
</div>

    <div class="nav-right">
        <a href="<?= base_url('menu') ?>"><i class="fa fa-utensils"></i> Menu</a>
        <a href="<?= base_url('login') ?>"><i class="fa fa-user"></i> Login</a>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <h1>Modern Coffee. Seamless Ordering.</h1>
    <p>Premium café experience with fast, table-side ordering.</p>
    <a href="<?= base_url('menu') ?>">Order Now</a>
</section>

<!-- PROMO -->
<section class="promo">
    <h2>OFFERS</h2>

    <div class="promo-grid">
        <?php if(!empty($promotions)): ?>
            <?php foreach($promotions as $promo): ?>
                <div class="promo-box" onclick="addPromoToCart('<?= $promo['promo_code'] ?>')">

    <?php if(!empty($promo['image'])): ?>
        <img src="<?= base_url('uploads/promotions/'.$promo['image']) ?>" 
             alt="<?= esc($promo['title']) ?>">
    <?php endif; ?>
    <div class="promo-content">
        <h3><?= esc($promo['title']) ?></h3>
        <div class="promo-badge">
            <span class="code"><?= esc($promo['promo_code']) ?></span>
            <span class="discount"><?= esc($promo['discount_percent']) ?>% OFF</span>
        </div>
        <p><?= esc($promo['description']) ?></p>
        <small>
            <?= date('d M Y', strtotime($promo['start_date'])) ?>
            -
            <?= date('d M Y', strtotime($promo['end_date'])) ?>
        </small>
    </div>
</div>

            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-promo">No active promotions at the moment.</p>
        <?php endif; ?>
    </div>
</section>



<!-- CATEGORIES -->
<section class="categories">
<?php foreach($categories as $cat): ?>
    <div class="category" onclick="filterItems(<?= $cat['id'] ?>)"><?= esc($cat['name']) ?></div>
<?php endforeach; ?>
  <div class="category" onclick="filterItems(0)">All</div>

</section>

<!-- MENU -->
<section class="menu">
<h2>Popular Items</h2>
<div class="menu-grid" id="menu-grid">
    <?php foreach($items as $item): ?>
    <div class="item" data-category="<?= $item['category_id'] ?>">
        <img src="<?= $item['image'] ? base_url('uploads/'.$item['image']) : base_url('assets/images/hero.jpg') ?>">
        <div class="item-body">
            <h4><?= esc($item['name']) ?></h4>
            <div class="price">LKR <?= esc($item['price']) ?></div>
            <a class="add-btn" onclick="addToCart(<?= $item['id'] ?>)">
    <i class="fa fa-plus"></i> Add
</a>

        </div>
    </div>
    <?php endforeach; ?>
</div>
</section>


<!-- WHY -->
<section class="why">
<h3> Why <?= esc($siteName) ?></h3>


<div class="why-grid">
    <div class="why-box"><i class="fa fa-bolt"></i> Fast Service</div>
    <div class="why-box"><i class="fa fa-coffee"></i> Premium Coffee</div>
    <div class="why-box"><i class="fa fa-mobile"></i> Easy Ordering</div>
    <div class="why-box"><i class="fa fa-lock"></i> Secure Payments</div>
</div>
</section>



<!-- CART -->
<a href="<?= base_url('menu/cart') ?>" class="cart">
<i class="fa fa-cart-shopping"></i>
<span id="cart-count"><?= session('cart_count') ?? 0 ?></span>
</a>


<!-- FOOTER -->
<footer style="background:#1e3a8a;color:#fff;padding:40px 20px;font-family:'Segoe UI',sans-serif;">
    <div class="footer-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:30px;max-width:1200px;margin:0 auto;">
        <!-- Brand Info -->
        <div>
            <h3><?= esc($siteName) ?></h3>
<p>Modern café ordering experience</p>

           
            
        </div>

        <!-- Quick Links -->
        <div>
            <h4 style="margin-bottom:10px;font-size:16px;font-weight:600;">Quick Links</h4>
            <p><a href="<?= base_url('menu') ?>" style="color:#fff;text-decoration:none;font-size:14px;">Menu</a></p>
            <p><a href="<?= base_url('support') ?>" style="color:#fff;text-decoration:none;font-size:14px;">Support</a></p>
            <p><a href="<?= base_url('careers') ?>" style="color:#fff;text-decoration:none;font-size:14px;">Careers</a></p>
        </div>

        <!-- Contact Info -->
        <div>
            <h4 style="margin-bottom:10px;font-size:16px;font-weight:600;">Contact</h4>
            <p style="font-size:14px;">123 Café Street, Colombo</p>
            <p style="font-size:14px;">Email: info@cafearoma.lk</p>
            <p style="font-size:14px;">Phone: +94 11 123 4567</p>
        </div>

        <!-- Newsletter -->
        <div>
    <h4 style="margin-bottom:10px;font-size:16px;font-weight:600;">Follow Us</h4>
    <p style="font-size:14px;color:#d1d5db;">Stay connected on social media</p>
    <div style="display:flex; gap:10px; margin-top:10px;">
        <a href="https://www.facebook.com/YourPage" target="_blank" style="color:#3b5998; font-size:20px;">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://twitter.com/YourProfile" target="_blank" style="color:#1da1f2; font-size:20px;">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="https://www.instagram.com/YourProfile" target="_blank" style="color:#e4405f; font-size:20px;">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://www.linkedin.com/in/YourProfile" target="_blank" style="color:#0077b5; font-size:20px;">
            <i class="fab fa-linkedin-in"></i>
        </a>
    </div>
</div>




    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom" style="text-align:center;margin-top:30px;font-size:13px;color:#9ca3af;">
        © 2026 Café Aroma. All rights reserved.
    </div>
</footer>

<script>
// Show only items of clicked category
function filterItems(categoryId) {
    const items = document.querySelectorAll('#menu-grid .item');
    items.forEach(item => {
        if(categoryId == 0 || item.dataset.category == categoryId) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>

<script>
function addPromoToCart(promoCode) {
    fetch("<?= base_url('menu/addPromoToCart') ?>", {
        method: "POST",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `promo_code=${promoCode}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            const cartCountEl = document.getElementById('cart-count');
            if(cartCountEl) cartCountEl.innerText = data.cartCount;
            alert('Promo added to cart!');
        } else {
            alert('Failed to add promo.');
        }
    })
    .catch(err => console.error('Error:', err));
}

</script>

<script>
function addToCart(itemId)
{
    fetch("<?= base_url('menu/addToCart') ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: JSON.stringify({ id: itemId })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            document.getElementById('cart-count').innerText = data.cartCount;

            // small feedback
            alert("Item added to cart!");
        } else {
            alert("Failed to add item");
        }
    })
    .catch(err => console.error(err));
}
</script>

</body>
</html>
