<?php
// NOTE: session_start() must be the very first thing in your PHP document.
session_start();
// Include db_connect first since header.php might depend on it implicitly.
include '../db_connect.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'hospital') {
    header("Location: ../logout.php");
    exit;
}

$hospital_id = $_SESSION['user_id'];
$is_single_view = false;
$appointments = []; // Array to hold multiple or single appointment

if (isset($_GET['appointment_id']) && !empty($_GET['appointment_id'])) {
    // 1. Single Appointment View (Specific ID)
    $is_single_view = true;
    $appointment_id = $conn->real_escape_string($_GET['appointment_id']);

    $sql = "SELECT 
                a.*, 
                u.name AS patient_name
            FROM appointments a
            JOIN users u ON a.patient_id = u.user_id
            WHERE a.appointment_id = '$appointment_id' 
            AND a.hospital_id = '$hospital_id'
            AND a.status IN ('pending', 'approved')"; // Sirf pending/approved ko update kar sakte hain

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $appointments[] = $result->fetch_assoc();
    }
} else {
    // 2. List View (All eligible appointments)
    $sql = "SELECT 
                a.*, 
                u.name AS patient_name
            FROM appointments a
            JOIN users u ON a.patient_id = u.user_id
            WHERE a.hospital_id = '$hospital_id'
            AND a.status IN ('pending', 'approved')
            ORDER BY a.appointment_date ASC";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
    }
}

// Custom CSS for Glass Theme
echo '
<style>
    /* 1. Glass Card for Table Container (DARK MODE) */
    .glass-table-container {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: rgba(255, 255, 255, 0.08); /* Translucent White */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 1.1. Light Mode Container Override */
    .light-mode .glass-table-container {
        background: rgba(0, 0, 0, 0.05); /* Light translucent */
        border: 1px solid rgba(0, 0, 0, 0.1); 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.15); 
        color: var(--text-color); /* General text color for info box/table */
    }

    /* 2. Table Header (Slightly Darker Glass) (DARK MODE) */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings (remains visible) */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 2.1. Light Mode Header Override */
    .light-mode .glass-table-header {
        background: rgba(0, 0, 0, 0.1); 
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    /* 3. Table Row (Subtle Hover) (DARK MODE) */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row td {
        color: #e5e7eb; /* Light gray text */
    }
    /* Fixing specific light text in row */
    .glass-table-row td .text-white {
        color: #e5e7eb !important;
    }


    /* 3.1. Light Mode Row Override */
    .light-mode .glass-table-row {
        border-color: rgba(0, 0, 0, 0.05);
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }
    .light-mode .glass-table-row td {
        color: var(--text-color); /* Dynamic dark text */
    }
    /* Fixing specific light text in row for Light Mode */
    .light-mode .glass-table-row td .text-white {
        color: var(--text-color) !important;
    }
    
    /* 4. Update Button (No change needed, colors are already high contrast) */
    .update-btn {
        background-color: #6366f1; /* Indigo */
        color: white;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(99, 102, 241, 0.5);
    }
    .update-btn:hover {
        background-color: #4f46e5;
        transform: translateY(-1px);
    }

    /* 5. Modal Styling (The Glass Card inside the overlay) (DARK MODE) */
    .glass-modal-content {
        backdrop-filter: blur(15px) saturate(180%);
        -webkit-backdrop-filter: blur(15px) saturate(180%);
        background: rgba(4, 120, 87, 0.1); /* Dark Green Translucent */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.2); 
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
    }
    .glass-modal-content h3, .glass-modal-content p, .glass-modal-content label {
        color: #e5e7eb; /* Light text */
    }
    .glass-modal-content select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #e5e7eb;
    }
    
    /* 5.1. Light Mode Modal Override */
    .light-mode .glass-modal-content {
        background: rgba(0, 0, 0, 0.08); /* Lighter translucent base */
        border: 1px solid rgba(0, 0, 0, 0.2);
    }
    .light-mode .glass-modal-content h3, .light-mode .glass-modal-content p, .light-mode .glass-modal-content label {
        color: var(--text-color); /* Dynamic dark text */
    }
    .light-mode .glass-modal-content select {
        background: #ffffff; /* Solid white background for visibility */
        border: 1px solid #ccc;
        color: #1f2937; /* Dark text */
    }
</style>
';
?>

<?php include '../includes/header.php'; ?>

