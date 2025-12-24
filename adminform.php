<?php
session_start();

/* ===== ADMIN SECURITY ===== */
if (!isset($_SESSION['admin_ok']) || $_SESSION['admin_ok'] !== true) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Product Form</title>
    <style>
        body {
            text-align: center;
            padding: 50px;
            font-family: sans-serif;
            background: #fafafa;
        }
        .simple-box {
            display: inline-block;
            background: white;
            padding: 40px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            display: block;
            width: 300px;
            padding: 10px;
            margin: 10px auto;
        }
        .btn {
            background: #4caf50;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
        a {
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="simple-box">
    <h2>Simple Product Entry</h2>

    <form action="adminform1.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="p_name" placeholder="Product Name" required>
        <input type="number" name="p_price" placeholder="Price" required>
        <input type="file" name="p_img" required>
        <button type="submit" class="btn">Submit</button>
    </form>

    <br>
    <a href="admin1.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
