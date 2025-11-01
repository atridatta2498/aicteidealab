
<?php
// DB connection (update your credentials)
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function fetch_tools($conn, $table, $company_id) {
    $stmt = $conn->prepare("SELECT * FROM $table WHERE company_id = ?");
    $stmt->bind_param("i", $company_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tools = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $tools;
}

function render_tools_table($tools, $title, $has_specification = false) {
    if (empty($tools)) {
        echo "<h4>$title</h4><p>No data available.</p>";
        return;
    }
    echo "<h4>$title</h4>";
    echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse: collapse; width: 100%; max-width: 900px;'>";
    echo "<tr>";
    echo "<th>Tool Name</th>";
    if ($has_specification) echo "<th>Specification</th>";
    echo "<th>Quantity</th><th>Cost</th><th>Remarks</th>";
    echo "</tr>";
    foreach ($tools as $tool) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($tool['tool_name']) . "</td>";
        if ($has_specification) echo "<td>" . htmlspecialchars($tool['specification']) . "</td>";
        echo "<td>" . htmlspecialchars($tool['quantity']) . "</td>";
        echo "<td>" . htmlspecialchars($tool['cost']) . "</td>";
        echo "<td>" . htmlspecialchars($tool['remarks']) . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
}

// CSV Export Logic
if (isset($_GET['download']) && $_GET['download'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="companies_tools.csv"');
    $output = fopen('php://output', 'w');

    // Loop through all companies
    $resultCompanies = $conn->query("SELECT id, company_name, contact_name, email, phone FROM company_info");
    while ($company = $resultCompanies->fetch_assoc()) {
        // Write company details as one row
        fputcsv($output, ["Company Name", $company['company_name']]);
        fputcsv($output, ["Contact Name", $company['contact_name']]);
        fputcsv($output, ["Email", $company['email']]);
        fputcsv($output, ["Phone", $company['phone']]);
        fputcsv($output, []); // empty line

        $company_id = $company['id'];
        $tool_tables = [
            'Equipment Tools' => ['table' => 'equipment_tools', 'has_spec' => true],
            'Consumable Tools' => ['table' => 'consumable_tools', 'has_spec' => true],
            'Mechanical Tools' => ['table' => 'mechanical_tools', 'has_spec' => false],
            'Electrical Tools' => ['table' => 'electrical_tools', 'has_spec' => false],
            'Networking Tools' => ['table' => 'networking_tools', 'has_spec' => false],
        ];

        foreach ($tool_tables as $tool_type => $info) {
            $tools = fetch_tools($conn, $info['table'], $company_id);
            if (empty($tools)) {
                // If no tools, print category header and "No data"
                fputcsv($output, [$tool_type]);
                fputcsv($output, ["No data available."]);
                fputcsv($output, []);
                continue;
            }

            // Print category title row
            fputcsv($output, [$tool_type]);

            // Print table header row
            $header = ["Tool Name"];
            if ($info['has_spec']) {
                $header[] = "Specification";
            }
            $header = array_merge($header, ["Quantity", "Cost", "Remarks"]);
            fputcsv($output, $header);

            // Print all tools rows
            foreach ($tools as $tool) {
                $row = [$tool['tool_name']];
                if ($info['has_spec']) {
                    $row[] = $tool['specification'];
                }
                $row = array_merge($row, [
                    $tool['quantity'],
                    $tool['cost'],
                    $tool['remarks']
                ]);
                fputcsv($output, $row);
            }
            fputcsv($output, []); // empty line between tool categories
        }

        fputcsv($output, []); // extra empty line between companies
    }

    fclose($output);
    exit;
}


// Fetch all companies for display
$resultCompanies = $conn->query("SELECT id, company_name, contact_name, email, phone FROM company_info");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>All Companies and Tools</title>
    <style>

    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f9f9f9;
        color: #333;
    }

    h1 {
        font-size: 28px;
        margin-bottom: 20px;
    }

    h2 {
        border-bottom: 2px solid #333;
        padding-bottom: 5px;
        margin-top: 40px;
    }

    h3, h4 {
        margin-top: 25px;
        margin-bottom: 10px;
        color: #444;
    }

    table {
        margin-bottom: 20px;
        border-collapse: collapse;
        width: 100%;
        max-width: 900px;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    th, td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
        vertical-align: top;
    }

    th {
        background-color: #f0f0f0;
        font-weight: bold;
    }

    .company-block {
        margin-bottom: 60px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
    }

    .download-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 20px;
        background: #4CAF50;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s ease;
    }

    .download-btn:hover {
        background: #45a049;
    }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }
        th {
            background-color: #f8f8f8;
            position: relative;
        }
        td {
            border-top: none;
        }
    }

    </style>
</head>
<body>
<?php include ('includes/header.php')?>
<h1>All Companies and Their Tools Data</h1>

<a href="?download=csv" class="download-btn">Download All Data as CSV</a>
<a href="index.php" class="download-btn">Logout</a>

<?php
if (!$resultCompanies) {
    die("Query failed: " . $conn->error);
} else {
    while ($company = $resultCompanies->fetch_assoc()) {
        echo "<div class='company-block'>";

        echo "<table>";
        echo "<tr><th>Company Name</th><td>" . htmlspecialchars($company['company_name']) . "</td></tr>";
        echo "<tr><th>Contact Name</th><td>" . htmlspecialchars($company['contact_name']) . "</td></tr>";
        echo "<tr><th>Email</th><td>" . htmlspecialchars($company['email']) . "</td></tr>";
        echo "<tr><th>Phone</th><td>" . htmlspecialchars($company['phone']) . "</td></tr>";
        echo "</table>";

        // Fetch and display all tools for this company
        $company_id = $company['id'];

        $equipment_tools_data = fetch_tools($conn, "equipment_tools", $company_id);
        $consumable_tools_data = fetch_tools($conn, "consumable_tools", $company_id);
        $mechanical_tools_data = fetch_tools($conn, "mechanical_tools", $company_id);
        $electrical_tools_data = fetch_tools($conn, "electrical_tools", $company_id);
        $networking_tools_data = fetch_tools($conn, "networking_tools", $company_id);

        render_tools_table($equipment_tools_data, "Equipment Tools", true);
        render_tools_table($consumable_tools_data, "Consumable Tools", true);
        render_tools_table($mechanical_tools_data, "Mechanical Tools");
        render_tools_table($electrical_tools_data, "Electrical Tools");
        render_tools_table($networking_tools_data, "Networking Tools");

        echo "</div>";
    }
}
$conn->close();
?>
<?php include('includes/footer.php');?>
</body>
</html>
