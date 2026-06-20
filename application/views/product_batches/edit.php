<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Batch</h1>
                    <p class="text-muted">Update batch details for accurate shelf life and stock tracking.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('product_batches') ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Batches
                    </a>
                </div>
            </div>

            <div class="card card-light shadow-sm">
                <div class="card-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="font-weight-bold">Batch Number</label>
                                <input type="text" name="batch_number" class="form-control form-control-lg" value="<?= htmlspecialchars($batch->batch_number) ?>" required>
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="font-weight-bold">MFG Date</label>
                                <input type="date" name="manufacturing_date" class="form-control form-control-lg" value="<?= $batch->manufacturing_date ?>">
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="font-weight-bold">EXP Date</label>
                                <input type="date" name="expiration_date" class="form-control form-control-lg" value="<?= $batch->expiration_date ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Quantity</label>
                                <input type="number" name="quantity" min="1" class="form-control form-control-lg" value="<?= intval($batch->quantity) ?>">
                            </div>
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Remaining Quantity</label>
                                <input type="number" class="form-control form-control-lg" value="<?= intval($batch->remaining_quantity) ?>" readonly>
                            </div>
                            <div class="col-lg-4 mb-3">
                                <label class="font-weight-bold">Status</label>
                                <select name="status" class="form-control form-control-lg">
                                    <option value="Available" <?= $batch->status == 'Available' ? 'selected' : '' ?>>Available</option>
                                    <option value="Closed" <?= $batch->status == 'Closed' ? 'selected' : '' ?>>Closed</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= site_url('product_batches') ?>" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg">Update Batch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
