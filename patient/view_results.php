<?php
// NOTE: session_start() must be the very first thing in your PHP document.
session_start();
include '../includes/header.php';
include '../db_connect.php';

if ($_SESSION['user_type'] !== 'patient') {
    header("Location: ../logout.php");
    exit;
}

$patient_id = $_SESSION['user_id'];

// Completed appointments ke results fetch karna
$sql = "SELECT a.*, h.hospital_name, 
                CASE 
                    WHEN a.service_type = 'Testing' THEN a.test_result 
                    WHEN a.service_type = 'Vaccination' THEN a.vaccine_status 
                    ELSE 'N/A' 
                END AS final_result
        FROM appointments a
        JOIN hospitals h ON a.hospital_id = h.hospital_id
        WHERE a.patient_id = '$patient_id' AND a.status = 'completed'
        ORDER BY a.appointment_date DESC";

$result = $conn->query($sql);
// Error check for the main query
if ($result === FALSE) {
    die("Error fetching detailed history: " . $conn->error);
}

// Vaccination Dose Count
$sql_vaccine_count = "SELECT 
    SUM(CASE WHEN vaccine_status = 'dose_1_done' THEN 1 ELSE 0 END) AS dose_1_count,
    SUM(CASE WHEN vaccine_status = 'dose_2_done' THEN 1 ELSE 0 END) AS dose_2_count
    FROM appointments 
    WHERE patient_id = '$patient_id' AND service_type = 'Vaccination' AND status = 'completed'";

$res_vaccine_count = $conn->query($sql_vaccine_count);
// Error check for vaccine count query
if ($res_vaccine_count === FALSE) {
    die("Error fetching vaccine count: " . $conn->error);
}
$res_vaccine_count = $res_vaccine_count->fetch_assoc();


// Latest test result fetch karna
$sql_latest_test = "SELECT test_result FROM appointments WHERE patient_id = '$patient_id' AND service_type = 'Testing' AND status = 'completed' ORDER BY appointment_date DESC LIMIT 1";
$res_latest_test = $conn->query($sql_latest_test);

if ($res_latest_test === FALSE) {
    die("Error fetching latest test: " . $conn->error);
}

$latest_result = $res_latest_test->num_rows > 0 ? $res_latest_test->fetch_assoc()['test_result'] : 'NA';


