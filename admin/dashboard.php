<?php

// NOTE: session_start() is included via header.php

include '../includes/header.php';
// Database connection is available via db_connect.php which is included in header.php

// CRITICAL FIX: Ensure $conn is set from header.php/db_connect.php
if (!isset($conn) || !$conn instanceof mysqli || $conn->connect_error) {
    // If connection fails, show an error and stop execution
    die('<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin: 20px; border-radius: 5px;">
        <strong>Database Connection Error:</strong> The $conn variable is not set or the connection failed. Please check your **db_connect.php** file and its inclusion path in **header.php**.
        </div>');
}


if ($_SESSION['user_type'] !== 'admin') {
    header("Location: ../logout.php");
    exit;
}

$today_date = date("Y-m-d");
$yesterday_date = date("Y-m-d", strtotime("-1 day"));

// ===============================================
// 1. Fetch CORE Data (Top 4 Cards - Unchanged)
// ===============================================

// A. Pending Hospitals Count
$sql_pending_hospitals = "SELECT COUNT(*) AS count FROM hospitals WHERE is_approved = 0";
$res_pending_hospitals = $conn->query($sql_pending_hospitals);
$pending_hospitals_count = ($res_pending_hospitals && $res_pending_hospitals->num_rows > 0)
    ? $res_pending_hospitals->fetch_assoc()['count'] : 0;

// B. Total Registered Patients Count
$sql_total_patients = "SELECT COUNT(*) AS count FROM users WHERE user_type = 'patient'";
$res_total_patients = $conn->query($sql_total_patients);
$total_patients_count = ($res_total_patients && $res_total_patients->num_rows > 0)
    ? $res_total_patients->fetch_assoc()['count'] : 0;

// C. Total Bookings Count (All appointments)
$sql_total_bookings = "SELECT COUNT(*) AS count FROM appointments";
$res_total_bookings = $conn->query($sql_total_bookings);
$total_bookings_count = ($res_total_bookings && $res_total_bookings->num_rows > 0)
    ? $res_total_bookings->fetch_assoc()['count'] : 0;

// D. Total Approved Hospitals Count 
$sql_total_hospitals = "SELECT COUNT(*) AS count FROM hospitals WHERE is_approved = 1";
$res_total_hospitals = $conn->query($sql_total_hospitals);
$total_hospitals_count = ($res_total_hospitals && $res_total_hospitals->num_rows > 0)
    ? $res_total_hospitals->fetch_assoc()['count'] : 0;

// ===============================================
// 2. Fetch EXPANDED DATA (For New Widgets/Tables)
// ===============================================

// E. Today's New Registrations (Patients)
$sql_new_patients_today = "SELECT COUNT(*) AS count FROM users WHERE user_type = 'patient' AND DATE(created_at) = '$today_date'";
$res_new_patients_today = $conn->query($sql_new_patients_today);
$new_patients_today_count = ($res_new_patients_today) ? $res_new_patients_today->fetch_assoc()['count'] : 0;

// F. Total Vaccines Available (Sum of all stocks)
$sql_total_vaccine_doses = "SELECT SUM(stock_quantity) AS total_doses FROM hospital_vaccine_stock";
$res_total_vaccine_doses = $conn->query($sql_total_vaccine_doses);
$total_vaccine_doses_count = ($res_total_vaccine_doses && $res_total_vaccine_doses->num_rows > 0)
    ? $res_total_vaccine_doses->fetch_assoc()['total_doses'] : 0;

// G. Recent Patient Registrations (Last 5)
$sql_recent_patients = "SELECT user_id, name, created_at FROM users WHERE user_type = 'patient' ORDER BY created_at DESC LIMIT 5";
$res_recent_patients = $conn->query($sql_recent_patients);
$recent_patients = ($res_recent_patients && $res_recent_patients->num_rows > 0) ? $res_recent_patients->fetch_all(MYSQLI_ASSOC) : [];

// H. All Available Vaccines (MODIFIED: Fetching all vaccines from 'vaccines' table)
// We are reusing $top_vaccines variable name for the output table widget.
// H. All Available Vaccines (MODIFIED: Fetching all vaccines from 'vaccines' table)
$sql_top_vaccines = "SELECT  vaccine_id, name FROM vaccines ORDER BY name ASC";
$res_top_vaccines = $conn->query($sql_top_vaccines);

// --- DEBUGGING START ---
if (!$res_top_vaccines) {
    // 1. Agar query syntax error ho
    echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin: 20px; border-radius: 5px; font-family: monospace;">';
    echo "🚨 **SQL Query Failed:**<br>";
    echo "Query: " . htmlspecialchars($sql_top_vaccines) . "<br>";
    echo "Error: " . $conn->error;
    echo '</div>';
    $top_vaccines = []; // Fallback to empty array
} else {
    // 2. Agar query chali, lekin data nahi mila
    $top_vaccines = $res_top_vaccines->fetch_all(MYSQLI_ASSOC);
    
}
// --- DEBUGGING END ---

// Ab yahi $top_vaccines array use hoga HTML mein
// Note: Is $top_vaccines array ko kisi aur variable mein copy karne ki zaroorat nahi.

// I. Yesterday's Completed Appointments
$sql_completed_yesterday = "SELECT COUNT(*) AS count FROM appointments WHERE status = 'completed' AND appointment_date = '$yesterday_date'";
$res_completed_yesterday = $conn->query($sql_completed_yesterday);
$completed_yesterday_count = ($res_completed_yesterday) ? $res_completed_yesterday->fetch_assoc()['count'] : 0;

// J. Data for Monthly Chart (Dummy Data)
$monthly_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'];
$monthly_data_bookings = [1200, 1500, 1400, 1800, 2100, 2000, 2400, 2600, 2900, 3100];
$monthly_data_completed = [900, 1100, 1050, 1400, 1700, 1650, 2000, 2200, 2500, 2750];


// ===============================================
// 3. KPI CALCULATIONS
// ===============================================

// K. System Completion Rate (All Time)
$sql_completed_total = "SELECT COUNT(*) AS count FROM appointments WHERE status = 'completed'";
$res_completed_total = $conn->query($sql_completed_total);
$completed_total_count = ($res_completed_total) 
    ? $res_completed_total->fetch_assoc()['count'] : 0;

$completion_rate = ($total_bookings_count > 0) 
    ? round(($completed_total_count / $total_bookings_count) * 100) : 0; 

// L. Average Stock Level (Dummy for visualization)
$average_stock_level = 75; // Dummy percentage


// ===============================================
// 4. Custom CSS
// ===============================================
?>

<style>
    /* 5. CORE STAT CARD GLASS EFFECT (Unchanged) */
    .glass-stat-card {
        backdrop-filter: blur(10px) saturate(150%);
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.4);
        color: var(--text-color);
        /* Base text color from theme */
        transition: all 0.3s ease-in-out;
        transform: translateZ(0);
        position: relative;
    }

    /* Light Mode Overrides for Glass Card */
    .light-mode .glass-stat-card {
        background: rgba(0, 0, 0, 0.05); /* Lighter translucent base */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.15); 
    }

    /* Text Color Fixes (Ensure dark text in light mode, light text in dark mode) */
    .glass-stat-card h3,
    .glass-stat-card a {
        color: #f3f4f6; /* Default Dark Mode text */
    }

    .light-mode .glass-stat-card h3,
    .light-mode .glass-stat-card a {
        color: #1f2937 !important;
        /* Force Dark text in Light Mode */
    }

    /* Icon and Number Fixes */
    .glass-stat-card i {
        color: rgba(255, 255, 255, 0.9);
    }
    .light-mode .glass-stat-card i {
        color: #1f2937;
        /* Dark icon in light mode */
    }
    /* Number colors will be handled by utility classes like text-orange-400 */

    .glass-stat-card:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 25px 0 rgba(16, 185, 129, 0.4);
    }

    /* Utility classes for colored borders (using custom Tailwind colors) */
    .border-accent-orange { border-left: 5px solid #f97316; } /* Orange 500 */
    .border-accent-green { border-left: 5px solid #059669; } /* Emerald 600 */
    .border-accent-blue { border-left: 5px solid #2563eb; } /* Blue 600 */
    .border-accent-indigo { border-left: 5px solid #4f46e5; } /* Indigo 600 */
    
    /* NEW: General Widget Style */
    .glass-widget {
        backdrop-filter: blur(10px) saturate(150%);
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.05); 
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.3);
        padding: 24px;
        color: #f3f4f6; /* Default Dark Mode text */
    }
    .light-mode .glass-widget {
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.1);
        color: var(--text-color); /* Light Mode dark text */
    }
    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }
    /* Progress Bar Styles */
    .progress-bar-container {
        background-color: rgba(255, 255, 255, 0.15); 
        height: 12px;
        border-radius: 6px;
        overflow: hidden;
        margin-top: 8px;
    }
    .light-mode .progress-bar-container {
        background-color: rgba(0, 0, 0, 0.1);
    }
    .progress-bar-fill {
        height: 100%;
        border-radius: 6px;
        transition: width 0.5s ease-in-out;
    }
