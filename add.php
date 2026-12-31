<?php
require __DIR__ . '/connect.php';

$buses = ['bus1', 'bus2', 'bus3','bus4', 'bus5'];

$bus1       = '';
$bus2       = '';
$bus3       = '';
$bus4       = '';
$bus5       = '';
$bus     = '';
$city_id = '';
$errors       = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus1      = trim($_POST['kathmandu'] ?? '');
    $bus2      = trim($_POST['pokhara'] ?? '');
     $bus3      = trim($_POST['chitwan'] ?? '');
      $bus4     = trim($_POST['dharan'] ?? '');
       $bus5   = trim($_POST['butwal'] ?? '');
    $bus_id    = trim($_POST['bus'] ?? '');
    $city_id = trim($_POST['city'] ?? '');

    if ($bus1 === '' || mb_strlen($bus1) > 100) {
        $errors[] = 'bus 1 is required (max 100 characters).';
    }
    if ($bus2 === '' || mb_strlen($bus2) > 100) {
        $errors[] = 'bus 2 is required (max 100 characters).';
    }
    if ($bus3 === '' || mb_strlen($bus3) > 100) {
        $errors[] = 'bus 3 is required (max 100 characters).';
    }
    if ($bus4=== '' || mb_strlen($bus4) > 100) {
        $errors[] = 'bus 4 is required (max 100 characters).';
    }
    if ($bus5 === '' || mb_strlen($bus5) > 100) {
        $errors[] = 'bus 5 is required (max 100 characters).';
    }
    if (!in_array($category, $categories, true)) {
        $errors[] = 'Please select a valid category.';
    }
   
    if (!is_numeric($city_id) || $city_id < 0) {
        $errors[] = 'Number Field must be a valid number of 0 or more.';
    }

   
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO items_table (bus1, bus2,bus3,bus4,bus5, city_id)
             VALUES (?, ?, ?, ?)'
        );
        /
        $stmt->execute([$bus1, bus2,bus3,bus4,bus5, city_id]);

        
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CHANGE: update page title -->
    <title>buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <!-- CHANGE: update heading -->
            <h1>bus</h1>
            <a href="index.php" class="btn btn-cancel">Back to List</a>
        </header>

        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    
                    <label for="bus1">bus 1</label>
                    <input type="text" id="bus1" name="bus1"
                           value="<?= htmlspecialchars($bus1) ?>" required>
                </div>

                <div class="form-group">
               
                    <label for="bus2">bus2</label>
                    <input type="text" id="bus2" name="bus2"
                           value="<?= htmlspecialchars($bus22) ?>" required>
                </div>

                <div class="form-group">
                                     <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                         
                            <option value="<?= htmlspecialchars($cat) ?>"
                                <?= ($category === $cat) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                 
                    <label for="number_field">Number Field</label>
                    <input type="number" step="0.01" min="0" id="number_field" name="number_field"
                           value="<?= htmlspecialchars($number_field) ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Add Item</button>
        </form>
    </div>
</body>
</html>