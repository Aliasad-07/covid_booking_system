<?php
// includes/header.php aur db_connect.php file shamil karein
include '../includes/header.php';
include '../db_connect.php';
// $conn variable database connection ke liye available hai.

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') {
    header("Location: ../logout.php");
    exit;
}

// Hospital ki ID fetch karein aur SQL Injection se bachne ke liye sanitize karein (VERY IMPORTANT FIX)
$raw_hospital_id = $_SESSION['user_id'];
$hospital_id = $conn->real_escape_string($raw_hospital_id); // ⚠️ Security Fix
$today_date = date("Y-m-d");


// ===============================================
// 1. Fetch CORE Data (For Top 4 Cards)
// ===============================================

// A. New Patient Requests (Status: pending)
$sql_new_requests = "SELECT COUNT(*) AS count 
                     FROM appointments 
                     WHERE hospital_id = '$hospital_id' 
                     AND status = 'pending'";
$res_new_requests = $conn->query($sql_new_requests);
$new_requests_count = ($res_new_requests && $res_new_requests->num_rows > 0)
    ? $res_new_requests->fetch_assoc()['count'] : 0;

// B. Appointments Today (Status: pending OR approved AND date is today)
$sql_appointments_today = "SELECT COUNT(*) AS count 
                           FROM appointments 
                           WHERE hospital_id = '$hospital_id' 
                           AND appointment_date = '$today_date'
                           AND status IN ('pending', 'approved')";
$res_appointments_today = $conn->query($sql_appointments_today);
$today_appointments_count = ($res_appointments_today && $res_appointments_today->num_rows > 0)
    ? $res_appointments_today->fetch_assoc()['count'] : 0;

// C. Total Available Vaccine Types Count 
$sql_vaccine_types = "SELECT COUNT(DISTINCT vaccine_id) AS total_types 
                      FROM hospital_vaccine_stock 
                      WHERE hospital_id = '$hospital_id'";

$res_vaccine_types = $conn->query($sql_vaccine_types);
$total_types_count = 0;

if ($res_vaccine_types) {
    $fetched_data = $res_vaccine_types->fetch_assoc();
    $total_types_count = $fetched_data['total_types'] ?? 0;
}


// ===============================================
// 2. Fetch EXPANDED Data (For New Widgets)
// ===============================================

// D. Total Patients Registered with Hospital
$sql_total_patients = "SELECT COUNT(DISTINCT patient_id) AS total_patients 
                       FROM appointments 
                       WHERE hospital_id = '$hospital_id'";
$res_total_patients = $conn->query($sql_total_patients);
$total_patients_count = ($res_total_patients && $res_total_patients->num_rows > 0)
    ? $res_total_patients->fetch_assoc()['total_patients'] : 0;

// E. Total Appointments (All Time)
$sql_total_appointments = "SELECT COUNT(*) AS total_appointments 
                           FROM appointments 
                           WHERE hospital_id = '$hospital_id'";
$res_total_appointments = $conn->query($sql_total_appointments);
$total_appointments_count = ($res_total_appointments && $res_total_appointments->num_rows > 0)
    ? $res_total_appointments->fetch_assoc()['total_appointments'] : 0;




// H. Next 7 Days Appointments Count
$next_7_days = date('Y-m-d', strtotime('+7 days'));
$sql_upcoming_appointments = "SELECT COUNT(*) AS count
                              FROM appointments 
                              WHERE hospital_id = '$hospital_id' 
                              AND appointment_date BETWEEN '$today_date' AND '$next_7_days'
                              AND status = 'approved'";
$res_upcoming_appointments = $conn->query($sql_upcoming_appointments);
$upcoming_appointments_count = ($res_upcoming_appointments && $res_upcoming_appointments->num_rows > 0)
    ? $res_upcoming_appointments->fetch_assoc()['count'] : 0;


// ===============================================
// 3. Fetch DATA for Operational Progress Bars (NEW SECTION)
// ===============================================

