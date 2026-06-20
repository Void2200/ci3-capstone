<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Branch List</h1>
                    <p class="text-muted">Manage your retail locations, branch contacts, and operating status from one streamlined page.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="<?= site_url('branches/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Branch
                    </a>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-4 col-sm-6">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-store"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Branches</span>
                            <span class="info-box-number"><?= count($branches) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-6">
                    <div class="card card-outline card-secondary">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Branch operations</h5>
                                    <p class="mb-0 text-muted">Keep branch details up to date for delivery planning, stock redistribution, and manager accountability.</p>
                                </div>
                                <span class="badge badge-info">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Branch table</h3>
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
                                <th>Branch Name</th>
                                <th>Code</th>
                                <th>Manager</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th class="text-right" style="width: 140px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($branches)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No branches registered yet. Add a branch to manage your retail footprint.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($branches as $row): ?>
                                    <tr>
                                        <td><?= $row->branch_id ?></td>
                                        <td><?= htmlspecialchars($row->branch_name) ?></td>
                                        <td><?= htmlspecialchars($row->branch_code) ?></td>
                                        <td><?= htmlspecialchars($row->manager_name) ?></td>
                                        <td><?= htmlspecialchars($row->contact_number) ?></td>
                                        <td>
                                            <span class="badge badge-<?= strtolower($row->status) === 'active' ? 'success' : 'secondary' ?>">
                                                <?= htmlspecialchars($row->status) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('branches/edit/'.$row->branch_id) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Edit branch">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('branches/delete/'.$row->branch_id) ?>" class="btn btn-sm btn-outline-danger" title="Delete branch" onclick="return confirm('Delete Branch?')">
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