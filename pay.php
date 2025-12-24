<?php
// १. session_start() सर्वात आधी असावे
session_start();

// एरर रिपोर्टिंग चालू करा (फक्त प्रॉब्लेम शोधण्यासाठी)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    /* ===== DATABASE CONNECTION ===== */
    // 'localhost' ऐवजी '127.0.0.1' वापरणे अधिक सुरक्षित आहे
    $conn = new mysqli("127.0.0.1", "root", "", "farmspot", 3307);

    /* ===== VALIDATE REQUEST ===== */
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die("Invalid Request - कृपया फॉर्मवरून या.");
    }

    // डेटा चेक
    if (!isset($_POST['amt'], $_POST['name'], $_POST['email'])) {
        die("माहिती अपूर्ण आहे.");
    }

    /* ===== DATA ===== */
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $amt   = (float)$_POST['amt']; 
    $payment_status = "Successful";
    $order_date = date('Y-m-d');

    /* ===== INSERT PAYMENT ===== */
    $stmt = $conn->prepare(
        "INSERT INTO payment (name, amount, payment_status, email, order_date) 
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sdsss", $name, $amt, $payment_status, $email, $order_date);

    if ($stmt->execute()) {
        // यश आले - कार्ट रिकामी करा
        unset($_SESSION['cart']);
        $stmt->close();
        $conn->close();

        // फाईल्स एकाच फोल्डरमध्ये असतील तर फक्त नाव लिहा
        header("Location: payment-success.php");
        exit();
    } else {
        header("Location: payment-failed.php");
        exit();
    }

} catch (Exception $e) {
    // जर काही एरर आला तर तो इथे प्रिंट होईल
    die("Error: " . $e->getMessage());
}
?>