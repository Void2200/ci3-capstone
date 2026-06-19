<h2>Supplier List</h2>

<a href="<?= site_url('suppliers/create') ?>">
    Add Supplier
</a>

<br><br>

<table border="1" width="100%">

<thead>
<tr>
    <th>ID</th>
    <th>Supplier</th>
    <th>Contact Person</th>
    <th>Contact Number</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($suppliers as $row): ?>

<tr>
    <td><?= $row->supplier_id ?></td>
    <td><?= $row->supplier_name ?></td>
    <td><?= $row->contact_person ?></td>
    <td><?= $row->contact_number ?></td>
    <td><?= $row->status ?></td>

    <td>
        <a href="<?= site_url('suppliers/edit/'.$row->supplier_id) ?>">
            Edit
        </a>

        |

        <a href="<?= site_url('suppliers/delete/'.$row->supplier_id) ?>"
        onclick="return confirm('Delete Supplier?')">
            Delete
        </a>
    </td>
</tr>

<?php endforeach; ?>

</tbody>

</table>