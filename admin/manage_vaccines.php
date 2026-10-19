<?php
// NOTE: session_start() ko top par hi hona chahiye, jaisa ki aapke includes/header.php mein hoga.

include '../db_connect.php';

// --- STEP 1: Authorization Check (MUST be done first) ---
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../logout.php");
    exit;
}

$message = "";

// --- STEP 2: PROCESS DELETE/POST REQUESTS HERE (BEFORE INCLUDING header.php) ---

// 2. DELETE Vaccine Process
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    // NOTE: Prepared statements are highly recommended here for security.
    $vaccine_id = $conn->real_escape_string($_GET['id']);

    // --- FIX 1: Delete all dependent records from the child table first ---
    $sql_delete_stock = "DELETE FROM hospital_vaccine_stock WHERE vaccine_id = '$vaccine_id'";

    if ($conn->query($sql_delete_stock) === TRUE) {
        // --- FIX 2: Now delete the parent record ---
        $sql_delete_vaccine = "DELETE FROM vaccines WHERE vaccine_id = '$vaccine_id'";

        if ($conn->query($sql_delete_vaccine) === TRUE) {
            $message = "Vaccine and its related stock successfully deleted!";
        } else {
            $message = "Error deleting vaccine: " . $conn->error;
        }
    } else {
        $message = "Error deleting related stock: " . $conn->error;
    }

    // Redirect to clear GET parameters
    header("Location: manage_vaccines.php?msg=" . urlencode($message));
    exit;
}

// 1. ADD / EDIT Vaccine Process
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['vaccine_name'])) {
    // NOTE: Prepared statements are highly recommended here for security.
    $vaccine_name = $conn->real_escape_string($_POST['vaccine_name']);

    $sql = "";
    if (isset($_POST['vaccine_id']) && !empty($_POST['vaccine_id'])) {
        $vaccine_id = $conn->real_escape_string($_POST['vaccine_id']);
        $sql = "UPDATE vaccines SET name = '$vaccine_name' WHERE vaccine_id = '$vaccine_id'";
        $message = "Vaccine successfully updated!";
    } else {
        $sql = "INSERT INTO vaccines (name) VALUES ('$vaccine_name')";
        $message = "New Vaccine successfully added!";
    }

    if ($conn->query($sql) !== TRUE) {
        $message = "Error: " . $conn->error;
    }

    // Redirect to clear POST data and show message
    header("Location: manage_vaccines.php?msg=" . urlencode($message));
    exit;
}


// --- STEP 3: Include Header and Continue with Display Logic ---
include '../includes/header.php'; // Output starts here!

// Check for messages after redirection
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}

// 3. Fetch all vaccines for display (The corrected query with SUM(stock_quantity))
$sql_fetch = "SELECT 
                  v.vaccine_id, 
                  v.name,
                  SUM(hvs.stock_quantity) AS total_stock_quantity
                FROM vaccines v
                LEFT JOIN hospital_vaccine_stock hvs 
                ON v.vaccine_id = hvs.vaccine_id
                GROUP BY v.vaccine_id, v.name
                ORDER BY v.name ASC";

$result = $conn->query($sql_fetch);

// Custom CSS for Glass Theme and Dark/Light Mode compatibility
echo '
<style>
    /* 1. Main Glass Card Style */
    .glass-card {
        backdrop-filter: blur(10px) saturate(150%); 
        -webkit-backdrop-filter: blur(10px) saturate(150%);
        background: var(--bg-glass-sidebar); /* FIX: Use header variable */
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.15); 
        box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.4); 
    }
    
    /* 2. Table Header */
    .glass-table-header {
        background: rgba(0, 0, 0, 0.3); 
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .light-mode .glass-table-header {
        background: rgba(200, 200, 200, 0.8); /* Light mode specific header */
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    .glass-table-header th {
        color: #10b981; /* CC-Green for headings */
        font-weight: 700;
        text-transform: uppercase;
    }

    /* 3. Table Row */
    .glass-table-row {
        transition: background-color 0.2s;
        border-color: rgba(255, 255, 255, 0.05);
    }
    .glass-table-row:hover {
        background-color: rgba(255, 255, 255, 0.05); /* Dark hover effect */
    }
    .light-mode .glass-table-row:hover {
        background-color: rgba(0, 0, 0, 0.05); /* Light hover effect */
    }
    .glass-table-row td {
        color: var(--text-color); /* FIX: Use text-color variable */
    }

    /* 4. Form Input Field Style */
    .glass-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-color); /* FIX: Use text-color variable */
        transition: all 0.2s;
    }
    .light-mode .glass-input {
        background: rgba(0, 0, 0, 0.05); /* Lighter background in Light mode */
        border-color: rgba(0, 0, 0, 0.2);
        color: #1f2937; /* Darker text */
    }
    .glass-input::placeholder {
        color: #9ca3af;
    }
    .light-mode .glass-input::placeholder {
        color: #6b7280;
    }
    .glass-input:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #10b981; /* CC-Green focus */
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
    }
    
    /* 5. Message Banner */
    .glass-message {
        backdrop-filter: blur(5px) saturate(150%);
        background: rgba(99, 102, 241, 0.2); /* Indigo Translucent */
        border-left: 5px solid #6366f1; /* Indigo solid border */
        color: var(--text-color); /* FIX: Use text-color variable */
    }
    .light-mode .glass-message {
        background: rgba(99, 102, 241, 0.1); /* Lighter tint */
    }
    
    /* 6. Main Heading and Subheading Fixes */
    .page-title {
        color: var(--text-color); /* Inherit Dark/Light color */
    }
    /* Subheading Text Color Fix */
    .glass-card h3, .glass-card label {
        color: var(--text-color); 
    }
    .light-mode .glass-card h3, .light-mode .glass-card label {
        color: #1f2937; /* Darker text for light mode headings/labels */
    }

    /* 7. Action Button Overrides (for better visibility in Light Mode) */
    .light-mode .bg-blue-600\/20 { 
        background-color: rgba(37, 99, 235, 0.1) !important; 
    }
    .light-mode .text-blue-400 {
        color: #1d4ed8 !important; /* Darker blue */
    }
    .light-mode .bg-red-600\/20 { 
        background-color: rgba(220, 38, 38, 0.1) !important; 
    }
    .light-mode .text-red-400 {
        color: #b91c1c !important; /* Darker red */
    }
