<?php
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


?>

