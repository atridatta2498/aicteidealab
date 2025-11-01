<?php
$conn = new mysqli("localhost", "root", "root", "aicte");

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

$equipment_list = [
    [
        's_no' => 1,
        'name' => '3D Printer (Resin)',
        'specs' => "Print Size(L*W*H)(mm): 119*65*160mm\nNozzle Diameter (mm): 1.0mm–0.5mm",
        'quantity' => 1
    ],
    [
        's_no' => 2,
        'name' => '3D Printer',
        'specs' => "Build Volume: 8.7*8.7*8.7 in\nPrinting speed: 300mm/s(Max)\nOperating screen: 4.3'' LCD Touch-control Screen\nMaterial: PLA/ABS/PETG/TPU\nConnection method: MicroSD card\nBuild Volume: 400*400*400 mm",
        'quantity' => 1
    ],
    [
        's_no' => 3,
        'name' => '3D Printer',
        'specs' => "Dual Nozzle, FDM\nPrinting speed: 400mm/s (Max)\nNozzle Temperature: <260 °C",
        'quantity' => 1
    ],
    [
        's_no' => 4,
        'name' => '3D Scanner',
        'specs' => "Scan Mode: Hand scan (With Turntable), Fixed Scan (Without Turntable)\nScan speed: Maximum 4 min\nMinimum 0.25 s\nPoint distance: 0.17 mm–0.2 mm\nAccuracy: Single Scan\nLight source: White light LED\nScan range: 200 mm*100 mm*150 mm\n700 mm*700 mm*700 mm\nMinimum scan volume: 30 mm*30 mm*30 mm\nMinimum scan volume: 30 mm*30 mm*30 mm",
        'quantity' => 1
    ],
    [
        's_no' => 5,
        'name' => 'CO2 Laser Cutting Machine',
        'specs' => "Laser power: 40W\nWorking Size: 300 mm*500 mm\nWater cooling sealed glass co2 laser tube\nOuter Dimension(W*D*H): 1320 mm x 1325 mm x 270 mm",
        'quantity' => 1
    ],
    [
        's_no' => 6,
        'name' => 'Laser Engraving',
        'specs' => "Laser power: 40W\nWavelength: 450 nm\nSupported Materials: Metal, leather, plastic, ceramic, wood, non-transparent acrylic",
        'quantity' => 1
    ],
    [
        's_no' => 7,
        'name' => 'CNC Carving for PCB Prototyping',
        'specs' => "Technology: CNC\nSpindle speed: 20000 rpm–3.175 mm\nOperating Speed: 500 mm/min\nSupport Software: Copper Board PCB\nOperating Environment: Temperature: 10 °C – 35 °C",
        'quantity' => 1
    ],
    [
        's_no' => 8,
        'name' => 'CNC Router Machine',
        'specs' => "Guide Rail: 20 mm/25 mm\nLinear square Guide Rails\nFunction: Flat press, Mug press, Cup press, Plate press, Cap printing, T-Shirts",
        'quantity' => 1
    ],
    [
        's_no' => 9,
        'name' => 'Sublimation Printing Machine',
        'specs' => "Temperature Range: 0 – 300 °C\nFlat Platen size: 12''*15''",
        'quantity' => 1
    ],
    [
        's_no' => 10,
        'name' => 'Vinyl Cutter',
        'specs' => "Crafy Joy Cutting Plotter/Crafting Sticker/200*154W*15H Centimeters",
        'quantity' => 1
    ],
    [
        's_no' => 11,
        'name' => 'Mini Desktop metal Lathe',
        'specs' => "Mini Lathe Max Spindle Speed: 1000 – 7000 rpm",
        'quantity' => 1
    ],
    [
        's_no' => 12,
        'name' => 'Mini Desktop milling',
        'specs' => "Step dimension: 95*170 mm\nMaximum speed up to 2500 r/min\nCarving speed 2500r/min",
        'quantity' => 1
    ],
    [
        's_no' => 13,
        'name' => 'Drilling M/c',
        'specs' => '',
        'quantity' => 2
    ],
    [
        's_no' => 14,
        'name' => 'Handheld High Speed Drilling M/c',
        'specs' => "15000 RPM with accessories",
        'quantity' => 2
    ],
    [
        's_no' => 15,
        'name' => 'Benchtop Grinder Machine',
        'specs' => "Wheel Diameter: 150 mm\nPower Consumption: 300 W\nSoldering Iron: 40 W, AC Voltage",
        'quantity' => 1
    ],
    [
        's_no' => 16,
        'name' => 'Soldering Station',
        'specs' => "Power: 70 W\nTemperature: 180 °C to 480 °C\nHeating element: Ceramic Heater\nDesoldering Pump: Metal\nSuction Pressure: 600 mm of Hg",
        'quantity' => 5
    ],
    [
        's_no' => 17,
        'name' => 'Desoldering M/c',
        'specs' => '',
        'quantity' => 1
    ],
    [
        's_no' => 18,
        'name' => 'Advanced motorized Sewing Machine',
        'specs' => "Needle type: DPx5\nNumber of stitches per inch: 0-5\nInput voltage: 1.5 kVA\nOutput current: 2.3 A\nNot applicable: AC230 V",
        'quantity' => 1
    ],
    [
        's_no' => 19,
        'name' => 'Portable Welding M/c',
        'specs' => "Usable electrode: 1.6 – 3.2 mm",
        'quantity' => 1
    ],
    [
        's_no' => 20,
        'name' => 'Refrigerator',
        'specs' => "Storage: 180–185 Litres\ndouble door",
        'quantity' => 1
    ],
    [
        's_no' => 21,
        'name' => 'Normal Oven',
        'specs' => "Preferable Brand: LG, Samsung, Whirlpool\nMax temp: 250 °C Min temp: Ambient +30 °C Volume: 28 to 128 litres",
        'quantity' => 1
    ],
    [
        's_no' => 22,
        'name' => 'Microwave Oven',
        'specs' => "28 ltrs",
        'quantity' => 1
    ],
    [
        's_no' => 23,
        'name' => 'Magnifying Glass with stand',
        'specs' => "Photo resolution: 2592*1920\nImage Resolution: 1600X\nTotal Magnification: Up to 90X\nWorking distance: 20-80 mm",
        'quantity' => 2
    ],
    [
        's_no' => 24,
        'name' => 'Digital Microscope',
        'specs' => "Field of view: 20.5 mm–3.71 mm\nRatio: 1.8–4\nObservation: Push and Pull\nMeasuring Function: Line, angle, rectangle, Circle, radius, polygon\nOutput: USB 2.0",
        'quantity' => 2
    ],
    [
        's_no' => 25,
        'name' => 'Mixed Signal Oscilloscope',
        'specs' => "Bandwidth: 100 MHz\nDigital channels: 8\nAnalog channels: 2\nSample Rate: 1 GS/s\nVertical Measurement: 1mV/div to 5V/div\nFunction: Oscilloscope + DVM + auto range function",
        'quantity' => 2
    ],
    [
        's_no' => 26,
        'name' => 'Digital Storage Oscilloscope',
        'specs' => "Bandwidth: 100 MHz or better\nMemory Depth: 10Mpts or better\nTrigger Function: Pulse, Video, Edge, Timeout, etc.",
        'quantity' => 2
    ],
    [
        's_no' => 27,
        'name' => 'Signal Generator',
        'specs' => "Amplitude Range: 1 μVp-p–5 Vp-p or better\nSample Rate: 1 GS/s – 6.25 MSa/s\nMultiple Output: 3 circuit high precision power\nOutput Voltage: 0–30 V for CH1 and CH2\nCH3: 2.5V/3.3V/5V for CH3",
        'quantity' => 2
    ],
    [
        's_no' => 28,
        'name' => 'Variable Power Supply',
        'specs' => "CH1: (0-32V/0-2A) or better\nCH2: (0-32V/0-2A) or better\nCH3: 1.5V/3.3V/5V (selectable, high regulation 5mV voltage and 4-bit current display, ripple <1 mVrms)\nResolution: 10 mA or better",
        'quantity' => 3
    ],
    [
        's_no' => 29,
        'name' => 'Bench top Multimeter',
        'specs' => "5.5 digit DMM (dual display), LED or bargraph to Measure AC current down to 10 nA range\nBasic measurement functions: current, histogram, and graphical view\nOptional measurement: Diode Test, Capacitance, Frequency, Resistance, etc.\nMeasurement Range: 100.0 nA – 10 A\nResolution: 0.1 μA or better",
        'quantity' => 3
    ],
    [
        's_no' => 30,
        'name' => '55 inch 4K Ultra HD Android smart TV',
        'specs' => "Display type: LED\nResolution: UHD, 3840x2160",
        'quantity' => 1
    ],
    [
        's_no' => 31,
        'name' => 'Heavy Duty Laser Printer',
        'specs' => "Connection: USB, HDMI",
        'quantity' => 1
    ],
    [
        's_no' => 32,
        'name' => 'Smart Board',
        'specs' => "55 inch",
        'quantity' => 1
    ],
    [
        's_no' => 33,
        'name' => 'Computer Workstation in networking',
        'specs' => "Intel i5 (min) 512GB SSD and 128GB RAM",
        'quantity' => 6
    ],
    [
        's_no' => 34,
        'name' => 'Power Tools',
        'specs' => "1. Drilling diameter: 10 Millimetres; Drill spindle connected through 3J chuck capacity, min / max: 1.0–10 Millimetre; 10 PCS accessories in carrying case for versatile applications\n2. Impact drill tool\n3. Package contents: 1 impact drill tool, claw hammer, pliers set, adjustable wrench, utility knife set, insulation tape, concrete, screws, wall plug, screw driving bits and nut bits",
        'quantity' => 3
    ],
    [
        's_no' => 35,
        'name' => 'Coil Winding Micromotorized',
        'specs' => '',
        'quantity' => 1
    ],
    [
        's_no' => 36,
        'name' => 'Plotter-Printer',
        'specs' => '',
        'quantity' => 1
    ],
    [
        's_no' => 37,
        'name' => 'HAM Radio transceiver, antenna and related equipment',
        'specs' => '',
        'quantity' => 1
    ],
    [
        's_no' => 38,
        'name' => 'Laptop',
        'specs' => 'Intel i5 (min) 512GB SSD and 128GB RAM',
        'quantity' => 2
    ],
];

