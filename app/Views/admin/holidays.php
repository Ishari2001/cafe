<h2 class="page-title">Manage Holidays</h2>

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

/* ===== Holiday Container ===== */
.holiday-container{
    padding:20px;
    max-width:600px;
    margin:auto;
    background:#fff;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* ===== Form Inputs ===== */
.holiday-form input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

.holiday-form label{
    font-weight:600;
    margin-bottom:6px;
    display:block;
}

/* ===== Buttons ===== */
.btn-add{
    padding:12px 20px;
    background:#22c55e;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:700;
    transition:.2s;
}

.btn-add:hover{
    background:#16a34a;
}

.btn-delete{
    padding:6px 12px;
    background:#ef4444;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:700;
    transition:.2s;
}

.btn-delete:hover{
    background:#dc2626;
}

/* ===== Table ===== */
.holiday-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.holiday-table th, .holiday-table td{
    padding:10px;
    border:1px solid #e5e7eb;
    text-align:left;
    font-size:14px;
}

.holiday-table th{
    background:#f1f5f9;
    font-weight:700;
}
</style>

<div class="holiday-container">

    <form method="post" action="<?= site_url('admin/holidays/add') ?>" class="holiday-form">
        <?= csrf_field() ?>
        <label for="holiday_date"><strong>Select Holiday Date:</strong></label>
        <input type="date" name="holiday_date" id="holiday_date" required>
        
        <label for="holiday_name"><strong>Holiday Name:</strong></label>
        <input type="text" name="holiday_name" id="holiday_name" placeholder="e.g. Christmas" required>

        <button type="submit" class="btn-add">Add Holiday</button>
    </form>

    <h3>Existing Holidays</h3>
    <table class="holiday-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($holidays)): ?>
                <?php foreach ($holidays as $h): ?>
                    <tr>
                        <td><?= esc($h['holiday_date']) ?></td>
                        <td><?= esc($h['holiday_name']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('admin/holidays/delete/'.$h['id']) ?>" style="display:inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No holidays added yet</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
