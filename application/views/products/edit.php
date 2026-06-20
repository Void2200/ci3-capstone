<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Product</h1>
                    <p class="text-muted">Update product details to keep pricing and inventory classification accurate.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('products') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Products
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Edit product</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('products/edit/'.$product->product_id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Barcode</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($product->barcode) ?>" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Product Name</label>
                                <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product->product_name) ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Category</label>
                                <select name="category_id" class="form-control" required>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>" <?= ($category->category_id == $product->category_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category->category_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Supplier</label>
                                <select name="supplier_id" class="form-control" required>
                                    <?php foreach($suppliers as $supplier): ?>
                                        <option value="<?= $supplier->supplier_id ?>" <?= ($supplier->supplier_id == $product->supplier_id) ? 'selected' : '' ?> >
                                            <?= htmlspecialchars($supplier->supplier_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Cost Price</label>
                                <input type="number" step="0.01" min="0" name="cost_price" class="form-control" value="<?= htmlspecialchars($product->cost_price) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Selling Price</label>
                                <input type="number" step="0.01" min="0" name="selling_price" class="form-control" value="<?= htmlspecialchars($product->selling_price) ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product->description) ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="Active" <?= ($product->status == 'Active') ? 'selected' : '' ?>>Active</option>
                                    <option value="Inactive" <?= ($product->status == 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>