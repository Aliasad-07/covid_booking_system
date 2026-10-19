<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Our Mission & Vision | COVID Care System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="./css/about.css">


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
                        'cc-yellow-light': '#f59e0b',
                    }
                }
            }
        }
    </script>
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
            <a href="ai_test.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">AI Risk Test</a>
            <a href="guidline.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="400">Guidelines</a>
            <a href="about.php" class="text-cc-green border-b-2 border-cc-green font-semibold transition duration-300 nav-link active" data-aos="fade-down" data-aos-duration="600" data-aos-delay="500">About Us</a>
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

     
   

    <div class="pt-28"></div>

    <section class="about-hero-bg text-white py-24 md:py-32">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-4 leading-tight text-cc-green" data-aos="fade-up"
                data-aos-duration="1000">
                Building a Safer Community
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-4xl mx-auto text-gray-300" data-aos="fade-up"
                data-aos-duration="1000" data-aos-delay="300">
                We are a dedicated platform simplifying COVID-19 management, ensuring a transparent and secure digital
                healthcare experience for everyone.
            </p>
        </div>
    </section>

    <main class="container mx-auto px-6 py-16">

        <section class="mb-16 grid grid-cols-1 md:grid-cols-2 gap-10">

            <div class="glass-card p-8 shadow-xl border-l-4 border-cc-green" data-aos="fade-right"
                data-aos-duration="800" data-aos-once="true">
                <h2 class="text-3xl font-bold text-white mb-4 flex items-center">
                    <i class="fas fa-bullseye text-cc-green mr-3 text-2xl"></i> Our Mission
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed">
                    Our core mission is to **bridge the gap** between citizens and healthcare providers by offering an
                    intuitive, fast, and secure digital platform. We aim to eliminate complexity in managing COVID-19
                    health records, vaccine scheduling, and test result distribution, making health management effortless.
                </p>
            </div>

            <div class="glass-card p-8 shadow-xl border-l-4 border-cc-blue-light" data-aos="fade-left"
                data-aos-duration="800" data-aos-once="true" data-aos-delay="200">
                <h2 class="text-3xl font-bold text-white mb-4 flex items-center">
                    <i class="fas fa-eye text-cc-blue-light mr-3 text-2xl"></i> Our Vision
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed">
                    We envision a future where public health management is completely **digitized, transparent, and
                    effortlessly accessible** to all. Our vision is to set the global standard for digital healthcare
                    systems, ensuring national readiness for any public health crisis that may arise.
                </p>
            </div>
        </section>

        <div class="border-t border-white/10 my-12"></div>

        <section class="mb-16">
            <h2 class="text-4xl font-bold text-white text-center mb-12" data-aos="zoom-y-out" data-aos-duration="800">
                The COVID Care <span class="text-cc-green">Journey</span>
            </h2>
            <div class="relative max-w-4xl mx-auto">
                <div
                    class="border-l-4 border-cc-green/30 absolute h-full left-1/2 transform -translate-x-1/2 hidden md:block">
                </div>

                <div class="mb-8 flex justify-between items-center w-full right-timeline" data-aos="fade-up"
                    data-aos-duration="800" data-aos-offset="100">
                    <div class="order-1 w-5/12 hidden md:block"></div>
                    <div class="z-10 flex items-center order-1 bg-cc-green shadow-xl w-8 h-8 rounded-full">
                        <h1 class="mx-auto font-bold text-lg text-white">1</h1>
                    </div>
                    <div
                        class="glass-card order-1 w-full md:w-5/12 px-6 py-4 border-t-4 border-cc-green hover:scale-100">
                        <h3 class="mb-2 font-bold text-xl text-cc-green">The Idea (2020)</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-400">
                            The system was conceived during the initial lockdown, driven by the need for centralized,
                            non-chaotic management of testing and hospital resources.
                        </p>
                    </div>
                </div>

                <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline"
                    data-aos="fade-up" data-aos-duration="800" data-aos-delay="200" data-aos-offset="100">
                    <div class="order-1 w-5/12 hidden md:block"></div>
                    <div class="z-10 flex items-center order-1 bg-cc-green shadow-xl w-8 h-8 rounded-full">
                        <h1 class="mx-auto font-bold text-lg text-white">2</h1>
                    </div>
                    <div
                        class="glass-card order-1 w-full md:w-5/12 px-6 py-4 border-t-4 border-cc-green hover:scale-100">
                        <h3 class="mb-2 font-bold text-xl text-cc-green">Beta Launch & Validation (2021)</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-400">
                            We partnered with key local hospitals to test the appointment and result distribution modules,
                            focusing heavily on robust data security and user feedback.
                        </p>
                    </div>
                </div>

                <div class="mb-8 flex justify-between items-center w-full right-timeline" data-aos="fade-up"
                    data-aos-duration="800" data-aos-delay="400" data-aos-offset="100">
                    <div class="order-1 w-5/12 hidden md:block"></div>
                    <div class="z-10 flex items-center order-1 bg-cc-green shadow-xl w-8 h-8 rounded-full">
                        <h1 class="mx-auto font-bold text-lg text-white">3</h1>
                    </div>
                    <div
                        class="glass-card order-1 w-full md:w-5/12 px-6 py-4 border-t-4 border-cc-green hover:scale-100">
                        <h3 class="mb-2 font-bold text-xl text-cc-green">Scaling Up & Admin Tools (2022)</h3>
                        <p class="text-sm leading-snug tracking-wide text-gray-400">
                            Introduced the robust Admin dashboard for mass reporting, efficient hospital approvals, and
                            global system management capabilities.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div class="border-t border-white/10 my-12"></div>

        <section class="mb-16 text-center">
            <h2 class="text-4xl font-bold text-white mb-12" data-aos="zoom-out-down" data-aos-duration="800">
                Why Choose <span class="text-cc-green">COVID Care?</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">

                <div class="glass-card p-6 team-card" data-aos="flip-up" data-aos-duration="800"
                    data-aos-delay="100">
                    <i class="fas fa-lock text-5xl text-cc-blue-light mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2 text-white">Secure Data</h3>
                    <p class="text-gray-400 text-sm">Patient privacy and data integrity are non-negotiable, utilizing
                        encryption standards.</p>
                </div>

                <div class="glass-card p-6 team-card" data-aos="flip-up" data-aos-duration="800"
                    data-aos-delay="200">
                    <i class="fas fa-tachometer-alt text-5xl text-cc-yellow-light mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2 text-white">Fast Results</h3>
                    <p class="text-gray-400 text-sm">Instant, verified distribution of test results directly to your
                        secure profile.</p>
                </div>

                <div class="glass-card p-6 team-card" data-aos="flip-up" data-aos-duration="800"
                    data-aos-delay="300">
                    <i class="fas fa-hospital-user text-5xl text-cc-red-light mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2 text-white">Hospital Network</h3>
                    <p class="text-gray-400 text-sm">Integrated with a wide, verified network of approved healthcare
                        facilities.</p>
                </div>

                <div class="glass-card p-6 team-card" data-aos="flip-up" data-aos-duration="800"
                    data-aos-delay="400">
                    <i class="fas fa-mobile-alt text-5xl text-cc-green mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2 text-white">Easy to Use</h3>
                    <p class="text-gray-400 text-sm">Simple, modern, and highly intuitive interface for all users on any
                        device.</p>
                </div>
            </div>
        </section>

        <section class="glass-card p-12 rounded-xl shadow-2xl text-center border border-cc-green/20"
            data-aos="zoom-in" data-aos-duration="800" data-aos-offset="50">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-cc-green">Join the Safer Side of Healthcare</h2>
            <p class="text-lg md:text-xl mb-6 max-w-3xl mx-auto text-gray-300">
                Ready to manage your health securely and efficiently? Log in or register now to experience the future of
                digital healthcare.
            </p> 
            <a href="login.php" style="font-size: 18px;"
                class="dynamic-login-btn">
                <i class="fas fa-sign-in-alt mr-2"></i> Get Started Today
            </a>
        </section>

    </main>

    <?php include './includes/footer_1.php'?>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 120, // default offset
            delay: 0, // default delay
            duration: 800, // values from 0 to 3000, with step 50ms
            easing: 'ease-in-out', // default easing for AOS animations
            once: true, // only animate once on scroll
        });
    </script>





<script src="./js/about.js"></script>
</body>

</html>