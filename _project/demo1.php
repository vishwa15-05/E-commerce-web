
<?php
session_start();

// Sample men's wear products
$products = [
    1 => [
        'name' => 'Casual Linen Shirt',
        'category' => 'Shirts',
        'sizes' => ['S','M','L','XL'],
        'price' => 29.99,
        'image' => 'https://via.placeholder.com/300x300?text=Shirt+1',
        'description' => 'Lightweight linen shirt, perfect for warm weather.'
    ],
    2 => [
        'name' => 'Denim Jacket',
        'category' => 'Outerwear',
        'sizes' => ['M','L','XL'],
        'price' => 59.99,
        'image' => 'https://via.placeholder.com/300x300?text=Jacket',
        'description' => 'Classic denim jacket with a modern fit.'
    ],
    3 => [
        'name' => 'Slim Fit Chinos',
        'category' => 'Trousers',
        'sizes' => ['S','M','L'],
        'price' => 39.99,
        'image' => 'https://via.placeholder.com/300x300?text=Chinos',
        'description' => 'Comfortable slim-fit chinos for everyday wear.'
    ],
    4 => [
        'name' => 'Graphic Tee',
        'category' => 'Shirts',
        'sizes' => ['S','M','L','XL','XXL'],
        'price' => 19.99,
        'image' => 'https://via.placeholder.com/300x300?text=Graphic+Tee',
        'description' => 'Soft cotton tee with trendy graphic print.'
    ],
];

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = (int)$_POST['product_id'];
    $size = $_POST['size'] ?? '';
    if (isset($products[$pid])) {
        $cartItem = [
            'id' => $pid,
            'size' => $size,
            'name' => $products[$pid]['name'],
            'price' => $products[$pid]['price'],
        ];
        $_SESSION['cart'][] = $cartItem;
        $added = true;
    }
}

// Filters (via GET)
$filter_category = $_GET['category'] ?? '';
$filter_size = $_GET['size'] ?? '';

// Filtered list
$visible = array_filter($products, function($p) use ($filter_category, $filter_size) {
    if ($filter_category && strcasecmp($p['category'], $filter_category) !== 0) return false;
    if ($filter_size && !in_array($filter_size, $p['sizes'])) return false;
    return true;
});

