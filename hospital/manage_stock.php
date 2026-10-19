<?php 
// NOTE: session_start() must be the very first thing in your PHP document.
session_start();
// Include db_connect first since header.php might depend on it implicitly.
include '../db_connect.php'; 

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') { 
    header("Location: ../logout.php"); 
    exit; 
}

$hospital_id = $_SESSION['user_id'];
$message = "";

// 1. UPDATE Stock Process (Existing Vaccine Logic)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
    $vaccine_id = $conn->real_escape_string($_POST['vaccine_id']);
    $stock_quantity = $conn->real_escape_string($_POST['stock_quantity']);
    $price_per_dose = $conn->real_escape_string($_POST['price_per_dose']); // Price field added

    // Check if entry already exists (UPSERT logic: Update OR Insert)
    $sql_check = "SELECT * FROM hospital_vaccine_stock WHERE hospital_id = '$hospital_id' AND vaccine_id = '$vaccine_id'";
    $res_check = $conn->query($sql_check);
    
    $sql = "";
    if ($res_check->num_rows > 0) {
        // UPDATE existing stock
        $sql = "UPDATE hospital_vaccine_stock 
                SET stock_quantity = '$stock_quantity', price_per_dose = '$price_per_dose' 
                WHERE hospital_id = '$hospital_id' AND vaccine_id = '$vaccine_id'";
        $message_text = "Vaccine stock successfully updated!"; // Using message_text to avoid conflict
    } else {
        // INSERT new stock record
        $sql = "INSERT INTO hospital_vaccine_stock (hospital_id, vaccine_id, stock_quantity, price_per_dose) 
                VALUES ('$hospital_id', '$vaccine_id', '$stock_quantity', '$price_per_dose')";
        $message_text = "New vaccine stock record successfully added!"; // Using message_text to avoid conflict
    }

    if ($conn->query($sql) !== TRUE) {
        $message_text = "Error: " . $conn->error;
    }
    
    // Redirect to clear POST data
    header("Location: manage_stock.php?msg=" . urlencode($message_text));
    exit;
}

// =========================================================================
// 🔴 2. NEW: UPDATE COVID TESTING PRICE LOGIC
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_testing_price'])) {
    
    $testing_price_input = $conn->real_escape_string($_POST['testing_price']);
    // Input validation: ensure it's a non-negative number
    $testing_price = is_numeric($testing_price_input) && $testing_price_input >= 0 ? $testing_price_input : 0.00;
    
    // Update hospitals table (testing_price column must exist)
    $sql_update_testing = "UPDATE hospitals SET testing_price = '$testing_price' WHERE hospital_id = '$hospital_id'";
    
    if ($conn->query($sql_update_testing) === TRUE) {
        $message_text = "COVID Testing Price updated successfully to Rs. " . number_format($testing_price, 2);
    } else {
        $message_text = "Error updating Testing Price: " . $conn->error;
    }

    // Redirect to clear POST data
    header("Location: manage_stock.php?msg=" . urlencode($message_text));
    exit;
}
// =========================================================================


// Check for messages after redirection
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}


// 3. Fetch all vaccines from Admin's Master List and join with hospital's stock (EXISTING)
$sql_fetch = "SELECT v.vaccine_id, v.name, 
                     hvs.stock_quantity, hvs.price_per_dose
             FROM vaccines v
             LEFT JOIN hospital_vaccine_stock hvs 
             ON v.vaccine_id = hvs.vaccine_id AND hvs.hospital_id = '$hospital_id'
             ORDER BY v.name ASC";
$result = $conn->query($sql_fetch);


// 🔴 NEW: Fetch Current Testing Price
$current_testing_price = 0.00;
$sql_fetch_testing = "SELECT testing_price FROM hospitals WHERE hospital_id = '$hospital_id'";
$result_testing = $conn->query($sql_fetch_testing);
if ($result_testing && $result_testing->num_rows > 0) {
    $row_testing = $result_testing->fetch_assoc();
    $current_testing_price = $row_testing['testing_price'];
}

