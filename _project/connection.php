<?php
$con=mysqli_connect("localhost","root","","project");
if(!$con)
	echo "not connected...";
else
	echo "connected....";
?>