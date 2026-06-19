<h2>Edit Supplier</h2>

<form method="post" action="<?= site_url('suppliers/edit/'.$supplier->supplier_id) ?>">

<label>Supplier Name</label>

<input
type="text"
name="supplier_name"
value="<?= $supplier->supplier_name ?>"
required>

<br><br>

<label>Contact Person</label>

<input
type="text"
name="contact_person"
value="<?= $supplier->contact_person ?>">

<br><br>

<label>Contact Number</label>

<input
type="text"
name="contact_number"
value="<?= $supplier->contact_number ?>">

<br><br>

<label>Email</label>

<input
type="email"
name="email"
value="<?= $supplier->email ?>">

<br><br>

<label>Address</label>

<textarea name="address"><?= $supplier->address ?></textarea>

<br><br>

<label>Status</label>

<select name="status">

<option
value="Active"
<?= ($supplier->status=='Active')?'selected':'' ?>>
Active
</option>

<option
value="Inactive"
<?= ($supplier->status=='Inactive')?'selected':'' ?>>
Inactive
</option>

</select>

<br><br>

<button type="submit">
Update
</button>

</form>