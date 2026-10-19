<?php
session_start();
include '../db_connect.php'; 

// Security Check: Sirf Hospital hi access kar sakta hai
if ($_SESSION['user_type'] !== 'hospital') { 
    header("Location: ../logout.php"); 
    exit; 
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    
    $appointment_id = $conn->real_escape_string($_GET['id']);
    $action = $conn->real_escape_string($_GET['action']);
    $hospital_id = $_SESSION['user_id'];
    
    $redirect_url = 'patient_requests.php'; // Default redirect URL
    
    if ($action === 'approve') {
        $new_status = 'approved';
        
        // FIX: File name ko 'update_results.php' (plural) mein badal diya gaya hai
        $redirect_url = "update_results.php?appointment_id=" . $appointment_id;
        
    } elseif ($action === 'reject') {
        $new_status = 'rejected';
    } else {
        // Invalid action
        header("Location: patient_requests.php");
        exit;
    }

    // Database query chalaana
    $sql = "UPDATE appointments SET status = '$new_status' WHERE appointment_id = '$appointment_id' AND hospital_id = '$hospital_id'";
    
    if ($conn->query($sql) === TRUE) {
        // SUCCESS: Ab sahi page par redirect karo
        header("Location: " . $redirect_url);
        exit;
    } else {
        // ERROR: Agar query mein koi galti ho
        echo "Error processing request: " . $conn->error;
        // Agar query fail ho, toh yahan exit karna zaroori hai
        exit;
    }
    
    $conn->close();
} else {
    // Agar direct access ho (id aur action missing)
    header("Location: patient_requests.php");
    exit;
}
?>