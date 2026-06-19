<h2>Add Warehouse</h2>

<form method="post" action="<?= site_url('warehouses/create') ?>">

<label>Warehouse Name</label><br>
<input type="text" name="warehouse_name" required>

<br><br>

<label>Warehouse Code</label><br>
<input type="text" name="warehouse_code" required>

<br><br>

<label>Location</label><br>
<textarea name="location"></textarea>

<br><br>

<label>Contact Person</label><br>
<input type="text" name="contact_person">

<br><br>

<label>Contact Number</label><br>
<input type="text" name="contact_number">

<br><br>

<label>Status</label><br>

<select name="status">
    <option value="Active">Active</option>
    <option value="Inactive">Inactive</option>
</select>

<br><br>

<button type="submit">
Save Warehouse
</button>

</form>