<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Branch</h1>
                    <p class="text-muted">Update branch details to keep your retail locations and operations current.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('branches') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Branches
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Branch details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('branches/edit/'.$branch->branch_id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Branch Name</label>
                                <input type="text" name="branch_name" class="form-control" value="<?= htmlspecialchars($branch->branch_name) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Branch Code</label>
                                <input type="text" name="branch_code" class="form-control" value="<?= htmlspecialchars($branch->branch_code) ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Manager Name</label>
                                <input type="text" name="manager_name" class="form-control" value="<?= htmlspecialchars($branch->manager_name) ?>">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($branch->contact_number) ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="4"><?= htmlspecialchars($branch->address) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active" <?= ($branch->status=='Active') ? 'selected' : '' ?>>Active</option>
                                <option value="Inactive" <?= ($branch->status=='Inactive') ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('branches') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Branch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>