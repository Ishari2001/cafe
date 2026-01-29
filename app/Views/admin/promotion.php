<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Promotion Management | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{box-sizing:border-box;font-family:system-ui,-apple-system,BlinkMacSystemFont}
body{margin:0;background:#f8fafc}
.container{display:flex;min-height:100vh}

/* LEFT PANEL */
.sidebar{
    width:360px;
    background:#ffffff;
    padding:25px;
    box-shadow:4px 0 20px rgba(0,0,0,.08)
}
.sidebar h2{
    margin:0 0 20px;
    color:#1e3a8a;
    font-size:22px
}
.input-group{position:relative;margin-bottom:14px}
.input-group i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#6b7280
}
.input-group input,
.input-group textarea,
.input-group select{
    width:100%;
    padding:10px 12px 10px 36px;
    border:1px solid #e5e7eb;
    border-radius:10px;
    font-size:14px
}
textarea{resize:none;height:70px}

.btn{
    width:100%;
    background:#1e3a8a;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:10px;
    font-weight:700;
    cursor:pointer
}
.btn:hover{background:#2563eb}

/* RIGHT PANEL */
.main{
    flex:1;
    padding:30px
}
.header{
    margin-bottom:20px
}
.header h2{color:#1e3a8a;margin:0}

.success{
    background:#dcfce7;
    color:#166534;
    padding:10px 14px;
    border-radius:10px;
    margin-bottom:15px;
    font-weight:600
}

/* PROMO LIST */
/* SMALL CARD GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
}

/* SMALL PROMO CARD */
.card{
    background:#fff;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    overflow:hidden;
    transition:.25s;
}
.card:hover{
    transform:translateY(-4px);
}

.card img{
    width:100%;
    height:130px;
    object-fit:cover;
}

.card-body{
    padding:12px;
}

.card-body h3{
    font-size:15px;
    margin:0;
    color:#111827;
}

.code{
    background:#f1f5f9;
    display:inline-block;
    padding:4px 8px;
    border-radius:6px;
    font-weight:800;
    font-size:12px;
    margin:6px 0;
}

.badge{
    padding:4px 10px;
    border-radius:14px;
    font-size:11px;
    font-weight:700;
}

.card form{
    padding:12px;
    display:grid;
    gap:8px;
    border-top:1px solid #e5e7eb;
}

.card form input,
.card form textarea,
.card form select{
    font-size:12px;
    padding:6px;
}

.card form textarea{
    height:45px;
}

.actions{
    display:flex;
    gap:8px;
}

.update{
    flex:1;
    background:#2563eb;
    color:#fff;
    border:none;
    padding:6px;
    border-radius:6px;
    font-size:12px;
    font-weight:700;
}

.delete{
    flex:1;
    background:#dc2626;
    color:#fff;
    text-align:center;
    padding:6px;
    border-radius:6px;
    font-size:12px;
    font-weight:700;
    text-decoration:none;
}

</style>
</head>
<body>

<div class="container">

<!-- ADD PROMOTION -->
<div class="sidebar">
<h2><i class="fas fa-tags"></i> Add Promotion</h2>

<form method="post" action="<?= base_url('admin/promotion/save') ?>" enctype="multipart/form-data">
<?= csrf_field() ?>

<div class="input-group">
<i class="fas fa-heading"></i>
<input name="title" placeholder="Promotion Title" required>
</div>

<div class="input-group">
<i class="fas fa-barcode"></i>
<input name="promo_code" placeholder="Promo Code (CAFE10)" required>
</div>

<div class="input-group">
<i class="fas fa-percent"></i>
<input type="number" name="discount_percent" min="1" max="100" placeholder="Discount %" required>
</div>

<div class="input-group">
<i class="fas fa-align-left"></i>
<textarea name="description" placeholder="Description"></textarea>
</div>

<div class="input-group">
<i class="fas fa-image"></i>
<input type="file" name="image" accept="image/*" required>
</div>

<div class="input-group">
<i class="fas fa-calendar"></i>
<input type="date" name="start_date" required>
</div>

<div class="input-group">
<i class="fas fa-calendar-check"></i>
<input type="date" name="end_date" required>
</div>

<div class="input-group">
<i class="fas fa-toggle-on"></i>
<select name="is_active">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>
</div>

<button class="btn"><i class="fas fa-plus"></i> Add Promotion</button>
</form>
</div>

<!-- PROMOTIONS -->
<div class="main">
<div class="header">
<h2>All Promotions</h2>
</div>

<?php if(session()->getFlashdata('success')): ?>
<div class="success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="grid">

<?php if(empty($promotions)): ?>
<p style="color:#6b7280;font-weight:600;">No promotions found.</p>
<?php endif; ?>

<?php foreach($promotions as $p): ?>
<div class="card">

<?php if(!empty($p['image'])): ?>
<img src="<?= base_url('uploads/promotions/'.$p['image']) ?>">
<?php endif; ?>

<div class="card-body">
<h3><?= esc($p['title']) ?></h3>
<div class="code"><?= esc($p['promo_code']) ?> — <?= esc($p['discount_percent']) ?>% OFF</div>
<span class="badge <?= $p['is_active'] ? 'active' : 'inactive' ?>">
<?= $p['is_active'] ? 'Active' : 'Inactive' ?>
</span>
</div>

<form method="post" action="<?= base_url('admin/promotion/update/'.$p['id']) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>

<input name="title" value="<?= esc($p['title']) ?>">
<input name="promo_code" value="<?= esc($p['promo_code']) ?>">
<input type="number" name="discount_percent" value="<?= esc($p['discount_percent']) ?>">
<textarea name="description"><?= esc($p['description']) ?></textarea>

<input type="date" name="start_date" value="<?= esc($p['start_date']) ?>">
<input type="date" name="end_date" value="<?= esc($p['end_date']) ?>">

<select name="is_active">
<option value="1" <?= $p['is_active'] ? 'selected' : '' ?>>Active</option>
<option value="0" <?= !$p['is_active'] ? 'selected' : '' ?>>Inactive</option>
</select>

<input type="file" name="image" accept="image/*">

<div class="actions">
<button class="update">Update</button>
<a href="<?= base_url('admin/promotion/delete/'.$p['id']) ?>"
   class="delete"
   onclick="return confirm('Delete this promotion?')">Delete</a>
</div>

</form>
</div>
<?php endforeach; ?>

</div>
</div>
</div>

</body>
</html>
