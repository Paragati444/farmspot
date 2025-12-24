<?php
session_start();
include("header.php");  // Header include

// 1. Path Correct Kela: File 'includes' folder madhe aahe
include("includes/db_connection.php"); 

$success = "";
$error = "";

// Feedback form handling
if (isset($_POST['submit'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);
    $date    = date('Y-m-d');

    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required!";
    } else {
        // SQL query tayar aahe
        $stmt = $conn->prepare(
            "INSERT INTO feedback (name, email, message, date_submitted) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $message, $date);

        if ($stmt->execute()) {
            $success = "Thank you! Your feedback has been submitted.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>FarmSpot | Feedback</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f7f5;
        }
        .feedback-box{
            width:420px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,0.15);
        }
        h2{
            text-align:center;
            color:#2e7d32;
        }
        label{
            font-weight:bold;
            margin-top:15px;
            display:block;
        }
        input, textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            border-radius:5px;
            border:1px solid #ccc;
        }
        textarea{
            resize:none;
            height:120px;
        }
        button{
            margin-top:20px;
            width:100%;
            padding:12px;
            border:none;
            border-radius:5px;
            background:#2e7d32;
            color:white;
            font-size:16px;
            cursor:pointer;
        }
        button:hover{
            background:#1b5e20;
        }
        .success{
            background:#e8f5e9;
            color:#2e7d32;
            padding:10px;
            margin-bottom:15px;
            border-left:5px solid #2e7d32;
        }
        .error{
            background:#fdecea;
            color:#d32f2f;
            padding:10px;
            margin-bottom:15px;
            border-left:5px solid #d32f2f;
        }
    </style>
</head>
<body>

<div class="feedback-box">
    <h2>🌾 FarmSpot Feedback</h2>

    <?php if($success){ ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if($error){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Message</label>
        <textarea name="message" required></textarea>

        <button type="submit" name="submit">Submit Feedback</button>
    </form>
</div>

<?php
include("footer.php"); // Footer include

// 2. Tumche custom function call kele aahe
if (isset($conn)) {
    close_db_connection($conn); 
}
?>

</body>
</html>