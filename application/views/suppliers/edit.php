<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Supplier</h1>
                    <p class="text-muted">Update supplier details to keep procurement and inventory workflows accurate.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('suppliers') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Suppliers
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Supplier details</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('suppliers/edit/'.$supplier->supplier_id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Supplier Name</label>
                                <input
                                    type="text"
                                    name="supplier_name"
                                    class="form-control"
                                    value="<?= htmlspecialchars($supplier->supplier_name) ?>"
                                    placeholder="Supplier name"
                                    required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Contact Person</label>
                                <input
                                    type="text"
                                    name="contact_person"
                                    class="form-control"
                                    value="<?= htmlspecialchars($supplier->contact_person) ?>"
                                    placeholder="Contact person">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Contact Number</label>
                                <input
                                    type="text"
                                    name="contact_number"
                                    class="form-control"
                                    value="<?= htmlspecialchars($supplier->contact_number) ?>"
                                    placeholder="Phone number">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars($supplier->email) ?>"
                                    placeholder="Email address">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="Supplier address"><?= htmlspecialchars($supplier->address) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active" <?= ($supplier->status=='Active') ? 'selected' : '' ?>>Active</option>
                                <option value="Inactive" <?= ($supplier->status=='Inactive') ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('suppliers') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Supplier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>