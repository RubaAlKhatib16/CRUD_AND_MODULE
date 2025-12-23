<?php
require 'config.php';

$username=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=$_POST['password'];
$sql="INSERT INTO USERS (NAME, EMAIL, PHONE, PASSWORD) 
VALUES ('$username', '$email', '$phone', '$password')";
if(mysqli_query($conn,$sql)){
    echo "Inserted Successfully";
}
else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($conn);
}




?>