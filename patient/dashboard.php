<?php 

// NOTE: session_start() must be the very first thing in your PHP document.
session_start();

// Pakistan Standard Time (PKT) ke liye 'Asia/Karachi' use karein.
date_default_timezone_set('Asia/Karachi'); 

// Include db_connect first
include '../db_connect.php'; 

// Agar user type 'patient' nahi hai toh redirect kar do (security check)
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header("Location: ../logout.php");
    exit;
}

// Patient ki ID fetch karein
$patient_id = $_SESSION['user_id'];

// Database connection ke baad MySQL ka session time zone bhi set kar dein.
$conn->query("SET time_zone = '+05:00'"); // PKT ke liye +05:00

// ===============================================
// 1. Fetch LIVE Data from Database
// ===============================================

// A. Pending Appointments Count (Pending ya Approved)
$sql_pending_appointments = "SELECT COUNT(*) AS count 
                             FROM appointments 
                             WHERE patient_id = ? 
                             AND status IN ('pending', 'approved')";
$stmt_pending = $conn->prepare($sql_pending_appointments);

// 🔴 ERROR CHECK 1
if ($stmt_pending === false) {
    die("FATAL SQL ERROR (Pending Count): " . $conn->error);
}

$stmt_pending->bind_param("i", $patient_id); 
$stmt_pending->execute();
$res_pending_appointments = $stmt_pending->get_result();
$pending_count = ($res_pending_appointments && $res_pending_appointments->num_rows > 0) 
    ? $res_pending_appointments->fetch_assoc()['count'] : 0;
$stmt_pending->close();


// ----------------------------------------------------------------------------------
// B. Next Upcoming Appointment (Pending ya Approved)
// ----------------------------------------------------------------------------------
$sql_upcoming_appointment = "SELECT a.appointment_date, a.service_type, a.status, h.hospital_name 
                             FROM appointments a
                             JOIN hospitals h ON a.hospital_id = h.hospital_id
                             WHERE a.patient_id = ? 
                             AND a.status IN ('pending', 'approved')
                             AND a.appointment_date > NOW() 
                             ORDER BY a.appointment_date ASC
                             LIMIT 1";

$stmt_upcoming = $conn->prepare($sql_upcoming_appointment);

// 🔴 ERROR CHECK 2
if ($stmt_upcoming === false) {
    die("FATAL SQL ERROR (Upcoming Appointment): " . $conn->error . 
        " Check columns: appointment_date, service_type, hospital_name, hospital_id");
}

$stmt_upcoming->bind_param("i", $patient_id);
$stmt_upcoming->execute();
$res_upcoming_appointment = $stmt_upcoming->get_result();


$upcoming_appointment = null;
$time_remaining_seconds = 0; // 🚀 CHANGE: Hours ke bajaye seconds mein value store hogi

if ($res_upcoming_appointment && $res_upcoming_appointment->num_rows > 0) {
    $upcoming_appointment = $res_upcoming_appointment->fetch_assoc();
    
    $appointment_datetime_str = $upcoming_appointment['appointment_date']; // DATETIME string

    try {
        $appointment_datetime = new DateTime($appointment_datetime_str);
        $current_datetime = new DateTime();
        
        $interval = $current_datetime->diff($appointment_datetime);
        
        // 🚀 CHANGE: Seconds mein total farq calculate kiya
        $total_seconds = ($interval->days * 24 * 60 * 60) + ($interval->h * 60 * 60) + ($interval->i * 60) + $interval->s;
        
        // Agar farq negative hai (appointment guzar chuka hai), to 0 set karein
        $time_remaining_seconds = max(0, $total_seconds); 
    
        $upcoming_appointment['formatted_date'] = $appointment_datetime->format('M d, Y');
        $upcoming_appointment['formatted_time'] = $appointment_datetime->format('h:i A');

    } catch (Exception $e) {
        $time_remaining_seconds = 0;
    }
}
if (isset($stmt_upcoming)) { $stmt_upcoming->close(); } 


// C. Patient ki personal details (Patient ka Naam aur Location)
$sql_patient_info = "SELECT name, address FROM users WHERE user_id = ?";
$stmt_info = $conn->prepare($sql_patient_info);

