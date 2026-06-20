<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Add Supplier</h1>
                    <p class="text-muted">Register a supplier partner to support purchasing and inventory replenishment.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('suppliers') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Suppliers
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Supplier profile</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('suppliers/create') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Supplier Name</label>
                                <input type="text" name="supplier_name" class="form-control" placeholder="Supplier name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Contact Person</label>
                                <input type="text" name="contact_person" class="form-control" placeholder="Contact person">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" placeholder="Phone number">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Email address">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="Supplier address"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('suppliers') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Supplier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>