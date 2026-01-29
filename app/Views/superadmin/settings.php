<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Super Admin | Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { font-family:Segoe UI; background:#f4f6f8; padding:40px; }
.container { max-width:600px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1);}
h2 { margin-bottom:20px; color:#1e3a8a; }
input[type="text"], input[type="file"] { width:100%; padding:10px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; }
button { padding:12px 25px; background:#1e3a8a; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:700; }
img { max-height:80px; display:block; margin-bottom:10px; }
.alert { padding:12px; margin-bottom:15px; border-radius:6px; }
.alert-success { background:#22c55e; color:#fff; }
.alert-error { background:#ef4444; color:#fff; }
.logout-btn {
    position: fixed;      /* stay fixed on screen */
    top: 20px;            /* distance from top */
    right: 20px;          /* distance from right */
    padding: 10px 20px;
    background: #ef4444;  /* red color */
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 9999;        /* above everything */
    transition: background 0.3s;
}

.logout-btn:hover {
    background: #dc2626; /* darker red on hover */
}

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
    <label>Site Name</label>
    <input type="text" name="site_name" value="<?= esc($settings['site_name']) ?>" required>

    <label>Logo</label>
    <?php if(!empty($settings['logo'])): ?>
        <img src="<?= base_url('uploads/'.$settings['logo']) ?>" alt="Logo">
    <?php endif; ?>
    <input type="file" name="logo">

    <button type="submit">Update Settings</button>
</form>
</div>

</body>
</html>