// 🔴 ERROR CHECK 3
if ($stmt_info === false) {
    die("FATAL SQL ERROR (Patient Info): " . $conn->error);
}

$stmt_info->bind_param("i", $patient_id);
$stmt_info->execute();
$res_patient_info = $stmt_info->get_result();

// Default values set karein
$patient_info = [
    'name' => 'Dear Patient', 
    'address' => 'Location Unknown', 
    'latitude' => 0, 
    'longitude' => 0
];

if ($res_patient_info && $res_patient_info->num_rows > 0) {
    $fetched_data = $res_patient_info->fetch_assoc();
    
    $patient_info['name'] = htmlspecialchars($fetched_data['name']);
    $patient_info['address'] = htmlspecialchars($fetched_data['address']);
} 
if (isset($stmt_info)) { $stmt_info->close(); }


// D. Hospital Dummy Data 
$sql_hospitals = "SELECT hospital_name, address FROM hospitals LIMIT 5";
$res_hospitals = $conn->query($sql_hospitals);
$nearest_hospitals = [];
if ($res_hospitals === false) {
    error_log("SQL Error fetching hospitals: " . $conn->error);
} else {
    while ($row = $res_hospitals->fetch_assoc()) {
        $nearest_hospitals[] = $row;
    }
}

// ===============================================
// Custom CSS for Glass Theme (Light Mode compatible)
// ===============================================
echo '
<style>
    /* 1. Base Glass Card Style (DARK MODE) */
    .glass-card {
        backdrop-filter: blur(12px) saturate(180%); 
        -webkit-backdrop-filter: blur(12px) saturate(180%);
        background: rgba(255, 255, 255, 0.08); /* Translucent White */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37); 
        color: #e5e7eb; /* Light text color */
        transition: transform 0.3s, box-shadow 0.3s;
    }

    /* 1.1. Light Mode Card Override */
    .light-mode .glass-card {
        background: rgba(0, 0, 0, 0.05); /* Lighter translucent */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15);
        color: var(--text-color); /* Dynamic dark text color */
    }
    
    /* Hover effect for all glass cards (subtle adjustments for light mode) */
    .glass-card:hover {
        transform: translateY(-5px); /* Lift effect */
        box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.45);
    }
    .light-mode .glass-card:hover {
        box-shadow: 0 8px 20px 0 rgba(0, 0, 0, 0.25);
    }

    /* 2. Color Overlays for different cards (No changes needed) */
    .glass-card-blue { border-left: 5px solid #6366f1; background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(59, 130, 246, 0.1) 100%); }
    .glass-card-blue .icon-color { color: #a5b4fc; } 
    .light-mode .glass-card-blue { background: rgba(99, 102, 241, 0.05); }
    .light-mode .glass-card-blue .icon-color { color: #6366f1; }

    .glass-card-yellow { border-left: 5px solid #f59e0b; background: linear-gradient(135deg, rgba(251, 191, 36, 0.2) 0%, rgba(245, 158, 11, 0.1) 100%); }
    .glass-card-yellow .icon-color { color: #fde68a; } 
    .light-mode .glass-card-yellow { background: rgba(245, 158, 11, 0.05); }
    .light-mode .glass-card-yellow .icon-color { color: #d97706; }

    .glass-card-purple { border-left: 5px solid #d946ef; background: linear-gradient(135deg, rgba(217, 70, 239, 0.2) 0%, rgba(168, 85, 247, 0.1) 100%); }
    .glass-card-purple .icon-color { color: #f0abfc; } 
    .light-mode .glass-card-purple { background: rgba(217, 70, 239, 0.05); }
    .light-mode .glass-card-purple .icon-color { color: #c026d3; }
    
    .glass-card-green { border-left: 5px solid #10b981; background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(52, 211, 153, 0.1) 100%); }
    .glass-card-green .icon-color { color: #a7f3d0; }
    .light-mode .glass-card-green { background: rgba(16, 185, 129, 0.05); }
    .light-mode .glass-card-green .icon-color { color: #059669; }

    /* Custom classes to replace non-standard Tailwind (to reduce VS Code warnings) */
    .bg-profile-item {
        background-color: rgba(255, 255, 255, 0.05); /* white/5 */
    }
    .light-mode .bg-profile-item {
        background-color: rgba(0, 0, 0, 0.05); /* dark/5 */
    }
    .text-gray {
        color: #d1d5db; /* Default light gray */
    }
    .light-mode .text-gray {
        color: #6b7280; /* Medium dark gray */
    }
</style>
';
?>

<?php include '../includes/header.php'; ?> 

<div class="container mx-auto px-4 md:px-6 py-10 min-h-screen">
    <h3 style="margin-bottom: 80px;" class="text-5xl font-semibold mt-4">
        <i class="fas fa-user-circle mr-3 text-indigo-400"></i> Welcome, <?php echo htmlspecialchars($patient_info['name']); ?>!
    </h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        
        <div class="glass-card glass-card-blue p-6 flex flex-col justify-between hover:scale-[1.03]">
            <div class="flex items-center justify-between">
                <i class="fas fa-calendar-plus text-4xl opacity-75 icon-color"></i>
                <span class="text-5xl font-extrabold text-indigo-400">Book</span>
            </div>
            <h3 class="text-xl font-semibold mt-4">Book New Appointment</h3>
            <p class="text-sm">Find hospitals for vaccination or testing.</p>
            <a href="book_appointment.php" class="mt-4 inline-block text-sm font-medium card-link">Start Booking &rarr;</a>
        </div>

        <div class="glass-card glass-card-yellow p-6 flex flex-col justify-between hover:scale-[1.03]">
            <div class="flex items-center justify-between">
                <i class="fas fa-clock text-4xl opacity-75 icon-color"></i>
                <span class="text-5xl font-extrabold icon-color"><?php echo $pending_count; ?></span> 
            </div>
            <h3 class="text-xl font-semibold mt-4">Pending Appointments</h3>
            <p class="text-sm">Requests waiting for hospital approval.</p>
            <a href="my_appointments.php" class="mt-4 inline-block text-sm font-medium card-link">View Details &rarr;</a>
        </div>
        
        
        <div class="glass-card glass-card-green p-6 flex flex-col justify-between hover:scale-[1.03]">
            <div class="flex items-center justify-between">
                <i class="fas fa-file-alt text-4xl opacity-75 icon-color"></i>
                <span class="text-4xl font-extrabold icon-color">Reports</span>
            </div>
            <h3 class="text-xl font-semibold mt-4">Updated Result</h3>
            <p class="text-sm">Check Your Reports Now.</p>
            <a href="view_results.php" class="mt-4 inline-block text-sm font-medium card-link">Check Status &rarr;</a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

        <div class="lg:col-span-2 glass-card p-6">
            <h2 class="text-2xl font-semibold mb-4 flex items-center">
                <i class="fas fa-chart-line mr-2"></i> COVID-19 Health Stats (National)
            </h2>
            <p class="text-sm text-secondary mb-4">Latest statistics from the past 24 hours</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                
                <div class="bg-profile-item p-4 rounded-lg flex flex-col">
                    <p class="text-3xl font-bold text-red-500">
                        <i class="fas fa-plus-circle text-xl mr-1"></i> 452
                    </p>
                    <p class="text-sm font-medium text-secondary mt-1">New Cases</p>
                </div>

                <div class="bg-profile-item p-4 rounded-lg flex flex-col">
                    <p class="text-3xl font-bold text-green-500">
                        <i class="fas fa-undo-alt text-xl mr-1"></i> 891
                    </p>
                    <p class="text-sm font-medium text-secondary mt-1">Recovered</p>
                </div>
                
                <div class="bg-profile-item p-4 rounded-lg flex flex-col">
                    <p class="text-3xl font-bold text-yellow-500">
                                <i class="fas fa-heartbeat text-xl mr-1"></i> 7,401
                    </p>
                    <p class="text-sm font-medium text-secondary mt-1">Active Cases</p>
                </div>
                
                <div class="bg-profile-item p-4 rounded-lg flex flex-col">
                    <p class="text-3xl font-bold text-primary">
                        <i class="fas fa-skull-crossbones text-xl mr-1 opacity-75"></i> 11
                    </p>
                    <p class="text-sm font-medium text-secondary mt-1">New Deaths</p>
                </div>
            </div>
            
            <a href="https://data.who.int/dashboards/covid19/cases" target="_blank" class="mt-4 inline-block text-sm font-medium card-link">
                View Detailed National Data &rarr;
            </a>
        </div>
        
        
        
        <div class="glass-card p-6 flex flex-col">
            <h2 class="text-2xl font-semibold mb-4 flex items-center">
                <i class="fas fa-bolt mr-2"></i> Quick Actions
            </h2>
            <ul class="space-y-4 flex-grow">
                <li>
                    <a href="./my_profile.php" class="flex items-center p-3 rounded-lg bg-white/5 hover:bg-white/10 transition group">
                        <i class="fas fa-user-edit text-lg mr-3 text-indigo-300 group-hover:text-indigo-400"></i>
                        <span class="text-sm font-semibold">Update Profile Details</span>
                    </a>
                </li>
                <li>
                    <a href="./view_results.php" class="flex items-center p-3 rounded-lg bg-white/5 hover:bg-white/10 transition group">
                        <i class="fas fa-history text-lg mr-3 text-yellow-300 group-hover:text-yellow-400"></i>
                        <span class="text-sm font-semibold">Past Appointments History</span>
                    </a>
                </li>
                <li>
                    <a href="../index.php #call" class="flex items-center p-3 rounded-lg bg-red-800/20 hover:bg-red-800/40 transition group border border-red-500/30">
                        <i class="fas fa-headset text-lg mr-3 text-red-400 group-hover:text-red-300 animate-pulse"></i>
                        <span class="text-sm font-semibold">Emergency COVID Support</span> 
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="grid grid-cols-1 mb-12">
        <div class="glass-card glass-card-purple p-6">
            <h2 class="text-2xl font-bold mb-4 flex items-center">
                <i class="fas fa-calendar-check mr-2 icon-color"></i> Next Upcoming Appointment
            </h2>
            
            <?php if ($upcoming_appointment): ?>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    
                    <div class="p-4 rounded-lg bg-white/5">
                        <p id="countdown-timer" class="text-4xl font-extrabold">
                            Calculating...
                        </p>
                        <p class="text-xl font-bold mt-1">Time Remaining</p>
                    </div>

                    <div class="p-4 rounded-lg bg-white/5">
                        <p class="text-lg font-bold "><?php echo $upcoming_appointment['formatted_date']; ?></p>
                        <p class="text-lg font-bold"><?php echo $upcoming_appointment['formatted_time']; ?></p>
                        <p class="text-sm font-bold mt-1">Date & Time</p>
                    </div>
                    
                    <div class="p-4 rounded-lg bg-white/5">
                        <p class="text-2xl font-bold">
                            <?php  echo  htmlspecialchars(ucwords($upcoming_appointment['service_type'])); ?>
                        </p>
                        <p class="text-sm font-bold mt-1">Service Type</p>
                    </div>
                    
                    <div class="p-4 rounded-lg bg-white/5">
                        <p class="text-xl font-bold">
                            <?php echo htmlspecialchars($upcoming_appointment['hospital_name']); ?>
                        </p>
                        <p class="text-sm font-bold mt-1">Hospital</p>
                    </div>
                </div>
                <a href="my_appointments.php" class="mt-4 inline-block text-sm font-medium card-link">
                    View Full Appointment Details &rarr;
                </a>

            <?php else: ?>
                <p class="text-sm font-bold">
                    <i class="fas fa-info-circle mr-2"></i> Aapki koi **Pending** ya **Approved** future appointment nahin hai.
                </p>
                <a href="book_appointment.php" class="mt-4 inline-block text-sm font-medium card-link">
                    Book A New Appointment &rarr;
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        
        <div class="lg:col-span-2 glass-card p-6">
            <h2 class="text-2xl font-semibold mb-4 flex items-center ">
                <i class="fas fa-hospital-alt mr-2"></i> Hospitals Near You
            </h2>
            <p class="text-sm font-semibold mb-4">Hospitals around your registered location (<?php echo htmlspecialchars($patient_info['address']); ?>).</p>
            
            <ul class="space-y-3">
                <?php if (count($nearest_hospitals) > 0): ?>
                    <?php foreach ($nearest_hospitals as $hospital): ?>
                        <li class="p-3 rounded-lg bg-white/5 hover:bg-white/10 flex justify-between items-center transition">
                            <span class="text-sm font-semibold"><?php echo htmlspecialchars($hospital['hospital_name']); ?></span>
                            <a href="./book_appointment.php" class="mt-4 inline-block text-sm font-medium card-link">
                                <p>Book Appointment Now &rarr;</p>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                            <li class="p-3 text-gray-400">No approved hospitals found near your area.</li>
                <?php endif; ?>
            </ul>
        </div>

        
        
        
        <div class="glass-card glass-card-green p-6 flex flex-col justify-between">
            <h2 class="text-2xl font-semibold mb-4  flex items-center">
                <i class="fas fa-lightbulb mr-2"></i> Daily Health Tip
            </h2>
            <div class="flex-grow">
                <blockquote class="text-sm font-semibold border-l-4 border-cc-dark pl-3 py-1">
                    "Regularly **wash your hands** with soap and water for at least 20 seconds, especially after being in public places."
                </blockquote>
                <p class="text-xs font-semibold mt-3">
                    Source: WHO Guidelines
                </p>
            </div>
            <a href="../public/guidline.php" class="mt-4 inline-block text-sm font-medium card-link">
                Read Full Guidelines &rarr;
            </a>
        </div>
    </div>
    
    <div class="glass-card p-6 mb-12">
        <h2 class="text-2xl font-semibold mb-4 flex items-center">
            <i class="fas fa-info-circle mr-2"></i> Your Profile Snapshot
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-white/5 p-3 rounded-lg">
                <p class="text-sm font-extrabold">Full Name</p>
                <p class="text-xs font-semibold"><?php echo htmlspecialchars($patient_info['name']); ?></p>
            </div>
            <div class="bg-white/5 p-3 rounded-lg">
                <p class="text-sm font-extrabold">Registered Location</p>
                <p class="text-xs font-semibold"><?php echo htmlspecialchars($patient_info['address']); ?></p>
            </div>
            <div class="bg-white/5 p-3 rounded-lg">
                <p class="text-sm font-extrabold">User ID</p>
                <p class="text-xs font-semibold"><?php echo htmlspecialchars($patient_id); ?></p>
            </div>
        </div>
        <a href="./my_profile.php" class="mt-4 inline-block text-sm font-medium card-link">
            Manage Account Settings &rarr;
        </a>
    </div>

</div>

<?php 
// Database connection ko close karein
$conn->close();
?>

<?php if ($upcoming_appointment): ?>
    <script>
    // PHP se initial seconds value li gayi
    let totalSeconds = <?php echo $time_remaining_seconds; ?>;
    const timerElement = document.getElementById('countdown-timer');

    function formatTime(totalSeconds) {
        if (totalSeconds <= 0) {
            return "Appointment Passed!"; // Ya jo bhi aap chahein
        }
        
        const days = Math.floor(totalSeconds / (3600 * 24));
        const hours = Math.floor((totalSeconds % (3600 * 24)) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = Math.floor(totalSeconds % 60);
        
        // Har value ko two digits mein format karna
        const pad = num => num.toString().padStart(2, '0');

        // 🚀 FIX: 'd', 'h', 'm', 's' ko chota karne ke liye <sup> aur small font size ka istemaal.
        const smallStyle = 'font-size: 0.5em; font-weight: 500; margin-left: 2px;';

        // Format: DDd : HHh : MMm : SSs
        return `
            ${pad(days)}<sup style="${smallStyle}">d</sup> : 
            ${pad(hours)}<sup style="${smallStyle}">h</sup> : 
            ${pad(minutes)}<sup style="${smallStyle}">m</sup> : 
            ${pad(seconds)}<sup style="${smallStyle}">s</sup>
        `;
    }

    function updateCountdown() {
        if (totalSeconds <= 0) {
            timerElement.innerHTML = "Appointment Passed!";
            clearInterval(countdownInterval);
            return;
        }

        // innerHTML use karein kyunki hum HTML tags (<sup>) use kar rahe hain
        timerElement.innerHTML = formatTime(totalSeconds); 
        totalSeconds--;
    }

    // Start the countdown immediately
    updateCountdown();

    // Update every 1000 milliseconds (1 second)
    const countdownInterval = setInterval(updateCountdown, 1000);
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>