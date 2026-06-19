<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="post" action="<?= site_url('products/create') ?>">


    <div>
        <label>Product Name</label><br>
        <input type="text" name="product_name" required>
    </div>

    <br>

    <div>
        <label>Category</label><br>

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach($categories as $category): ?>
                <option value="<?= $category->category_id ?>">
                    <?= $category->category_name ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <br>

    <div>
        <label>Supplier</label><br>

        <select name="supplier_id" required>
            <option value="">Select Supplier</option>

            <?php foreach($suppliers as $supplier): ?>
                <option value="<?= $supplier->supplier_id ?>">
                    <?= $supplier->supplier_name ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <br>

    <div>
        <label>Cost Price</label><br>
        <input type="number"
               step="0.01"
               min="0"
               name="cost_price"
               required>
    </div>

    <br>

    <div>
        <label>Selling Price</label><br>
        <input type="number"
               step="0.01"
               min="0"
               name="selling_price"
               required>
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description" rows="4"></textarea>
    </div>

    <br>

    <div>
        <label>Status</label><br>

        <select name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <br>

    <button type="submit">
        Save Product
    </button>

    <a href="<?= site_url('products') ?>">
        Cancel
    </a>

</form>

</body>
</html>