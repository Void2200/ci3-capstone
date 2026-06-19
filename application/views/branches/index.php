<h2>Branch List</h2>

<a href="<?= site_url('branches/create') ?>">
    Add Branch
</a>

<br><br>

<table border="1" width="100%">

<thead>
<tr>
    <th>ID</th>
    <th>Branch Name</th>
    <th>Code</th>
    <th>Manager</th>
    <th>Contact</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($branches as $row): ?>

<tr>

<td><?= $row->branch_id ?></td>
<td><?= $row->branch_name ?></td>
<td><?= $row->branch_code ?></td>
<td><?= $row->manager_name ?></td>
<td><?= $row->contact_number ?></td>
<td><?= $row->status ?></td>

<td>

<a href="<?= site_url('branches/edit/'.$row->branch_id) ?>">
Edit
</a>

|

<a href="<?= site_url('branches/delete/'.$row->branch_id) ?>"
onclick="return confirm('Delete Branch?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>