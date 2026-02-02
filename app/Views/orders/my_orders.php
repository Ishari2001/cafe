<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background:#f7f7f7;
    margin:0;
    padding:0;
}
h2 {
    text-align:center;
    margin:30px 0 10px;
    font-size:28px;
    color:#111827;
}
.orders-grid {
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
    padding:0 20px 40px;
}
.order-card {
    background:#fff;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    width:360px;
    padding:20px;
    transition:.2s;
}
.order-card:hover {
    transform:translateY(-4px);
}
.order-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}
.order-id {
    font-weight:700;
    font-size:16px;
    color:#1e3a8a;
}
.status {
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    color:#fff;
}
.Pending { background:#f59e0b; }
.Confirm { background:#22c55e; }
.Cancel { background:#ef4444; }
.order-info {
    font-size:14px;
    color:#475569;
    margin-bottom:10px;
}
.order-total {
    font-size:18px;
    font-weight:800;
    color:#111827;
    margin-bottom:10px;
}
.toggle-btn {
    background:#f1f5f9;
    border:none;
    width:100%;
    padding:10px;
    font-weight:700;
    border-radius:12px;
    cursor:pointer;
    transition:.2s;
}
.toggle-btn:hover {
    background:#e2e8f0;
}
.order-items {
    display:none;
    margin-top:10px;
    border-top:1px solid #e5e7eb;
    padding-top:10px;
}
.item {
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:12px;
}
.item img {
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:12px;
    background:#f1f5f9;
}
.item-info {
    flex:1;
}
.item-name {
    font-weight:700;
    font-size:14px;
    color:#111827;
}
.item-price {
    font-size:13px;
    color:#475569;
}
@media(max-width:400px){
    .order-card { width:100%; }
}
.success-box{
    max-width:500px;
    margin:25px auto;
    background:#ecfdf5;
    border:2px solid #10b981;
    border-radius:20px;
    padding:25px;
    text-align:center;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
    animation:slideDown .4s ease;
}

.success-icon{
    width:60px;
    height:60px;
    background:#10b981;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin:0 auto 10px;
}

.success-box h3{
    margin:8px 0;
    color:#065f46;
}

.success-box p{
    font-size:15px;
    margin:5px 0;
}

@keyframes slideDown{
    from{opacity:0;transform:translateY(-15px)}
    to{opacity:1;transform:translateY(0)}
}

</style>
</head>
<body>
    <?php if(session()->getFlashdata('success')): ?>
<div class="success-box">
    <div class="success-icon">✔</div>
    <h3>Order Placed Successfully!</h3>
    <p><?= session()->getFlashdata('success') ?></p>
    <small>Thank you for ordering </small>
</div>
<?php endif; ?>


<h2 style="text-align:center; margin:20px; display:flex; justify-content:space-between; align-items:center;">
    <span>👤 My Order History</span>
    <a href="<?= base_url('logout') ?>" 
       style="background:#ef4444; color:#fff; padding:6px 12px; border-radius:6px; text-decoration:none; font-weight:600;">
       Logout
    </a>
</h2>


<?php if(!empty($orders)): ?>
<div class="orders-grid">
    <?php foreach($orders as $order): ?>
    <div class="order-card">
        <div class="order-header">
            <div class="order-id">Order #<?= $order['id'] ?></div>
            <div class="status <?= esc($order['status']) ?>"><?= esc($order['status']) ?></div>
        </div>

        <div class="order-info">
            📞 <?= esc($order['phone']) ?><br>
            📍 <?= esc($order['address']) ?><br>
            🗓 <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
        </div>

        <div class="order-total">Total: LKR <?= number_format($order['final_amount'],2) ?></div>


        <?php if(!empty($order['items'])): ?>
        <button class="toggle-btn" onclick="toggleItems(this)">View Items</button>
        <div class="order-items">
            <?php foreach($order['items'] as $item): ?>
            <div class="item">
                <img src="<?= $item['image'] ? base_url('uploads/'.$item['image']) : base_url('assets/images/hero.jpg') ?>" alt="<?= esc($item['item_name']) ?>">
                <div class="item-info">
                    <div class="item-name"><?= esc($item['item_name']) ?> × <?= esc($item['quantity']) ?></div>
                    <div class="item-price">LKR <?= number_format($item['price'] * $item['quantity'],2) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<p style="text-align:center;color:#6b7280;font-size:15px;margin-top:30px;">You have not placed any orders yet.</p>
<?php endif; ?>

<script>
function toggleItems(btn){
    const items = btn.nextElementSibling;
    items.style.display = items.style.display === 'block' ? 'none' : 'block';
}
</script>
<script>
setTimeout(()=>{
    const box = document.querySelector('.success-box');
    if(box) box.style.display='none';
},4000);
</script>

</body>
</html>
