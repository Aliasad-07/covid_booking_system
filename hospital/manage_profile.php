<?php
// NOTE: session_start() must be the very first thing in your PHP document.
session_start();
// Include db_connect first since header.php might depend on it implicitly.
include '../db_connect.php';

// Check if user is logged in and is a hospital
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') {
    header("Location: ../logout.php");
    exit;
}

$hospital_id = $_SESSION['user_id'];
$message = "";

// ----------------------------------------------------------------------
// 1. Handle Account Deactivation (NEW LOGIC)
// ----------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deactivate_account'])) {
    
    // Hospital account ko deactivate karna (is_active = 0 set karna)
    $sql_deactivate = "UPDATE hospitals SET is_active = 0, deactivated_at = NOW() WHERE hospital_id = ?";

    if ($stmt = $conn->prepare($sql_deactivate)) {
        $stmt->bind_param("i", $hospital_id);
        
        if ($stmt->execute()) {
            // Success message session mein store karein aur user ko logout kar dein
            $_SESSION['deactivation_message'] = "<div class='glass-message glass-success-message p-4 text-center' role='alert'>
                                                <i class='fas fa-check-circle mr-2'></i> Aapka Hospital account **safaltapoorvak deactivate** kar diya gaya hai.
                                                </div>";
            $stmt->close();
            $conn->close();
            // Logout aur Redirect
            header("Location: ../logout.php"); 
            exit;
        } else {
            $message = "<div class='p-4 mb-4 text-sm rounded-lg glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Deactivation Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='p-4 mb-4 text-sm rounded-lg glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: " . $conn->error . "</div>";
    }
}

// ----------------------------------------------------------------------
// 2. Handle Profile Update (SECURED WITH PREPARED STATEMENTS)
// ----------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    // Sanitization is implicitly handled by bind_param for security
    $hospital_name = trim($_POST['hospital_name']);
    $phone_number = trim($_POST['mobile']);
    $address = trim($_POST['address']);

    // Using Prepared Statements for security
    $sql_update = "UPDATE hospitals SET 
    hospital_name = ?, 
    mobile = ?, 
    address = ?
    WHERE hospital_id = ?";

    if ($stmt = $conn->prepare($sql_update)) {
        $stmt->bind_param("sssi", $hospital_name, $phone_number, $address, $hospital_id);
        
        if ($stmt->execute()) {
            // Successful update message (Glass themed)
            $message = "<div class='p-4 mb-4 text-sm rounded-lg glass-success-message' role='alert'><i class='fas fa-check-circle mr-2'></i> Profile details successfully updated!</div>";
            // Session name update karein agar zaroori ho
            $_SESSION['user_name'] = $hospital_name; 
        } else {
            // Error update message (Glass themed)
            $message = "<div class='p-4 mb-4 text-sm rounded-lg glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Error updating record: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='p-4 mb-4 text-sm rounded-lg glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: " . $conn->error . "</div>";
    }
}

// ----------------------------------------------------------------------
// 3. Fetch Current Hospital Data (is_active bhi fetch karein)
// ----------------------------------------------------------------------
$sql_fetch = "SELECT hospital_name, mobile, address, is_approved, is_active FROM hospitals WHERE hospital_id = '$hospital_id'";
$result = $conn->query($sql_fetch);

if ($result === FALSE) {
    die("<div class='p-6 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg'>Database Error: " . $conn->error . "</div>");
}

$hospital_data = $result->fetch_assoc();

if (!$hospital_data) {
    die("<div class='p-6 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg'>Error: Hospital data not found!</div>");
}

// Security check: Agar hospital data fetch ho gaya hai aur is_active = 0 hai, toh logout kar do
if ($hospital_data['is_active'] == 0) {
    header("Location: ../logout.php");
    exit;
}

