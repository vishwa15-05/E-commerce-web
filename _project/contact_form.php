<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if (isset($_POST['sbt'])) {
    $name = $_POST['name'];

    // Check if username already exists
    $check = "SELECT * FROM customer_info WHERE name='$name'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $msg = "You are already registered. <a href='loginpage.php'>Go to Login</a>";
    } else {
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
        $phone = $_POST['phone'];
        $pincode = $_POST['pincode'];
        $state = $_POST['state'];
        $city = $_POST['city'];
        $address = $_POST['address'];
        $email = $_POST['email'];

        if ($password == $cpassword) {
            $sql = "INSERT INTO customer_info VALUES ('$name','$password','$cpassword','$phone','$pincode','$state','$city','$address','$email')";
            if ($conn->query($sql)) {
                header("Location: welcome_form.php?name=" . urlencode($name));
                exit();
            } else {
                $msg = "Error: " . $conn->error;
            }
        } else {
            $msg = "Your password does not match!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Details Form</title>
    <style>
	body {
		font-family: 'Poppins', sans-serif;
		background: linear-gradient(120deg, #f4f4f4, #ececec);
		display: flex;
		align-items: center;
		justify-content: center;
		height: 100vh;
		margin: 0;
	}

	/* Form Card */
	.form-container {
		background: #ffffff;
		border-radius: 16px;
		padding: 40px;
		box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.08);
		width: 380px;
		text-align: center;
		border: 1px solid #e6e6e6;
	}

	/* Heading */
	h2 {
		font-size: 24px;
		font-weight: 600;
		color: #222;
		margin-bottom: 20px;
		letter-spacing: 0.5px;
	}

	/* Input Fields */
	input, select, textarea {
		width: 100%;
		padding: 12px;
		margin: 12px 0;
		border-radius: 8px;
		border: 1px solid #ccc;
		font-size: 14px;
		background-color: #f9f9f9;
		transition: all 0.3s ease;
	}

	/* Hover + Focus Effects */
	input:focus, select:focus, textarea:focus {
		border-color: #000;
		background-color: #fff;
		outline: none;
		box-shadow: 0 0 0 2px rgba(0,0,0,0.05);
	}
	input:hover, select:hover, textarea:hover {
		border-color: #555;
	}

	/* Submit Button */
	input[type="submit"] {
		background: #000;
		color: white;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 1px;
		border: none;
		cursor: pointer;
		transition: all 0.3s ease;
	}
	input[type="submit"]:hover {
		background: #333;
	}

	/* Error or Info Message */
	.msg {
		color: #c0392b;
		font-size: 14px;
		margin-top: 15px;
		font-weight: 500;
	}

	/* Smooth Animations */
	.form-container {
		animation: fadeIn 0.6s ease-in-out;
	}
	@keyframes fadeIn {
		from { opacity: 0; transform: translateY(20px); }
		to { opacity: 1; transform: translateY(0); }
	}

    </style>
</head>
<body>
    <div class="form-container">
        <h2>Contact Details</h2>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Name" required><br>
			<input type="password" name="password" placeholder="Create your password" required><br>
			<input type="password" name="cpassword" placeholder="Conform password" required><br>
            <input type="tel" name="phone" placeholder="Phone Number" required><br>
            <input type="text" name="pincode" placeholder="Pincode" required><br>
            <!-- <input type="text" name="state" placeholder="State Name" required><br> -->
			
			<select name="state">
			<option id="ap">Andhra Pradesh</option>
			<option id="app">Arunachal Pradesh</option>
			<option id="as">Assam</option>
			<option id="bi">Bihar</option>
			<option id="ch">Chhattisgarh</option>
			<option id="go">Goa</option>
			<option id="gu">Gujarat</option>
			<option id="ha">Haryana</option>
			<option id="hi">Himachal Pradesh</option>
			<option id="jh">Jharkhand</option>
			<option id="ka">Karnataka</option>
			<option id="ke">Kerala</option>
			<option id="mp">Madhya Pradesh</option>
			<option id="mh">Maharashtra</option>
			<option id="ma">Manipur</option>
			<option id="me">Meghalaya</option>
			<option id="mi">Mizoram</option>
			<option id="na">Nagaland</option>
			<option id="od">Odisha</option>
			<option id="pu">Punjab</option>
			<option id="rj">Rajasthan</option>
			<option id="si">Sikkim</option>
			<option id="tn">Tamil Nadu</option>
			<option id="te">Telangana</option>
			<option id="tr">Tripura</option>
			<option id="up">Uttar Pradesh</option>
			<option id="ut">Uttarakhand</option>
			<option id="wb">West Bengal</option>
			</select>
			
            <input type="text" name="city" placeholder="City Name" required><br>
            <textarea name="address" placeholder="Address" required></textarea><br>
            <input type="email" name="email" placeholder="Mail ID" required><br>
            <input type="submit" name="sbt" value="Submit"><br><br>
        </form>
		<?php if (!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>
    </div>
</body>
</html>