<?php
$conn = new mysqli("localhost", "root", "", "aictelab");
$id = intval($_GET['id']);

$result = $conn->query("SELECT approved FROM company_info WHERE id = $id");
$row = $result->fetch_assoc();

echo json_encode(['approved' => $row['approved']]);
?>
