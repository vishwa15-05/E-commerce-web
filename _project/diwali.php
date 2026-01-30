<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$filter_category = $_GET['category'] ?? '';
$filter_gender = $_GET['gender'] ?? '';

$cat_result = $conn->query("SELECT DISTINCT category FROM diwali");
$cats = [];
while ($row = $cat_result->fetch_assoc()) {
    $cats[] = $row['category'];
}

$sql = "SELECT * FROM diwali";
$params = [];
$types = "";
$where = [];

if ($filter_category) {
    $where[] = "category = ?";
    $params[] = $filter_category;
    $types .= "s";
}
if ($filter_gender) {
    $where[] = "gender = ?";
    $params[] = $filter_gender;
    $types .= "s";
}

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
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
    <title>Festival Collection</title>
    <style>
		animation: flipSlideIn 2.5s ease-out forwards; }
        .filter-bar { padding: 15px; background: white; display: flex; gap: 10px; align-items: center; }
        select, button { padding: 8px 12px; }
		body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #F5F5F5; color: #1A1A1A; }
        header { background: #1E3A5F; padding: 20px 0; text-align: center; }
        header h1 { font-size: 48px; margin: 0; color: white; text-shadow: 2px 2px #1E3A5F; animation: flipSlideIn 2.5s ease-out forwards; }
        nav { display: flex; justify-content: center; gap: 30px; padding: 15px; font-size: 18px; }
        nav a, select { color: #ADD8E6; text-decoration: none; font-weight: bold; }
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
		 
		 /* Modal */
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                 background:rgba(0,0,0,0.6); justify-content:center; align-items:center; }
        .modal-content { background:#fff; padding:20px; border-radius:10px; width:400px; text-align:center; position: relative; }
        .modal-content img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .close { position: absolute; right: 15px; top: 10px; font-size:28px; cursor:pointer; }
        .view-btn { background: rgb(38,197,218); font-family: Baskerville Old Face; cursor: pointer; padding: 8px 12px; border:none; border-radius:5px; }
        .action-btn { padding:10px 15px; margin:8px; border:none; border-radius:5px; cursor:pointer; font-weight:bold; }
        #addToCartBtn { background: #2196F3; color: white; }
        #backBtn { background: #f44336; color: white; margin-left: 10px; }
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
				<li class="dropdown">
				  <a href="#">Category ▾</a>
				  <ul class="dropdown-content">
					<li><a href="?category=">All</a></li>
					<?php
					foreach ($cats as $c) {
						echo '<li><a href="?category=' . htmlspecialchars($c) . '">' . htmlspecialchars(ucwords($c)) . '</a></li>';
					}
					?>
				  </ul>
				</li>
            </ul>
        </nav>
    </div>
</form>

<div class="products-grid">
<?php
while ($row = $result->fetch_assoc()) {
    echo '<div class="products-card">';
    echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
    echo '<p>' . htmlspecialchars($row['category']) . '</p>';
    echo '<p>' . number_format($row['price'], 2) . '</p>';
    echo '<p>Sizes: ' . htmlspecialchars($row['sizes']) . '</p>';
    echo '<button class="product-view-btn" 
             data-name="' . htmlspecialchars($row['name']) . '" 
             data-category="' . htmlspecialchars($row['category']) . '" 
             data-price="' . htmlspecialchars($row['price']) . '" 
             data-sizes="' . htmlspecialchars($row['sizes']) . '" 
             data-image="' . htmlspecialchars($row['image']) . '">View</button>';
    echo '</div>';
}
?>
</div>

<!-- Modal -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <img id="modalImage" src="" alt="">
    <h2 id="modalName"></h2>
    <p id="modalCategory"></p>
    <p id="modalPrice"></p>
    <p id="modalSizes"></p>
    <button id="addToCartBtn" class="action-btn">Add to Cart</button>
    <button id="backBtn" class="action-btn">Back</button>
  </div>
</div>

<?php include "productgrid.php"; ?>

<script>
// Open modal only on "View" buttons
document.querySelectorAll('.product-view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('modalName').textContent = this.dataset.name;
        document.getElementById('modalCategory').textContent = "Category: " + this.dataset.category;
        document.getElementById('modalPrice').textContent = "Price: " + this.dataset.price;
        document.getElementById('modalSizes').textContent = "Sizes: " + this.dataset.sizes;
        document.getElementById('modalImage').src = this.dataset.image;
        document.getElementById('productModal').style.display = "flex";
    });
});

// Add to Cart
document.getElementById('addToCartBtn').addEventListener('click', function() {
    let name = document.getElementById('modalName').textContent;
    let category = document.getElementById('modalCategory').textContent.replace("Category: ", "");
    let price = document.getElementById('modalPrice').textContent.replace("Price: ", "");
    let sizes = document.getElementById('modalSizes').textContent.replace("Sizes: ", "");
    let image = document.getElementById('modalImage').src;

    window.location.href = "checkout.php?name=" + encodeURIComponent(name) +
                           "&category=" + encodeURIComponent(category) +
                           "&price=" + encodeURIComponent(price) +
                           "&sizes=" + encodeURIComponent(sizes) +
                           "&image=" + encodeURIComponent(image);
});

// Back button
document.getElementById('backBtn').addEventListener('click', function() {
    window.location.href = "diwali.php";
});

// Close modal
document.querySelector('.close').onclick = function() {
    document.getElementById('productModal').style.display = "none";
};
window.onclick = function(e) {
    if (e.target == document.getElementById('productModal')) {
        document.getElementById('productModal').style.display = "none";
    }
};
</script>
<?php include "footer.php"; ?>
</body>
</html>
<?php $conn->close(); ?>
