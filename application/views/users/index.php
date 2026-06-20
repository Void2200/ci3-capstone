<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-sm-8">
                    <h1 class="m-0 text-dark">User Management</h1>
                    <p class="text-muted">Create and manage cashier and inventory clerk accounts for your team.</p>
                </div>
                <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                    <a href="<?= site_url('users/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-user-plus mr-1"></i> Add User</a>
                </div>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <?= $this->session->flashdata('success') ?>
            </div>
            <?php endif; ?>

            <div class="card card-outline card-secondary">
                <div class="card-header border-0">
                    <h3 class="card-title">Staff Accounts</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No user accounts found yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user->fullname) ?></td>
                                    <td><?= htmlspecialchars($user->username) ?></td>
                                    <td><?= ucfirst(htmlspecialchars($user->role)) ?></td>
                                    <td><?= htmlspecialchars($user->branch_name ?? 'Headquarters') ?></td>
                                    <td class="text-right">
                                        <a href="<?= site_url('users/edit/'.$user->user_id) ?>" class="btn btn-sm btn-info mr-1"><i class="fas fa-edit"></i></a>
                                        <a href="<?= site_url('users/delete/'.$user->user_id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user account?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
