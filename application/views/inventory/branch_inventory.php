<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Branch Inventory</h1>
                    <p class="text-muted">See inventory at each branch and transfer stock where it’s needed most.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('inventory/transfer_stock') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-exchange-alt mr-1"></i> Transfer Stock
                    </a>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Branch inventory table</h3>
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
                                <th>Branch</th>
                                <th>Product</th>
                                <th class="text-right" style="width: 120px;">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($inventory)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">No branch inventory records found. Transfer stock to populate branch levels.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($inventory as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->branch_name) ?></td>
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