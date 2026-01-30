<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// When login form is submitted
if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $password = $_POST['password']; // plain password from form

    // Check username and password from DB
    $sql = "SELECT * FROM customer_info WHERE name = '$name' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Login success
        $_SESSION['username'] = $username;
        header("Location: main_form.php"); // redirect to next page
        exit();
    } else {
        // Login fail
        $error = "Invalid username or password!";
    }
}
?>
<html>
	<head>
	<style>
	body {
		font-family: 'Poppins', sans-serif;
		background-color: #e8edf5;
		display: flex;
		justify-content: center;
		align-items: center;
		height: 100vh;
		margin: 0;
	}

	/* Login Box */
	.login-container {
		background: #ffffff;
		padding: 40px 35px;
		border-radius: 12px;
		box-shadow: 0 4px 20px rgba(0,0,0,0.1);
		width: 400px;
	}

	/* Title */
	.login-container h2 {
		text-align: center;
		color: #0b1e52;
		font-size: 24px;
		font-weight: 700;
		margin-bottom: 25px;
	}

	/* Labels */
	.login-container label {
		display: block;
		margin-bottom: 6px;
		color: #333;
		font-weight: 600;
		font-size: 14px;
	}

	/* Inputs */
	.login-container input {
		width: 100%;
		padding: 12px;
		margin-bottom: 18px;
		border: 1px solid #ccc;
		border-radius: 8px;
		outline: none;
		font-size: 14px;
		background: #fff;
		transition: all 0.3s ease;
	}
	/* Input Focus */
	.login-container input:focus {
		border-color: #0b1e52;
		box-shadow: 0 0 6px rgba(11, 30, 82, 0.3);
	}

	/* Submit Button */
	.login-container button {
		width: 100%;
		background: #0b1e52;
		color: white;
		padding: 12px;
		border: none;
		border-radius: 8px;
		font-size: 16px;
		font-weight: 600;
		cursor: pointer;
		letter-spacing: 0.5px;
		transition: background 0.3s ease;
	}

	.login-container button:hover {
		background: #061237;
	}

	/* Register Link */
	.login-container a {
		color: #0b1e52;
		font-weight: 600;
		text-decoration: none;
		margin-left: 5px;
	}

	.login-container a:hover {
		text-decoration: underline;
	}

	/* Error Message */
	.error {
		background: #f8d7da;
		color: #721c24;
		border: 1px solid #f5c6cb;
		padding: 10px 12px;
		border-radius: 6px;
		text-align: center;
		font-size: 14px;
		margin-top: 15px;
	}
	</style>
    <link rel="stylesheet"> <!-- if saved as style.css -->
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="name" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit" name="login">Login</button><br><br>
			If not Register <a href="contact_form.php">Register</a>
        </form>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>
