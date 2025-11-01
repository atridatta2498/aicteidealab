<?php
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

    $message = "";
    $message_class = "";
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
        header("Location: 3.php?company_id=$company_id");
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
    $gstid = isset($_POST['gstid']) ? trim($_POST['gstid']) : '';
     

    // File upload processing
    if (isset($_FILES['gst_proof']) && $_FILES['gst_proof']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp_path = $_FILES['gst_proof']['tmp_name'];
        $file_name = basename($_FILES['gst_proof']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($file_ext, $allowed_exts)) {
            die("Invalid file type. Only PDF, JPG, JPEG, and PNG are allowed.");
        }

        $safe_file_name = uniqid("gst_") . "." . $file_ext;
        $file_dest_path = $upload_dir . $safe_file_name;

        if (move_uploaded_file($file_tmp_path, $file_dest_path)) {
            $gst_proof_path = $file_dest_path;

            $company = checkApprovalByCompanyName($conn, $company_name);
            if ($company) {
                if ($company['approved'] == 1) {
                    header("Location: 4.php?company_id=" . $company['id']);
                    exit;
                } else {
                    echo "<h3>Your company registration is still pending admin approval. Please wait.</h3>";
                }
            } else {
                $stmt = $conn->prepare("INSERT INTO company_info (company_name, contact_name, email, phone, gstid, gst_proof_path, approved) VALUES (?, ?, ?, ?, ?, ?, 0)");
                if (!$stmt) {
                    die("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param("ssssss", $company_name, $contact_name, $email, $phone, $gstid, $gst_proof_path);

                if ($stmt->execute()) {
                    $new_company_id = $conn->insert_id;
                    header("Location: 3.php?company_id=$new_company_id");
                    exit;
                } else {
                    echo "Error inserting company: " . $stmt->error;
                }
                $stmt->close();
            }
        } else {
            die("File upload failed. Please try again.");
        }
    } else {
        echo "Please upload a valid GST proof file.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <title>Company Information Form</title><br><br><br><Br>
          <script>
        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable specific key combinations
        document.addEventListener('keydown', function(e) {
            // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) || (e.ctrlKey && e.keyCode == 85)) {
                e.preventDefault();
            }
        });
    </script>
    <style>
        :root {
            --primary-color: #3498db; /* New primary color */
            --secondary-color: #2ecc71; /* New secondary color */
            --accent-color: #e74c3c; /* New accent color */
            --text-color: #2c3e50; /* New text color */
            --bg-color: #ecf0f1; /* New background color */
        }
input[type="text"] {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    box-sizing: border-box;
    border: 2px solid #ccc;
    border-radius: 4px;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 5px rgba(33, 150, 243, 0.5);
}
  
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
             font-family: "Inter", sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;

            margin: 0;
            padding-bottom: 40px;
        }

    

        .form-container {
            max-width: 500px;
            width: 90%;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .form-container h2 {
            color: transparent; /* Make text transparent */
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color), var(--primary-color));
            -webkit-background-clip: text; /* For Safari */
            background-clip: text; /* Standard syntax */
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }

        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="tel"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
        }
        input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); /* Apply gradient */
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color)); /* Change gradient on hover */
        }

        .footer {
             background: linear-gradient(135deg, var(--accent-color),var(--secondary-color), var(--primary-color));
            color: white;
            font-weight:700;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .form-container {
                width: 95%;
                margin: 20px auto;
                padding: 20px;
            }

            input {
                padding: 8px;
                font-size: 14px;
                width: 90%; /* Reduced width for mobile */
                margin: 0 auto;
                display: block;
            }

            button {
                align:center;
                padding: 10px;
                font-size: 14px;
                margin:10px;
                width: 90%; /* Match input width */
                margin: 0 auto;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                width: 100%;
                margin: 10px auto;
                border-radius: 0;
                padding: 15px;
            }

            input {
                width: 85%; /* Even smaller width for very small screens */
            }

            button {
                width: 85%;
            }
        }
    </style>
    
