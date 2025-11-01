<?php
$conn = new mysqli("localhost", "root", "", "aictelab");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define electrical tools array at the top level
$electrical_tools = [
    ["Hot Ai iBlower With Soldering Iron", "5Nos"],
    ["Tin Cutter with Spring", "10 units"],
    ["Centrifugal Blower", "1"],
    ["Screwdriver Sets", "2 sets"],
    ["Cutting Mats", "5Nos"],
    ["Vacuum Cleaner", "2Nos"],
    ["Hot Air Gun", "5Nos"],
    ["Micrometer", "5Nos"],
    ["Glue Gun", "5 Nos"],
    ["Air Compressor", ""],
    ["Allen Set Wiench", "5set"],
    ["Tongueand Groove Pliers", "5pcs"],
    ["Non-contact voltage tester", "5pcs"],
    ["Wire Stripper", "5 pcs"],
    ["Fish Tape", "2pcs"],
    ["Flash lights", "2pcs"],
    ["DC Regulated Power Supply", "3units"],
    ["Solder Wicx", "10pcs"],
    ["Filament Dehydrator", "1"],
    ["Reflow Oven", "1"],
    ["Glass Cutter", "1"],
    ["Gypsum", "10kg"],
    ["Digital Multimeter", "5 units"],
    ["Clothes Iron", "5 units"],
    ["Oscilloscope", "4 units"]
];

// Add this array after the electrical_tools array
$mechanical_tools = [
    ["Hacksaw", "5Nos"],
    ["Micro Chisel Set", "3Nos"],
    ["Pliers", "3Sets"],
    ["Manual PCB Drilling Machine", "3Nos"],
    ["PCB power Drilling Machine", "3Nos"],
    ["Cordless Drilling Machines", "2Nos"],
    ["Jigsaw Machines", "2No"],
    ["Power Circular Saw", "2Nos"],
    ["Files Set", "2Sets"],
    ["File Handles", "1Sets"],
    ["Needle Files", "2Sets"],
    ["Pipe Vice", "2Pcs"],
    ["Mini HackSaw", "5Nos"],
    ["Ball Peen Hammer", "5Nos"],
    ["Steel Shaft Claw Hammer", "5Nos"],
    ["Nylon Mallet", "5Pcs"],
    ["RubberMallet", "5Pcs"],
    ["AllenKeySet", "3Sets"],
    ["Dremelmulti tool kit", "2Nos"],
    ["Doubl eended spanner sets", "2Sets"],
    ["12 Piece Open ended Spanner Set", "2Sets"],
    ["Beltand Disc Sanding Machine", "1No"],
    ["ScrollSaw Machine", "1No"],
    ["Tool Wall covering Perforator", "3pcs"],
    ["Dremel Moto Saw", "1"],
    ["Bench Grinding Machine", "1"],
    ["Power Return Measuring Tape", "5Nos"],
    ["Tri Square8\"", "5Nos"],
    ["Stain less Steel Rule", "5Nos"],
    ["Digital Vernier Caliper", "5Nos"],
    ["Spirit Level", "5Nos"],
    ["Dremel Cordless Rotary Tool", "1"],
    ["Power Router", "1"],
    ["Sewing Machine", "2"],
    ["Impact Drill", "3Units"],
    ["Ratchet Set", "2Units"],
    ["Router Bit Starter kit", "1"],
    ["Scroll Saw", "1"]
];

