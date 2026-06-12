<?php
require_once __DIR__ . '/database.php';

$message = "";

/* ADD USER */
if(isset($_POST['save']))
{
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);

    $check = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Username already exists!";
    }
    else
    {
        $sql = "INSERT INTO users
                (full_name, username, password, role)
                VALUES
                ('$full_name','$username','$password','$role')";

        if(mysqli_query($conn,$sql))
        {
            $message = "User created successfully!";
        }
        else
        {
            $message = mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Management</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
            padding:20px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#2563eb;
            color:white;
            padding:10px;
        }

        table td{
            padding:10px;
            border:1px solid #ddd;
        }

        input,select{
            width:100%;
            padding:10px;
            margin-bottom:10px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
            border-radius:5px;
        }

        .msg{
            background:#d1fae5;
            color:#065f46;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
        }

        .delete{
            color:red;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Users Management</h2>

<?php if($message!=""){ ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">

    <label>Full Name</label>
    <input type="text" name="full_name" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Role</label>
    <select name="role" required>
        <option value="">Select Role</option>
        <option value="Admin">Admin</option>
        <option value="Storekeeper">Storekeeper</option>
        <option value="Salesperson">Salesperson</option>
    </select>

    <button type="submit" name="save">
        Save User
    </button>

</form>

<h3>Registered Users</h3>

<table>

<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Username</th>
    <th>Role</th>
    <th>Date Created</th>
</tr>

<?php

$users = mysqli_query($conn,
    "SELECT * FROM users ORDER BY id DESC"
);

while($row = mysqli_fetch_assoc($users))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['role']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php
}
?>

</table>

</div>

</body>
</html>