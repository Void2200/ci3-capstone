<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Product</h1>
                    <p class="text-muted">Update product details with the same clean admin interface used for creating inventory items.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Products
                    </a>
                </div>
            </div>

            <div class="card card-light shadow-sm border-0">
                <div class="card-header bg-white border-0 py-3">
                    <h3 class="card-title">Product details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('products/edit/'.$product->product_id) ?>">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Barcode</label>
                                <input type="text" class="form-control form-control-lg" value="<?= htmlspecialchars($product->barcode) ?>" readonly>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Product Name</label>
                                <input type="text" name="product_name" class="form-control form-control-lg" value="<?= htmlspecialchars($product->product_name) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Category</label>
                                <select name="category_id" class="form-control form-control-lg" required>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>" <?= ($category->category_id == $product->category_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category->category_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Supplier</label>
                                <select name="supplier_id" class="form-control form-control-lg" required>
                                    <?php foreach($suppliers as $supplier): ?>
                                        <option value="<?= $supplier->supplier_id ?>" <?= ($supplier->supplier_id == $product->supplier_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($supplier->supplier_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Cost Price</label>
                                <input type="number" step="0.01" min="0" name="cost_price" class="form-control form-control-lg" value="<?= htmlspecialchars($product->cost_price) ?>" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Selling Price</label>
                                <input type="number" step="0.01" min="0" name="selling_price" class="form-control form-control-lg" value="<?= htmlspecialchars($product->selling_price) ?>" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Description</label>
                            <textarea name="description" class="form-control form-control-lg" rows="4"><?= htmlspecialchars($product->description) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Status</label>
                                <select name="status" class="form-control form-control-lg">
                                    <option value="Active" <?= ($product->status == 'Active') ? 'selected' : '' ?>>Active</option>
                                    <option value="Inactive" <?= ($product->status == 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            <button type="submit" class="btn btn-success btn-lg">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>