</style>

<main class="p-6">

<h2 class="text-3xl font-semibold ">System Overview</h2>
<br>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-theme">

    <div class="glass-stat-card p-6 border-accent-orange">
        <div class="flex justify-between items-start">
            <i class="fas fa-hospital-user text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-orange-400"><?php echo $pending_hospitals_count; ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Pending Hospitals For Approval</h3>
        <a href="hospital_approval.php" class="mt-2 inline-block text-sm font-medium border-b border-orange-400 hover:border-white transition">Review <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-green">
        <div class="flex justify-between items-start">
            <i class="fas fa-users text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-green-400"><?php echo number_format($total_patients_count); ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Total Registered Patients</h3>
        <a href="view_patients.php" class="mt-2 inline-block text-sm font-medium border-b border-green-400 hover:border-white transition">View All <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-blue">
        <div class="flex justify-between items-start">
            <i class="fas fa-file-signature text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-blue-400"><?php echo number_format($total_bookings_count); ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Total Appointments Booked</h3>
        <a href="view_reports.php" class="mt-2 inline-block text-sm font-medium border-b border-blue-400 hover:border-white transition">View History <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-indigo">
        <div class="flex justify-between items-start">
            <i class="fas fa-clinic-medical text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-indigo-400"><?php echo $total_hospitals_count; ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Approved Hospitals</h3>
        <a href="manage_hospitals.php" class="mt-2 inline-block text-sm font-medium border-b border-indigo-400 hover:border-white transition">Manage <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
