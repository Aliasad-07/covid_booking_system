<?php
session_start();
include '../db_connect.php'; 

// Security Check: Sirf Hospital hi access kar sakta hai
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') {
    header("Location: ../logout.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_update'])) {
    
    $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
    $hospital_id = $_SESSION['user_id'];
    $sql = "";
    
    // Appointment Type pata karna
    // FIX 1: 'appointment_type' ko 'service_type' se replace kiya
    $check_sql = "SELECT service_type FROM appointments WHERE appointment_id = '$appointment_id' AND hospital_id = '$hospital_id'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows == 0) {
        // Redirect URL ko theek kiya, taaki update fail hone par wapas list par jaaye
        echo "<script>alert('Invalid Appointment ID or Hospital Mismatch!'); window.location.href='patient_requests.php';</script>";
        exit;
    }
    
    $row = $check_result->fetch_assoc();
    $type = $row['service_type']; // FIX 2: Variable mein bhi 'service_type' use kiya
    
    // FIX 3: Comparison value ko 'Testing' aur 'Vaccination' se replace kiya
    if ($type === 'Testing' && isset($_POST['test_result'])) {
        // COVID Test Result Update
        $test_result = $conn->real_escape_string($_POST['test_result']);
        $sql = "UPDATE appointments SET test_result = '$test_result', status = 'completed' 
                WHERE appointment_id = '$appointment_id' AND hospital_id = '$hospital_id'";
        $message = "COVID Test Result (" . ucwords($test_result) . ") successfully updated and appointment marked as completed.";
        
    } elseif ($type === 'Vaccination' && isset($_POST['vaccine_status'])) {
        // Vaccination Status Update
        $vaccine_status = $conn->real_escape_string($_POST['vaccine_status']);
        $sql = "UPDATE appointments SET vaccine_status = '$vaccine_status', status = 'completed' 
                WHERE appointment_id = '$appointment_id' AND hospital_id = '$hospital_id'";
        $message = "Vaccination Status (" . ucwords(str_replace('_', ' ', $vaccine_status)) . ") successfully updated and appointment marked as completed.";

    } else {
        echo "<script>alert('Error: Required data missing for update.'); window.location.href='patient_requests.php';</script>";
        exit;
    }

    if ($conn->query($sql) === TRUE) {
        // FIX 4: Success hone par patient request list par redirect karein
        echo "<script>alert('$message'); window.location.href='patient_requests.php';</script>";
    } else {
        echo "<script>alert('Error in updating record: " . $conn->error . "'); window.location.href='patient_requests.php';</script>";
    }

    $conn->close();

} else {
    // Agar direct access ho (POST data missing)
    header("Location: patient_requests.php");
    exit;
}
?>