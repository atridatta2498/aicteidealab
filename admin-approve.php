<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet" />
    <style>
        

        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 28px;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .logout-btn {
            background: var(--primary-color);
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0; background: #fafafa; color: #333;
        }
        header, footer {
            background-color: #34495e;
            color: #ecf0f1;
            padding: 15px 20px;
            text-align: center;
            font-weight: 600;
            letter-spacing: 1px;
        }
        main {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px 40px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h2 {
            margin-top: 0;
        }
        /* Your existing animation and table styles */
        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            80% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); }
        }
        @keyframes slideFadeIn {
            0% { opacity: 0; transform: translateY(-20px) scale(0.9); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .success-pop {
            animation: slideFadeIn 0.6s ease-out;
            background: #2ecc71;
            color: white;
            padding: 14px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin: 20px auto;
            text-align: center;
            width: fit-content;
            max-width: 95%;
        }
        .pop-in {
            animation: popIn 0.5s ease-out;
            background: #f1c40f;
            color: black;
            padding: 14px 24px;
            border-radius: 8px;
            text-align: center;
            width: fit-content;
            max-width: 95%;
            margin: 20px auto;
        }
        .table-container {
            overflow-x: auto;
            width: 100%;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 600px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        @media (max-width: 768px) {
            table {
                font-size: 13px;
                min-width: unset;
            }
            .success-pop, .pop-in {
                font-size: 14px;
            }
        }
        a.approve-btn {
            color: white;
            background: #27ae60;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        a.approve-btn:hover {
            background: #219150;
        }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?><br><br><br><br>
<main>



<?php
require 'mail/PHPMailer/Exception.php';
require 'mail/PHPMailer/PHPMailer.php';
require 'mail/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}

// Handle approval request
if (isset($_GET['approve_id'])) {
    $id = intval($_GET['approve_id']);

    $stmt = $conn->prepare("SELECT * FROM company_info WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        if ($user['approved'] == 0) {
            // Update approval status
            $stmt = $conn->prepare("UPDATE company_info SET approved = 1 WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'atridatta.cse@gmail.com';
                    $mail->Password = 'wghz drgi tzww uigg'; // Use App password
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;

                    $mail->setFrom('atridatta.cse@gmail.com', 'AICTE Lab');
                    $mail->addAddress($user['email'], $user['contact_name']);
                    $mail->Subject = 'Your Company Registration Has Been Approved';
                    $mail->Body = "Dear {$user['contact_name']},\n\nYour company registration for \"{$user['company_name']}\" has been approved.\n\nRegards,\nAICTE Lab";

                    $mail->send();
                    echo "<div class='success-pop'>Client approved and email sent successfully.</div>";
                } catch (Exception $e) {
                    echo "<p style='color:red;'>Approval saved, but email failed: " . $mail->ErrorInfo . "</p>";
                }
            } else {
                echo "<p style='color:red;'>Database update failed.</p>";
            }
            $stmt->close();
        } else {

              $gstid = isset($_POST['gstid']) ? trim($_POST['gstid']) : '';
              $gst_proof_path = isset($_POST['gst_proof_path']) ? trim($_POST['gst_proof_path']) : '';
            $gstid_valid = preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i', $gstid);
            $gstproof_valid = !empty($gstproof);

            if ($gstid_valid && $gstproof_valid) {
                header("Location: process.php?id=" . urlencode($id));
                exit;
            }
        }
    } else {
        echo "<p style='color:red;'>Invalid company ID.</p>";
    }
}

// Table renderer
function renderTable($result, $isPending = false) {
    echo "<div class='table-container'>";
    echo "<table>";
    echo "<tr>
        <th>ID</th>
        <th>Company Name</th>
        <th>Contact Name</th>
        <th>Email</th>
        <th>GSTIN</th>
        <th>GST Proof</th>";
    if ($isPending) echo "<th>Action</th>";
    echo "</tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['contact_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['gstid']) . "</td>";

        $proofPath = htmlspecialchars($row['gst_proof_path']);
        if (!empty($proofPath) && file_exists($proofPath)) {
            $fileName = basename($proofPath);
            echo "<td><a href='$proofPath' download='$fileName' target='_blank'>Download</a></td>";
        } else {
            echo "<td style='color:red;'>Not Provided</td>";
        }

        if ($isPending) {
            echo "<td><a class='approve-btn' href='?approve_id={$row['id']}'>Approve</a></td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    echo "</div>";
}

// Display Pending Approvals
echo "<h2 style='color:#e67e22;'>Pending Approvals</h2>";
$result_pending = $conn->query("SELECT * FROM company_info WHERE approved = 0");
if ($result_pending->num_rows > 0) {
    renderTable($result_pending, true);
} else {
    echo "<div class='pop-in'>No pending approvals.</div>";
}

// Display Approved Companies
echo "<h2 style='color:#2ecc71;'>Approved Companies</h2>";
$result_approved = $conn->query("SELECT * FROM company_info WHERE approved = 1");
if ($result_approved->num_rows > 0) {
    renderTable($result_approved, false);
} else {
    echo "<div class='pop-in'>No approved companies.</div>";
}

$conn->close();
?>


<div class="btn-container">
            
            <a href="admin-dashboard.php" class="btn logout-btn">Back</a>
        </div>
</main>
<?php include('includes/footer.php'); ?>
</body>
</html>
