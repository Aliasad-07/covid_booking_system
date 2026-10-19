<?php
// FILE: patient/book_appointment.php

// 1. 🔴 PRE-HEADER: Session, Timezone, DB Connection includes
session_start();

// PHP time zone set karein
date_default_timezone_set('Asia/Karachi');

// Database connection include karein
include '../db_connect.php';

// Check user login and type
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header("Location: ../logout.php");
    exit;
}

$patient_id = $_SESSION['user_id'];
$message = "";

// ======================================================================
// 🟢 FIX 1: Retrieve Patient Email and Name securely from DB if not in session
// ======================================================================
// Ab default value ko 'patient@example.com' ki jagah khali string ('') rakha gaya hai
$patient_name = $_SESSION['name'] ?? 'Guest Patient';
$patient_email = $_SESSION['email'] ?? ''; 

if (empty($patient_email) && !empty($patient_id)) {
    // Agar session mein email nahi hai, to database se fetch karein
    $sql_fetch_patient_email = "SELECT email, name FROM users WHERE user_id = '$patient_id' AND user_type = 'patient'";
    $result_patient = $conn->query($sql_fetch_patient_email);
    
    // ⚠️ DEBUGGING ADDED HERE
    if ($result_patient === FALSE) {
        // Agar SQL query hi fail ho jaye (e.g., column ya table name galat ho)
        $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> **Database Query Failed:** Please check your 'users' table structure. MySQL Error: " . $conn->error . "</div>";
        $patient_email = '';
    } elseif ($result_patient->num_rows > 0) {
        $patient_data_db = $result_patient->fetch_assoc();
        $patient_email = $patient_data_db['email'];
        $patient_name = $patient_data_db['name'];
        
        // Agar session mein data nahi tha, to ab session mein bhi save kar dein
        $_SESSION['email'] = $patient_email;
        $_SESSION['name'] = $patient_name;
    } else {
        // Agar 0 rows return hon (User ID ya user_type ka record na mile)
        $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> **Patient data not found in DB.** User ID: **" . $patient_id . "** does not match a 'patient' entry in the 'users' table. Please check your DB data.</div>";
        $patient_email = ''; // Email ko khali rakhein taaki mail send na ho
    }
}
// ======================================================================


