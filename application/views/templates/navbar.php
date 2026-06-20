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
        <li class="nav-item">
            <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-sm nav-link text-white">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>