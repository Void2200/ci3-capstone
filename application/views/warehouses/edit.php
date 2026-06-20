<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Warehouse</h1>
                    <p class="text-muted">Update warehouse information to keep inventory storage data accurate.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('warehouses') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Warehouses
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Warehouse details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('warehouses/edit/'.$warehouse->warehouse_id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Warehouse Name</label>
                                <input type="text" name="warehouse_name" class="form-control" value="<?= htmlspecialchars($warehouse->warehouse_name) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Warehouse Code</label>
                                <input type="text" name="warehouse_code" class="form-control" value="<?= htmlspecialchars($warehouse->warehouse_code) ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Location</label>
                            <textarea name="location" class="form-control" rows="4"><?= htmlspecialchars($warehouse->location) ?></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Contact Person</label>
                                <input type="text" name="contact_person" class="form-control" value="<?= htmlspecialchars($warehouse->contact_person) ?>">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($warehouse->contact_number) ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active" <?= ($warehouse->status=='Active') ? 'selected' : '' ?>>Active</option>
                                <option value="Inactive" <?= ($warehouse->status=='Inactive') ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('warehouses') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Warehouse</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>