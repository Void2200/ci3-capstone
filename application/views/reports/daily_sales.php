<h2>Daily Sales Report</h2>

<table border="1" width="100%">

<tr>
    <th>Invoice</th>
    <th>Total</th>
    <th>Payment</th>
    <th>Change</th>
    <th>Date</th>
</tr>

<?php foreach($sales as $row): ?>

<tr>
<td><?= $row->invoice_no ?></td>
<td><?= number_format($row->total_amount,2) ?></td>
<td><?= number_format($row->payment_amount,2) ?></td>
<td><?= number_format($row->change_amount,2) ?></td>
<td><?= $row->transaction_date ?></td>
</tr>

<?php endforeach; ?>

</table>