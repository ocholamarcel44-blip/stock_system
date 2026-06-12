<?php
include 'database.php';

$message = "";

/* =========================
   RESTORE DELETED SESSION
========================= */
if(isset($_GET['restore'])){

    $id = (int) $_GET['restore'];
    $user = "System User"; // replace with login user later

    mysqli_query($conn,
    "UPDATE stock_taking_sessions 
     SET is_deleted=0, deleted_at=NULL, status='Open'
     WHERE id=$id");

    mysqli_query($conn,
    "INSERT INTO stock_audit_log(session_id, action, performed_by, remarks)
     VALUES ($id, 'RESTORE', '$user', 'Restored from recycle bin')");

    header("Location: recycle_bin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recycle Bin</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:20px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#dc3545;
            color:white;
        }

        .restore{
            color:green;
            font-weight:bold;
            text-decoration:none;
        }

        .badge{
            color:red;
            font-weight:bold;
        }

        .back{
            display:inline-block;
            margin-bottom:10px;
            text-decoration:none;
            color:#007bff;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Recycle Bin (Deleted Stock Sessions)</h2>

    <a class="back" href="stock_taking.php">← Back to Active Sessions</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Session Name</th>
            <th>Taken By</th>
            <th>Deleted At</th>
            <th>Action</th>
        </tr>

        <?php
        $deleted = mysqli_query($conn,
        "SELECT * FROM stock_taking_sessions
         WHERE is_deleted=1
         ORDER BY deleted_at DESC");

        while($row = mysqli_fetch_assoc($deleted)){
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['session_name']; ?></td>
            <td><?php echo $row['taken_by']; ?></td>
            <td><span class="badge"><?php echo $row['deleted_at']; ?></span></td>

            <td>
                <a class="restore"
                   href="?restore=<?php echo $row['id']; ?>">
                   Restore
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>