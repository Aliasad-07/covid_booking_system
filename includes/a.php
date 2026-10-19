<?php
// PHP error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// NOTE: We assume db_connect.php exists in the parent directory as specified.
include __DIR__ . '/../db_connect.php';

$current_page = basename($_SERVER['PHP_SELF']);
$user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : 'guest';
$_SESSION['user_name'] = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';

$nav_links = [
    'patient' => [
        'Dashboard' => 'dashboard.php',
        'Book Appointment' => 'book_appointment.php',
        'My Appointments' => 'my_appointments.php',
        'View Results' => 'view_results.php',
        'My Profile' => 'my_profile.php'
    ],
    'hospital' => [
        'Dashboard' => 'dashboard.php',
        'Patient Requests' => 'patient_requests.php',
        'Update Results' => 'update_results.php',
        'Manage Stock' => 'manage_stock.php',
        'Manage Profile' => 'manage_profile.php'
    ],
    'admin' => [
        'Dashboard' => 'dashboard.php',
        'All Patients' => 'view_patients.php',
        'Hospital Approval' => 'hospital_approval.php',
        'Manage Hospitals' => 'manage_hospitals.php',
        'View Reports' => 'view_reports.php',
        'Manage Vaccines' => 'manage_vaccines.php'
    ]
];

