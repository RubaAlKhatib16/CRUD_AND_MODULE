<?php
require_once '../Taskmodel9/sqlidata.php';

$db = DatabaseMySQLi::getInstance();

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$products = $db->getProducts($search, $limit, $offset);


if ($search !== "") {
    $countStmt = $db->query(
        "SELECT COUNT(*) as total FROM products WHERE name LIKE ?",
        ["%$search%"]
    );
} else {
    $countStmt = $db->query("SELECT COUNT(*) as total FROM products");
}

$totalRows = $countStmt->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h2>Products List</h2>
<form method="get" action="">
    <input type="text" name="search" placeholder="Search product..."
           value="<?= htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
    </tr>

    <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['id']); ?></td>
                <td><?= htmlspecialchars($product['name']); ?></td>
                <td><?= htmlspecialchars($product['price']); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No products found</td>
        </tr>
    <?php endif; ?>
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