<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Add Product</h1>
                    <p class="text-muted">Create new stock items the way retail systems organize products: category, supplier, pricing, and availability.</p>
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
                    <form method="post" action="<?= site_url('products/create') ?>">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Product Name</label>
                                <input type="text" name="product_name" class="form-control form-control-lg" placeholder="Enter product name" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Category</label>
                                <select name="category_id" class="form-control form-control-lg" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $category): ?>
                                        <option value="<?= $category->category_id ?>"><?= htmlspecialchars($category->category_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Supplier</label>
                                <select name="supplier_id" class="form-control form-control-lg" required>
                                    <option value="">Select Supplier</option>
                                    <?php foreach($suppliers as $supplier): ?>
                                        <option value="<?= $supplier->supplier_id ?>"><?= htmlspecialchars($supplier->supplier_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="font-weight-bold">Cost Price</label>
                                <input type="number" step="0.01" min="0" name="cost_price" class="form-control form-control-lg" placeholder="0.00" required>
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="font-weight-bold">Selling Price</label>
                                <input type="number" step="0.01" min="0" name="selling_price" class="form-control form-control-lg" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <textarea name="description" class="form-control form-control-lg" rows="4" placeholder="Add a short description"></textarea>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Status</label>
                                <select name="status" class="form-control form-control-lg">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-lg-8 text-right">
                                <a href="<?= site_url('products') ?>" class="btn btn-outline-secondary btn-lg mr-2">Cancel</a>
                                <button type="submit" class="btn btn-success btn-lg">Save Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
