<?php 
// patient/my_profile.php

// 1. Session aur Database Connection - SABSE PEHLE
session_start();

// NOTE: header.php ko HAMESHA us waqt include karein jab aapki saari PHP logic aur
// header() calls khatam ho chuki hon, varna 'headers already sent' error aayega.
include '../db_connect.php'; 

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') { 
    // AGAR LOGOUT KA FAISELA HO TОH TURANT REDIRECT KAREIN
    header("Location: ../logout.php"); 
    exit; 
}

$patient_id = $_SESSION['user_id'];
$message = "";
$account_deactivated = false; 

// ----------------------------------------------------------------------
// 2. CORE DEACTIVATION LOGIC (NO ECHO/HTML ABOVE THIS)
// ----------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deactivate_account'])) {
    
    // Using Prepared Statements for security
    $sql_deactivate = "UPDATE users SET is_active = 0, deactivated_at = NOW() WHERE user_id = ? AND user_type = 'patient'";

    if ($stmt = $conn->prepare($sql_deactivate)) {
        $stmt->bind_param("i", $patient_id);
        
        if ($stmt->execute()) {
            $account_deactivated = true;
            
            // Success message session mein store karein 
            $_SESSION['deactivation_message'] = "<div class='glass-message glass-success-message p-4 text-center' role='alert'>
                                                <i class='fas fa-check-circle mr-2'></i> Aapka account **safaltapoorvak deactivate** kar diya gaya hai.
                                                </div>";
            $stmt->close();
            $conn->close();
            
            // SUCCESSFUL REDIRECT HAMESHA YAHAAN SABSE UPAR CHALNA CHAHIYE
            header("Location: ../logout.php"); 
            exit; // Zaroori hai
        } else {
            $message = "<div class='glass-message glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Deactivation Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='glass-message glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: " . $conn->error . "</div>";
    }
}


// ----------------------------------------------------------------------
// 3. Handle Profile Update (SECURED WITH PREPARED STATEMENTS)
// ----------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $address = trim($_POST['address']);
    
    $sql_update = "UPDATE users SET name = ?, mobile = ?, address = ? WHERE user_id = ?";

    if ($stmt = $conn->prepare($sql_update)) {
        // bind_param: sssi -> three strings (name, mobile, address) and one integer (user_id)
        $stmt->bind_param("sssi", $name, $mobile, $address, $patient_id);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name; 
            $message = "<div class='glass-message glass-success-message' role='alert'><i class='fas fa-check-circle mr-2'></i> Profile details successfully updated!</div>";
        } else {
            $message = "<div class='glass-message glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Error updating record: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='glass-message glass-error-message' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: " . $conn->error . "</div>";
    }
}


// ----------------------------------------------------------------------
// 4. Fetch Current Patient Data
// ----------------------------------------------------------------------
$sql_fetch = "SELECT name, mobile, address, created_at, is_active FROM users WHERE user_id = '$patient_id' AND user_type = 'patient'";
$result = $conn->query($sql_fetch);

if ($result === FALSE) {
     die("<div class='glass-message glass-error-message'>Database Error: " . $conn->error . "</div>");
}

$patient_data = $result->fetch_assoc();

if (!$patient_data) {
     die("<div class='glass-message glass-error-message'>Error: Patient data not found!</div>");
}

// Safeguard: Agar account inactive ho chuka hai, toh user ko logout kar dein
if ($patient_data['is_active'] == 0 && !$account_deactivated) {
    header("Location: ../logout.php"); 
    exit; 
}


// ----------------------------------------------------------------------
// 5. HTML/CSS Output - AB HEADER FILE INCLUDE KARNA SAFE HAI
// ----------------------------------------------------------------------

// Custom CSS for Glass Theme (Code remains same)
echo '
<style>
    /* ... Your CSS code here ... */
    /* I have removed the repeated CSS here for brevity, assuming it is valid */
    .page-title {
        color: var(--text-color) !important; 
    }
    .glass-profile-card {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar);
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
        border-top: 4px solid #4ade80;
        padding: 2rem;
    }
    /* ... rest of your CSS ... */
    .deactivate-btn {
        background-color: #ef4444; 
        color: white;
        transition: background-color 0.3s;
    }
