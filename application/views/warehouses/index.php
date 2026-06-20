<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Warehouse List</h1>
                    <p class="text-muted">Manage warehouse facilities, contacts, and active inventory locations in one dashboard.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="<?= site_url('warehouses/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Warehouse
                    </a>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-4 col-sm-6">
                    <div class="info-box bg-success">
                        <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Warehouses</span>
                            <span class="info-box-number"><?= count($warehouses) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-6">
                    <div class="card card-outline card-secondary">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Warehouse operations</h5>
                                    <p class="mb-0 text-muted">Keep warehouse data updated for stock allocation and logistics planning.</p>
                                </div>
                                <span class="badge badge-success">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Warehouse table</h3>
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
                                <th>Warehouse Name</th>
                                <th>Code</th>
                                <th>Contact Person</th>
                                <th>Contact Number</th>
                                <th>Status</th>
                                <th class="text-right" style="width: 140px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($warehouses)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No warehouses registered. Add a warehouse to organize inventory locations.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($warehouses as $row): ?>
                                    <tr>
                                        <td><?= $row->warehouse_id ?></td>
                                        <td><?= htmlspecialchars($row->warehouse_name) ?></td>
                                        <td><?= htmlspecialchars($row->warehouse_code) ?></td>
                                        <td><?= htmlspecialchars($row->contact_person) ?></td>
                                        <td><?= htmlspecialchars($row->contact_number) ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower($row->status) === 'active' ? 'success' : 'secondary' ?>">
                                                <?= htmlspecialchars($row->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('warehouses/edit/'.$row->warehouse_id) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Edit warehouse">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('warehouses/delete/'.$row->warehouse_id) ?>" class="btn btn-sm btn-outline-danger" title="Delete warehouse" onclick="return confirm('Delete Warehouse?')">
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