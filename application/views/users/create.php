<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">Create User</h1>
                    <p class="text-muted">Add a new staff account for cashier or inventory clerk access.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('users') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Users</a>
                </div>
            </div>

            <div class="card card-outline card-success">
                <div class="card-header border-0">
                    <h3 class="card-title">New Staff Account</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('users/store') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fullname">Full Name</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Staff full name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="role">Role</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="">Select role</option>
                                    <option value="cashier">Cashier</option>
                                    <option value="clerk">Inventory Clerk</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="branch_id">Branch</label>
                                <select class="form-control" id="branch_id" name="branch_id">
                                    <option value="">None / Headquarters</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>"><?= htmlspecialchars($branch->branch_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Create User</button>
                            <a href="<?= site_url('users') ?>" class="btn btn-light ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
