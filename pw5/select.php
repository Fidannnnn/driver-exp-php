<?php
require_once 'connection.php'; // PDO connection

// Fetch all products
$sql = "SELECT productId, productName, quantity, unitPrice FROM products ORDER BY productId DESC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count rows
$total = count($rows);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Products Table</title>

    <!-- Small CSS just to make it look clean -->
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background: #eee;
        }
        h2 {
            text-align: center;
            font-family: Arial;
        }
    </style>
</head>
<body>

<h2>Products Table (Total: <?= $total ?>)</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Unit Price</th>
    </tr>

    <?php if ($total > 0): ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['productId']) ?></td>
                <td><?= htmlspecialchars($row['productName']) ?></td>
                <td><?= htmlspecialchars($row['quantity']) ?></td>
                <td><?= htmlspecialchars($row['unitPrice']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">No products found</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
