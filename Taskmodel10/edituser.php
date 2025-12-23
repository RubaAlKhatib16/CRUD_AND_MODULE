<?php
require_once '../Taskmodel9/sqlidata.php';

$db = DatabaseMySQLi::getInstance();

$id = $_GET['id'] ?? 0;

// Fetch user data
$result = $db->query("SELECT * FROM contacts WHERE id = ?", [$id]);
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($user['name']); ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($user['email']); ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>
<?php
if (isset($_POST['update'])) {

    $name  = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red;'>Invalid input.</p>";
    } else {

        $updateSQL = "UPDATE contacts SET name = ?, email = ? WHERE id = ?";
        $db->query($updateSQL, [$name, $email, $id]);

        echo "<p style='color:green;'>User updated successfully!</p>";
        header("Location: contacts_read.php"); 
        exit;
    }
}
?>