</div>




<br>

<h2 class="text-3xl font-semibold mt-4">Key Performance Indicators</h2>
<br>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

    <div class="glass-widget p-6 border-accent-blue">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold ">System Completion Rate</h3>
            <span class="text-2xl font-bold text-blue-400"><?php echo $completion_rate; ?>%</span>
        </div>
        <p class="text-sm font-semibold">Total completed appointments system-wide.</p>
        <div class="progress-bar-container">
            <div class="progress-bar-fill bg-blue-500" style="width: <?php echo $completion_rate; ?>%;"></div>
        </div>
    </div>

    <div class="glass-widget p-6 border-accent-green">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold">Total Doses in Stock</h3>
            <span class="text-2xl font-bold text-green-400"><?php echo number_format($total_vaccine_doses_count); ?></span>
        </div>
        <p class="text-sm font-semibold">Total doses across all approved <br> hospitals.</p>
        <div class="progress-bar-container">
            <?php
                // Dummy logic for stock percentage visualization
                $stock_percent = min(100, round(($total_vaccine_doses_count / 500000) * 100));
            ?>
            <div class="progress-bar-fill bg-green-500" style="width: <?php echo $stock_percent; ?>70%;"></div>
        </div>
    </div>

    <div class="glass-widget p-6 border-accent-orange">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold">New Patients Today</h3>
            <span class="text-2xl font-bold text-orange-400">+<?php echo $new_patients_today_count; ?></span>
        </div>
        <p class="text-sm font-semibold">New patient accounts created <br> today.</p>
        <div class="progress-bar-container">
              <?php
                // Dummy logic for registration percentage visualization
                $daily_reg_percent = min(100, round(($new_patients_today_count / 100) * 100));
            ?>
            <div class="progress-bar-fill bg-orange-500" style="width: <?php echo $daily_reg_percent; ?>%;"></div>
        </div>
    </div>
