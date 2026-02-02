<?php $session = session(); ?>

<?php
// Load super admin settings
use App\Models\SettingsModel;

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
<title>Login | <?= esc($siteName) ?></title>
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
    padding:15px 5%;
    background:white;
    box-shadow:0 4px 8px rgba(0,0,0,.2);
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
.navbar nav { display:flex; align-items:center; }
.navbar nav a {
    color:brown;
    margin-left:25px;
    text-decoration:none;
    font-weight:bold;
    transition:color 0.3s;
}
.navbar nav a:hover { color:#cfa670; }

/* FORM CONTAINER */
.form-container {
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    width:350px;
    margin:80px auto;
}
h2 { text-align:center; margin-bottom:20px; color:#1e3a8a; }
input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
button { width:100%; padding:10px; background:#2563eb; color:#fff; border:none; border-radius:5px; cursor:pointer; font-weight:bold; }
button:hover { background:#1e3a8a; }
.error { color:red; margin-bottom:10px; }
.success { color:green; margin-bottom:10px; }
p { text-align:center; margin-top:10px; }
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
        <?php if($session->has('user_id')): ?>
            <a href="<?= base_url('logout') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('register') ?>">Register</a>
        <?php endif; ?>
    </nav>
</header>


<!-- LOGIN FORM -->
<div class="form-container">
    <h2>Login</h2>

    <?php if($session->getFlashdata('error')): ?>
        <div class="error"><?= $session->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('login') ?>">
        <?= csrf_field() ?>

        <!-- Phone number instead of email -->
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
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="<?= base_url('register') ?>">Register</a></p>
</div>

</body>
</html>
