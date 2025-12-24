<?php
session_start();
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>पेमेंट अयशस्वी | FarmSpot</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fdf2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            width: 90%;
        }
        .error-icon {
            background-color: #fce4e4;
            color: #d32f2f;
            width: 80px;
            height: 80px;
            line-height: 80px;
            font-size: 50px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: inline-block;
        }
        h2 {
            color: #d32f2f;
            margin-bottom: 10px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-retry {
            background-color: #d32f2f;
            color: white;
        }
        .btn-retry:hover {
            background-color: #b71c1c;
        }
        .btn-home {
            background-color: #eee;
            color: #333;
        }
        .btn-home:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-icon">✘</div>
    <h2>पेमेंट अयशस्वी झाले!</h2>
    <p>क्षमस्व, तुमच्या पेमेंट प्रक्रियेमध्ये काहीतरी तांत्रिक अडचण आली आहे. तुमच्या खात्यातून पैसे कट झाले असल्यास काळजी करू नका, ते लवकरच परत मिळतील.</p>
    
    <div class="btn-group">
        <a href="checkout.php" class="btn btn-retry">पुन्हा प्रयत्न करा</a>
        <a href="index.php" class="btn btn-home">होम पेजवर जा</a>
    </div>
</div>

</body>
</html>