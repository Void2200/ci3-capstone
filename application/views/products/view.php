<!DOCTYPE html>
<html>
<head>
    <title>View Product</title>
</head>
<body>

<h2>Product Details</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Barcode</th>
    <td><?= $product->barcode ?></td>
</tr>

<tr>
    <th>Product Name</th>
    <td><?= $product->product_name ?></td>
</tr>

<tr>
    <th>Cost Price</th>
    <td><?= number_format($product->cost_price,2) ?></td>
</tr>

<tr>
    <th>Selling Price</th>
    <td><?= number_format($product->selling_price,2) ?></td>
</tr>

<tr>
    <th>Description</th>
    <td><?= $product->description ?></td>
</tr>

<tr>
    <th>Status</th>
    <td><?= $product->status ?></td>
</tr>

</table>

<br>

<a href="<?= site_url('products') ?>">
    Back to Product List
</a>

</body>
</html>