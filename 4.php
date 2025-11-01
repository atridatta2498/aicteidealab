<?php
$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;
if ($company_id <= 0) {
    die("Invalid company ID.");
}

$stmt = $conn->prepare("SELECT company_name, contact_name, email, phone, approved FROM company_info WHERE id = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$stmt->bind_result($company_name, $contact_name, $email, $phone, $approved);
$stmt->fetch();
$stmt->close();

if ($approved != 1) {
    die("Company not approved yet.");
}

// Networking Tools
$networking_tools = [
    ["name" => "C-Clamp", "quantity" => "10 pcs"],
    ["name" => "Ratchet clamp 8inches/200mm", "quantity" => "10 pcs"],
    ["name" => "Baby Vice 60mm", "quantity" => "5 pcs"],
    ["name" => "Bench vices", "quantity" => "5 units"],
    ["name" => "Anvil", "quantity" => "1"]
];

// Electrical Tools
$electrical_tools = [
    ["name" => "Hot Ai iBlower With Soldering Iron", "quantity" => "5 Nos"],
    ["name" => "Tin Cutter with Spring", "quantity" => "10 units"],
    ["name" => "Centrifugal Blower", "quantity" => "1"],
    ["name" => "Screwdriver Sets", "quantity" => "2 sets"],
    ["name" => "Cutting Mats", "quantity" => "5 Nos"],
    ["name" => "Vacuum Cleaner", "quantity" => "2 Nos"],
    ["name" => "Hot Air Gun", "quantity" => "5 Nos"],
    ["name" => "Micrometer", "quantity" => "5 Nos"],
    ["name" => "Glue Gun", "quantity" => "5 Nos"],
    ["name" => "Air Compressor", "quantity" => ""],
    ["name" => "Allen Set Wiench", "quantity" => "5 set"],
    ["name" => "Tongue and Groove Pliers", "quantity" => "5 pcs"],
    ["name" => "Non-contact voltage tester", "quantity" => "5 pcs"],
    ["name" => "Wire Stripper", "quantity" => "5 pcs"],
    ["name" => "Fish Tape", "quantity" => "2 pcs"],
    ["name" => "Flash lights", "quantity" => "2 pcs"],
    ["name" => "DC Regulated Power Supply", "quantity" => "3 units"],
    ["name" => "Solder Wicx", "quantity" => "10 pcs"],
    ["name" => "Filament Dehydrator", "quantity" => "1"],
    ["name" => "Reflow Oven", "quantity" => "1"],
    ["name" => "Glass Cutter", "quantity" => "1"],
    ["name" => "Gypsum", "quantity" => "10 kg"],
    ["name" => "Digital Multimeter", "quantity" => "5 units"],
    ["name" => "Clothes Iron", "quantity" => "5 units"],
    ["name" => "Oscilloscope", "quantity" => "4 units"]
];

$mechanical_tools = [
    ["name" => "Hacksaw", "quantity" => "5Nos"],
    ["name" => "Micro Chisel Set", "quantity" => "3Nos"],
    ["name" => "Pliers", "quantity" => "3Sets"],
    ["name" => "Manual PCB Drilling Machine", "quantity" => "3Nos"],
    ["name" => "PCB power Drilling Machine", "quantity" => "3Nos"],
    ["name" => "Cordless Drilling Machines", "quantity" => "2Nos"],
    ["name" => "Jigsaw Machines", "quantity" => "2No"],
    ["name" => "Power Circular Saw", "quantity" => "2Nos"],
    ["name" => "Files Set", "quantity" => "2Sets"],
    ["name" => "File Handles", "quantity" => "1Sets"],
    ["name" => "Needle Files", "quantity" => "2Sets"],
    ["name" => "Pipe Vice", "quantity" => "2Pcs"],
    ["name" => "Mini HackSaw", "quantity" => "5Nos"],
    ["name" => "Ball Peen Hammer", "quantity" => "5Nos"],
    ["name" => "Steel Shaft Claw Hammer", "quantity" => "5Nos"],
    ["name" => "Nylon Mallet", "quantity" => "5Pcs"],
    ["name" => "Rubber Mallet", "quantity" => "5Pcs"],
    ["name" => "AllenKeySet", "quantity" => "3Sets"],
    ["name" => "Dremelmulti tool kit", "quantity" => "2Nos"],
    ["name" => "Double ended spanner sets", "quantity" => "2Sets"],
    ["name" => "12 Piece Open ended Spanner Set", "quantity" => "2Sets"],
    ["name" => "Belt and Disc Sanding Machine", "quantity" => "1No"],
    ["name" => "ScrollSaw Machine", "quantity" => "1No"],
    ["name" => "Tool Wall covering Perforator", "quantity" => "3pcs"],
    ["name" => "Dremel Moto Saw", "quantity" => "1"],
    ["name" => "Bench Grinding Machine", "quantity" => "1"],
    ["name" => "Power Return Measuring Tape", "quantity" => "5Nos"],
    ["name" => "Tri Square8\"", "quantity" => "5Nos"],
    ["name" => "Stainless Steel Rule", "quantity" => "5Nos"],
    ["name" => "Digital Vernier Caliper", "quantity" => "5Nos"],
    ["name" => "Spirit Level", "quantity" => "5Nos"],
    ["name" => "Dremel Cordless Rotary Tool", "quantity" => "1"],
    ["name" => "Power Router", "quantity" => "1"],
    ["name" => "Sewing Machine", "quantity" => "2"],
    ["name" => "Impact Drill", "quantity" => "3Units"],
    ["name" => "Ratchet Set", "quantity" => "2Units"],
    ["name" => "Router Bit Starter kit", "quantity" => "1"],
    ["name" => "Scroll Saw", "quantity" => "1"],
];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
  $networking_costs = isset($_POST['cost']) ? $_POST['cost'] : [];
$networking_remarks = isset($_POST['remarks']) ? $_POST['remarks'] : [];
$electrical_costs = isset($_POST['electrical_cost']) ? $_POST['electrical_cost'] : [];
$electrical_remarks = isset($_POST['electrical_remarks']) ? $_POST['electrical_remarks'] : [];


    // Insert Networking Tools
   $stmtNet = $conn->prepare("INSERT INTO networking_tools (company_id, tool_name, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?)");
foreach ($networking_tools as $i => $tool) {
    $tool_name = isset($tool['name']) ? $tool['name'] : '';
    $quantity = isset($tool['quantity']) ? $tool['quantity'] : '';
    $cost = isset($networking_costs[$i]) ? $networking_costs[$i] : '';
    $remarks = isset($networking_remarks[$i]) ? $networking_remarks[$i] : '';

    $stmtNet->bind_param("issss", $company_id, $tool_name, $quantity, $cost, $remarks);
    $stmtNet->execute();
}
$stmtNet->close();


    // Insert Electrical Tools
    $stmtElec = $conn->prepare("INSERT INTO electrical_tools (company_id, tool_name, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?)");
    foreach ($electrical_tools as $i => $tool) {
        $tool_name = isset($tool['name']) ? $tool['name'] : '';
$quantity = isset($tool['quantity']) ? $tool['quantity'] : '';

        $remarks = isset($electrical_remarks[$i]) ? $electrical_remarks[$i] : '';
        $cost = isset($electrical_costs[$i]) ? $electrical_costs[$i] : '';  
        
        $stmtElec->bind_param("issss", $company_id, $tool_name, $quantity, $cost, $remarks);
        $stmtElec->execute();
    }
    $stmtElec->close();

    $stmtMech = $conn->prepare("INSERT INTO mechanical_tools (company_id, tool_name, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?)");
    foreach ($mechanical_tools as $i => $tool) {
        $tool_name = isset($tool['name']) ? $tool['name'] : '';
$quantity = isset($tool['quantity']) ? $tool['quantity'] : '';

        $remarks = isset($mechanical_remarks[$i]) ? $mechanical_remarks[$i] : '';
        $cost = isset($mechanical_costs[$i]) ? $mechanical_costs[$i] : '';  
        
        $stmtMech->bind_param("issss", $company_id, $tool_name, $quantity, $cost, $remarks);
        $stmtMech->execute();
    }
    $stmtMech->close();
    echo "<h2>All tool data submitted successfully!</h2>";
}
?>

