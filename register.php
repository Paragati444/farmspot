<?php
session_start();

/* ================= 1. DATABASE CONNECTION (Port 3307) ================= */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "farmspot";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$error = "";

/* ================= 2. REGISTRATION LOGIC ================= */
if (isset($_POST['register'])) {

    // Get data from form
    $name     = trim($_POST['name']);
    $dob      = $_POST['dob'];
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password']; // This will be "123456"
    $gender   = $_POST['gender'];

    // Check if passwords match
    if ($password !== $_POST['confirm_password']) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists in 'users' table
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            /* INSERTING PLAIN TEXT PASSWORD
               Database columns: id, name, dob, email, phone, password, gender, role, created_at
            */
            $stmt = $conn->prepare(
                "INSERT INTO users (name, dob, email, phone, password, gender, role) 
                 VALUES (?, ?, ?, ?, ?, ?, 'user')"
            );
            
            // Note: We are passing $password directly, not a hash.
            $stmt->bind_param("ssssss", $name, $dob, $email, $phone, $password, $gender);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Registration Successful! Password saved as plain text.');
                        window.location.href='login.php';
                      </script>";
                exit;
            } else {
                $error = "Database Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmSpot | Register</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .reg-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { color: #2ecc71; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        input[type="text"], input[type="email"], input[type="password"], input[type="date"], input[type="number"] {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px;
        }
        .gender-group { margin: 10px 0; font-size: 14px; }
        .btn { width: 100%; padding: 12px; background: #2ecc71; border: none; color: white; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        .error { color: #d93025; background: #f8d7da; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .login-link { text-align: center; margin-top: 15px; font-size: 14px; }
        .login-link a { color: #2ecc71; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="reg-card">
    <h2>Create Account</h2>
    
    <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter Full Name" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@mail.com" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="number" name="phone" placeholder="Enter Phone Number" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="e.g. 123456" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Repeat Password" required>
        </div>

        <div class="gender-group">
            <label>Gender: </label>
            <input type="radio" name="gender" value="male" required> Male
            <input type="radio" name="gender" value="female"> Female
        </div>

        <button type="submit" name="register" class="btn">Register Now</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>