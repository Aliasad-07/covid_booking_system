<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVID Care: Advanced Booking System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./css/index.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>


    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        /* Emerald 500 */
                        'cc-dark': '#0d1117',
                        /* GitHub Dark Mode Background */
                        'cc-blue-light': '#3b82f6',
                        'cc-red-light': '#ef4444',
                    },
                }
            }
        }
    </script>

    <style>
     
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');

    </style>
</head>

<body class="min-h-screen">
    
    <canvas id="mouse-trail-canvas" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -110; pointer-events: none;"></canvas>

    <video autoplay loop muted playsinline id="video-background">
        <source src="./includes/4132824-hd_1280_720_25fps.mp4" type="video/mp4">
    </video>
    
    <div id="threejs-container-left" class="threejs-element-container"></div>
    <div id="threejs-container-right" class="threejs-element-container"></div>
    
    <div id="futuristic-lines"></div>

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

            <a href="#modules" class="text-cc-green border-b-2 border-cc-green font-semibold transition duration-300 nav-link active" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">Home</a>
            <a href="ai_test.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">AI Risk Test</a>
            <a href="guidline.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="400">Guidelines</a>
            <a href="about.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="500">About Us</a>
            <a href="privacy.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="600">Privacy Policy</a>
            <a href="contact.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="700">Contact Us</a>
            
            <a href="login.php" class="dynamic-login-btn" ata-aos="zoom-in" data-aos-duration="600"
                data-aos-delay="800">
                <i class="fas fa-sign-in-alt"></i> <span>Login / Register</span>
            </a>
        </div>
    </nav>
