<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Café Aroma | Menu</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --black:#000;
    --gray:#f6f6f6;
    --border:#e5e5e5;
    --green:#06c167;
}

/* RESET */
*{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,-apple-system,BlinkMacSystemFont}
body{background:#fff;color:#111}

/* ================= NAVBAR ================= */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    background:#fff;
    padding:14px 6%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid var(--border);
}

.logo{
    font-size:22px;
    font-weight:800;
    display:flex;
    align-items:center;
    gap:10px;
    color:#6f4e37;
}

.logo img{
    height:60px;
    width:60px;
    display:block;
}

.nav-center input{
    width:320px;
    padding:10px 18px;
    border-radius:30px;
    border:1px solid var(--border);
    background:var(--gray);
}

.nav-right{
    display:flex;
    align-items:center;
    gap:18px;
}

.cart-link{
    position:relative;
    font-size:20px;
    color:#111;
}
.cart-count{
    position:absolute;
    top:-6px;
    right:-10px;
    background:var(--green);
    color:#fff;
    font-size:11px;
    font-weight:700;
    padding:2px 6px;
    border-radius:50%;
}

.login-btn{
    background:#000;
    color:#fff;
    padding:8px 18px;
    border-radius:30px;
    font-size:13px;
    font-weight:700;
}

/* ================= TITLE ================= */
.page-title{
    padding:35px 6% 20px;
}
.page-title h1{
    font-size:34px;
}
.page-title p{
    font-size:14px;
    color:#666;
}

/* ================= CATEGORIES ================= */
.categories{
    display:flex;
    gap:12px;
    padding:10px 6% 25px;
    overflow-x:auto;
}
.category{
    padding:8px 16px;
    border-radius:20px;
    border:1px solid var(--border);
    background:#fff;
    font-size:13px;
    font-weight:600;
    white-space:nowrap;
    cursor:pointer;
}

/* ================= MENU GRID ================= */
.menu-container{
    padding:10px 6% 80px;
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:22px;
}

/* CARD */
.menu-card{
    border:1px solid var(--border);
    border-radius:16px;
    overflow:hidden;
    background:#fff;
}

.menu-card img{
    height:160px;
    width:100%;
    object-fit:cover;
}

.menu-info{
    padding:14px;
}

.menu-info h3{
    font-size:15px;
    margin-bottom:4px;
}
.menu-info p{
    font-size:12px;
    color:#666;
    margin-bottom:10px;
}

.price-cart{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.price{
    font-size:15px;
    font-weight:700;
}

/* ADD BUTTON */
.btn-cart{
    border:1px solid var(--border);
    background:#fff;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:700;
    cursor:pointer;
}
.btn-cart:hover{
    background:var(--gray);
}

/* MINI CART */
#mini-cart{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#fff;
    border:1px solid #ddd;
    border-radius:12px;
    padding:14px 18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    display:none;
    min-width:220px;
    z-index:2000;
}
#mini-cart .items{
    margin:8px 0;
    max-height:150px;
    overflow-y:auto;
    font-size:13px;
    color:#333;
}
#mini-cart button{
    width:100%;
    padding:8px;
    background:var(--green);
    color:#fff;
    border:none;
    border-radius:8px;
    font-weight:700;
    cursor:pointer;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .nav-center{display:none}
    .page-title h1{font-size:28px}
}
</style>
</head>
<body>

<?php
$settings = $settings ?? [];
$siteName = $settings['site_name'] ?? 'Café Aroma';
$logo     = !empty($settings['logo'])
            ? base_url('uploads/'.$settings['logo'])
            : base_url('assets/images/logo.jpg');
?>


<!-- NAVBAR -->
<header class="navbar">

    <!-- LOGO -->
   <div class="logo">
    <!-- LOGO -->
<a href="<?= base_url('/') ?>" class="logo" style="text-decoration:none; display:flex; align-items:center; gap:10px; color:#6f4e37;">
    <img src="<?= $logo ?>" alt="<?= esc($siteName) ?>">
    <span><?= esc($siteName) ?></span>
</a>

