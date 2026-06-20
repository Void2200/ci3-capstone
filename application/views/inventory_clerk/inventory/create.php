<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">Add Product</h1>
                    <p class="text-muted">Create a new inventory item with barcode, price, and stock details.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('inventory') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Inventory</a>
                </div>
            </div>

            <div class="card card-outline card-success">
                <div class="card-header border-0">
                    <h3 class="card-title">New Product Information</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('inventory/store') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="barcode">Barcode</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Enter barcode" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name">Product Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Product name" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="price">Price</label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="0.00" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock">Stock Quantity</label>
                                <input type="number" class="form-control" id="stock" name="stock" placeholder="0" required>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Save Product</button>
                            <a href="<?= site_url('inventory') ?>" class="btn btn-light ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
