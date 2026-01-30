<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Casual Ethnicwear - PV Ethnicwears</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; background:#fafafa; }
        .style-detail { max-width:900px; margin:40px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        .style-detail h2 { color:#2E8B57; margin-bottom:20px; text-align:center; }
        .style-detail p { font-size:16px; line-height:1.6; margin-bottom:15px; color:#444; }
        .style-detail ul { text-align:left; margin-bottom:20px; }
        .style-detail ul li { margin:10px 0; font-size:15px; }
        .style-gallery { display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px; margin-top:20px; }
        .style-gallery img {
    width: 100%;          /* always span the card width */
    height: 220px;        /* fixed height for all images */
    object-fit: cover;    /* crop instead of stretching */
    border-radius: 12px;  /* rounded corners */
    display: block;
    margin: 0 auto 12px;  /* center + spacing below */
}

        .back-btn { display:inline-block; margin-top:25px; padding:12px 20px; background:#2E8B57; color:white; text-decoration:none; border-radius:8px; }
        .back-btn:hover { background:#246b44; }
    </style>
</head>
<body>
    <div class="style-detail">
        <h2>Casual Ethnicwear 🌿</h2>
        <p>Looking stylish every day doesn’t have to be complicated. Here are easy styling tips:</p>
        
        <ul>
            <li>👗 **Cotton kurtis** with jeans for daily comfort.</li>
            <li>👡 **Palazzos & straight kurtas** for an Indo-western touch.</li>
            <li>👜 Pair with **minimal jewelry & tote bags** for office wear.</li>
            <li>☀️ Light colors & breathable fabrics for summers.</li>
        </ul>

        <div class="style-gallery">
            <img src="images/casual1.jpeg" alt="Casual Kurti">
            <img src="images/casual2.jpeg" alt="Kurta with Palazzos">
            <img src="images/casual3.jpeg" alt="Office Ethnic Look">
        </div>

        <div style="text-align:center;">
            <a href="main_form.php#style-guide" class="back-btn">⬅ Back to Style Guide</a>
        </div>
    </div>
</body>
<?php include "footer.php"; ?>
</html>
