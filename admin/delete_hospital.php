<?php
session_start();
include '../db_connect.php'; 

// Security Check: Sirf Admin hi access kar sakta hai
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { 
    header("Location: ../logout.php"); 
    exit; 
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_hospitals.php");
    exit;
}

$hospital_id = $conn->real_escape_string($_GET['id']);

// --- Start Transaction (Zaroori hai takay agar beech mein koi query fail ho toh sabhi changes cancel ho jayein) ---
$conn->begin_transaction();
$success = false;

try {
    // 1. Uss hospital se jude saare Appointments ko delete karna
    $sql_delete_appointments = "DELETE FROM appointments WHERE hospital_id = '$hospital_id'";
    if (!$conn->query($sql_delete_appointments)) {
        throw new Exception("Error deleting appointments: " . $conn->error);
    }
    
    // 2. Hospital ko users table se delete karna (Assuming hospital details are also in users table)
    $sql_delete_user = "DELETE FROM users WHERE user_id = '$hospital_id' AND user_type = 'hospital'";
    if (!$conn->query($sql_delete_user)) {
        throw new Exception("Error deleting hospital user: " . $conn->error);
    }
    
    // 3. Hospital ko hospitals table se delete karna
    $sql_delete_hospital = "DELETE FROM hospitals WHERE hospital_id = '$hospital_id'";
    if (!$conn->query($sql_delete_hospital)) {
        throw new Exception("Error deleting hospital: " . $conn->error);
    }

    // Agar saari queries successful ho gayi, toh commit karein
    $conn->commit();
    $success = true;

} catch (Exception $e) {
    // Agar koi galti ho gayi, toh sabhi changes ko rollback karein
    $conn->rollback();
    // Optional: Log the error: echo $e->getMessage();
    $success = false;
}

$conn->close();

// Redirect back to manage_hospitals.php with status
if ($success) {
    header("Location: manage_hospitals.php?status=success");
} else {
    header("Location: manage_hospitals.php?status=error");
}
exit;
?>