<!-- <h2 style="padding:20px;color:#1e3a8a;">Edit Category</h2>

<form method="post"
      action="<?= base_url('admin/category/update/'.$category['id']) ?>"
      style="padding:20px;">

    <?= csrf_field() ?>

    <input type="text" name="name"
           value="<?= esc($category['name']) ?>" required
           style="padding:10px;width:300px;"><br><br>

    <textarea name="description"
              style="padding:10px;width:300px;"><?= esc($category['description']) ?></textarea><br><br>

    <button type="submit"
            style="padding:10px 20px;background:#1e3a8a;color:#fff;border:none;">
        Update Category
    </button>

    <a href="<?= base_url('admin/menu') ?>"
       style="margin-left:15px;">Cancel</a>
</form> -->
