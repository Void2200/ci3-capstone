<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Supplier Management</h1>
                    <p class="text-muted">Track supplier partners and keep purchase operations aligned with inventory demand.</p>
                </div>
                <div class="col-sm-6 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('suppliers/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Supplier
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= count($suppliers) ?></h3>
                            <p>Registered Suppliers</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-6 mb-3">
                    <div class="card card-outline card-secondary h-100">
                        <div class="card-body px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Supplier operations</h5>
                                    <p class="mb-0 text-muted">Maintain supplier details for procurement, reorder planning, and vendor performance.</p>
                                </div>
                                <span class="badge badge-success">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Supplier table</h3>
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
                                <th style="width: 80px;">ID</th>
                                <th>Supplier Name</th>
                                <th>Contact Person</th>
                                <th>Contact Number</th>
                                <th>Status</th>
                                <th class="text-right" style="width: 160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($suppliers)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No suppliers found yet. Add your first supplier to start managing procurement and inventory flows.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($suppliers as $row): ?>
                                    <tr>
                                        <td><?= $row->supplier_id ?></td>
                                        <td><?= htmlspecialchars($row->supplier_name) ?></td>
                                        <td><?= htmlspecialchars($row->contact_person) ?></td>
                                        <td><?= htmlspecialchars($row->contact_number) ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower($row->status) === 'active' ? 'success' : 'secondary' ?>">
                                                <?= htmlspecialchars($row->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('suppliers/edit/'.$row->supplier_id) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Edit supplier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('suppliers/delete/'.$row->supplier_id) ?>" class="btn btn-sm btn-outline-danger" title="Delete supplier" onclick="return confirm('Delete Supplier?')">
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