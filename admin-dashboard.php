<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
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
    <title>Admin Dashboard</title>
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

        .dashboard-container {
            max-width: 800px;
            width: 90%;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .dashboard-container h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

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

        .download-btn {
            background: var(--secondary-color);
        }

        .logout-btn {
            background: var(--primary-color);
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
            .dashboard-container {
                width: 95%;
                margin: 50px auto;
                padding: 20px;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .dashboard-container {
                width: 100%;
                margin: 30px auto;
                border-radius: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <?php include("includes/header.php"); ?>
    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>
        <div class="btn-container">
            <a href="admin-view.php" class="btn download-btn">Download Excel with Totals</a>
            <a href="admin-approve.php" class="btn download-btn">Approval</a>
            <a href="index.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>