// Add after the mechanical_tools array
$mandatory_consumables = [
    ["Vacuum Cleaner", ""],
    ["Hot Air Gun", "5Nos"],
    ["Measuring Equipment [Vernier calliper (0-200/0.01), Vernier <br>height gauge(0-1000mm),  Micrometer 0-50, <br>50-100/0.001inside and outside)], Metal Scaleetc", ""],
    ["Fire Extinguisher", ""],
    ["First Aid Box", ""],
    ["Digital Multimeter", "5units"],
    ["Clothes Iron", "5units"],
    ["Electronic Component Repository(LCRMeter,Variacetc)", ""],
    ["3D printer Filament", "2rolls"],
    ["Acrylic Sheets", "2sheets each"],
    ["Foam Sheets", "2sheets each"],
    ["Ply Boards", "2sheets each"],
    ["Nylon Rods", "5each each"],
    ["Nuts", "100each"],
    ["Bolts", "100each"],
    ["Screws", "100each"],
    ["Washers", "100each"],
    ["Studs", "5each"],
    ["Nails", "100each"],
    ["Adhesives", "10each"],
    ["2Way Tapes", "20rolls"],
    ["PVC Pipes", "1each"],
    ["Aluminum Channels", "2each"],
    ["PCB Drill Bits", "20each"],
    ["Drill Bits 3-6mm", "20each"],
    ["Drill Bits 8-12mm", "5each"],
    ["Carpentry Boring Bits", "1kit"],
    ["Electronic Activeand Passive components", "10each"],
    ["USB Cables", "10"],
    ["Radium Cutter Knives", "10"],
    ["Glue Stichs", "50"],
    ["HackSaw Blades", "10each"],
    ["9V Battery Snaps", "20"],
    ["LAN Cables", "5"],
    ["9V Batteries", "20"],
    ["Sensor set including sensors for Home/Industry/Agriculture <br>Automation, Medical diagnosis", "10 sets"],
    ["Arduino UNO boards", "10 sets"],
    ["NodeMCU (ESP8266) boards", "10sets"],
    ["Raspberry Pi4 boards", "05sets"],
    ["Beagle Bone AI", "05sets"],
    ["Beagle Bone-Black-Wireless", "05sets"],
    ["Peripheral sets for Arduino/NodeMCU/RaspberryPi", "10sets"],
    ["ESP32 CAM Development Board WiFi-I-Bluetooth", "05sets"],
    ["Solnoi Electronics Raspberry Pi3Camera Module", "05sets"]
];


