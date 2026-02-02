<?php
use App\Models\SettingsModel;

// Load super admin settings
$settingsModel = new SettingsModel();
$settings = $settingsModel->first() ?? [];
$siteName = $settings['site_name'] ?? 'Café Aroma';
$logo     = !empty($settings['logo'])
            ? base_url('uploads/'.$settings['logo'])
            : base_url('assets/images/logo.jpg');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | <?= esc($siteName) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* RESET & BASE */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', sans-serif; }
body { background:#f6f6f6; color:#333; }

/* NAVBAR */
.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 8%;
    background:white;
}
.navbar .logo {
    display:flex;
    align-items:center;
    gap:10px;
    font-size:22px;
    font-weight:bold;
    color:#6f4e37;
}
.navbar .logo img {
    height:60px;
    width:60px;
    object-fit:cover;
    border-radius:10px;
}
.navbar nav a {
    color:brown;
    margin-left:25px;
    text-decoration:none;
    font-weight:bold;
    transition: color 0.3s;
}
.navbar nav a:hover { color:#cfa670; }

/* FORM CONTAINER */
.form-container {
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    width:350px;
    margin:50px auto;
}
h2 { text-align:center; margin-bottom:20px; color:#1e3a8a; }
input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
button { width:100%; padding:10px; background:#2563eb; color:#fff; border:none; border-radius:5px; cursor:pointer; font-weight:bold; transition: background 0.3s; }
button:hover { background:#1e3a8a; }
.error { color:red; margin-bottom:10px; }
.success { color:green; margin-bottom:10px; }

/* RESPONSIVE */
@media(max-width:400px){
    .form-container { width:90%; padding:30px; }
    .navbar nav a { margin-left:15px; font-size:14px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">
        <a href="<?= base_url('/') ?>" style="display:flex; align-items:center; gap:10px; text-decoration:none; color:inherit;">
            <img src="<?= $logo ?>" alt="<?= esc($siteName) ?>">
            <span><?= esc($siteName) ?></span>
        </a>
    </div>
    <nav>
        <a href="<?= base_url('/') ?>">Home</a>
        <a href="<?= base_url('login') ?>">Login</a>
    </nav>
</header>


<!-- REGISTER FORM -->
<div class="form-container">
    <h2>Create Account</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if(isset($validation)): ?>
        <div class="error"><?= $validation->listErrors() ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('register') ?>">
        <?= csrf_field() ?>

        <!-- Full Name -->
        <input
            type="text"
            name="name"
            placeholder="Full Name"
            value="<?= set_value('name') ?>"
            pattern="[A-Za-z ]{3,50}"
            title="Only letters and spaces (min 3 characters)"
            required
        >

        <!-- Phone Number instead of Email -->
        <input
            type="tel"
            name="phone"
            placeholder="07XXXXXXXX"
            value="<?= set_value('phone') ?>"
            pattern="[0-9]{10}"
            maxlength="10"
            required
        >

        <!-- Password -->
        <input
            type="password"
            name="password"
            placeholder="Password"
            minlength="6"
            title="Minimum 6 characters"
            required
        >

        <input
            type="password"
            name="password_confirm"
            placeholder="Confirm Password"
            minlength="6"
            required
        >

        <button type="submit">Register</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have an account? <a href="<?= base_url('login') ?>">Login</a>
    </p>
</div>


</body>
</html>
