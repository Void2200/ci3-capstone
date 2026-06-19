<h2>Branch Inventory</h2>

<a href="<?= site_url('inventory/transfer') ?>">
Transfer Stock
</a>

<table border="1" width="100%">

<tr>
    <th>Branch</th>
    <th>Product</th>
    <th>Quantity</th>
</tr>

<?php foreach($inventory as $row): ?>

<tr>
<td><?= $row->branch_name ?></td>
<td><?= $row->product_name ?></td>
<td><?= $row->quantity ?></td>
</tr>

<?php endforeach; ?>

</table>