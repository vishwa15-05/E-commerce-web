<?php
// DB connection (edit these values)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get selected category
$filter_category = $_GET['category'] ?? '';

// Get all unique categories
$cat_result = $conn->query("SELECT DISTINCT category FROM product");
$cats = [];
while ($row = $cat_result->fetch_assoc()) {
    $cats[] = $row['category'];
}

// Prepare product query
$sql = "SELECT * FROM product";
if ($filter_category) {
    $stmt = $conn->prepare("SELECT * FROM product WHERE category = ?");
    $stmt->bind_param("s", $filter_category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Women's Wear</title>
    <style>
		animation: flipSlideIn 2.5s ease-out forwards; }
        .filter-bar { padding: 15px; background: white; display: flex; gap: 10px; align-items: center; }
        select, button { padding: 8px 12px; }
        .products-grid { display: flex; gap: 50px; flex-wrap: wrap; padding: 40px; }
        .products-card { background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 15px; width: 250px; }
        .products-card img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .products-card h3 { margin: 10px 0 5px; font-size: 18px; }
        .products-card p { margin: 2px 0; color: #444; }
        
		.products-card:hover{ transform: scale(1.05); transition: transform 0.3s; }
		body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #F5F5F5; color: #1A1A1A; }
        header { background: #1E3A5F; padding: 20px 0; text-align: center; }
        header h1 { font-size: 48px; margin: 0; color: white; text-shadow: 2px 2px #1E3A5F; animation: flipSlideIn 2.5s ease-out forwards; }
        nav { display: flex; justify-content: center; gap: 30px; padding: 15px; font-size: 18px; }
        nav a, select { color: #ADD8E6; text-decoration: none; font-weight: bold; }
        .about { background-color: #F5F5F5; border-top: 1px solid #e4c4c4; }
        footer { background-color: #1E3A5F; color: #CFA15A; padding: 30px; text-align: center; }
		@keyframes flipSlideIn {
			  0% {
				transform: rotateX(-90deg) translateY(-50px);
				opacity: 0;
			  }
			  50% {
				transform: rotateX(20deg) translateY(10px);
				opacity: 0.6;
			  }
			  100% {
				transform: rotateX(0deg) translateY(0);
				opacity: 1;
			}
		}
		.menu-bar { background-color: #ADD8E6; padding: 15px 0; width: -webkit-fill-available; }
		.menu-bar ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; gap: 40px; }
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
		.view-btn {background: rgb(38,197,218); font-family: Baskerville Old Face; }
		
		/* Modal */
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                 background:rgba(0,0,0,0.6); justify-content:center; align-items:center; }
        .modal-content { background:#fff; padding:20px; border-radius:10px; width:400px; text-align:center; position: relative; }
        .modal-content img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .close { position: absolute; right: 15px; top: 10px; font-size:28px; cursor:pointer; }
    </style>
</head>
<body>
<header>
    <h1>PV ethnicwears</h1>
</header>

<form method="GET">
    <div class="filter-bar">
	<nav class="menu-bar">
		<ul>
		<li><a href="main_form.php">Home</a></li>

		<!-- Shop Dropdown -->
		<li class="dropdown">
		  <a href="#">Shop ▾</a>
		  <ul class="dropdown-content">
			<li><a href="mens.php">Men's Wear</a></li>
			<li><a href="womens.php">Women's Wear</a></li>
			<li><a href="festival_collection.php">Festive Collection</a></li>
			<li><a href="#">New Arrivals</a></li>
		  </ul>
		</li>
	
		<!-- Category Dropdown -->
		<li class="dropdown">
		  <a href="#">Category ▾</a>
		  <ul class="dropdown-content">
			<li><a href="?category=">All</a></li> <!-- This shows all categories -->
			<?php
			foreach ($cats as $c) {
				echo '<li><a href="?category=' . htmlspecialchars($c) . '">' . htmlspecialchars(ucwords($c)) . '</a></li>';
			}
			?>
		  </ul>
		</li>

		<li><a href="#">Style Guide</a></li>

		<!-- Festival Dropdown -->
		<li class="dropdown">
		  <a href="#">Festival ▾</a>
		  <ul class="dropdown-content">
			<li><a href="#">Diwali</a></li>
			<li><a href="#">Navratri</a></li>
			<li><a href="#">Wedding</a></li>
			<li><a href="#">Eid</a></li>
		  </ul>
		</li>

		<li><a href="#">About</a></li>
		</ul>
		</nav>
    </div>
</form>

<!-- Product Grid -->
<div class="products-grid">
<?php
while ($row = $result->fetch_assoc()) {
    echo '<div class="products-card">';
    echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
    echo '<p>' . htmlspecialchars($row['category']) . '</p>';
    echo '<p>$' . number_format($row['price'], 2) . '</p>';
    echo '<p>Sizes: ' . htmlspecialchars($row['sizes']) . '</p>';
    echo '<button class="view-btn" 
             data-name="' . htmlspecialchars($row['name']) . '" 
             data-category="' . htmlspecialchars($row['category']) . '" 
             data-price="' . htmlspecialchars($row['price']) . '" 
             data-sizes="' . htmlspecialchars($row['sizes']) . '" 
             data-image="' . htmlspecialchars($row['image']) . '">View</button>';
    echo '</div>';
}
?>
</div>

<!-- Modal (only one, outside the loop) -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <img id="modalImage" src="" alt="">
    <h2 id="modalName"></h2>
    <p id="modalCategory"></p>
    <p id="modalPrice"></p>
    <p id="modalSizes"></p>
    <button id="buyNowBtn" class="view-btn">Buy Now</button>
  </div>
</div>

	<footer>
        <p>Follow us on Instagram & Facebook</p>
        <button id="mail"> ✉ </button> 
		<button id="number"> 📞</button> 
		<button id="insta"> 📷 </button>
        <p>©️ 2025 PV ethnicwears. All rights reserved.</p>
		<div id="output"></div>
    </footer>

<script>
	// Open modal when any "View" button is clicked
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Fill modal with product data
        document.getElementById('modalName').textContent = this.dataset.name;
        document.getElementById('modalCategory').textContent = "Category: " + this.dataset.category;
        document.getElementById('modalPrice').textContent = "Price: $" + this.dataset.price;
        document.getElementById('modalSizes').textContent = "Sizes: " + this.dataset.sizes;
        document.getElementById('modalImage').src = this.dataset.image;

        // Show modal
        document.getElementById('productModal').style.display = "flex";
    });
});

// Buy Now button inside modal
document.getElementById('buyNowBtn').addEventListener('click', function() {
    // Get all product info from modal
    let name = document.getElementById('modalName').textContent;
    let category = document.getElementById('modalCategory').textContent.replace("Category: ", "");
    let price = document.getElementById('modalPrice').textContent.replace("Price: $", "");
    let sizes = document.getElementById('modalSizes').textContent.replace("Sizes: ", "");
    let image = document.getElementById('modalImage').src;

    // Redirect to checkout.php with all info as GET parameters
    window.location.href = "checkout.php?name=" + encodeURIComponent(name) +
                           "&category=" + encodeURIComponent(category) +
                           "&price=" + encodeURIComponent(price) +
                           "&sizes=" + encodeURIComponent(sizes) +
                           "&image=" + encodeURIComponent(image);
});

// Close modal when clicking the close button
document.querySelector('.close').onclick = function() {
    document.getElementById('productModal').style.display = "none";
};

// Close modal when clicking outside the modal content
window.onclick = function(e) {
    if (e.target == document.getElementById('productModal')) {
        document.getElementById('productModal').style.display = "none";
    }
};

// Footer buttons
document.getElementById('mail').addEventListener('click', function() {
    document.getElementById('output').textContent = 'Email: vishwamakwana1512@mail.com';
});
document.getElementById('number').addEventListener('click', function() {
    document.getElementById('output').textContent = 'Phone: +91 9099715125';
});
document.getElementById('insta').addEventListener('click', function() {
    document.getElementById('output').textContent = 'Instagram: @pv_ethnic';
});

</script>
</body>
</html>
<?php $conn->close(); ?>