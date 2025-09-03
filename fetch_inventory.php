<?php
// fetch_inventory.php - Get all inventory items
include 'db.php';
$result = $conn->query("SELECT * FROM inventory_items ORDER BY id ASC");
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}
echo json_encode($items);
?>
