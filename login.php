<?php
// Session ko sabse pehle start karein
session_start(); 

// PHP code to detect user type from URL
$user_type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : 'patient';

// Title aur link change karne ke liye variables
$title = "Patient Login";
$register_link = "register.php?type=" . $user_type;
$register_text = "Create New Account";

if ($user_type === 'hospital') {
    $title = "Hospital Login";
    $register_text = "Register Hospital Account";
} elseif ($user_type === 'admin') {
    $title = "Admin Login";
    $register_link = "#"; 
    $register_text = "Admin Registration is Closed"; 
}

// ----------------------------------------------------------------------
// NEW: Check for a Deactivation Success Message from logout.php
// ----------------------------------------------------------------------
$login_message = "";
if (isset($_SESSION['login_message'])) {
    $login_message = $_SESSION['login_message'];
    unset($_SESSION['login_message']); // Message ko ek baar display karne ke baad hata dein
}
// ----------------------------------------------------------------------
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
        /* 1. Base Styles & Font */
        body {
            font-family: 'Poppins', sans-serif; /* Consistent premium font */
            background-color: #0d1117;
        }

        /* 2. Optimized Ultra-Level Background (Consistent) */
        .bg-login {
            background: #0d1117; /* Darkest base */
            background-image: radial-gradient(circle at top right, rgba(26, 58, 90, 0.4) 0%, transparent 45%),
                              radial-gradient(circle at bottom left, rgba(14, 90, 64, 0.4) 0%, transparent 45%);
            background-attachment: fixed; 
            min-height: 100vh;
        }

        /* 3. CORE GLASSMORHPISM EFFECT */
        .glass-card {
            backdrop-filter: blur(12px) saturate(180%); 
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            background: rgba(255, 255, 255, 0.1); /* Slightly higher opacity for focus */
            border-radius: 20px; /* More rounded */
            border: 1px solid rgba(255, 255, 255, 0.15); 
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5); /* Stronger shadow */
            transition: all 0.3s ease-in-out;
            transform: translateZ(0);
        }
        
        /* 4. Form Input Styling for Glass Theme */
        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.2);
            color: #f3f4f6; /* light text */
            padding-left: 10px; /* Base padding set by classes */
            padding-right: 10px; /* Base padding set by classes */
        }
        /* Password input ke liye extra padding right mein di hai taaki icon aur text takraen nahi */
        .password-input-field {
             padding-right: 2.75rem !important; /* Space for the icon */
        }
        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        .form-input:focus {
            border-color: #10b981; /* cc-green */
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.4);
            background: rgba(255, 255, 255, 0.15);
        }

        /* New Error Style */
        .error-message {
            color: #ef4444; /* Red color */
            font-size: 0.75rem; /* text-xs */
            margin-top: 0.25rem;
            display: none; /* Default hidden */
        }
        
        /* Message Box Styling (for deactivation success) */
        .glass-success-message {
            backdrop-filter: blur(5px) saturate(150%);
            background: rgba(52, 211, 163, 0.2); /* Teal/Green Glass */
            border-left: 5px solid #34d399; /* Solid Green Stripe */
            color: #a7f3d0; /* Light green text */
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        /* Load Google Poppins Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981', /* Emerald 500 */
                        'cc-dark': '#0d1117',
                        'cc-blue-light': '#3b82f6', /* Blue 500 for links */
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-login flex items-center justify-center p-6">

    <div class="w-full max-w-md">
        
        <?php echo $login_message; ?>

        <div class="glass-card p-8 md:p-10 transform transition duration-500 hover:scale-[1.03] shadow-inner">
            <div class="text-center mb-8">
                <i class="fas fa-user-lock text-5xl text-cc-green mb-3 transition duration-500 transform hover:rotate-6"></i>
                <h2 class="text-3xl font-extrabold text-white">
                    <?php echo $title; ?>
                </h2>
                <p class="text-gray-400 mt-2">
                    Enter your credentials to access the system.
                </p>
            </div>

            <form action="process_login.php" method="POST" class="space-y-6" onsubmit="return validateLogin()">
                
                <input type="hidden" name="user_type" value="<?php echo $user_type; ?>">

                <div>
                    <label for="login_id" class="block text-sm font-medium text-gray-300">Mobile Number or Email</label>
                    <div class="mt-1 relative rounded-lg shadow-inner">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                        <input type="text" name="login_id" id="login_id" 
                                class="form-input block w-full pl-10 pr-4 py-3 sm:text-sm border rounded-lg transition duration-150"
                                placeholder="e.g., 03xxxxxxxxx or user@example.com">
                    </div>
                    <p id="loginIdError" class="error-message">Please enter a valid 11-digit Mobile Number or a valid Email Address.</p>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                    <div class="mt-1 relative rounded-lg shadow-inner">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-key text-gray-500"></i>
                            </div>
                        <input type="password" name="password" id="password"
                                class="form-input password-input-field block w-full pl-10 py-3 sm:text-sm border rounded-lg transition duration-150"
                                placeholder="*******">
                        
                        <button type="button" id="togglePassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-cc-green transition duration-150"
                            aria-label="Toggle Password Visibility">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    <p id="passwordError" class="error-message">Password format required: min 6 chars, with letters, numbers, and at least one special character.</p>
                </div>
                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-lg text-lg font-bold text-cc-dark bg-cc-green hover:bg-white hover:text-cc-green focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cc-green transition duration-300 transform hover:scale-[1.02] focus:ring-offset-cc-dark">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <?php if ($user_type !== 'admin'): // Admin registration link nahi dikhega ?>
                    <p class="text-sm text-gray-400">
                        Don't have an Account? 
                        <a href="<?php echo $register_link; ?>" class="font-bold text-cc-blue-light hover:text-white transition duration-150 border-b border-cc-blue-light/50 hover:border-white">
                            <?php echo $register_text; ?>
                        </a>
                    </p>
                <?php else: ?>
                    <p class="text-sm text-gray-400">
                        <?php echo $register_text; ?>.
                    </p>
                <?php endif; ?>

            
            </div>


            


            
            <div class="mt-4 text-center">
                <a href="index.php" class="text-sm text-gray-500 hover:text-cc-green transition duration-150">
                    <i class="fas fa-home mr-1"></i> Go back to the Home Page
                </a>
            </div>

        </div>
    </div>

<script>
    // Ye code password field me eye icon ko functional karta hai
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        // Check karte hain agar elements maujood hain
        if (togglePassword && password && passwordIcon) {
            togglePassword.addEventListener('click', function (e) {
                // Input type ko 'password' se 'text' aur 'text' se 'password' mein badalta hai
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // Icon ko 'eye' se 'eye-slash' mein badalta hai
                if (type === 'text') {
                    passwordIcon.classList.remove('fa-eye');
                    passwordIcon.classList.add('fa-eye-slash'); // Chhupane wala icon
                } else {
                    passwordIcon.classList.remove('fa-eye-slash');
                    passwordIcon.classList.add('fa-eye'); // Dekhne wala icon
                }
            });
        }
    });


    function validateLogin() {
        // Form field values
        // UPDATED: 'mobile' se 'login_id' kiya gaya hai
        const loginId = document.getElementById('login_id').value.trim();
        const password = document.getElementById('password').value;

        // Error message elements
        // UPDATED: 'mobileError' se 'loginIdError' kiya gaya hai
        const loginIdError = document.getElementById('loginIdError');
        const passwordError = document.getElementById('passwordError');

        // Reset all errors
        let isValid = true;
        loginIdError.style.display = 'none';
        passwordError.style.display = 'none';

        // --- 1. Mobile Number OR Email Validation ---
        // Requirements: Exactly 11 digits (mobile) OR valid email format
        const mobileRegex = /^\d{11}$/;
        // Simple email regex for client-side check
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 

        if (!mobileRegex.test(loginId) && !emailRegex.test(loginId)) {
            loginIdError.style.display = 'block';
            loginIdError.textContent = "Please enter a valid 11-digit Mobile Number or a valid Email Address.";
            isValid = false;
        }

        // --- 2. Password Validation (Ye check karna chahiye ke password kis format ka hai, jaise register me diya tha) ---
        // Requirements: Min 6 chars, Alphabet + Numbers + 1 Special Character
        const minLength = /.{6,}/;
        const hasAlphabet = /[a-zA-Z]/;
        const hasNumberInPassword = /\d/;
        // Special characters: !@#$%^&*()_+=-
        const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/; 

        if (!minLength.test(password) || 
            !hasAlphabet.test(password) || 
            !hasNumberInPassword.test(password) || 
            !hasSpecialChar.test(password)) {
            
            passwordError.style.display = 'block';
            passwordError.textContent = "Password format required: min 6 chars, with letters, numbers, and at least one special character.";
            isValid = false;
        }

        return isValid; // Agar isValid false hai, toh form submit nahi hoga
    }
</script>
</body>
</html>