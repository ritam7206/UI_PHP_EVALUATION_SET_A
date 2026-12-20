<?php
require_once 'helpers.php';
require_login();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
verify_csrf_token();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$plant = [];
foreach ([
    'plant_name',
    'botanical_name',
    'plant_category',
    'selling_price',
    'available_quantity',
    'sunlight_requirement',
    'watering_frequency',
    'supplier_email',
    'added_date',
] as $field) {
    $plant[$field] = trim($_POST[$field] ?? '');
}

$price = filter_var($plant['selling_price'], FILTER_VALIDATE_FLOAT);
$quantity = filter_var($plant['available_quantity'], FILTER_VALIDATE_INT);
$date = DateTime::createFromFormat('Y-m-d', $plant['added_date']);
$validDate = $date && $date->format('Y-m-d') === $plant['added_date'];
$valid = $id && $id > 0 && !in_array('', $plant, true)
    && $price !== false && $price >= 0
    && $quantity !== false && $quantity >= 0
    && filter_var($plant['supplier_email'], FILTER_VALIDATE_EMAIL)
    && $validDate;

if (!$valid) {
    set_flash('danger', 'Enter valid information in every plant field.');
    header('Location: ' . ($id ? 'edit.php?id=' . $id : 'dashboard.php'));
    exit;
}

$statement = $conn->prepare(
    'UPDATE plants
     SET plant_name = ?, botanical_name = ?, plant_category = ?, selling_price = ?, available_quantity = ?,
         sunlight_requirement = ?, watering_frequency = ?, supplier_email = ?, added_date = ?
     WHERE id = ?'
);
$statement->bind_param(
    'sssdissssi',
    $plant['plant_name'],
    $plant['botanical_name'],
    $plant['plant_category'],
    $price,
    $quantity,
    $plant['sunlight_requirement'],
    $plant['watering_frequency'],
    $plant['supplier_email'],
    $plant['added_date'],
    $id
);
$statement->execute();
$statement->close();

set_flash('success', 'Plant updated successfully.');
header('Location: dashboard.php');
exit;
