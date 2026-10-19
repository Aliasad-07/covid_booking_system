<?php
session_start();
include '../db_connect.php'; // Database connection

// Security Check: Sirf Admin hi is file ko access kar sakta hai
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../logout.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    
    $hospital_id = $conn->real_escape_string($_GET['id']);
    $action = $_GET['action'];
    $message = "";
    
    if ($action === 'approve') {
        // Hospital ko approve karna (is_approved = 1)
        $sql = "UPDATE hospitals SET is_approved = 1 WHERE hospital_id = '$hospital_id'";
        $message = "Hospital successfully approved And now they can log in.";
        
    } elseif ($action === 'reject') {
        // Hospital ko reject karna ya delete karna (filhaal delete kar rahe hain, aap chahein toh sirf status 'rejected' bhi rakh sakte hain)
        // Note: Delete karne se data permanently chala jaega.
        $sql = "DELETE FROM hospitals WHERE hospital_id = '$hospital_id'";
        $message = "Hospital request successfully rejected and record has been deleted successfully.";
        
    } else {
        $message = "Invalid action specified.";
    }

    if (isset($sql)) {
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('$message'); window.location.href='hospital_approval.php';</script>";
        } else {
            echo "<script>alert('Error in updating record: " . $conn->error . "'); window.location.href='hospital_approval.php';</script>";
        }
    }
    
    $conn->close();
    
} else {
    // Agar direct access ya incomplete parameters ho toh wapas bhej do
    header("Location: hospital_approval.php");
    exit;
}
?>