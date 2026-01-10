<?php
// We don't need a session for a static page, but if you add dynamic content, start it
// session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Smart Waste Management</title>
    <link rel="stylesheet" href="headerfooter.css">
    <link rel="stylesheet" href="aboutus.css">
</head>
<body>

    <?php include_once "header.php"; ?>

    <div id="mainbox">
        <div class="hero-section">
            <h1>About Our Mission</h1>
            <p>We are dedicated to building cleaner, greener, and smarter cities.</p>
        </div>

        <div class="content-container">
            <section class="about-section">
                <h2>Who We Are</h2>
                <p>
                    We are a technology-driven company passionate about solving real-world problems. We believe that waste management is one of the most critical challenges facing modern cities. Our goal is to make waste collection more efficient, transparent, and user-friendly for everyone involved—from the residents to the collection crews and the administrators who manage it all.
                </p>
                
            </section>

            <section class="mission-section">
                <h2>What We Do</h2>
                <p>
                    Our platform provides an integrated solution to connect all parts of the waste management ecosystem:
                </p>
                <ul>
                    <li><strong>For Residents:</strong> We provide real-time tracking of garbage vans, a map of public dustbins, a simple way to file complains, and a marketplace to sell recyclable scrap.</li>
                    <li><strong>For Drivers:</strong> We empower drivers with a mobile dashboard to update dustbin statuses, see assigned scrap orders, and broadcast their location for residents.</li>
                    <li><strong>For Administrators:</strong> We give operators a complete overview of the system, allowing them to manage driver applications, dustbin locations, scrap prices, and user complains.</li>
                </ul>
            </section>
        </div>
    </div>

    <?php include_once "footer.php"; ?>
    
</body>
</html>