</style>
';

// NOW IT'S SAFE TO INCLUDE HEADER.PHP
include '../includes/header.php'; 
?>

<style>
    /* 3. Input Fields (DARK MODE) */
.glass-input {
    background: rgba(0, 0, 0, 0.2); 
    border: 1px solid rgba(255, 255, 255, 0.1); 
    /* YAHAN BADLAV KAREIN */
    color: white; /* <-- Input text ab Bright Yellow hoga */
    transition: border-color 0.3s;
}

/* 2. Input Fields Override (LIGHT MODE) */
.light-mode .glass-input {
    background: #f9fafb; 
    border: 1px solid #d1d5db; 
    /* YAHAN BADLAV KAREIN */
    color: black; /* <-- Light Mode mein text ab Dark Blue hoga */
}
</style>

<div class="container mx-auto max-w-2xl">
    <h2 class="text-3xl font-extrabold page-title mb-8">
        <i class="fas fa-user-edit mr-3 text-teal-400"></i> Manage My Profile
    </h2>
    
    <?php echo $message; // Display success or error messages ?>

    <div class="glass-profile-card">
        
        <form action="my_profile.php" method="POST" class="space-y-6">
            
            <div>
                <label for="name" class="block text-sm font-medium">Full Name</label>
                <input type="text" name="name" id="name" required
                        value="<?php echo  htmlspecialchars($patient_data['name']); ?>"
                        class="mt-1 block w-full px-4 py-2 rounded-lg glass-input">
            </div>

            <div>
                <label for="mobile" class="block text-sm font-medium">Mobile Number</label>
                <input type="text" name="mobile" id="mobile" required
                        value="<?php echo htmlspecialchars($patient_data['mobile']); ?>"
                        class="mt-1 block w-full px-4 py-2 rounded-lg glass-input">
            </div>

            
            <div>
                <label for="address" class="block text-sm font-medium">Full Address</label>
                <textarea name="address" id="address" rows="3" required
                        class="mt-1 block w-full px-4 py-2 rounded-lg glass-input"><?php echo htmlspecialchars($patient_data['address']); ?></textarea>
            </div>
            
            <div class="border-t pt-4">
                <p class="text-sm font-medium">Account Created:</p>
                <span class="text-sm font-semibold account-date">
                    <?php echo date("d-M-Y h:i A", strtotime($patient_data['created_at'])); ?>
                </span>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" name="update_profile" 
                        class="py-2 px-6 bg-teal-500 text-white font-semibold rounded-lg shadow-lg hover:bg-teal-600 transition duration-300">
                    <i class="fas fa-save mr-2"></i> Update Profile
                </button>
            </div>
        </form>

       

        <div class="deactivate-section mt-8">
            <h4 class="text-xl font-bold mb-3" style="color: #ef4444;">Account Deactivation</h4>
            <p class="text-sm mb-4">If you deactivate your account, you will no longer be able to log in with it. All your appointments and data will remain securely stored in the records, but your access will be permanently revoked.
            </p>
            
            <button type="button" onclick="confirmDeactivation()"
                    class="deactivate-btn py-2 px-4 font-semibold rounded-lg shadow-md bg-red-600 transition duration-300">
                <i class="fas fa-trash-alt mr-2"></i> Delete My Account
            </button>
            
            <form action="my_profile.php" method="POST" id="deactivate_form" style="display: none;">
                <input type="hidden" name="deactivate_account" value="1">
            </form>
        </div>
    </div>
</div>

<script>
    function confirmDeactivation() {
        if (confirm("🚨 WARNING: Kya aap waqai apna account deactivate karna chahte hain? Aap iske baad login nahi kar payenge.")) {
            document.getElementById('deactivate_form').submit();
        }
    }
</script>

<?php 
$conn->close();
include '../includes/footer.php'; 
?>