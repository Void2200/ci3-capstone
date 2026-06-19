<!DOCTYPE html>
<html>
<head>
    <title>Inventory Clerk</title>
</head>
<body>

<h2>Inventory List</h2>

<a href="<?= site_url('inventory/create'); ?>">+ Add Product</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Barcode</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Action</th>
    </tr>

    <?php foreach($products as $p): ?>
    <tr>
        <td><?= $p->barcode; ?></td>
        <td><?= $p->name; ?></td>
        <td><?= $p->price; ?></td>
        <td><?= $p->stock; ?></td>
        <td>
            <a href="<?= site_url('inventory/edit/'.$p->id); ?>">Edit</a>
            <a href="<?= site_url('inventory/delete/'.$p->id); ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>