// Custom CSS for Glass Theme (Code remains same as provided)
echo '
<style>
    /* 1. Glass Card for Form Container (DARK MODE) */
    .glass-form-card {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08); /* Translucent White */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
        color: #e5e7eb; /* Light text for general content */
        border-top: 5px solid #6366f1; /* Indigo accent border */
    }
    .glass-form-card label {
        color: #d1d5db; /* Lighter gray for labels */
    }

    /* 1.1. Light Mode Card Override */
    .light-mode .glass-form-card {
        background: rgba(0, 0, 0, 0.05); /* Lighter translucent */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15); 
        color: var(--text-color); /* Dynamic dark text for general content */
    }
    .light-mode .glass-form-card label {
        color: var(--text-color); /* Dynamic dark text for labels */
    }
    
    /* 2. Glass Input Fields (DARK MODE) */
    .glass-input {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #e5e7eb;
        transition: all 0.2s;
        box-shadow: none !important; 
    }
    .glass-input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #6366f1; /* Indigo focus */
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
    }

    /* 2.1. Light Mode Input Override */
    .light-mode .glass-input {
        background: #ffffff; /* Solid white background */
        border: 1px solid #ccc; /* Light border */
        color: #1f2937; /* Dark text */
    }
    .light-mode .glass-input:focus {
        background: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.5) !important; /* Stronger focus shadow */
    }
    
    /* 3. Save Button (No change needed, high contrast) */
    .save-btn {
        background-color: #6366f1; /* Indigo */
        color: white;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.4);
    }
    .save-btn:hover {
        background-color: #4f46e5;
        transform: translateY(-1px);
    }
    
    /* 4. Message Banners (DARK MODE) */
    .glass-success-message {
        backdrop-filter: blur(5px);
        background: rgba(16, 185, 129, 0.2); /* Green Translucent */
        border-left: 5px solid #10b981;
        color: #a7f3d0; /* Light text */
    }
    .glass-error-message {
        backdrop-filter: blur(5px);
        background: rgba(239, 68, 68, 0.2); /* Red Translucent */
        border-left: 5px solid #ef4444;
        color: #fca5a5; /* Light text */
    }
    /* 4.1. Light Mode Message Banners Override */
    .light-mode .glass-success-message {
        background: rgba(16, 185, 129, 0.1); 
        color: #059669; /* Dark Green text */
    }
    .light-mode .glass-error-message {
        background: rgba(239, 68, 68, 0.1); 
        color: #dc2626; /* Dark Red text */
    }

    /* 5. Approval Status Badge (High contrast colors are fine) */
    .badge-approved { background-color: #10b981; color: white; }
    .badge-pending { background-color: #ef4444; color: white; }

    /* 6. Border for separation (Needs Light Mode adjustment) */
    .border-white\/20 {
        border-color: rgba(255, 255, 255, 0.2) !important;
    }
    .light-mode .border-white\/20 {
        border-color: rgba(0, 0, 0, 0.1) !important; /* Lighter gray border in Light Mode */
    }
    /* 7. Deactivation Button Style */
    .deactivate-btn {
        background-color: #ef4444; /* Red */
        color: white;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
    }
    .deactivate-btn:hover {
        background-color: #dc2626; /* Darker Red */
        transform: translateY(-1px);
    }
</style>
';
?>

<?php include '../includes/header.php'; ?>

<div class="container mx-auto max-w-2xl">
    <h2 class="text-3xl font-extrabold mb-6">
        <i class="fas fa-hospital-alt mr-3 text-indigo-400"></i> Manage Hospital Profile
    </h2>

    <?php echo $message; // Display success or error messages (now glass themed) 
    ?>

    <div class="glass-form-card p-8 rounded-xl shadow-xl">

        <form action="manage_profile.php" method="POST" class="space-y-6">

            <div>
                <label for="hospital_name" class="block text-sm font-medium">Hospital Name</label>
                <input type="text" name="hospital_name" id="hospital_name" required
                    value="<?php echo htmlspecialchars($hospital_data['hospital_name']); ?>"
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 glass-input">
            </div>

            <div>
                <label for="phone_number" class="block text-sm font-medium">Phone Number</label>
                <input type="text" name="mobile" id="mobile" required
                    value="<?php echo htmlspecialchars($hospital_data['mobile']); ?>"
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 glass-input">
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Full Address</label>
                <textarea name="address" id="address" rows="3" required
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-indigo-500 glass-input"><?php echo htmlspecialchars($hospital_data['address']); ?></textarea>
            </div>

            <div class="border-t border-white/20 pt-4">
                <p class="text-sm font-medium">Approval Status:</p>
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                                 <?php echo $hospital_data['is_approved'] == 1 ? 'badge-approved' : 'badge-pending'; ?>">
                    <i
                        class="fas fa-<?php echo $hospital_data['is_approved'] == 1 ? 'check-circle' : 'hourglass-half'; ?> mr-2"></i>
                    <?php echo $hospital_data['is_approved'] == 1 ? 'Approved' : 'Pending/Rejected'; ?>
                </span>
            </div>

            <div class="flex justify-end">
                <button type="submit" name="update_profile"
                    class="py-2 px-6 font-semibold rounded-lg shadow-md save-btn">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <div class="glass-form-card p-8 mt-8 rounded-xl shadow-xl border-top-0" style="border-top: none;">
        <h4 class="text-2xl font-bold mb-3" style="color: #ef4444;">
            <i class="fas fa-exclamation-triangle mr-2"></i> Deactivate Account
        </h4>
        <p class="text-gray-300 text-sm mb-4">


            If you deactivate your hospital account, your login access will be immediately revoked
        </p>

        <button type="button" onclick="confirmDeactivation()"
            class="deactivate-btn py-2 px-4 font-semibold rounded-lg shadow-md transition duration-300 w-full md:w-auto">
            <i class="fas fa-trash-alt mr-2"></i> Delete My Hospital Account
        </button>

        <form action="manage_profile.php" method="POST" id="deactivate_form" style="display: none;">
            <input type="hidden" name="deactivate_account" value="1">
        </form>
    </div>
</div>

<script>
function confirmDeactivation() {
    if (confirm(
            "🚨 WARNING: Are you sure you want to deactivate your hospital account? After this, you will be immediately logged out and will not be able to log in again."
            )) {
        document.getElementById('deactivate_form').submit();
    }
}
</script>

<?php 
$conn->close();
include '../includes/footer.php'; 
?>