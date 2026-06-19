<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="post" action="<?= site_url('inventory/store'); ?>">

    <input type="text" name="barcode" placeholder="Barcode" required><br><br>
    <input type="text" name="name" placeholder="Product Name" required><br><br>
    <input type="number" name="price" placeholder="Price" required><br><br>
    <input type="number" name="stock" placeholder="Stock" required><br><br>

    <button type="submit">Save</button>

</form>

</body>
</html>