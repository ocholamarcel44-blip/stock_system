<?php
include 'database.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Stock_Report.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<table border="1">

<tr>
    <th>#</th>
    <th>Item Code</th>
    <th>Item Name</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Unit Price</th>
    <th>Total Value</th>
    <th>Created At</th>
</tr>

<?php

$sql = mysqli_query($conn,
"SELECT * FROM stock_items ORDER BY id DESC");

$count = 1;

while($row = mysqli_fetch_assoc($sql))
{
    $total = $row['quantity'] * $row['unit_price'];
?>

<tr>
    <td><?php echo $count++; ?></td>
    <td><?php echo $row['item_code']; ?></td>
    <td><?php echo $row['item_name']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td><?php echo $row['unit_price']; ?></td>
    <td><?php echo $total; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>