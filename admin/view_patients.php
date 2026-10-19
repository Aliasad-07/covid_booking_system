<?php 
include '../includes/header.php'; 
// NOTE: db_connect is already included in header.php, so including it again here is unnecessary but harmless.
// For cleaner code, you can remove 'include '../db_connect.php';' if you are sure it is always in header.php.

if ($_SESSION['user_type'] !== 'admin') { 
    header("Location: ../logout.php"); 
    exit; 
}

// Sirf 'patient' user_type waale users ko fetch karna
// NOTE: $conn variable is available from header.php
$sql = "SELECT user_id, name, mobile, address, created_at FROM users WHERE user_type = 'patient' ORDER BY created_at DESC";
$result = $conn->query($sql);


echo '
<style>
    /*
    // NOTE: Hum yahan header.php se define kiye gaye CSS Variables use kar rahe hain:
    // --text-color (Main text color)
    // --text-muted (Secondary text color)
    // --bg-glass-sidebar (Dark Glass Base)
    // --cc-green (Defined in Tailwind config)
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
    
    /* 2. Table Header (Slightly Darker Glass) */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); /* Darker translucent for contrast */
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    /* Light Mode Table Header Fix */
    .light-mode .glass-table-header {
        background: rgba(200, 200, 200, 0.8); /* Light mode mein halka gray */
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings - FIXED, yeh hamesha green rahega */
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
    
    /* 4. Info Banner Style */
    .glass-info-banner {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(16, 185, 129, 0.2); /* Green Translucent */
        border-left: 5px solid #10b981; /* CC-Green solid border */
        color: var(--text-color); /* FIXED: Use text-color variable */
    }
    /* Alert/Error Banner style override for Light Mode */
    .light-mode .glass-info-banner.border-l-4.border-red-500 {
        background: rgba(255, 99, 71, 0.1); /* Light red tint for light mode */
    }
    .light-mode .glass-info-banner {
        color: var(--text-color);
    }

    /* 5. Main Heading Color Fix */
    .page-title {
        color: var(--text-color); /* Inherit Dark/Light color */
    }
</style>
';
?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold page-title mb-6">
        <i class="fas fa-users-cog mr-3 text-cc-green"></i> Registered Patient List
    </h2>
    
    <div class="p-4 mb-6 rounded-xl shadow-lg glass-info-banner">
        <i class="fas fa-info-circle mr-2 text-cc-green"></i> Total patients registered in the system: **<?php echo $result->num_rows; ?>**.
    </div>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="glass-table-container overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10">
                
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Mobile</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Address</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Reg. Date</th>
                    </tr>
                </thead>
                
                <tbody class="divide-y divide-white/10">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['mobile']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm max-w-xs overflow-hidden text-ellipsis"><?php echo htmlspecialchars($row['address']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo date("d-M-Y", strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-6 glass-info-banner border-l-4 border-red-500 rounded-xl" role="alert">
            <p class="font-bold text-red-400">No Patients Found</p>
            <p>No patient has been registered in the system yet.</p>
        </div>
    <?php endif; ?>
    
    <?php $conn->close(); ?>
</div>

<?php include '../includes/footer.php'; ?>