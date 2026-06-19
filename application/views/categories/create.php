<h2>Add Category</h2>

<form method="post" action="<?= site_url('categories/create') ?>">

    <label>Category Name</label>
    <br>
    <input type="text" name="category_name" required>
    <br><br>

    <label>Description</label>
    <br>
    <textarea name="description"></textarea>
    <br><br>

    <button type="submit">
        Save
    </button>

</form>