$mandatory_consumables = [
    ['s_no' => 1, 'name' => 'Vacuum Cleaner', 'description' => '', 'quantity' => ''],
    ['s_no' => 2, 'name' => 'Hot Air Gun – 5Nos.', 'description' => '', 'quantity' => ''],
    ['s_no' => 3, 'name' => 'Measuring Equipment', 'description' => 'Vernier caliper (0-200/0.01), Vernier height gauge (0-1000mm), Micrometer 0-50, 50-100/0.001', 'quantity' => ''],
    ['s_no' => '', 'name' => 'Metal Scale etc', 'description' => '', 'quantity' => ''],
    ['s_no' => 4, 'name' => 'Fire Extinguisher', 'description' => '', 'quantity' => ''],
    ['s_no' => 5, 'name' => 'First Aid Box', 'description' => '', 'quantity' => ''],
    ['s_no' => 6, 'name' => 'Digital Multimeter', 'description' => '', 'quantity' => '5 units'],
    ['s_no' => 7, 'name' => 'Clothes Iron', 'description' => '', 'quantity' => '5 units'],
    ['s_no' => 8, 'name' => 'Electronic Component Repository', 'description' => 'LCR Meter, Variac etc', 'quantity' => ''],

    ['s_no' => 9, 'name' => '3D Printer Filament', 'description' => 'Depending on the printer', 'quantity' => '2 rolls'],
    ['s_no' => 10, 'name' => 'Acrylic Sheets', 'description' => '2mm, 3mm, 4mm, 5mm All of area 8ft x 4ft', 'quantity' => '2 sheets each'],
    ['s_no' => 11, 'name' => 'Foam Sheets', 'description' => '8mm, 10mm, 12mm, 15mm All of area 8ft x 4ft', 'quantity' => '2 sheets each'],
    ['s_no' => 12, 'name' => 'Ply Boards', 'description' => '12mm, 18mm, 21mm, All of area 8ft x 4ft', 'quantity' => '2 sheets each'],
    ['s_no' => 13, 'name' => 'Iron Rods', 'description' => '12mm, 15mm, 18mm, 25mm All of length 1m', 'quantity' => '5 each'],
    ['s_no' => 14, 'name' => 'Nuts', 'description' => '3mm, 4mm, 5mm, 6mm, 8mm, 10mm', 'quantity' => '100 each'],
    ['s_no' => 15, 'name' => 'Bolts', 'description' => '3mm, 4mm, 5mm, 6mm, 8mm, 10mm, 12mm (1", 1.5", 2", 2.5")', 'quantity' => '100 each'],
    ['s_no' => 16, 'name' => 'Screws', 'description' => '3mm, 4mm, 5mm', 'quantity' => '100 each'],
    ['s_no' => 17, 'name' => 'Washers', 'description' => '3mm, 4mm, 5mm, 6mm, 8mm, 10mm, 12mm', 'quantity' => '100 each'],
    ['s_no' => 18, 'name' => 'Studs', 'description' => '8mm, 8mm Length 1m', 'quantity' => '5 each'],
    ['s_no' => 19, 'name' => 'Nails', 'description' => '1", 2", 3"', 'quantity' => '100 each'],
    ['s_no' => 20, 'name' => 'Adhesives', 'description' => 'M-Seal, Fevicol, FeviBond', 'quantity' => '10 each'],
    ['s_no' => 21, 'name' => '2 Way Tapes', 'description' => '', 'quantity' => '2 rolls'],
    ['s_no' => 22, 'name' => 'Aluminium Channels', 'description' => 'L.C. Box, Strip Length 12ft', 'quantity' => '2 each'],
    ['s_no' => 23, 'name' => 'PCB Drill Bits', 'description' => '0.5mm, 0.8mm, 1mm', 'quantity' => '20 each'],
    ['s_no' => 24, 'name' => 'Drill Bits', 'description' => '3mm, 4mm, 5mm, 6mm', 'quantity' => '20 each'],
    ['s_no' => 25, 'name' => 'Drill Bits', 'description' => '8mm, 10mm, 12mm', 'quantity' => '5 each'],
    ['s_no' => 26, 'name' => 'Carpentry Boring Bits', 'description' => 'Entire Kit', 'quantity' => '1 kit'],
    ['s_no' => 27, 'name' => 'Electronic Active/Passive Components', 'description' => 'Resistors, Capacitors, Diodes, Transistors', 'quantity' => '10 each'],
    ['s_no' => 28, 'name' => 'USB Cables', 'description' => 'For connecting Arduino and other development boards', 'quantity' => '10'],
    ['s_no' => 29, 'name' => 'Radium Cutter Knives', 'description' => '', 'quantity' => '10'],
    ['s_no' => 30, 'name' => 'Glue Sticks', 'description' => '', 'quantity' => '50'],
    ['s_no' => 31, 'name' => 'Hack Saw Blades', 'description' => '6" and 12"', 'quantity' => '10 each'],
    ['s_no' => 32, 'name' => '9V Battery Snaps', 'description' => '', 'quantity' => '20'],
    ['s_no' => 33, 'name' => 'LAN Cables', 'description' => 'For connecting Raspberry Pi', 'quantity' => '5'],
    ['s_no' => 34, 'name' => '9V Batteries', 'description' => '', 'quantity' => '20'],
    ['s_no' => 35, 'name' => 'Sensor Set', 'description' => 'For Home/Industry/Agriculture Automation, Medical diagnosis', 'quantity' => '10 sets'],
    ['s_no' => 36, 'name' => 'Arduino UNO boards', 'description' => 'Including USB to A to B cable + male–male wires, male–female wires, female–female wires – 1 male, 1 female', 'quantity' => '10 sets'],
    ['s_no' => 37, 'name' => 'NodeMCU (ESP8266) boards', 'description' => 'With USB cable and male/female wires', 'quantity' => '10 sets'],
    ['s_no' => 38, 'name' => 'Raspberry Pi 4 boards', 'description' => 'Including HDMI, mini HDMI converter, memory card of 8GB, adaptor, casing', 'quantity' => '5 sets'],
    ['s_no' => 39, 'name' => 'Beagle Bone AI', 'description' => 'For Artificial Intelligence base data applications', 'quantity' => '5 sets'],
    ['s_no' => 40, 'name' => 'Beagle Bone Black – Wireless', 'description' => '', 'quantity' => '5 sets'],
    ['s_no' => 41, 'name' => 'Raspberry Pi Camera', 'description' => '', 'quantity' => '10 sets'],
    ['s_no' => 42, 'name' => 'Arduino/Nodemcu/Raspberry Pi', 'description' => '', 'quantity' => '10 sets'],
    ['s_no' => 43, 'name' => 'ESP32 CAM', 'description' => 'Camera Board WiFi + Bluetooth OV2640 Module', 'quantity' => '5 sets'],
    ['s_no' => 44, 'name' => 'Solenoid Electronics Raspberry Pi Camera', 'description' => 'Night Vision Module', 'quantity' => '5 sets'],
];

