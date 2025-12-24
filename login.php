<?php
session_start();

/* ===== १. डेटाबेस कनेक्शन (Port 3307) ===== */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "farmspot";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Database Connection Failed");
}

$error = "";

/* ===== २. लॉगिन लॉजिक ===== */
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // १. ADMIN LOGIN (Direct check)
    if ($email === "admin@gmail.com" && $password === "admin123") {
        $_SESSION['admin_ok'] = "YES";
        $_SESSION['username'] = "Admin";
        header("Location: adminform1.php");
        exit;
    }

    // २. USER LOGIN (तुमच्या 'users' टेबलमधील डेटा चेक करणे)
    $stmt = $conn->prepare("SELECT name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        /* महत्त्वाचा बदल: इथे आता आपण साधे मॅचिंग वापरत आहोत 
           कारण डेटाबेसमध्ये पासवर्ड '123456' अशा स्वरूपात आहे.
        */
        if ($password === $row['password']) {
            $_SESSION['username'] = $row['name'];
            header("Location: index.php"); // लॉगिन यशस्वी झाल्यावर इथे जाईल
            exit;
        } else {
            $error = "❌ Invalid Password!";
        }
    } else {
        $error = "❌ No account found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FarmSpot | Login</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #e8f5e9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #2e7d32; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2e7d32; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background: #1b5e20; }
        .error { color: white; background: #ff5252; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .links { text-align: center; margin-top: 20px; font-size: 14px; }
        .links a { color: #2e7d32; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🌱 FarmSpot Login</h2>

    <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login Now</button>
    </form>

    <div class="links">
        <p>New here? <a href="register.php">Create Account</a></p>
    </div>
</div>

</body>
</html>