<h2>Edit Category</h2>

<form method="post" action="<?= site_url('categories/edit/'.$category->category_id) ?>">

    <label>Category Name</label>
    <br>
    <input
        type="text"
        name="category_name"
        value="<?= $category->category_name ?>"
        required>

    <br><br>

    <label>Description</label>
    <br>

    <textarea name="description"><?= $category->description ?></textarea>

    <br><br>

    <button type="submit">
        Update
    </button>

</form>