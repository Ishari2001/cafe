<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Café Shop</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Fonts + FontAwesome -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* -------------------- RESET -------------------- */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif}
body{background:#f3f4f6;color:#111}

/* ------------------ CONTAINER ------------------ */
.container{max-width:1300px;margin:auto;padding:25px}

/* --------- HEADINGS --------- */
h2{margin-bottom:20px;font-size:24px;color:#111827}

/* --------- CARD STYLE --------- */
.card{
    background:#fff;
    border-radius:15px;
    padding:20px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}
.success{background:#dcfce7;color:#166534;padding:12px;border-radius:10px;margin-bottom:20px;font-weight:600}

/* --------- FORMS --------- */
.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
    margin-bottom:15px;
}
input, textarea, select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #d1d5db;
    font-size:14px;
}
textarea{resize:none}
button{
    background:#06c167;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
}
button:hover{opacity:0.9}

/* --------- SEARCH BAR --------- */
.search-bar{
    display:flex;
    margin-bottom:20px;
    gap:10px;
}
.search-bar input{
    flex:1;
    border-radius:50px;
    padding:10px 20px;
    border:1px solid #d1d5db;
}
.search-bar button{
    border-radius:50px;
    padding:10px 20px;
}

/* --------- ITEM GRID --------- */
.item-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:25px;
}

