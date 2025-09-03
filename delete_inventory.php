<?php
// delete_inventory.php - Delete an inventory item
include 'db.php';
$id = $_POST['id'] ?? 0;
$sql = "DELETE FROM inventory_items WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
echo json_encode(['success' => $stmt->affected_rows > 0]);
?>
