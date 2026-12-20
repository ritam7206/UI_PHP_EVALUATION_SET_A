<?php
require_once 'helpers.php';
require_login();
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('danger', 'Invalid plant selected.');
    header('Location: dashboard.php');
    exit;
}

$statement = $conn->prepare(
    'SELECT plant_name, botanical_name, plant_category, selling_price, available_quantity,
            sunlight_requirement, watering_frequency, supplier_email, added_date
     FROM plants WHERE id = ?'
);
$statement->bind_param('i', $id);
$statement->execute();
$result = $statement->get_result();
$values = $result->fetch_assoc();
$statement->close();

if (!$values) {
    set_flash('danger', 'That plant could not be found.');
    header('Location: dashboard.php');
    exit;
}
$flash = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit plant | GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body class="auth-page">
<main class="container py-5">
    <div class="form-card card shadow-sm mx-auto">
        <div class="card-body p-4 p-md-5">
            <a class="brand text-decoration-none" href="dashboard.php">GreenLeaf</a>
            <h1 class="h3 mt-3 mb-4">Edit plant</h1>
            <?php if ($flash): ?><div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>
            <form method="post" action="update.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <?php require 'plant_fields.php'; ?>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success" type="submit">Save changes</button>
                    <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
