<?php
// Session aur DB connection include karein
include '../includes/header.php';
include '../db_connect.php';

// Security: Hospital user check
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') {
    header("Location: ../logout.php");
    exit;
}

$hospital_id = $_SESSION['user_id'];

// Pending appointments requests ko fetch karna
// NOTE: Query mein time_slot column nahi manga gaya hai.
$sql = "SELECT 
            a.*, 
            u.name AS patient_name, 
            u.mobile AS patient_mobile,
            a.service_type
        FROM appointments a
        JOIN users u ON a.patient_id = u.user_id
        WHERE a.hospital_id = '$hospital_id' AND a.status = 'pending'
        ORDER BY a.booked_at ASC";

$result = $conn->query($sql);

// Check if query failed
if ($result === FALSE) {
    die("Error fetching requests: " . $conn->error);
}

// Custom CSS for Glass Theme (No change here, only added a small text-xs utility for time)
echo '
<style>
    /* 1. Glass Card for Table Container (DARK MODE) */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08); /* Translucent White */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 1.1. Light Mode Container Override */
    .light-mode .glass-table-container {
        background: rgba(0, 0, 0, 0.05); /* Light translucent */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15); 
    }
    
    /* 2. Table Header (Slightly Darker Glass) (DARK MODE) */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); /* Darker translucent for contrast */
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings (remains visible in both modes) */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 2.1. Light Mode Header Override */
    .light-mode .glass-table-header {
        background: rgba(0, 0, 0, 0.1); /* Lighter translucent for contrast */
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    /* 3. Table Row (Subtle Hover) (DARK MODE) */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05); /* Light hover effect */
    }
    .glass-table-row td {
        color: #e5e7eb; /* Light gray text (Default) */
    }

    /* 3.1. Light Mode Row Override */
    .light-mode .glass-table-row {
        border-color: rgba(0, 0, 0, 0.05);
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05); /* Dark hover effect */
    }
    .light-mode .glass-table-row td {
        color: var(--text-color); /* Dynamic dark text */
    }

    /* 3.2. Specific Text Color Fixes inside Table Rows */
    .glass-table-row .text-white { 
        color: #e5e7eb; /* Dark mode date text */
    }
    .light-mode .glass-table-row .text-white { 
        color: var(--text-color) !important; /* Light mode date text (black/dark) */
    }

    .glass-table-row .text-gray-400 {
        color: #9ca3af; /* Dark mode muted time slot */
    }
    .light-mode .glass-table-row .text-gray-400 {
        color: var(--text-muted) !important; /* Light mode muted time slot (gray-600) */
    }

    /* 4. Action Buttons Styling (No change needed, colors are already fixed for contrast) */
    .action-btn {
        padding: 6px 10px;
        border-radius: 6px; 
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        margin: 0 4px;
    }
    .action-btn.approve {
        background-color: #10b981; /* CC-Green */
        color: #0d1117; /* Dark text */
        box-shadow: 0 2px 5px rgba(16, 185, 129, 0.5);
    }
    .action-btn.approve:hover {
        background-color: #059669;
        color: white;
        transform: translateY(-1px);
    }
    .action-btn.reject {
        background-color: #ef4444; /* Red */
        color: white;
        box-shadow: 0 2px 5px rgba(239, 68, 68, 0.5);
    }
    .action-btn.reject:hover {
        background-color: #dc2626;
        transform: translateY(-1px);
    }
    
    /* 5. No Requests Banner Style (DARK MODE) */
    .glass-success-banner {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(16, 185, 129, 0.2); /* Green Translucent */
        border-left: 5px solid #10b981; /* CC-Green solid border */
        color: #e5e7eb; /* Light text */
    }
    
    /* 5.1. Light Mode Banner Override */
    .light-mode .glass-success-banner {
        background: rgba(16, 185, 129, 0.1); /* Lighter Green Translucent */
        color: var(--text-color); /* Dynamic dark text */
    }

    /* 6. Service Type Colors (No change needed, colors are already set and visible) */
    .text-type-testing { color: #3b82f6; } /* Blue */
    .text-type-vaccination { color: #10b981; } /* Green */
</style>
';
?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold mb-6">
        <i class="fas fa-hand-paper mr-3 text-red-400"></i> Pending Patient Appointment Requests
    </h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="glass-table-container overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10">

                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Patient Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Mobile</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Date & Time</th> <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['patient_mobile']); ?></td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold capitalize 
                                <?php
                                echo ($row['service_type'] == 'Testing' ? 'text-type-testing' : 'text-type-vaccination');
                                ?>">
                                <?php echo htmlspecialchars($row['service_type']); ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="text-white font-bold"><?php echo date("d-M-Y", strtotime($row['appointment_date'])); ?></span>
                                <span class="text-gray-400 block text-xs">(Time: <?php echo date("h:i A", strtotime($row['appointment_date'])); ?>)</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="process_request.php?id=<?php echo $row['appointment_id']; ?>&action=approve"
                                    class="action-btn approve">
                                    <i class="fas fa-thumbs-up mr-1"></i> Approve
                                </a>
                                <a href="process_request.php?id=<?php echo $row['appointment_id']; ?>&action=reject"
                                    class="action-btn reject">
                                    <i class="fas fa-thumbs-down mr-1"></i> Reject
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-6 rounded-xl glass-success-banner" role="alert">
            <p class="font-bold text-cc-green mb-1">No Pending Requests</p>
            <p>There are no new appointment requests pending right now. <i class="far fa-check-circle"></i></p>
        </div>
    <?php endif; ?>

    <?php $conn->close(); ?>
</div>

<?php include '../includes/footer.php'; ?>