<h2>Add Product Batch</h2>

<form method="post">

<label>Product</label><br>

<select name="product_id" required>

<?php foreach($products as $product): ?>

<option value="<?= $product->product_id ?>">
<?= $product->product_name ?>
</option>

<?php endforeach; ?>

</select>

<br><br>

<label>Batch Number</label><br>
<input type="text" name="batch_number" required>

<br><br>

<label>Manufacturing Date</label><br>
<input type="date" name="manufacturing_date">

<br><br>

<label>Expiration Date</label><br>
<input type="date" name="expiration_date">

<br><br>

<label>Quantity</label><br>
<input type="number" name="quantity" required>

<br><br>

<button type="submit">
Save Batch
</button>

</form>