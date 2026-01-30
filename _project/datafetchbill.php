<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        table {
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #34495e;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #d1e7dd;
            transition: background-color 0.3s ease;
        }

        caption {
            caption-side: top;
            text-align: center;
            padding: 10px;
            font-size: 1.5em;
            font-weight: bold;
            color: #34495e;
        }

        /* Modern Circular Back Button with Tooltip */
        .back-btn {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            background-color: #34495e;
            color: #fff;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 24px;
            text-align: center;
            line-height: 50px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease, transform 0.2s ease;
            z-index: 1000;
            position: relative;
        }

        .back-btn:hover {
            background-color: #2c3e50;
            transform: translateY(-50%) scale(1.1);
        }

        /* Tooltip */
        .back-btn::after {
            content: "Go to Dashboard";
            position: absolute;
            right: 60px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #34495e;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease, right 0.3s ease;
        }

        .back-btn:hover::after {
            opacity: 1;
            right: 70px;
        }
    </style>
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login1.php");
    exit();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all orders
$sql = "SELECT * FROM order_items ORDER BY orders";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<caption>Order Records</caption>";
    echo "<tr>
			<th>id</th>
            <th>order_id</th>
            <th>product_name</th>
            <th>category</th>
            <th>sizes</th>
            <th>quantity</th>
            <th>price</th>
          </tr>";
	
    while($row = $result->fetch_assoc()) {
        echo "<tr>
				<td>{$row['id']}</td>
                <td>{$row['order_id']}</td>
                <td>{$row['product_name']}</td>
                <td>{$row['category']}</td>
                <td>{$row['sizes']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['price']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No order records found.</p>";
}

$conn->close();
?>

<!-- Modern Circular Back Button -->
<button class="back-btn" onclick="window.location.href='admin_dashboard.php';">
    &#8592;
</button>

</body>
</html>
