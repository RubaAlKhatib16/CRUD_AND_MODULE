<?php
require_once '../Taskmodel9/sqlidata.php';

$db = DatabaseMySQLi::getInstance();

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    echo "Invalid ID";
    exit;
}

$sql = "DELETE FROM contacts WHERE id = ?";
$deleted = $db->query($sql, [$id]);

if ($deleted) {
    header("Location: contacts_read.php");
    exit;
} else {
    echo "Error deleting contact.";
}

?>