// I. Appointments Completed Today (for Target Achievement %)
$sql_completed_today = "SELECT COUNT(*) AS count 
                        FROM appointments 
                        WHERE hospital_id = '$hospital_id' 
                        AND appointment_date = '$today_date'
                        AND status = 'completed'";
$res_completed_today = $conn->query($sql_completed_today);
$completed_today_count = ($res_completed_today && $res_completed_today->num_rows > 0)
    ? $res_completed_today->fetch_assoc()['count'] : 0;

// L. Today's Target Achievement % 
$sql_total_today = "SELECT COUNT(*) AS total_count 
                    FROM appointments 
                    WHERE hospital_id = '$hospital_id' 
                    AND appointment_date = '$today_date'";
$res_total_today = $conn->query($sql_total_today);
$total_today_count = ($res_total_today && $res_total_today->num_rows > 0)
    ? $res_total_today->fetch_assoc()['total_count'] : 0;

$target_achievement_percent = ($total_today_count > 0) 
    ? round(($completed_today_count / $total_today_count) * 100) : 0; 

// M. Stock Utilization % (Top Vaccine ka available vs total stock)
// Assuming top vaccine capacity is 1000 doses for calculation purposes



// N. Request Response Rate % (Dummy Data)
$request_response_rate = 85; 


// ===============================================
// 4. Data for Chart.js (Dummy Data for now)
// ===============================================
$monthly_vaccination_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']; // Last 6 months
$monthly_vaccination_data = [450, 600, 550, 700, 820, 910]; // Dummy doses given each month
?>