</div>



<h2 class="text-3xl font-semibold mt-10 mb-6 ">System Activity Visuals</h2>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">

    <div class="glass-widget">
        <h3 class="text-xl font-semibold mb-4 "><i class="fas fa-chart-line mr-2"></i> Monthly Appointment Trends</h3>
        <div style="height: 350px;"> 
            <canvas id="monthlyAppointmentsChart"></canvas>
        </div>
        <p class="mt-4 text-sm font-semibold">Booking vs. Completion trends over the last 10 months.</p>
    </div>

    <div class="glass-widget">
        <h3 class="text-xl font-semibold mb-4 "><i class="fas fa-syringe mr-2"></i> All Available Vaccines (List)</h3>
        <div class="space-y-3">
            <?php if (count($top_vaccines) > 0): ?>
                <?php $rank = 1; ?>
                <?php foreach ($top_vaccines as $vaccine): ?>
                    <div class="flex items-center justify-between p-3 rounded-lg border-l-4 border-indigo-500 bg-white/5 light-mode:bg-black/5">
                        <div class="flex items-center">
                            <span class="text-xl font-extrabold mr-4 text-indigo-400 light-mode:text-indigo-600"><?php echo $rank++; ?>.</span>
                            <span class="text-lg font-semibold"><?php echo htmlspecialchars($vaccine['name']); ?></span>
                        </div>
                        <span class="text-sm font-medium text-gray-400 light-mode:text-gray-600">ID: <?php echo htmlspecialchars($vaccine['vaccine_id']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="mt-4 text-sm font-semibold">No vaccines currently registered in the system.</p>
            <?php endif; ?>
        </div>
        <p class="mt-4 text-sm font-semibold">This list shows all registered vaccine types from the 'vaccines' table.</p>
    </div>
    </div>



<h2 class=" text-3xl font-semibold mt-10 mb-6 ">Operational Details & Logs</h2>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">

    <div class="glass-widget">
        <h3 class="text-xl font-bold mb-4"><i class="fas fa-user-plus mr-2"></i> Recent Patient Registrations</h3>
        <div class="table-responsive">
            <table class="min-w-full divide-y divide-gray-700 light-mode:divide-gray-200">
                <thead>
                    <tr class="text-left  text-sm font-semibold  uppercase tracking-wider ">
                        <th class="py-3 pr-6">ID</th>
                        <th class="py-3 pr-6">Name</th>
                        <th class="py-3">Registered On</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50 light-mode:divide-gray-200/50">
                    <?php if (count($recent_patients) > 0): ?>
                        <?php foreach ($recent_patients as $patient): ?>
                            <tr class="hover:bg-white/10 light-mode:hover:bg-black/5">
                                <td class="py-3 pr-6  text-sm font-semibold  whitespace-nowrap"><?php echo htmlspecialchars($patient['user_id']); ?></td>
                                <td class="py-3 pr-6  text-sm font-semibold  whitespace-nowrap"><?php echo htmlspecialchars($patient['name']); ?></td>
                                <td class="py-3 pr-6  text-sm font-semibold  whitespace-nowrap"><?php echo date('M d, Y H:i', strtotime($patient['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="py-3 pr-6  text-sm font-semibold  whitespace-nowrap">No recent patient registrations found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="./view_patients.php" class="mt-3 inline-block text-sm font-medium border-b border-indigo-400 hover:border-white transition">Full Patient List <i class="fas fa-caret-right ml-1"></i></a>
    </div>

    <div class="glass-widget">
        <h3 class="text-xl font-bold mb-4"><i class="fas fa-star mr-2"></i> All Registered Vaccines (Table)</h3>
        <div class="table-responsive">
            <table class="min-w-full divide-y divide-gray-700 light-mode:divide-gray-200">
                <thead>
                    <tr class="text-left py-3 pr-6  text-xs font-semibold  whitespace-nowrap uppercase tracking-wider ">
                        <th class="py-3 pr-6">#</th>
                        <th class="py-3 pr-6">Vaccine Name</th>
                        <th class="py-3">Internal ID</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50 light-mode:divide-gray-200/50">
                    <?php if (count($top_vaccines) > 0): ?>
                        <?php $table_rank = 1; ?>
                        <?php foreach ($top_vaccines as $vaccine): ?>
                            <tr class="hover:bg-white/10 light-mode:hover:bg-black/5">
                                <td class="py-3 pr-6 py-3 pr-6  text-sm font-semibold  whitespace-nowrap whitespace-nowrap "><?php echo $table_rank++; ?></td>
                                <td class="py-3 pr-6 py-3 pr-6  text-sm font-semibold  whitespace-nowrap whitespace-nowrap"><?php echo htmlspecialchars($vaccine['name']); ?></td>
                                <td class="py-3 pr-6 py-3 pr-6  text-sm font-semibold  whitespace-nowrap whitespace-nowrap"><?php echo htmlspecialchars($vaccine['vaccine_id']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="py-4 text-center text-sm text-gray-400 light-mode:text-gray-600">No vaccine data available in the 'vaccines' table.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="./manage_vaccines.php" class="mt-3 inline-block text-sm font-medium border-b border-green-400 hover:border-white transition">Manage Vaccines <i class="fas fa-caret-right ml-1"></i></a>
    </div>
</div>



<h2 class="text-3xl font-semibold  mt-10 mb-6 ">System Health & Management</h2>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

    <div class="glass-widget lg:col-span-1">
        <h3 class="text-xl font-bold mb-4"><i class="fas fa-heartbeat mr-2"></i> System Health Check</h3>
        <ul class="space-y-4 text-sm">
            <li class="flex justify-between items-center py-2 border-b border-white/10 light-mode:border-gray-200">
                <span>Database Connection</span>
                <span class="text-green-400 font-bold">Stable <i class="fas fa-check-circle"></i></span>
            </li>
            <li class="flex justify-between items-center py-2 border-b border-white/10 light-mode:border-gray-200">
                <span>API Gateway Status</span>
                <span class="text-green-400 font-bold">Online <i class="fas fa-check-circle"></i></span>
            </li>
            <li class="flex justify-between items-center py-2 border-b border-white/10 light-mode:border-gray-200">
                <span>Pending Tasks/Jobs</span>
                <span class="text-green-400 font-bold">0 Tasks <i class="fas fa-check-circle"></i></span>
            </li>
            <li class="flex justify-between items-center py-2">
                <span>Last Backup</span>
                <span class="text-green-400 font-bold">Today 1AM</span>
            </li>
        </ul>
        
    </div>

    <div class="glass-widget lg:col-span-2">
        <h3 class="text-xl font-bold mb-4"><i class="fas fa-bolt mr-2"></i> Quick Management Actions</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="./hospital_approval.php" class="flex items-center p-3 glass-stat-card border-accent-orange hover:bg-white/10">
                <i class="fas fa-bell mr-3 text-orange-400"></i>
                <span class="text-lg font-semibold">Approve New Hospital (<?php echo $pending_hospitals_count; ?>)</span>
            </a>
            <a href="./manage_hospitals.php" class="flex items-center p-3 glass-stat-card border-accent-blue hover:bg-white/10">
                <i class="fas fa-user-shield mr-3 text-blue-400"></i>
                <span class="text-lg font-semibold">Manage Hospitals</span>
            </a>
            <a href="./view_patients.php" class="flex items-center p-3 glass-stat-card border-accent-green hover:bg-white/10">
                <i class="fas fa-envelope-open-text mr-3 text-green-400"></i>
                <span class="text-lg font-semibold">View Patients</span>
            </a>
            <a href="./view_reports.php" class="flex items-center p-3 glass-stat-card border-accent-indigo hover:bg-white/10">
                <i class="fas fa-file-pdf mr-3 text-indigo-400"></i>
                <span class="text-lg font-semibold">Generate Full Reports</span>
            </a>
        </div>
    </div>
</div>

</main>

<?php
// Close the database connection
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
include '../includes/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // PHP variables to pass data to JavaScript
    const monthlyLabels = <?php echo json_encode($monthly_labels); ?>;
    const monthlyBookings = <?php echo json_encode($monthly_data_bookings); ?>;
    const monthlyCompleted = <?php echo json_encode($monthly_data_completed); ?>;

    // NOTE: topVaccineLabels and topVaccineData are REMOVED as the chart was removed.

    // ===============================================
    // CHART COLOR HANDLING
    // ===============================================

    function getChartColors() {
        const isLightMode = document.body.classList.contains('light-mode');
        return {
            textColor: isLightMode ? '#1f2937' : 'rgba(255, 255, 255, 0.9)', 
            gridColor: isLightMode ? 'rgba(0, 0, 0, 0.1)' : 'rgba(255, 255, 255, 0.1)',
            bookingColor: isLightMode ? '#2563eb' : '#60a5fa', // Blue
            completedColor: isLightMode ? '#059669' : '#34d399', // Green
        };
    }

    // Function to update color theme for the remaining chart (Monthly Appointments)
    function updateChartColorsForTheme(chartInstance) {
        const colors = getChartColors();

        if (chartInstance) {
            // Update scales
            chartInstance.options.scales.x.ticks.color = colors.textColor;
            chartInstance.options.scales.y.ticks.color = colors.textColor;
            chartInstance.options.scales.x.grid.color = colors.gridColor;
            chartInstance.options.scales.y.grid.color = colors.gridColor;
            chartInstance.options.scales.y.title.color = colors.textColor;
            
            // Update legend
            chartInstance.options.plugins.legend.labels.color = colors.textColor;
            
            // Update dataset colors
            if(chartInstance.data.datasets.length > 0) {
                 chartInstance.data.datasets[0].backgroundColor = colors.bookingColor;
                 chartInstance.data.datasets[0].borderColor = colors.bookingColor;
            }
            if(chartInstance.data.datasets.length > 1) {
                 chartInstance.data.datasets[1].borderColor = colors.completedColor;
            }

            chartInstance.update();
        }
    }

    // ===============================================
    // 1. Monthly Appointments Chart (Line/Bar Combo)
    // ===============================================
    const monthlyAppointmentsCtx = document.getElementById('monthlyAppointmentsChart');
    window.monthlyAppointmentsChartInstance = new Chart(monthlyAppointmentsCtx, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                type: 'bar',
                label: 'Total Bookings',
                data: monthlyBookings,
                backgroundColor: getChartColors().bookingColor,
                borderColor: getChartColors().bookingColor,
                borderWidth: 1,
            }, {
                type: 'line',
                label: 'Completed Doses',
                data: monthlyCompleted,
                borderColor: getChartColors().completedColor,
                backgroundColor: 'rgba(0,0,0,0)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { color: getChartColors().gridColor }, ticks: { color: getChartColors().textColor } },
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'Count', color: getChartColors().textColor },
                    grid: { color: getChartColors().gridColor },
                    ticks: { color: getChartColors().textColor }
                }
            },
            plugins: { legend: { labels: { color: getChartColors().textColor } } }
        }
    });
    
    // ===============================================
    // THEME OBSERVER
    // ===============================================
    const themeObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                // Only update the remaining chart instance
                updateChartColorsForTheme(window.monthlyAppointmentsChartInstance);
            }
        });
    });
    themeObserver.observe(document.body, { attributes: true });

</script>