// Add the equipment specifications array
$mandatory_equipment = [
    ["3D Printer (Resin)", [
        "Print Size(L*W*H)(mm): 119*65*160mm",
        "Nozzle Diameter (mm): 0.03mm-0.5mm",
        "Ideal Filament: resin",
        "Build Volume: 9.8*8.7*8.7 in",
        "Printing speed: 300mm/s(Max)"
    ]],
    ["3D Printer", [
        "Operating screen: 4.3\" LCD Touch-control Screen",
        "Material: PLA/ABS/PETG/TPU",
        "Connection method: MicroSD Card",
        "Build Volume: 400*400 mm",
        "Dual Nozzle, FDM:",
        "Printing speed: 600mm/s(Max)",
        "Nozzle Temperature: 400°C"
    ]],
    ["3D Scanner", [
        "Scan Mode: Fixed scan (Turntable)",
        "Fixed Scan (Without Turntable)",
        "Scan speed: Maximum <2 min",
        "Minimum <8s",
        "Point distance: 0.17 mm – 0.2 mm",
        "Accuracy: Single Scan",
        "Accuracy Scan",
        "Suitable distance: 290 – 480 mm",
        "Light source: White light LED",
        "Maximum scan volume: 200 mm*200 mm*200 mm (Turntable)",
        "700 mm* 700 mm *700 mm (Without Turntable)",
        "Minimum scan volume: 30 mm*30 mm* 30 mm (Turntable)",
        "30 mm*30 mm* 30 mm (Without Turntable)"
    ]],
    ["CO2 Laser Cutting Machine", [
        "Laser power: 40W",
        "Working Size: 300 mm*300 mm",
        "Laser Tube: Water cooling sealed glass co2"
    ]],
    ["Laser Engraving", [
        "Overall Dimensions(W*D*H): 320 mm*315 mm*270 mm",
        "Laser Power: 1600 mW",
        "Wavelength: 450 nm",
        "Supported Materials: Wood, leather, plastic, Fabric, paper, non-transparent acrylic"
    ]],
    ["CNC Carving for PCB Prototyping", [
        "Technology: FDM",
        "Working Area: 160 mm*160 mm*90 mm",
        "Shank Diameter: 0.5 mm – 3.175 mm",
        "Spindle Speed: 6000 – 12000 RPM",
        "Supported Materials: Copper clad for PCB",
        "Operating Environment: Temperature: 10°C – 35°C",
        "Footprint: 11 inch * 8.5 inch *12 inch"
    ]],
    ["CNC Router Machine", [
        "Working Area: 1300 mm * 2500 mm",
        "Guide Rail: 20 mm/25 mm",
        "Linear square Guide Rails"
    ]],
    ["Sublimation Printing Machine", [
        "Functions: Flat press, Mug press, Cap press, Plate press, Cup printing, T-shirts, Keychain.",
        "Temperature Range: 0 – 300°C",
        "Flat Platen size: 12*15 inch"
    ]],
    ["Vinyl cutter", [
        "Cricut Joy/ Cutting Plotter/Crafting/Sticker/20D*15W*15H Centimetres"
    ]],
    ["Mini Desktop metal Lathe", [
        "Mini Lathe, Max Spindle Speed: 1000 – 2000 rpm",
        "Electric: 700*300*300 mm"
    ]],
    ["Mini Desktop milling", [
        "Effective working travel 370(X)mm*280(Y)mm*55(Z)mm",
        "Shape dimension 625*510*410mm",
        "Maximum speed 0-3500mm/min",
        "Carving speed 300-2500mm/min"
    ]],
    ["Drilling M/c", [
        "1HP Motor"
    ]],
    ["Handheld High Speed Drilling M/c", [
        "15000 RPM With accessories"
    ]],
    ["Benchtop Grinder Machine", [
        "Wheel Diameter: 150 mm",
        "Bore Diameter: 12.7 mm",
        "Power Consumption: 300 W"
    ]],
    ["Solder stations", [
        "Soldering Iron: 24 V, AC Voltage",
        "Power: 60 W",
        "Temperature: 160° to 480° c",
        "Heating element: Ceramic Heater"
    ]],
    ["Desoldering M/c", [
        "Desoldering Iron: 24 V, AC Voltage",
        "Vacuum Pressure: 600 mm HG",
        "Power: 80 W"
    ]],
    ["Advanced motorized Sewing Machine", [
        "Machine Type: Motor Operated",
        "Sewing Speed: 20 Stiches per minute",
        "Number of stiches per inch: 0.5",
        "Voltage: 500 V"
    ]],
    ["Portable Welding M/c", [
        "Input capacity: 5.1KVA",
        "Input current: 23.2A",
        "No load voltage: 45V",
        "Output current: 20-180A",
        "Usable electrode: 1.6 – 3.2mm"
    ]],
    ["Refrigerator", [
        "Storage: 180-185 Litres",
        "double door",
        "Preferable Brand: LG, Samsung, Whirlpool"
    ]],
    ["Normal Oven", [
        "Max temp: 250 °C Min temp: Ambient +30°C Volume: 28 to 128 litres"
    ]],
    ["Microwave Oven", [
        "28 lts"
    ]],
    ["Magnifying Glass with stand", [
        "Photo resolution: 2560*1920",
        "Magnification Range: 1600X"
    ]],
    ["Digital Microscope", [
        "Total Magnification: 10.8 – 90X",
        "Working distance: 2D:86 mm",
        "3D:50 mm",
        "Field of view: 25.6*14.4 -3.1*1.7 mm",
        "Ratio: 1:8:3",
        "Observation: Push and Pull",
        "Measuring Function: Line, angle, rectangle",
        "Circle, radian, polygon",
        "Output: HDMI output",
        "Base size: 300*300 mm"
    ]],
    
        ["Mixed Signal Oscilloscope", [
            "Bandwidth: 100 MHz",
            "Analog channels: 4 No’s",
            "Digital channel: 16 No’s",
            "Sample Rate: 1 GSa/s",
            "Automatic Measurements: Frequency, Period, VMean, VMax, VMin, B.W, FRT, FFT, FRR, PVRms, PVMean, LRR, LFR, LFF."
        ]],
        ["Digital Storage Oscilloscope", [
            "4 channel Oscilloscope +EXT+DVM+ auto range function",
            "Bandwidth: 100MHz or better",
            "Sample Rate: 1GS/s or better",
            "Trigger Function: Edge, overtime, pulse, pattern, interval, etc.",
            "Acquisition Rate: Up to 20000 waveform/second per channel or better",
            "Automatic Measurements: Frequency, Period, Average, Pk-Pk, RMS, Period Rms, Min, Max, Rise Time, Fall time, +Width, -Width or more",
            "Display: 7 Inch 64K TFT or better"
        ]],
        ["Signal Generator", [
            "Output Channels: 2 channels (function with arbitrary)",
            "Frequency Range:",
            "Sine: 1µHz – 80 MHz or better",
            "Square: 1µHz – 15 MHz or better",
            "Triangle/Ramp: 1µHz – 2 MHz or better",
            "Pulse: 1µHz – 15MHz or better",
            "Noise Bandwidth: 100MHz or better",
            "Harmonic: 1µHz – 40 MHz or better",
            "Arb: 1µHz – 20MHz or better",
            "Accuracy: ±50ppm or better",
            "Display: 4.3” TFT LCD or better",
            "Waveforms: Sine, Square, Triangle, Pulse, Noise, or better.",
            "Frequency Resolution: Minimum 1µHz or better",
            "Amplitude Range: 1mVpp – 3.5Vpp or better",
            "Sample Rate: 1µSa/s*62.5MSa/s,1µSa/s resolution or better"
        ]],
        ["Variable Power Supply", [
            "Multiple Output 3-circuit high precision power independent controllable output",
            "Output Voltage: 0-32V for CH1 and CH2, 1.8V/2.5V/3.3V/5V for CH3",
            "Ch 1: (0-32V/0-2A) or better",
            "Ch2: (0-32V/0-2A) or better",
            "Ch3:1.8V/2.5V/3.3V/5V or better (switchable), high regulation 5-bit voltage and 4 digit display, The minimum resolution will be10 mV, 1mA or better"
        ]],
   
    ["Bench top Multimeter", [
        "Upto10,000 memory points for data logging or better",
        "Fast reading speed up to 30,000 readings per second or better",
        "4.3inchLCD color display or better",
        "5.5 digit digital DMM with 1 µV resolution or better",
        "Measure DC current down to 10 A range",
        "Graphical display with built-in bar chart, trend, histogram, and statistics",
        "Various measurements: ACV, DCV, ACI, DCI, 2-wire and 4 wire resistance, capacitance, frequency, period, diode, continuity, temperature",
        "Capacitance:1.0000nF-100.0µF or better",
        "Statistical Graphic: Histogram, bar chart, trend graph or more",
        "For 0.5Vrms at 100 mV / 1 V inputs, a frequency upto 1 MHz should be measured"
    ]],
    ["55 inch 4K ultra HD Android smart TV", [
        "Display type: LED",
        "Connectivity: USB, HDMI",
        "Resolution: SVGA (3840x2160)"
    ]],
    ["Heavy Duty Laser Printer", [
        "1"
    ]],
    ["Smart Board", [
        "55 inch"
    ]],
    ["Computer Workstation in networking", [
        "intel i6 (min) 512GB SSD and 128GB RAM"
    ]],
    ["Power Tools", [
        "1. Drilling diameter: 10 Millimetres; Drill spindle connecting thread: 43 Chunk capacity, min./Max : 1.5 – 10 Millimetre. 100 Pcs accessories in carrying case for versatile applications",
        "2. Material: MS and Plastic",
        "3.Package contents: 1 impact drill tool, claw hammer, pliers and knife, spirit level, wrench, drill bit for wood, steel and concrete, screws, wall plugs, screw driving bits and nut bits"
    ]],
    ["Coil Winding Micromotorized", [
        "1"
    ]],
    ["Plotter-Printer", [
        "1"
    ]],
    ["HAM Radio transceiver, antenna and related equipment", [
        "1"
    ]],
    ["Laptops", [
        "intel i6 (min) 512GB SSD and 128GB RAM"
    ]]
];
$networking_tools = [
    ["C-Clamp", "10pcs"],
    ["Ratchet clamp 8inches/200mm", "10pcs"],
    ["Baby Vice 60mm", "5pcs"],
    ["Bench vices", "5units"],
    ["Anvil", "1"]
];
// ... existing code ...
    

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
               <?php
