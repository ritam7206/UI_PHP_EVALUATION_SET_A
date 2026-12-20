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
if (!$id || $id < 1) {
    set_flash('danger', 'Invalid plant selected.');
    header('Location: dashboard.php');
    exit;
}

$statement = $conn->prepare('DELETE FROM plants WHERE id = ?');
$statement->bind_param('i', $id);
$statement->execute();
$deleted = $statement->affected_rows;
$statement->close();

set_flash($deleted ? 'success' : 'warning', $deleted ? 'Plant deleted successfully.' : 'That plant was not found.');
header('Location: dashboard.php');
exit;
