<?php
require_once '../Taskmodel9/sqlidata.php';

$db = DatabaseMySQLi::getInstance();


$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;


$search = isset($_GET['search']) ? trim($_GET['search']) : "";


$contacts = $db->getContacts($search, $limit, $offset);


if ($search !== "") {
    $countResult = $db->query(
        "SELECT COUNT(*) AS total FROM contacts WHERE name LIKE ? OR email LIKE ?",
        ["%$search%", "%$search%"]
    );
} else {
    $countResult = $db->query("SELECT COUNT(*) AS total FROM contacts");
}

$totalRows  = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
</head>
<body>

<h2>Contacts List</h2>

<form method="get" action="">
    <input type="text" name="search" placeholder="Search..."
           value="<?= htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    


</form>


<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th>
    </tr>

    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td><?= htmlspecialchars($contact['id']) ?></td>
            <td><?= htmlspecialchars($contact['name']) ?></td>
            <td><?= htmlspecialchars($contact['email']) ?></td>
            <td><?= htmlspecialchars($contact['message']) ?></td>
            <td>
                <a href="edituser.php?id=<?= $contact['id'] ?>">Edit</a> |
                <a href="delete_contact.php?id=<?= $contact['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this contact?');">
                   Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>


<div>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</div>

</body>
</html>

