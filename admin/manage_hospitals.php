<?php 
include '../includes/header.php'; 
// NOTE: db_connect is already included in header.php.

// Security Check: Sirf Admin hi access kar sakta hai
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../logout.php");
    exit;
}

// Check for success or error message from deletion
$message = '';
if (isset($_GET['status'])) {
    // Applying Glass-themed message box styles
    // NOTE: Hard-coded text-gray-200 is removed to use theme color
    if ($_GET['status'] === 'success') {
        $message = '<div class="glass-success-message p-4 mb-4 rounded-xl shadow-lg border-l-4 border-cc-green" role="alert"><i class="fas fa-check-circle mr-2 text-cc-green"></i> Hospital and all related data removed successfully!</div>';
    } elseif ($_GET['status'] === 'error') {
        $message = '<div class="glass-error-message p-4 mb-4 rounded-xl shadow-lg border-l-4 border-red-500" role="alert"><i class="fas fa-exclamation-triangle mr-2 text-red-500"></i> Error removing hospital.</div>';
    }
}

// Fetch all hospitals
$sql_hospitals = "SELECT hospital_id, hospital_name, is_approved FROM hospitals ORDER BY hospital_name ASC";
$result_hospitals = $conn->query($sql_hospitals);

if ($result_hospitals === FALSE) {
    die("Error fetching hospitals: " . $conn->error);
}

// Custom CSS for Glass Theme and Dark/Light Mode compatibility
echo '
<style>
    /* 1. GLASS CONTAINER STYLES */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); /* Use header variable */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); /* Darker translucent for contrast in Dark Mode */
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
    
    /* 2. MESSAGE BOX STYLES */
    .glass-success-message, .glass-error-message {
        backdrop-filter: blur(5px) saturate(150%);
        color: var(--text-color); /* FIX: Use text-color variable */
    }
    .glass-success-message {
        background: rgba(16, 185, 129, 0.2); /* Green Translucent */
    }
    .light-mode .glass-success-message {
        background: rgba(16, 185, 129, 0.1); /* Lighter green tint */
    }
    .glass-error-message {
        background: rgba(239, 68, 68, 0.2); /* Red Translucent */
    }
    .light-mode .glass-error-message {
        background: rgba(239, 68, 68, 0.1); /* Lighter red tint */
    }

    /* 3. HEADING COLOR FIX */
    .page-title {
        color: var(--text-color); /* Inherit Dark/Light color */
    }

    /* 4. Status Tags FIX for Light Mode */
    .light-mode .bg-cc-green\/20 {
        background-color: rgba(16, 185, 129, 0.1) !important;
    }
    .light-mode .text-cc-green {
        color: #059669 !important; /* Slightly darker green for visibility */
    }
    .light-mode .bg-orange-400\/20 {
        background-color: rgba(251, 146, 60, 0.1) !important;
    }
    .light-mode .text-orange-400 {
        color: #ea580c !important; /* Slightly darker orange for visibility */
    }

</style>
';
?>

<div class="container mx-auto max-w-4xl p-6">
    <h2 class="text-3xl font-extrabold page-title mb-6">
        <i class="fas fa-building mr-3 text-cc-green"></i> Manage Hospitals
    </h2>

    <?php echo $message; // Display success/error message 
    ?>

    <div class="glass-table-container p-6 overflow-x-auto">
        <h3 class="text-xl font-semibold mb-6 border-b border-white/20 pb-2">Registered Hospitals List</h3>

        <?php if ($result_hospitals->num_rows > 0): ?>
            <table class="min-w-full divide-y divide-white/10">

                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Hospital Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    <?php while ($row = $result_hospitals->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo htmlspecialchars($row['hospital_name']); ?></td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php if ($row['is_approved'] == 1): ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-cc-green/20 text-cc-green">
                                        <i class="fas fa-check mr-1"></i> Approved
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-400/20 text-orange-400">
                                        <i class="fas fa-clock mr-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="delete_hospital.php?id=<?php echo $row['hospital_id']; ?>"
                                    onclick="return confirm('ARE YOU SURE? All appointments and data related to <?php echo htmlspecialchars($row['hospital_name']); ?> will be permanently deleted.');"
                                    class="py-2 px-4 bg-red-600 text-white rounded-full shadow-lg hover:bg-red-700 transition duration-300 text-xs font-bold transform hover:scale-[1.05]">
                                    <i class="fas fa-trash-alt mr-1"></i> Remove
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="p-4">No hospitals are currently registered.</p>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>