</head>
<body>
  <?php include("includes/header.php"); ?>
  <link rel="icon" href="https://res.cloudinary.com/dqe4ld4cx/image/upload/v1693810335/SVEC_logo_dyjxrl.png" type="image/x-icon">
    <div class="form-container">
        <h2>Company Information</h2>
        <script>
            // Individual field validation functions
            function validateCompanyName(input) {
                return input.value.match(/^[a-zA-Z0-9\s\.,&'\-]{3,100}$/);
            }

            function validateContactName(input) {
                return input.value.match(/^[a-zA-Z\s\.-]{2,50}$/);
            }

            function validateEmail(input) {
                const emailPattern = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
                return input.value.match(emailPattern);
            }

            function validatePhone(input) {
                return input.value.match(/^[0-9]{10}$/);
            }

            // Real-time validation for individual fields
            document.getElementById('company_name').addEventListener('blur', function() {
                if (!validateCompanyName(this)) {
                    showError(this, 'Please enter a valid company name (3-100 characters)');
                }
            });

            document.getElementById('name').addEventListener('blur', function() {
                if (!validateContactName(this)) {
                    showError(this, 'Please enter a valid contact name');
                }
            });

            document.getElementById('email').addEventListener('blur', function() {
                if (!validateEmail(this)) {
                    showError(this, 'Please enter a valid email address');
                }
            });

            document.getElementById('phone').addEventListener('blur', function() {
                if (!validatePhone(this)) {
                    showError(this, 'Please enter a valid 10-digit phone number');
                }
            });

            // Form submission validation
            function validateForm() {
                const fields = [
                    { id: 'company_name', validate: validateCompanyName, message: 'Please enter a valid company name (3-100 characters)' },
                    { id: 'name', validate: validateContactName, message: 'Please enter a valid contact name' },
                    { id: 'email', validate: validateEmail, message: 'Please enter a valid email address' },
                    { id: 'phone', validate: validatePhone, message: 'Please enter a valid 10-digit phone number' }
                ];

                // Clear all previous errors
                clearAllErrors();

                // Check each field until first error is found
                for (const field of fields) {
                    const input = document.getElementById(field.id);
                    if (!field.validate(input)) {
                        showError(input, field.message);
                        input.focus();
                        return false; // Stop validation after first error
                    }
                }

                return true;
            }

            function clearAllErrors() {
                document.querySelectorAll('.error-message').forEach(error => error.remove());
                document.querySelectorAll('input').forEach(input => {
                    input.classList.remove('invalid');
                });
            }

            // Update individual field validation to also clear other errors
            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('blur', function() {
                    clearAllErrors();
                    switch(this.id) {
                        case 'company_name':
                            if (!validateCompanyName(this)) {
                                showError(this, 'Please enter a valid company name (3-100 characters)');
                            }
                            break;
                        case 'name':
                            if (!validateContactName(this)) {
                                showError(this, 'Please enter a valid contact name');
                            }
                            break;
                        case 'email':
                            if (!validateEmail(this)) {
                                showError(this, 'Please enter a valid email address');
                            }
                            break;
                        case 'phone':
                            if (!validatePhone(this)) {
                                showError(this, 'Please enter a valid 10-digit phone number');
                            }
                            break;
                    }
                });
            });
            function showError(input, message) {
                const errorDiv = input.nextElementSibling;
                if (!errorDiv || !errorDiv.classList.contains('error-message')) {
                    const div = document.createElement('div');
                    div.className = 'error-message';
                    div.textContent = message;
                    input.parentNode.insertBefore(div, input.nextSibling);
                } else {
                    errorDiv.textContent = message;
                }
                input.classList.add('invalid');
            }

            // Clear error on input
            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('input', function() {
                    const errorDiv = this.nextElementSibling;
                    if (errorDiv && errorDiv.classList.contains('error-message')) {
                        errorDiv.remove();
                    }
                    this.classList.remove('invalid');
                });
            });
        </script>

        <style>
            .error-message {
                color: #dc3545;
                font-size: 12px;
                margin-top: 5px;
                display: block;
            }

            input.invalid {
                border-color: #dc3545;
                background-color: #fff8f8;
            }

            input.invalid:focus {
                box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
            }
        </style>
    
    

    <?php if ($message): ?>
        <div class="message <?php echo htmlspecialchars($message_class); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
        <!-- Update form tag -->
        <form action="" method="POST"  onsubmit="return validateForm()" novalidate  enctype="multipart/form-data">
            <div class="form-group">
                <label for="company_name">Company Name:</label>
                <input type="text" id="company_name" name="company_name" required>
            </div>

            <div class="form-group">
                <label for="name">Contact Person Name:</label>
                <input type="text" id="name" name="contact_name" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            
            <div class="form-group">
                <label for="phone">GSTIN ID:</label>
                <input type="text" id="gstid" name="gstid" required maxlength="15" />
            </div>

            
            <div class="form-group">
                <label for="gst_proof">GST Proof (PDF/Image) *</label>
                <input type="file" id="gst_proof" name="gst_proof" accept=".pdf, image/*" required />
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
    </div>
   <?php include('includes/footer.php'); ?>
</body>
</html>
       
