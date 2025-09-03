<?php
// update_inventory.php - Update an inventory item
include 'db.php';
$id = $_POST['id'] ?? 0;
$name = $_POST['name'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? 0;
$price = $_POST['price'] ?? 0;
$sql = "UPDATE inventory_items SET name=?, category=?, quantity=?, price=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssiii', $name, $category, $quantity, $price, $id);
$stmt->execute();
echo json_encode(['success' => $stmt->affected_rows > 0]);
?>
