<?php
include 'database.php';

/* --------------------------
   VALIDATE SESSION
--------------------------- */

if (!isset($_GET['session_id'])) {
    die("Invalid session.");
}

$session_id = intval($_GET['session_id']);

/* Get session */
$session_sql = mysqli_query($conn,
    "SELECT * FROM stock_taking_sessions
     WHERE id='$session_id'");

if (mysqli_num_rows($session_sql) == 0) {
    die("Session not found.");
}

$session = mysqli_fetch_assoc($session_sql);

/* --------------------------
   COMPLETE SESSION
--------------------------- */

if (isset($_POST['complete_session'])) {

    mysqli_query($conn,
        "UPDATE stock_taking_sessions
         SET status='Completed'
         WHERE id='$session_id'");

    header("Location: stock_taking_report.php?session_id=".$session_id);
    exit();
}

/* --------------------------
   GET REPORT DATA
--------------------------- */

$data = mysqli_query($conn,
"SELECT d.*, i.item_name, i.category
 FROM stock_taking_details d
 LEFT JOIN stock_items i
 ON d.item_code = i.item_code
 WHERE d.session_id='$session_id'
 ORDER BY i.item_name ASC");

/* TOTALS */
$total = 0;
$match = 0;
$shortage = 0;
$surplus = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Taking Report</title>
    <link rel="stylesheet" href="smart.css">

    <style>

        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:20px;
        }

        .container{
            max-width:1100px;
            margin:auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
        }

        h2{
            color:#2c3e50;
        }

        .box{
            background:#eef5ff;
            padding:15px;
            border-radius:5px;
            margin-bottom:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#007bff;
            color:white;
            padding:10px;
        }

        td{
            border:1px solid #ddd;
            padding:8px;
        }

        tr:nth-child(even){
            background:#f9f9f9;
        }

        .match{ color:green; font-weight:bold; }
        .shortage{ color:red; font-weight:bold; }
        .surplus{ color:blue; font-weight:bold; }

        .btn{
            margin-top:15px;
            padding:10px 18px;
            border:none;
            background:#28a745;
            color:white;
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

    <h2>Stock Taking Report</h2>

    <!-- SESSION INFO -->
    <div class="box">

        <strong>Session:</strong>
        <?php echo $session['session_name']; ?> <br><br>

        <strong>Taken By:</strong>
        <?php echo $session['taken_by']; ?> <br><br>

        <strong>Remarks:</strong>
        <?php echo $session['remarks']; ?> <br><br>

        <strong>Status:</strong>
        <?php echo $session['status']; ?>

    </div>

    <!-- TABLE -->
    <table>

        <tr>
            <th>Item Code</th>
            <th>Item Name</th>
            <th>System Qty</th>
            <th>Physical Qty</th>
            <th>Variance</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)) {

            $total++;

            if($row['variance'] == 0){
                $match++;
            }
            elseif($row['variance'] < 0){
                $shortage++;
            }
            else{
                $surplus++;
            }
        ?>

        <tr>

            <td><?php echo $row['item_code']; ?></td>

            <td><?php echo $row['item_name']; ?></td>

            <td><?php echo $row['system_qty']; ?></td>

            <td><?php echo $row['physical_qty']; ?></td>

            <td><?php echo $row['variance']; ?></td>

            <td>

                <?php
                if($row['action_type'] == "MATCH"){
                    echo "<span class='match'>MATCH</span>";
                }
                elseif($row['action_type'] == "SHORTAGE"){
                    echo "<span class='shortage'>SHORTAGE</span>";
                }
                else{
                    echo "<span class='surplus'>SURPLUS</span>";
                }
                ?>

            </td>

        </tr>

        <?php } ?>

    </table>

    <!-- SUMMARY -->
    <div class="box" style="margin-top:20px;">

        <strong>Total Items:</strong> <?php echo $total; ?> <br>
        <strong>Matched:</strong> <?php echo $match; ?> <br>
        <strong>Shortages:</strong> <?php echo $shortage; ?> <br>
        <strong>Surpluses:</strong> <?php echo $surplus; ?> <br>

    </div>

    <!-- COMPLETE BUTTON -->
    <?php if($session['status'] != 'Completed'){ ?>

        <form method="POST">

            <button type="submit"
                    name="complete_session"
                    class="btn">

                Complete Stock Taking

            </button>

        </form>

    <?php } ?>

</div>

</body>
</html>