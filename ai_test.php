<?php
session_start();
// Security ke liye, agar aap chahte hain ke sirf logged-in users hi test karein, toh yeh check laga sakte hain:
// if (!isset($_SESSION['logged_in'])) {
//     header("Location: login.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI COVID-19 Risk Assessment | COVID Care System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./css/ai.css">

    <style>
        /* Load Google Poppins Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
    </style>

<script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        /* Emerald 500 */
                        'cc-dark': '#0d1117',
                        'cc-blue-light': '#3b82f6',
                        'cc-red-light': '#ef4444',
                        'cc-orange': '#f97316',
                        /* New color for testing section */
                    }
                }
            }
        }
    </script>

    <style>
       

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

        .usama{
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.2s;
            background: rgba(255, 255, 255, 0.05);
        }

        .checkbox-label:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #10b981;
        }

        input[type="checkbox"]:checked+.checkbox-label {
            background: rgba(16, 185, 129, 0.2);
            /* cc-green opacity */
            border-color: #10b981;
        }

        .text-cc-green {
            color: #10b981;
        }

        .bg-cc-green {
            background-color: #10b981;
        }

        .focus\:ring-cc-green:focus {
            --tw-ring-color: #10b981;
        }

        /* Validation Error Message Style */
        #validation-error {
            color: #ef4444;
            /* Red */
            font-size: 0.875rem;
            margin-top: 1rem;
            text-align: center;
            font-weight: 600;
        }

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
    </style>
</head>

<body class="bg-ultra-premium min-h-screen text-gray-100">

<header id="shayan" class="glass-card sticky top-4 z-50 mx-4 mt-4 p-2 
        lg:w-11/12 xl:w-5/6 lg:mx-auto" 
        data-aos="fade-down" data-aos-duration="600" data-aos-once="true">
    
    <nav class="container mx-auto px-4 py-2 flex justify-between items-center">
        <a href="index.php" class="text-3xl font-extrabold text-white hover:text-cc-green transition duration-300 flex items-center tracking-wider" data-aos="fade-right" data-aos-duration="600" data-aos-delay="200">
            <i class="fas fa-microscope text-cc-green mr-3 text-2xl"></i> COVID <span class="text-cc-green">Care</span>
        </a>

        <button id="menu-btn" class="block md:hidden text-white text-2xl focus:outline-none">
            <i class="fas fa-bars"></i>
        </button>

        <div id="menu"
            class="hidden md:flex md:flex-row md:items-center 
        md:space-x-6 md:space-y-0
        absolute md:static top-[80px] left-0 w-full md:w-auto 
        shadow-xl md:shadow-none 
        p-6 md:p-0 rounded-b-xl md:rounded-none">

            <a href="./index.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">Home</a>
            <a href="ai_test.php" class="text-cc-green border-b-2 border-cc-green font-semibold transition duration-300 nav-link active" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">AI Risk Test</a>
            <a href="guidline.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="400">Guidelines</a>
            <a href="about.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="500">About Us</a>
            <a href="privacy.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="600">Privacy Policy</a>
            <a href="contact.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="700">Contact Us</a>
            
            <style>
                /* Load Google Poppins Font */
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
            </style>
            <a href="login.php" class="dynamic-login-btn" ata-aos="zoom-in" data-aos-duration="600"
                data-aos-delay="800">
                <i class="fas fa-sign-in-alt"></i> <span>Login / Register</span>
            </a>
        </div>
    </nav>
