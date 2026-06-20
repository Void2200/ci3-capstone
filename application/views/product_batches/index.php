<h2>Product Batches</h2>

<a href="<?= base_url('product_batches/create') ?>">
Add Batch
</a>

<br><br>

<table border="1" width="100%">

<tr>
    <th>Product</th>
    <th>Batch No.</th>
    <th>MFG Date</th>
    <th>EXP Date</th>
    <th>Quantity</th>
    <th>Remaining</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach($batches as $row): ?>

<tr>

<td><?= $row->product_name ?></td>
<td><?= $row->batch_number ?></td>
<td><?= $row->manufacturing_date ?></td>
<td><?= $row->expiration_date ?></td>
<td><?= $row->quantity ?></td>
<td><?= $row->remaining_quantity ?></td>
<td><?= $row->status ?></td>

<td>

<a href="<?= base_url('product_batches/edit/'.$row->batch_id) ?>">
Edit
</a>

|

<a href="<?= base_url('product_batches/delete/'.$row->batch_id) ?>">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</table>