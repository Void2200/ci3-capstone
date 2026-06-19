<h2>Edit Branch</h2>

<form method="post" action="<?= site_url('branches/edit/'.$branch->branch_id) ?>">

<label>Branch Name</label><br>
<input type="text"
name="branch_name"
value="<?= $branch->branch_name ?>"
required>

<br><br>

<label>Branch Code</label><br>
<input type="text"
name="branch_code"
value="<?= $branch->branch_code ?>"
required>

<br><br>

<label>Manager Name</label><br>
<input type="text"
name="manager_name"
value="<?= $branch->manager_name ?>">

<br><br>

<label>Contact Number</label><br>
<input type="text"
name="contact_number"
value="<?= $branch->contact_number ?>">

<br><br>

<label>Address</label><br>
<textarea name="address"><?= $branch->address ?></textarea>

<br><br>

<label>Status</label><br>

<select name="status">

<option value="Active"
<?= ($branch->status=='Active') ? 'selected' : '' ?>>
Active
</option>

<option value="Inactive"
<?= ($branch->status=='Inactive') ? 'selected' : '' ?>>
Inactive
</option>

</select>

<br><br>

<button type="submit">
Update Branch
</button>

</form>