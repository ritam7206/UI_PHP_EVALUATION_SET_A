<?php
require_once 'helpers.php';
require_login();
require_once 'db.php';

$columns = [
    'plant_name' => 'Plant Name',
    'botanical_name' => 'Botanical Name',
    'plant_category' => 'Plant Category',
    'selling_price' => 'Selling Price',
    'available_quantity' => 'Available Quantity',
    'sunlight_requirement' => 'Sunlight Requirement',
    'watering_frequency' => 'Watering Frequency',
    'supplier_email' => 'Supplier Email',
    'added_date' => 'Added Date',
];
$result = $conn->query(
    'SELECT plant_name, botanical_name, plant_category, selling_price, available_quantity,
            sunlight_requirement, watering_frequency, supplier_email, added_date
     FROM plants ORDER BY id'
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="greenleaf_plants.csv"');
header('X-Content-Type-Options: nosniff');

$output = fopen('php://output', 'w');
if ($output === false) {
    throw new RuntimeException('Unable to open CSV output stream.');
}
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, array_values($columns));

while ($row = $result->fetch_assoc()) {
    $values = [];
    foreach (array_keys($columns) as $column) {
        $value = (string) $row[$column];
        if (preg_match('/^[\t\r\n ]*[=+\-@]/', $value)) {
            $value = "'" . $value;
        }
        $values[] = $value;
    }
    fputcsv($output, $values);
}

fclose($output);
