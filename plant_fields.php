<?php
if (!isset($values) || !is_array($values)) {
    http_response_code(404);
    exit;
}

$fields = [
    'plant_name' => ['Plant name', 'text'],
    'botanical_name' => ['Botanical name', 'text'],
    'plant_category' => ['Plant category', 'text'],
    'selling_price' => ['Selling price', 'number'],
    'available_quantity' => ['Available quantity', 'number'],
    'sunlight_requirement' => ['Sunlight requirement', 'text'],
    'watering_frequency' => ['Watering frequency', 'text'],
    'supplier_email' => ['Supplier email', 'email'],
    'added_date' => ['Added date', 'date'],
];
foreach ($fields as $name => [$label, $type]):
    $step = $type === 'number' && $name === 'selling_price' ? '0.01' : ($type === 'number' ? '1' : null);
?>
<div class="mb-3">
    <label class="form-label" for="<?= h($name) ?>"><?= h($label) ?></label>
    <input
        class="form-control"
        id="<?= h($name) ?>"
        name="<?= h($name) ?>"
        type="<?= h($type) ?>"
        value="<?= h((string) ($values[$name] ?? '')) ?>"
        <?= $step !== null ? 'step="' . h($step) . '"' : '' ?>
        <?= $name === 'available_quantity' ? 'min="0"' : '' ?>
        <?= $name === 'selling_price' ? 'min="0"' : '' ?>
        required
    >
</div>
<?php endforeach; ?>
