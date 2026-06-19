<h2>Transfer Stock</h2>

<form method="post" action="<?= site_url('inventory/transfer') ?>">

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
        <label>Warehouse (Source)</label><br>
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
        <label>Branch (Destination)</label><br>
        <select name="branch_id" required>
            <option value="">Select Branch</option>
            <?php foreach ($branches as $branch): ?>
                <option value="<?= $branch->branch_id ?>">
                    <?= $branch->branch_name ?>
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

    <button type="submit">Transfer Stock</button>
    <a href="<?= site_url('inventory/branch') ?>">Cancel</a>

</form>
