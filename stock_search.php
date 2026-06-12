<?php
require_once __DIR__ . '/database.php';

$search = "";
$result = null;

if(isset($_GET['q'])){
    $search = mysqli_real_escape_string($conn, $_GET['q']);

    $result = mysqli_query($conn,"
        SELECT * FROM stock_items
        WHERE item_name LIKE '%$search%'
        OR item_code LIKE '%$search%'
        ORDER BY id DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Stock Search</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;padding:10px;}
.container{max-width:600px;margin:auto;background:white;padding:15px;border-radius:10px;}
input{width:100%;padding:12px;border-radius:8px;border:1px solid #ccc;}
button{width:100%;padding:12px;margin-top:8px;background:#111827;color:white;border:none;border-radius:8px;}
.item{padding:10px;border-bottom:1px solid #ddd;}
.barcode img{margin-top:5px;}
</style>

</head>
<body>

<div class="container">

<h3>🔍 Search Stock</h3>

<form method="GET">
<input type="text" name="q" placeholder="Enter item name or code">
<button>Search</button>
</form>

<?php if($result){ ?>

<hr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="item">

<b><?php echo $row['item_name']; ?></b><br>
Code: <?php echo $row['item_code']; ?><br>
Price: <?php echo $row['unit_price']; ?><br>

<div class="barcode">
<img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo $row['item_code']; ?>&code=Code128">
</div>

</div>

<?php } ?>

<?php } ?>

</div>

</body>
</html>