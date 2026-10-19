<?php
// PHP code to detect user type from URL
$user_type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : 'patient';

// User type ke hisaab se title set karna
$title = ($user_type === 'hospital') ? "Hospital Registration" : "Patient Registration";
$name_label = ($user_type === 'hospital') ? "Hospital Name" : "Full Name";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | COVID Care System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* (Existing CSS styles wahi hain) */
        /* 1. Base Styles & Font */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0d1117;
        }

        /* 2. Optimized Ultra-Level Background */
        .bg-register {
            background: #0d1117;
            background-image: radial-gradient(circle at top right, rgba(26, 58, 90, 0.4) 0%, transparent 45%),
                radial-gradient(circle at bottom left, rgba(14, 90, 64, 0.4) 0%, transparent 45%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* 3. CORE GLASSMORPHISM EFFECT */
        .glass-card {
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease-in-out;
            transform: translateZ(0);
        }

        /* 4. Form Input Styling */
        .form-input {
            background: rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            color: #f3f4f6;
            padding-left: 1rem;
            padding-right: 3rem; /* Adjusted for password icon */
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.4);
            background: rgba(0, 0, 0, 0.3);
        }

        /* New Error Style */
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }

        /* Custom style for large OTP input */
        #otpCode {
            letter-spacing: 1.5rem;
        }

        /* Password toggle icon position */
        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.6);
            transition: color 0.2s;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #f3f4f6;
        }

        /* Load Google Poppins Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        'cc-purple': '#3b82f6',
                        'cc-dark': '#0d1117',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-register flex items-center justify-center py-10">

    <div class="w-full max-w-lg">
        <div class="glass-card p-8 md:p-10 transform transition duration-500 hover:scale-[1.01]">
            <div class="text-center mb-8">
                <i class="fas fa-user-plus text-5xl text-cc-green mb-3 transition duration-500 transform hover:scale-110"></i>
                <h2 class="text-3xl font-extrabold text-white">
                    <?php echo $title; ?>
                </h2>
                <p class="text-gray-300 mt-2">
                    Securely fill in the details to create a new account
                </p>
            </div>

            <form id="registrationForm" class="space-y-6" onsubmit="return handleRegistration(event)">

                <input type="hidden" name="user_type" value="<?php echo $user_type; ?>">

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300"><?php echo $name_label; ?></label>
                    <input type="text" name="name" id="name"
                        class="form-input mt-1 block w-full px-4 py-3 border rounded-lg"
                        placeholder="Enter your Name">
                    <p id="nameError" class="error-message">Name must be at least 2 characters, contain a capital letter, and no numbers.</p>
                </div>

                <div>
                    <label for="mobile" class="block text-sm font-medium text-gray-300">Mobile Number (Login ID)</label>
                    <input type="text" name="mobile" id="mobile" 
                        class="form-input mt-1 block w-full px-4 py-3 border rounded-lg"
                        placeholder="03xxxxxxxxx">
                    <p id="mobileError" class="error-message">Mobile Number must be exactly 11 digits and contain only numbers.</p>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">Email Address (For Verification)</label>
                    <input type="email" name="email" id="email" 
                        class="form-input mt-1 block w-full px-4 py-3 border rounded-lg"
                        placeholder="your-email@example.com">
                    <p id="emailError" class="error-message">Please enter a valid email address.</p>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-300">Address/Location</label>
                    <input type="text" name="address" id="address"
                        class="form-input mt-1 block w-full px-4 py-3 border rounded-lg"
                        placeholder="Fetching Location Automatically... (Please Allow)">
                </div>
                
                <input type="hidden" name="latitude" id="latitude_hidden">
                <input type="hidden" name="longitude" id="longitude_hidden">
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <div class="password-container">
                        <input type="password" name="password" id="password" 
                            class="form-input mt-1 block w-full py-3 border rounded-lg"
                            placeholder="Minimum 6 digit Password">
                        
                        <i class="fas fa-eye password-toggle" id="togglePassword" onclick="togglePasswordVisibility()"></i>
                    </div>
                    <p id="passwordError" class="error-message">Password must be min 6 chars, contain a mix of letters, numbers, and at least one special character.</p>
                </div>

                <div>
                    <button type="submit" id="registerBtn"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-lg text-lg font-bold text-cc-dark bg-cc-green hover:bg-white hover:text-cc-green focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cc-green transition duration-300 transform hover:scale-[1.02] focus:ring-offset-cc-dark">
                        <i class="fas fa-paper-plane mr-2"></i> Register
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-400">
                    Already have an Account?
                    <a href="login.php?type=<?php echo $user_type; ?>" class="font-bold text-cc-purple hover:text-white transition duration-150 border-b border-cc-purple/50 hover:border-white">
                        Login
                    </a>
                </p>
            </div>

        </div>
    </div>

    <div id="otpModal" class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="glass-card p-6 w-full max-w-sm">
            <h3 class="text-xl font-bold text-white mb-4 text-center">Email Verification 📧</h3>
            <p class="text-gray-300 text-sm mb-4 text-center">We have sent a 4-digit code to your email address (<span id="otpEmailDisplay" class="font-bold text-cc-green"></span>).</p>

            <form id="otpForm" class="space-y-4" onsubmit="return verifyOtp(event)">
                <div>
                    <label for="otpCode" class="block text-sm font-medium text-gray-300">Enter 4-Digit Code</label>
                    <input type="text" id="otpCode" maxlength="4" required
                        class="form-input text-center text-3xl mt-1 block w-full py-3 border rounded-lg">
                    <p id="otpError" class="error-message text-center mt-2">The code did not match. Please try again.</p>
                </div>

                <button type="submit" id="verifyBtn"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-lg text-lg font-bold bg-cc-purple hover:bg-cc-purple/80 text-white transition duration-300">
                    <i class="fas fa-check-circle mr-2"></i> Verify & Register
                </button>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

<script>
    // ⚠️ ZAROORI: Apne Email.js Credentials wahi rakhein
    const EMAILJS_SERVICE_ID = 'service_4zwmkbn';
    const EMAILJS_TEMPLATE_ID = 'template_pzlcz1p'; 
    const EMAILJS_PUBLIC_KEY = 'Sqa2yRsSF6UIjCjRt';

    let registrationData = {};
    let generatedOtp = ""; 

    // 📍 NAYE GLOBAL VARIABLES FOR LOCATION CHECK
    let isLocationFetched = false;
    let hasGeolocationError = false;
    let currentLat = null;
    let currentLon = null;

    // Email.js ko initialize karna
    (function() {
        if (EMAILJS_PUBLIC_KEY.includes('YOUR')) {
            console.error("⚠️ Email.js credentials set nahi hain. Email send nahi hoga.");
            return;
        }
        emailjs.init(EMAILJS_PUBLIC_KEY);
    })();

    
    // 📍 UPDATED Geolocation Function (High Accuracy check)
    function fetchCurrentLocation() {
        const addressInput = document.getElementById('address');
        const latHidden = document.getElementById('latitude_hidden');
        const lonHidden = document.getElementById('longitude_hidden');
        
        // Reset state
        isLocationFetched = false;
        hasGeolocationError = false;
        addressInput.readOnly = true; 
        // CHANGED TEXT
        addressInput.placeholder = "Fetching Location... Please allow access.";

        if (navigator.geolocation) {
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    // Success block
                    currentLat = position.coords.latitude;
                    currentLon = position.coords.longitude;

                    latHidden.value = currentLat;
                    lonHidden.value = currentLon;
                    
                    isLocationFetched = true; // Location mil gayi
                    
                    // User ko Lat/Lon dikhayein
                    addressInput.value = `Location Fetched: Lat ${currentLat.toFixed(5)}, Lon ${currentLon.toFixed(5)}`;
                    // CHANGED TEXT
                    addressInput.placeholder = "Location has been fetched automatically.";
                    addressInput.readOnly = false; // User ko edit ki ijazat dein

                },
                // Error block
                (error) => {
                    console.error("Geolocation Error:", error.message, error.code);
                    hasGeolocationError = true; // Error set karein
                    addressInput.readOnly = false;
                    
                    // CHANGED TEXT
                    let errorMessage = "Location Access is Required! Please turn on Location Services.";
                    
                    if (error.code === error.PERMISSION_DENIED) {
                        errorMessage = "Location Denied! Please allow Location Access in your Browser Settings.";
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        errorMessage = "Location unavailable. Please check GPS/Wi-Fi and try again.";
                    }

                    addressInput.placeholder = errorMessage;
                    addressInput.value = "";
                    addressInput.focus(); // Focus input par le aayen
                },
                // Options: High accuracy enable karein
                {
                    enableHighAccuracy: true,
                    timeout: 5000, // 5 seconds ka timeout
                    maximumAge: 0   // Force fresh location
                }
            );
        } else {
            // CHANGED TEXT
            addressInput.placeholder = "Your browser does not support Geolocation. Please manually type your address.";
            addressInput.readOnly = false;
        }
    }

    // Page load hote hi location fetch shuru kar dena
    document.addEventListener('DOMContentLoaded', fetchCurrentLocation);


    // 🔑 Password visibility toggle karna
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePassword');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }


    function validateForm() {
        // ... (validation logic is the same) ...
        const name = document.getElementById('name').value.trim();
        const mobile = document.getElementById('mobile').value.trim();
        const email = document.getElementById('email').value.trim(); 
        const password = document.getElementById('password').value;

        const nameError = document.getElementById('nameError');
        const mobileError = document.getElementById('mobileError');
        const emailError = document.getElementById('emailError'); 
        const passwordError = document.getElementById('passwordError');

        let isValid = true;
        nameError.style.display = 'none';
        mobileError.style.display = 'none';
        emailError.style.display = 'none'; 
        passwordError.style.display = 'none';

        // --- 1. Full Name Validation ---
        const nameRegex = /^[A-Za-z\s]{2,}$/;
        const hasCapital = /[A-Z]/.test(name);
        const hasNumber = /\d/.test(name);

        if (!nameRegex.test(name) || name.length < 2 || !hasCapital || hasNumber) {
            nameError.style.display = 'block';
            // CHANGED TEXT
            nameError.textContent = "Name must be at least 2 characters, contain a capital letter, and cannot contain numbers.";
            isValid = false;
        }

        // --- 2. Mobile Number Validation ---
        const mobileRegex = /^\d{11}$/;

        if (!mobileRegex.test(mobile)) {
            mobileError.style.display = 'block';
            // CHANGED TEXT
            mobileError.textContent = "Mobile Number must be exactly 11 digits and contain only numbers.";
            isValid = false;
        }

        // --- 3. Email Validation (New) ---
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            emailError.style.display = 'block';
            // CHANGED TEXT
            emailError.textContent = "Please enter a valid email address.";
            isValid = false;
        }

        // --- 4. Password Validation ---
        const minLength = /.{6,}/;
        const hasAlphabet = /[a-zA-Z]/;
        const hasNumberInPassword = /\d/;
        const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;

        if (!minLength.test(password) ||
            !hasAlphabet.test(password) ||
            !hasNumberInPassword.test(password) ||
            !hasSpecialChar.test(password)) {

            passwordError.style.display = 'block';
            // CHANGED TEXT
            passwordError.textContent = "Password must be min 6 chars, contain a mix of letters, numbers, and at least one special character.";
            isValid = false;
        }

        return isValid;
    }

    // Step 1: Registration data collect karna aur OTP bhejna
    async function handleRegistration(event) {
        event.preventDefault(); 

        if (!validateForm()) {
            return;
        }
        
        const addressInput = document.getElementById('address');
        
        // 🛑 NAYA BLOCK: Location Verification - Form submit hone se rokna
        if (hasGeolocationError || !isLocationFetched) {
            
            // Check karein ki user ne manually koi valid address type kiya hai ya nahi
            const isManualInput = addressInput.value.trim().length > 10 && !addressInput.value.includes('Location Fetched');

            if (isManualInput) {
                // Agar user ne 10 characters se lamba address manually type kiya hai toh submit hone dein
                console.log("Using manually entered address (Location failed).");
            } else {
                // Location access deny hai ya fail ho gayi hai
                // CHANGED TEXT
                alert("⚠️ Location Access is Required! Please Allow Location Access and turn on your Location Service (GPS/Wi-Fi). Then, please try again.");
                
                // Address input field ko highlight karein
                addressInput.focus();
                
                // Agar error aaya hai toh dobara location fetch ki koshish karein
                if (hasGeolocationError) {
                    fetchCurrentLocation(); 
                }
                return; // Form submit nahi hoga
            }
        }
        // 🛑 END OF NAYA BLOCK

        const form = document.getElementById('registrationForm');
        const formData = new FormData(form);
        registrationData = Object.fromEntries(formData.entries());
        
        // Final check for address (important for manual scenario)
        registrationData.address = addressInput.value.trim();

        // ⚡ Dynamic OTP Generate Karna (1000 - 9999)
        const randomOtp = Math.floor(Math.random() * 9000) + 1000;
        generatedOtp = randomOtp.toString(); 

        const registerBtn = document.getElementById('registerBtn');
        // CHANGED TEXT
        registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending OTP...';
        registerBtn.disabled = true;

        try {
            const templateParams = {
                name: registrationData.name, 
                email: registrationData.email, 
                user_name: registrationData.name, 
                title: "OTP Verification",
                otp: generatedOtp 
            };

            const response = await emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams);

            if (response.status === 200) {
                // Success: OTP Modal show karna
                document.getElementById('otpEmailDisplay').textContent = registrationData.email;
                document.getElementById('otpModal').classList.remove('hidden');
                document.getElementById('otpModal').classList.add('flex');
            } else {
                // CHANGED TEXT
                alert("An error occurred while sending the email. Check your Email.js credentials. (Status: " + response.status + ")");
            }


        } catch (error) {
            console.error('Email sending failed:', error);
            // CHANGED TEXT
            alert("An error occurred while sending the email. Please try again, or check your Email.js credentials.");
        }

        registerBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Register';
        registerBtn.disabled = false;
    }

    // Step 2: OTP verify karna aur final registration ke liye backend (PHP) ko bhejna
    async function verifyOtp(event) {
        event.preventDefault();

        const userOtp = document.getElementById('otpCode').value.trim();
        const otpError = document.getElementById('otpError');
        const verifyBtn = document.getElementById('verifyBtn');

        otpError.style.display = 'none';

        if (userOtp === generatedOtp) { 

            // CHANGED TEXT
            verifyBtn.innerHTML = '<i class="fas fa-lock-open fa-spin mr-2"></i> Registering...';
            verifyBtn.disabled = true;

            try {
                const response = await fetch('process_register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json', 
                    },
                    body: JSON.stringify(registrationData)
                });

                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    window.location.href = result.redirect; 
                } else {
                    // CHANGED TEXT
                    alert('Registration is not complete: ' + result.message);
                    document.getElementById('otpModal').classList.remove('flex');
                    document.getElementById('otpModal').classList.add('hidden');
                }
            } catch (error) {
                console.error('Final Registration Failed:', error);
                // CHANGED TEXT
                alert("There was an error in connecting to the server. Please try again.");
            }
            verifyBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Verify & Register';
            verifyBtn.disabled = false;

        } else {
            otpError.style.display = 'block';
            // CHANGED TEXT
            otpError.textContent = "The code did not match. Please try again.";
        }
    }
</script>

</body>

</html>