// Define electrical tools array at the top level
$electrical_tools = [
    ["name" => "Hot Ai iBlower With Soldering Iron", "quantity" => "5Nos"],
    ["name" => "Tin Cutter with Spring", "quantity" => "10 units"],
    ["name" => "Centrifugal Blower", "quantity" => "1"],
    ["name" => "Screwdriver Sets", "quantity" => "2 sets"],
    ["name" => "Cutting Mats", "quantity" => "5Nos"],
    ["name" => "Vacuum Cleaner", "quantity" => "2Nos"],
    ["name" => "Hot Air Gun", "quantity" => "5Nos"],
    ["name" => "Micrometer", "quantity" => "5Nos"],
    ["name" => "Glue Gun", "quantity" => "5 Nos"],
    ["name" => "Air Compressor", "quantity" => ""],
    ["name" => "Allen Set Wiench", "quantity" => "5set"],
    ["name" => "Tongueand Groove Pliers", "quantity" => "5pcs"],
    ["name" => "Non-contact voltage tester", "quantity" => "5pcs"],
    ["name" => "Wire Stripper", "quantity" => "5 pcs"],
    ["name" => "Fish Tape", "quantity" => "2pcs"],
    ["name" => "Flash lights", "quantity" => "2pcs"],
    ["name" => "DC Regulated Power Supply", "quantity" => "3units"],
    ["name" => "Solder Wicx", "quantity" => "10pcs"],
    ["name" => "Filament Dehydrator", "quantity" => "1"],
    ["name" => "Reflow Oven", "quantity" => "1"],
    ["name" => "Glass Cutter", "quantity" => "1"],
    ["name" => "Gypsum", "quantity" => "10kg"],
    ["name" => "Digital Multimeter", "quantity" => "5 units"],
    ["name" => "Clothes Iron", "quantity" => "5 units"],
    ["name" => "Oscilloscope", "quantity" => "4 units"]
];

