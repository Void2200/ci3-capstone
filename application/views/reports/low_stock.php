<h2>Low Stock Report</h2>

<table border="1" width="100%">

<tr>
    <th>Product</th>
    <th>Current Stock</th>
    <th>Reorder Level</th>
</tr>

<?php foreach($products as $row): ?>

<tr>
<td><?= $row->product_name ?></td>
<td><?= $row->stock_quantity ?></td>
<td><?= $row->reorder_level ?></td>
</tr>

<?php endforeach; ?>

</table>