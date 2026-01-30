<?php
$conn=mysqli_connect("localhost","root","","project");
if(!$conn)
	echo "not connected...";

$name = $_POST['name'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$phone = $_POST['phone'];
$pincode = $_POST['pincode'];
$state = $_POST['state'];
$city = $_POST['city'];
$address = $_POST['address'];
$email = $_POST['email'];

if ($password == $cpassword){
	$sql="INSERT INTO customer_info VALUES ('$name','$password','$cpassword','$phone','$pincode','$state','$city','$address','$email')";
	if (mysqli_query($conn,$sql)) 
	{
		header("Location: welcome_form.php?name=" . urlencode($name));
	} 
	else 
	{
		echo "Error : " . mysqli_error($conn);
	}
}
else{
	echo "your password is wrong...";
}

$conn->close();
?>