// Similarly update $mechanical_tools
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
    ["name" => "RubberMallet", "quantity" => "5Pcs"],
    ["name" => "AllenKeySet", "quantity" => "3Sets"],
    ["name" => "Dremelmulti tool kit", "quantity" => "2Nos"],
    ["name" => "Doubl eended spanner sets", "quantity" => "2Sets"],
    ["name" => "12 Piece Open ended Spanner Set", "quantity" => "2Sets"],
    ["name" => "Beltand Disc Sanding Machine", "quantity" => "1No"],
    ["name" => "ScrollSaw Machine", "quantity" => "1No"],
    ["name" => "Tool Wall covering Perforator", "quantity" => "3pcs"],
    ["name" => "Dremel Moto Saw", "quantity" => "1"],
    ["name" => "Bench Grinding Machine", "quantity" => "1"],
    ["name" => "Power Return Measuring Tape", "quantity" => "5Nos"],
    ["name" => "Tri Square8\"", "quantity" => "5Nos"],
    ["name" => "Stain less Steel Rule", "quantity" => "5Nos"],
    ["name" => "Digital Vernier Caliper", "quantity" => "5Nos"],
    ["name" => "Spirit Level", "quantity" => "5Nos"],
    ["name" => "Dremel Cordless Rotary Tool", "quantity" => "1"],
    ["name" => "Power Router", "quantity" => "1"],
    ["name" => "Sewing Machine", "quantity" => "2"],
    ["name" => "Impact Drill", "quantity" => "3Units"],
    ["name" => "Ratchet Set", "quantity" => "2Units"],
    ["name" => "Router Bit Starter kit", "quantity" => "1"],
    ["name" => "Scroll Saw", "quantity" => "1"]
];


