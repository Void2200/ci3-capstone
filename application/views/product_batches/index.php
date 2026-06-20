<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Product Batches</h1>
                    <p class="text-muted">Monitor batch-level inventory with separate expiration and received dates for each product batch.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('product_batches/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Batch
                    </a>
                </div>
            </div>

            <div class="card card-light shadow-sm">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Product</th>
                                <th>Batch No.</th>
                                <th>MFG Date</th>
                                <th>EXP Date</th>
                                <th class="text-right">Quantity</th>
                                <th class="text-right">Remaining</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($batches)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">No batches found. Add a new batch to begin tracking inventory</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($batches as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row->product_name) ?></td>
                                    <td><?= htmlspecialchars($row->batch_number) ?></td>
                                    <td><?= $row->manufacturing_date ?></td>
                                    <td><?= $row->expiration_date ?></td>
                                    <td class="text-right"><?= intval($row->quantity) ?></td>
                                    <td class="text-right"><?= intval($row->remaining_quantity) ?></td>
                                    <td><?= htmlspecialchars($row->status) ?></td>
                                    <td class="text-right">
                                        <a href="<?= site_url('product_batches/edit/'.$row->batch_id) ?>" class="btn btn-sm btn-info mr-1"><i class="fas fa-edit"></i></a>
                                        <a href="<?= site_url('product_batches/delete/'.$row->batch_id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this batch?');"><i class="fas fa-trash"></i></a>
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
