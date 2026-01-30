<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the 'id' parameter is set in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to the main page if no valid ID is provided
    header('Location: mens.php');
    exit;
}

// Sanitize the input to prevent SQL injection
$product_id = intval($_GET['id']);

// Prepare the SQL statement
$stmt = $conn->prepare("SELECT * FROM menproduct WHERE id = ?");
$stmt->bind_param("i", $product_id);

// Execute the statement
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Check if a product was found
if (!$product) {
    echo "Product not found.";
    exit;
}

// Now you can display the product details
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['name']); ?></title>
    <style>
        /* CSS from your original code can go here for styling */
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #F5F5F5; color: #1A1A1A; }
        .product-detail-container {
            display: flex;
            gap: 40px;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            align-items: flex-start;
        }
        .product-detail-container img { width: 300px; height: auto; object-fit: cover; border-radius: 8px; }
        .product-info { display: flex; flex-direction: column; gap: 15px; }
        .back-btn { margin-right: 20px; }
    </style>
</head>
<body>

    <div class="product-detail-container">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <div class="product-info">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
            <p><strong>Price:</strong> <?php echo number_format($product['price'], 2); ?></p>
            <label>
                Size:
                <select name="size">
                    <option value="">XS</option>
					<option value="">S</option>
					<option value="">M</option>
					<option value="">L</option>
					<option value="">XL</option>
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
            <a href="mens.php" class="clear">Clear</a>
			<label>
                            Size:
                            <select name="size" required>
                                <?php foreach ($product['sizes'] as $s): ?>
                                    <option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <button type="submit" name="add_to_cart">Add to Cart</button>
        </div>
    </div>
    <a href="mens.php" class="back-btn">← Back to products</a>
	<?php if (!empty($added) && $added && isset($p)): ?>
                        <div class="flash">Added "<?php echo htmlspecialchars($p['name']); ?>" to cart.</div>
                    <?php endif; ?>
</body>
</html>