// And $networking_tools
$networking_tools = [
    ["name" => "C-Clamp", "quantity" => "10pcs"],
    ["name" => "Ratchet clamp 8inches/200mm", "quantity" => "10pcs"],
    ["name" => "Baby Vice 60mm", "quantity" => "5pcs"],
    ["name" => "Bench vices", "quantity" => "5units"],
    ["name" => "Anvil", "quantity" => "1"]
];

// And $mandatory_consumables if you want to use it similarly

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $company_id = isset($_POST['company_id']) ? intval($_POST['company_id']) : null;


if (!$company_id) {
    echo "<script>
        alert('Company ID is missing. Please try again.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// List of tables to check
$tables = ['equipment_tools', 'consumable_tools', 'mechanical_tools', 'electrical_tools', 'networking_tools'];

$already_filled = false;

foreach ($tables as $table) {
    $query = "SELECT 1 FROM $table WHERE company_id = ? LIMIT 1";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("i", $company_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $already_filled = true;
            $stmt->close();
            break;
        }
        $stmt->close();
    } else {
        error_log("Prepare failed for table $table: " . $conn->error);
    }
}

if ($already_filled) {
    echo "<script>
        alert('Tool cost data has already been submitted for this company. Duplicate entries are not allowed.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

$mechanical_costs = isset($_POST['mechanical_cost']) ? $_POST['mechanical_cost'] : [];
$mechanical_remarks = isset($_POST['mechanical_remarks']) ? $_POST['mechanical_remarks'] : [];

$equipment_costs = isset($_POST['equipment_cost']) ? $_POST['equipment_cost'] : [];
$equipment_remarks = isset($_POST['equipment_remarks']) ? $_POST['equipment_remarks'] : [];

$electrical_costs = isset($_POST['electrical_cost']) ? $_POST['electrical_cost'] : [];
$electrical_remarks = isset($_POST['electrical_remarks']) ? $_POST['electrical_remarks'] : [];

$mandatory_costs = isset($_POST['mandatory_cost']) ? $_POST['mandatory_cost'] : [];
$mandatory_remarks = isset($_POST['mandatory_remarks']) ? $_POST['mandatory_remarks'] : [];

$networking_costs = isset($_POST['networking_cost']) ? $_POST['networking_cost'] : [];
$networking_remarks = isset($_POST['networking_remarks']) ? $_POST['networking_remarks'] : [];


    // Insert Electrical Tools
    $stmtne = $conn->prepare("INSERT INTO networking_tools (company_id, tool_name, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?)");
    foreach ($networking_tools as $i => $tool) {
        $tool_name = isset($tool['name']) ? $tool['name'] : '';
$quantity = isset($tool['quantity']) ? $tool['quantity'] : '';

        $remarks = isset($networking_remarks[$i]) ? $networking_remarks[$i] : '';
        $cost = isset($networking_costs[$i]) ? $networking_costs[$i] : '';  
        
        $stmtne->bind_param("issss", $company_id, $tool_name, $quantity, $cost, $remarks);
        $stmtne->execute();
    }
    $stmtne->close();

  // Insert Electrical Tools
    $stmtme = $conn->prepare("INSERT INTO consumable_tools (company_id, tool_name, specification, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($mandatory_consumables as $i => $tool) {
        $tool_name = isset($tool['name']) ? $tool['name'] : '';
        $quantity = isset($tool['quantity']) ? $tool['quantity'] : '';
        $specification = isset($tool['specification']) ? $tool['specification'] : '';
        $remarks = isset($mandatory_remarks[$i]) ? $mandatory_remarks[$i] : '';
        $cost = isset($mandatory_costs[$i]) ? $mandatory_costs[$i] : '';  
        
        $stmtme->bind_param("isssss", $company_id, $tool_name, $specification, $quantity, $cost, $remarks);
        $stmtme->execute();
    }
    $stmtme->close();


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

     $stmtEle = $conn->prepare("INSERT INTO equipment_tools (company_id, tool_name, specification, quantity, cost, remarks) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($equipment_list as $i => $tool) {
        $tool_name = isset($tool['name']) ? $tool['name'] : '';
        $quantity = isset($tool['quantity']) ? $tool['quantity'] : '';
        $specification = isset($tool['description']) ? $tool['description'] : '';
        $remarks = isset($equipment_remarks[$i]) ? $equipment_remarks[$i] : '';
        $cost = isset($equipment_costs[$i]) ? $equipment_costs[$i] : '';  
        
        $stmtEle->bind_param("isssss", $company_id, $tool_name, $specification, $quantity, $cost, $remarks);
        $stmtEle->execute();
    }
    $stmtEle->close();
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
    
   echo "<script>
        alert('All tool data submitted successfully!');
        window.location.href = index.php // Optional: refreshes to prevent resubmission
    </script>";
    exit;
}
?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Tools Cost Entry</title>
            <style>
                :root {
                    --primary-color: #2196F3;
                    --accent-color: #1976D2;
                    --success-color: #4CAF50;
                    --text-color: #333;
                    --border-color: #e0e0e0;
                }

                body {
                    font-family: "Inter", sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            font-optical-sizing: auto;
  font-weight: 500 ;
  font-style: normal;

            margin: 0;
            padding-bottom: 40px;

                }

                .form-container {
                    max-width: 1200px;
                    margin: 30px auto;
                    padding: 30px;
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
                }

                h2 {
                    color: var(--primary-color);
                    text-align: center;
                    margin-bottom: 30px;
                    font-weight: 600;
                }

                h3 {
                    color: var(--accent-color);
                    margin: 40px 0 20px;
                    padding-bottom: 10px;
                    border-bottom: 2px solid var(--border-color);
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px;
                    background: white;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                }
                tr:nth-child(even) {
        background-color: #f2f2f2; /* Light gray for even rows */
    }

    tr:nth-child(odd) {
        background-color: #ffffff; /* White for odd rows */
    }
                th, td {
                    padding: 15px;
                    border: 1px solid var(--border-color);
                    text-align: left;
                }

                th {
                    color:white;
                    background:rgb(77, 109, 255);
                    font-weight: 600;
                }

                tr:hover {
                    background: #f8f9fa;
                }

                input[type="number"] {
                    width: 120px;
                    padding: 8px 12px;
                    border: 1px solid var(--border-color);
                    border-radius: 6px;
                    font-size: 14px;
                    transition: all 0.3s ease;
                }

                input[type="number"]:focus {
                    outline: none;
                    border-color: var(--primary-color);
                    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
                }

                button {
                    display: block;
                    width: 200px;
                    margin: 30px auto;
                    padding: 12px 24px;
                    background: var(--success-color);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    font-size: 16px;
                    font-weight: 500;
                    cursor: pointer;
                    transition: background 0.3s ease;
                }

                button:hover {
                    background: #388E3C;
                }

                @media (max-width: 768px) {
                    .form-container {
                        padding: 15px;
                        margin: 15px;
                    }

                    table {
                        display: block;
                        overflow-x: auto;
                    }

                    input[type="number"] {
                        width: 100px;
                    }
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
            </style>
            
        </head><?php include_once('includes/header.php'); ?>
        <body>
            
            <div class="form-container">
                <h2>Tools Cost Entry</h2>
               
<form method="POST">
    <input type="hidden" name="company_id" value="<?php echo $company_id; ?>">
    <p><strong>Company:</strong> <?php echo htmlspecialchars($company_name); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($contact_name); ?> | <strong>Email:</strong> <?php echo htmlspecialchars($email); ?> | <strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
 <h3>Equipment</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Name of the Equipment</th>
                <th>Specification</th>
                <th>Quantity</th>
                <th>Cost(per unit)</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
 
            <?php foreach ($equipment_list as $i => $tool): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($tool['name']) ?></td>
                    <td><?= htmlspecialchars($tool['specs']) ?></td>
                    <td><?= htmlspecialchars($tool['quantity']) ?></td>
                    <td><input type="text" name="equipment_cost[]" placeholder="Enter cost"></td>
                    <td><input type="text" name="equipment_remarks[]" placeholder="Enter remarks"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h3>Consumables</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Name of the Equipment</th>
                <th>Specification</th>
                <th>Quantity</th>
                <th>Cost(per unit)</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
 
            <?php foreach ($mandatory_consumables as $i => $tool): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($tool['name']) ?></td>
                    <td><?= htmlspecialchars($tool['description']) ?></td>
                    <td><?= htmlspecialchars($tool['quantity']) ?></td>
                    <td><input type="text" name="mandatory_cost[]" placeholder="Enter cost"></td>
                    <td><input type="text" name="mandatory_remarks[]" placeholder="Enter remarks"></td>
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
                    <td><input type="text" name="networking_cost[]" placeholder="Enter cost"></td>
                    <td><input type="text" name="networking_remarks[]" placeholder="Enter remarks"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br><button type="submit">Submit</button>
</form>

