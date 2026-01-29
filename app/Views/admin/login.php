<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{display:flex;justify-content:center;align-items:center;height:100vh;background:#f4f6f8;font-family:system-ui}
.login-card{background:#fff;padding:40px;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.1);width:100%;max-width:400px;text-align:center;}
.login-card h2{margin-bottom:24px;color:#1e3a8a;}
.login-card input{width:100%;padding:12px;margin:8px 0;border:1px solid #ddd;border-radius:8px;}
.login-card button{width:100%;padding:12px;margin-top:16px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-size:16px;cursor:pointer;}
.login-card button:hover{background:#2563eb;}
.alert{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:8px;margin-bottom:10px;font-weight:600;}
</style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('admin/login/authenticate') ?>">
        <?= csrf_field() ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
