<?php $active = $this->uri->segment(1); ?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    
    <!-- BRAND -->
    <a href="<?= site_url('dashboard') ?>" class="brand-link text-center">
        <i class="fas fa-store"></i>
        <span class="brand-text font-weight-bold">Stork POS</span>
    </a>

    <div class="sidebar" id="sidebar">
        
        <!-- USER PANEL -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info text-white">
                <div><?= $this->session->userdata('fullname'); ?></div>
                <small><?= ucfirst($this->session->userdata('role')); ?></small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                <!-- DASHBOARD -->
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= site_url('dashboard') ?>"
                       class="nav-link <?= ($active == 'dashboard') ? 'active' : '' ?>"
                       title="Dashboard" data-toggle="tooltip" data-placement="right">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- MASTER DATA -->
                <?php if (in_array($this->session->userdata('role'), ['admin','clerk'])): ?>
                <li class="nav-header">MASTER DATA</li>
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= site_url('categories') ?>"
                       class="nav-link <?= ($active == 'categories') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Categories</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('suppliers') ?>"
                       class="nav-link <?= ($active == 'suppliers') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Suppliers</p>
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="<?= site_url('products') ?>"
                       class="nav-link <?= ($active == 'products') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Products</p>
                    </a>
                </li>
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= site_url('users') ?>"
                       class="nav-link <?= ($active == 'users') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>

                <!-- INVENTORY -->
                <li class="nav-header">INVENTORY</li>
                <li class="nav-item">
                    <a href="<?= site_url($this->session->userdata('role') == 'clerk' ? 'inventory_clerk/inventory' : 'inventory') ?>"
                       class="nav-link <?= ($active == 'inventory' || $active == 'inventory_clerk') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Inventory</p>
                    </a>
                </li>

                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= site_url('branches') ?>"
                       class="nav-link <?= ($active == 'branches') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-code-branch"></i>
                        <p>Branches</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('warehouses') ?>"
                       class="nav-link <?= ($active == 'warehouses') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-warehouse"></i>
                        <p>Warehouses</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <!-- POS -->
                <li class="nav-header">POS</li>
                <li class="nav-item">
                    <a href="<?= site_url('pos') ?>"
                       class="nav-link <?= ($active == 'pos') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>Point of Sale</p>
                    </a>
                </li>

                <!-- REPORTS -->
                <?php endif; ?>
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-header">REPORTS</li>
                <li class="nav-item">
                    <a href="<?= site_url('reports') ?>"
                       class="nav-link <?= ($active == 'reports') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- SYSTEM -->
                <li class="nav-header">SYSTEM</li>
                <li class="nav-item">
                    <a href="<?= site_url('auth/logout') ?>" class="nav-link text-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>