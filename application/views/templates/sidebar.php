<?php $active = $this->uri->segment(1); ?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

<!-- BRAND -->
<a href="<?= site_url('dashboard') ?>" class="brand-link text-center">
    <i class="fas fa-store"></i>
    <span class="brand-text font-weight-bold">Stork POS</span>
</a>

<div class="sidebar">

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
<li class="nav-item">
<a href="<?= site_url('dashboard') ?>"
   class="nav-link <?= ($active == 'dashboard') ? 'active' : '' ?>"
   title="Dashboard" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-home"></i>
    <p>Dashboard</p>
</a>
</li>

<!-- MASTER DATA (ADMIN ONLY) -->
<?php if ($this->session->userdata('role') == 'admin'): ?>

<li class="nav-header">MASTER DATA</li>

<li class="nav-item">
<a href="<?= site_url('categories') ?>"
   class="nav-link <?= ($active == 'categories') ? 'active' : '' ?>"
   title="Categories" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-tags"></i>
    <p>Categories</p>
</a>
</li>

<li class="nav-item">
<a href="<?= site_url('suppliers') ?>"
   class="nav-link <?= ($active == 'suppliers') ? 'active' : '' ?>"
   title="Suppliers" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-truck"></i>
    <p>Suppliers</p>
</a>
</li>

<li class="nav-item">
<a href="<?= site_url('products') ?>"
   class="nav-link <?= ($active == 'products') ? 'active' : '' ?>"
   title="Products" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-box"></i>
    <p>Products</p>
</a>
</li>

<?php endif; ?>

<!-- INVENTORY (ALL ROLES) -->
<li class="nav-header">INVENTORY</li>

<li class="nav-item">
<a href="<?= site_url('inventory') ?>"
   class="nav-link <?= ($active == 'inventory') ? 'active' : '' ?>"
   title="Inventory" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-boxes"></i>
    <p>Inventory</p>
</a>
</li>

<!-- ADMIN INVENTORY TOOLS -->
<?php if ($this->session->userdata('role') == 'admin'): ?>

<li class="nav-item">
<a href="<?= site_url('branches') ?>"
   class="nav-link <?= ($active == 'branches') ? 'active' : '' ?>"
   title="Branches" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-code-branch"></i>
    <p>Branches</p>
</a>
</li>

<li class="nav-item">
<a href="<?= site_url('warehouses') ?>"
   class="nav-link <?= ($active == 'warehouses') ? 'active' : '' ?>"
   title="Warehouses" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-warehouse"></i>
    <p>Warehouses</p>
</a>
</li>

<?php endif; ?>

<!-- POS (ALL ROLES) -->
<li class="nav-header">POS</li>

<li class="nav-item">
<a href="<?= site_url('pos') ?>"
   class="nav-link <?= ($active == 'pos') ? 'active' : '' ?>"
   title="Point of Sale" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-cash-register"></i>
    <p>Point of Sale</p>
</a>
</li>

<!-- REPORTS (ADMIN ONLY) -->
<?php if ($this->session->userdata('role') == 'admin'): ?>

<li class="nav-header">REPORTS</li>

<li class="nav-item">
<a href="<?= site_url('reports') ?>"
   class="nav-link <?= ($active == 'reports') ? 'active' : '' ?>"
   title="Reports" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-chart-bar"></i>
    <p>Reports</p>
</a>
</li>

<?php endif; ?>

<!-- SYSTEM -->
<li class="nav-header">SYSTEM</li>

<li class="nav-item">
<a href="<?= site_url('auth/logout') ?>" class="nav-link text-danger"
   title="Logout" data-toggle="tooltip" data-placement="right">
    <i class="nav-icon fas fa-sign-out-alt"></i>
    <p>Logout</p>
</a>
</li>

</ul>

</nav>

</div>
</aside>