// Custom CSS for Glass Theme
echo '
<style>
    /* ---------------------------------------------------- */
    /* --- BASE STYLES (Dynamic/Dark Mode Default) --- */
    /* ---------------------------------------------------- */
    
    .page-title {
        color: var(--text-color) !important; 
    }

    .glass-card-main {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); 
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
        color: var(--text-color); 
    }
    .glass-card-main h3 {
        color: var(--text-color); 
        border-color: rgba(255, 255, 255, 0.1);
    }
    
    .glass-summary-card {
        backdrop-filter: blur(5px) saturate(150%); 
        -webkit-backdrop-filter: blur(5px) saturate(150%);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        color: var(--text-color);
    }
    
    /* ADDED: Summary Card Label Fix */
    .glass-summary-card .summary-label {
        /* Default: Dark Mode mein gray */
        color: #d1d5db; 
    }
    .light-mode .glass-summary-card .summary-label {
        /* Light Mode: Black/Dark text */
        color: var(--text-color) !important; 
    }


    /* Customizing Summary Card Colors (Mostly constant colors) */
    .glass-summary-card.status-completed {
        background: rgba(16, 185, 129, 0.2); 
        border-top: 4px solid #10b981; 
    }
    .glass-summary-card.status-pending-red {
        background: rgba(239, 68, 68, 0.2); 
        border-top: 4px solid #ef4444; 
    }
    .glass-summary-card.status-pending-yellow {
        background: rgba(251, 191, 36, 0.2); 
        border-top: 4px solid #f59e0b;
    }
    .glass-summary-card.result-positive {
        background: rgba(239, 68, 68, 0.2); 
        border-top: 4px solid #ef4444;
    }
    .glass-summary-card.result-negative {
        background: rgba(16, 185, 129, 0.2); 
        border-top: 4px solid #10b981;
    }
    .glass-summary-card.result-na {
        background: rgba(59, 130, 246, 0.2); 
        border-top: 4px solid #3b82f6;
    }

    /* Table Styles */
    .glass-table-container thead {
        background: rgba(0, 0, 0, 0.3); 
    }
    .glass-table-container th {
        color: var(--text-muted); 
        text-transform: uppercase;
    }
    .glass-table-container tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05); 
    }
    .glass-table-container td {
        color: var(--text-color); 
        border-color: rgba(255, 255, 255, 0.1);
    }
    .glass-table-container td.text-white,
    .glass-table-container td.text-gray-400 {
        color: var(--text-color) !important; 
    }

    /* ---------------------------------------------------- */
    /* --- LIGHT MODE OVERRIDES (.light-mode body class) --- */
    /* ---------------------------------------------------- */

    .light-mode .glass-card-main {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }
    .light-mode .glass-card-main h3 {
        border-color: #e5e7eb;
    }
    
    .light-mode .glass-summary-card {
        background: #f9fafb; 
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }
    .light-mode .glass-summary-card.status-completed { background: #d1fae5; }
    .light-mode .glass-summary-card.status-pending-red { background: #fee2e2; }
    .light-mode .glass-summary-card.status-pending-yellow { background: #fef3c7; }
    .light-mode .glass-summary-card.result-positive { background: #fee2e2; }
    .light-mode .glass-summary-card.result-negative { background: #d1fae5; }
    .light-mode .glass-summary-card.result-na { background: #eff6ff; }


    .light-mode .glass-table-container thead {
        background: #f3f4f6; 
    }
    .light-mode .glass-table-container tbody tr:hover {
        background-color: #f9fafb; 
    }
    .light-mode .glass-table-container td {
        border-color: #e5e7eb;
    }
    .light-mode .glass-table-container td.text-white,
    .light-mode .glass-table-container td.text-gray-400 {
        color: var(--text-color) !important; 
    }
</style>
';
?>

<div class="container mx-auto max-w-6xl">
    <h2 class="text-3xl font-extrabold page-title mb-8">
        <i class="fas fa-history mr-3 text-blue-400"></i> My Results & Vaccination History
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <?php
        // Card 1: Dose 1 Status
        $dose_1_completed = $res_vaccine_count['dose_1_count'] > 0;
        $d1_card_class = $dose_1_completed ? 'status-completed' : 'status-pending-red';
        $d1_text_class = $dose_1_completed ? 'text-green-400' : 'text-2xl font-extrabold';
        $d1_text = $dose_1_completed ? 'Completed' : 'Pending';
        ?>
        <div class="p-6 glass-summary-card <?php echo $d1_card_class; ?>">
            <p class="text-sm font-medium summary-label">Dose 1 Status</p>
            <h3 class="text-2xl font-extrabold <?php echo $d1_text_class; ?> mt-1">
                <?php echo $d1_text; ?>
            </h3>
        </div>

        <?php
        // Card 2: Dose 2 Status
        $dose_2_completed = $res_vaccine_count['dose_2_count'] > 0;
        $d2_card_class = $dose_2_completed ? 'status-completed' : 'status-pending-yellow';
        $d2_text_class = $dose_2_completed ? 'text-green-400' : 'text-2xl font-extrabold';
        $d2_text = $dose_2_completed ? 'Completed' : 'Pending';
        ?>
        <div class="p-6 glass-summary-card <?php echo $d2_card_class; ?>">
            <p class="text-sm font-medium summary-label">Dose 2 Status</p>
            <h3 class="text-2xl font-extrabold <?php echo $d2_text_class; ?> mt-1">
                <?php echo $d2_text; ?>
            </h3>
        </div>

        <?php
        // Card 3: Latest Test Result
        $result_card_class = 'result-na';
        $result_text_class = 'text-2xl font-extrabold';
        $display_result = ($latest_result == 'NA' ? 'No Test Done' : strtoupper($latest_result));

        if ($latest_result == 'positive') {
            $result_card_class = 'result-positive';
            $result_text_class = 'text-2xl font-extrabold';
        } elseif ($latest_result == 'negative') {
            $result_card_class = 'result-negative';
            $result_text_class = 'text-2xl font-extrabold';
        }
        ?>
        <div class="p-6 glass-summary-card <?php echo $result_card_class; ?>">
            <p class="text-sm font-medium summary-label">Latest Test Result</p>
            <h3 class="text-2xl font-extrabold capitalize <?php echo $result_text_class; ?> mt-1">
                <?php echo $display_result; ?>
            </h3>
        </div>
    </div>

    <div class="glass-card-main glass-table-container shadow-xl rounded-xl overflow-x-auto">
        <h3 class="text-xl font-semibold p-6 border-b">Detailed History</h3>

        <?php
        if (isset($result) && $result->num_rows > 0):
        ?>
            <table class="min-w-full divide-y divide-white/10">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Hospital</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Final Result / Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Download</th>

                       
                    </tr>
                    
                </thead>
                <tbody class="divide-y divide-white/10">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold capitalize 
                            
                                <?php
                                echo ($row['service_type'] == 'Testing' ? 'text-blue-400' : 'text-green-400');
                                ?>">
                                <i class="fas <?php echo ($row['service_type'] == 'Testing' ? 'fa-vial' : 'fa-syringe'); ?> mr-2"></i>
                                <?php echo htmlspecialchars($row['service_type']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white"><?php echo htmlspecialchars($row['hospital_name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><?php echo date("d-M-Y", strtotime($row['appointment_date'])); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold capitalize">
                                <?php
                                $final_result = str_replace('_', ' ', $row['final_result']);
                                $res_class = 'text-gray-400';

                                if ($row['service_type'] == 'Testing') {
                                    $res_class = (strtolower($final_result) == 'positive' ? 'text-red-400' : 'text-green-400');
                                } else {
                                    $res_class = 'text-indigo-400';
                                }
                                echo "<span class='{$res_class}'>" . htmlspecialchars(ucwords($final_result)) . "</span>";
                                ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="download_result.php?appointment_id=<?php echo $row['appointment_id']; ?>&service=<?php echo $row['service_type']; ?>"
                                class="text-blue-500 hover:text-blue-400 font-semibold transition duration-150"
                                target="_blank">
                                <i class="fas fa-file-download mr-1"></i> Download
                            </a>
                        </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="p-6 text-gray-400">
                <i class="fas fa-info-circle mr-2"></i> No completed result record was found for you.
            </p>
        <?php endif; ?>
        <?php $conn->close(); ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>