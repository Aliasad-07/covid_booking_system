<?php
session_start();
// NOTE: FPDF ki class definition se pehle session start hona zaroori hai

// --- PATH 1: Database Connection Path ---
$db_path = '../includes/db_connect.php'; 
if (file_exists($db_path)) {
    include $db_path; 
} else {
    die("❌ Configuration Error: Database connection file not found at " . htmlspecialchars($db_path));
}

// --- 2. FPDF LIBRARY INCLUDE ---
// Aapke p.PNG screenshot ke mutabiq, FPDF file 'libs/fpdf.php' mein hai, na ke 'libs/fpdf/fpdf.php' mein.
// Maine path ko '../libs/fpdf.php' kar diya hai. Agar phir bhi error aaye, toh path '../libs/fpdf/fpdf.php' dobara check karein.
$fpdf_path = '../libs/fpdf.php'; 
if (file_exists($fpdf_path)) {
    require($fpdf_path); 
} else {
    die("❌ FATAL ERROR: FPDF library not found. Please check the path: " . htmlspecialchars($fpdf_path));
}


// --- FPDF CLASS DEFINITION ---
// VS Code ke warnings ko hatane ke liye
if (!class_exists('FPDF')) {
    abstract class FPDF {
        public function AddPage($orientation='P', $size='A4', $rotation=0) {}
        public function SetFont($family, $style = '', $size = 12) {}
        public function SetTextColor($r, $g = -1, $b = -1) {}
        public function Cell($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = 'L', $fill = false, $link = '') {}
        public function Ln($h = '') {}
        public function GetY() {}
        public function Line($x1, $y1, $x2, $y2) {}
        public function SetLineWidth($width) {}
        public function SetDrawColor($r, $g = -1, $b = -1) {}
        public function SetFillColor($r, $g = -1, $b = -1) {}
        public function Output($dest = 'I', $name = '', $isUTF8 = false) {}
        public function AliasNbPages() {}
        public function SetY($y) {}
        public function PageNo() {}
        public function Rect($x, $y, $w, $h, $style='') {}
        public function SetX($x) {}
        public function Image($file, $x, $y, $w=0, $h=0, $type='', $link='') {}
    } 
}


// Access Check
if ($_SESSION['user_type'] !== 'patient' || !isset($_GET['appointment_id']) || !isset($_GET['service'])) {
    header("Location: ../logout.php");
    exit;
}

$appointment_id = intval($_GET['appointment_id']);
$service_type = htmlspecialchars($_GET['service']);
$patient_id = $_SESSION['user_id'];


// Data fetch karne ki Query (u.PNG mein 'name' aur 'mobile' columns use kiye hain)
$sql_data = "
    SELECT
        u.name AS patient_name,
        u.mobile AS patient_mobile,
        h.hospital_name,
        a.appointment_date,
        a.service_type,
        a.service_details,
        a.test_result,
        a.vaccine_status 
    FROM appointments a
    JOIN users u ON a.patient_id = u.user_id
    LEFT JOIN hospitals h ON a.hospital_id = h.hospital_id
    WHERE a.appointment_id = ? AND a.patient_id = ? AND a.status = 'completed'
";

$stmt = $conn->prepare($sql_data);
if ($stmt === false) {
    die('SQL Prepare failed: ' . $conn->error);
}
$stmt->bind_param("ii", $appointment_id, $patient_id);
$stmt->execute();
$result_data = $stmt->get_result();
$report_data = $result_data->fetch_assoc();
$stmt->close();

if (!$report_data) {
    die("Error: Result not found or access denied.");
}

// Data Clean up
$patient_name = htmlspecialchars($report_data['patient_name']);
$patient_mobile = htmlspecialchars($report_data['patient_mobile']); 
$hospital_name = htmlspecialchars($report_data['hospital_name'] ?? 'N/A');
$report_date = date("d-M-Y", strtotime($report_data['appointment_date']));
$vaccine_type = htmlspecialchars($report_data['service_details'] ?? 'N/A');
$final_status = ''; 

if ($service_type == 'Testing') {
    $final_status = ucwords($report_data['test_result'] ?? 'N/A');
} else if ($service_type == 'Vaccination') {
    $final_status = ucwords(str_replace('_', ' ', $report_data['vaccine_status'] ?? 'N/A'));
}