/* --------- ITEM CARD --------- */
.item-card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    transition:0.3s;
}
.item-card:hover{transform:translateY(-5px)}
.item-card img{
    height:150px;
    width:100%;
    object-fit:cover;
}
.item-body{
    padding:15px;
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}
.item-body h4{margin-bottom:5px;font-size:16px;color:#111827}
.item-body p{font-size:13px;color:#4b5563;margin-bottom:10px}
.price-cart{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.price{font-weight:700;color:#06c167}
.action-btn{
    border:none;
    padding:6px 12px;
    border-radius:10px;
    color:#fff;
    font-weight:600;
    cursor:pointer;
}
.update-btn{background:#2563eb}
.delete-btn{background:#dc2626}
.action-btn:hover{opacity:0.9}

/* --------- TABLE STYLE --------- */
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;margin-top:10px;min-width:600px}
th, td{padding:12px;border-bottom:1px solid #e5e7eb;text-align:left}
th{background:#f9fafb;color:#374151;font-weight:600}
img.thumb{width:60px;height:60px;object-fit:cover;border-radius:8px}

/* -------------------- RESPONSIVE -------------------- */
@media(max-width:768px){
    .form-grid{grid-template-columns:1fr}
    .item-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="container">

    <?php if(session()->getFlashdata('success')): ?>
        <div class="success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <!-- ========== CATEGORY MANAGEMENT ========== -->
    <div class="card">
        <h2>📂 Category Management</h2>

        <form method="post" action="<?= base_url('admin/menu/saveCategory') ?>" class="form-grid">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Category Name" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit" style="grid-column:span 1">Add Category</button>
        </form>

        <div class="table-responsive">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($categories as $cat): ?>
                <tr>
                    <form method="post" action="<?= base_url('admin/menu/updateCategory/'.$cat['id']) ?>">
                        <?= csrf_field() ?>
                        <td><?= $cat['id'] ?></td>
                        <td><input type="text" name="name" value="<?= esc($cat['name']) ?>"></td>
                        <td><input type="text" name="description" value="<?= esc($cat['description']) ?>"></td>
                        <td>
                            <button type="submit" class="action-btn update-btn">Update</button>
                            <a href="<?= base_url('admin/menu/deleteCategory/'.$cat['id']) ?>" onclick="return confirm('Delete this category?')" class="action-btn delete-btn">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <!-- ========== ITEM MANAGEMENT ========== -->
    <div class="card">
        <h2>🍔 Item Management</h2>

        <!-- SEARCH ITEMS -->
       <?php if (!isset($search) || empty($search)): ?>
<!-- Show search form only if not searching -->
<form method="get" action="<?= base_url('admin/menu') ?>" class="search-bar">
    <input type="text" name="search" placeholder="Search item by name..." value="">
    <button type="submit"><i class="fas fa-search"></i> Search</button>
</form>
<?php else: ?>
    <p>Showing results for: <strong><?= esc($search) ?></strong> 
    <a href="<?= base_url('admin/menu') ?>" style="font-size:13px; color:#06c167;">Clear search</a></p>
<?php endif; ?>

        <!-- Add New Item -->
<form method="post" action="<?= base_url('admin/menu/saveItem') ?>" enctype="multipart/form-data" class="form-grid">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="item_id">

    <select name="category_id" id="item_category" required>
        <option value="">Select Category</option>
        <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="name" id="item_name" placeholder="Item Name" required>
    <input type="number" name="price" id="item_price" placeholder="Price" required>
    <textarea name="description" id="item_description" placeholder="Description"></textarea>

    <select name="available" id="item_available">
        <option value="1">Available</option>
        <option value="0">Unavailable</option>
    </select>

    <input type="file" name="image">
    <button type="submit" id="submitBtn">➕ Add Item</button>
</form>



        <!-- Items Grid -->
 <div class="item-grid">
<?php foreach($items as $item): ?>
    <div class="item-card" id="card-<?= $item['id'] ?>">
        <img src="<?= $item['image'] ? base_url('uploads/'.$item['image']) : base_url('assets/images/hero.jpg') ?>" alt="<?= esc($item['name']) ?>">

        <div class="item-body">
            <!-- Display mode -->
            <div class="view-mode" id="view-<?= $item['id'] ?>">
                <h4><?= esc($item['name']) ?></h4>
                <p><?= esc($item['description']) ?></p>
                <p style="font-size:13px;color:#6b7280;">
                    Category: <?= esc($item['category_name'] ?? 'Uncategorized') ?>
                </p>
                <div class="price-cart">
                    <span class="price">LKR <?= esc($item['price']) ?></span>
                    <div>
                        <button class="action-btn update-btn" onclick="editCard(<?= $item['id'] ?>)">Update</button>
                        <a href="<?= base_url('admin/menu/deleteItem/'.$item['id']) ?>" onclick="return confirm('Delete this item?')" class="action-btn delete-btn">Delete</a>
                    </div>
                </div>
            </div>

            <!-- Edit mode (hidden by default) -->
            <form class="edit-mode" id="edit-<?= $item['id'] ?>" method="post" action="<?= base_url('admin/menu/updateItem/'.$item['id']) ?>" enctype="multipart/form-data" style="display:none;">
                <?= csrf_field() ?>
                <input type="text" name="name" value="<?= esc($item['name']) ?>" placeholder="Item Name" required>
                <input type="number" name="price" value="<?= esc($item['price']) ?>" placeholder="Price" required>
                <textarea name="description" placeholder="Description"><?= esc($item['description']) ?></textarea>
                <select name="category_id" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $item['category_id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="available">
                    <option value="1" <?= $item['available'] ? 'selected' : '' ?>>Available</option>
                    <option value="0" <?= !$item['available'] ? 'selected' : '' ?>>Unavailable</option>
                </select>
                <input type="file" name="image">
                <div style="margin-top:10px;">
                    <button type="submit" class="action-btn update-btn">Save</button>
                    <button type="button" class="action-btn delete-btn" onclick="cancelEdit(<?= $item['id'] ?>)">Cancel</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
</div>


    </div>

</div>
<!-- <script>
function editItem(id, categoryId, name, price, description, available) {
    // Populate the form
    document.getElementById('item_id').value = id;
    document.getElementById('item_category').value = categoryId;
    document.getElementById('item_name').value = name;
    document.getElementById('item_price').value = price;
    document.getElementById('item_description').value = description;
    document.getElementById('item_available').value = available;

    // Change submit button text
    document.getElementById('submitBtn').innerText = '💾 Update Item';

    // Scroll to the form
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script> -->

<script>
function editCard(id) {
    document.getElementById('view-' + id).style.display = 'none';
    document.getElementById('edit-' + id).style.display = 'block';
}

function cancelEdit(id) {
    document.getElementById('edit-' + id).style.display = 'none';
    document.getElementById('view-' + id).style.display = 'block';
}
</script>


</body>
</html>
