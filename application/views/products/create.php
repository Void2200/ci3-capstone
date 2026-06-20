<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Add Product</h1>
                    <p class="text-muted">Create a new inventory item and assign it to the right category and supplier.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('products') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Products
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Product details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('products/create') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Product Name</label>
                                <input type="text" name="product_name" class="form-control" placeholder="Enter product name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Category</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>"><?= htmlspecialchars($category->category_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Supplier</label>
                                <select name="supplier_id" class="form-control" required>
                                    <option value="">Select Supplier</option>
                                    <?php foreach($suppliers as $supplier): ?>
                                        <option value="<?= $supplier->supplier_id ?>"><?= htmlspecialchars($supplier->supplier_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Cost Price</label>
                                <input type="number" step="0.01" min="0" name="cost_price" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Selling Price</label>
                                <input type="number" step="0.01" min="0" name="selling_price" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Add a short description"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>