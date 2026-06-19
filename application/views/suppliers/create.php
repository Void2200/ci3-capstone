<h2>Add Supplier</h2>

<form method="post" action="<?= site_url('suppliers/create') ?>">

<label>Supplier Name</label>
<input type="text" name="supplier_name" required>

<br><br>

<label>Contact Person</label>
<input type="text" name="contact_person">

<br><br>

<label>Contact Number</label>
<input type="text" name="contact_number">

<br><br>

<label>Email</label>
<input type="email" name="email">

<br><br>

<label>Address</label>
<textarea name="address"></textarea>

<br><br>

<label>Status</label>

<select name="status">
    <option value="Active">Active</option>
    <option value="Inactive">Inactive</option>
</select>

<br><br>

<button type="submit">
    Save
</button>

</form>