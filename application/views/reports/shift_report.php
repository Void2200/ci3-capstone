<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Shift Report</h1>
                    <p class="text-muted">Review cashier sales shifts and branch performance by day.</p>
                </div>
                <div class="col-md-4 text-md-right">
                    <form method="get" action="<?= site_url('reports/shift_report') ?>" class="form-inline justify-content-end">
                        <div class="input-group">
                            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($this->input->get('date') ?? date('Y-m-d')) ?>">
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card card-outline card-light">
                <div class="card-header border-0">
                    <h3 class="card-title">Shift summary</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>Cashier</th>
                                <th>Branch</th>
                                <th class="text-right">Transactions</th>
                                <th class="text-right">Total Sales</th>
                                <th>Shift Start</th>
                                <th>Shift End</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($shifts)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No shifts found for this date. Try another date or verify your sales data.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($shifts as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row->cashier_name) ?></td>
                                        <td><?= htmlspecialchars($row->branch_name) ?></td>
                                        <td class="text-right"><?= $row->transactions ?></td>
                                        <td class="text-right">₱<?= number_format($row->total_sales, 2) ?></td>
                                        <td><?= date('M d, Y H:i', strtotime($row->shift_start)) ?></td>
                                        <td><?= date('M d, Y H:i', strtotime($row->shift_end)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>