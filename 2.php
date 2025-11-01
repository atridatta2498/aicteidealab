<?php
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;

if ($company_id <= 0) {
    die("Invalid company ID.");
}

// Fetch data from company_info
$stmt = $conn->prepare("SELECT company_name, contact_name, email, phone, approved FROM company_info WHERE id = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$stmt->bind_result($company_name, $contact_name, $email, $phone, $approved);
$stmt->fetch();
$stmt->close();

if ($approved != 1) {
    die("Company not approved yet.");
}

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gstid = isset($_POST['gstid']) ? trim($_POST['gstid']) : '';

    if ($gstid) {
        // Insert combined data into company_info1
        $stmt = $conn->prepare("INSERT INTO company_info1 (company_id, company_name, contact_name, email, phone, gstid) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("isssss", $company_id, $company_name, $contact_name, $email, $phone, $gstid);

        if ($stmt->execute()) {
            echo "<h2>Company full information submitted successfully!</h2>";
        } else {
            echo "Error inserting into company_info1: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "GST ID is required.";
    }
}
?>

<!-- Form for extra fields (from 2.php) -->
<h2>Provide Additional Company Details</h2>
<form method="POST">
    <label>GST ID:</label><br>
    <input type="text" name="gstid" required><br><br>

    <button type="submit">Submit</button>
</form>
