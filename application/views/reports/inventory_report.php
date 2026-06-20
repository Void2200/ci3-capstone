<h2>Inventory Report</h2>

<table border="1" width="100%">

<tr>
    <th>Product</th>
    <th>Stock</th>
</tr>

<?php foreach($inventory as $row): ?>

<tr>
<td><?= $row->product_name ?></td>
<td><?= $row->stock_quantity ?></td>
</tr>

<?php endforeach; ?>

</table>