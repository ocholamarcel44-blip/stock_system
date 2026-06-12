
<?php
include 'database.php';
require_once 'settings_helper.php';

/* =========================
   HISTORY SETTINGS CHECK
========================= */
$history_on = getSetting($conn, 'history_logging');

if($history_on != "1"){
    echo "<h3 style='color:red; text-align:center; margin-top:30px;'>
        History logging is disabled in Settings
    </h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock History</title>
    <?php if($history_on == "1"){ ?>
    <div style="background:green;color:white;padding:10px;margin-bottom:10px;">
        History Logging is ACTIVE ✅
    </div>
<?php } ?>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
            margin:20px;
        }

        h2{
            color:orange;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#007bff;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            border:1px solid #ddd;
        }

        tr:nth-child(even){
            background:#f9f9f9;
        }

        .search-box{
            margin-bottom:15px;
        }

        input{
            padding:8px;
            width:300px;
        }

        /* BADGES */
        .badge{
            padding:4px 8px;
            border-radius:5px;
            color:white;
            font-size:12px;
        }

        .in{ background:green; }
        .out{ background:red; }
        .adj{ background:orange; }

        /* FOOTER */
        .footer{
            margin-top:40px;
            padding:20px;
            text-align:center;
            background:linear-gradient(135deg, #1e293b, #0f172a);
            color:white;
            font-size:14px;
            border-top:4px solid #2563eb;
            box-shadow:0 -2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<h2>Stock Movement History</h2>

<div class="search-box">
    <input type="text" id="search" placeholder="Search item...">
</div>

<table id="historyTable">

<tr>
    <th>ID</th>
    <th>Date</th>
    <th>Item</th>
    <th>Transaction</th>
    <th>Quantity</th>
    <th>Balance After</th>
    <th>Reference No</th>
    <th>Done By</th>
</tr>

<?php
$sql = mysqli_query($conn,"
SELECT *
FROM stock_history
ORDER BY transaction_date DESC
");

while($row = mysqli_fetch_assoc($sql))
{
    $class = "";

    if($row['transaction_type'] == "Stock In"){
        $class = "badge in";
    }

    if($row['transaction_type'] == "Stock Out"){
        $class = "badge out";
    }

    if($row['transaction_type'] == "Adjustment"){
        $class = "badge adj";
    }

    echo "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['transaction_date']}</td>
        <td>{$row['item_name']}</td>
        <td><span class='$class'>{$row['transaction_type']}</span></td>
        <td>{$row['quantity']}</td>
        <td>{$row['balance_after']}</td>
        <td>{$row['reference_no']}</td>
        <td>{$row['done_by']}</td>
    </tr>";
}
?>

</table>

<script>
document.getElementById('search').addEventListener('keyup', function(){

    let filter = this.value.toUpperCase();
    let table = document.getElementById('historyTable');
    let tr = table.getElementsByTagName('tr');

    for(let i = 1; i < tr.length; i++){

        let td = tr[i].getElementsByTagName('td')[2];

        if(td){
            let txtValue = td.textContent || td.innerText;

            if(txtValue.toUpperCase().indexOf(filter) > -1){
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
});
</script>

</body>

</html>