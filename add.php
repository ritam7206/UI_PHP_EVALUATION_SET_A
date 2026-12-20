<?php
require_once 'helpers.php';
require_login();
$flash = take_flash();
$values = [
    'plant_name' => '',
    'botanical_name' => '',
    'plant_category' => '',
    'selling_price' => '',
    'available_quantity' => '',
    'sunlight_requirement' => '',
    'watering_frequency' => '',
    'supplier_email' => '',
    'added_date' => date('Y-m-d'),
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add plant | GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="auth-page">
<main class="container py-5">
    <div class="form-card card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <a class="brand text-decoration-none" href="dashboard.php">GreenLeaf</a>
            <h1 class="h3 mt-3 mb-4">Add a plant</h1>
            <?php if ($flash): ?><div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>
            <form method="post" action="insert.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <?php require 'plant_fields.php'; ?>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success" type="submit">Save plant</button>
                    <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
