<?php
session_start();

// ✅ Manually add men's wear products here
$products = [
    1 => [
        'name' => 'Floral Summer Dress',
        'category' => 'Dresses',
        'sizes' => 'S, M, L, XL',
        'price' => 49.99,
        'image' => 'https://via.placeholder.com/300x300?text=Summer+Dress',
    ],
    2 => [
        'name' => 'Elegant Evening Gown',
        'category' => 'Dresses',
        'sizes' => 'M, L',
        'price' => 89.99,
        'image' => 'https://via.placeholder.com/300x300?text=Evening+Gown',
    ],
    3 => [
        'name' => 'Denim Skirt',
        'category' => 'Skirts',
        'sizes' => 'S, M, L',
        'price' => 35.99,
        'image' => 'https://via.placeholder.com/300x300?text=Denim+Skirt',
    ],
    4 => [
        'name' => 'Casual T-Shirt',
        'category' => 'Tops',
        'sizes' => 'S, M, L, XL, XXL',
        'price' => 19.99,
        'image' => 'https://via.placeholder.com/300x300?text=Casual+Tee',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mens Wear</title>
    <style>
        .filter-bar { padding: 15px; background: white; display: flex; gap: 10px; align-items: center; }
        select, button { padding: 8px 12px; }
        .products-grid { display: flex; gap: 50px; flex-wrap: wrap; padding: 40px; }
        .products-card { background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 35px; width: 250px; }
        .products-card img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .products-card h3 { margin: 10px 0 5px; font-size: 18px; }
        .products-card p { margin: 2px 0; color: #444; }
        .products-card:hover{ transform: scale(1.05); transition: transform 0.3s; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #F5F5F5; color: #1A1A1A; }
        header { background: #1E3A5F; padding: 20px 0; text-align: center; }
        header h1 { font-size: 48px; margin: 0; color: white; }
        nav { display: flex; justify-content: center; gap: 30px; padding: 15px; font-size: 18px; }
        nav a, select { color: #ADD8E6; text-decoration: none; font-weight: bold; }
        footer { background-color: #1E3A5F; color: #CFA15A; padding: 30px; text-align: center; }

        /* Modal */
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                 background:rgba(0,0,0,0.6); justify-content:center; align-items:center; }
        .modal-content { background:#fff; padding:20px; border-radius:10px; width:400px; text-align:center; position: relative; }
        .modal-content img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .close { position: absolute; right: 15px; top: 10px; font-size:28px; cursor:pointer; }

        .action-btn { padding: 10px 15px; border:none; border-radius:5px; cursor:pointer; }
        #addToCartBtn { background: #2196F3; color: white; }
        #backBtn { background: #f44336; color: white; margin-left: 10px; }
    </style>
</head>
<body>
<?php include "header1.php"; ?>

<!-- Product Grid -->
<div class="products-grid">
<?php foreach ($products as $id => $p): ?>
    <div class="products-card">
        <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
        <p><?php echo htmlspecialchars($p['category']); ?></p>
        <p>$<?php echo number_format($p['price'], 2); ?></p>
        <p>Sizes: <?php echo htmlspecialchars($p['sizes']); ?></p>
        <button class="product-view-btn"
             data-name="<?php echo htmlspecialchars($p['name']); ?>"
             data-category="<?php echo htmlspecialchars($p['category']); ?>"
             data-price="<?php echo number_format($p['price'], 2); ?>"
             data-sizes="<?php echo htmlspecialchars($p['sizes']); ?>"
             data-image="<?php echo htmlspecialchars($p['image']); ?>">View</button>
    </div>
<?php endforeach; ?>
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
    <div style="margin-top:15px;">
        <button id="addToCartBtn" class="action-btn">Add to Cart</button>
        <button id="backBtn" class="action-btn">Back</button>
    </div>
  </div>
</div>

<?php include "footer1.php"; ?>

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
    window.location.href = "mens1.php";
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
</body>
</html>