</style>
';
?>
<div class="container mx-auto max-w-4xl p-6">
    <h2 class="text-3xl font-extrabold page-title mb-6">
        <i class="fas fa-syringe mr-3 text-indigo-400"></i> Manage Vaccine List
    </h2>

    <?php if ($message): ?>
        <div class="p-4 mb-4 text-sm rounded-xl glass-message" role="alert">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="glass-card p-6 mb-8 border-t-4 border-indigo-500">
        <h3 class="text-xl font-semibold mb-4 border-b border-white/20 pb-2">Add New / Edit Vaccine</h3>
        <form action="manage_vaccines.php" method="POST" class="space-y-4">
            <input type="hidden" name="vaccine_id" id="vaccine_id">

            <div>
                <label for="vaccine_name" class="block text-sm font-medium">Vaccine Name (e.g., Pfizer, Sinovac, etc.)</label>
                <input type="text" name="vaccine_name" id="vaccine_name" required
                    class="mt-1 block w-full px-4 py-2 border rounded-lg glass-input"
                    placeholder="Enter vaccine name">
            </div>

            <button type="submit" id="submit_btn"
                class="py-2 px-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-300 action-btn">
                <i class="fas fa-plus mr-1"></i> Add Vaccine
            </button>
        </form>
    </div>

    <div class="glass-card overflow-x-auto">
        <h3 class="text-xl font-semibold p-6 border-b border-white/20">Current Vaccines in System (Total Stock)</h3>
        <?php if ($result && $result->num_rows > 0): ?>
            <table class="min-w-full divide-y divide-white/10">
                <thead class="glass-table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">ID</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Name</th>
                        <th class="px-6 py-4 text-left text-sm tracking-wider">Total Stock</th>
                        <th class="px-6 py-4 text-center text-sm tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="glass-table-row">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold"><?php echo $row['vaccine_id']; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo htmlspecialchars($row['name']); ?></td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-400">
                                <?php echo number_format($row['total_stock_quantity'] ?? 0); ?>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <button onclick="editVaccine(<?php echo $row['vaccine_id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>')"
                                    class="text-blue-400 hover:text-blue-200 mx-2 font-semibold action-btn bg-blue-600/20">
                                    <i class="fas fa-pen mr-1"></i> Edit
                                </button>
                                <a href="?action=delete&id=<?php echo $row['vaccine_id']; ?>"
                                    onclick="return confirm('Are you sure you want to delete this vaccine? This will also remove all related hospital stock records.');"
                                    class="text-red-400 hover:text-red-200 mx-2 font-semibold action-btn bg-red-600/20">
                                    <i class="fas fa-trash-alt mr-1"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="p-6">No vaccine record found. Please add a new vaccine.</p>
        <?php endif; ?>
    </div>

    <?php $conn->close(); ?>
</div>

<script>
    function editVaccine(id, name) {
        document.getElementById('vaccine_id').value = id;
        document.getElementById('vaccine_name').value = name;

        const submitBtn = document.getElementById('submit_btn');
        submitBtn.innerHTML = '<i class="fas fa-save mr-1"></i> Save Changes';

        // Changing button style for Edit (from Indigo to Green)
        submitBtn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
        submitBtn.classList.add('bg-green-600', 'hover:bg-green-700');
    }
</script>

<?php include '../includes/footer.php'; ?>