// Detail view?
$view_id = isset($_GET['product']) ? (int)$_GET['product'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Men's Wear</title>
	<style>
body {
    font-family: system-ui,-apple-system,BlinkMacSystemFont,sans-serif;
    margin:0;
    background:#f5f5f7;
    color:#222;
}
header {
    padding:1rem 1.5rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#1f2937;
    color:#fff;
}
h1 { margin:0; font-size:1.5rem; }
.cart-summary { font-size:0.9rem; }

.filters {
    padding:1rem 1.5rem;
    background:#fff;
    border-bottom:1px solid #e2e8f0;
}
.filters form {
    display:flex;
    gap:1rem;
    flex-wrap:wrap;
    align-items:center;
}
.filters label {
    display:flex;
    flex-direction:column;
    font-size:0.8rem;
}
.filters select {
    padding:0.4rem 0.6rem;
    margin-top:4px;
    border:1px solid #cbd5e1;
    border-radius:6px;
}
.filters button, .filters .clear {
    padding:0.5rem 1rem;
    border:none;
    background:#2563eb;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
    text-decoration:none;
    font-size:0.9rem;
}
.filters .clear {
    background:#6b7280;
}

main {
    padding:1.5rem;
    max-width:1100px;
    margin:0 auto;
}

.grid {
    display:grid;
    gap:1.25rem;
    grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
}

.card {
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 10px 30px -5px rgba(0,0,0,0.06);
    display:flex;
    flex-direction:column;
    position:relative;
    transition:transform .15s ease;
}
.card:hover { transform:translateY(-2px); }
.thumb img {
    width:100%;
    display:block;
}
.details {
    padding:1rem;
    flex:1;
    display:flex;
    flex-direction:column;
}
.details h3 {
    margin:0 0 .25rem 0;
    font-size:1.1rem;
}
.details .category {
    font-size:0.75rem;
    color:#6b7280;
    margin:4px 0;
}
.details .price {
    font-weight:600;
    margin:6px 0;
}
.details .sizes {
    font-size:0.75rem;
    margin-bottom:auto;
}
.btn {
    display:inline-block;
    margin-top:8px;
    padding:0.5rem 0.85rem;
    background:#10b981;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-size:0.9rem;
}

.product-detail {
    display:flex;
    gap:2rem;
    flex-wrap:wrap;
    background:#fff;
    padding:1.5rem;
    border-radius:12px;
    box-shadow:0 15px 40px -10px rgba(0,0,0,0.05);
}
.product-detail .img {
    flex:1 1 300px;
}
.product-detail .img img {
    max-width:100%;
    border-radius:10px;
}
.product-detail .info {
    flex:1 1 360px;
}
.product-detail .price {
    font-size:1.5rem;
    font-weight:700;
    margin:8px 0;
}
.product-detail .category {
    font-size:0.9rem;
    color:#6b7280;
}
.product-detail .desc {
    margin:12px 0;
    line-height:1.4;
}
.add-cart {
    display:flex;
    gap:1rem;
    align-items:center;
    flex-wrap:wrap;
}
.add-cart label {
    font-size:0.9rem;
}
.add-cart select {
    padding:0.4rem 0.6rem;
    border:1px solid #cbd5e1;
    border-radius:6px;
    margin-left:6px;
}
.add-cart button {
    padding:0.6rem 1rem;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:1rem;
}
.flash {
    margin-top:10px;
    padding:10px;
    background:#d1fae5;
    border:1px solid #10b981;
    border-radius:6px;
    color:#065f46;
}

footer {
    text-align:center;
    padding:1rem;
    margin-top:2rem;
    font-size:0.8rem;
    color:#555;
}
@media (max-width: 900px) {
    .product-detail { flex-direction:column; }
}
</style>
</head>
<body>
    <header>
        <h1>Men's Wear</h1>
        <div class="cart-summary">
            <strong>Cart:</strong>
            <?php
                $total = 0;
                if (!empty($_SESSION['cart'])) {
                    echo count($_SESSION['cart']) . ' item(s)';
                    foreach ($_SESSION['cart'] as $c) { $total += $c['price']; }
                    echo ' • $' . number_format($total,2);
                } else {
                    echo 'empty';
                }
            ?>
        </div>
    </header>

    <nav class="filters">
        <form method="get">
            <label>
                Category:
                <select name="category">
                    <option value="">All</option>
                    <?php
                        $cats = array_unique(array_map(fn($p)=>$p['category'], $products));
                        foreach ($cats as $c) {
                            $sel = ($filter_category === $c) ? 'selected' : '';
                            echo "<option value=\"".htmlspecialchars($c)."\" $sel>".htmlspecialchars($c)."</option>";
                        }
                    ?>
                </select>
            </label>
            <label>
                Size:
                <select name="size">
                    <option value="">Any</option>
                    <?php
                        $all_sizes = array_unique(array_merge(...array_map(fn($p)=>$p['sizes'], $products)));
                        sort($all_sizes);
                        foreach ($all_sizes as $s) {
                            $sel = ($filter_size === $s) ? 'selected' : '';
                            echo "<option value=\"".htmlspecialchars($s)."\" $sel>".htmlspecialchars($s)."</option>";
                        }
                    ?>
                </select>
            </label>
            <button type="submit">Apply</button>
            <a href="index.php" class="clear">Clear</a>
        </form>
    </nav>

    <main>
        <?php if ($view_id && isset($products[$view_id])): 
            $p = $products[$view_id];
        ?>
            <div class="product-detail">
                <div class="img">
                    <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                </div>
                <div class="info">
                    <h2><?php echo htmlspecialchars($p['name']); ?></h2>
                    <p class="category"><?php echo htmlspecialchars($p['category']); ?></p>
                    <p class="price">$<?php echo number_format($p['price'],2); ?></p>
                    <p class="desc"><?php echo htmlspecialchars($p['description']); ?></p>
                    <form method="post" class="add-cart">
                        <input type="hidden" name="product_id" value="<?php echo $view_id; ?>">
                        <label>
                            Size:
                            <select name="size" required>
                                <?php foreach ($p['sizes'] as $s): ?>
                                    <option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <button type="submit" name="add_to_cart">Add to Cart</button>
                    </form>
                    <p><a href="index.php">← Back to list</a></p>
                    <?php if (!empty($added) && $added && isset($p)): ?>
                        <div class="flash">Added "<?php echo htmlspecialchars($p['name']); ?>" to cart.</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="grid">																																																						
                <?php if (empty($visible)): ?>
                    <p>No products match your filters.</p>
                <?php endif; ?>
                <?php foreach ($visible as $id => $p): ?>
                    <div class="card">
                        <a class="thumb" href="?product=<?php echo $id; ?>">
                            <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        </a>
                        <div class="details">
                            <h3><a href="?product=<?php echo $id; ?>"><?php echo htmlspecialchars($p['name']); ?></a></h3>
                            <p class="category"><?php echo htmlspecialchars($p['category']); ?></p>
                            <p class="price">$<?php echo number_format($p['price'],2); ?></p>
                            <p class="sizes">Sizes: <?php echo implode(', ', $p['sizes']); ?></p>
                            <a class="btn" href="?product=<?php echo $id; ?>">View</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Men's Wear Store</p>
    </footer>
</body>
</html>