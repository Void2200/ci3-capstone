<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Category Management</h1>
                    <p class="text-muted">Organize inventory categories and make product filtering easier across your stores.</p>
                </div>
                <div class="col-sm-6 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('categories/create') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus mr-1"></i> Add Category
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= count($categories) ?></h3>
                            <p>Total Categories</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-6 mb-3">
                    <div class="card card-outline card-secondary h-100">
                        <div class="card-body px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Category operations</h5>
                                    <p class="mb-0 text-muted">Maintain category structure for inventory tracking, reporting, and product grouping.</p>
                                </div>
                                <span class="badge badge-primary">Updated <?= date('F d, Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Category table</h3>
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
                                <th>Category Name</th>
                                <th>Description</th>
                                <th class="text-right" style="width: 160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">No categories found. Add a category to organize inventory across stores.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $row): ?>
                                    <tr>
                                        <td><?= $row->category_id ?></td>
                                        <td><?= htmlspecialchars($row->category_name) ?></td>
                                        <td><?= htmlspecialchars($row->description) ?></td>
                                        <td class="text-right">
                                            <a href="<?= site_url('categories/edit/'.$row->category_id) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Edit category">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('categories/delete/'.$row->category_id) ?>" class="btn btn-sm btn-outline-danger" title="Delete category" onclick="return confirm('Delete this category?')">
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