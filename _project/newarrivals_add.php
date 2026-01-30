<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $sizes = implode(",", $_POST['sizes'] ?? []);
    $image = "images/" . basename($_FILES["image"]["name"]);

    // Move uploaded image to images folder
	if (move_uploaded_file($_FILES["image"]["tmp_name"], $image)) {
        $stmt = $conn->prepare("INSERT INTO new_arrivals (name, category, price, sizes, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $category, $price, $sizes, $image);

        if ($stmt->execute()) {
            $message = "Product added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Product</title>
    <style>
        body { font-family: Arial; padding: 20px; background-color: #f5f5f5; }
        form { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; }
        input, select { padding: 8px; width: 100%; margin-top: 5px; }
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 5px; }
        .checkbox-group label { display: inline-block; }
        button { margin-top: 15px; padding: 10px 20px; background: #1f3c66; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .message { margin-top: 20px; color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>Create Product In New_arrivals Table</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Product Name:
        <input type="text" name="name" required>
    </label>

    <label>Category:
        <select name="category" required>
            <option value="Shirts">Kurti</option>
            <option value="Trousers">Sarara</option>
            <option value="SAREE">SAREE</option>
            <option value="Outerwear">Lengha Choli</option>
        </select>
    </label>

    <label>Price:
        <input type="number" step="0.01" name="price" required>
    </label>

    <label>Sizes:
        <div class="checkbox-group">
            <label><input type="checkbox" name="sizes[]" value="S"> S</label>
            <label><input type="checkbox" name="sizes[]" value="M"> M</label>
            <label><input type="checkbox" name="sizes[]" value="L"> L</label>
            <label><input type="checkbox" name="sizes[]" value="XL"> XL</label>
            <label><input type="checkbox" name="sizes[]" value="XXL"> XXL</label>
        </div>
    </label>

    <label>Product Image:
        <input type="file" name="image" accept="image/*" required>
    </label>

    <button type="submit">Add Product</button>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
</form>

</body>
</html>

<?php $conn->close(); ?>
