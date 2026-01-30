<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Festival Styles - PV Ethnicwears</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; padding: 0;
            background: #fafafa;
        }
        .style-detail {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .style-detail h2 {
            color: #2E8B57;
            margin-bottom: 20px;
            text-align: center;
        }
        .style-detail p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 15px;
            color: #444;
        }
        .style-detail ul {
            text-align: left;
            margin-bottom: 20px;
        }
        .style-detail ul li {
            margin: 10px 0;
            font-size: 15px;
        }
        .style-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .style-gallery img {
    width: 100%;          /* always span the card width */
    height: 220px;        /* fixed height for all images */
    object-fit: cover;    /* crop instead of stretching */
    border-radius: 12px;  /* rounded corners */
    display: block;
    margin: 0 auto 12px;  /* center + spacing below */
}
        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #2E8B57;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .back-btn:hover {
            background: #246b44;
        }
    </style>
</head>
<body>
    <div class="style-detail">
        <h2>Festival Styles ✨</h2>
        <p>Festivals are all about joy, colors, and celebrations! Here’s how you can style your ethnicwear this season:</p>
        
        <ul>
            <li>🌸 **Bright Kurtas** with embroidered dupattas for Diwali nights.</li>
            <li>💃 **Lehengas with crop tops** to dance through Navratri nights.</li>
            <li>💎 **Statement jewelry** and bangles to elevate your festive look.</li>
            <li>🥿 Complete the outfit with **traditional juttis or mojaris**.</li>
        </ul>

        <div class="style-gallery">
            <img src="images/festival1.jpeg" alt="Festival Kurta">
            <img src="images/festival2.jpeg" alt="Lehenga Style">
            <img src="images/weddingwear3.jpeg" alt="Dupatta Draping">
        </div>

        <div style="text-align: center;">
            <a href="main_form.php#style-guide" class="back-btn">⬅ Back to Style Guide</a>
        </div>
    </div>
</body>
<?php include "footer.php"; ?>
</html>
