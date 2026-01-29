<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Management | Café Aroma</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* ===== BASE STYLES ===== */
body{
    font-family: 'Inter', system-ui, sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 20px;
    color: #111827;
}

h2{
    color:#1e3a8a;
    margin-bottom:25px;
    font-weight:700;
    font-size:28px;
}

/* ===== GRID LAYOUT ===== */
.grid{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 25px;
    margin-bottom:30px;
}

/* ===== CARD STYLING ===== */
.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover{
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(0,0,0,0.12);
}

.card h3{
    margin-bottom:18px;
    font-weight:600;
    color:#1e3a8a;
}

/* ===== INPUT GROUP ===== */
.input-group{
    position: relative;
    margin-bottom:16px;
}

.input-group i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#6b7280;
    font-size:15px;
}

.input-group input,
.input-group select{
    width:50%;
    padding:12px 12px 12px 40px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:14px;
    transition: 0.3s;
}

.input-group input:focus,
.input-group select:focus{
    border-color:#2563eb;
    outline:none;
}

/* ===== BUTTONS ===== */
button{
    background: linear-gradient(90deg, #1e3a8a, #2563eb);
    color:#fff;
    padding:12px 20px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:8px;
    transition: 0.3s;
}

button:hover{
    background: linear-gradient(90deg, #2563eb, #1e40af);
}

/* ===== NOTIFICATIONS ===== */
.success{
    background:#dcfce7;
    color:#166534;
    padding:12px 15px;
    border-radius:12px;
    margin-bottom:18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}
.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px 15px;
    border-radius:12px;
    margin-bottom:18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

/* ===== TABLE STYLING ===== */
.table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 8px 24px rgba(0,0,0,0.06);
}

.table th,
.table td{
    padding:14px 12px;
    text-align:left;
    font-size:14px;
    border-bottom:1px solid #f1f5f9;
}

.table th{
    background:#f1f5f9;
    font-weight:600;
}

.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
}

.active{
    background:#dcfce7;
    color:#166534;
}

.inactive{
    background:#fee2e2;
    color:#b91c1c;
}

/* ===== ACTION BUTTONS ===== */
.action-btn{
    padding:6px 12px;
    border-radius:8px;
    font-size:12px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:4px;
    transition:0.3s;
}

.update-btn{
    background:#2563eb;
    color:#fff;
}

.update-btn:hover{
    background:#1e40af;
}

.delete-btn{
    background:#dc2626;
    color:#fff;
}

.delete-btn:hover{
    background:#991b1b;
}

/* ===== RESPONSIVE ===== */
@media(max-width:600px){
    .table th, .table td{
        font-size:13px;
    }
}
</style>
</head>
<body>

<h2>Admin Management</h2>

<?php if(session()->getFlashdata('success')): ?>
<div class="success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
<div class="error"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="grid">

<!-- ADD / EDIT ADMIN -->
<div class="card">
<h3><?= isset($admin) ? 'Edit Admin' : 'Add Admin' ?></h3>

<form method="post"
 action="<?= isset($admin) ? base_url('admin/admins/update/'.$admin['id']) : base_url('admin/admins/save') ?>"
 onsubmit="return checkAdminPassword()">

<?= csrf_field() ?>

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="name" placeholder="Full Name"
 value="<?= $admin['name'] ?? '' ?>" required>
</div>

<div class="input-group">
<i class="fas fa-envelope"></i>
<input type="email" name="email" placeholder="Email Address"
 value="<?= $admin['email'] ?? '' ?>" required>
</div>

<div class="input-group">
<i class="fas fa-lock"></i>
<input type="password" id="admin_password" name="password"
 placeholder="<?= isset($admin) ? 'New Password (optional)' : 'Password' ?>"
 <?= isset($admin) ? '' : 'required' ?>>
</div>

<div class="input-group">
<i class="fas fa-lock"></i>
<input type="password" id="admin_confirm" placeholder="Confirm Password">
</div>

<div class="input-group">
<i class="fas fa-toggle-on"></i>
<select name="status">
<option value="1" <?= (isset($admin) && $admin['status'])?'selected':'' ?>>Active</option>
<option value="0" <?= (isset($admin) && !$admin['status'])?'selected':'' ?>>Inactive</option>
</select>
</div>

<button type="submit">
<i class="fas fa-save"></i>
<?= isset($admin) ? 'Update Admin' : 'Add Admin' ?>
</button>

</form>
</div>

<!-- CHANGE PASSWORD BY EMAIL -->
<!-- <div class="card">
<h3>Change Password (By Email)</h3>

<form method="post" action="<?= base_url('admin/changePasswordByEmail') ?>"
 onsubmit="return checkEmailPassword()">
    <?= csrf_field() ?>
    <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Registered Email" required>
    </div>
    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
    </div>
    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" id="confirm_new_password" placeholder="Confirm New Password" required>
    </div>
    <button type="submit"><i class="fas fa-key"></i> Change Password</button>
</form>

</div>

</div> -->

<!-- ADMIN LIST -->
<table class="table">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th>
</tr>

<?php foreach($admins as $a): ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= esc($a['name']) ?></td>
<td><?= esc($a['email']) ?></td>
<td>
<span class="badge <?= $a['status']?'active':'inactive' ?>">
<?= $a['status']?'Active':'Inactive' ?>
</span>
</td>
<td>
<a href="<?= base_url('admin/admins/edit/'.$a['id']) ?>" class="action-btn update-btn">
<i class="fas fa-pen"></i> Edit
</a>
<a href="<?= base_url('admin/admins/delete/'.$a['id']) ?>"
 onclick="return confirm('Delete admin?')"
 class="action-btn delete-btn">
<i class="fas fa-trash"></i> Delete
</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<script>
function checkAdminPassword(){
    let p = document.getElementById('admin_password').value;
    let c = document.getElementById('admin_confirm').value;
    if(p && p !== c){
        alert('Passwords do not match');
        return false;
    }
    return true;
}

function checkEmailPassword(){
    let p = document.getElementById('new_password').value;
    let c = document.getElementById('confirm_new_password').value;
    if(p !== c){
        alert('Passwords do not match');
        return false;
    }
    return true;
}

</script>

</body>
</html>
