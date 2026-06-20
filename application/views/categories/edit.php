<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h1 class="m-0 text-dark">Edit Category</h1>
                    <p class="text-muted">Update category details to keep inventory grouping aligned with your business processes.</p>
                </div>
                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="<?= site_url('categories') ?>" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Categories
                    </a>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Category information</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= site_url('categories/edit/'.$category->category_id) ?>">
                        <div class="form-group">
                            <label>Category Name</label>
                            <input
                                type="text"
                                name="category_name"
                                class="form-control"
                                value="<?= htmlspecialchars($category->category_name) ?>"
                                placeholder="Enter category name"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Add a short description"><?= htmlspecialchars($category->description) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= site_url('categories') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>