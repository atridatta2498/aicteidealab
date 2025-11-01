<?php
$conn = new mysqli("localhost", "root", "root", "aicte");

// Save company info
$stmt = $conn->prepare("INSERT INTO company_info (company_name, contact_person, email, phone) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $_POST['company_name'], $_POST['contact_person'], $_POST['email'], $_POST['phone']);
$stmt->execute();
$company_id = $stmt->insert_id;
$stmt->close();

// Update equipment records
$ids = $_POST['equipment_id'];
$costs = $_POST['cost_per_unit'];
$remarks = $_POST['remarks'];
$date = date('Y-m-d');

for ($i = 0; $i < count($ids); $i++) {
    $stmt = $conn->prepare("UPDATE equipment SET cost_per_unit = ?, remarks = ?, company_id = ?, submission_date = ? WHERE id = ?");
    $stmt->bind_param("dsisi", $costs[$i], $remarks[$i], $company_id, $date, $ids[$i]);
    $stmt->execute();
}
echo "Submission successful.";
?>
