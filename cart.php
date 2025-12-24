<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
include 'header.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>

<style>
.container{
    width:80%;
    margin:auto;
    position:relative;
    z-index:9999;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
th{
    background:#4CAF50;
    color:white;
}
img{
    width:70px;
    height:70px;
    object-fit:cover;
}
button{
    padding:6px 14px;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
}
.update{background:#0275d8;}
.remove{background:#d9534f;}
.checkout{
    background:#5cb85c;
    padding:12px 25px;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="container">
<h2>Your Shopping Cart</h2>

<?php if(empty($cart)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>

<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php foreach($cart as $id=>$item): 
$line = $item['price']*$item['quantity'];
$total += $line;
?>
<tr>
<td><img src="<?php echo $item['image']; ?>"></td>
<td><?php echo htmlspecialchars($item['name']); ?></td>
<td>₹<?php echo $item['price']; ?></td>

<td>
<form action="update_cart.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
    <br><br>
    <button type="submit" class="update">Update</button>
</form>
</td>

<td>₹<?php echo $line; ?></td>

<td>
<form action="remove_from_cart.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <button type="submit" class="remove">Remove</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>

<h3 style="text-align:right;">Grand Total: ₹<?php echo $total; ?></h3>

<div style="text-align:right;">
<a href="checkout.php" class="checkout">Proceed to Checkout</a>
</div>

<?php endif; ?>
</div>

</body>
</html>
