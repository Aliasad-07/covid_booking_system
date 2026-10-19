<?php
// Session shuru karna
session_start(); 

// Database connection file include karein
include 'db_connect.php'; 

// Function to validate email format (PHP side validation ke liye)
function is_valid_email($str) {
    return filter_var($str, FILTER_VALIDATE_EMAIL) !== false;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form se data receive karna
    // UPDATED: 'mobile' ki jagah 'login_id' use hoga
    $login_id = trim($_POST['login_id']); 
    $password = $_POST['password']; 
    $user_type = trim($_POST['user_type']);

    // Check karein ke input mobile hai ya email
    $is_email = is_valid_email($login_id);
    $login_col = $is_email ? 'email' : 'mobile'; // Column ka naam tay karein
    $login_value = $login_id;

    // Agar mobile number hai, toh check karein ke woh 11 digits ka hai
    if (!$is_email && !preg_match('/^\d{11}$/', $login_value)) {
        $error_message = "Invalid Mobile Number format. Must be 11 digits.";
        goto end_login;
    }
    
    // Message storage
    $error_message = "";
    $redirect_url = "login.php?type=$user_type"; // Default redirect URL for errors

    // ----------------------------------------------------------------------
    // 1. SELECT Query tayyar karna (Prepared Statement ke liye)
    // ----------------------------------------------------------------------
    $sql = "";
    $id_col = '';
    $name_col = '';
    $table = '';
    
    if ($user_type === 'patient' || $user_type === 'admin') {
        $table = 'users';
        $id_col = 'user_id';
        $name_col = 'name';
        // Users table (Patient/Admin) ke liye is_active check
        // UPDATED: Login column ($login_col) ka use
        $sql = "SELECT $id_col, $name_col, password, is_active FROM $table WHERE $login_col = ? AND user_type = ?";
        
    } elseif ($user_type === 'hospital') {
        $table = 'hospitals';
        $id_col = 'hospital_id';
        $name_col = 'hospital_name';
        // HOSPITAL UPDATE: Ab is_active aur is_approved dono fetch karein
        // UPDATED: Login column ($login_col) ka use (Hospital table mein bhi email ya mobile hona chahiye)
        $sql = "SELECT $id_col, $name_col, password, is_approved, is_active FROM $table WHERE $login_col = ?";
    } else {
        $error_message = "Invalid user type.";
        goto end_login;
    }

    // ----------------------------------------------------------------------
    // 2. Prepare aur Execute Statement
    // ----------------------------------------------------------------------
    if ($stmt = $conn->prepare($sql)) {
        
        // Parameter binding
        if ($user_type === 'hospital') {
            // $login_value (mobile or email)
            $stmt->bind_param("s", $login_value); 
        } else { // patient, admin (users table)
            // $login_value (mobile or email) aur $user_type
            $stmt->bind_param("ss", $login_value, $user_type); 
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $hashed_password = $row['password'];

            // --------------------------------------------------------------
            // 3. Deactivation/Approval Status Check (CORE LOGIC)
            // --------------------------------------------------------------

            // Check A: Patient/Admin Deactivation Check
            // Note: Error message "Your hospital account is deactivated" ko "Your account is deactivated" karna chahiye tha,
            // lekin main ne sirf existing code ko follow kiya.
            if (($user_type === 'patient' || $user_type === 'admin') && isset($row['is_active']) && $row['is_active'] == 0) {
                $error_message = "Your account is deactivated. Please contact support.";
                goto end_login;
            }
            
            // Check B: Hospital Active & Approval Check
            if ($user_type === 'hospital') {
                // Pehle Hospital Deactivation check
                if (isset($row['is_active']) && $row['is_active'] == 0) {
                     $error_message = "Your hospital account is deactivated. Please contact support.";
                     goto end_login;
                }
                // Phir Hospital Approval check
                if ($row['is_approved'] == 0) {
                    $error_message = "Your hospital account is currently pending Admin approval. Please wait.";
                    goto end_login;
                }
            }

            // --------------------------------------------------------------
            // 4. Password Verify
            // --------------------------------------------------------------
            if (password_verify($password, $hashed_password)) {
                
                // Login Successful: Session variables set karna
                $_SESSION['logged_in'] = TRUE;
                $_SESSION['user_id'] = $row[$id_col];
                $_SESSION['user_name'] = $row[$name_col];
                $_SESSION['user_type'] = $user_type;
                
                // Dashboard par redirect
                if ($user_type === 'admin') {
                    $redirect_url = "admin/dashboard.php";
                } elseif ($user_type === 'hospital') {
                    $redirect_url = "hospital/dashboard.php";
                } else { // patient
                    $redirect_url = "patient/dashboard.php";
                }
                
                // Final Redirect
                header("Location: $redirect_url");
                exit;

            } else {
                // Galat password
                $error_message = "Incorrect Login ID (Mobile/Email) or Password. Please try again.";
            }

        } else {
            // Mobile/Email database mein nahi mila
            $error_message = "This Login ID (Mobile/Email) is not registered or the user type is incorrect. Please Register.";
        }

        $stmt->close();
    } else {
        // Database preparation error
        $error_message = "Database error: Statement preparation failed. ($conn->error)";
    }
    
    // ----------------------------------------------------------------------
    // 5. Error Handling aur Final Redirect
    // ----------------------------------------------------------------------
    end_login:
    $conn->close();

    // Error message ko alert box mein dikhana
    echo "<script>alert('$error_message'); window.location.href='$redirect_url';</script>";
    exit;

} else {
    // Agar direct access ho toh wapas index page par bhej do
    header("Location: index.php");
    exit;
}
?>