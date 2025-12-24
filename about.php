<?php
// about.php - About Us Page for FarmSpot
session_start(); // session चालू करणे
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; // cart count

include 'header.php'; // header include (navigation + login/cart)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - FarmSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family: 'Poppins', sans-serif; background:#f2f2f2; color:#333; }
        h3,h4 { margin:0; }
        a { text-decoration:none; }
        .container { max-width:1200px; margin:0 auto; padding:0 20px; }
        /* Header already in header.php */
        
        /* About Section */
        .about-section { padding:80px 0; background:#fff; }
        .section-title { text-align:center; color:#38761d; margin-bottom:50px; font-weight:700; font-size:2em; }
        .about-content { display:flex; flex-wrap:wrap; gap:40px; align-items:center; background:#f9f9f9; padding:30px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
        .about-text { flex:2; font-size:1.1em; color:#555; }
        .about-image { flex:1; max-width:450px; }
        .about-image img { width:100%; height:300px; border-radius:8px; object-fit:cover; box-shadow:0 4px 12px rgba(0,0,0,0.08); }

        /* Mission/Vision Cards */
        .mission-vision-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(350px,1fr)); gap:30px; margin-top:40px; text-align:center; }
        .vision-card, .mission-card { background:white; padding:40px; border-bottom:5px solid #38761d; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08); transition: transform 0.3s; }
        .vision-card:hover, .mission-card:hover { transform:translateY(-5px); }
        .vision-card h4, .mission-card h4 { color:#38761d; margin-bottom:15px; font-weight:700; font-size:1.5em; }

        /* Team Section */
        .team-grid { display:flex; flex-wrap:wrap; justify-content:center; gap:30px; text-align:center; margin-top:40px; }
        .team-card { background:white; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08); width:250px; }
        .team-card .icon { font-size:3em; display:block; margin-bottom:10px; color:#38761d; }
        .team-card h4 { margin:5px 0; color:#333; }
        .team-card p { color:#999; font-size:0.9em; }

        /* Responsive */
        @media(max-width:768px){
            .about-content { flex-direction:column; }
            .about-image { max-width:100%; order:-1; }
        }
    </style>
</head>
<body>

    <main>
        <section class="about-section">
            <div class="container">
                <h3 class="section-title">Rooted in Quality, Grown with Care.</h3>

                <div class="about-content">
                    <div class="about-text">
                        <p>Welcome to FarmSpot, your trusted source for the freshest, highest-quality produce delivered straight from our farm to your kitchen. We were founded on the simple belief that everyone deserves access to clean, nutritious, and sustainably grown food.</p>
                        <p>Our journey began in 2023 with a small, dedicated team passionate about traditional, organic farming methods. We prioritize soil health, ethical practices, and minimizing our environmental footprint. We cultivate a wide range of seasonal fruits, vegetables, and dairy, ensuring every item meets strict standards of freshness and purity.</p>
                        <p>We believe in transparency—you know exactly where your food comes from. By cutting out unnecessary middlemen, we ensure fair prices for our farmers and unbeatable freshness for you. Thank you for choosing FarmSpot and supporting sustainable agriculture.</p>
                    </div>

                    <div class="about-image">
                        <img src="images/farm image.jfif" alt="FarmSpot Farm View">
                    </div>
                </div>

                <hr style="border-top:1px solid #ddd; margin:40px 0;">

                <div class="mission-vision-grid">
                    <div class="vision-card">
                        <h4>🌱 Our Vision</h4>
                        <p>To be the leading farm-to-consumer platform, setting the benchmark for fresh, organic, and ethically sourced agricultural products, thereby fostering a healthier community and a more sustainable planet.</p>
                    </div>
                    <div class="mission-card">
                        <h4>🎯 Our Mission</h4>
                        <p>To deliver farm-fresh produce directly to urban homes daily, empower local farmers through fair trade, and educate our customers about the benefits of organic and seasonal eating.</p>
                    </div>
                </div>

                <h3 class="section-title" style="margin-top:80px;">Meet Our Dedicated Team</h3>
                <div class="team-grid">
                    <div class="team-card">
                        <span class="icon">🧑‍🌾</span>
                        <h4>Farmer Rohan</h4>
                        <p>Head of Agricultural Operations</p>
                    </div>
                    <div class="team-card">
                        <span class="icon">👩‍💻</span>
                        <h4>Priya Sharma</h4>
                        <p>Logistics & Delivery Head</p>
                    </div>
                    <div class="team-card">
                        <span class="icon">📈</span>
                        <h4>Amit Patel</h4>
                        <p>Customer Experience</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php include 'footer.php'; ?>
</body>
</html>
