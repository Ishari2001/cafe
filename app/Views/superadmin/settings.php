<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Super Admin | Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { font-family:Segoe UI; background:#f4f6f8; padding:40px; }
.container { max-width:900px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1);}
h2 { margin-bottom:20px; color:#1e3a8a; text-align:center; }

form { display:flex; gap:30px; flex-wrap:wrap; }

.form-column { flex:1; min-width:250px; }

label { font-weight:600; margin-bottom:6px; display:block; }
input[type="text"], input[type="file"] { width:100%; padding:10px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; }

button { padding:12px 25px; background:#1e3a8a; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:700; margin-top:10px; width:100%; }

img { max-height:80px; display:block; margin-bottom:10px; }

.alert { padding:12px; margin-bottom:15px; border-radius:6px; }
.alert-success { background:#22c55e; color:#fff; }
.alert-error { background:#ef4444; color:#fff; }

.logout-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 10px 20px;
    background: #ef4444;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 9999;
    transition: background 0.3s;
}
.logout-btn:hover { background: #dc2626; }

h3 { margin-bottom:15px; color:#1e3a8a; }

</style>
</head>
<body>

<a href="<?= base_url('superadmin/logout') ?>" class="logout-btn">Logout</a>

<div class="container">
<h2>System Settings</h2>

<?php if(session()->has('success')): ?>
    <div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>

<?php if(session()->has('errors')): ?>
    <div class="alert alert-error">
        <?php foreach(session('errors') as $error) { echo $error.'<br>'; } ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('superadmin/update') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- LEFT COLUMN -->
    <div class="form-column">
        <h3>Site Settings</h3>
        <label>Site Name</label>
        <input type="text" name="site_name" value="<?= esc($settings['site_name']) ?>" required>

        <label>Logo</label>
        <?php if(!empty($settings['logo'])): ?>
            <img src="<?= base_url('uploads/'.$settings['logo']) ?>" alt="Logo">
        <?php endif; ?>
        <input type="file" name="logo">
    </div>

    <!-- RIGHT COLUMN -->
    <div class="form-column">
        <h3>Processing Fee Settings</h3>
        <label>Orders ≤ 5000 (%)</label>
        <input type="text" name="processing_fee_low" value="<?= esc($settings['processing_fee_low'] ?? 3) ?>" required placeholder="e.g. 3">

        <label>Orders > 5000 (%)</label>
        <input type="text" name="processing_fee_high" value="<?= esc($settings['processing_fee_high'] ?? 2.5) ?>" required placeholder="e.g. 2.5">
    </div>

    <!-- Full Width Submit -->
    <div style="flex-basis:100%;">
        <button type="submit">Update Settings</button>
    </div>
</form>
</div>

</body>
</html>
