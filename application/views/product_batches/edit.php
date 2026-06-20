<h2>Edit Batch</h2>

<form method="post">

<label>Batch Number</label><br>
<input type="text"
name="batch_number"
value="<?= $batch->batch_number ?>"
required>

<br><br>

<label>Manufacturing Date</label><br>
<input type="date"
name="manufacturing_date"
value="<?= $batch->manufacturing_date ?>">

<br><br>

<label>Expiration Date</label><br>
<input type="date"
name="expiration_date"
value="<?= $batch->expiration_date ?>">

<br><br>

<label>Quantity</label><br>
<input type="number"
name="quantity"
value="<?= $batch->quantity ?>">

<br><br>

<button type="submit">
Update Batch
</button>

</form>