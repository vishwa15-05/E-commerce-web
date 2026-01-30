<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Add product to cart
if (isset($_GET['name'])) {
    $product = [
        "name" => $_GET['name'] ?? 'Unknown',
        "price" => $_GET['price'] ?? '0',
        "category" => $_GET['category'] ?? '',
        "sizes" => '',
        "image" => $_GET['image'] ?? ''
    ];
    $_SESSION['cart'][] = $product;
    header("Location: checkout.php");
    exit();
}

// ✅ Clear cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: checkout.php");
    exit();
}

// ✅ Remove item
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: checkout.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];

// ✅ Calculate total
$total = 0;
foreach ($cart as $item) {
    $total += floatval($item['price']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - PV Ethnicwears</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; background: #f7f9fc; color: #333; }
    header { background: #1E3A5F; color: white; text-align: center; padding: 20px; }
    .checkout-container { display: flex; justify-content: center; padding: 40px 20px; }
    .checkout-card { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 1000px; width: 100%; padding: 30px; }
    .cart-item { display: flex; gap: 20px; border-bottom: 1px solid #ddd; padding: 15px 0; }
    .cart-item img { width: 120px; border-radius: 10px; }
    h2 { margin: 10px 0; color: #1E3A5F; }
    .pay-btn, .link { background: #1E3A5F; color: white; border: none; padding: 12px; font-size: 16px; border-radius: 8px; cursor: pointer; width: 100%; text-decoration: none; display: block; text-align: center; margin-top: 10px; }
    .pay-btn:hover, .link:hover { background: #16314d; }
    .danger { background: #dc3545 !important; }
    label { font-weight: bold; display: block; margin-top: 10px; }
    input, select { padding: 8px; width: 100%; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc; }
  </style>
</head>
<body>
  <header>
    <h1>Checkout</h1>
  </header>

  <div class="checkout-container">
    <div class="checkout-card">

      <?php if ($cart): ?>
        <h2>Your Cart</h2>
        <form method="POST" action="payment_success.php" id="checkoutForm">
        <?php foreach ($cart as $index => $item): ?>
          <div class="cart-item">
            <?php if ($item['image']): ?>
              <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
            <?php endif; ?>
            <div>
              <h3><?= htmlspecialchars($item['name']) ?></h3>
              <p><strong>Category:</strong> <?= htmlspecialchars($item['category']) ?></p>

              <!-- ✅ Force size selection -->
              <label for="size_<?= $index ?>">Select Size (required)</label>
              <select name="sizes[<?= $index ?>]" id="size_<?= $index ?>" required>
                <option value="">-- Select --</option>
                <option value="XS">XS</option>
                <option value="S">S</option>
                <option value="M">M</option>
                <option value="L">L</option>
              </select>

              <p><strong>Price:</strong> &#8377;<?= htmlspecialchars($item['price']) ?></p>
              <a href="checkout.php?remove=<?= $index ?>" class="pay-btn danger">Remove</a>
            </div>
          </div>
        <?php endforeach; ?>

        <h3>Total: &#8377;<?= number_format($total, 2) ?></h3>
        <a href="checkout.php?clear=1" class="pay-btn danger">Clear Cart</a>
        
      <label>Customer Name</label>
<input type="text" name="customer_name" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Address</label>
<input type="text" name="address" required>

<input type="hidden" name="total" value="<?= $total ?>">


        <h2>Payment Method</h2>
          <label><input type="radio" name="payment" value="cod" required> Cash on Delivery</label><br>
          <label><input type="radio" name="payment" value="card"> Credit/Debit Card</label><br>
          <label><input type="radio" name="payment" value="gpay"> Google Pay / UPI</label><br><br>

          <!-- ✅ Card Details -->
          <div id="cardDetails" style="display:none;">
            <label>Card Number</label>
            <input type="text" name="card_number" placeholder="1234 5678 9012 3456"><br><br>

            <label>Expiry Date</label>
            <input type="text" name="expiry" placeholder="MM/YY"><br><br>

            <label>CVV</label>
            <input type="text" name="cvv" placeholder="123"><br><br>

            <label>Name on Card</label>
            <input type="text" name="card_name" placeholder="John Doe"><br><br>
          </div>

          <button type="submit" class="pay-btn">Pay Now</button>
          <a href="main_form.php" class="link">Back</a>
        </form>

      <?php else: ?>
        <p>Your cart is empty!</p>
        <a href="main_form.php" class="link">Back to Shop</a>
      <?php endif; ?>

    </div>
  </div>

<script>
  // Show card fields dynamically
  document.querySelectorAll('input[name="payment"]').forEach(el => {
    el.addEventListener('change', function() {
      document.getElementById('cardDetails').style.display = (this.value === 'card') ? 'block' : 'none';
    });
  });
</script>
</body>
</html>
