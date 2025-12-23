<?php
require_once "database.php";

$db = Database::getInstance();
$users = $db->getAllUsers();

echo "<pre>";
print_r($users);
?>