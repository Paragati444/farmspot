<?php
session_start();

/* ===== ADMIN LOGIN CHECK ===== */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once "database.php";

/* ===== DELETE PRODUCT ===== */
if (isset($_GET['delete_id'])) {
    $pid = intval($_GET['delete_id']);

    $conn->begin_transaction();
    try {
        // delete from cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE product_id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();

        // delete from products
        $stmt = $conn->prepare("DELETE FROM products WHERE p_id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();

        $conn->commit();
        $msg = "✅ Product deleted successfully";
    } catch (Exception $e) {
        $conn->rollback();
        $msg = "❌ Delete failed";
    }
}

/* ===== FETCH PRODUCTS ===== */
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>FarmSpot | Delete Products</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f7f5;
        }
        h2{
            text-align:center;
            color:#2e7d32;
            margin:20px;
        }
        table{
            width:90%;
            margin:auto;
            border-collapse:collapse;
            background:white;
        }
        th,td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{
            background:#2e7d32;
            color:white;
        }
        img{
            width:80px;
            height:70px;
            object-fit:cover;
        }
        .delete-btn{
            background:#d32f2f;
            color:white;
            padding:8px 14px;
            text-decoration:none;
            border-radius:4px;
        }
        .delete-btn:hover{
            background:#b71c1c;
        }
        .msg{
            width:90%;
            margin:20px auto;
            padding:10px;
            background:#e8f5e9;
            color:#2e7d32;
            border-left:5px solid #2e7d32;
        }
        .top-bar{
            width:90%;
            margin:auto;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .logout{
            background:#ff9800;
            color:white;
            padding:8px 14px;
            text-decoration:none;
            border-radius:4px;
        }
    </style>
</head>

<body>

<div class="top-bar">
    <h2>🌾 FarmSpot – Delete Products</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<?php if(isset($msg)){ ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<table>
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price (₹)</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()){ ?>
    <tr>
        <td><?php echo $row['p_id']; ?></td>
        <td><img src="images/<?php echo $row['p_image']; ?>"></td>
        <td><?php echo $row['p_name']; ?></td>
        <td><?php echo $row['p_price']; ?></td>
        <td>
            <a class="delete-btn"
               href="delete1.php?delete_id=<?php echo $row['p_id']; ?>"
               onclick="return confirm('Are you sure want to delete?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
