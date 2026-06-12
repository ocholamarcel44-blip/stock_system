<?php
include 'database.php';
include 'settings_helper.php';

/* =========================
   SETTINGS
========================= */
$low_stock_enabled = getSetting($conn, 'low_stock_alert');
$reorder_level = getSetting($conn, 'default_reorder_level');

/* =========================
   CORE STOCK STATS
========================= */

$total_items = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM stock_items")
)['total'];

$total_stock = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(quantity) AS total FROM stock_items")
)['total'];

$total_value = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(quantity * unit_price) AS value FROM stock_items")
)['value'];

/* =========================
   LOW STOCK (SETTINGS CONTROLLED)
========================= */

$low_stock_count = 0;
$low_stock_items = null;

if($low_stock_enabled == "1"){

    $low_stock_count = mysqli_fetch_assoc(
        mysqli_query($conn,
        "SELECT COUNT(*) AS total 
         FROM stock_items 
         WHERE quantity <= $reorder_level")
    )['total'];

    $low_stock_items = mysqli_query($conn,
        "SELECT item_name, quantity, reorder_level
         FROM stock_items
         WHERE quantity <= $reorder_level
         ORDER BY quantity ASC"
    );
}

/* =========================
   STOCK TAKING STATS
========================= */

$open_sessions = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM stock_taking_sessions WHERE status='Open'")
)['total'];

$completed_sessions = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM stock_taking_sessions WHERE status='Completed'")
)['total'];

/* =========================
   VARIANCE SUMMARY
========================= */

$shortage = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM stock_taking_details WHERE variance < 0")
)['total'];

$surplus = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM stock_taking_details WHERE variance > 0")
)['total'];

/* =========================
   RECENT STOCK ITEMS
========================= */

$recent = mysqli_query($conn,
"SELECT item_name, quantity, created_at
 FROM stock_items
 ORDER BY id DESC
 LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Dashboard</title>

<link rel="stylesheet" href="smart.css">

<style>

/* BASE */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:none;
    background-size:cover;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100%;
    background:#111827;
    color:blue;
}

.logo{
    text-align:center;
    padding:20px;
    font-size:22px;
    font-weight:bold;
    border-bottom:1px solid #374151;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
}

.sidebar ul li a:hover{
    background:orange;
}

/* MAIN */
.main{
    margin-left:250px;
    padding:20px;
}

.header{
    background:greenyellow;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.card h3{
    color:indigo;
    margin-bottom:10px;
}

.card h1{
    color:#2563eb;
}

/* TABLE */
.table-section{
    background:white;
    margin-top:30px;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:left;
}

table th{
    background:orange;
    color:white;
}

/* LOW STOCK SECTION */
.low-stock{
    border-left:6px solid #f97316;
}

.low-badge{
    background:red;
    color:white;
    padding:4px 8px;
    border-radius:5px;
    font-size:12px;
}

/* FOOTER */
.footer{
    margin-top:40px;
    padding:20px;
    text-align:center;
    background:linear-gradient(135deg, #1e293b, #0f172a);
    color:white;
    font-size:14px;
    border-top:4px solid #2563eb;
}

.footer .system-name{
    font-size:16px;
    font-weight:bold;
    color:#60a5fa;
}

.footer .developer{
    color:#fbbf24;
    font-weight:bold;
}

.footer .version{
    color:#94a3b8;
    font-size:12px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">STOCK SYSTEM</div>

    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="stock_entry.php">Stock Entry</a></li>
        <li><a href="stock_search.php">Stock Search</a></li>
        <li><a href="stock_update.php">Stock Update</a></li>
        <li><a href="stock_report.php">Stock Report</a></li>
        <li><a href="stock_taking.php">Stock Taking</a></li>
        <li><a href="stock_history.php">Stock History</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="settings.php">Settings</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h2>Stock Management Dashboard</h2>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h3>Total Items</h3>
            <h1><?php echo $total_items; ?></h1>
        </div>

        <div class="card">
            <h3>Total Stock Quantity</h3>
            <h1><?php echo $total_stock; ?></h1>
        </div>

        <div class="card">
            <h3>Total Stock Value</h3>
            <h1>KES <?php echo number_format($total_value,2); ?></h1>
        </div>

        <div class="card">
            <h3>Low Stock Items</h3>
            <h1><?php echo $low_stock_count; ?></h1>
        </div>

        <div class="card">
            <h3>Open Sessions</h3>
            <h1><?php echo $open_sessions; ?></h1>
        </div>

        <div class="card">
            <h3>Completed Sessions</h3>
            <h1><?php echo $completed_sessions; ?></h1>
        </div>

        <div class="card">
            <h3>Stock Issues</h3>
            <h1><?php echo $shortage + $surplus; ?></h1>
        </div>

    </div>

    <!-- LOW STOCK ALERT (CONTROLLED BY SETTINGS) -->
    <?php if($low_stock_enabled == "1"){ ?>

    <div class="table-section low-stock">

        <h3>⚠ Low Stock Alert</h3>
        <br>

        <?php if($low_stock_items && mysqli_num_rows($low_stock_items) > 0){ ?>

        <table>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Reorder Level</th>
                <th>Status</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($low_stock_items)){ ?>

            <tr>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['reorder_level']; ?></td>
                <td><span class="low-badge">LOW</span></td>
            </tr>

            <?php } ?>

        </table>

        <?php } else { ?>

            <p style="color:green; font-weight:bold;">
                ✅ All stock levels are healthy
            </p>

        <?php } ?>

    </div>

    <?php } ?>

    <!-- RECENT STOCK -->
    <div class="table-section">

        <h3>Recent Stock Items</h3>
        <br>

        <table>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Date Added</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($recent)) { ?>
            <tr>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="system-name">Stock Management System</div>
    <div class="version">Version 13.1</div>
    <div>© 2026 All Rights Reserved</div>
    <div>Developed by <span class="developer">Marcel</span></div>
</footer>

</body>
</html>