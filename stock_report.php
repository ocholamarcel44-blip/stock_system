<?php
include 'database.php';

$message = "";

/* =========================
   DELETE STOCK ITEM
========================= */
if(isset($_GET['delete'])){

    $item_code = mysqli_real_escape_string($conn, $_GET['delete']);

    $delete = mysqli_query($conn,
        "DELETE FROM stock_items WHERE item_code='$item_code'"
    );

    if($delete){
        $message = "✅ Item deleted successfully!";
    } else {
        $message = "❌ Delete failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <link rel="stylesheet" href="smart.css">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 10px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 15px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
            text-align: right;
        }

        .msg {
            background: #d1fae5;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 10px;
            color: #065f46;
        }

        .delete-btn {
            background: red;
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
        }

        .delete-btn:hover {
            background: darkred;
        }

        @media(max-width:600px){
            th,td{
                font-size:12px;
                padding:6px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>📦 Stock Report</h2>

    <?php if($message != ""){ ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php } ?>

    <table>
        <tr>
            <th>#</th>
            <th>Item Code</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Total Value</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>

        <?php
        $sql = "SELECT * FROM stock_items ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        $grand_total = 0;
        $count = 1;

        while ($row = mysqli_fetch_assoc($result)) {

            $total = $row['quantity'] * $row['unit_price'];
            $grand_total += $total;
        ?>

        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo $row['item_code']; ?></td>
            <td><?php echo $row['item_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo number_format($row['unit_price'], 2); ?></td>
            <td><?php echo number_format($total, 2); ?></td>
            <td><?php echo $row['created_at']; ?></td>

            <!-- DELETE BUTTON -->
            <td>
                <a class="delete-btn"
                   href="stock_report.php?delete=<?php echo $row['item_code']; ?>"
                   onclick="return confirm('⚠ Are you sure you want to delete this item?')">
                   🗑 Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <div class="total">
        Grand Total Stock Value: KES <?php echo number_format($grand_total, 2); ?>
    </div>

</div>
<div style="margin-bottom:15px;">

    <a href="export_stock_excel.php"
       class="btn">
       📥 Download Excel
    </a>

</div>
</body>
</html>