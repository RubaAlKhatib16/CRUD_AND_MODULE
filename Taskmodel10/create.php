<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
    <label>Name:</label><br
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" required></textarea><br><br>

    <button type="submit" name="submit">Create User</button>
</form>
<?php
require_once '../Taskmodel9/sqlidata.php';

if (isset($_POST['submit'])) {

    $name  = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($message)&& filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $db = DatabaseMySQLi::getInstance();

        $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
        $db->query($sql, [$name, $email, $message]);

        echo "<p style='color:green;'>User created successfully!</p>";

    } else {
        echo "<p style='color:red;'>Please enter valid name and email.</p>";
    }
}
?>

</body>
</html>