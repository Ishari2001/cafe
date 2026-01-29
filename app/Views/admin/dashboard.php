<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT AWESOME ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== Reset & Body ===== */
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f8;
    margin: 0;
}

/* ===== Container ===== */
.container {
    display: flex;
    min-height: 100vh;
}

/* ===== Sidebar ===== */
.sidebar {
    width: 260px;
    background: #1e3a8a;
    color: #fff;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column;
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 24px;
    letter-spacing: 1px;
}
.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fff;
    text-decoration: none;
    padding: 12px 16px;
    margin-bottom: 10px;
    border-radius: 8px;
    font-weight: 600;
    transition: background 0.2s;
}
.sidebar a:hover {
    background: #2563eb;
}
.sidebar a span.badge {
    margin-left: auto;
    background: #ef4444;
    color: #fff;
    padding: 2px 8px;
    border-radius: 50%;
    font-size: 12px;
    font-weight: bold;
}

/* ===== Main ===== */
.main {
    flex: 1;
    padding: 30px;
}
.header {
    font-size: 28px;
    margin-bottom: 30px;
    color: #1e3a8a;
    font-weight: 700;
}

/* ===== Stats Grid ===== */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}
.card {
    background: #fff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-5px);
}
.card i {
    font-size: 36px;
    color: #1e3a8a;
    min-width: 40px;
}
.card-content {
    display: flex;
    flex-direction: column;
}
.card-content h3 {
    margin: 0;
    font-size: 16px;
    color: #555;
    font-weight: 600;
}
.card-content p {
    margin: 4px 0 0;
    font-size: 22px;
    font-weight: 700;
    color: #1e3a8a;
}

/* ===== Responsive ===== */
@media(max-width:900px){
    .stats { grid-template-columns: 1fr; }
    .sidebar { display: none; }
}
</style>
</head>
<body>


<?php
$siteName = $settings['site_name'] ?? 'Cafe Aroma';
$logo = !empty($settings['logo'])
    ? base_url('uploads/'.$settings['logo'])
    : base_url('assets/images/logo.jpg');
?>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
         <h3><?= esc($siteName) ?></h3>
        <a href="<?= base_url('admin/dashboard') ?>"><i class="fas fa-gauge-high"></i> Dashboard</a>
        <a href="<?= base_url('admin/menu') ?>"><i class="fas fa-utensils"></i> Menu Management</a>
        <a href="<?= base_url('admin/orders') ?>">
            <i class="fas fa-cart-shopping"></i> Orders
            <?php if($pendingOrders > 0): ?>
                <span class="badge" id="orders-badge"><?= $pendingOrders ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= base_url('admin/reports') ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="<?= base_url('admin/admins') ?>"><i class="fas fa-user-shield"></i> Admin Management</a>
        <a href="<?= base_url('admin/promotion') ?>"><i class="fas fa-gift"></i> Promotion</a>
        <a href="<?= base_url('admin/holidays') ?>"><i class="fas fa-gift"></i>Manage Holidays</a>
        <a href="<?= base_url('admin/logout') ?>"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="header">Dashboard Overview</div>

        <div class="stats">
            <div class="card">
                <i class="fas fa-dollar-sign"></i>
                <div class="card-content">
                    <h3>Today's Sales</h3>
                    <p>LKR <?= number_format($todaysSales ?? 0) ?></p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-receipt"></i>
                <div class="card-content">
                    <h3>Total Orders</h3>
                    <p><?= number_format($totalOrders ?? 0) ?></p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-hourglass-half"></i>
                <div class="card-content">
                    <h3>Pending Orders</h3>
                    <p><?= number_format($pendingOrders ?? 0) ?></p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-check-circle"></i>
                <div class="card-content">
                    <h3>Confirmed Orders</h3>
                    <p><?= number_format($confirmedOrders ?? 0) ?></p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-times-circle"></i>
                <div class="card-content">
                    <h3>Cancelled Orders</h3>
                    <p><?= number_format($cancelledOrders ?? 0) ?></p>
                </div>
            </div>
            <div class="card">
                <i class="fas fa-cup-hot"></i>
                <div class="card-content">
                    <h3>Menu Items</h3>
                    <p><?= number_format($totalItems ?? 0) ?></p>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
