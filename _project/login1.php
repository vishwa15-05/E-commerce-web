<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
   <!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 0;
    }

    /* Navbar */
    .navbar {
        background-color: #343a40;
        padding: 15px 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .navbar h1 {
        margin: 0;
        font-size: 22px;
        font-weight: 500;
    }

    /* Container */
    .container {
        margin: 60px auto;
        max-width: 700px;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    .welcome {
        font-size: 22px;
        margin-bottom: 30px;
        color: #333;
    }

    /* Buttons */
    .btn, .action-btn {
        display: inline-block;
        margin: 10px;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 6px;
        border: none;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn {
        background-color: #e63946;
        color: #fff;
    }
    .btn:hover {
        background-color: #c92a3b;
    }

    .action-btn {
        background-color: #28a745;
        color: #fff;
    }
    .action-btn:hover {
        background-color: #218838;
    }

    /* Dropdown */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown select {
        padding: 12px 20px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
        cursor: pointer;
    }

    .dropdown select:focus {
        outline: none;
        border-color: #28a745;
    }
</style>
</head>
<body>
    <div class="navbar">
        <h1>Admin Dashboard</h1>
        <span>Welcome, Admin</span>
    </div>

    <div class="container">
        <p class="welcome">You are logged into the admin dashboard.</p>

        <!-- Show Data Button -->
        <a href="datafatch.php" class="action-btn">Show Data</a>

        <!-- Single Add Product Dropdown -->
        <div class="dropdown">
            <select id="addProductSelect">
                <option value="">Add Product</option>
                <option value="womenproduct_add.php">Women's Table</option>
                <option value="menproduct_add.php">Men's Table</option>
                <option value="newarrivals_add.php">New Arrivals</option>
                <option value="diwali_add.php">Diwali Collection</option>
				<option value="navratri_add.php">Navratri Collection</option>
				<option value="holi_add.php">Holi Collection</option>
				<option value="eid_add.php">Eid Collection</option>
            </select>
        </div>

        <!-- Logout Button -->
        <a href="last.php" class="btn">Logout</a>
    </div>

    <script>
        const select = document.getElementById('addProductSelect');
        select.addEventListener('change', function() {
            const page = this.value;
            if (page) {
                window.location.href = page;
            }
        });
    </script>
</body>
</html>

</style>
</head>
</html>
