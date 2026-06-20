<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" href="#">
                <i class="fas fa-user-circle"></i>
                <?= $this->session->userdata('fullname') ?: 'User' ?>
            </a>
        </li>
        <?php if ($this->session->userdata('role') == 'admin'): ?>
        <li class="nav-item">
            <a href="<?= site_url('users') ?>" class="btn btn-outline-primary btn-sm nav-link text-dark mr-2">
                <i class="fas fa-users-cog"></i> Manage Users
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-sm nav-link text-white">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>