<!-- HTML Form -->
<form method="POST">
    <input type="hidden" name="company_id" value="<?php echo $company_id; ?>">
    <p><strong>Company:</strong> <?php echo htmlspecialchars($company_name); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($contact_name); ?> | <strong>Email:</strong> <?php echo htmlspecialchars($email); ?> | <strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>

    <h3>Networking Tools</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Tool Name</th>
                <th>Quantity</th>
                <th>Cost</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($networking_tools as $i => $tool): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($tool['name']) ?></td>
                    <td><?= htmlspecialchars($tool['quantity']) ?></td>
                    <td><input type="text" name="cost[]" placeholder="Enter cost"></td>
                    <td><input type="text" name="remarks[]" placeholder="Enter remarks"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Electrical Tools</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Tool Name</th>
                <th>Quantity</th>
                <th>Cost</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($electrical_tools as $i => $tool): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($tool['name']) ?></td>
                    <td><?= htmlspecialchars($tool['quantity']) ?></td>
                    <td><input type="text" name="electrical_cost[]" placeholder="Enter cost"></td>
                    <td><input type="text" name="electrical_remarks[]" placeholder="Enter remarks"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h3>Mechanical Tools</h3>
 <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Tool Name</th>
                <th>Quantity</th>
                <th>Cost</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mechanical_tools as $index => $tool): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($tool['name']) ?></td>
                <td><?= htmlspecialchars($tool['quantity']) ?></td>
                <td><input type="text" name="mechanical_cost[]" placeholder="Enter cost"></td>
                <td><input type="text" name="mechanical_remarks[]" placeholder="Enter remarks"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br><button type="submit">Submit</button>
</form>
