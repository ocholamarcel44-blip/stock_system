<?php
require_once __DIR__ . '/database.php';

$message = "";
$hideForm = false;

/* ===============================
   GENERATE UNIQUE 6-DIGIT CODE
================================ */
function generateUniqueCode($conn){

    do {
        $code = rand(100000, 999999);

        $check = mysqli_query(
            $conn,
            "SELECT id FROM stock_items WHERE item_code='$code'"
        );

    } while(mysqli_num_rows($check) > 0);

    return $code;
}

$item_code = generateUniqueCode($conn);

/* ===============================
   SAVE STOCK
================================ */
if (isset($_POST['save'])) {

    $item_code  = mysqli_real_escape_string($conn, $_POST['item_code']);
    $item_name  = mysqli_real_escape_string($conn, $_POST['item_name']);
    $category   = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity   = intval($_POST['quantity']);
    $unit_price = floatval($_POST['unit_price']);
    $supplier   = mysqli_real_escape_string($conn, $_POST['supplier']);
    $entry_date = $_POST['entry_date'];

    /* STRICT DUPLICATE CHECK */
    $checkCode = mysqli_query($conn,
        "SELECT id FROM stock_items WHERE item_code='$item_code'"
    );

    $checkItem = mysqli_query($conn,
        "SELECT id FROM stock_items
         WHERE item_name='$item_name'
         AND category='$category'"
    );

    if(mysqli_num_rows($checkCode) > 0){

        $message = "❌ Duplicate item code detected! System blocked entry.";

    } elseif(mysqli_num_rows($checkItem) > 0){

        $message = "⚠ This item already exists in this category. No re-entry allowed.";

    } else {

        $sql = "INSERT INTO stock_items
        (item_code, item_name, category, quantity, unit_price, supplier, entry_date)
        VALUES
        ('$item_code','$item_name','$category','$quantity','$unit_price','$supplier','$entry_date')";

        if(mysqli_query($conn, $sql)){

            mysqli_query($conn,"
                INSERT INTO stock_history
                (item_name, transaction_type, quantity, balance_after, reference_no, done_by)
                VALUES
                ('$item_name','STOCK ENTRY','$quantity','$quantity','$item_code','Admin')
            ");

            $message = "✅ Stock saved successfully!";
            $hideForm = true;

        } else {
            $message = "❌ Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Smart Stock System</title>
<link rel="stylesheet" href="smart.css">

<style>

body{
    font-family: Arial;
    margin: 0;
    background: #f4f6f9;
    padding: 10px;
}

/* CONTAINER */
.container{
    max-width: 600px;
    margin: auto;
    background: white;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* INPUTS */
input, select{
    width: 100%;
    padding: 12px;
    margin: 6px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}

/* BUTTON */
button{
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    font-size: 16px;
}

/* MESSAGE */
.msg{
    background: #d1fae5;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 10px;
}

/* FLOAT BUTTON */
.fab{
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #2563eb;
    color: white;
    font-size: 30px;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* MOBILE */
@media(max-width:600px){
    .container{
        margin: 5px;
    }
}

</style>

</head>

<body>

<div class="container">

<h3>📦 Stock Entry System</h3>

<?php if($message){ ?>
    <div class="msg"><?php echo $message; ?></div>
<?php } ?>

<!-- FLOAT BUTTON -->
<button class="fab" onclick="toggleForm()">+</button>

<!-- FORM -->
<form method="POST" id="form"
<?php if($hideForm) echo 'style="display:none;"'; ?>>

    <input type="text"
           name="item_code"
           value="<?php echo $item_code; ?>"
           readonly
           style="background:#f3f4f6;font-weight:bold;">

    <input type="text" name="item_name" placeholder="Item Name" required>

    <select name="category" required>
        <option value="">Select Category</option>
        <option>Stationery</option>
        <option>Electronics</option>
        <option>Furniture</option>
        <option>Consumables</option>
        <option>Agrovets</option>
        <option>Pharmacy</option>
        <option>Others</option>
        
    </select>

    <input type="number" name="quantity" placeholder="Quantity" required>

    <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required>

    <input type="text" name="supplier" placeholder="Supplier">

    <input type="date" name="entry_date" value="<?php echo date('Y-m-d'); ?>">

    <button type="submit" name="save">💾 Save Stock</button>

</form>

</div>

<script>
function toggleForm(){
    let f = document.getElementById("form");
    f.style.display = (f.style.display === "none") ? "block" : "none";
}
</script>

</body>
<style>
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

<footer class="footer">
    <div class="system-name">
        Stock Management System
    </div>

    <div class="version">
        Version 1.0
    </div>

    <div>
        © 2026 All Rights Reserved
    </div>

    <div>
        Developed by
        <span class="developer">Marcel Ochola</span>
    </div>
</footer>
</html>