</header>
    








    


    <section class="py-24 md:py-40 relative z-10">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-6xl md:text-8xl font-extrabold mb-6 leading-tight"
                data-aos="fade-up" data-aos-duration="1000"
                style="background: linear-gradient(90deg, #10b981, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Secure Your Health.
            </h1>
            <h2 class="text-4xl md:text-5xl font-light mb-8 opacity-90 text-gray-300"
                data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                Online Test & Vaccination Booking System
            </h2>

            <p class="text-xl md:text-2xl mb-12 text-gray-400 max-w-3xl mx-auto"
                data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
                Your Safety, Our Commitment. Experience  digital health management.
            </p>

            <a href="login.php?type=patient" style="font-size: 20px; padding-top:10px; padding-bottom:10px;" class="dynamic-login-btn "
                data-aos="zoom-in" data-aos-delay="900" data-aos-duration="800">
                <i class="fas fa-calendar-check mr-3"></i> Book Appointment Now
            </a>
        </div>
    </section>

    <section id="modules" class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold content-heading mb-16" data-aos="fade-up">
                Our <span class="text-cc-green"> Modules</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="glass-card p-8 text-left" data-aos="fade-right" data-aos-delay="100" data-aos-duration="800">
                    <div class="w-16 h-16 rounded-full bg-cc-green/20 flex items-center justify-center mb-5 border border-cc-green/50">
                        <i class="fas fa-user-injured text-3xl text-cc-blue-light"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 content-heading">Patient Module</h3>
                    <p class="mb-6 content-text">Book appointments, securely view test reports, and track your complete vaccination history with ease.</p>
                    <a href="login.php?type=patient" class="inline-flex items-center text-cc-green font-bold hover:text-white transition duration-300 text-lg border-b-2 border-cc-green pb-1">
                        Access Patient Dashboard <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>

                <div class="glass-card p-8 text-left" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                    <div class="w-16 h-16 rounded-full bg-cc-green/20 flex items-center justify-center mb-5 border border-cc-green/50">
                        <i class="fas fa-hospital text-3xl text-cc-green"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 content-heading">Hospital Module</h3>
                    <p class="mb-6 content-text">Efficiently manage all patient requests, update real-time test results, and streamline vaccination status updates.</p>
                    <a href="login.php?type=hospital" class="inline-flex items-center text-cc-green font-bold hover:text-white transition duration-300 text-lg border-b-2 border-cc-green pb-1">
                        Access Hospital Portal <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>

                <div class="glass-card p-8 text-left" data-aos="fade-left" data-aos-delay="100" data-aos-duration="800">
                    <div class="w-16 h-16 rounded-full bg-cc-green/20 flex items-center justify-center mb-5 border border-cc-green/50">
                        <i class="fas fa-user-shield text-3xl text-cc-red-light"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 content-heading">Admin Module</h3>
                    <p class="mb-6 content-text">Oversee the entire system, approve new hospital registrations, and access comprehensive system reports.</p>
                    <a href="login.php?type=admin" class="inline-flex items-center text-cc-green font-bold hover:text-white transition duration-300 text-lg border-b-2 border-cc-green pb-1">
                        Access Admin Control <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section id="stats-counter" class="py-16 md:py-24 relative z-10 bg-cc-green/10">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold content-heading mb-16" data-aos="fade-up">
                Our Impact <span class="text-cc-green">in Numbers</span>
    </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10">

                <div class="glass-card p-6" data-aos="zoom-in" data-aos-delay="100" data-target="900" data-prefix="" data-suffix="+">
                    <p class="text-5xl md:text-6xl font-extrabold text-cc-green mb-2 counter-value">0</p>
                    <p class="text-lg font-medium content-heading">Tests Processed</p>
                </div>

                <div class="glass-card p-6" data-aos="zoom-in" data-aos-delay="300" data-target="500" data-prefix="" data-suffix="+">
                    <p class="text-5xl md:text-6xl font-extrabold text-cc-blue-light mb-2 counter-value">0</p>
                    <p class="text-lg font-medium content-heading">Vaccinations Done</p>
                </div>

                <div class="glass-card p-6" data-aos="zoom-in" data-aos-delay="500" data-target="99" data-prefix="" data-suffix="%">
                    <p class="text-5xl md:text-6xl font-extrabold text-cc-red-light mb-2 counter-value">0</p>
                    <p class="text-lg font-medium content-heading">System Uptime</p>
                </div>

                <div class="glass-card p-6" data-aos="zoom-in" data-aos-delay="700" data-target="75" data-prefix="" data-suffix="+">
                    <p class="text-5xl md:text-6xl font-extrabold text-cc-green mb-2 counter-value">0</p>
                    <p class="text-lg font-medium content-heading">Partner Hospitals</p>
                </div>
            </div>
        </div>
    </section>


    <section id="how-it-works" class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                Simple Steps to <span class="text-cc-blue-light">Safety</span>
            </h2>

            <div class="relative grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

                <div class="absolute hidden md:block w-full h-1 bg-cc-green/30 top-[10%] left-0 z-0" data-aos="zoom-in" data-aos-delay="100"></div>

                <div class="glass-card p-6 z-10 bg-opacity-70" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-full bg-cc-green flex items-center justify-center mb-4 text-cc-dark text-3xl font-extrabold shadow-lg">1</div>
                    <h4 class="text-xl font-bold mb-2 content-heading">Book Appointment</h4>
                    <p class="text-sm content-text mt-auto">Select your service (Test/Vaccine) and preferred Hospital/Lab instantly.</p>
                </div>

                <div class="glass-card p-6 z-10 bg-opacity-70" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 rounded-full bg-cc-green flex items-center justify-center mb-4 text-cc-dark text-3xl font-extrabold shadow-lg">2</div>
                    <h4 class="text-xl font-bold mb-2 content-heading">Visit Center</h4>
                    <p class="text-sm content-text mt-auto">Arrive on time with your booking confirmation ID for quick processing.</p>
                </div>

                <div class="glass-card p-6 z-10 bg-opacity-70" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 rounded-full bg-cc-green flex items-center justify-center mb-4 text-cc-dark text-3xl font-extrabold shadow-lg">3</div>
                    <h4 class="text-xl font-bold mb-2 content-heading">Receive Result</h4>
                    <p class="text-sm content-text mt-auto">Get secure, instant access to your test results or vaccination status online.</p>
                </div>

                <div class="glass-card p-6 z-10 bg-opacity-70" data-aos="fade-up" data-aos-delay="800">
                    <div class="w-16 h-16 rounded-full bg-cc-green flex items-center justify-center mb-4 text-cc-dark text-3xl font-extrabold shadow-lg">4</div>
                    <h4 class="text-xl font-bold mb-2 content-heading">Stay Protected</h4>
                    <p class="text-sm content-text mt-auto">Use your digital history for verification and managing your health profile.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="security" class="py-16 md:py-24 relative z-10 bg-cc-dark/70 border-t border-b border-white/10">
        <div class="container mx-auto px-6 max-w-6xl">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                Secure & <span class="text-cc-red-light">Reliable</span> Platform
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="glass-card p-6 text-center" data-aos="fade-right" data-aos-delay="100">
                    <i class="fas fa-lock text-5xl text-cc-blue-light mb-4"></i>
                    <h3 class="text-2xl font-bold content-heading mb-2">End-to-End Encryption</h3>
                    <p class="text-sm content-text">All patient data and test results are protected using advanced 256-bit encryption protocols.</p>
                </div>

                <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-fingerprint text-5xl text-cc-green mb-4"></i>
                    <h3 class="text-2xl font-bold content-heading mb-2">Role-Based Access</h3>
                    <p class="text-sm content-text">Only authorized personnel (Patient, Hospital, Admin) can view relevant medical records.</p>
                </div>

                <div class="glass-card p-6 text-center" data-aos="fade-left" data-aos-delay="100">
                    <i class="fas fa-history text-5xl text-cc-red-light mb-4"></i>
                    <h3 class="text-2xl font-bold content-heading mb-2">Audit Logging</h3>
                    <p class="text-sm content-text">Every action is tracked and logged, ensuring full transparency and traceability in the system.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="features" class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6 max-w-6xl">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                Why <span class="text-cc-green">COVID Care</span>?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                <div class="space-y-6">
                    <div class="glass-card p-6 flex items-start space-x-4" data-aos="fade-right" data-aos-delay="100">
                        <i class="fas fa-clock text-4xl text-cc-green flex-shrink-0 mt-1"></i>
                        <div>
                            <h4 class="text-2xl font-bold content-heading">Real-Time Booking</h4>
                            <p class="content-text">Check real-time availability of slots at any partner hospital or lab and book instantly.</p>
                        </div>
                    </div>
                    
                    <div class="glass-card p-6 flex items-start space-x-4" data-aos="fade-right" data-aos-delay="300">
                        <i class="fas fa-mobile-alt text-4xl text-cc-blue-light flex-shrink-0 mt-1"></i>
                        <div>
                            <h4 class="text-2xl font-bold content-heading">Digital Health Passport</h4>
                            <p class="content-text">Carry your complete vaccination and test history on your phone, easily verifiable.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="glass-card p-6 flex items-start space-x-4" data-aos="fade-left" data-aos-delay="100">
                        <i class="fas fa-chart-line text-4xl text-cc-red-light flex-shrink-0 mt-1"></i>
                        <div>
                            <h4 class="text-2xl font-bold content-heading">Integrated Reporting</h4>
                            <p class="content-text">Hospitals instantly update results to the system, minimizing delays and paperwork.</p>
                        </div>
                    </div>

                    <div class="glass-card p-6 flex items-start space-x-4" data-aos="fade-left" data-aos-delay="300">
                        <i class="fas fa-headset text-4xl text-cc-green flex-shrink-0 mt-1"></i>
                        <div>
                            <h4 class="text-2xl font-bold content-heading">24/7 Support</h4>
                            <p class="content-text">Dedicated support team available to assist with booking, reports, and technical issues.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-12" data-aos="fade-up">
                COVID-19 <span class="text-cc-red-light">Advisory</span>
            </h2>
            <div class="glass-card p-10 max-w-4xl mx-auto border-t-4 border-cc-red-light" data-aos="zoom-in" data-aos-delay="200">
                <h3 class="text-2xl font-bold content-heading mb-4">Protect Yourself and Others</h3>
                <ul class="custom-list text-lg content-text">
                    <li>**Get Vaccinated:** Ensure you have completed all recommended doses for maximum immunity.</li>
                    <li>**Practice Good Hygiene:** Wash hands frequently or use an alcohol-based sanitizer.</li>
                    <li>**Wear a Mask:** Especially in crowded or indoor settings where ventilation is poor.</li>
                    <li>**Seek Testing:** If you feel symptoms, book a test immediately through our system.</li>
                </ul>
                <p class="text-sm italic text-muted mt-6"> *Source: Guidelines issued by the Ministry of Health and Family Welfare (Simulated for Demo). </p>
            </div>
        </div>
    </section>

    <section id="partners" class="py-16 md:py-24 relative z-10 bg-cc-dark/70 border-t border-b border-white/10">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                Our Trusted <span class="text-cc-blue-light">Partners</span>
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="100" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">City Hospital</p>
                </div>

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="200" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">MediLab</p>
                </div>

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">Trust Clinic</p>
                </div>

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">Health First</p>
                </div>

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">Global Diagnostics</p>
                </div>

                <div class="glass-card p-4 flex items-center justify-center h-24" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="600">
                    <p class="text-xl font-bold text-cc-green">Apex Care</p>
                </div>

            </div>
        </div>
    </section>

    <section id="testimonials" class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                What Our Users <span class="text-cc-green">Say</span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="glass-card p-8 border-l-4 border-cc-green" data-aos="fade-up-right" data-aos-delay="100">
                    <p class="text-xl italic content-text mb-4">"The fastest and most secure way to book my vaccine. The digital certificate was instantly available. Highly recommend!"</p>
                    <div class="flex items-center">
                        <i class="fas fa-user-circle text-4xl text-cc-blue-light mr-3"></i>
                        <div>
                            <p class="font-bold content-heading">Aisha Khan</p>
                            <p class="text-sm text-muted">Patient, Karachi</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8 border-l-4 border-cc-green" data-aos="fade-up" data-aos-delay="300">
                    <p class="text-xl italic content-text mb-4">"Managing test results for hundreds of patients is now effortless. The hospital portal streamlined our entire reporting process."</p>
                    <div class="flex items-center">
                        <i class="fas fa-hospital text-4xl text-cc-blue-light mr-3"></i>
                        <div>
                            <p class="font-bold content-heading">Dr. Jamil Ahmed</p>
                            <p class="text-sm text-muted">Administrator, City Hospital</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8 border-l-4 border-cc-green" data-aos="fade-up-left" data-aos-delay="500">
                    <p class="text-xl italic content-text mb-4">"The system is incredibly easy to navigate and highly reliable. A great digital solution for public health."</p>
                    <div class="flex items-center">
                        <i class="fas fa-user-shield text-4xl text-cc-blue-light mr-3"></i>
                        <div>
                            <p class="font-bold content-heading">Mr. Omar Farooq</p>
                            <p class="text-sm text-muted">IT Auditor, Health Dept.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-16 md:py-24 relative z-10">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-4xl md:text-5xl font-bold text-center content-heading mb-16" data-aos="fade-up">
                Need Help? <span class="text-cc-red-light">Contact Us</span>
            </h2>
            <div  class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

                <div  class="glass-card p-6" data-aos="fade-down" data-aos-delay="100">
                    <i class="fas fa-phone-alt text-4xl text-cc-green mb-3"></i>
                    <h4 class="text-xl font-bold content-heading">Call Support</h4>
                    <p class="text-lg text-cc-green font-semibold">111-COVID-CARE</p>
                    <p class="text-sm text-muted">Available 24/7</p>
                </div>

                <div class="glass-card p-6" data-aos="fade-down" data-aos-delay="300">
                    <i class="fas fa-envelope text-4xl text-cc-blue-light mb-3"></i>
                    <h4 class="text-xl font-bold content-heading">Email Support</h4>
                    <p class="text-lg text-cc-green font-semibold">support@covidcare.pk</p>
                    <p class="text-sm text-muted">Response within 4 hours</p>
                </div>

                <div class="glass-card p-6" data-aos="fade-down" data-aos-delay="500">
                    <i class="fas fa-map-marker-alt text-4xl text-cc-red-light mb-3"></i>
                    <h4 class="text-xl font-bold content-heading">Locate Center</h4>
                    <a href="./contact.php #ss">
                        <p class="text-lg text-cc-green font-semibold">Find Nearest Lab</p>
                    </a>

                    <p class="text-sm text-muted">See partner locations</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 relative z-10 text-center bg-cc-green/20">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl md:text-5xl font-bold content-heading mb-6" data-aos="fade-up">
                Ready to Take the Next Step?
            </h2>
            <p class="text-xl mb-10 content-text max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                Join thousands of users managing their health digitally. Secure your booking in minutes.
            </p>
            <a href="login.php?type=patient" style="font-size: 20px; padding-top:10px; padding-bottom:10px;" class="dynamic-login-btn" data-aos="zoom-in" data-aos-delay="400">
                <i class="fas fa-syringe mr-3"></i> Get Started Now
            </a>
        </div>
    </section>


   

<script src="./js/index.js"></script>

<?php include './includes/footer_1.php'; ?>
</body>

</html>