<?php 
// NOTE: session_start() must be the very first thing in your PHP document.
session_start();
include '../includes/header.php'; 
include '../db_connect.php'; 

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') { 
    header("Location: ../logout.php"); 
    exit; 
}

$patient_id = $_SESSION['user_id'];

// NOTE: Use prepared statements to prevent SQL Injection in production code.
$sql = "SELECT 
            a.*, 
            h.hospital_name,
            a.service_type /* Explicitly select the correct column */
        FROM appointments a
        JOIN hospitals h ON a.hospital_id = h.hospital_id
        WHERE a.patient_id = '$patient_id'
        ORDER BY a.appointment_date DESC, a.status ASC";

$result = $conn->query($sql);

// Custom CSS: Now based on your superior dynamic logic
echo '
<style>
    /* --- DARK MODE (Glass Theme) STYLES: Base CSS --- */

    /* 1. Heading Color (Fix: Use variable for dynamic color) */
    .page-title { 
        color: var(--text-color) !important; 
    }

    /* 2. Glass Container - Always use this class in HTML */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); /* Dynamic glass background */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 3. Table Header - Always use this class in HTML */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .glass-table-header th {
        color: #3b82f6; /* Blue heading for contrast */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 4. Table Row - Always use this class in HTML */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: var(--text-muted); /* Divider color */
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05); /* Dark Mode hover effect */
    }
    .glass-table-row td {
        color: var(--text-color); /* Main dynamic text color */
    }
    
    /* 5. Info Message - Always use this class in HTML */
    .glass-info-message {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(59, 130, 246, 0.2); 
        border-left: 5px solid #3b82f6; 
        color: var(--text-color);
    }
    .glass-info-message a { 
        color: var(--text-color);
    }
    .glass-info-message p {
        color: var(--text-color);
    }


    /* --- LIGHT MODE OVERRIDES: .light-mode class is applied on <body>/<html> --- */
    
    /* 1. Light Container Override */
    .light-mode .glass-table-container {
        background: #ffffff; 
        border: 1px solid #e5e7eb; 
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        /* Remove glass effects in light mode */
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }
    
    /* 2. Light Header Override */
    .light-mode .glass-table-header {
        background: #f3f4f6; /* Very light gray */
        border-bottom: 1px solid #e5e7eb;
    }
    .light-mode .glass-table-header th {
        color: #1f2937; /* Dark text for headings */
    }

    /* 3. Light Row Override */
    .light-mode .glass-table-row:hover {
        background-color: #f9fafb; /* Lighter hover effect */
    }
    
    /* 4. Light Info Message Override */
    .light-mode .glass-info-message {
        background: #eff6ff; 
        border-left: 5px solid #3b82f6; 
    }
    
    /* 5. Hardcoded Tailwind Classes Fix (Light Mode mein force dark text) */
    .light-mode .glass-table-row td .text-white, 
    .light-mode .glass-table-row td .text-gray-300 {
        color: var(--text-color) !important; /* Forces dark color for hospital name/date */
    }
    
    /* 6. Status Badge Fix (Border Radius Added!) */
    .status-badge {
        /* Common style for all badges */
        display: inline-block;
        padding: 4px 10px;
        font-size: 0.75rem; /* text-xs */
        font-weight: 600; /* font-semibold */
        text-transform: capitalize;
        /* CRITICAL: Added border-radius for rounded corners */
        border-radius: 9999px; 
    }
    
    .status-pending { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; } 
    .status-approved { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .status-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .status-completed { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    
</style>
';
?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold page-title mb-6"> 
        <i class="fas fa-calendar-check mr-3 text-blue-400"></i> My Booked Appointments
    </h2>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="glass-table-container overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10"> 
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Hospital</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Service Type</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Date & Time</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Test Result</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10"> 
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white"> 
                                <i class="fas fa-hospital mr-1 text-red-400"></i> <?php echo htmlspecialchars($row['hospital_name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php 
                                    $service_type = htmlspecialchars($row['service_type']);
                                    $type_class = ($service_type == 'Testing' ? 'text-blue-400' : 'text-green-400');
                                ?>
                                <span class="capitalize font-bold <?php echo $type_class; ?>">
                                    <?php echo $service_type; ?>
                                </span>
                                <?php if (!empty($row['vaccine_type'])): ?>
                                    <br><span class="text-xs text-gray-400">(<?php echo htmlspecialchars($row['vaccine_type']); ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                <?php echo date("d-M-Y", strtotime($row['appointment_date'])); ?><br>
                                <span class="text-xs text-gray-400"><?php echo empty($row['time_slot']) ? 'TBD' : htmlspecialchars($row['time_slot']); ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                    $status = $row['status'];
                                    $class = '';
                                    if ($status == 'approved') $class = 'status-approved';
                                    elseif ($status == 'rejected') $class = 'status-rejected';
                                    elseif ($status == 'completed') $class = 'status-completed';
                                    else $class = 'status-pending';
                                ?>
                                <span class="status-badge <?php echo $class; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php 
                                    $result_text = strtoupper($row['test_result']);
                                    if ($result_text == 'POSITIVE') {
                                        echo '<span class="text-red-400 font-bold">POSITIVE</span>';
                                    } elseif ($result_text == 'NEGATIVE') {
                                        echo '<span class="text-green-400 font-bold">NEGATIVE</span>';
                                    } else {
                                        echo '<span class="text-gray-400">N/A</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-6 glass-info-message rounded-lg" role="alert">
            <p class="font-bold">No Appointments Found</p>
            <p>You haven't booked any appointments yet. <a href="book_appointment.php" class="font-semibold underline text-blue-700 hover:text-blue-900">Book Now!</a></p>
        </div>
    <?php endif; ?>
    
    <?php $conn->close(); ?>
</div>

<?php include '../includes/footer.php'; ?>