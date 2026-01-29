<h2 class="page-title">All Orders</h2>

<?php if (session()->getFlashdata('success')): ?>
<div class="alert-success">
    <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<style>
/* ===== Page ===== */
body{
    background:#f8fafc;
    font-family:system-ui, -apple-system, BlinkMacSystemFont;
}
.page-title{
    padding:20px;
    font-size:26px;
    font-weight:800;
    color:#0f172a;
}

/* ===== Alert ===== */
.alert-success{
    margin:0 20px 20px;
    padding:14px 18px;
    background:#dcfce7;
    color:#166534;
    border-radius:14px;
    font-weight:600;
}

/* ===== Grid ===== */
.orders-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(380px,1fr));
    gap:24px;
    padding:0 20px 40px;
}

/* ===== Card ===== */
.order-card{
    background:#ffffff;
    border-radius:22px;
    padding:22px;
    box-shadow:0 18px 40px rgba(0,0,0,.08);
    transition:.2s;
}
.order-card:hover{
    transform:translateY(-4px);
}

/* ===== Header ===== */
.order-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.order-id{
    font-weight:700;
    font-size:16px;
    color:#020617;
}
.status{
    padding:7px 16px;
    border-radius:999px;
    font-size:13px;
    font-weight:700;
    color:#fff;
}
.Pending{background:#f59e0b;}
.Confirm{background:#22c55e;}
.Cancel{background:#ef4444;}

/* ===== Info ===== */
.order-info{
    margin-top:14px;
    font-size:14px;
    color:#475569;
    line-height:1.6;
}

/* ===== Total ===== */
.order-total{
    margin:18px 0;
    font-size:24px;
    font-weight:900;
    color:#020617;
}

/* ===== Select ===== */
form select{
    width:100%;
    padding:12px;
    border-radius:14px;
    border:1px solid #e5e7eb;
    background:#f9fafb;
    font-size:14px;
}

/* ===== Button ===== */
.details-btn{
    margin-top:16px;
    width:100%;
    padding:14px;
    border:none;
    border-radius:16px;
    background:#f1f5f9;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
}
.details-btn:hover{
    background:#e2e8f0;
}

/* ===== Items ===== */
.order-items{
    display:none;
    margin-top:18px;
    border-top:1px solid #e5e7eb;
    padding-top:18px;
}
.item{
    display:flex;
    gap:16px;
    margin-bottom:16px;
}
.item img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:16px;
    background:#f1f5f9;
}
.item-info{
    flex:1;
}
.item-name{
    font-weight:700;
    font-size:15px;
    color:#020617;
}
.item-price{
    margin-top:6px;
    font-size:14px;
    font-weight:700;
    color:#334155;
}

.delivery-past {
    color: #ef4444; /* red */
    font-weight: 700;
}

.delivery-upcoming {
    color: #22c55e; /* green */
    font-weight: 700;
}

</style>

<?php if (!empty($orders)): ?>
<div class="orders-grid">

<?php foreach ($orders as $order): ?>
<div class="order-card">

    <div class="order-top">
        <div class="order-id">Order <?= esc($order['id']) ?></div>
        <span class="status <?= esc($order['status']) ?>">
            <?= esc($order['status']) ?>
        </span>
    </div>

    <div class="order-info">
        📞 <?= esc($order['phone']) ?><br>
        📍 <?= esc($order['address']) ?><br>
        <?php 
$delivery = strtotime($order['delivery_datetime']);
$now = time();
$deliveryClass = $delivery < $now ? 'delivery-past' : 'delivery-upcoming';
?>
🕒 Delivery: <span class="<?= $deliveryClass ?>">
    <?= date('Y-m-d H:i', $delivery) ?>
</span>

    </div>

    <div class="order-total">
        LKR <?= number_format($order['total_amount'], 2) ?>
    </div>

    <form method="post" action="<?= site_url('admin/orders/updateStatus/'.$order['id']) ?>">
        <?= csrf_field() ?>
        <select name="status" onchange="this.form.submit()">
            <option value="Pending" <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
            <option value="Confirm" <?= $order['status']=='Confirm'?'selected':'' ?>>Confirm</option>
            <option value="Cancel" <?= $order['status']=='Cancel'?'selected':'' ?>>Cancel</option>
        </select>
    </form>

    <button class="details-btn" onclick="toggleItems(this)">
        View Order Items
    </button>

    <div class="order-items">
        <?php foreach ($order['items'] as $item): ?>
        <div class="item">
            <!-- PATH KEPT EXACT -->
            <img src="<?= base_url('uploads/'.$item['image']) ?>" alt="">
            <div class="item-info">
                <div class="item-name">
                    <?= esc($item['name']) ?> × <?= esc($item['quantity']) ?>
                </div>
                <div class="item-price">
                    LKR <?= number_format($item['price'] * $item['quantity'], 2) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>
<?php endforeach; ?>

</div>
<?php endif; ?>

<script>
function toggleItems(btn){
    const items = btn.closest('.order-card').querySelector('.order-items');
    items.style.display = items.style.display === 'block' ? 'none' : 'block';
}
</script>
