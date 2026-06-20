<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Warehouse Inventory</h1>
                    <p class="text-muted">Monitor stock levels across warehouses and keep fulfillment operations aligned.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="<?= site_url('inventory/receive') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-dolly-flatbed mr-1"></i> Receive Stock
                    </a>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-4 col-sm-6">
                    <div class="info-box bg-primary">
                        <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Warehouse Locations</span>
                            <span class="info-box-number"><?= count(array_unique(array_column($inventory, 'warehouse_name'))) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-6">
                    <div class="card card-outline card-secondary">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Stock visibility</h5>
                                    <p class="mb-0 text-muted">Track current inventory by warehouse, identify gaps, and plan transfers or replenishment.</p>
                                </div>
                                <span class="badge badge-primary">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Inventory table</h3>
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
                                <th>Warehouse</th>
                                <th>Product</th>
                                <th class="text-right" style="width: 120px;">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($inventory)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">No warehouse inventory found. Receive stock to populate warehouse quantities.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($inventory as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->warehouse_name) ?></td>
                                        <td><?= htmlspecialchars($row->product_name) ?></td>
                                        <td class="text-right"><?= htmlspecialchars($row->quantity) ?></td>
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