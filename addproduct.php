<?php
session_start();

// Paths check kara: Jar admin folder madhe asel tar ../ garjeche aahe
require_once "includes/db_connection.php";
// require_once "includes/auth_check.php"; // Garaj asel tarach enable kara

$msg = "";

if (isset($_POST['add'])) {
    // Database nusar column chi nave 'name' ani 'price' aahet
    $name  = trim($_POST['name']);
    $price = trim($_POST['price']);
    $category = "General"; // Tumchya table madhe category column aahe mhanun

    if ($name == "" || $price == "") {
        $msg = "❌ All fields are required";
    } else {
        $imgPath = "images/default.png";

        if (!empty($_FILES['image']['name'])) {
            $imgName = time() . "_" . basename($_FILES['image']['name']);
            $imgPath = "images/" . $imgName;

            // Folder check kara: 'images' folder farmspot madhe asava
            if (!is_dir('images')) {
                mkdir('images', 0777, true);
            }

            move_uploaded_file($_FILES['image']['tmp_name'], $imgPath);
        }

        // Tumchya table nusar: name, category, description, price, image_url
        $stmt = $conn->prepare(
            "INSERT INTO products (name, category, description, price, image_url) VALUES (?, ?, ?, ?, ?)"
        );
        
        $desc = "Fresh farm product"; // Default description
        $stmt->bind_param("sssds", $name, $category, $desc, $price, $imgPath);

        if ($stmt->execute()) {
            $msg = "<span style='color:green;'>✅ Product Added Successfully!</span>";
        } else {
            $msg = "<span style='color:red;'>❌ Database Error: " . $conn->error . "</span>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product | FarmSpot</title>
    <style>
        body{ font-family: 'Segoe UI', Arial; background:#f8f9fa; }
        .container{ width:450px; background:#fff; margin:50px auto; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2e7d32; margin-bottom: 20px; }
        input, button { width:100%; padding:12px; margin-top:15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background:#2e7d32; color:#fff; border:none; cursor:pointer; font-weight: bold; font-size: 16px; }
        button:hover { background:#1b5e20; }
        .msg { text-align:center; font-weight: bold; padding: 10px; }
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #666; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fa-solid fa-plus-circle"></i> Add New Product</h2>

    <?php if($msg!=""){ ?>
        <div class="msg"><?= $msg ?></div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">
        <label>Product Name</label>
        <input type="text" name="name" placeholder="e.g. Fresh Tomato" required>
        
        <label>Price (₹)</label>
        <input type="number" step="0.01" name="price" placeholder="e.g. 50.00" required>
        
        <label>Product Image</label>
        <input type="file" name="image" accept="image/*">
        
        <button type="submit" name="add">Save Product</button>
    </form>

    <a href="admin.php" class="back-link">⬅ Back to Admin Dashboard</a>
</div>

</body>
</html>