// 2. 🔴 REDIRECTION LOGIC: Handle Appointment Booking (POST Request)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    
    // 2.1. Form Data Validation and Sanitization
    $hospital_id = $conn->real_escape_string($_POST['hospital_id']);
    $service_type = $conn->real_escape_string($_POST['service_type']);
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']); // Time is collected for check, but not saved in a separate column
    
    $vaccine_type = $service_type === 'Vaccination' ? $conn->real_escape_string($_POST['vaccine_type']) : NULL;
    $selected_testing_price = $service_type === 'Testing' ? $conn->real_escape_string($_POST['selected_testing_price']) : 0;
    
    $amount = 0; // Final amount for the appointment
    
    // Time conflict check ke liye date aur time ko combine karein. (Not used for saving, just for check logic)
    $appointment_datetime_for_check = $appointment_date . ' ' . $appointment_time;

    // Basic required field check
    if (empty($hospital_id) || empty($service_type) || empty($appointment_date) || empty($appointment_time)) {
        $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Please fill all required fields correctly.</div>";
    } else {
        // 2.2. Determine Amount and Fetch Hospital Details
        $sql_details = "SELECT hospital_name, email FROM hospitals WHERE hospital_id = '$hospital_id'";
        $result_details = $conn->query($sql_details);
        
        if ($result_details === FALSE || $result_details->num_rows == 0) {
            $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Invalid Hospital selected or database error: " . $conn->error . "</div>";
        } else {
            $hospital_data = $result_details->fetch_assoc();
            $hospital_name = $hospital_data['hospital_name'];
            $hospital_email = $hospital_data['email'];

            if ($service_type === 'Vaccination') {
                // Fetch price for the selected vaccine securely from DB
                $sql_price = "
                    SELECT hvs.price_per_dose 
                    FROM hospital_vaccine_stock hvs
                    JOIN vaccines v ON hvs.vaccine_id = v.vaccine_id
                    WHERE hvs.hospital_id = '$hospital_id' AND v.name = '$vaccine_type'";
                
                $result_price = $conn->query($sql_price);
                if ($result_price === FALSE || $result_price->num_rows == 0) {
                    $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Vaccine price not found, out of stock, or database error: " . $conn->error . "</div>";
                    goto end_post_logic; 
                } else {
                    $amount = $result_price->fetch_assoc()['price_per_dose'];
                }
                
            } elseif ($service_type === 'Testing') {
                // Testing fee comes from the submitted hidden field
                $amount = $selected_testing_price;
            }
            
            // 2.3. Time conflict check: Same hospital, same day
            // Temporary Conflict Check (Only checks the date, which is inefficient for time slots)
            $sql_conflict = "SELECT appointment_id FROM appointments 
                             WHERE hospital_id = '$hospital_id' 
                             AND appointment_date = '$appointment_date' 
                             AND status != 'Cancelled'";
            
            $result_conflict = $conn->query($sql_conflict);
            
            if ($result_conflict === FALSE) {
                 $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Conflict check database error: " . $conn->error . "</div>";
            } elseif ($result_conflict->num_rows > 50) { // Example: 50 max appointments per day/hospital
                 $message = "<div class='glass-warning-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-exclamation-triangle mr-2'></i> This hospital is fully booked on this day. Please choose another date.</div>";
            } else {
            
                // 2.4. Insert Appointment as 'Pending' (Payment Status)
                $vaccine_or_service_details = $service_type === 'Vaccination' ? $vaccine_type : 'COVID Testing';
                $status = 'Pending'; // Pending payment
                
                // 🔴 FIX: 'appointment_datetime' ko 'appointment_date' se replace kiya gaya.
                $sql_insert = "INSERT INTO appointments (patient_id, hospital_id, service_type, service_details, appointment_date, amount, status)
                               VALUES ('$patient_id', '$hospital_id', '$service_type', '$vaccine_or_service_details', '$appointment_date', '$amount', '$status')";

                if ($conn->query($sql_insert)) {
                    $appointment_id = $conn->insert_id;
                    
                    // 2.5. Send to Payment Simulation/Confirmation Page
                    
                    // Session mein time bhi pass karein taaki user ko confirmation mein time dikhe
                    $_SESSION['payment_data'] = [
                        'appointment_id' => $appointment_id,
                        'amount' => $amount,
                        'service' => $service_type,
                        'details' => $vaccine_or_service_details,
                        'date_time' => $appointment_date . ' ' . $appointment_time, // Full date time for display
                        'hospital_name' => $hospital_name,
                        // ✅ FIX: Theek kiya gaya $patient_email yahan session data mein daala ja raha hai.
                        'patient_email' => $patient_email,
                        'patient_name' => $patient_name
                    ];
                    
                    // Redirect to payment processing page
                    header("Location: payment_process.php"); 
                    exit;
                    
                } else {
                    $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Database Error: Could not book appointment. " . $conn->error . "</div>";
                }
            }
        }
    }
    
    end_post_logic:
    // Label for the 'goto' statement
}


// ---------------------------------------------------------------------
// 3. 🔴 HTML OUTPUT START
// ---------------------------------------------------------------------
include '../includes/header.php';


// 4. Hospital Data Fetching Logic 
$sql_hospitals = "
    SELECT 
        h.hospital_id, 
        h.hospital_name,
        h.address,
        h.testing_price,
        hvs.stock_quantity,
        hvs.price_per_dose,
        v.name AS vaccine_name
    FROM hospitals h
    LEFT JOIN hospital_vaccine_stock hvs ON h.hospital_id = hvs.hospital_id
    LEFT JOIN vaccines v ON hvs.vaccine_id = v.vaccine_id
    WHERE h.is_approved = 1
    ORDER BY h.hospital_name
