<?php
include 'database.php';

$message = "";

/* =========================
   SAVE SETTINGS
========================= */
if(isset($_POST['save_settings'])){

    foreach($_POST as $key => $value){

        if($key != "save_settings"){

            $key = mysqli_real_escape_string($conn, $key);
            $value = mysqli_real_escape_string($conn, $value);

            mysqli_query($conn,
                "UPDATE settings 
                 SET setting_value='$value'
                 WHERE setting_key='$key'"
            );
        }
    }

    $message = "✅ Settings updated successfully!";
}

/* =========================
   LOAD SETTINGS
========================= */
function getSetting($conn, $key){
    $res = mysqli_query($conn,
        "SELECT setting_value FROM settings WHERE setting_key='$key'"
    );

    $row = mysqli_fetch_assoc($res);
    return $row['setting_value'] ?? '';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            font-family:Arial;
            background:#f1f5f9;
            margin:0;
        }

        .container{
            max-width:700px;
            margin:30px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
        }

        label{
            display:block;
            margin-top:15px;
            font-weight:bold;
        }

        input, select{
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

        .toggle{
            display:flex;
            align-items:center;
            gap:10px;
            margin-top:10px;
        }

        .footer{
            text-align:center;
            margin-top:30px;
            padding:15px;
            font-size:13px;
            color:#64748b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>System Settings</h2>

    <?php if($message != "") echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <label>System Name</label>
        <input type="text" name="system_name"
               value="<?php echo getSetting($conn,'system_name'); ?>">

        <label>Default Reorder Level</label>
        <input type="number" name="default_reorder_level"
               value="<?php echo getSetting($conn,'default_reorder_level'); ?>">

        <label>Default Done By</label>
        <input type="text" name="default_done_by"
               value="<?php echo getSetting($conn,'default_done_by'); ?>">

        <label>Auto Excel Sync</label>
        <select name="auto_excel_sync">
            <option value="1" <?php if(getSetting($conn,'auto_excel_sync')==1) echo "selected"; ?>>ON</option>
            <option value="0" <?php if(getSetting($conn,'auto_excel_sync')==0) echo "selected"; ?>>OFF</option>
        </select>

        <label>Low Stock Alerts</label>
        <select name="low_stock_alert">
            <option value="1" <?php if(getSetting($conn,'low_stock_alert')==1) echo "selected"; ?>>ON</option>
            <option value="0" <?php if(getSetting($conn,'low_stock_alert')==0) echo "selected"; ?>>OFF</option>
        </select>

        <label>Stock History Logging</label>
        <select name="history_logging">
            <option value="1" <?php if(getSetting($conn,'history_logging')==1) echo "selected"; ?>>ON</option>
            <option value="0" <?php if(getSetting($conn,'history_logging')==0) echo "selected"; ?>>OFF</option>
        </select>

        <button type="submit" name="save_settings">Save Settings</button>

    </form>

</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="system-name">Stock Management System</div>
    <div class="version">Version 13.1</div>
    <div>© 2026 All Rights Reserved</div>
    <div>Developed by <span class="developer">Me</span></div>
</footer>

</body>
</html>