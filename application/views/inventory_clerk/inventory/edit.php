<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="post" action="<?= site_url('inventory/update/'.$product->id); ?>">

    <input type="text" name="barcode" value="<?= $product->barcode; ?>"><br><br>
    <input type="text" name="name" value="<?= $product->name; ?>"><br><br>
    <input type="number" name="price" value="<?= $product->price; ?>"><br><br>
    <input type="number" name="stock" value="<?= $product->stock; ?>"><br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>
