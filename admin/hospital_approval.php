<?php 
include '../includes/header.php'; 
// NOTE: db_connect is already included in header.php. Including it again is safe but can be removed if header.php is guaranteed to include it.

if ($_SESSION['user_type'] !== 'admin') { 
    header("Location: ../logout.php"); 
    exit; 
}

// Pending hospitals ko database se fetch karna
$sql = "SELECT hospital_id, hospital_name, mobile, address, created_at FROM hospitals WHERE is_approved = 0 ORDER BY created_at ASC";
$result = $conn->query($sql);


echo '
<style>
    /*
    // NOTE: Hum header.php se define kiye gaye CSS Variables use kar rahe hain:
    // --text-color (Main text color)
    // --bg-glass-sidebar (Dark Glass Base)
    */

    /* 1. Glass Card for Table Container */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); /* Dark/Light Glass Base se control hoga */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 2. Table Header */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); /* Darker translucent for contrast in Dark Mode */
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .light-mode .glass-table-header {
        background: rgba(200, 200, 200, 0.8); /* Light mode mein halka gray */
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings - Constant */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 3. Table Row (Subtle Hover) */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05); /* Dark Mode hover effect */
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05); /* Light Mode hover effect */
    }
    .glass-table-row td {
        color: var(--text-color); /* FIXED: Use text-color variable */
    }
    
    /* 4. Banner Style (Success/No Records) */
    .glass-success-banner {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(16, 185, 129, 0.2); /* Green Translucent */
        border-left: 5px solid #10b981; /* CC-Green solid border */
        color: var(--text-color); /* FIXED: Use text-color variable */
    }
    .light-mode .glass-success-banner {
        background: rgba(16, 185, 129, 0.1); /* Lighter green tint for light mode */
    }
    
    /* 5. Action Buttons Styling (UNCHANGED, as they use background-color) */
    .action-btn {
        padding: 6px 12px;
        border-radius: 9999px; /* Pill shape */
        font-weight: 600;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    .action-btn.approve {
        background-color: #10b981; /* CC-Green */
        color: #0d1117; /* Dark text */
    }
    .action-btn.approve:hover {
        background-color: #059669;
        color: white;
    }
    .action-btn.reject {
        background-color: #ef4444; /* Red */
        color: white;
    }
    .action-btn.reject:hover {
        background-color: #dc2626;
    }
    
    /* 6. Main Heading Color Fix */
    .page-title {
        color: var(--text-color); /* Inherit Dark/Light color */
    }
</style>
';
?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold page-title mb-6">
        <i class="fas fa-hospital-user mr-3 text-orange-400"></i> Pending Hospital Approval Requests
    </h2>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="glass-table-container overflow-hidden">
            <table class="min-w-full divide-y divide-white/10">
                
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Hospital Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Mobile</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Address</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Reg. Date</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                    </tr>
                </thead>
                
                <tbody class="divide-y divide-white/10">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo htmlspecialchars($row['hospital_name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['mobile']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm max-w-xs overflow-hidden text-ellipsis"><?php echo htmlspecialchars($row['address']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo date("d-M-Y", strtotime($row['created_at'])); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="process_approval.php?id=<?php echo $row['hospital_id']; ?>&action=approve" 
                                   class="action-btn approve mx-1">
                                    <i class="fas fa-check-circle mr-1"></i> Approve
                                </a>
                                <a href="process_approval.php?id=<?php echo $row['hospital_id']; ?>&action=reject" 
                                   class="action-btn reject mx-1">
                                    <i class="fas fa-times-circle mr-1"></i> Reject
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-6 rounded-xl glass-success-banner" role="alert">
            <p class="font-bold text-cc-green mb-1">Great Job!</p>
            <p>There are no new hospital requests pending for approval right now. </p>
        </div>
    <?php endif; ?>
    
    <?php $conn->close();  ?>
</div>

<?php include '../includes/footer.php'; ?>