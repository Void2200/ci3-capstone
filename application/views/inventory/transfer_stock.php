<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Transfer Stock</h1>
                    <p class="text-muted">Move inventory from warehouse to branch to keep stock levels balanced.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('inventory/branch_inventory') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Branch Inventory
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Transfer details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('inventory/transfer') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Product</label>
                                <select name="product_id" class="form-control" required>
                                    <option value="">Select Product</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product->product_id ?>"><?= htmlspecialchars($product->product_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Warehouse (Source)</label>
                                <select name="warehouse_id" class="form-control" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?= $warehouse->warehouse_id ?>"><?= htmlspecialchars($warehouse->warehouse_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Branch (Destination)</label>
                                <select name="branch_id" class="form-control" required>
                                    <option value="">Select Branch</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>"><?= htmlspecialchars($branch->branch_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" min="1" step="1" class="form-control" placeholder="Enter quantity to transfer" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('inventory/branch_inventory') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Transfer Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