</div>


    <!-- SEARCH -->
    <div class="nav-center" style="margin-bottom:20px;display:flex;justify-content:center;">
        <input 
            type="text"
            id="searchInput"
            placeholder="Search coffee, snacks…"
        >
    </div>

    <!-- RIGHT -->
    <div class="nav-right">
        <a href="<?= base_url('menu/cart') ?>" class="cart-link">
            <i class="fas fa-cart-shopping"></i>
            <span class="cart-count" id="cart-count"><?= session('cart_count') ?? 0 ?></span>
        </a>

        <?php if(session()->has('logged_in')): ?>
            <a href="<?= base_url('profile/orders') ?>">
                <i class="fas fa-user"></i> <?= esc(session('user_name')) ?>
            </a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>" class="login-btn">Login</a>
        <?php endif; ?>
    </div>

</header>

<!-- TITLE -->
<section class="page-title">
    <h1>Order from <?= esc($settings['site_name'] ?? 'Café Aroma') ?></h1>
    <p>Fresh coffee & snacks delivered fast</p>
</section>


<!-- CATEGORIES -->
<section class="categories">
    <div class="category" onclick="showAllItems()">All</div>
    <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $cat): ?>
            <div class="category" onclick="filterItems(<?= $cat['id'] ?>)"><?= esc($cat['name']) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<!-- MENU -->
<section class="menu-container">
<?php foreach($items as $item): ?>
    <div class="menu-card" data-name="<?= strtolower($item['name']) ?>" data-category="<?= $item['category_id'] ?>">
        <img src="<?= $item['image'] ? base_url('uploads/'.$item['image']) : base_url('assets/images/hero.jpg') ?>">
        <div class="menu-info">
            <h3><?= esc($item['name']) ?></h3>
            <p><?= esc($item['description']) ?></p>
            <div class="price-cart">
                <span class="price">LKR <?= esc($item['price']) ?></span>
                <button class="btn-cart" onclick="addToCart(<?= $item['id'] ?>,'<?= esc($item['name']) ?>',<?= esc($item['price']) ?>)">+ Add</button>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</section>

<!-- MINI CART -->
<div id="mini-cart">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <strong>Cart</strong>
        <span id="mini-cart-count">0</span>
    </div>
    <div class="items" id="mini-cart-items"></div>
    <button onclick="goToCart()">View / Order</button>
</div>

<script>
// Add to cart function
function addToCart(id,name,price){
    fetch('<?= base_url('menu/addToCart') ?>',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-Requested-With':'XMLHttpRequest'
        },
        body:JSON.stringify({id:id})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            // Navbar cart count
            document.getElementById('cart-count').innerText = data.cartCount;

            // Show mini cart
            const miniCart = document.getElementById('mini-cart');
            miniCart.style.display='block';

            // Mini cart count
            document.getElementById('mini-cart-count').innerText = data.cartCount;

            // Add/update item in mini cart
            const itemsContainer = document.getElementById('mini-cart-items');
            let itemDiv = itemsContainer.querySelector(`div[data-id='${id}']`);
            if(itemDiv){
                const qtySpan = itemDiv.querySelector('.qty');
                qtySpan.innerText = parseInt(qtySpan.innerText)+1;
            } else {
                itemDiv = document.createElement('div');
                itemDiv.dataset.id = id;
                itemDiv.style.display='flex';
                itemDiv.style.justifyContent='space-between';
                itemDiv.style.marginBottom='4px';
                itemDiv.innerHTML = `<span>${name}</span> <span><span class="qty">1</span> x LKR ${price}</span>`;
                itemsContainer.appendChild(itemDiv);
            }

            // Auto hide after 4s
            clearTimeout(window.miniCartTimeout);
            window.miniCartTimeout = setTimeout(()=>{miniCart.style.display='none';},4000);
        }
    });
}

// Go to cart page
function goToCart(){
    window.location.href = '<?= base_url('menu/cart') ?>';
}

// Search by name
function triggerSearch(){
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    document.querySelectorAll('.menu-card').forEach(item=>{
        const name = item.dataset.name;
        item.style.display = (name.includes(query) || query==='') ? 'block':'none';
    });
}

document.getElementById('searchInput').addEventListener('keyup', triggerSearch);

// Filter by category
function filterItems(categoryId){
    document.querySelectorAll('.menu-card').forEach(item=>{
        item.style.display = parseInt(item.dataset.category)===categoryId ? 'block':'none';
    });
}
function showAllItems(){
    document.querySelectorAll('.menu-card').forEach(item=>item.style.display='block');
}
</script>

</body>
</html>
