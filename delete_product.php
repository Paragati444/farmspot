<?php
// 🔐 Admin Authentication Check
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db_connection.php";

// 🔎 Product ID check
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int) $_GET['id'];

/* ================= DELETE PRODUCT ================= */

// 🔍 (optional) fetch image path to delete image file
$stmt = $conn->prepare("SELECT p_image FROM products WHERE p_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// 🗑 Delete image file (if exists)
if ($product && !empty($product['p_image'])) {
    $imagePath = "../" . $product['p_image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// ❌ Delete product record
$stmt = $conn->prepare("DELETE FROM products WHERE p_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 🔁 Redirect back
header("Location: products.php");
exit();
