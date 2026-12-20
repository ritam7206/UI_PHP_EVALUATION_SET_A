<?php
require_once 'helpers.php';
require_login();
require_once 'db.php';

$result = $conn->query(
    'SELECT id, plant_name, botanical_name, plant_category, selling_price, available_quantity,
            sunlight_requirement, watering_frequency, supplier_email, added_date
     FROM plants ORDER BY id DESC'
);
$plants = $result->fetch_all(MYSQLI_ASSOC);
$flash = take_flash();
$showWelcome = !empty($_SESSION['show_welcome']);
unset($_SESSION['show_welcome']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">GreenLeaf</a>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-light btn-sm" href="generate_pdf.php">Generate PDF</a>
            <a class="btn btn-outline-light btn-sm" href="generate_csv.php">Generate Excel (CSV)</a>
            <a class="btn btn-light btn-sm text-success" href="add.php">Add Plant</a>
            <a class="btn btn-dark btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?> alert-dismissible fade show" role="alert">
            <?= h($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <section id="plantCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Indoor Plants"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="1" aria-label="Flowering Plants"></button>
            <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="2" aria-label="Outdoor Plants"></button>
        </div>
        <div class="carousel-inner rounded-3">
            <div class="carousel-item active">
                <img src="images/indoor_plants.jpg" class="d-block w-100 carousel-image" alt="Indoor plants">
                <div class="carousel-caption"><h2>Indoor Plants</h2></div>
            </div>
            <div class="carousel-item">
                <img src="images/flowering_plants.jpg" class="d-block w-100 carousel-image" alt="Flowering plants">
                <div class="carousel-caption"><h2>Flowering Plants</h2></div>
            </div>
            <div class="carousel-item">
                <img src="images/outdoor_plants.jpg" class="d-block w-100 carousel-image" alt="Outdoor plants">
                <div class="carousel-caption"><h2>Outdoor Plants</h2></div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#plantCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#plantCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span>
        </button>
    </section>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h1 class="h2 mb-1">Plant inventory</h1>
            <p class="text-secondary mb-0">Manage your nursery plants, <?= h($_SESSION['user_name'] ?? 'GreenLeaf user') ?>.</p>
        </div>
        <a class="btn btn-success" href="add.php">Add a plant</a>
    </div>

    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-hover align-middle mb-0 plant-table">
            <thead>
                <tr>
                    <th scope="col">Plant name</th>
                    <th scope="col">Botanical name</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Sunlight</th>
                    <th scope="col">Watering</th>
                    <th scope="col">Supplier email</th>
                    <th scope="col">Added date</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$plants): ?>
                <tr><td class="text-center py-4" colspan="10">No plants yet. Add your first plant to get started.</td></tr>
            <?php else: ?>
                <?php foreach ($plants as $plant): ?>
                    <tr>
                        <td><?= h($plant['plant_name']) ?></td>
                        <td><em><?= h($plant['botanical_name']) ?></em></td>
                        <td><?= h($plant['plant_category']) ?></td>
                        <td><?= h(number_format((float) $plant['selling_price'], 2)) ?></td>
                        <td><?= h((string) $plant['available_quantity']) ?></td>
                        <td><?= h($plant['sunlight_requirement']) ?></td>
                        <td><?= h($plant['watering_frequency']) ?></td>
                        <td><?= h($plant['supplier_email']) ?></td>
                        <td><?= h($plant['added_date']) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-success" href="edit.php?id=<?= (int) $plant['id'] ?>">Edit</a>
                            <form class="d-inline" method="post" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this plant?');">
                                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $plant['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php if ($showWelcome): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="welcomeToast" class="toast text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">Welcome, <?= h($_SESSION['user_name'] ?? 'GreenLeaf user') ?>! Welcome to GreenLeaf.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($showWelcome): ?>
<script>
    new bootstrap.Toast(document.getElementById('welcomeToast'), { delay: 5000 }).show();
</script>
<?php endif; ?>
</body>
</html>
