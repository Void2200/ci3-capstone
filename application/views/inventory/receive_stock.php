<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Receive Stock</h1>
                    <p class="text-muted">Log incoming stock into the warehouse and keep inventory levels up to date.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('inventory/warehouse_inventory') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Warehouse Inventory
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Receive stock details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('inventory/receive') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Product</label>
                                <select name="product_id" class="form-control" required>
                                    <option value="">Select Product</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product->product_id ?>"><?= htmlspecialchars($product->product_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Warehouse</label>
                                <select name="warehouse_id" class="form-control" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?= $warehouse->warehouse_id ?>"><?= htmlspecialchars($warehouse->warehouse_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" min="1" step="1" class="form-control" placeholder="Enter quantity received" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('inventory/warehouse_inventory') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Receive Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
