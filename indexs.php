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
    
    
    <?php
    // DB connection parameters
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "aictelab";

    $message = "";
    $message_class = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Connect to DB
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }

        // Sanitize inputs
        $company_name = $conn->real_escape_string(trim($_POST['company_name']));
        $contact_name = $conn->real_escape_string(trim($_POST['contact_name']));
        $email = $conn->real_escape_string(trim($_POST['email']));
        $phone = $conn->real_escape_string(trim($_POST['phone']));
        $gstin = $conn->real_escape_string(trim($_POST['gstin']));

        // Validate required fields server-side (basic)
        if (empty($company_name) || empty($contact_name) || empty($email) || empty($phone) || empty($gstin)) {
            $message = "Please fill in all required fields.";
            $message_class = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format.";
            $message_class = "error";
        } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
            $message = "Phone number must be 10 digits.";
            $message_class = "error";
        } elseif (!isset($_FILES['gst_proof']) || $_FILES['gst_proof']['error'] !== UPLOAD_ERR_OK) {
            $message = "Please upload your GST proof file.";
            $message_class = "error";
        } else {
            // File upload handling
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $file_tmp = $_FILES['gst_proof']['tmp_name'];
            $file_name = basename($_FILES['gst_proof']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($file_ext, $allowed_ext)) {
                $message = "Invalid file type. Allowed: PDF, JPG, JPEG, PNG, GIF.";
                $message_class = "error";
            } elseif ($_FILES['gst_proof']['size'] > 5 * 1024 * 1024) { // 5MB max
                $message = "File size exceeds 5MB limit.";
                $message_class = "error";
            } else {
                $new_file_name = $target_dir . time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file_name);

                if (move_uploaded_file($file_tmp, $new_file_name)) {
                    // Insert into database
                    // After file upload success and sanitization...
$stmt = $conn->prepare("INSERT INTO company_info (company_name, contact_name, email, phone, gstin, gst_proof_path, approved) VALUES (?, ?, ?, ?, ?, ?, 0)");
$stmt->bind_param("ssssss", $company_name, $contact_name, $email, $phone, $gstin, $target_file);


                    if ($stmt->execute()) {
                        $message = "Form submitted successfully!";
                        $message_class = "success";
                    } else {
                        $message = "Database error: " . $stmt->error;
                        $message_class = "error";
                    }
                    $stmt->close();
                } else {
                    $message = "Failed to upload the file.";
                    $message_class = "error";
                }
            }
        }
        $conn->close();
    }
    ?>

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
                <input type="text" id="gstin" name="gstin" required maxlength="15" />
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
       
