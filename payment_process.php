<?php
session_start();

// Port 3307 सह डेटाबेस कनेक्शन
$conn = new mysqli("127.0.0.1", "root", "", "farmspot", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['razorpay_payment_id'])) {
    // डेटा सुरक्षित करणे
    $payment_id = mysqli_real_escape_string($conn, $_POST['razorpay_payment_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $amt = floatval($_POST['amt']);
    $status = "Paid (ID: $payment_id)";
    $date = date('Y-m-d');

    // INSERT क्वेरी
    $sql = "INSERT INTO payment (name, amount, payment_status, email, order_date) 
            VALUES ('$name', '$amt', '$status', '$email', '$date')";

    if ($conn->query($sql) === TRUE) {
        unset($_SESSION['cart']); // पेमेंट झाल्यावर कार्ट रिकामी करा
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>