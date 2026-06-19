<h2>Products</h2>

<a href="<?= site_url('products/create') ?>">
Add Product
</a>

<br><br>

<table border="1" width="100%">

<thead>
<tr>
    <th>Barcode</th>
    <th>Product</th>
    <th>Category</th>
    <th>Supplier</th>
    <th>Cost</th>
    <th>Selling</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($products as $row): ?>

<tr>

<td><?= $row->barcode ?></td>

<td><?= $row->product_name ?></td>

<td><?= $row->category_name ?></td>

<td><?= $row->supplier_name ?></td>

<td><?= number_format($row->cost_price,2) ?></td>

<td><?= number_format($row->selling_price,2) ?></td>

<td><?= $row->status ?></td>

<td>

<a href="<?= site_url('products/edit/'.$row->product_id) ?>">
Edit
</a>

|

<a href="<?= site_url('products/delete/'.$row->product_id) ?>"
onclick="return confirm('Delete Product?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>