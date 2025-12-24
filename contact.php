<?php
session_start();

// 1. PHP Logic - Handling Form Submission
$message_sent = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Email Sending Logic (Requires SMTP configuration on your server)
        $to = "info@farmspot.com"; 
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $email_body = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";

        if (mail($to, $subject, $email_body, $headers)) {
            $message_sent = true;
        } else {
            $error = "Something went wrong. Please try again later.";
        }
    }
}

// 2. Include Header
include("header.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FarmSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #27ae60;
            --dark-blue: #2c3e50;
            --light-bg: #f4f7f6;
            --white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
        }

        .contact-container {
            padding: 80px 0;
            display: flex;
            justify-content: center;
        }

        .contact-card {
            display: flex;
            flex-wrap: wrap;
            width: 90%;
            max-width: 1100px;
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        /* Left Side - Contact Sidebar */
        .contact-sidebar {
            flex: 1;
            background: var(--dark-blue);
            color: var(--white);
            padding: 50px;
            min-width: 320px;
        }

        .contact-sidebar h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: var(--primary-green);
        }

        .contact-sidebar p {
            line-height: 1.8;
            opacity: 0.8;
            margin-bottom: 40px;
        }

        .info-box {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .info-box .icon {
            font-size: 24px;
            margin-right: 20px;
            background: rgba(255,255,255,0.1);
            padding: 12px;
            border-radius: 12px;
            color: var(--primary-green);
        }

        /* Right Side - Form Section */
        .contact-main {
            flex: 1.5;
            padding: 50px;
            min-width: 320px;
        }

        .contact-main h3 {
            font-size: 24px;
            margin-bottom: 30px;
            color: var(--dark-blue);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #444;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #e1e1e1;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            outline: none;
            box-shadow: 0 0 12px rgba(39, 174, 96, 0.15);
        }

        textarea.form-control {
            resize: none;
        }

        .btn-send {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2);
        }

        .btn-send:hover {
            background: #219150;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(39, 174, 96, 0.3);
        }

        /* Status Messages */
        .status-msg {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
        }

        .success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .error { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-card { flex-direction: column; }
            .contact-sidebar, .contact-main { padding: 30px; }
        }
    </style>
</head>
<body>

<div class="contact-container">
    <div class="contact-card">
        
        <div class="contact-sidebar">
            <h2>Get in Touch</h2>
            <p>Have questions about our products or services? Send us a message and we will respond as soon as possible.</p>
            
            <div class="info-box">
                <div class="icon">📍</div>
                <div>
                    <strong>Our Location</strong><br>
                    FarmSpot HQ, Farm Road, Pune - 411001
                </div>
            </div>

            <div class="info-box">
                <div class="icon">📞</div>
                <div>
                    <strong>Phone Number</strong><br>
                    +91 9876 543210
                </div>
            </div>

            <div class="info-box">
                <div class="icon">✉️</div>
                <div>
                    <strong>Email Address</strong><br>
                    info@farmspot.com
                </div>
            </div>
        </div>

        <div class="contact-main">
            <h3>Send a Message</h3>

            <?php if ($message_sent): ?>
                <div class="status-msg success">
                    Thank you! Your message has been sent successfully.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="status-msg error">
                    Error: <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="What is this about?" required>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="btn-send">Send Message</button>
            </form>
        </div>

    </div>
</div>

<script src="js/scripts.js"></script>

<?php 
// 3. Include Footer
include("footer.php"); 
?>

</body>
</html>