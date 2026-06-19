<h2>Category List</h2>

<a href="<?= site_url('categories/create') ?>" class="btn btn-primary">
    Add Category
</a>

<br><br>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Description</th>
            <th width="150">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($categories as $row): ?>

        <tr>
            <td><?= $row->category_id ?></td>
            <td><?= $row->category_name ?></td>
            <td><?= $row->description ?></td>

            <td>
                <a href="<?= site_url('categories/edit/'.$row->category_id) ?>">
                    Edit
                </a>

                |

                <a href="<?= site_url('categories/delete/'.$row->category_id) ?>"
                   onclick="return confirm('Delete this category?')">
                    Delete
                </a>
            </td>
        </tr>

    <?php endforeach; ?>

    </tbody>
</table>