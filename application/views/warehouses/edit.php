<h2>Edit Warehouse</h2>

<form method="post" action="<?= site_url('warehouses/edit/'.$warehouse->warehouse_id) ?>">

<label>Warehouse Name</label><br>
<input type="text"
name="warehouse_name"
value="<?= $warehouse->warehouse_name ?>"
required>

<br><br>

<label>Warehouse Code</label><br>
<input type="text"
name="warehouse_code"
value="<?= $warehouse->warehouse_code ?>"
required>

<br><br>

<label>Location</label><br>
<textarea name="location"><?= $warehouse->location ?></textarea>

<br><br>

<label>Contact Person</label><br>
<input type="text"
name="contact_person"
value="<?= $warehouse->contact_person ?>">

<br><br>

<label>Contact Number</label><br>
<input type="text"
name="contact_number"
value="<?= $warehouse->contact_number ?>">

<br><br>

<label>Status</label><br>

<select name="status">

<option value="Active"
<?= ($warehouse->status=='Active') ? 'selected' : '' ?>>
Active
</option>

<option value="Inactive"
<?= ($warehouse->status=='Inactive') ? 'selected' : '' ?>>
Inactive
</option>

</select>

<br><br>

<button type="submit">
Update Warehouse
</button>

</form>