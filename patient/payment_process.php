<?php
// FILE: patient/payment_process.php

// 1. 🔴 PHP Logic Start (Must be at the very top to prevent header errors)
session_start();
include '../db_connect.php'; 

// --- PHPMailer Includes ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php'; 



// ----------------------------------------------------------------------
// --- 2. PRE-OUTPUT REDIRECTION & INITIAL CHECKS ---
// ----------------------------------------------------------------------

// Check user login and booking data 
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient' || !isset($_SESSION['payment_data'])) {
    header("Location: book_appointment.php");
    exit;
}

$booking_data = $_SESSION['payment_data'];
$patient_id = $_SESSION['user_id'];
$appointment_id = $booking_data['appointment_id'];
$payment_status = "";
$message = ""; // Extra message variable

// ----------------------------------------------------
// --- 3. Handle Successful Payment (POST Request) ---
// ----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['process_payment'])) {
    
    // Naya Patient Name Capture (Jo form se aaya hai)
    // Trim and sanitize the input patient name
    $new_patient_name = isset($_POST['patient_name_hidden']) ? trim(htmlspecialchars($_POST['patient_name_hidden'])) : $booking_data['patient_name'];
    
    // IMPORTANT: Update the session data with the name entered on the payment form
    $booking_data['patient_name'] = $new_patient_name;
    $_SESSION['payment_data']['patient_name'] = $new_patient_name;

    // Values from the session data 
    $total_amount = $booking_data['amount']; 
    

    // ==================================================================
    // 🟢 NEW: DAILY TOKEN GENERATION AND RESET LOGIC 
    // ==================================================================
    $current_date = date('Y-m-d');
    $new_token_number = 1;
    $sql_token_update = "";
    $token_updated_flag = false;

    // 1. Fetch current token data
    // Assumes the 'daily_token_tracker' table (see Step 1) exists and has a row with id = 1
    $sql_fetch_token = "SELECT current_token, last_reset_date FROM daily_token_tracker WHERE id = 1";
    $result_token = $conn->query($sql_fetch_token);

    if ($result_token && $result_token->num_rows > 0) {
        $row = $result_token->fetch_assoc();
        $last_reset_date = $row['last_reset_date'];

        if ($last_reset_date != $current_date) {
            // New Day: Reset token to 1 and update date
            $new_token_number = 1;
            $sql_token_update = "UPDATE daily_token_tracker SET current_token = 1, last_reset_date = '$current_date' WHERE id = 1";
        } else {
            // Same Day: Increment token
            $new_token_number = $row['current_token'] + 1;
            $sql_token_update = "UPDATE daily_token_tracker SET current_token = $new_token_number WHERE id = 1";
        }
    } else {
        // Tracker row not found: Initialize (Assumes table exists)
        $sql_token_update = "INSERT INTO daily_token_tracker (id, current_token, last_reset_date) VALUES (1, 1, '$current_date') ON DUPLICATE KEY UPDATE current_token=1, last_reset_date='$current_date'";
    }

    // 2. Execute Token Update
    if (!empty($sql_token_update) && $conn->query($sql_token_update) === TRUE) {
        $token_updated_flag = true;
        $booking_data['token_number'] = $new_token_number;
        $_SESSION['payment_data']['token_number'] = $new_token_number;
    } else {
        error_log("Token Tracker Error: " . $conn->error);
        $booking_data['token_number'] = "ERR"; // Fallback value
        $_SESSION['payment_data']['token_number'] = "ERR"; 
    }
    // ==================================================================
    // 🔴 END NEW TOKEN LOGIC 
    // ==================================================================


    // 1. Update Appointment Status to 'Pending' (Payment received)
    // Assuming you have 'status' and 'amount' columns in the appointments table.
    $sql_update = "UPDATE appointments SET status = 'Pending', amount = '$total_amount' WHERE appointment_id = '$appointment_id' AND patient_id = '$patient_id'";
    
    if ($conn->query($sql_update) === TRUE) {
        
        // 2. Fetch Patient Email and Name (from updated session data)
        $patient_email = $booking_data['patient_email'];
        $patient_name_for_email = $booking_data['patient_name']; // Use the name from the form
        
        // 3. Send Confirmation Email
        if (!empty($patient_email)) {
             $mail = new PHPMailer(true);
             try {
                 $mail->isSMTP();
                 $mail->SMTPAuth   = true;
                 $mail->Host       = 'smtp.gmail.com';
                 // ⚠️ START: CRITICAL CONFIGURATION - APNE CREDENTIALS YAHAN DAALEIN ⚠️-
                 $sender_email = 'shayankhan559955@gmail.com'; // <--- YAHAN APNA EMAIL DAALEIN
                 $mail->Username   = $sender_email; 
                 $mail->Password   = 'qdkdkdnwqqyoddry'; // <--- YAHAN APNA APP PASSWORD DAALEIN
                 // ⚠️ END: CRITICAL CONFIGURATION ⚠️
                 $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                 $mail->Port       = 587;
                 
                 // setFrom() ko bhi $mail->Username se match kar diya hai.
                 $mail->setFrom($sender_email, 'Covid Care System'); 
                 
                 // Patient ka address add karein
                 $mail->addAddress($patient_email, $patient_name_for_email); // Note: This should be $patient_email in a real app
                 
                 // Optional: Agar aapko admin copy chahiye, to yahan add karein 
                 // $mail->addBCC('admin@yourdomain.com', 'Admin');

                 $mail->isHTML(true);
                 $mail->Subject = ' Payment Successful & Appointment Request Submitted';

                 
                 $formatted_datetime = date("F j, Y h:i A", strtotime($booking_data['date_time']));
                 $service_type = htmlspecialchars($booking_data['service']);
                 $details_row = "<p><strong>Details:</strong>" . htmlspecialchars($booking_data['details'] ?? 'N/A') . "</p>";
                 
                 // ✅ FIX for Email: Use isset for token number
                 $token_number_for_email = isset($booking_data['token_number']) ? htmlspecialchars($booking_data['token_number']) : 'N/A'; 

// Absolute path lena zaroori hai Gmail ke liye
$imagePath = realpath(__DIR__ . '/../includes/shayan.png');

if (file_exists($imagePath)) {
    $mail->AddEmbeddedImage($imagePath, 'logoimg');
} else {
    error_log("Logo image not found at: $imagePath");
}

$body = "
<div style='font-family: \"Segoe UI\", Roboto, Arial, sans-serif; max-width: 620px; margin: 0 auto; background-color: #f9fafb; padding: 40px 0;'>

    <div style='background-color: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);'>

        <div style='background: linear-gradient(135deg, #059669, #10b981); padding: 35px 30px; text-align: center;'>
            <img src='cid:logoimg' alt='Brand Logo' style='width:70px; border-radius:50%; background:#fff; padding:5px; margin-bottom:10px;'>
            <h1 style='margin: 0; font-size: 26px; color: #ffffff; letter-spacing: 0.5px;'>Payment Successful</h1>
            <p style='margin: 6px 0 0; color: #d1fae5; font-size: 15px;'>Your appointment request has been received</p>
        </div>

        <div style='padding: 35px 35px 25px 35px;'> <p style='font-size: 17px; color: #374151; text-align: center; line-height: 1.7; margin-bottom: 25px;'> Thank you for your payment. We have successfully received a total of <strong style='color: #059669;'>Rs. " . number_format($total_amount) . "</strong>. </p> <div style='border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; background-color: #ffffff;'> <div style='background-color: #f0fdf4; padding: 16px 25px; border-bottom: 1px solid #d1fae5;'> <h3 style='margin: 0; color: #047857; font-size: 18px;'>Booking Receipt Details</h3> </div> <table width='100%' cellpadding='12' cellspacing='0' style='font-size: 15px; border-collapse: collapse;'> 
                                         <tr>
                        <td style='width: 40%; font-weight: 600; color: #4b5563; border-bottom: 1px solid #f3f4f6;'>Token Number:</td>
                        <td style='color: #111827; border-bottom: 1px solid #f3f4f6;'><strong style='color:#ef4444; font-size: 16px;'>#{$token_number_for_email}</strong></td>
                    </tr>
                                         <tr> <td style='width: 40%; font-weight: 600; color: #4b5563; border-bottom: 1px solid #f3f4f6;'>Service Type:</td> <td style='color: #111827; border-bottom: 1px solid #f3f4f6;'>{$service_type}</td> </tr> {$details_row} <tr> <td style='font-weight: 600; color: #4b5563; border-bottom: 1px solid #f3f4f6;'>Hospital Name:</td> <td style='color: #111827; border-bottom: 1px solid #f3f4f6;'>" . htmlspecialchars($booking_data['hospital_name']) . "</td> </tr> <tr> <td style='font-weight: 600; color: #4b5563;'>Preferred Date & Time:</td> <td style='color: #111827;'>" . $formatted_datetime . "</td> </tr> </table> <div style='background: linear-gradient(to right, #ecfdf5, #d1fae5); text-align: center; padding: 16px; border-top: 1px solid #d1fae5;'> <p style='margin: 0; font-size: 18px; font-weight: bold; color: #047857;'> Total Paid: Rs. " . number_format($total_amount) . " </p> </div> </div> <div style='margin-top: 25px; background: #fffbea; border: 1px solid #fcd34d; border-radius: 10px; padding: 20px; text-align: center;'> <p style='margin: 0; font-size: 16px; font-weight: bold; color: #92400e;'> Current Status: <span style='color: #f59e0b;'>Pending Hospital Approval</span> </p> <p style='margin: 6px 0 0; font-size: 14px; color: #4b5563;'> This message is came from  Covid Care  </p> </div> </div> <div style='height: 1px; background-color: #e5e7eb; margin: 20px 35px;'></div> <div style='padding: 20px 30px; text-align: center; background-color: #f9fafb; color: #6b7280; font-size: 12px;'> <p style='margin: 0 0 5px;'>This is an automated receipt please keep it for your records.</p> </div> </div> <p style='text-align: center; color: #9ca3af; font-size: 11px; margin-top: 20px;'> © " . date('Y') . " Covid Care. All rights reserved. </p> </div> ";

            
            $mail->Body = $body;

                 $mail->Body = $body;
                 $mail->send();
             } catch (Exception $e) {
                 error_log("PHPMailer Error during payment confirmation: {$mail->ErrorInfo}");
                 // Email fail hone par bhi hum payment status ko success rakhenge, taaki user ko receipt dikhe.
             }
        }
        
        // 4. Set final status to display the receipt
        $payment_status = "success"; 
        
    } else {
        $payment_status = "error";
        $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: Could not update booking status. Please contact support. " . $conn->error . "</div>";
        error_log("Payment DB Update Error: " . $conn->error);
    }
}

