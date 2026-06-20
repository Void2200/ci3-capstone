<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">Edit Product</h1>
                    <p class="text-muted">Update barcode, price, and stock information for this inventory item.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('inventory') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Inventory</a>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header border-0">
                    <h3 class="card-title">Edit Inventory Item</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('inventory/update/'.$product->id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="barcode">Barcode</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" value="<?= htmlspecialchars($product->barcode) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name">Product Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product->name) ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="price">Price</label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= number_format($product->price, 2, '.', '') ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="stock">Stock Quantity</label>
                                <input type="number" class="form-control" id="stock" name="stock" value="<?= intval($product->stock) ?>" required>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Product</button>
                            <a href="<?= site_url('inventory') ?>" class="btn btn-light ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
