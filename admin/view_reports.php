<?php
// session_start() header.php mein included hai
include '../includes/header.php';
// NOTE: db_connect is already included in header.php.

if ($_SESSION['user_type'] !== 'admin') {
    header("Location: ../logout.php");
    exit;
}

// FIX 1: SQL Query mein CASE statement ka istemal kiya gaya hai taaki sahi status fetch ho
$sql_reports = "
    SELECT
        a.appointment_id AS report_id, 
        u.name AS patient_name,
        h.hospital_name,
        a.appointment_date AS report_date, 
        a.service_type,
        a.service_details,
        
        CASE
            WHEN a.service_type = 'Testing' THEN a.test_result 
            WHEN a.service_type = 'Vaccination' THEN a.vaccine_status 
            ELSE 'N/A' 
        END AS final_status 

    FROM appointments a
    JOIN users u ON a.patient_id = u.user_id
    LEFT JOIN hospitals h ON a.hospital_id = h.hospital_id
    WHERE a.status = 'completed'
    ORDER BY a.appointment_date DESC
";

$result_reports = $conn->query($sql_reports);

if ($result_reports === FALSE) {
    die("Error fetching reports: " . $conn->error);
}

// Custom CSS for Glass Theme and Dark/Light Mode compatibility
echo '
<style>
    /* 1. Glass Card for Table Container */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); /* Use header variable */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 2. Table Header (Slightly Darker Glass) */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .light-mode .glass-table-header {
        background: rgba(200, 200, 200, 0.8); /* Light mode specific header */
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 3. Table Row (Subtle Hover & Text Color) */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05); /* Dark hover effect */
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05); /* Light hover effect */
    }
    .glass-table-row td {
        color: var(--text-color); /* FIX: Use text-color variable */
    }
    
    /* 4. Main Heading Color Fix */
    .page-title {
        color: var(--text-color); /* Inherit Dark/Light color */
    }
    
    /* 5. Status Tag Styles (DARK MODE DEFAULTS) */
    .status-tag {
        padding: 4px 8px;
        border-radius: 9999px; 
        font-weight: 600;
        font-size: 0.75rem; 
        display: inline-flex;
        align-items: center;
    }
    /* Dark Mode Tag Colors */
    .tag-positive { background-color: rgba(239, 68, 68, 0.3); color: #f87171; } 
    .tag-negative { background-color: rgba(16, 185, 129, 0.3); color: #34d399; } 
    .tag-vaccinated { background-color: rgba(99, 102, 241, 0.3); color: #818cf8; } 
    .tag-n-a { background-color: rgba(107, 114, 128, 0.2); color: #9ca3af; } 

    /* 6. Status Tag Styles (LIGHT MODE OVERRIDES) */
    .light-mode .tag-positive { 
        background-color: rgba(239, 68, 68, 0.1); 
        color: #dc2626; /* Darker red text */
    }
    .light-mode .tag-negative { 
        background-color: rgba(16, 185, 129, 0.1); 
        color: #059669; /* Darker green text */
    }
    .light-mode .tag-vaccinated { 
        background-color: rgba(99, 102, 241, 0.1); 
        color: #4f46e5; /* Darker indigo text */
    }
    .light-mode .tag-n-a { 
        background-color: rgba(107, 114, 128, 0.1); 
        color: #4b5563; /* Darker gray text */
    }

    /* 7. No Records Message Fix */
    .no-reports-message {
        color: var(--text-color);
    }
    .light-mode .text-gray-400 {
        color: #6b7280; /* Standard light mode gray */
    }

    /* 8. Download Button Styling */
    .download-btn {
        transition: all 0.2s ease-in-out;
    }
    .download-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 1px 5px rgba(16, 185, 129, 0.5); /* Subtle glow */
    }
</style>
';
?>

<div class="container mx-auto max-w-7xl p-6">
    <h2 class="text-3xl font-extrabold page-title mb-6">
        <i class="fas fa-chart-bar mr-3 text-cc-green"></i> Detailed Patient Reports
    </h2>

    <div class="glass-table-container overflow-x-auto">
        <table class="min-w-full divide-y divide-white/10">

            <thead class="glass-table-header">
                <tr>
                    <th class="px-6 py-4 text-left text-sm tracking-wider">Patient Name</th>
                    <th class="px-6 py-4 text-left text-sm tracking-wider">Hospital</th>
                    <th class="px-6 py-4 text-left text-sm tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-sm tracking-wider">Service Type</th>
                   
                    <th class="px-6 py-4 text-center text-sm tracking-wider">Result/Status</th>
                    <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
                <?php if ($result_reports->num_rows > 0): ?>
                    <?php while ($row = $result_reports->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['hospital_name'] ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo date("d-M-Y", strtotime($row['report_date'])); ?></td>

                            <td >
                                <span class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['service_details']); ?></span>
                            </td>

                            

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <?php
                                $status = strtolower(htmlspecialchars($row['final_status']));
                                $display_status = ucwords(str_replace('_', ' ', $status));
                                $icon = '';
                                $tag_class = 'tag-n-a'; // Default

                                if ($row['service_type'] === 'Testing') {
                                    if ($status === 'positive') {
                                        $tag_class = 'tag-positive';
                                        $icon = '<i class="fas fa-exclamation-circle mr-1"></i>';
                                    } elseif ($status === 'negative') {
                                        $tag_class = 'tag-negative';
                                        $icon = '<i class="fas fa-check-circle mr-1"></i>';
                                    }
                                } elseif ($row['service_type'] === 'Vaccination' && $status !== 'n/a') {
                                    $tag_class = 'tag-vaccinated';
                                    $icon = '<i class="fas fa-syringe mr-1"></i>';
                                }
                                ?>
                                <span class="status-tag <?php echo $tag_class; ?>">
                                    <?php echo $icon . ($status === 'n/a' ? 'N/A' : $display_status); ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="generate_pdf.php?report_id=<?php echo $row['report_id']; ?>" 
                                   target="_blank" 
                                   class="download-btn inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-cc-green bg-cc-green/10 hover:bg-cc-green/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cc-green">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-400 no-reports-message">
                            <i class="fas fa-box-open mr-2"></i> No completed reports found yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>