if (!isset($_SESSION['user_id']) && $user_type !== 'guest') {
    header("Location: ../logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | COVID Care System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* ====================================================
        // 1. CSS VARIABLES FOR DARK/LIGHT MODE (UPDATED TEXT COLOR)
        // ==================================================== */
        :root {
            /* Default: Dark Mode */
            --bg-ultra-premium: #0d1117;
            --bg-glass-sidebar: rgba(13, 17, 23, 0.75);
            --bg-glass-header: rgba(13, 17, 23, 0.85);
            --bg-content-card: rgba(255, 255, 255, 0.1);
            --bg-user-info: rgba(255, 255, 255, 0.05);
            /* NEW: User info background */
            --text-color: #f3f4f6;
            /* Light text for Dark Mode */
            --text-muted: #9ca3af;
            /* gray-400 */
        }

        .light-mode {
            /* Light Mode Overrides */
            --bg-ultra-premium: #f3f4f6;
            /* Light gray base */
            --bg-glass-sidebar: rgba(255, 255, 255, 0.95);
            --bg-glass-header: rgba(255, 255, 255, 0.9);
            --bg-content-card: rgba(0, 0, 0, 0.05);
            --bg-user-info: rgba(0, 0, 0, 0.05);
            /* NEW: User info background */
            --text-color: #1f2937;
            /* Dark text for Light Mode */
            --text-muted: #4b5563;
            /* gray-600 */
        }

        /* 2. Apply CSS Variables */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-ultra-premium);
            color: var(--text-color);
            /* Body text color now controlled by variable */
        }

        /* 2. Optimized Ultra-Level Background (Consistent) */
        .bg-ultra-premium {
            background: var(--bg-ultra-premium);
            background-image: radial-gradient(circle at top right, rgba(26, 58, 90, 0.4) 0%, transparent 45%),
                radial-gradient(circle at bottom left, rgba(14, 90, 64, 0.4) 0%, transparent 45%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* 3. CORE GLASSMORHPISM EFFECT */
        .glass-sidebar {
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            background: var(--bg-glass-sidebar);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 10px 0 20px 0 rgba(0, 0, 0, 0.6);
        }

        .glass-header {
            backdrop-filter: blur(10px) saturate(150%);
            -webkit-backdrop-filter: blur(10px) saturate(150%);
            background: var(--bg-glass-header);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* NEW: Utility class to use dynamic text color */
        .text-theme {
            color: var(--text-color) !important;
        }

        /* NEW: Utility class for user info box background */
        .bg-user-info {
            background-color: var(--bg-user-info) !important;
        }

        /* 4. Sidebar Link Styling */
        .sidebar-link {
            transition: all 0.2s;
            border-radius: 10px;
            color: var(--text-muted);
        }

        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--text-color);
        }

        .light-mode .sidebar-link:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .sidebar-link.active {
            background-color: #10b981;
            font-weight: bold;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3), 0 2px 4px -2px rgba(16, 185, 129, 0.2);
            color: #0d1117;
        }

        .sidebar-link.active:hover {
            background-color: #059669;
        }

        /* 5. Main Content Header Card (Glass) */
        .content-header-card {
            backdrop-filter: blur(8px) saturate(150%);
            background: var(--bg-content-card);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.3);
            color: var(--text-color);
            position: relative;
        }

        /* Important: Ensure text inside the header card follows the theme */
        .content-header-card h1,
        .content-header-card p {
            color: inherit;
            /* Inherit the text-color from the card itself */
        }

        /* Update for the muted text within the header card */
        .content-header-card .text-gray-400,
        .content-header-card .text-muted-dynamic {
            color: var(--text-muted) !important;
        }

        /* 6. Dark Mode Toggle Button Styling */
        #theme-toggle {
            position: absolute;
            top: 50%;
            right: 1.5rem;
            transform: translateY(-50%);
            z-index: 10;
            padding: 0.75rem;
            border-radius: 9999px;
            background-color: rgba(60, 68, 80, 0.8);
            color: white;
            transition: background-color 0.3s, transform 0.2s;
            border: none;
            cursor: pointer;
        }

        #theme-toggle:hover {
            background-color: rgba(40, 48, 60, 0.9);
            transform: translateY(-50%) scale(1.05);
        }

        .light-mode #theme-toggle {
            background-color: rgba(220, 220, 220, 0.8);
            color: #1f2937;
        }

        .light-mode #theme-toggle:hover {
            background-color: rgba(200, 200, 200, 0.9);
        }

        /* 7. Styling for all other text on the main page (content of dashboard.php) */
        .main-content-area {
            color: var(--text-color);
        }

        /* Load Google Poppins Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        /* Emerald 500 */
                        'cc-dark': '#0d1117',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-ultra-premium min-h-screen flex flex-col">

    <header class="glass-header text-theme lg:hidden flex justify-between items-center p-4 sticky top-0 z-40">
        <div class="text-xl font-bold flex items-center space-x-2">
            <i class="fas fa-shield-virus text-cc-green"></i>
            <span>COVID <span class="text-theme">Care</span></span>
        </div>
        <button id="menu-toggle" class="text-2xl focus:outline-none text-theme">
            <i class="fas fa-bars"></i>
        </button>
    </header>

    <div class="flex flex-1">
        <aside id="sidebar"
            class="glass-sidebar fixed lg:static inset-y-0 left-0 w-64 text-theme flex flex-col p-4 shadow-2xl
                 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50">

            <div class="text-3xl font-extrabold mb-8 text-center text-cc-green">
                <i class="fas fa-syringe "></i> <span style="font-size: 28px;"> COVID</span> <span style="font-size: 28px;" class="text-theme">Care</span>
            </div>

            <nav class="flex-grow">
                <p class="text-xs uppercase text-gray-400 mb-4 font-bold border-b border-white/10 pb-2">Navigation</p>

                <?php if (isset($nav_links[$user_type])): ?>
                    <?php
                    // Icon mapping for professional look
                    $icon_map = [
                        'Dashboard' => 'fas fa-chart-line',
                        'Book Appointment' => 'fas fa-calendar-check',
                        'My Appointments' => 'fas fa-list-alt',
                        'View Results' => 'fas fa-file-alt',
                        'My Profile' => 'fas fa-user-circle',
                        'Patient Requests' => 'fas fa-envelope-open-text',
                        'Update Results' => 'fas fa-vials',
                        'Manage Stock' => 'fas fa-boxes',
                        'Manage Profile' => 'fas fa-user-cog',
                        'All Patients' => 'fas fa-users',
                        'Hospital Approval' => 'fas fa-hospital-user',
                        'Manage Hospitals' => 'fas fa-building',
                        'View Reports' => 'fas fa-chart-bar',
                        'Manage Vaccines' => 'fas fa-syringe',
                    ];
                    ?>
                    <?php foreach ($nav_links[$user_type] as $text => $link): ?>
                        <a href="<?php echo $link; ?>"
                            class="sidebar-link block py-3 px-4 mb-2 <?php echo (basename($_SERVER['PHP_SELF']) == $link) ? 'active' : ''; ?>">
                            <i class="<?php echo $icon_map[$text] ?? 'fas fa-tachometer-alt'; ?> mr-3 text-lg"></i>
                            <?php echo $text; ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </nav>

            <div class="mt-auto pt-4 border-t border-white/10">
                <?php if ($user_type !== 'guest'): ?>
                    <div class="text-sm mb-3 text-muted-dynamic font-semibold p-2 border border-white/10 rounded-lg bg-user-info">
                        <i class="fas fa-user-shield mr-1 text-cc-green"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        <span class="text-cc-green ml-1">(<?php echo strtoupper($user_type); ?>)</span>
                    </div>
                    <a href="../logout.php"
                        class="sidebar-link w-full flex items-center justify-center py-2 px-4 text-sm bg-red-700 text-white rounded-full hover:bg-red-800 transition duration-300 transform hover:scale-[1.01] shadow-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="../login.php"
                        class="sidebar-link w-full flex items-center justify-center py-2 px-4 text-sm bg-blue-700 text-white rounded-full hover:bg-blue-800 transition duration-300 transform hover:scale-[1.01] shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto main-content-area">

            <div class="content-header-card p-6 mb-8">
                <button id="theme-toggle" class="shadow-md">
                    <i class="fas fa-moon"></i>
                </button>

                <h1 class="text-3xl font-extrabold">
                    <?php echo $current_page === 'dashboard.php' ? 'Dashboard Overview' : ucwords(str_replace('_', ' ', str_replace('.php', '', $current_page))); ?>
                </h1>
                <p class="text-muted-dynamic mt-1">Welcome back to your <?php echo ucwords($user_type); ?> Portal</p>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const toggleButton = document.getElementById('theme-toggle');
                    const html = document.documentElement;

                    // Standard icons
                    const sunIcon = 'fas fa-sun';
                    const moonIcon = 'fas fa-moon';

                    // Function to set the correct icon based on mode
                    const setToggleIcon = (isLightMode) => {
                        if (toggleButton) {
                            // In Dark Mode, we show the sun icon (to switch to light)
                            // In Light Mode, we show the moon icon (to switch to dark)
                            toggleButton.querySelector('i').className = isLightMode ? moonIcon : sunIcon;
                        }
                    };

                    // 1. Check for saved theme in localStorage and apply it on page load
                    const savedTheme = localStorage.getItem('theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    // Determine initial state: Default to dark, unless saved as light or system prefers light
                    let isLightMode = false;
                    if (savedTheme === 'light') {
                        isLightMode = true;
                    } else if (savedTheme === null && !prefersDark) {
                        // If no saved theme, and system prefers light, enable light mode
                        isLightMode = true;
                    }

                    if (isLightMode) {
                        html.classList.add('light-mode');
                    } else {
                        html.classList.remove('light-mode');
                    }
                    setToggleIcon(isLightMode);


                    // 2. Add event listener for the toggle button
                    if (toggleButton) {
                        toggleButton.addEventListener('click', () => {
                            const isCurrentlyLight = html.classList.toggle('light-mode');

                            // Update icon and save preference to localStorage
                            setToggleIcon(isCurrentlyLight);
                            localStorage.setItem('theme', isCurrentlyLight ? 'light' : 'dark');
                        });
                    }

                    // Mobile Sidebar Toggle
                    const menuToggleBtn = document.getElementById("menu-toggle");
                    const sidebar = document.getElementById("sidebar");

                    if (menuToggleBtn && sidebar) {
                        menuToggleBtn.addEventListener("click", () => {
                            sidebar.classList.toggle("-translate-x-full");
                        });
                        // Close sidebar when a link is clicked on mobile (optional, but good UX)
                        sidebar.querySelectorAll('a').forEach(link => {
                            link.addEventListener('click', () => {
                                if (window.innerWidth < 1024) { // Only on small screens
                                    sidebar.classList.add("-translate-x-full");
                                }
                            });
                        });
                    }
                });
            </script>