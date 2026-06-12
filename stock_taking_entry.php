<?php
include 'database.php';

/* ---------------------------
   VALIDATE SESSION
---------------------------- */

if (!isset($_GET['session_id'])) {
    die("Invalid Session.");
}

$session_id = intval($_GET['session_id']);

$session_sql = mysqli_query($conn,
    "SELECT * FROM stock_taking_sessions
     WHERE id = '$session_id'");

if (mysqli_num_rows($session_sql) == 0) {
    die("Session not found.");
}

$session = mysqli_fetch_assoc($session_sql);

/* CHECK STATUS */

if (isset($session['status']) && $session['status'] == 'Completed') {
    die("This stock taking session has already been completed.");
}

$message = "";

/* ---------------------------
   SAVE STOCK TAKING
---------------------------- */

if (isset($_POST['save_counts'])) {

    mysqli_query($conn,
        "DELETE FROM stock_taking_details
         WHERE session_id = '$session_id'");

    if (isset($_POST['item_code'])) {

        foreach ($_POST['item_code'] as $key => $item_code) {

            $item_code = mysqli_real_escape_string($conn, $item_code);

            $system_qty = intval($_POST['system_qty'][$key]);
            $physical_qty = intval($_POST['physical_qty'][$key]);

            $variance = $physical_qty - $system_qty;

            if ($variance == 0) {
                $action_type = "MATCH";
            } elseif ($variance < 0) {
                $action_type = "SHORTAGE";
            } else {
                $action_type = "SURPLUS";
            }

            mysqli_query($conn,
                "INSERT INTO stock_taking_details
                (
                    session_id,
                    item_code,
                    system_qty,
                    physical_qty,
                    variance,
                    action_type
                )
                VALUES
                (
                    '$session_id',
                    '$item_code',
                    '$system_qty',
                    '$physical_qty',
                    '$variance',
                    '$action_type'
                )");
        }

        header("Location: stock_taking_report.php?session_id=".$session_id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Taking Entry</title>
<link rel="stylesheet" href="smart.css">

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f6f9;
    margin:20px;
}

.container{
    max-width:1200px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    color:#2c3e50;
}

.session-info{
    background:#eef5ff;
    padding:15px;
    border-radius:5px;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#007bff;
    color:white;
    padding:10px;
}

table td{
    border:1px solid #ddd;
    padding:8px;
}

table tr:nth-child(even){
    background:#f9f9f9;
}

input[type=number]{
    width:100px;
    padding:5px;
}

.btn{
    margin-top:20px;
    padding:12px 20px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.btn:hover{
    background:#218838;
}

</style>

</head>
<body>

<div class="container">

    <h2>Stock Taking Entry</h2>

    <div class="session-info">

        <strong>Session:</strong>
        <?php echo htmlspecialchars($session['session_name']); ?>

        <br><br>

        <strong>Taken By:</strong>
        <?php echo htmlspecialchars($session['taken_by']); ?>

        <br><br>

        <strong>Remarks:</strong>
        <?php echo htmlspecialchars($session['remarks']); ?>

    </div>

    <form method="POST">

        <table>

            <tr>
                <th>Item Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>System Qty</th>
                <th>Physical Qty</th>
            </tr>

            <?php

            $items = mysqli_query($conn,
                "SELECT * FROM stock_items
                 ORDER BY item_name ASC");

            while($item = mysqli_fetch_assoc($items))
            {
            ?>

            <tr>

                <td>
                    <?php echo $item['item_code']; ?>

                    <input
                        type="hidden"
                        name="item_code[]"
                        value="<?php echo $item['item_code']; ?>">
                </td>

                <td>
                    <?php echo $item['item_name']; ?>
                </td>

                <td>
                    <?php echo $item['category']; ?>
                </td>

                <td>
    <input type="hidden"
           name="system_qty[]"
           value="<?php echo $item['quantity']; ?>">

    <span style="color:#999;">Hidden</span>
</td>

                <td>

                    <input
                        type="number"
                        name="physical_qty[]"
                        min="0"
                        value="<?php echo $item['quantity']; ?>"
                        required>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

        <button
            type="submit"
            name="save_counts"
            class="btn">

            Save Stock Count

        </button>

    </form>

</div>

</body>
</html>