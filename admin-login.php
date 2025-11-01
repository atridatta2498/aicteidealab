
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <title>Admin Login</title>
    <style>
        :root {
            --primary-color: #f32165;
            --secondary-color: rgb(3, 156, 24);
            --accent-color: #1976D2;
            --text-color: #333;
            --bg-color: #f8f9fa;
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
            font-style: normal;
            margin: 0;
            padding-bottom: 40px;
        }

        .form-container {
            max-width: 500px;
            width: 90%;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .form-container h2 {
            color: var(--primary-color);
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

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: var(--accent-color);
        }

        .error {
            color: var(--primary-color);
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }

        .footer {
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color), var(--primary-color));
            color: white;
            font-weight: 700;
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
                margin: 50px auto;
                padding: 20px;
            }

            input[type="text"], input[type="password"] {
                padding: 8px;
                font-size: 14px;
            }

            button {
                padding: 12px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                width: 100%;
                margin: 30px auto;
                border-radius: 0;
                padding: 15px;
            }

            input[type="text"], input[type="password"] {
                padding: 10px; /* Adjust padding for better fit */
                font-size: 14px;
            }

            input[type="text"]:focus, input[type="password"]:focus {
                box-shadow: none; /* Remove box-shadow to prevent overflow */
            }

            button {
                padding: 12px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <?php include("includes/header.php"); ?>
    <div class="form-container">
        <h2>Admin Login</h2>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <form action="admin-auth.php" method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>