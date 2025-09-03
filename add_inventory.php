<?php
// add_inventory.php - Add a new inventory item
include 'db.php';
$name = $_POST['name'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? 0;
$price = $_POST['price'] ?? 0;
$sql = "INSERT INTO inventory_items (name, category, quantity, price) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssii', $name, $category, $quantity, $price);
$stmt->execute();
echo json_encode(['success' => $stmt->affected_rows > 0]);
?>

