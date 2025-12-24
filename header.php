<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmSpot</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
    --primary-green: #2e7d32;
    --hover-green: #1b5e20;
}

body {
    margin:0;
    font-family: Arial, sans-serif;
}

/* HEADER */
.main-header {
    background: var(--primary-green);
    color: white;
    padding: 12px 0;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo a {
    color: white;
    font-size: 26px;
    text-decoration: none;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 8px;
}

.main-menu {
    list-style: none;
    display: flex;
    gap: 12px;
    margin: 0;
    padding: 0;
    align-items: center;
}

.main-menu li a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 5px;
    transition: 0.3s;
}

.main-menu li a:hover {
    background: rgba(255,255,255,0.15);
}

.btn-auth {
    background: #ffc107;
    color: #000 !important;
    border-radius: 20px;
    padding: 6px 16px;
    font-weight: bold;
}

.btn-auth:hover {
    background: #e0a800;
}

.cart-link {
    position: relative;
    font-size: 1.2rem;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Navbar responsive */
@media(max-width: 768px){
    .main-menu { flex-direction: column; gap:8px; display: none; }
    .main-menu.show { display: flex; }
    .menu-toggle { display: block; color:white; font-size:26px; cursor:pointer; }
} 
.menu-toggle { display:none; }
</style>

</head>
<body>

<header class="main-header">
<div class="container d-flex justify-content-between align-items-center">

    <!-- LOGO -->
    <div class="logo">
        <a href="index.php"><i class="fa-solid fa-leaf"></i> FarmSpot</a>
    </div>

    <!-- MENU TOGGLE for mobile -->
    <div class="menu-toggle" onclick="toggleMenu()"><i class="fa fa-bars"></i></div>

    <!-- MENU -->
    <nav>
        <ul class="main-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="feedback.php">Feedback</a></li>

            <?php if(isset($_SESSION['username'])): ?>
                <li class="text-white fw-bold">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></li>
                <li><a href="logout.php" class="btn-auth">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-auth">Login</a></li>
                <li><a href="register.php" class="btn-auth">Register</a></li>
            <?php endif; ?>

            <!-- CART -->
            <li>
                <a href="cart.php" class="cart-link">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </nav>

</div>
</header>

<script>
function toggleMenu(){
    document.querySelector('.main-menu').classList.toggle('show');
}
</script>