<div class="container mx-auto">
    <h2 class="text-3xl font-extrabold mb-6">
        <i class="fas fa-microscope mr-3 text-teal-400"></i>
        <?php echo $is_single_view ? 'Update Single Appointment Status' : 'Update Results & Vaccination Status'; ?>
    </h2>

    <?php if (isset($message)) echo $message; ?>

    <?php if (count($appointments) > 0): // Check if any appointment data exists 
    ?>
        <div class="p-4 mb-6 glass-table-container text-yellow-300" style="border-left: 5px solid #f59e0b;">
            <i class="fas fa-info-circle mr-2"></i> After updating, the appointment status will automatically be set to **'Completed'**.
        </div>

        <div class="glass-table-container overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10">
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Patient Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Current Status</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    <?php foreach ($appointments as $row): // Loop through all appointments 
                    ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white"><?php echo htmlspecialchars($row['patient_name']); ?></td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold capitalize 
                                <?php
                                // These colors (blue-400, green-400) are fine as accents in both modes
                                echo ($row['service_type'] == 'Testing' ? 'text-blue-400' : 'text-green-400');
                                ?>">
                                <?php echo htmlspecialchars($row['service_type']); ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php echo date("d-M-Y", strtotime($row['appointment_date'])); ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?php
                                if ($row['service_type'] === 'Testing') {
                                    // Colors (red-400, teal-400) are fine as accents in both modes
                                    echo "Result: <span class='font-bold text-red-400'>" . strtoupper(htmlspecialchars($row['test_result'] ?: 'Pending')) . "</span>";
                                } else {
                                    echo "Status: <span class='font-bold text-teal-400'>" . ucwords(str_replace('_', ' ', htmlspecialchars($row['vaccine_type'] ?: 'Pending'))) . "</span>";
                                }
                                ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <button onclick="openUpdateModal(<?php echo $row['appointment_id']; ?>, '<?php echo htmlspecialchars($row['service_type']); ?>', '<?php echo htmlspecialchars($row['patient_name']); ?>')"
                                    class="py-2 px-4 rounded-lg shadow-md update-btn">
                                    <i class="fas fa-edit mr-1"></i> Update
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-6 rounded-xl glass-table-container text-green-300" style="border-left: 5px solid #10b981;">
            <p class="font-bold text-cc-green mb-1">No Appointments Required Update</p>
            <p>There are no pending or approved appointments that require results or status updates.</p>
        </div>
    <?php endif; ?>

    <?php $conn->close(); ?>
</div>

<?php /* The MODAL HTML and JAVASCRIPT remain here */ ?>
<script>
    // Ye function modal open karega aur form ko dynamic data se populate karega
    function openUpdateModal(id, type, name) {
        document.getElementById('modal-appointment-id').value = id;
        document.getElementById('modal-patient-name').innerText = name;
        document.getElementById('modal-appointment-type').innerText = type.toUpperCase();

        const testFields = document.getElementById('test-fields');
        const vaccinationFields = document.getElementById('vaccination-fields');

        // Form fields ko hide/show karna appointment type ke hisaab se
        if (type === 'Testing') {
            testFields.classList.remove('hidden');
            vaccinationFields.classList.add('hidden');
            // Name attribute ko dynamically set karna zaroori hai
            document.querySelector('#test-fields select').setAttribute('name', 'test_result');
            document.querySelector('#vaccination-fields select').removeAttribute('name');
        } else { // Vaccination
            testFields.classList.add('hidden');
            vaccinationFields.classList.remove('hidden');
            // Name attribute ko dynamically set karna zaroori hai
            document.querySelector('#vaccination-fields select').setAttribute('name', 'vaccine_status');
            document.querySelector('#test-fields select').removeAttribute('name');
        }

        document.getElementById('update-modal').classList.remove('hidden');
    }

    function closeUpdateModal() {
        document.getElementById('update-modal').classList.add('hidden');
    }
</script>

<div id="update-modal" class="fixed inset-0 bg-gray-900 bg-opacity-70 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 glass-modal-content">
        <div class="flex justify-between items-center pb-3 border-b border-white/20">
            <h3 style="color: cyan;" class="text-xl font-bold">
                Update <span id="modal-appointment-type" class="text-teal-400"></span> Status
            </h3>
            <button onclick="closeUpdateModal()" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="mt-4">
            <p style="color: cyan;" class="mb-4 text-sm">Patient: <span id="modal-patient-name" class="font-semibold text-indigo-400"></span></p>
            <form action="process_update_results.php" method="POST" class="space-y-4">

                <input type="hidden" name="appointment_id" id="modal-appointment-id">

                <div id="test-fields">
                    <label for="test_result" style="color: cyan;" class="block text-sm font-medium">COVID-19 Test Result</label>
                    <select id="test_result" class="mt-1 block w-full py-2 px-3 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500 sm:text-sm">
                        <option style="color: black;" value="negative">Negative</option>
                        <option style="color: black;" value="positive">Positive</option>
                    </select>
                </div>

                <div id="vaccination-fields" class="hidden">
                    <label for="vaccine_status" class="block text-sm font-medium">Vaccination Status</label>
                    <select id="vaccine_status" class="mt-1 block w-full py-2 px-3 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500 sm:text-sm">
                        <option value="dose_1_done">Dose 1 Done</option>
                        <option value="dose_2_done">Dose 2 Done</option>
                    </select>
                </div>

                <div class="flex justify-end pt-4 border-t border-white/20">
                    <button type="submit" name="submit_update" class="py-2 px-4 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300">
                        <i class="fas fa-save mr-1"></i> Save and Complete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>