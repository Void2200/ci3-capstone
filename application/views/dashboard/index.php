
<div class="container-fluid">

    <?php
    echo "<h1>Welcome ".$this->session->userdata('fullname')."</h1>";
    echo "<p>Role: ".$this->session->userdata('role')."</p>";
    ?>

    <h3 class="mb-4">Dashboard</h3>

    

    <div class="row">

        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <h5>Total Products</h5>
                    <h2><?= $total_products ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <h5>Total Categories</h5>
                    <h2><?= $total_categories ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h5>Total Suppliers</h5>
                    <h2><?= $total_suppliers ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5>Total Branches</h5>
                    <h2><?= $total_branches ?></h2>
                </div>
            </div>
        </div>

    </div>

    <br>

    <div class="row">

        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body">
                    <h5>Total Warehouses</h5>
                    <h2><?= $total_warehouses ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5>Low Stock</h5>
                    <h2><?= $low_stock ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h5>Expiring Products</h5>
                    <h2><?= $expiring_products ?></h2>
                </div>
            </div>
        </div>

    </div>

    <br>

    <div class="row">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Today's Sales
                </div>
                <div class="card-body">
                    <h2>₱<?= number_format($today_sales,2) ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Monthly Sales
                </div>
                <div class="card-body">
                    <h2>₱<?= number_format($monthly_sales,2) ?></h2>
                </div>
            </div>
        </div>

    </div>

</div>

<?php
echo "<a href='".site_url('auth/logout')."'>Logout</a>";
?>