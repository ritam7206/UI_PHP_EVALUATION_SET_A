<?php
require_once 'helpers.php';
require_login();
require_once 'db.php';

$columns = [
    'Plant Name' => 'plant_name',
    'Botanical Name' => 'botanical_name',
    'Plant Category' => 'plant_category',
    'Selling Price' => 'selling_price',
    'Available Quantity' => 'available_quantity',
    'Sunlight Requirement' => 'sunlight_requirement',
    'Watering Frequency' => 'watering_frequency',
    'Supplier Email' => 'supplier_email',
    'Added Date' => 'added_date',
];
$result = $conn->query(
    'SELECT plant_name, botanical_name, plant_category, selling_price, available_quantity,
            sunlight_requirement, watering_frequency, supplier_email, added_date
     FROM plants ORDER BY id'
);

$lines = ['GreenLeaf Plant Inventory', ''];
$lines[] = 'Table headings: ' . implode(' | ', array_keys($columns));
$lines[] = str_repeat('-', 84);
$hasRows = false;
while ($row = $result->fetch_assoc()) {
    $hasRows = true;
    foreach ($columns as $heading => $column) {
        $wrapped = wordwrap($heading . ': ' . (string) $row[$column], 84, "\n", true);
        foreach (explode("\n", $wrapped) as $line) {
            $lines[] = $line;
        }
    }
    $lines[] = str_repeat('-', 84);
}
if (!$hasRows) {
    $lines[] = 'No plant records are currently available.';
}

$pages = array_chunk($lines, 52);
$pageObjectIds = [];
$objectCount = 3 + count($pages) * 2;
for ($pageIndex = 0; $pageIndex < count($pages); $pageIndex++) {
    $pageObjectIds[] = 5 + $pageIndex * 2;
}

$objects = [];
$objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
$objects[2] = '<< /Type /Pages /Kids [' . implode(' ', array_map(
    static fn (int $id): string => $id . ' 0 R',
    $pageObjectIds
)) . '] /Count ' . count($pages) . ' >>';
$objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>';

foreach ($pages as $pageIndex => $pageLines) {
    $pageObjectId = 5 + $pageIndex * 2;
    $contentObjectId = $pageObjectId - 1;
    $content = "BT\n/F1 8 Tf\n42 750 Td\n";
    foreach ($pageLines as $lineIndex => $line) {
        $encodedLine = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $line);
        if ($encodedLine === false) {
            $encodedLine = preg_replace('/[^\x20-\x7E]/', '?', $line);
        }
        $escapedLine = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $encodedLine);
        if ($lineIndex > 0) {
            $content .= "0 -13 Td\n";
        }
        $content .= '(' . $escapedLine . ") Tj\n";
    }
    $content .= "ET\n";
    $objects[$contentObjectId] = '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . 'endstream';
    $objects[$pageObjectId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] '
        . '/Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObjectId . ' 0 R >>';
}

ksort($objects);
$pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
$offsets = [0];
for ($objectId = 1; $objectId <= $objectCount; $objectId++) {
    $offsets[$objectId] = strlen($pdf);
    $pdf .= $objectId . " 0 obj\n" . $objects[$objectId] . "\nendobj\n";
}
$xrefOffset = strlen($pdf);
$pdf .= "xref\n0 " . ($objectCount + 1) . "\n";
$pdf .= "0000000000 65535 f \n";
for ($objectId = 1; $objectId <= $objectCount; $objectId++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$objectId]);
}
$pdf .= "trailer\n<< /Size " . ($objectCount + 1) . " /Root 1 0 R >>\n";
$pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="greenleaf_plants.pdf"');
header('Content-Length: ' . strlen($pdf));
header('X-Content-Type-Options: nosniff');
echo $pdf;
