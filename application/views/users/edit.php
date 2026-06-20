<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">Edit User</h1>
                    <p class="text-muted">Update staff account details or reset their password.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('users') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Users</a>
                </div>
            </div>

            <div class="card card-outline card-info">
                <div class="card-header border-0">
                    <h3 class="card-title">Edit Staff Account</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('users/update/'.$user->user_id) ?>">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fullname">Full Name</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($user->fullname) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user->username) ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="password">New Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current password">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="role">Role</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="cashier" <?= $user->role === 'cashier' ? 'selected' : '' ?>>Cashier</option>
                                    <option value="clerk" <?= $user->role === 'clerk' ? 'selected' : '' ?>>Inventory Clerk</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="branch_id">Branch</label>
                                <select class="form-control" id="branch_id" name="branch_id">
                                    <option value="">None / Headquarters</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch->branch_id ?>" <?= $user->branch_id == $branch->branch_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($branch->branch_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Changes</button>
                            <a href="<?= site_url('users') ?>" class="btn btn-light ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
