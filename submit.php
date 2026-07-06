<?php

include "config.php";

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$course = $_POST['course'];
$address = $_POST['address'];

$sql = "INSERT INTO applications
(full_name,email,phone,gender,course,address)

VALUES

('$full_name','$email','$phone','$gender','$course','$address')";

if($conn->query($sql)==TRUE){

echo "

<!DOCTYPE html>

<html>

<head>

<link rel='stylesheet' href='style.css'>

</head>

<body>

<div class='success'>

<h2>Application Submitted Successfully!</h2>

<a href='index.php'>Submit Another</a>

</div>

</body>

</html>";

}

else{

echo "Error: ".$conn->error;

}

$conn->close();

?>