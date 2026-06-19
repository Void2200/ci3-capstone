<h2>Receive Stock</h2>

<form method="post" action="<?= site_url('inventory/receive') ?>">

    <div>
        <label>Product</label><br>
        <select name="product_id" required>
            <option value="">Select Product</option>
            <?php foreach ($products as $product): ?>
                <option value="<?= $product->product_id ?>">
                    <?= $product->product_name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <br>

    <div>
        <label>Warehouse</label><br>
        <select name="warehouse_id" required>
            <option value="">Select Warehouse</option>
            <?php foreach ($warehouses as $warehouse): ?>
                <option value="<?= $warehouse->warehouse_id ?>">
                    <?= $warehouse->warehouse_name ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <br>

    <div>
        <label>Quantity</label><br>
        <input type="number" name="quantity" min="1" step="1" required>
    </div>

    <br>

    <button type="submit">Receive Stock</button>
    <a href="<?= site_url('inventory/warehouse') ?>">Cancel</a>

</form>
