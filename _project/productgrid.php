<head>
<style>
		animation: flipSlideIn 2.5s ease-out forwards; }
        .filter-bar { padding: 15px; background: white; display: flex; gap: 10px; align-items: center; }
        select, button { padding: 8px 12px; }
        .products-grid { display: flex; gap: 100px; flex-wrap: wrap; padding: 40px; }
        .products-card { background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 15px; width: 250px; }
        .products-card img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .products-card h3 { margin: 10px 0 5px; font-size: 18px; }
        .products-card p { margin: 2px 0; color: #444; }
        .view-btn { background-color: goldenrod; color: white; padding: 8px 10px; border: none; border-radius: 5px; cursor: pointer; }
		.products-card:hover{ transform: scale(1.05); transition: transform 0.3s; }
		body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #F5F5F5; color: #1A1A1A; }
        
		.menu-bar { background-color: #ADD8E6; padding: 15px 0; }
		.menu-bar ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; gap: 30px; }
		.menu-bar li { position: relative; }
		.menu-bar ul li a { text-decoration: none; font-weight: bold; color: #1E3A5F; font-size: 18px; 
		padding: 10px 15px;	display: block; transition: color 0.3s; }
		.menu-bar ul li a:hover { color: #b44242; }
		/* Dropdown Menu */
		.dropdown-content { display: none; position: absolute; top: 100%; left: 0; background-color: #fffaf4;
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); min-width: 180px; z-index: 1000; flex-direction: column; padding: 0; }
		.dropdown-content li { border-bottom: 1px solid #f1dede; }
		.dropdown-content li:last-child { border-bottom: none; }
		.dropdown-content li a { font-size: 16px; padding: 10px; }
		/* Show on hover */
		.dropdown:hover .dropdown-content {	display: block; }
		/* Hide dropdown by default */
		.menu-bar .dropdown-content { display: none; position: absolute; top: 100%; left: 0; background-color: #fffaf4; 
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); min-width: 180px; z-index: 1000; flex-direction: column; padding: 0; }
		/* Show dropdown on hover */
		.menu-bar .dropdown:hover .dropdown-content { display: block; }
		 button.hover { font-size: 24px; margin: 5px; padding: 10px; cursor: pointer; background-color: white; transition: color 0.3s; }
		#output { margin-top: 15px; font-size: 14px; font-family: Times new roman, sans-serif; background-color: white; color: black;
		  padding: 10px; border-radius: 5px; }
		  .view-btn { background-color: goldenrod; color: white; padding: 5px 5px; border: none; border-radius: 5px; cursor: pointer; margin-top: 30px;}
		.products-card:hover{ transform: scale(1.05); transition: transform 0.3s; }
		  .product-detail-container {
    display: flex;
    gap: 40px;
    padding: 40px;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    align-items: flex-start;
}
    </style>
</head>
<body>
<div class="products-grid">
<?php
$category = isset($_GET['category']) ? $_GET['category'] : 'product'; // or default

while ($row = $result->fetch_assoc()) {
    echo '<div class="products-card">';
    echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
    echo '<p>' . htmlspecialchars($row['category']) . '</p>';
    echo '<p>$' . number_format($row['price'], 2) . '</p>';
    echo '<p>Sizes: ' . htmlspecialchars($row['sizes']) . '</p>';
    echo '<a href="viewbtn.php?category=' . urlencode($category) . '&id=' . intval($row['id']) . '" class="view-btn">View</a>';
	//echo '<a href="viewbtn.php?id=' . htmlspecialchars($row['id']) . '" class="view-btn">View</a>';
    echo '</div>';
	
}
?>
</div>
