<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PV Ethnicwears &#128087;&#10024;</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        nav {
            background: #2E8B57;
            padding: 15px;
            text-align: center;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        nav ul li {
            display: inline-block;
            margin: 0 15px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }
        html {
            scroll-behavior: smooth;
        }
        .photo-gallery {
            text-align: center;
            margin: 20px 0;
        }
        .photo-column img {
            width: 200px;
            height: 200px;   /* same size */
            object-fit: cover;
            margin: 10px;
            border-radius: 10px;
        }
        section {
            padding: 30px;
            text-align: center;
        }
        .category-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        .category-box {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
        }
        .category-box a {
            text-decoration: none;
            color: #2E8B57;
            font-weight: bold;
        }
        .featured ul {
            list-style: none;
            padding: 0;
        }
        .featured li {
            margin: 10px 0;
        }
        /* Style Guide */
        .style-guide {
            background: #f9f9f9;
            padding: 40px;
            text-align: center;
        }
        .style-guide h2 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #2E8B57;
        }
        .style-guide p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }
        .style-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .style-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s ease;
            display: block;
        }
        .style-card:hover {
            transform: translateY(-5px);
        }
        .style-card img {
            width: 100%;
            height: 220px;   /* same size */
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .style-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }
        .style-card p {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

<?php include "header.php"; ?> 

<!-- Hero Gallery -->
<div class="photo-gallery">
    <div class="photo-column">
        <img src="images/kurta1.jpeg" alt="Kurta &#128085;">
        <img src="images/saree1.jpeg" alt="Saree &#128087;">
        <img src="images/kurta2.jpeg" alt="Kurta &#128084;">
        <img src="images/kurti1.jpeg" alt="Kurti &#128090;">
    </div>
</div>

<section>
    <h2>&#10024; Step into Tradition with Modern Grace &#127800;</h2>
    <p>Explore curated kurtis and ethnicwear designed to blend elegance &#128131;, culture &#127881;, and comfort &#128524;.</p>
</section>

<!-- Collections -->
<section class="collections">
    <h2>&#127775; Featured Collections</h2>
    <div class="category-grid">
        <div class="category-box"><a href="mens.php">&#128084; Men's Wear</a></div>
        <div class="category-box"><a href="womens.php">&#128087; Women's Wear</a></div>
        <div class="category-box"><a href="new_arrivals.php">&#128681; New Arrivals</a></div>
    </div>
</section>

<!-- Why Choose Us -->
<div class="featured">
    <h2>&#128142; Why Choose Us?</h2>
    <ul class="reasons-list">
        <li>&#129525; Authentic Fabrics & Designs</li>
        <li>&#128666; Free Shipping in India</li>
        <li>&#9986;&#65039; Custom Tailoring Available</li>
        <li>&#128274; Secure Payment</li>
    </ul>
</div>

<!-- Instagram -->
<section>
    <h2>&#128248; Instagram & Customer Gallery</h2>
    <p>Follow us @PVethnicwears &#128140; and tag us to be featured! &#10024; See how customers are styling their favorites &#128096;&#128092;</p>
</section>

<!-- Style Guide -->
<section class="style-guide" id="style-guide">
    <h2>&#128087; Style Guide & Lookbook &#128214;</h2>
    <p>Discover ways to style kurtis for &#127882; festivals, &#128141; weddings, or casual elegance &#127807; — your personal runway awaits! &#128694;&#65039;&#10024;</p>

    <div class="style-grid">
        <a href="festival.php" class="style-card">
            <img src="images/festival_style.jpeg" alt="Festival Style">
            <h3>&#127881; Festival Styles</h3>
            <p>Celebrate traditions with vibrant kurtas, lehengas, and sarees perfect for Diwali &#129684; & Navratri &#128378;.</p>
        </a>
        
        <a href="wedding.php" class="style-card">
            <img src="images/wedding_style.jpeg" alt="Wedding Look">
            <h3>&#128141; Wedding Looks</h3>
            <p>From elegant sarees to sherwanis — shine &#10024; at weddings with our curated ethnicwear.</p>
        </a>
        
        <a href="casual.php" class="style-card">
            <img src="images/casual_style.jpeg" alt="Casual Wear">
            <h3>&#128090; Casual Ethnicwear</h3>
            <p>Pair kurtis with jeans &#128090; or palazzos &#128087; for a chic everyday look that blends comfort with culture &#127800;.</p>
        </a>

        <a href="mixmatch.php" class="style-card">
            <img src="images/mixmatch_style.jpeg" alt="Mix and Match">
            <h3>&#127912; Mix & Match Ideas</h3>
            <p>Experiment with dupattas &#129507;, jewelry &#128141;, and footwear &#128094; to create your own signature style &#127775;.</p>
        </a>
    </div>
</section>

<!-- About -->
<section class="about" id="about">
    <h2>&#128214; About PV Ethnicwears</h2>
    <p>PV ethnicwears is your gateway to timeless fashion &#9203; with a modern twist &#10024;.</p>
    <p>We believe in preserving heritage &#127989;&#65039; while celebrating individuality &#127775; through elegant ethnic designs &#128087;.</p>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <h2>&#128172; What Our Customers Say</h2>
    <p>Absolutely loved the saree &#128087; I bought! Quality and elegance &#127775;. Priya, Mumbai</p>
    <p>Quick delivery &#128666; and beautiful embroidery &#129525;. Great experience! &#128150;  Aarav, Jaipur</p>
</section>

<?php include "footer.php"; ?> 
</body>
</html>
