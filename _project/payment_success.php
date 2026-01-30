<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$cart = $_SESSION['cart'] ?? [];
$payment_method = $_POST['payment'] ?? 'Unknown';

// ✅ Replace size in cart with selected size
if (isset($_POST['sizes'])) {
    foreach ($_POST['sizes'] as $index => $size) {
        if (isset($cart[$index])) {
            $cart[$index]['sizes'] = $size;
        }
    }
}

// ✅ Customer details from checkout form
$customer_name = $_POST['customer_name'] ?? ($_POST['card_name'] ?? 'Customer');
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

// ✅ Prevent empty cart
if (empty($cart)) {
    die("❌ No items in cart!");
	
}


// ✅ Get customer details from form
$customer_name = $_POST['customer_name'] ?? ($_POST['card_name'] ?? 'Customer');
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$payment_method = $_POST['payment'] ?? 'Unknown';

// ✅ Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'];
}

foreach ($cart as $item) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, category, sizes, quantity, price, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $quantity = 1;
    $stmt->bind_param("isssids", $order_id, $item['name'], $item['category'], $item['sizes'], $quantity, $item['price'], $item['image']);
    $stmt->execute();
    $stmt->close();
}


// ✅ Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'];
}

// Save order in `orders`
$stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, payment_method, total) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssd", $customer_name, $phone, $address, $payment_method, $total);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Save items in `order_items`
foreach ($cart as $item) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, category, sizes, quantity, price, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $quantity = 1;
    $stmt->bind_param("isssids", $order_id, $item['name'], $item['category'], $item['sizes'], $quantity, $item['price'], $item['image']);
    $stmt->execute();
    $stmt->close();
}

unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Successful</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f7f9fc; padding: 50px; text-align: center; }
    .success { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: inline-block; }
    h1 { color: green; }
    table { border-collapse: collapse; margin: 20px auto; width: 80%; }
    th, td { border: 1px solid #ddd; padding: 10px; }
    th { background: #1E3A5F; color: white; }
  </style>
</head>
<body>
  <div class="success">
    <h1>✅ Order Placed Successfully!</h1>
    <p>Thank you, <?= htmlspecialchars($customer_name) ?>. Your order ID is <strong>#<?= $order_id ?></strong></p>
    <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment_method) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
    <h2>Order Summary</h2>
    <table>
      <tr>
        <th>Product</th>
        <th>Category</th>
        <th>Size</th>
        <th>Price</th>
      </tr>
      <?php foreach ($cart as $item): ?>
      <tr>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= htmlspecialchars($item['category']) ?></td>
        <td><?= htmlspecialchars($item['sizes']) ?></td>
        <td>&#8377;<?= number_format($item['price'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="3">Total</th>
        <th>&#8377;<?= number_format($total, 2) ?></th>
      </tr>
    </table>
    <a href="main_form.php">🛍 Back to Shop</a>
  </div>
</body>
</html>
