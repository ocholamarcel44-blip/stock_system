<?php
include 'database.php';
include 'settings_helper.php';

$message = "";

/* =========================
   FETCH ALL ITEMS FOR DROPDOWN
========================= */
$items = mysqli_query($conn, "SELECT * FROM stock_items ORDER BY item_name ASC");


/* =========================
   UPDATE STOCK PROCESS
========================= */
if(isset($_POST['update_stock'])){

    $item_code = $_POST['item_code'];
    $qty_change = intval($_POST['quantity']);
    $transaction_type = $_POST['transaction_type'];
    $new_price = $_POST['unit_price'];
    $done_by = mysqli_real_escape_string($conn, $_POST['done_by']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    // Get current item
    $getItem = mysqli_query($conn, "SELECT * FROM stock_items WHERE item_code='$item_code'");
    $item = mysqli_fetch_assoc($getItem);

    $item_name = $item['item_name'];
    $current_qty = $item['quantity'];

    // STOCK IN / OUT LOGIC
    if($transaction_type == "Stock In"){
        $new_qty = $current_qty + $qty_change;
    } else {
        $new_qty = $current_qty - $qty_change;
        if($new_qty < 0){
            $new_qty = 0;
        }
    }

    // Update stock_items
    $update_sql = "UPDATE stock_items 
                   SET quantity='$new_qty'";

    if(!empty($new_price)){
        $update_sql .= ", unit_price='$new_price'";
    }

    $update_sql .= " WHERE item_code='$item_code'";

    mysqli_query($conn, $update_sql);

    // Reference number
    $ref_no = "STK-" . date("YmdHis");

    // Insert into history
    mysqli_query($conn,
        "INSERT INTO stock_history
        (item_name, transaction_type, quantity, balance_after, reference_no, done_by)
        VALUES
        ('$item_name', '$transaction_type', '$qty_change', '$new_qty', '$ref_no', '$done_by')"
    );

    $message = "✅ Stock updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Update</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            font-family: Arial;
            background:#f1f5f9;
            margin:0;
        }

        .container{
            max-width:600px;
            margin:30px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#1e293b;
        }

        label{
            font-weight:bold;
            display:block;
            margin-top:10px;
        }

        select, input{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:5px;
            font-size:16px;
        }

        button:hover{
            background:#1d4ed8;
        }

        .msg{
            text-align:center;
            color:green;
            font-weight:bold;
        }

        .footer{
            text-align:center;
            margin-top:30px;
            padding:15px;
            font-size:13px;
            color:#64748b;
        }

        @media screen and (max-width:768px){
            .container{
                margin:10px;
                padding:15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Update Stock</h2>

    <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <label>Select Item</label>
        <select name="item_code" required>
            <option value="">-- Select Item --</option>
            <?php while($row = mysqli_fetch_assoc($items)){ ?>
                <option value="<?php echo $row['item_code']; ?>">
                    <?php echo $row['item_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Transaction Type</label>
        <select name="transaction_type" required>
            <option value="Stock In">Stock In (+)</option>
            <option value="Stock Out">Stock Out (-)</option>
        </select>

        <label>Quantity</label>
        <input type="number" name="quantity" required>

        <label>New Price (Optional)</label>
        <input type="number" step="0.01" name="unit_price">

        <label>Done By</label>
        <input type="text" name="done_by" required>

        <label>Remarks (Optional)</label>
        <input type="text" name="remarks">

        <button type="submit" name="update_stock">Update Stock</button>
    </form>

</div>

<footer class="footer">
    <div class="system-name">
        Stock Management System
    </div>

    <div class="version">
        Version 13.0
    </div>

    <div>
        © 2026 All Rights Reserved
    </div>

    <div>
        Developed by
        <span class="developer">Me</span>
    </div>
</footer>


</body>
</html>