session_start();

$conn = new mysqli("localhost", "root", "", "aicte");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['company_info'])) {
    echo "<div style='text-align: center; margin-top: 50px;'>
            <h2>Error: Company information not found</h2>
            <a href='index.php'>Back to Form</a>
          </div>";
    exit;
}

$company_info = $_SESSION['company_info'];

// Insert into company_orders
$sql_company_orders = "INSERT INTO company_orders (
    company_name, contact_name, email, phone,
    c_clamp_cost, ratchet_clamp_cost, baby_vice_cost,
    bench_vices_cost, anvil_cost, remarks
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql_company_orders);
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("ssssdddddd",
    $company_info['company_name'],
    $company_info['contact_name'],
    $company_info['email'],
    $company_info['phone'],
    $_POST['c_clamp_cost'],
    $_POST['ratchet_clamp_cost'],
    $_POST['baby_vice_cost'],
    $_POST['bench_vices_cost'],
    $_POST['anvil_cost'],
    $_POST['remarks']
);

if (!$stmt->execute()) {
    die("Error inserting into company_orders: " . $stmt->error);
}

$stmt->close();

// Helper function to insert tool orders
function insertToolOrders($conn, $table, $tools, $cost_post_key, $remarks_post_key, $company_info) {
    $sql = "INSERT INTO $table (
        company_name, contact_name, email, phone,
        tool_name, quantity, cost, remarks
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement for $table: " . $conn->error);
    }

    foreach ($tools as $index => $tool) {
        $cost = $_POST[$cost_post_key][$index + 1] ?? 0;
        $remarks = $_POST[$remarks_post_key][$index + 1] ?? '';

        $stmt->bind_param("ssssssds",
            $company_info['company_name'],
            $company_info['contact_name'],
            $company_info['email'],
            $company_info['phone'],
            $tool[0],    // tool_name
            $tool[1],    // quantity
            $cost,
            $remarks
        );

        if (!$stmt->execute()) {
            die("Error inserting into $table: " . $stmt->error);
        }
    }

    $stmt->close();
}

