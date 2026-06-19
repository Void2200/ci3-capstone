<h2>Add Branch</h2>

<form method="post" action="<?= site_url('branches/create') ?>">

<label>Branch Name</label><br>
<input type="text" name="branch_name" required>

<br><br>

<label>Branch Code</label><br>
<input type="text" name="branch_code" required>

<br><br>

<label>Manager Name</label><br>
<input type="text" name="manager_name">

<br><br>

<label>Contact Number</label><br>
<input type="text" name="contact_number">

<br><br>

<label>Address</label><br>
<textarea name="address"></textarea>

<br><br>

<label>Status</label><br>

<select name="status">
    <option value="Active">Active</option>
    <option value="Inactive">Inactive</option>
</select>

<br><br>

<button type="submit">
    Save Branch
</button>

</form>