<?php
session_start();
$conn = new mysqli("localhost", "root", "", "farmspot", 3307);

if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if ($user === 'admin' && $pass === 'admin@123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['username'] = 'Admin';
        session_write_close();
        header("Location: adminform1.php");
        exit();
    } else {
        $error = "गलत युजरनेम किंवा पासवर्ड!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | FarmSpot</title>
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #2e7d32; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2e7d32; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; }
        button:hover { background: #1b5e20; }
        .err { color: red; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>FarmSpot Admin</h2>
        <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>