";

$result_hospitals = $conn->query($sql_hospitals);
$available_hospitals = [];

if ($result_hospitals !== FALSE && $result_hospitals->num_rows > 0) {
    while ($row = $result_hospitals->fetch_assoc()) {
        $hospital_id = $row['hospital_id'];

        if (!isset($available_hospitals[$hospital_id])) {
            $available_hospitals[$hospital_id] = [
                'name' => $row['hospital_name'],
                'address' => $row['address'],
                'testing_price' => $row['testing_price'],
                'has_testing' => true,
                'vaccines' => []
            ];
        }

        // Vaccine stock (sirf agar stock > 0 ho)
        if (!is_null($row['stock_quantity']) && $row['stock_quantity'] > 0 && $row['vaccine_name']) {
            $available_hospitals[$hospital_id]['vaccines'][] = [
                'name' => $row['vaccine_name'],
                'price' => $row['price_per_dose'],
                'stock' => $row['stock_quantity']
            ];
        }
    }
} else if ($result_hospitals === FALSE) {
    $message = "<div class='glass-error-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-times-circle mr-2'></i> Error fetching hospital data: " . $conn->error . "</div>";
}

// Custom CSS (same as before)
echo '
<style>
    /* ... CSS remains the same ... */
    .glass-form-card {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08); 
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
        color: #e5e7eb; 
        border-top: 5px solid #3b82f6; 
    }
    .glass-form-card label {
        color: #d1d5db; 
    }
    .light-mode .glass-form-card {
        background: rgba(0, 0, 0, 0.05); 
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15); 
        color: var(--text-color); 
    }
    .light-mode .glass-form-card label {
        color: var(--text-color); 
    }
    .glass-input-field {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #e5e7eb;
        transition: all 0.2s;
    }
    .glass-input-field:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #3b82f6; 
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }
    .glass-input-field option, .glass-input-field optgroup {
        background-color: #1f2937; 
        color: #e5e7eb;
    }
    .light-mode .glass-input-field {
        background: #ffffff; 
        border: 1px solid #ccc; 
        color: #1f2937; 
    }
    .book-btn {
        background-color: #3b82f6; 
        color: white;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
    }
    .glass-error-message {
        backdrop-filter: blur(5px);
        background: rgba(239, 68, 68, 0.2); 
        border-left: 5px solid #ef4444;
        color: #fca5a5; 
    }
    .glass-warning-message {
        backdrop-filter: blur(5px);
        background: rgba(251, 191, 36, 0.2); 
        border-left: 5px solid #f59e0b;
        color: #fcd34d; 
    }
    .light-mode .glass-error-message {
        background: rgba(239, 68, 68, 0.1); 
        color: #dc2626; 
    }
    /* ... other CSS ... */
</style>
';
?>

