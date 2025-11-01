<?php
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function checkApprovalByCompanyName($conn, $company_name) {
    $stmt = $conn->prepare("SELECT id, approved FROM company_info WHERE company_name = ?");
    $stmt->bind_param("s", $company_name);
    $stmt->execute();
    $stmt->bind_result($id, $approved);
    if ($stmt->fetch()) {
        $stmt->close();
        return ['id' => $id, 'approved' => $approved];
    }
    $stmt->close();
    return null;
}

// Check if company_id is in URL (for status check)
$company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;
if ($company_id > 0) {
    $stmt = $conn->prepare("SELECT approved, company_name FROM company_info WHERE id = ?");
    $stmt->bind_param("i", $company_id);
    $stmt->execute();
    $stmt->bind_result($approved, $company_name);
    $stmt->fetch();
    $stmt->close();

    if ($approved == 1) {
        // Redirect to 2.php only once here
        header("Location: 2.php?company_id=$company_id");
        exit;
    } else {
        echo "<h2>Your company '{$company_name}' registration is pending admin approval.</h2>";
        echo "<p>This page will refresh every 5 seconds.</p>";
        echo '<script>setTimeout(function(){ window.location.reload(); }, 5000);</script>';
        exit;
    }
}

// Handle form submission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = isset($_POST['company_name']) ? trim($_POST['company_name']) : '';
    $contact_name = isset($_POST['contact_name']) ? trim($_POST['contact_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

    if ($company_name && $contact_name && $email && $phone) {
        $company = checkApprovalByCompanyName($conn, $company_name);
        if ($company) {
            if ($company['approved'] == 1) {
                // Redirect to 2.php if approved
                header("Location: 2.php?company_id=" . $company['id']);
                exit;
            } else {
                echo "<h3>Your company registration is still pending admin approval. Please wait.</h3>";
            }
        } else {
            // Insert new record
            $stmt = $conn->prepare("INSERT INTO company_info (company_name, contact_name, email, phone, approved) VALUES (?, ?, ?, ?, 0)");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ssss", $company_name, $contact_name, $email, $phone);
            if ($stmt->execute()) {
                $new_company_id = $conn->insert_id;
                // Redirect to same page with company_id GET to avoid form resubmission loop
                header("Location: 1.php?company_id=$new_company_id");
                exit;
            } else {
                echo "Error inserting company: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        echo "All fields are required.";
    }
}
?>

<!-- Registration Form -->
<form method="POST" action="">
    <label>Company Name:</label><br>
    <input type="text" name="company_name" required><br><br>

    <label>Contact Person Name:</label><br>
    <input type="text" name="contact_name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone" required maxlength="10"><br><br>

    <button type="submit">Submit</button>
</form>