<?php
// Custom CSS for Glass Theme (Updated with new widget styles)
echo '
<style>
    /* 1. CORE STAT CARD GLASS EFFECT (DARK MODE) */
    .glass-stat-card {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08); /* Translucent base (Dark) */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.4); 
        color: #f3f4f6; /* Light text for Dark Mode */
        transition: all 0.3s ease-in-out;
        position: relative;
        overflow: hidden;
    }
    .glass-stat-card:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 25px 0 rgba(16, 185, 129, 0.4); /* Green/hover glow */
    }
    
    /* NEW: LIGHT MODE OVERRIDES for Stat Card */
    .light-mode .glass-stat-card {
        background: rgba(0, 0, 0, 0.05); /* Lighter translucent base */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.15); 
        color: var(--text-color); /* Inherit the dynamic text color (will be dark) */
    }

    /* Utility classes for colored borders */
    .border-accent-red { border-left: 5px solid #ef4444; } /* Red 500 */
    .border-accent-blue { border-left: 5px solid #3b82f6; } /* Blue 500 */
    .border-accent-teal { border-left: 5px solid #14b8a6; } /* Teal 500 */
    .border-accent-purple { border-left: 5px solid #a855f7; } /* Purple 600 */

    /* 2. TABLE AND WIDGET GLASS EFFECT (NEW) */
    .glass-widget {
        backdrop-filter: blur(10px) saturate(150%);
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.05); /* Slightly more transparent */
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.3);
        padding: 24px;
        color: #f3f4f6;
    }
    .light-mode .glass-widget {
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.1);
        color: var(--text-color);
    }
    
    /* Progress Bar Styles (NEW) */
    .progress-bar-container {
        background-color: rgba(255, 255, 255, 0.15); /* Slightly visible track */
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
    
    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }
    .low-stock-alert {
        background-color: rgba(239, 68, 68, 0.1);
        border-left: 3px solid #ef4444;
        margin-bottom: 8px;
        padding: 10px;
        border-radius: 8px;
    }
</style>
';
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="glass-stat-card p-6 border-accent-red">
        <div class="flex justify-between items-start">
            <i class="fas fa-bell text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-red-400"><?php echo $new_requests_count; ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">New Patient Requests</h3>
        <a href="patient_requests.php" class="mt-2 inline-block text-sm font-medium border-b border-red-400 hover:border-white transition">Review Now <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-blue">
        <div class="flex justify-between items-start">
            <i class="fas fa-calendar-day text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-blue-400"><?php echo $today_appointments_count; ?></span>
            
        </div>
        <h3 class="text-xl font-semibold mt-4">Appointments Today</h3>
        <a href="appointments.php" class="mt-2 inline-block text-sm font-medium border-b border-blue-400 hover:border-white transition">View List <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-teal">
        <div class="flex justify-between items-start">
            <i class="fas fa-clipboard-check text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-teal-400">GO</span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Update Results </h3>
        <a href="update_results.php" class="mt-2 inline-block text-sm font-medium border-b border-teal-400 hover:border-white transition">Start Update <i class="fas fa-arrow-right ml-1"></i></a>
    </div>

    <div class="glass-stat-card p-6 border-accent-purple">
        <div class="flex justify-between items-start">
            <i class="fas fa-boxes text-5xl opacity-80"></i>
            <span class="text-6xl font-extrabold block text-purple-400"><?php echo number_format($total_types_count); ?></span>
        </div>
        <h3 class="text-xl font-semibold mt-4">Total Vaccine Types</h3>
        <a href="manage_stock.php" class="mt-2 inline-block text-sm font-medium border-b border-purple-400 hover:border-white transition">Manage Stock <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
</div>

<h2 class="text-3xl font-semibold mt-10 mb-6">Operational Progress & KPIs</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

    <div class="glass-widget p-6 border-accent-teal">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold ">Target Achievement</h3>
            <span class="text-2xl font-bold text-teal-400"><?php echo $target_achievement_percent; ?>%</span>
        </div>
        <p class="text-sm font-semibold">Doses delivered today vs. total <br> booked.</p>
        <div class="progress-bar-container">
            <div class="progress-bar-fill bg-teal-500" style="width: <?php echo $target_achievement_percent; ?>%;"></div>
        </div>
    </div>

    

    <div class="glass-widget p-6 border-accent-purple">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold">Request Response Rate</h3>
            <span class="text-2xl font-bold text-purple-400"><?php echo $request_response_rate; ?>%</span>
        </div>
        <p class="text-sm font-semibold">Pending requests actioned within 24 hours (Goal 90%).</p>
        <div class="progress-bar-container">
            <div class="progress-bar-fill <?php echo ($request_response_rate < 80 ? 'bg-red-500' : 'bg-purple-500'); ?>" 
                 style="width: <?php echo $request_response_rate; ?>%;"></div>
        </div>
    </div>
</div>

    

    

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    <div class="lg:col-span-2 glass-widget">
        <h2 class="text-2xl font-bold"><i class="fas fa-chart-bar mr-2"></i> Monthly Vaccination Summary</h2>
        <div style="height: 300px;"> 
            <canvas id="monthlyVaccinationChart"></canvas>
        </div>
        <p class="mt-4 text-sm font-semibold">Last 6 months' vaccination data by total doses given.</p>
        
    </div>

    <div class="glass-widget">
        <h2 class="text-2xl font-bold"><i class="fas fa-bolt mr-2"></i> Quick Actions</h2>
        <div style="height: 20px;"></div>
        <ul class="space-y-3">
            <li><a href="manage_doctors.php" class="flex items-center text-lg font-semibold"><i class="fas fa-user-md w-6 mr-3"></i> Manage Doctors</a></li>
            <li><a href="add_vaccine.php" class="flex items-center text-lg font-semibold"><i class="fas fa-syringe w-6 mr-3"></i> Add New Vaccine Type</a></li>
            <li><a href="generate_report.php" class="flex items-center text-lg font-semibold"><i class="fas fa-file-export w-6 mr-3"></i> Generate Monthly Report</a></li>
            <li><a href="system_settings.php" class="flex items-center text-lg font-semibold"><i class="fas fa-cog w-6 mr-3"></i> Hospital Settings</a></li>
        </ul>
    </div>
</div>

<div class="grid grid-cols-1 mb-10">
    <div class="glass-widget">
        <h2 class="text-2xl font-bold"><i class="fas fa-bullhorn mr-2"></i> Hospital News & Announcements</h2>
        <br>
        <div class="space-y-6 text-sm h-96 overflow-y-auto pr-4"> 
            <div class="border-b border-white/10 pb-4">
                <p class=" text-sm font-semibold">⚠️ System Update: New Appointment Protocol Live!</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">October 1, 2025</p>
                <p>Starting today, all appointment approval emails will now include a dynamic QR code for faster check-in. Please ensure reception staff are trained on the new scanning system. This is a critical process change.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class=" text-sm font-semibold">Staff Meeting Reminder</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 28, 2025</p>
                <p>Mandatory meeting for all administrative and medical staff on Monday at 10:00 AM in Conference Room B to discuss Q4 projections and budget allocations.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">New Vaccine Shipment Received: Pfizer-B</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 25, 2025</p>
                <p>A new large batch of Pfizer-B has been successfully entered into the inventory. Stock levels are now excellent. We can proceed with mass appointments for the next two weeks.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            <div class="border-b border-white/10 pb-4">
                <p class="text-sm font-semibold">Dr. Khan's New Schedule</p>
                <div style="height: 10px;"></div>
                <p class="text-xs font-semibold">September 20, 2025</p>
                <p>Dr. Sara Khan will now be available for appointments on Fridays as well. Her availability has been updated in the doctor management system.</p>
            </div>
            
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // PHP variables to pass data to JavaScript
    const monthlyVaccinationLabels = <?php echo json_encode($monthly_vaccination_labels); ?>;
    const monthlyVaccinationData = <?php echo json_encode($monthly_vaccination_data); ?>;

    const monthlyVaccinationCtx = document.getElementById('monthlyVaccinationChart');

    // Function to update chart colors based on theme
    function updateChartColorsForTheme(chartInstance) {
        const isLightMode = document.body.classList.contains('light-mode');
        const textColor = isLightMode ? 'rgba(31, 41, 55, 0.8)' : 'rgba(255, 255, 255, 0.9)';
        const gridColor = isLightMode ? 'rgba(0, 0, 0, 0.1)' : 'rgba(255, 255, 255, 0.1)';

        if (chartInstance) {
            chartInstance.options.scales.x.ticks.color = textColor;
            chartInstance.options.scales.y.ticks.color = textColor;
            chartInstance.options.scales.x.grid.color = gridColor;
            chartInstance.options.scales.y.grid.color = gridColor;
            chartInstance.options.scales.y.title.color = textColor;
            chartInstance.options.plugins.legend.labels.color = textColor;
            chartInstance.update();
        }
    }

    // Initialize chart and store its instance globally for theme updates
    window.monthlyVaccinationChartInstance = new Chart(monthlyVaccinationCtx, {
        type: 'bar',
        data: {
            labels: monthlyVaccinationLabels,
            datasets: [{
                label: 'Total Doses Given',
                data: monthlyVaccinationData,
                backgroundColor: [
                    'rgba(20, 184, 166, 0.7)',
                    'rgba(6, 182, 212, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(249, 115, 22, 0.7)',
                    'rgba(236, 72, 153, 0.7)',
                    'rgba(34, 197, 94, 0.7)'
                ],
                borderColor: [
                    'rgba(20, 184, 166, 1)',
                    'rgba(6, 182, 212, 1)',
                    'rgba(139, 92, 246, 1)',
                    'rgba(249, 115, 22, 1)',
                    'rgba(236, 72, 153, 1)',
                    'rgba(34, 197, 94, 1)'
                ],
                borderWidth: 1,
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: 'rgba(255, 255, 255, 0.8)' }
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Doses Count', color: 'rgba(255, 255, 255, 0.9)' },
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: 'rgba(255, 255, 255, 0.8)' }
                }
            },
            plugins: {
                legend: { labels: { color: 'rgba(255, 255, 255, 0.9)' } },
                title: { display: false }
            }
        }
    });

    // Listen for theme changes 
    const themeObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                updateChartColorsForTheme(window.monthlyVaccinationChartInstance);
            }
        });
    });
    themeObserver.observe(document.body, { attributes: true });

    // Initial theme update
    updateChartColorsForTheme(window.monthlyVaccinationChartInstance);

</script>