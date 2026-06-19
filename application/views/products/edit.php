<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="post" action="<?= site_url('products/edit/'.$product->product_id) ?>">

    <div>
    <label>Barcode</label><br>
    <input type="text"
           value="<?= $product->barcode ?>"
           readonly>
    </div>

    <br>

    <div>
        <label>Product Name</label><br>
        <input type="text"
               name="product_name"
               value="<?= $product->product_name ?>"
               required>
    </div>

    <br>

    <div>
        <label>Category</label><br>

        <select name="category_id" required>

            <?php foreach($categories as $category): ?>

                <option value="<?= $category->category_id ?>"
                <?= ($category->category_id == $product->category_id) ? 'selected' : '' ?>>
                    <?= $category->category_name ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <br>

    <div>
        <label>Supplier</label><br>

        <select name="supplier_id" required>

            <?php foreach($suppliers as $supplier): ?>

                <option value="<?= $supplier->supplier_id ?>"
                <?= ($supplier->supplier_id == $product->supplier_id) ? 'selected' : '' ?>>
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
               name="cost_price"
               value="<?= $product->cost_price ?>"
               required>
    </div>

    <br>

    <div>
        <label>Selling Price</label><br>
        <input type="number"
               step="0.01"
               name="selling_price"
               value="<?= $product->selling_price ?>"
               required>
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description"><?= $product->description ?></textarea>
    </div>

    <br>

    <div>
        <label>Status</label><br>

        <select name="status">

            <option value="Active"
            <?= ($product->status == 'Active') ? 'selected' : '' ?>>
                Active
            </option>

            <option value="Inactive"
            <?= ($product->status == 'Inactive') ? 'selected' : '' ?>>
                Inactive
            </option>

        </select>

    </div>

    <br>

    <button type="submit">
        Update Product
    </button>

    <a href="<?= site_url('products') ?>">
        Cancel
    </a>

</form>

</body>
</html>