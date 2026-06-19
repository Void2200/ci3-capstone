<h2>Warehouse Inventory</h2>

<a href="<?= site_url('inventory/receive') ?>">
Receive Stock
</a>

<table border="1" width="100%">

<tr>
    <th>Warehouse</th>
    <th>Product</th>
    <th>Quantity</th>
</tr>

<?php foreach($inventory as $row): ?>

<tr>
<td><?= $row->warehouse_name ?></td>
<td><?= $row->product_name ?></td>
<td><?= $row->quantity ?></td>
</tr>

<?php endforeach; ?>

</table>