</header>

  <div style="height: 30px;"></div>

  <div class="usama">

  <div class="w-full max-w-lg">
        <div class="glass-card p-8 md:p-10 transform transition duration-500 shadow-inner">
            <div class="text-center mb-8">
                <i class="fas fa-microscope text-5xl text-cc-green mb-3 transition duration-500 transform hover:scale-110"></i>
                <h2 class="text-3xl font-extrabold text-white">
                    AI-POWERED COVID-19 Test
                </h2>
                <p class="text-gray-400 mt-2">
                    Select your symptoms so we can determine your risk factor.

                </p>
            </div>

            <form action="process_ai_test.php" method="POST" class="space-y-6" onsubmit="return validateForm()">

                <h3 class="text-xl font-semibold text-white border-b border-gray-700 pb-2 mb-4">Symptoms </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="relative">
                        <input type="checkbox" id="fever" name="symptoms[]" value="fever" class="hidden">
                        <label for="fever" class="checkbox-label text-white">
                            <i class="fas fa-thermometer-half text-cc-green mr-3"></i>
                            <span class="font-medium">Fever</span>
                        </label>
                    </div>

                    <div class="relative">
                        <input type="checkbox" id="cough" name="symptoms[]" value="cough" class="hidden">
                        <label for="cough" class="checkbox-label text-white">
                            <i class="fas fa-lungs text-cc-green mr-3"></i>
                            <span class="font-medium">Dry Cough</span>
                        </label>
                    </div>

                    <div class="relative">
                        <input type="checkbox" id="fatigue" name="symptoms[]" value="fatigue" class="hidden">
                        <label for="fatigue" class="checkbox-label text-white">
                            <i class="fas fa-bed text-cc-green mr-3"></i>
                            <span class="font-medium">Fatigue </span>
                        </label>
                    </div>

                    <div class="relative">
                        <input type="checkbox" id="losstaste" name="symptoms[]" value="losstaste" class="hidden">
                        <label for="losstaste" class="checkbox-label text-white">
                            <i class="fas fa-bong text-cc-green mr-3"></i>
                            <span class="font-medium">Loss of Taste/Smell</span>
                        </label>
                    </div>

                    <div class="relative">
                        <input type="checkbox" id="sorethroat" name="symptoms[]" value="sorethroat" class="hidden">
                        <label for="sorethroat" class="checkbox-label text-white">
                            <i class="fas fa-head-side-mask text-cc-green mr-3"></i>
                            <span class="font-medium">Sore Throat </span>
                        </label>
                    </div>

                    <div class="relative">
                        <input type="checkbox" id="breathing" name="symptoms[]" value="breathing" class="hidden">
                        <label for="breathing" class="checkbox-label text-white border-red-500/50 hover:border-red-500">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                            <span class="font-medium text-red-400">Difficult Breathing</span>
                        </label>
                    </div>
                </div>

                <h3 class="text-xl font-semibold text-white border-b border-gray-700 pb-2 mb-4 pt-4">Exposure & Travel</h3>

                <div class="grid grid-cols-1 gap-4">
                    <div class="relative">
                        <input type="checkbox" id="contact" name="factors[]" value="contact" class="hidden">
                        <label for="contact" class="checkbox-label text-white">
                            <i class="fas fa-users text-cc-green mr-3"></i>
                            <span class="font-medium">Close Contact with COVID+ Person</span>
                        </label>
                    </div>
                    <div class="relative">
                        <input type="checkbox" id="travel" name="factors[]" value="travel" class="hidden">
                        <label for="travel" class="checkbox-label text-white">
                            <i class="fas fa-plane-departure text-cc-green mr-3"></i>
                            <span class="font-medium">Recent International Travel</span>
                        </label>
                    </div>
                </div>

                <p id="validation-error" style="display: none;"> Please select at least one symptom or factor to calculate your risk.</p>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-lg text-lg font-bold text-cc-dark bg-cc-green hover:bg-white hover:text-cc-green focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cc-green transition duration-300 transform hover:scale-[1.01] focus:ring-offset-cc-dark mt-6">
                        <i class="fas fa-clipboard-check mr-2"></i> Calculate Risk
                    </button>
                </div>
            </form>
            <div class="mt-8 text-center">
                <a href="index.php" class="text-sm text-gray-500 hover:text-cc-green transition duration-150">
                    <i class="fas fa-home mr-1"></i> Go back to the Home Page
                </a>
            </div>

        </div>
    </div>

  </div>

  <div style="height: 40px;"></div>
    

 

    <script>
        // Validation function
        function validateForm() {
            // Saare symptom aur factor checkboxes select karein
            const symptoms = document.querySelectorAll('input[name="symptoms[]"]:checked');
            const factors = document.querySelectorAll('input[name="factors[]"]:checked');
            const totalChecked = symptoms.length + factors.length;
            const errorElement = document.getElementById('validation-error');

            // Check karein ke kam az kam ek checkbox checked hai ya nahi
            if (totalChecked === 0) {
                // Agar koi bhi checkbox checked nahi hai
                errorElement.style.display = 'block';
                return false; // Form submit hone se rokein
            } else {
                // Agar checked hai toh error message chhupa dein
                errorElement.style.display = 'none';
                return true; // Form submit hone dein
            }
        }
    </script>


</body>

<script src="./js/ai.js"></script>

<?php include './includes/footer_1.php'?>

</html>