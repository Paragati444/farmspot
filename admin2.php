<?php
session_start();

/* ================= SECURITY ================= */
if (!isset($_SESSION['admin_ok'])) {
    header("Location: admin_login.php");
    exit();
}

/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "farmspot", 3307);
if ($conn->connect_error) {
    die("❌ Database connection failed");
}

/* ================= DELETE PRODUCT ================= */
if (isset($_POST['delete_product'])) {
    $product_id = (int)$_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Product deleted successfully'); window.location='admin2.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to delete product');</script>";
    }
    $stmt->close();
}

/* ================= FETCH PRODUCTS ================= */
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products - FarmSpot</title>

<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body{ background:#f4f6f8; display:flex; }

/* Sidebar */
.sidebar{
    width:240px;
    background:#2e7d32;
    min-height:100vh;
    color:white;
    padding:20px;
    position:fixed;
}
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:5px 0;
    background:rgba(255,255,255,0.1);
}

/* Main */
.main{
    margin-left:260px;
    padding:30px;
    width:100%;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:15px;
    border-radius:8px;
    text-align:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
}
.card img{
    width:100%;
    height:150px;
    object-fit:cover;
    border-radius:5px;
}
.delete-btn{
    background:#c62828;
    color:white;
    border:none;
    padding:8px;
    width:100%;
    margin-top:10px;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>FarmSpot Admin</h2>
    <a href="admin1.php">Dashboard</a>
    <a href="adminform1.php">Add Product</a>
    <a href="admin2.php">View Products</a>
    <a href="logout.php" style="background:#c62828;">Logout</a>
</div>

<div class="main">
    <h1>All Products</h1><br>

    <div class="grid">
        <?php if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { ?>
                <div class="card">
                    <img src="<?php echo $row['image_url']; ?>">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>₹<?php echo $row['price']; ?></p>

                    <form method="POST" onsubmit="return confirm('Delete this product?');">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <button name="delete_product" class="delete-btn">Delete</button>
                    </form>
                </div>
        <?php } } else {
            echo "<p>No products found</p>";
        } ?>
    </div>
</div>

</body>
</html>
