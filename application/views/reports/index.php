<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4 align-items-end">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Reports</h1>
                    <p class="text-muted">Track sales performance, inventory health, low stock alerts, and cashier shift summaries in one place.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">Back to Dashboard</a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="report-card report-primary h-100">
                        <div class="report-card-body">
                            <div class="report-card-icon bg-primary">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5 class="report-card-title">Daily Sales</h5>
                            <p class="report-card-text">Revenue snapshot for today’s cash and transaction performance.</p>
                        </div>
                        <div class="report-card-footer">
                            <a href="<?= base_url('reports/daily_sales') ?>" class="btn btn-sm btn-primary btn-block">View Daily Sales</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="report-card report-success h-100">
                        <div class="report-card-body">
                            <div class="report-card-icon bg-success">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <h5 class="report-card-title">Inventory</h5>
                            <p class="report-card-text">Check current stock levels, product availability, and supply readiness.</p>
                        </div>
                        <div class="report-card-footer">
                            <a href="<?= base_url('reports/inventory_report') ?>" class="btn btn-sm btn-success btn-block">Open Inventory</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="report-card report-warning h-100">
                        <div class="report-card-body">
                            <div class="report-card-icon bg-warning">
                                <i class="fas fa-bell"></i>
                            </div>
                            <h5 class="report-card-title">Low Stock</h5>
                            <p class="report-card-text">Get fast alerts for items that need reorder attention right now.</p>
                        </div>
                        <div class="report-card-footer">
                            <a href="<?= base_url('reports/low_stock') ?>" class="btn btn-sm btn-warning btn-block">View Alerts</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="report-card report-info h-100">
                        <div class="report-card-body">
                            <div class="report-card-icon bg-info">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <h5 class="report-card-title">Shift Report</h5>
                            <p class="report-card-text">Review cashier shift turnovers, sales by shift, and cashier performance.</p>
                        </div>
                        <div class="report-card-footer">
                            <a href="<?= base_url('reports/shift_report') ?>" class="btn btn-sm btn-info btn-block">Open Shift Report</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.report-card {
    background-color: #ffffff;
    border-radius: 1.1rem;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.report-card-body {
    padding: 1.6rem;
    flex: 1;
}

.report-card-icon {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 1rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    margin-bottom: 1.1rem;
    font-size: 1.25rem;
}

.report-card-title {
    font-size: 1.05rem;
    margin-bottom: 0.55rem;
    font-weight: 700;
    color: #111827;
}

.report-card-text {
    color: #6b7280;
    line-height: 1.65;
    margin-bottom: 0;
}

.report-card-footer {
    background: #f8fafc;
    padding: 1rem 1.6rem 1.5rem;
}

.report-card-footer .btn {
    font-weight: 700;
    border-radius: 0.85rem;
}

.report-primary .report-card-icon { background: #2563eb; }
.report-success .report-card-icon { background: #16a34a; }
.report-warning .report-card-icon { background: #d97706; }
.report-info .report-card-icon { background: #0ea5e9; }

@media (max-width: 767px) {
    .content-header .text-md-right {
        text-align: left !important;
    }
}
</style>