// FPDF Class Definition (Basic Admin class copy)
class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',18);
        $this->SetTextColor(16, 185, 129);
        $this->Cell(0,10,'COVID Care Official Document',0,1,'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// =========================================================
// --- PDF GENERATION LOGIC ---
// =========================================================

$pdf = new PDF();
$pdf->AliasNbPages();
// A5 Size for Certificate (ID card jaisa look dene ke liye)
// Testing Report ke liye A4 use karenge.

if ($service_type == 'Vaccination') {
    // Vaccination: A5 size mein ID card/Certificate
    $pdf->AddPage('P', 'A5'); 
} else {
    // Testing: A4 size mein standard report
    $pdf->AddPage('P', 'A4');
}

$pdf->SetAutoPageBreak(true, 10);
$pdf->SetTextColor(50, 50, 50);


if ($service_type == 'Testing') {
    // --- 1. TESTING REPORT LOGIC (A4 Size) ---
    
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Patient Test Report',0,1,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->SetFillColor(240, 240, 240); 

    $fields = [
        'Patient Name' => $patient_name,
        'Patient Mobile' => $patient_mobile, 
        'Test Date' => $report_date,
        'Testing Center' => $hospital_name,
    ];

    foreach ($fields as $label => $value) {
        $pdf->Cell(50, 8, $label . ':', 1, 0, 'L', true);
        $pdf->Cell(140, 8, $value, 1, 1, 'L');
    }

    $pdf->Ln(15);
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(0,10,'Final Test Result',0,1,'L');
    
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50, 8, 'Result Status:', 1, 0, 'L', true);
    $status_color = (strtolower($final_status) === 'positive') ? [255, 0, 0] : [16, 185, 129];
    $pdf->SetTextColor($status_color[0], $status_color[1], $status_color[2]);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(140, 8, $final_status, 1, 1, 'L');
    $pdf->SetTextColor(50, 50, 50); // Reset color
    
    // Signature Placeholder (A4 Report ke liye)
    $pdf->Ln(30);
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 5, 'Digitally Approved by: COVID Care Administrator', 0, 1, 'R');
    $pdf->Line(140, $pdf->GetY() - 2, 200, $pdf->GetY() - 2); 

    $filename = 'Test_Report_' . str_replace(' ', '_', $patient_name) . '_' . $appointment_id . '.pdf';


} elseif ($service_type == 'Vaccination') {
    // --- 2. VACCINATION CERTIFICATE LOGIC (A5 Size - ID Card Style) ---
    $pdf->SetFont('Arial','I',12);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Cell(0, 10, 'COVID-19 Vaccination Certificate', 0, 1, 'C');
    $pdf->Ln(5);

    // --- PATIENT INFO BOX ---
    // A5 width: 148mm. Use coordinates for centering and clean look.
    $center_x = 74; 
    
    $pdf->SetFont('Arial','B',24);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Cell(0, 15, $patient_name, 0, 1, 'C');
    
    $pdf->SetFont('Arial','',12);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->Cell(0, 5, 'Mobile: ' . $patient_mobile, 0, 1, 'C');
    $pdf->Ln(5);
    
    // --- VACCINATION STATUS (Highlighted Box) ---
    // Box centered: Width 100mm. Start X: 74 - (100/2) = 24
    $box_w = 100;
    $box_x = $center_x - ($box_w / 2);
    
    $pdf->SetFillColor(230, 255, 240); // Light Greenish BG
    $pdf->SetDrawColor(16, 185, 129); // Green Border
    $pdf->SetLineWidth(0.5);
    $pdf->Rect($box_x, $pdf->GetY(), $box_w, 22, 'FD'); 

    $pdf->SetY($pdf->GetY() + 4);
    $pdf->SetFont('Arial','B',10);
    $pdf->SetTextColor(16, 185, 129);
    $pdf->Cell(0, 5, 'VACCINATION STATUS', 0, 1, 'C');

    $pdf->SetY($pdf->GetY() + 2);
    $pdf->SetFont('Arial','B',16);
    $status_color = (strpos(strtolower($final_status), 'done') !== false) ? [16, 185, 129] : [239, 68, 68];
    $pdf->SetTextColor($status_color[0], $status_color[1], $status_color[2]);
    $pdf->Cell(0, 5, strtoupper($final_status), 0, 1, 'C');
    $pdf->Ln(10);
    
    // Back to normal colors
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetFont('Arial','',12);

    // Details Table (Centered)
    $table_w = 120; // 120mm width
    $pdf->SetX($center_x - ($table_w / 2));
    $pdf->Cell($table_w, 1, '', 0, 1, 'L'); // New line
    
    $pdf->SetX($center_x - ($table_w / 2));
    $pdf->Cell(50, 8, 'Vaccine Type:', 0);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(70, 8, $vaccine_type, 0, 1);
    
    $pdf->SetX($center_x - ($table_w / 2));
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50, 8, 'Issued by:', 0);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(70, 8, $hospital_name, 0, 1);
    
    $pdf->SetX($center_x - ($table_w / 2));
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50, 8, 'Date of Service:', 0);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(70, 8, $report_date, 0, 1);

    // --- STAMP/SEAL Placeholder ---
    $pdf->Ln(15);
    $pdf->SetFont('Arial','I',10);
    $pdf->SetTextColor(100, 100, 100);
    
    // Agar aapke paas image ho to:
    // $pdf->Image('../images/covid_care_stamp.png', $center_x + 20, $pdf->GetY() - 5, 30); 

    // Digital Seal Line (Right aligned)
    $pdf->SetX($center_x + 10);
    $pdf->Cell(0, 5, 'Digitally Approved by Covid Care', 0, 1, 'R');
    $pdf->SetLineWidth(0.5);
    $pdf->SetDrawColor(0, 0, 0);
    $pdf->Line($center_x + 10, $pdf->GetY() - 2, 135, $pdf->GetY() - 2); 

    $filename = 'Vaccination_Certificate_' . str_replace(' ', '_', $patient_name) . '_' . $appointment_id . '.pdf';

} else {
    die("Invalid service type.");
}

// Final Output
$pdf->Output('I', $filename); 
$conn->close();
?>