// Custom CSS for Glass Theme (AS IS)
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
        background: rgba(0, 0, 0, 0.05); /* Lighter translucent */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15); 
        color: var(--text-color); /* General text color */
    }
    /* 2. Table Header (Slightly Darker Glass) */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings */
        font-weight: 700;
        text-transform: uppercase;
    }
    /* 2.1. Light Mode Header Override */
    .light-mode .glass-table-header {
        background: rgba(0, 0, 0, 0.1); 
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    /* 3. Table Row (Subtle Hover) (DARK MODE) */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row td {
        color: #e5e7eb; /* Light gray text */
    }
    /* 3.1. Light Mode Row Override */
    .light-mode .glass-table-row {
        border-color: rgba(0, 0, 0, 0.05);
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }
    .light-mode .glass-table-row td {
        color: var(--text-color); /* Dynamic dark text */
    }
    /* Fixing specific text color: Vaccine Name */
    .glass-table-row .text-white { /* Targetting original text-white class */
        color: #e5e7eb !important;
    }
    .light-mode .glass-table-row .text-white {
        color: var(--text-color) !important;
    }
    /* 4. Glass Input Fields (DARK MODE) */
    .glass-input-table {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #e5e7eb;
        transition: all 0.2s;
        padding: 6px;
    }
    /* 4.1. Light Mode Input Override */
    .light-mode .glass-input-table {
        background: #ffffff; /* Solid white background */
        border: 1px solid #ccc; /* Light border */
        color: #1f2937; /* Dark text */
    }
    .glass-input-table:focus {
        border-color: #10b981; /* CC-Green focus */
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
    }
    .light-mode .glass-input-table:focus {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.5); /* Stronger green focus for light mode */
    }
    
    /* 5. Update Button (No change needed, high contrast) */
    .update-btn {
        background-color: #10b981; /* CC-Green */
        color: white;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(16, 185, 129, 0.5);
    }
    .update-btn:hover {
        background-color: #059669;
        transform: translateY(-1px);
    }
    
    /* 6. Message Banner (DARK MODE) */
    .glass-message {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(99, 102, 241, 0.2); /* Indigo Translucent */
        border-left: 5px solid #6366f1; /* Indigo solid border */
        color: #e5e7eb;
    }
    /* 6.1. Light Mode Message Banner Override */
    .light-mode .glass-message {
        background: rgba(99, 102, 241, 0.1); /* Lighter translucent */
        color: var(--text-color); /* Dynamic dark text */
    }

    /* 🔴 NEW: Testing Price Button Style (for distinct look) */
    .testing-btn {
        background-color: #f59e0b; /* Amber */
        color: white;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(245, 158, 11, 0.5);
    }
    .testing-btn:hover {
        background-color: #d97706; /* Darker Amber */
        transform: translateY(-1px);
    }
</style>
';
?>

<?php include '../includes/header.php'; ?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold mb-6">
        <i class="fas fa-boxes mr-3 text-purple-400"></i> Manage Vaccine Stock
    </h2>
    
    <?php if ($message): ?>
        <div class="p-4 mb-4 text-sm rounded-lg glass-message" role="alert"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="glass-table-container p-6 mb-8 border-t-4 border-yellow-500">
        <h3 class="text-xl font-extrabold mb-4">
            <i class="fas fa-vial mr-2"></i> COVID Testing Fee Management
        </h3>
        <p class="text-sm  mb-4">Set the fee your hospital charges for COVID testing. Set to 0 if the service is free.</p>
        
        <form action="manage_stock.php" method="POST" class="flex flex-col md:flex-row items-center gap-4">
            <div class="flex-grow">
                <label for="testing_price" class="block text-sm  mb-1 ">
                    Testing Fee (in PKR/Rs.):
                </label>
                <input type="number" step="10" min="0" name="testing_price" id="testing_price"
                    value="<?php echo htmlspecialchars($current_testing_price); ?>" 
                    required
                    class="w-full md:w-48 px-4 py-2 border rounded-md glass-input-table focus:ring-yellow-500">
            </div>
            
            <button type="submit" name="update_testing_price"
                class="py-2 px-2 font-semibold rounded-lg shadow-md testing-btn mt-4 md:mt-0">
                <i class="fas fa-money-bill-wave mr-1"></i> Update Testing Price
            </button>
        </form>
    </div>
    <div class="p-4 mb-6 glass-table-container text-indigo-300" style="border-left: 5px solid #6366f1;">
        <i class="fas fa-syringe mr-2"></i> Here you can update the **availability**, **stock quantity**, and **price per dose** of vaccines available at your hospital.
    </div>

    <div class="glass-table-container overflow-x-auto">
        <h3 class="text-xl font-semibold p-6 border-b border-white/20">Available Vaccine Types</h3>
        <?php if ($result->num_rows > 0): ?>
            <table class="min-w-full divide-y divide-white/10">
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Vaccine Name</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Stock Quantity</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Price (per dose)</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <form action="manage_stock.php" method="POST">
                            <input type="hidden" name="vaccine_id" value="<?php echo $row['vaccine_id']; ?>">
                            <tr class="glass-table-row">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                    <input type="number" name="stock_quantity" required min="0" 
                                            value="<?php echo (int)$row['stock_quantity']; ?>"
                                            class="w-24 text-center border rounded-md glass-input-table">
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                    <input type="number" name="price_per_dose" required min="0" step="0.01" 
                                            value="<?php echo (float)$row['price_per_dose']; ?>"
                                            class="w-28 text-center border rounded-md glass-input-table">
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <button type="submit" name="update_stock" 
                                            class="py-2 px-4 rounded-lg shadow-md update-btn">
                                            <i class="fas fa-sync-alt mr-1"></i> Update Stock
                                    </button>
                                </td>
                            </tr>
                        </form>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="p-6 text-gray-400">The admin has not added any vaccines to the system yet.</p>
        <?php endif; ?>
    </div>
    
    <?php $conn->close(); ?>
</div>

<?php include '../includes/footer.php'; ?>