<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Products</h1>
                    <p class="text-muted">Manage your inventory items, pricing, and supplier relationships in one place.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="<?= site_url('products/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Product
                    </a>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-4 col-sm-6">
                    <div class="info-box bg-warning">
                        <span class="info-box-icon"><i class="fas fa-box"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Products</span>
                            <span class="info-box-number"><?= count($products) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-6">
                    <div class="card card-outline card-secondary">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Inventory overview</h5>
                                    <p class="mb-0 text-muted">Review product pricing, status, and supplier assignments to keep operations running smoothly.</p>
                                </div>
                                <span class="badge badge-warning">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Product table</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 120px;">Barcode</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Supplier</th>
                                <th style="width: 110px;">Cost</th>
                                <th style="width: 110px;">Selling</th>
                                <th style="width: 100px;">Status</th>
                                <th class="text-right" style="width: 140px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">No products found. Add inventory items to start tracking stock and pricing.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->barcode) ?></td>
                                        <td><?= htmlspecialchars($row->product_name) ?></td>
                                        <td><?= htmlspecialchars($row->category_name) ?></td>
                                        <td><?= htmlspecialchars($row->supplier_name) ?></td>
                                        <td>₱<?= number_format($row->cost_price, 2) ?></td>
                                        <td>₱<?= number_format($row->selling_price, 2) ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower($row->status) === 'active' ? 'success' : 'secondary' ?>">
                                                <?= htmlspecialchars($row->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('products/edit/'.$row->product_id) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Edit product">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('products/delete/'.$row->product_id) ?>" class="btn btn-sm btn-outline-danger" title="Delete product" onclick="return confirm('Delete Product?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>