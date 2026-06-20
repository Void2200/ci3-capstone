<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">Inventory Clerk</h1>
                    <p class="text-muted">Manage product stock, pricing, and barcode inventory in a modern dashboard view.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('inventory/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add Product</a>
                </div>
            </div>

            <div class="card card-outline card-secondary">
                <div class="card-header border-0">
                    <h3 class="card-title">Product Inventory</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>Barcode</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No inventory products found. Add a new product to get started.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p->barcode) ?></td>
                                        <td><?= htmlspecialchars($p->name) ?></td>
                                        <td>₱<?= number_format($p->price, 2) ?></td>
                                        <td>
                                            <?php if ($p->stock <= 5): ?>
                                                <span class="badge badge-danger"><?= intval($p->stock) ?></span>
                                            <?php elseif ($p->stock <= 20): ?>
                                                <span class="badge badge-warning"><?= intval($p->stock) ?></span>
                                            <?php else: ?>
                                                <span class="badge badge-success"><?= intval($p->stock) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('inventory/edit/'.$p->id) ?>" class="btn btn-sm btn-info mr-1"><i class="fas fa-edit"></i></a>
                                            <a href="<?= site_url('inventory/delete/'.$p->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
