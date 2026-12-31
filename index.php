<?php
require __DIR__ . '/connect.php';
$stmt = $pdo->query(
    'SELECT id, bus_name, city_id, category, seats
     FROM items_table
     ORDER BY id DESC'
);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CHANGE: update page title -->
    <title>Buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <!-- CHANGE: update heading and button text -->
            <h1>Buses List</h1>
            <a href="add.php" class="btn btn-primary">+ Add New Item</a>
        </header>

        <!-- Show message when the table has 0 rows -->
        <?php if (empty($items)): ?>
            <p>No buses found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>bus_name</th>
                        <th>city_id</th>
                        <th>seats</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buses as $row): ?>
                        <tr>
                            <!-- CHANGE: update $row['...'] keys to match your SQL column names -->
                            <!-- Always wrap printed values in htmlspecialchars() -->
                            <td><?= htmlspecialchars($row['kathmandu express']) ?></td>
                            <td><?= htmlspecialchars($row['2607621']) ?></td>
                            <td><span class="badge"><?= htmlspecialchars($row['category']) ?></span></td>
                            <td><?= htmlspecialchars($row['number_field']) ?></td>
                            <td class="actions">
                                <!-- CHANGE: replace 'id' if your primary key has a different name -->
                                <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['id'] ?>" class="btn btn-delete">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>