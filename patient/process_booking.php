<?php
session_start();
include '../db_connect.php'; 

// Security Check: Sirf Patient hi booking kar sakta hai
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header("Location: ../logout.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Data sanitize aur retrieve karna
    $patient_id = $_SESSION['user_id'];
    
    // Naye fields aur purane fields ko retrieve karna
    $hospital_id = $conn->real_escape_string($_POST['hospital_id']);
    $service_type = $conn->real_escape_string($_POST['service_type']); // 'Vaccination' or 'Testing'
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    
    // Optional field: sirf tab aayega jab service_type = Vaccination ho
    $vaccine_type = isset($_POST['vaccine_type']) ? $conn->real_escape_string($_POST['vaccine_type']) : NULL;
    
    // NOTE: time_slot ko aapne pichle code se remove kar diya tha. Agar woh zaroori hai, toh yahan add karein.
    // Filhal, main ise hata raha hoon jaisa ki aapke pichle code mein tha.
    
    // Vaccine type ko SQL query ke liye NULL ya string value mein badalna
    $vaccine_type_safe = is_null($vaccine_type) ? "NULL" : "'$vaccine_type'";

    // Appointment table mein data insert karna
    $sql = "INSERT INTO appointments (patient_id, hospital_id, service_type, vaccine_type, appointment_date, status) 
            VALUES ('$patient_id', '$hospital_id', '$service_type', $vaccine_type_safe, '$appointment_date', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        // Success message
        echo "<script>alert('Aapki appointment request successfully bheji gayi hai. Hospital approval ke liye intezaar karein.'); window.location.href='my_appointments.php';</script>";

    } else {
        // Error message
        echo "<script>alert('Appointment booking mein galti hui: " . $conn->error . "'); window.location.href='book_appointment.php';</script>";
    }

    $conn->close();

} else {
    // Agar direct access ho toh wapas booking page par bhej do
    header("Location: book_appointment.php");
    exit;
}
?>