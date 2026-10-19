<?php
session_start();

// Function to calculate Risk
function calculateRisk($symptoms, $factors) {
    $score = 0;
    $advice = "";

    // ----------------------------------------------------------------------
    // 1. Scoring System (AI Logic)
    // ----------------------------------------------------------------------

    // A. Symptoms Scoring (Zyada Important Symptoms ka zyada score)
    $symptom_scores = [
        'fever'      => 2,
        'cough'      => 3,
        'fatigue'    => 1,
        'losstaste'  => 5,  // High weightage for specific COVID symptom
        'sorethroat' => 1,
    ];

    foreach ($symptoms as $symptom) {
        if (isset($symptom_scores[$symptom])) {
            $score += $symptom_scores[$symptom];
        }
    }

    // B. Critical Symptoms Check
    // Difficulty Breathing (CRITICAL) - Agar yeh select hua toh seedha High Risk
    if (in_array('breathing', $symptoms)) {
        $score += 100; // Force High Risk
        $advice .= "Immediate medical attention is necessary due to difficulty in breathing. Contact emergency services. ";
    }

    // C. Exposure/Factor Scoring
    $factor_scores = [
        'contact' => 4, // Close contact is high risk
        'travel'  => 2,
    ];

    foreach ($factors as $factor) {
        if (isset($factor_scores[$factor])) {
            $score += $factor_scores[$factor];
        }
    }


    // ----------------------------------------------------------------------
    // 2. Risk Level Determination
    // ----------------------------------------------------------------------
    $risk_level = "Low";
    $risk_color = "text-green-400"; // Tailwind Green
    $risk_icon = "fa-check-circle"; // Added icon variable again, for safety

    if ($score >= 7 && $score < 15) {
        $risk_level = "Moderate";
        $risk_color = "text-yellow-400"; // Tailwind Yellow
        $risk_icon = "fa-exclamation-triangle";
    } elseif ($score >= 15 || $score >= 100) { // 100 is for breathing difficulty
        $risk_level = "High";
        $risk_color = "text-red-500"; // Tailwind Red
        $risk_icon = "fa-dizzy";
    }
    
    // ----------------------------------------------------------------------
    // 3. Final Advice Generation
    // ----------------------------------------------------------------------
    if (empty($advice)) {
        if ($risk_level === "Low") {
            $advice = "Your current symptoms and exposure factors suggest a **Low Risk** of COVID-19. Continue to observe preventative measures like wearing a mask and frequent hand washing. Stay home if possible.";
        } elseif ($risk_level === "Moderate") {
            $advice = "Your assessment suggests a **Moderate Risk**. We strongly recommend that you self-isolate immediately, monitor your symptoms closely, and consider getting a laboratory COVID-19 test.";
        } elseif ($risk_level === "High") {
            $advice = "Your assessment indicates a **High Risk**. You must self-isolate immediately. Consult a doctor or contact a local health facility right away for professional guidance and testing.";
        }
    }

    return [
        'level' => $risk_level,
        'color' => $risk_color,
        'icon' => $risk_icon, // Icon bhi wapis add kar diya
        'advice' => $advice,
        'score' => $score // For internal checking
    ];
}


// ----------------------------------------------------------------------
// POST Request Processing
// ----------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Safety ke liye, agar koi input nahi aaya toh empty array set karein
    $symptoms = isset($_POST['symptoms']) ? (array)$_POST['symptoms'] : [];
    $factors = isset($_POST['factors']) ? (array)$_POST['factors'] : [];

    // Risk calculate karein
    $result = calculateRisk($symptoms, $factors);
    
} else {
    // Agar direct access ho toh wapas test page par bhej do
    header("Location: ai_test.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risk Result | COVID Care System</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* CSS styles from ai_test.php for consistency */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0d1117;
        }
        .bg-login {
            background: #0d1117;
            background-image: radial-gradient(circle at top right, rgba(26, 58, 90, 0.4) 0%, transparent 45%),
                              radial-gradient(circle at bottom left, rgba(14, 90, 64, 0.4) 0%, transparent 45%);
            background-attachment: fixed; 
            min-height: 100vh;
        }
        .glass-card {
            backdrop-filter: blur(12px) saturate(180%); 
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15); 
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease-in-out;
        }
        .text-cc-green { color: #10b981; }
        .bg-cc-green { background-color: #10b981; }
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
        
        /* ------------------------------------------------------------ */
        /* ADDED: Responsive CSS Media Query */
        /* ------------------------------------------------------------ */
        /* Custom class for the risk level text */
        .risk-level-text {
            /* Desktop/Large Screen Size: 6xl size */
            font-size: 30px !important; /* 64px, equivalent to Tailwind's text-6xl */
            line-height: 1; 
            font-weight: 900; /* font-black */
            text-transform: uppercase;
        }

        @media (max-width: 640px) { /* Mobile screens (Tailwind's 'sm' breakpoint se chota) */
            .risk-level-text {
                /* Mobile Size: Chota karke 4xl ya 5xl kar diya */
                font-size: 3rem; /* 48px, for smaller screens */
                line-height: 1;
            }
        }
    </style>
</head>

<body class="bg-login flex items-center justify-center p-6">

    <div class="w-full max-w-xl">
        <div class="glass-card p-8 md:p-10 transform transition duration-500 shadow-inner text-white">
            <div class="text-center mb-8">
                <i class="fas fa-robot text-5xl text-cc-green mb-3"></i>
                <h2 class="text-3xl font-extrabold">
                    AI Risk Assessment Result
                </h2>
                <p class="text-gray-400 mt-2">
                    Based on your inputs, here is your risk factor.
                </p>
            </div>
            
            <div class="text-center p-6 rounded-xl border-4 border-cc-green/30 bg-gray-800/50 shadow-2xl">
                <p class="text-lg font-medium text-gray-300">Your COVID-19 Risk Level is:</p>
                
                <div class="flex items-center justify-center my-4">
                    <i class="fas <?php echo $result['icon']; ?> text-5xl mr-4 <?php echo $result['color']; ?>"></i>
                    <span class="risk-level-text <?php echo $result['color']; ?>">
                        <?php echo $result['level']; ?>
                    </span>
                </div>
                
                <div class="mt-6 p-4 bg-gray-900/50 rounded-lg border border-gray-700">
                    <h4 class="text-xl font-semibold mb-2 text-cc-green">AI Advice</h4>
                    <p class="text-gray-300 leading-relaxed text-left">
                        <?php echo $result['advice']; ?>
                    </p>
                </div>

            </div>

            <div class="mt-8 text-center space-x-4">
                <a href="ai_test.php" class="inline-flex items-center justify-center py-2 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-cc-dark bg-cc-green hover:bg-white text-black transition duration-200">
                    <i class="fas fa-redo mr-2"></i> Re-assess
                </a>
                <a href="index.php" class="inline-flex items-center justify-center py-2 px-4 border border-gray-600 rounded-full shadow-sm text-sm font-medium text-gray-300 hover:text-white hover:border-white transition duration-200">
                    <i class="fas fa-home mr-2"></i> Go Home
                </a>
            </div>

        </div>
    </div>
</body>
</html>