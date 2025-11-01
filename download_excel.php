<?php
session_start();
include 'process.php';

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="AICTE_Lab_Tools.xls"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Output Excel content
echo "Equipment Specifications\n";
echo "S.No\tEquipment Name\tTechnical Specifications\tCost\tRemarks\n";
foreach($mandatory_requirements as $index => $tool) {
    $sno = $index + 1;
    $specs = is_array($tool[1]) ? implode(", ", $tool[1]) : $tool[1];
    $cost = isset($_POST['mandatory_cost'][$sno]) ? $_POST['mandatory_cost'][$sno] : '';
    $remarks = isset($_POST['mandatory_remarks'][$sno]) ? $_POST['mandatory_remarks'][$sno] : '';
    echo $sno . "\t" . $tool[0] . "\t" . $specs . "\t" . $cost . "\t" . $remarks . "\n";
}

echo "\n\nMandatory Consumables\n";
echo "S.No\tItem Name\tQuantity\tCost\tRemarks\n";
foreach($mandatory_consumables as $index => $item) {
    $sno = $index + 1;
    $cost = isset($_POST['consumable_cost'][$sno]) ? $_POST['consumable_cost'][$sno] : '';
    $remarks = isset($_POST['consumable_remarks'][$sno]) ? $_POST['consumable_remarks'][$sno] : '';
    echo $sno . "\t" . $item[0] . "\t" . $item[1] . "\t" . $cost . "\t" . $remarks . "\n";
}

echo "\n\nMechanical Tools\n";
echo "S.No\tTool Name\tQuantity\tCost\tRemarks\n";
foreach($mechanical_tools as $index => $tool) {
    $sno = $index + 1;
    $cost = isset($_POST['mechanical_cost'][$sno]) ? $_POST['mechanical_cost'][$sno] : '';
    $remarks = isset($_POST['mechanical_remarks'][$sno]) ? $_POST['mechanical_remarks'][$sno] : '';
    echo $sno . "\t" . $tool[0] . "\t" . $tool[1] . "\t" . $cost . "\t" . $remarks . "\n";
}

echo "\n\nElectrical Tools\n";
echo "S.No\tTool Name\tQuantity\tCost\tRemarks\n";
foreach($electrical_tools as $index => $tool) {
    $sno = $index + 1;
    $cost = isset($_POST['electrical_cost'][$sno]) ? $_POST['electrical_cost'][$sno] : '';
    $remarks = isset($_POST['electrical_remarks'][$sno]) ? $_POST['electrical_remarks'][$sno] : '';
    echo $sno . "\t" . $tool[0] . "\t" . $tool[1] . "\t" . $cost . "\t" . $remarks . "\n";
}

echo "\n\nNetworking Tools\n";
echo "S.No\tTool Name\tQuantity\tCost\tRemarks\n";
foreach($networking_tools as $index => $tool) {
    $sno = $index + 1;
    $cost = isset($_POST['networking_cost'][$sno]) ? $_POST['networking_cost'][$sno] : '';
    $remarks = isset($_POST['networking_remarks'][$sno]) ? $_POST['networking_remarks'][$sno] : '';
    echo $sno . "\t" . $tool[0] . "\t" . $tool[1] . "\t" . $cost . "\t" . $remarks . "\n";
}
?>