// Example usage for electrical_tools_orders
insertToolOrders($conn, 'electrical_tools_orders', $electrical_tools, 'electrical_cost', 'electrical_remarks', $company_info);

// Mechanical tools
insertToolOrders($conn, 'mechanical_tools_orders', $mechanical_tools, 'mechanical_cost', 'mechanical_remarks', $company_info);

// Mandatory requirements (equipment)
$sql_mandatory = "INSERT INTO mandatory_requirements (
    company_name, contact_name, email, phone, item_name, quantity, cost_per_unit, remarks
) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql_mandatory);
if ($stmt === false) {
    die("Error preparing statement for mandatory_requirements: " . $conn->error);
}

foreach ($mandatory_equipment as $index => $tool) {
    $cost = $_POST['mandatory_cost'][$index + 1] ?? 0;
    $remarks = $_POST['mandatory_remarks'][$index + 1] ?? '';

    $stmt->bind_param("ssssssss",
        $company_info['company_name'],
        $company_info['contact_name'],
        $company_info['email'],
        $company_info['phone'],
        $tool[0],   // item_name
        $tool[1],   // quantity
        $cost,
        $remarks
    );

    if (!$stmt->execute()) {
        die("Error inserting into mandatory_requirements: " . $stmt->error);
    }
}
$stmt->close();

// If you have software_tools_orders, handle similarly:
$sql_software = "INSERT INTO software_tools_orders (
    company_name, contact_name, email, phone,
    software_name, version, cost, remarks
) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql_software);
if ($stmt === false) {
    die("Error preparing statement for software_tools_orders: " . $conn->error);
}

foreach ($software_tools as $index => $tool) {
    $cost = $_POST['software_cost'][$index + 1] ?? 0;
    $remarks = $_POST['software_remarks'][$index + 1] ?? '';

    $stmt->bind_param("ssssssds",
        $company_info['company_name'],
        $company_info['contact_name'],
        $company_info['email'],
        $company_info['phone'],
        $tool[0],   // software_name
        $tool[1],   // version
        $cost,
        $remarks
    );

    if (!$stmt->execute()) {
        die("Error inserting into software_tools_orders: " . $stmt->error);
    }
}
$stmt->close();

echo "<div style='text-align: center; margin-top: 50px;'>
        <script>alert('Data saved successfully!');</script>
        <a href='index.php'>Back to Form</a>
      </div>";

session_destroy();
$conn->close();
?>
