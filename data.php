<?php
require 'config.php';  
 
$sql=" CREATE TABLE USERS(
ID INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
NAME VARCHAR(100) NOT NULL,
EMAIL VARCHAR(100) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP()
);";

if (mysqli_query($conn, $sql)) {
    echo "Table USERS created successfully";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}



?>