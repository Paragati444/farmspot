<?php
session_start();
require_once('includes/db_connection.php');

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$products = [];
$search_query = '';
$where_clause = '';
$search_param = '';

if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $search_query = trim($_GET['search']);
    $search_param = '%' . $search_query . '%';
    $where_clause = " WHERE name LIKE ? OR category LIKE ?";
}

$sql = "SELECT id, name, price, image_url, category FROM products" . $where_clause . " ORDER BY name ASC";

if ($where_clause) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>FarmSpot | Products</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f8f7;
            font-family: Arial, sans-serif;
        }

        h2 {
            color: #2e7d32;
            font-weight: bold;
        }

        /* ✅ IMAGE SIZE FIX */
        .card-img-top {
            width: 100%;
            height: 220px;
            object-fit: contain;
            background: #fff;
            padding: 10px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-title {
            font-weight: bold;
        }

        .price {
            color: #2e7d32;
            font-size: 18px;
            font-weight: bold;
        }

        .search-box input {
            border-radius: 30px;
            padding: 10px 20px;
        }

        .search-box button {
            border-radius: 30px;
            padding: 10px 25px;
        }
    </style>
</head>

<body>

<div class="container my-5">

    <!-- 🔍 Search -->
    <div class="search-box text-center mb-4">
        <form method="get" class="d-flex justify-content-center">
            <input type="text" name="search" class="form-control w-50"
                   placeholder="Search products..."
                   value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" class="btn btn-success ms-2">Search</button>
        </form>
    </div>

    <h2 class="text-center mb-4">Our Fresh Products</h2>

    <div class="row">
        <?php if (empty($products)) { ?>
            <p class="text-center text-muted">No products found.</p>
        <?php } else { ?>
            <?php foreach ($products as $product) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <img src="<?php echo $product['image_url'] ?: 'images/placeholder.jpg'; ?>"
                             class="card-img-top">

                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="text-muted"><?php echo htmlspecialchars($product['category']); ?></p>
                            <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>

                            <form action="add_to_cart.php" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1"
                                       class="form-control mb-2 text-center">
                                <button type="submit" class="btn btn-danger w-100">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
