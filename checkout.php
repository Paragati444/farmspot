<?php
session_start();
// कार्टमध्ये आयटम्स आहेत का ते तपासा
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += ($item['quantity'] * $item['price']);
    }
} else {
    echo "<div style='text-align:center; padding:50px;'><h2>तुमची कार्ट रिकामी आहे!</h2><a href='index.php'>खरेदी सुरू करा</a></div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | FarmSpot</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .box { max-width: 450px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .pay-btn { width: 100%; padding: 15px; background: #2e7d32; color: white; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; font-weight: bold; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<div class="box">
    <h2>Checkout Details</h2>
    <p>Total Amount: <strong>₹<?php echo $total; ?></strong></p>
    <form id="shippingForm">
        <input type="text" id="cust_name" placeholder="Full Name" required>
        <input type="email" id="cust_email" placeholder="Email Address" required>
        <input type="text" id="cust_phone" placeholder="Mobile Number" required>
        <textarea id="cust_address" placeholder="Shipping Address" rows="3" required></textarea>
        <button type="button" class="pay-btn" id="razorpayBtn">PROCEED TO PAYMENT</button>
    </form>
</div>

<script>
    $('#razorpayBtn').on('click', function() {
        var name = $('#cust_name').val();
        var email = $('#cust_email').val();
        var phone = $('#cust_phone').val();
        var totalAmount = <?php echo $total; ?>;

        if (name == "" || email == "" || phone == "") {
            alert("Please fill all details!");
            return false;
        }

        var options = {
            "key": "rzp_test_YOUR_ACTUAL_KEY", // इथे तुमची 'rzp_test' वाली Key टाका
            "amount": totalAmount * 100, 
            "currency": "INR",
            "name": "FarmSpot",
            "description": "Order Payment",
            "handler": function (response) {
                // पेमेंट यशस्वी झाल्यावर Ajax द्वारे डेटाबेसमध्ये पाठवा
                $.ajax({
                    url: 'payment_process.php',
                    type: 'POST',
                    data: {
                        razorpay_payment_id: response.razorpay_payment_id,
                        name: name,
                        email: email,
                        amt: totalAmount
                    },
                    success: function(res) {
                        window.location.href = "payment-success.php";
                    },
                    error: function() {
                        alert("Database Error! Connection Failed.");
                    }
                });
            },
            "prefill": { "name": name, "email": email, "contact": phone },
            "theme": { "color": "#2e7d32" }
        };

        var rzp1 = new Razorpay(options);
        rzp1.open();
    });
</script>
</body>
</html>