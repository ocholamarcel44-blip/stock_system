<?php
include 'database.php';

$message = "";

/* =========================
   CREATE STOCK SESSION
========================= */
if(isset($_POST['start_session'])){

    $session_name = mysqli_real_escape_string($conn, $_POST['session_name']);
    $taken_by     = mysqli_real_escape_string($conn, $_POST['taken_by']);
    $remarks      = mysqli_real_escape_string($conn, $_POST['remarks']);

    $sql = "INSERT INTO stock_taking_sessions
            (session_name, taken_by, remarks, status, is_deleted)
            VALUES
            ('$session_name','$taken_by','$remarks','Open',0)";

    if(mysqli_query($conn, $sql)){

        $session_id = mysqli_insert_id($conn);

        if(!$session_id){
            die("ERROR: Failed to generate session ID.");
        }

        // audit log (optional but recommended)
        mysqli_query($conn,
        "INSERT INTO stock_audit_log(session_id, action, performed_by, remarks)
         VALUES ($session_id, 'CREATE', '$taken_by', 'Session created')");

        header("Location: stock_taking.php");
        exit();

    } else {
        die("DB ERROR: " . mysqli_error($conn));
    }
}

/* =========================
   SOFT DELETE SESSION
========================= */
if(isset($_GET['delete'])){

    $id = (int) $_GET['delete'];
    $user = "System User";

    mysqli_query($conn,
    "UPDATE stock_taking_sessions 
     SET is_deleted=1, deleted_at=NOW(), status='Deleted'
     WHERE id=$id");

    mysqli_query($conn,
    "INSERT INTO stock_audit_log(session_id, action, performed_by, remarks)
     VALUES ($id, 'DELETE', '$user', 'Moved to recycle bin')");

    header("Location: stock_taking.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Taking</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    margin:20px;
}

.container{
    max-width:900px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2,h3{text-align:center;}

input,textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
}

.btn{
    background:#28a745;
    color:white;
    padding:10px;
    border:none;
    margin-top:10px;
    cursor:pointer;
    border-radius:5px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
}

th{
    background:#007bff;
    color:white;
}

.delete{
    color:red;
    font-weight:bold;
    text-decoration:none;
}

.recycle-btn{
    float:right;
    background:#dc3545;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.status{
    padding:5px 10px;
    border-radius:5px;
    color:white;
    font-weight:bold;
}

.open{background:orange;}
.completed{background:green;}
.deleted{background:red;}

</style>
</head>

<body>

<div class="container">

    <h2>Stock Taking Sessions</h2>

    <!-- RECYCLE BIN LINK -->
    <a href="recycle_bin.php" class="recycle-btn">Recycle Bin</a>

    <?php if($message!=""){ echo "<p style='color:red;'>$message</p>"; } ?>

    <!-- CREATE SESSION -->
    <form method="POST">

        <label>Session Name</label>
        <input type="text" name="session_name" required>

        <label>Taken By</label>
        <input type="text" name="taken_by" required>

        <label>Remarks</label>
        <textarea name="remarks"></textarea>

        <button type="submit" name="start_session" class="btn">
            Start Session
        </button>

    </form>

    <!-- ACTIVE SESSIONS -->
    <h3>Active Sessions</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Session Name</th>
            <th>Taken By</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        $sessions = mysqli_query($conn,
        "SELECT * FROM stock_taking_sessions
         WHERE is_deleted=0
         ORDER BY id DESC");

        while($row = mysqli_fetch_assoc($sessions)){
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['session_name']); ?></td>
            <td><?php echo htmlspecialchars($row['taken_by']); ?></td>
            <td>
                <span class="status <?php echo strtolower($row['status']); ?>">
                    <?php echo $row['status']; ?>
                </span>
            </td>
            <td>
                <a class="delete"
                   href="?delete=<?php echo $row['id']; ?>"
                   onclick="return confirm('Move this session to recycle bin?')">
                   Delete
                </a>

                <a href="stock_taking_entry.php?session_id=<?php echo $row['id']; ?>">
                   Open
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>