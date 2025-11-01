<?php
session_start();
include 'process.php';

// Establish database connection
$conn = new mysqli("localhost", "root", "", "aictelab");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Helper function to sanitize array keys
function sanitize_key($key) {
    return preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
}

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"tool_report.xls\"");
echo "\xEF\xBB\xBF"; // UTF-8 BOM

echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 5px; }
        th { background-color: #4D6DFF; color: white; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
    </style>
</head>
<body>';

// Equipment Specifications
$equipment_total = 0;
echo '<h3>Equipment Specifications</h3>';
echo '<table>
        <tr>
            <th>S.No</th>
            <th>Equipment Name</th>
            <th>Technical Specifications</th>
            <th>Cost</th>
            <th>Remarks</th>
        </tr>';
foreach($mandatory_requirements as $index => $tool) {
    $sno = $index + 1;
    $tool_key = sanitize_key($tool[0]);
    $specs = is_array($tool[1]) ? implode(", ", $tool[1]) : $tool[1];

    // Fetch cost and remarks from the database
    $stmt = $conn->prepare("SELECT cost, remarks FROM company_orders WHERE tool_name = ?");
    $stmt->bind_param("s", $tool[0]);
    $stmt->execute();
    $stmt->bind_result($cost, $remarks);
    $stmt->fetch();
    $stmt->close();

    $equipment_total += (float)$cost;
    echo "<tr>
            <td>$sno</td>
            <td>{$tool[0]}</td>
            <td>" . htmlspecialchars($specs) . "</td>
            <td>₹ " . number_format((float)$cost, 2) . "</td>
            <td>" . htmlspecialchars($remarks) . "</td>
          </tr>";
}
echo "<tr class='total-row'>
        <td colspan='3' align='right'><strong>Total:</strong></td>
        <td>₹ " . number_format($equipment_total, 2) . "</td>
        <td></td>
      </tr>
    </table>";

// Repeat for each category (consumables, mechanical, etc.)
function output_tool_table($conn, $title, $tools, &$total) {
    echo "<h3>$title</h3>
    <table>
        <tr>
            <th>S.No</th>
            <th>Tool Name</th>
            <th>Quantity</th>
            <th>Cost</th>
            <th>Remarks</th>
        </tr>";

    foreach ($tools as $index => $tool) {
        $sno = $index + 1;
        $tool_key = sanitize_key($tool[0]);

        // Fetch cost and remarks from the database
        $stmt = $conn->prepare("SELECT cost, remarks FROM company_orders WHERE tool_name = ?");
        $stmt->bind_param("s", $tool[0]);
        $stmt->execute();
        $stmt->bind_result($cost, $remarks);
        $stmt->fetch();
        $stmt->close();

        $total += (float)$cost;

        echo "<tr>
                <td>$sno</td>
                <td>{$tool[0]}</td>
                <td>{$tool[1]}</td>
                <td>₹ " . number_format((float)$cost, 2) . "</td>
                <td>" . htmlspecialchars($remarks) . "</td>
              </tr>";
    }

    echo "<tr class='total-row'>
            <td colspan='3' align='right'><strong>Total:</strong></td>
            <td>₹ " . number_format($total, 2) . "</td>
            <td></td>
          </tr>
        </table>";
}

// Mandatory Consumables
$consumables_total = 0;
output_tool_table($conn, "Mandatory Consumables", $mandatory_consumables, $consumables_total);

// Mechanical Tools
$mechanical_total = 0;
output_tool_table($conn, "Mechanical Tools", $mechanical_tools, $mechanical_total);

// Electrical Tools
$electrical_total = 0;
output_tool_table($conn, "Electrical Tools", $electrical_tools, $electrical_total);

// Networking Tools
$networking_total = 0;
output_tool_table($conn, "Networking Tools", $networking_tools, $networking_total);

// Grand Total
$grand_total = $equipment_total + $consumables_total + $mechanical_total + $electrical_total + $networking_total;
echo "<h3>Summary of Totals</h3>";
echo "<table>
        <tr>
            <th>Category</th>
            <th>Total Cost</th>
        </tr>
        <tr><td>Equipment Specifications</td><td>₹ " . number_format($equipment_total, 2) . "</td></tr>
        <tr><td>Mandatory Consumables</td><td>₹ " . number_format($consumables_total, 2) . "</td></tr>
        <tr><td>Mechanical Tools</td><td>₹ " . number_format($mechanical_total, 2) . "</td></tr>
        <tr><td>Electrical Tools</td><td>₹ " . number_format($electrical_total, 2) . "</td></tr>
        <tr><td>Networking Tools</td><td>₹ " . number_format($networking_total, 2) . "</td></tr>
        <tr class='total-row'><td><strong>Grand Total</strong></td><td>₹ " . number_format($grand_total, 2) . "</td></tr>
      </table>";

echo '</body></html>';

// Close the database connection
$conn->close();
?>