$conn->close();

// 🟢 FIX: Create a safe variable to avoid "Undefined array key" warning
$safe_token_number = isset($booking_data['token_number']) ? $booking_data['token_number'] : 'N/A';

// QR Code Data - Use the safe token number
$qr_data = "AppointmentID: {$appointment_id}|Service: {$booking_data['service']}|Hospital: {$booking_data['hospital_name']}|Amount: {$booking_data['amount']}|Token: {$safe_token_number}";
$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_data);

// ----------------------------------------------------------------------
// --- 4. HTML OUTPUT START (Header aur Footer ke bagair) ---
// ----------------------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing | Covid Care System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
    :root {
        --bg-color: #1f2937;
        /* Dark mode background */
        --text-color: #f3f4f6;
        /* Light text */
    }

    body {
        background-color: var(--bg-color);
        color: var(--text-color);
        transition: background-color 0.3s, color 0.3s;
    }

    /* Glass Card Styles */
    .glass-form-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4);
        color: #e5e7eb;
        border-top: 5px solid #3b82f6;
    }

    .glass-input-field {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #e5e7eb;
    }

    .book-btn {
        background-color: #3b82f6;
        color: white;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
    }

    /* Receipt Styles */
    .receipt-container {
        font-family: monospace;
        background: #f8f8f8;
        color: #333;
        padding: 20px;
        border: 2px dashed #000;
        max-width: 400px;
        margin: 20px auto;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .receipt-header {
        text-align: center;
        border-bottom: 2px solid #333;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .receipt-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
    }

    .receipt-total {
        font-weight: bold;
        border-top: 2px solid #333;
        padding-top: 10px;
        margin-top: 15px;
    }

    .receipt-qr {
        text-align: center;
        margin: 20px 0;
        padding: 10px;
        border-top: 1px dotted #999;
    }

    .receipt-qr img {
        /* Centering fix */
        display: block;
        margin: 0 auto;
    }

    /* Loader Styles: Centered Card */
    #loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        padding: 30px 40px;
        text-align: center;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #e5e7eb;
    }

    .loader-spin {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3b82f6;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        animation: spin 2s linear infinite;
        margin-bottom: 20px;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Validation Error Style */
    .validation-error {
        color: #ef4444;
        /* Red color */
        font-size: 0.875rem;
        /* text-sm */
        margin-top: 0.25rem;
        /* mt-1 */
    }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <?php if (!empty($message)) echo $message; ?>

    <?php if ($payment_status !== 'success'): // Display Payment Form ?>

    <div class="container mx-auto max-w-4xl pt-8">
        <h2 class="text-3xl font-extrabold mb-6 text-white">
            <i class="fas fa-credit-card mr-3"></i> Add Credit or Debit Card
        </h2>



        <div class="glass-form-card p-8 rounded-xl shadow-xl">

            <div class="p-4 bg-blue-900/20 border border-blue-500/50 rounded-lg mb-6">
                <p class="font-semibold">Service: <?php echo htmlspecialchars($booking_data['service']); ?></p>
                <p class="font-semibold">Hospital: <?php echo htmlspecialchars($booking_data['hospital_name']); ?></p>
                <p class="text-2xl mt-2">Total Amount: <span class="text-white font-extrabold">Rs.
                        <?php echo number_format($booking_data['amount']); ?></span></p>
            </div>

            <form method="POST" class="space-y-4" id="payment_form" novalidate>

                <div>
                    <label for="patient_name_input" class="block text-sm font-medium">Patient Name (For Receipt)</label>
                    <input type="text" id="patient_name_input" required
                        title="Name must contain only alphabets and spaces, and be at least 2 characters long."
                        class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field"
                        placeholder="Enter patient name">
                    <p id="error_patient_name" class="validation-error" style="display:none;"></p>
                </div>

                <div>
                    <label for="card_name" class="block text-sm font-medium">Card Holder Name</label>
                    <input type="text" id="card_name" required
                        title="Name must contain only alphabets and spaces, and be at least 2 characters long."
                        class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field"
                        placeholder="Name on card">
                    <p id="error_card_name" class="validation-error" style="display:none;"></p>

                </div>

                <div>
                    <label for="card_number" class="block text-sm font-medium">Card Number (16 Digits)</label>
                    <input type="text" id="card_number" required pattern="^\d{16}$" maxlength="16"
                        placeholder="4000 1234 5678 9010" title="Card number must be exactly 16 digits."
                        class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                    <p id="error_card_number" class="validation-error" style="display:none;"></p>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1">
                        <label for="expiry_date" class="block text-sm font-medium">Expiry Date</label>
                        <input type="month" id="expiry_date" required min="<?php echo date('Y-m'); ?>"
                            title="Expiry date must be today or in the future."
                            class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                        <p id="error_expiry_date" class="validation-error" style="display:none;"></p>
                    </div>
                    <div class="col-span-2">
                        <label for="vcc_num" class="block text-sm font-medium">VCC/CVV (3 Digits)</label>
                        <input type="text" id="vcc_num" required pattern="^\d{3}$" maxlength="3" placeholder="123"
                            title="CVV must be exactly 3 digits."
                            class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                        <p id="error_vcc_num" class="validation-error" style="display:none;"></p>
                    </div>
                </div>

                <input type="hidden" name="process_payment" value="1">
                <input type="hidden" name="patient_name_hidden" id="patient_name_hidden" value="">

                <div class="flex justify-end pt-4 border-t border-white/20">
                    <button type="button" id="pay_button" class="py-2 px-6 font-semibold rounded-lg shadow-md book-btn">
                        <i class="fas fa-money-check-alt mr-2"></i> Pay Rs.
                        <?php echo number_format($booking_data['amount']); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="loader" style="display: none;">
        <div class="loader-card">
            <div class="loader-spin"></div>
            <p class="text-xl font-semibold">Processing Payment...</p>

        </div>
    </div>

    <script>
    /**
     * Handles client-side validation for an input field.
     * @param {string} inputElement - jQuery selector for the input field.
     * @param {string} errorElementId - ID of the element to display the error message.
     * @param {Array<Object>} validationRules - Array of rules { check: function, message: string }.
     * @returns {boolean} - True if validation passes, false otherwise.
     */
    function validateField(inputElement, errorElementId, validationRules) {
        const input = $(inputElement);
        const error = $('#' + errorElementId);
        let isValid = true;
        let errorMessage = '';

        // Clear previous error and reset border
        error.hide().text('');
        input.removeClass('border-red-500').addClass('border-white/30');

        // --- 1. Required Check ---
        if (input.prop('required') && input.val().trim() === '') {
            errorMessage = 'This field is required.';
            isValid = false;
        }

        if (isValid) {
            // --- 2. Custom Rules ---
            for (const rule of validationRules) {
                if (!rule.check(input.val().trim())) {
                    errorMessage = rule.message;
                    isValid = false;
                    break;
                }
            }
        }

        if (!isValid) {
            error.text(errorMessage).show();
            input.addClass('border-red-500'); // Add red border for error
        }

        return isValid;
    }

    /**
     * Runs validation on all payment form fields.
     * @returns {boolean} - True if all fields are valid, false otherwise.
     */
    function validateAllFields() {
        let allValid = true;

        // --- 1. Patient Name Validation (Only Alphabets/Spaces, Min 2 letters)
        const patientNameValid = validateField('#patient_name_input', 'error_patient_name', [{
                check: (val) => val.length >= 2,
                message: 'Patient Name must be at least 2 characters long.'
            },
            {
                check: (val) => /^[A-Za-z\s]+$/.test(val),
                message: 'Name must contain only alphabets and spaces.'
            }
        ]);
        if (!patientNameValid) allValid = false;

        // --- 2. Card Holder Name Validation (Only Alphabets/Spaces, Min 2 letters)
        const cardNameValid = validateField('#card_name', 'error_card_name', [{
                check: (val) => val.length >= 2,
                message: 'Card Holder Name must be at least 2 characters long.'
            },
            {
                check: (val) => /^[A-Za-z\s]+$/.test(val),
                message: 'Name must contain only alphabets and spaces.'
            }
        ]);
        if (!cardNameValid) allValid = false;

        // --- 3. Card Number Validation (Exactly 16 digits)
        const cardNumberValid = validateField('#card_number', 'error_card_number', [{
            check: (val) => /^\d{16}$/.test(val),
            message: 'Card Number must be exactly 16 digits.'
        }]);
        if (!cardNumberValid) allValid = false;

        // --- 4. CVV Validation (Exactly 3 digits)
        const cvvValid = validateField('#vcc_num', 'error_vcc_num', [{
            check: (val) => /^\d{3}$/.test(val),
            message: 'CVV must be exactly 3 digits.'
        }]);
        if (!cvvValid) allValid = false;

        // --- 5. Expiry Date Validation (Future Date)
        const expiryDateInput = $('#expiry_date');
        const expiryDateValid = validateField(expiryDateInput, 'error_expiry_date', [{
            check: (val) => {
                // Get current year and month (YYYY-MM format)
                const today = new Date();
                const yearMonthToday = today.getFullYear() + '-' + String(today.getMonth() + 1)
                    .padStart(2, '0');
                // Check if selected value is greater than or equal to today's year-month
                return val >= yearMonthToday;
            },
            message: 'Expiry date must be in the current month or a future month.'
        }]);
        if (!expiryDateValid) allValid = false;


        return allValid;
    }


    $(document).ready(function() {
        // Real-time validation for a better user experience on loss of focus
        $('#patient_name_input, #card_name, #card_number, #vcc_num, #expiry_date').on('blur', function() {
            validateAllFields();
        });

        $('#pay_button').click(function() {
            var form = document.getElementById('payment_form');
            var patientName = $('#patient_name_input').val();

            // 1. Validate all fields
            if (!validateAllFields()) {
                // If validation fails, stop the process
                return;
            }

            // If validation passes:

            // 2. Set patient name in the hidden field before submitting
            $('#patient_name_hidden').val(patientName);

            // 3. Show Loader
            $('#loader').css('display', 'flex').hide().fadeIn(300);

            // 4. Simulate processing delay (3 seconds)
            setTimeout(function() {
                // 5. Submit the form to self (POST request for successful payment logic)
                form.submit();
            }, 3000);
        });
    });
    </script>

    <?php else: // Display Success Receipt ?>

    <div class="container mx-auto max-w-4xl pt-8">
        <h2 class="text-3xl font-extrabold mb-6 text-green-400 text-center">
            <i class="fas fa-receipt mr-3"></i> Payment Successful!
        </h2>
        <p class="text-center mb-6">Your payment was successful. Here is your transaction receipt.</p>

        <div id="receipt_content" class="receipt-container mx-auto rounded-lg">
            <div class="receipt-header">
                <h4>COVID CARE SYSTEM</h4>

                <p>--------------------------------</p>
            </div>

            <div class="receipt-body">
                <div class="receipt-item"><span>Receipt
                            No:</span><span>#<?php echo $appointment_id; ?>-<?php echo time(); ?></span></div>
                <div class="receipt-item">
                    <span>Token No:</span>
                    <span style="font-weight: bold; color: #ef4444;">#<?php echo htmlspecialchars($safe_token_number); ?></span>
                </div>
                <div class="receipt-item"><span>Transaction Date:</span><span><?php echo date("Y-m-d H:i:s"); ?></span>
                </div>
                <div class="receipt-item"><span>Patient
                            Name:</span><span><?php echo htmlspecialchars($booking_data['patient_name']); ?></span></div>
                <p>--------------------------------</p>

                <div class="receipt-item">
                    <span>Service:</span><span><?php echo htmlspecialchars($booking_data['service']); ?></span>
                </div>
                <?php if($booking_data['service'] === 'Vaccination'): ?>
                <div class="receipt-item"><span>Vaccine
                            Type:</span><span><?php echo htmlspecialchars($booking_data['details'] ?? 'N/A'); ?></span>
                </div>
                <?php endif; ?>
                <div class="receipt-item">
                    <span>Hospital:</span><span><?php echo htmlspecialchars($booking_data['hospital_name']); ?></span>
                </div>
                <p>--------------------------------</p>

                <div class="receipt-total">
                    <div class="receipt-item"><span>TOTAL PAID:</span><span>Rs.
                            <?php echo number_format($booking_data['amount'], 2); ?></span></div>
                </div>
            </div>

            <div class="receipt-qr">
                <p>Scan for Booking Verification</p>
                <img src="<?php echo $qr_code_url; ?>" alt="QR Code" width="150" height="150">
            </div>

            <div style="text-align: center; font-size: 0.9em;">
                <p>**APPOINTMENT REQUEST PENDING APPROVAL**</p>
                <p>Thank you for your payment.</p>
            </div>
        </div>

        <div class="text-center mt-6 space-x-4">
            <button id="save_receipt_btn"
                class="py-2 px-6 font-semibold rounded-lg shadow-md book-btn bg-gray-600 hover:bg-gray-700">
                <i class="fas fa-download mr-2"></i> Save Receipt (PDF)
            </button>
            <button id="ok_btn" onclick="redirectToBookingPage()"
                class="py-2 px-6 font-semibold rounded-lg shadow-md book-btn">
                <i class="fas fa-check-circle mr-2"></i> OK (Go Back to Appointments)
            </button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
    function redirectToBookingPage() {
        // Final success message set karein aur redirect karein
        sessionStorage.setItem('booking_success_message',
            "Appointment request submitted successfully! Payment of Rs. <?php echo number_format($booking_data['amount']); ?> received. Please wait for the hospital's approval."
        );
        // Clear payment data from session (Zaroori)
        <?php unset($_SESSION['payment_data']); ?>
        window.location.href = 'book_appointment.php';
    }

    document.getElementById('save_receipt_btn').addEventListener('click', function() {
        const {
            jsPDF
        } = window.jspdf;
        const receiptContent = document.getElementById('receipt_content');

        html2canvas(receiptContent, {
            scale: 2, // Better resolution
            logging: true,
            useCORS: true
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'px',
                format: [canvas.width + 40, canvas.height + 40]
            });
            const imgProps = pdf.getImageProperties(imgData);
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
            pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth - 40, pdfHeight - 40);
            pdf.save("CCS_Receipt_<?php echo $appointment_id; ?>.pdf");
        });
    });
    </script>

    <?php endif; ?>

</body>

</html>