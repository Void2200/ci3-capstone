<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Add Product Batch</h1>
                    <p class="text-muted">Capture new batch deliveries and keep each product entry separated by batch number for accurate shelf tracking.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('product_batches') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Batches
                    </a>
                </div>
            </div>

            <div class="card card-light shadow-sm">
                <div class="card-header bg-white border-0">
                    <h3 class="card-title">Batch details</h3>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Product</label>
                                <select name="product_id" class="form-control form-control-lg" required>
                                    <option value="">Select Product</option>
                                    <?php foreach($products as $product): ?>
                                        <option value="<?= $product->product_id ?>"><?= htmlspecialchars($product->product_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Batch Number</label>
                                <input type="text" name="batch_number" class="form-control form-control-lg" placeholder="Batch # or delivery code" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">MFG Date</label>
                                <input type="date" name="manufacturing_date" class="form-control form-control-lg">
                            </div>
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">EXP Date</label>
                                <input type="date" name="expiration_date" class="form-control form-control-lg">
                            </div>
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Quantity</label>
                                <input type="number" name="quantity" min="1" class="form-control form-control-lg" placeholder="Enter batch quantity" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?= site_url('product_batches') ?>" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            <button type="submit" class="btn btn-success btn-lg">Save Batch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