<div class="container mx-auto max-w-4xl">
    <h2 class="text-3xl font-extrabold mb-6">
        <i class="fas fa-calendar-plus mr-3 text-blue-400"></i> Book New Appointment
    </h2>

    <?php echo $message; ?>
    <div class="glass-form-card p-8 rounded-xl shadow-xl">

        <form action="book_appointment.php" method="POST" class="space-y-6">

            <div>
                <label for="service_type" class="block text-sm font-medium">Service Type</label>
                <select name="service_type" id="service_type" required
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                    <option value="">-- Select Service --</option>
                    <option value="Vaccination">Vaccination</option>
                    <option value="Testing">COVID Testing</option>
                </select>
            </div>

            <div id="vaccination_fields" class="space-y-6 hidden">
                <label for="hospital_id_vaccine" class="block text-sm font-medium">Select Hospital & Vaccine</label>
                <select id="hospital_id_vaccine"
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                    <option value="">-- Select Hospital & Vaccine --</option>

                    <?php if (!empty($available_hospitals)): ?>
                        <?php
                        $hospitals_with_vaccine = array_filter($available_hospitals, function ($h) {
                            return !empty($h['vaccines']);
                        });
                        ?>
                        <?php foreach ($hospitals_with_vaccine as $id => $hospital): ?>
                            <optgroup label="<?php echo htmlspecialchars($hospital['name'] . ' - ' . $hospital['address']); ?>">
                                <?php foreach ($hospital['vaccines'] as $v): ?>
                                    <option value="<?php echo $id . '|' . $v['name'] . '|' . $v['price']; ?>"> 
                                        <?php echo htmlspecialchars($v['name']); ?> (Price: Rs. <?php echo number_format($v['price']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>No approved hospitals with vaccine stock found.</option>
                    <?php endif; ?>
                </select>
                <p class="mt-2 text-xs text-gray-400">Select a specific vaccine and the hospital providing it. Payment is required.</p>
                <input type="hidden" name="vaccine_type" id="vaccine_type_hidden">
            </div>

            <div id="testing_fields" class="space-y-6 hidden">
                <label for="hospital_id_testing" class="block text-sm font-medium">Select Hospital for Testing</label>

                <select id="hospital_id_testing"
                    class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                    <option value="">-- Select Hospital --</option>
                    <?php
                    if (!empty($available_hospitals)) {
                        foreach ($available_hospitals as $id => $hospital) {
                            $price_text = ' (Fee: Rs. ' . number_format($hospital['testing_price']) . ')';
                            echo '<option value="' . $id . '" data-price="' . htmlspecialchars($hospital['testing_price']) . '">';
                            echo htmlspecialchars($hospital['name'] . ' - ' . $hospital['address']) . $price_text;
                            echo '</option>';
                        }
                    } else {
                        echo '<option value="" disabled>No approved hospitals available for testing.</option>';
                    }
                    ?>
                </select>
                <div id="testing_price_display" class="mt-2 p-3 bg-yellow-900/20 border border-yellow-500/50 rounded-lg text-yellow-300 hidden">
                    <i class="fas fa-dollar-sign mr-1"></i> **Testing Fee:** <span id="current_testing_price">N/A</span>
                </div>
                    <input type="hidden" name="selected_testing_price" id="selected_testing_price_hidden">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="appointment_date" class="block text-sm font-medium">Preferred Appointment Date</label>
                    <input type="date" name="appointment_date" id="appointment_date" required
                        min="<?php echo date('Y-m-d'); ?>"
                        class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                </div>

                <div>
                    <label for="appointment_time" class="block text-sm font-medium">Appointment Time (7:00 AM - 5:00 PM)</label>
                    <input type="time" name="appointment_time" id="appointment_time" required
                        min="07:00" max="17:00"
                        step="1800"
                        class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-blue-500 glass-input-field">
                    <p class="mt-1 text-xs text-gray-400">Only bookable between 7:00 AM and 5:00 PM.</p>
                </div>

            </div>
            
            <input type="hidden" name="hospital_id" id="final_hospital_id" value="">


            <div class="flex justify-end pt-4 border-t border-white/20">
                <button type="submit" name="book_appointment"
                    class="py-2 px-6 font-semibold rounded-lg shadow-md book-btn">
                    <i class="fas fa-calendar-check mr-2"></i> Confirm Booking (Go to Payment)
                </button>
            </div>
        </form>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        if (typeof jQuery == 'undefined') {
            console.error("jQuery is not loaded. Please ensure it's included before this script.");
        }

        var $serviceTypeSelect = $('#service_type');
        var $vaccinationFields = $('#vaccination_fields');
        var $testingFields = $('#testing_fields');
        var $vaccineSelect = $('#hospital_id_vaccine');
        var $testingSelect = $('#hospital_id_testing');
        var $vaccineTypeHidden = $('#vaccine_type_hidden');
        var $selectedTestingPriceHidden = $('#selected_testing_price_hidden');
        var $finalHospitalIdHidden = $('#final_hospital_id');
        var $testingPriceDisplay = $('#testing_price_display');
        var $currentTestingPrice = $('#current_testing_price');
        
        // Function to handle service type change
        $serviceTypeSelect.change(function() {
            var service = $(this).val();

            // 1. Reset/Hide All Fields
            $vaccinationFields.slideUp(200);
            $testingFields.slideUp(200);
            $testingPriceDisplay.slideUp(100);

            // Reset required state and submission values
            $vaccineSelect.prop('required', false).val('');
            $testingSelect.prop('required', false).val('');
            $vaccineTypeHidden.prop('required', false).val('');
            $selectedTestingPriceHidden.val('');
            $finalHospitalIdHidden.val('');
            

            // 2. Configure based on selection
            if (service === 'Vaccination') {
                $vaccinationFields.slideDown(200);
                $vaccineSelect.prop('required', true);
                $vaccineTypeHidden.prop('required', true); 


            } else if (service === 'Testing') {
                $testingFields.slideDown(200);
                $testingSelect.prop('required', true);
                $selectedTestingPriceHidden.prop('required', true);
            }

            // Re-trigger the selected dropdown to set hidden values if needed
            if (service === 'Vaccination') {
                $vaccineSelect.trigger('change');
            } else if (service === 'Testing') {
                $testingSelect.trigger('change');
            }
        });

        // 3. Handle Vaccine selection (populates hidden hospital_id and vaccine_type)
        $vaccineSelect.change(function() {
            var selectedValue = $(this).val();

            if ($serviceTypeSelect.val() === 'Vaccination') {
                if (selectedValue && selectedValue.indexOf('|') > -1) {
                    var parts = selectedValue.split('|');
                    var hospitalId = parts[0];
                    var vaccineType = parts[1];

                    $finalHospitalIdHidden.val(hospitalId); // Set main submission field
                    $vaccineTypeHidden.val(vaccineType).prop('required', true);

                } else {
                    $finalHospitalIdHidden.val('');
                    $vaccineTypeHidden.val('').prop('required', false);
                }
            }
        });

        // 4. Handle Testing selection (ensures hidden hospital_id and price are updated)
        $testingSelect.change(function() {
            if ($serviceTypeSelect.val() === 'Testing') {
                var hospitalId = $(this).val();
                $finalHospitalIdHidden.val(hospitalId); // Set main submission field
                
                if (hospitalId) {
                    var price = $(this).find('option:selected').data('price');
                    
                    if (price !== undefined) {
                        // Display price
                        $currentTestingPrice.text('Rs. ' + parseFloat(price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                        $testingPriceDisplay.slideDown(200);
                        // Set the hidden price field for submission
                        $selectedTestingPriceHidden.val(price).prop('required', true); 
                    } else {
                        $currentTestingPrice.text('Price Not Set (Contact Hospital)');
                        $testingPriceDisplay.slideDown(200);
                        $selectedTestingPriceHidden.val(0).prop('required', false); 
                    }
                } else {
                    $testingPriceDisplay.slideUp(100);
                    $selectedTestingPriceHidden.val('').prop('required', false);
                }
            }
        });

        // Run the change function once on page load to set initial state
        $serviceTypeSelect.trigger('change');
        
        // Check for success message from payment page (using session storage)
        var successMessage = sessionStorage.getItem('booking_success_message');
        if (successMessage) {
            var messageHtml = "<div class='glass-success-message p-4 mb-4 text-sm rounded-lg' role='alert'><i class='fas fa-check-circle mr-2'></i> " + successMessage + "</div>";
            
            // Inject message just after the main heading
            $('.container h2').after(messageHtml);
            
            sessionStorage.removeItem('booking_success_message'); // Message display hone ke baad remove karein
        }
    });
</script>


<?php 
// Close DB connection
$conn->close(); 
include '../includes/footer.php'; 
?>