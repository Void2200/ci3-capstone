<h2>Warehouse List</h2>

<a href="<?= site_url('warehouses/create') ?>">
    Add Warehouse
</a>

<br><br>

<table border="1" width="100%">

<thead>
<tr>
    <th>ID</th>
    <th>Warehouse Name</th>
    <th>Code</th>
    <th>Contact Person</th>
    <th>Contact Number</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($warehouses as $row): ?>

<tr>

<td><?= $row->warehouse_id ?></td>
<td><?= $row->warehouse_name ?></td>
<td><?= $row->warehouse_code ?></td>
<td><?= $row->contact_person ?></td>
<td><?= $row->contact_number ?></td>
<td><?= $row->status ?></td>

<td>

<a href="<?= site_url('warehouses/edit/'.$row->warehouse_id) ?>">
Edit
</a>

|

<a href="<?= site_url('warehouses/delete/'.$row->warehouse_id) ?>"
onclick="return confirm('Delete Warehouse?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>