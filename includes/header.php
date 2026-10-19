<?php



// PHP code remains the same
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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
        /* Load Google Poppins Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');

        /* ====================================================
        // 1. CSS VARIABLES (Dynamic)
        // ==================================================== */
        :root {
            /* Default: Dark Mode */
            --bg-ultra-premium: #0a0e14;
            --bg-glass-sidebar: rgba(18, 24, 33, 0.9);
            --bg-glass-header: rgba(18, 24, 33, 0.95);
            --bg-content-card: rgba(255, 255, 255, 0.08);
            --bg-user-info: rgba(255, 255, 255, 0.05); 
            --text-color: #e5e7eb;
            --text-muted: #9ca3af;
            --accent-color: #10b981; 
            --sidebar-border: 1px solid rgba(255, 255, 255, 0.05);
            --glass-border: 1px solid rgba(255, 255, 255, 0.15); /* New variable for clarity */
            --link-hover-bg: rgba(255, 255, 255, 0.12); /* Brighter hover */
        }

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

        .light-mode {
            /* Light Mode Overrides */
            --bg-ultra-premium: #f7f9fc;
            --bg-glass-sidebar: rgba(255, 255, 255, 0.98);
            --bg-glass-header: rgba(255, 255, 255, 0.95);
            --bg-content-card: rgba(0, 0, 0, 0.03);
            --bg-user-info: rgba(0, 0, 0, 0.05);
            --text-color: #1f2937;
            --text-muted: #6b7280;
            --sidebar-border: 1px solid rgba(0, 0, 0, 0.05);
            --glass-border: 1px solid rgba(0, 0, 0, 0.08);
            --link-hover-bg: rgba(0, 0, 0, 0.08);
        }

        /* 2. Apply Base Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-ultra-premium);
            color: var(--text-color);
        }

        /* 3. PREMIUM BACKGROUND & SHADOWS */
        .bg-ultra-premium {
            background: var(--bg-ultra-premium);
            background-image: radial-gradient(circle at top right, rgba(46, 78, 110, 0.35) 0%, transparent 45%),
                              radial-gradient(circle at bottom left, rgba(34, 110, 84, 0.35) 0%, transparent 45%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* 4. DYNAMIC GLASSMORPHISM EFFECT */
        .glass-sidebar {
            backdrop-filter: blur(25px) saturate(200%); /* Max blur */
            -webkit-backdrop-filter: blur(25px) saturate(200%);
            background: var(--bg-glass-sidebar);
            border-right: var(--sidebar-border);
            box-shadow: 10px 0 35px 0 rgba(0, 0, 0, 0.85); /* Deepest shadow */
        }

        .glass-header {
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            background: var(--bg-glass-header);
            border-bottom: var(--sidebar-border);
        }
        
        /* Dynamic Content Card (Pops out on hover/focus - needs additional JS/Tailwind on inner content for full effect) */
        .content-header-card {
            backdrop-filter: blur(15px) saturate(180%);
            background: var(--bg-content-card);
            border-radius: 20px; 
            border: var(--glass-border); 
            box-shadow: 0 10px 30px 0 rgba(0, 0, 0, 0.5); 
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.4s;
        }

        /* 5. DYNAMIC SIDEBAR LINK STYLING */
        .sidebar-link {
            /* 3D-ish transform for depth */
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1); 
            border-radius: 12px; /* Slightly more rounded */
            color: var(--text-muted);
            position: relative;
            overflow: hidden; /* For the subtle glow effect */
            z-index: 1;
        }
        
        /* Subtle Glow on Hover (A premium detail) */
        .sidebar-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: transform 0.4s ease;
            z-index: -1;
            transform: skewX(-20deg); /* Skewed look for motion */
        }

        .sidebar-link:hover::before {
            transform: skewX(-20deg) translateX(150%);
        }

        .sidebar-link:hover {
            background-color: var(--link-hover-bg);
            color: var(--text-color);
            transform: translateY(-2px); /* Subtle lift effect */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar-link.active {
            background-color: var(--accent-color);
            font-weight: 700;
            box-shadow: 0 6px 20px -5px rgba(16, 185, 129, 0.7); /* Stronger glow and lift */
            color: var(--bg-ultra-premium); /* Darkest background color for contrast */
            transform: translateY(-1px); /* Slightly lifted */
        }
        
        .light-mode .sidebar-link.active {
             color: #0d1117; 
        }

        .sidebar-link.active:hover {
            background-color: #059669;
            transform: scale(1.01) translateY(-1px);
        }

        /* 6. LOGO ANIMATION (Highly dynamic) */
        .logo-icon:hover {
            animation: bounce-pulse 1s infinite alternate;
        }
        
        @keyframes bounce-pulse {
            from {
                transform: rotate(12deg) scale(1);
                opacity: 0.9;
            }
            to {
                transform: rotate(15deg) scale(1.05);
                opacity: 1;
            }
        }

        /* 7. UTILITIES */
        .text-theme { color: var(--text-color) !important; }
        .bg-user-info { background-color: var(--bg-user-info) !important; }
        .text-muted-dynamic { color: var(--text-muted) !important; }

        /* Ensure scrollbar looks clean */
        .overflow-y-auto::-webkit-scrollbar {
            width: 8px;
        }
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background-color: rgba(16, 185, 129, 0.3);
            border-radius: 4px;
        }
        .light-mode .overflow-y-auto::-webkit-scrollbar-thumb {
             background-color: rgba(16, 185, 129, 0.5);
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        'cc-dark': '#0d1117',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-ultra-premium min-h-screen flex flex-col">

    <header class="glass-header text-theme lg:hidden flex justify-between items-center p-4 sticky top-0 z-40 shadow-xl">
        <div class="text-2xl font-extrabold flex items-center space-x-2">
        <i class="fas fa-microscope text-cc-green mr-3 text-2xl"></i>
            <span class="text-cc-green">COVID</span> <span class="text-theme">Care</span>
        </div>
        <button id="menu-toggle" class="text-2xl focus:outline-none text-theme p-2 rounded-full hover:bg-white/10 transition">
            <i class="fas fa-bars"></i>
        </button>
    </header>

    <div class="flex flex-1">
        <aside id="sidebar"
            class="glass-sidebar fixed lg:static inset-y-0 left-0 w-64 text-theme flex flex-col p-4 shadow-2xl
            transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50 overflow-y-auto" style="min-height: 100vh;">

            <div class="text-3xl font-extrabold mb-10 text-center py-2 relative border-b border-white/5 pb-4">
                <a href="../index.php" class="flex items-center justify-center space-x-2">
                <i class="fas fa-microscope text-cc-green text-4xl transform rotate-12 logo-icon transition-all duration-300"></i>
                  
                    <span class="text-cc-green text-3xl tracking-wider font-extrabold">COVID</span> 
                    <span class="text-theme text-3xl font-light">Care</span>
                </a>
                
            </div>

            <nav class="flex-grow">
                <p class="text-xs uppercase text-muted-dynamic mb-4 font-bold tracking-widest border-b border-white/5 pb-2">Main Navigation</p>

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
                            <i class="<?php echo $icon_map[$text] ?? 'fas fa-tachometer-alt'; ?> mr-3 text-xl w-5 text-center"></i>
                            <span class="font-medium"><?php echo $text; ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="mt-auto pt-4 border-t border-white/10">
                <?php if ($user_type !== 'guest'): ?>
                    <div class="p-3 mb-4 rounded-xl bg-user-info shadow-inner border border-white/10 transition duration-300 hover:border-cc-green/50 transform hover:scale-[1.01]">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 rounded-full bg-cc-green/20 text-cc-green flex-shrink-0">
                                <i class="fas fa-user-shield text-xl"></i>
                            </div>
                            <div class="truncate">
                                <p class="text-sm font-semibold text-theme leading-none truncate"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                                <p class="text-xs text-cc-green font-bold uppercase mt-0.5 tracking-wider"><?php echo $user_type; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="../logout.php"
                        class="w-full flex items-center justify-center py-3 px-4 text-sm bg-red-600 text-white rounded-xl hover:bg-red-700 transition duration-300 transform hover:scale-[1.02] shadow-xl font-bold">
                        <i class="fas fa-sign-out-alt mr-2"></i> SIGN OUT
                    </a>
                <?php else: ?>
                    <a href="../login.php"
                        class="w-full flex items-center justify-center py-3 px-4 text-sm bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition duration-300 transform hover:scale-[1.02] shadow-xl font-bold">
                        <i class="fas fa-sign-in-alt mr-2"></i> LOGIN NOW
                    </a>
                <?php endif; ?>
            </div>
            </nav>

            
        </aside>

        <main class="flex-1 p-4 sm:p-8 overflow-y-auto main-content-area">

            <div class="content-header-card p-6 mb-8 lg:p-8">
                <button id="theme-toggle" class="shadow-xl">
                    <i class="fas fa-moon"></i>
                </button>

                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                    <?php echo $current_page === 'dashboard.php' ? 'Dashboard Overview' : ucwords(str_replace('_', ' ', str_replace('.php', '', $current_page))); ?>
                </h1>
                <p class="text-muted-dynamic mt-1 text-sm sm:text-base">Welcome back to your **<?php echo ucwords($user_type); ?>** Portal</p>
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
                            toggleButton.querySelector('i').className = isLightMode ? moonIcon : sunIcon;
                        }
                    };

                    // 1. Check for saved theme in localStorage and apply it on page load
                    const savedTheme = localStorage.getItem('theme');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    let isLightMode = false;
                    if (savedTheme === 'light') {
                        isLightMode = true;
                    } else if (savedTheme === null && !prefersDark) {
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
        