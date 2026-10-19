<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVID-19 Safety Guidelines | COVID Care System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="./css/guidline.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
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
                       
                        'cc-dark': '#0d1117',
                        'cc-blue-light': '#3b82f6',
                        'cc-red-light': '#ef4444',
                        'cc-orange': '#f97316',
                        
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
            <a href="guidline.php" class="text-cc-green border-b-2 border-cc-green font-semibold transition duration-300 nav-link active" data-aos="fade-down" data-aos-duration="600" data-aos-delay="400">Guidelines</a>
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



    

    <div class="pt-28"></div>

    <section class="hero-bg-guidelines text-white py-16 md:py-24" data-aos="fade-down" data-aos-duration="800">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 leading-tight text-cc-green">
                COVID-19 Safety Guidelines
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-4xl mx-auto text-gray-300">
                Your comprehensive guide to staying safe, getting vaccinated, and managing isolation protocols.
            </p>
        </div>
    </section>

    <main class="container mx-auto px-6 py-16">

        <section class="mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-white mb-10 border-b-4 border-cc-green inline-block pb-2"
                data-aos="fade-right">
                <i class="fas fa-hand-sparkles mr-3 text-cc-green"></i>Essential Protection
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="glass-card p-8 text-center hover:scale-100" data-aos="zoom-in" data-aos-delay="200"> <i
                        class="fas fa-head-side-mask text-5xl text-cc-blue-light mb-5"></i>
                    <h3 class="text-2xl font-semibold mb-3 text-white">Wear a Mask</h3>
                    <p class="text-gray-300">Always use a well-fitting mask in public, covering both your nose and mouth
                        completely.</p>
                </div>

                <div class="glass-card p-8 text-center hover:scale-100" data-aos="zoom-in" data-aos-delay="400">
                    <i class="fas fa-social-distance text-5xl text-cc-red-light mb-5"></i>
                    <h3 class="text-2xl font-semibold mb-3 text-white">Maintain Distance</h3>
                    <p class="text-gray-300">Keep a safe distance of at least 6 feet (2 meters) from others, especially
                        indoors.</p>
                </div>

                <div class="glass-card p-8 text-center hover:scale-100" data-aos="zoom-in" data-aos-delay="600">
                    <i class="fas fa-hands-wash text-5xl text-cc-green mb-5"></i>
                    <h3 class="text-2xl font-semibold mb-3 text-white">Hand Hygiene</h3>
                    <p class="text-gray-300">Wash hands frequently for 20 seconds. Use an alcohol-based sanitizer when
                        soap and water aren't available.</p>
                </div>
            </div>
        </section>

        <section class="mb-16" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-4xl font-bold text-white mb-10 border-b-4 border-cc-green inline-block pb-2"
                data-aos="fade-right">
                <i class="fas fa-syringe mr-3 text-cc-green"></i>Vaccination Protocols
            </h2>

            <div class="glass-card p-8 shadow-2xl border-l-8 border-cc-green" data-aos="fade-left" data-aos-delay="400">
                <ul class="space-y-4 text-xl text-gray-200">
                    <li class="flex items-start" data-aos="fade-up" data-aos-delay="500">
                        <i class="fas fa-check-square text-cc-green mt-1 mr-4 text-2xl flex-shrink-0"></i>
                        <span>**Complete Doses:** Schedule and receive all recommended doses (primary series and boosters)
                            for optimal immunity.</span>
                    </li>
                    <li class="flex items-start" data-aos="fade-up" data-aos-delay="600">
                        <i class="fas fa-calendar-alt text-cc-green mt-1 mr-4 text-2xl flex-shrink-0"></i>
                        <span>**Stay Updated:** Adhere strictly to the time gap between doses as advised by your national
                            health regulatory bodies.</span>
                    </li>
                    <li class="flex items-start" data-aos="fade-up" data-aos-delay="700">
                        <i class="fas fa-shield-alt text-cc-green mt-1 mr-4 text-2xl flex-shrink-0"></i>
                        <span>**Booster Shots:** Regularly check eligibility for boosters to maintain robust protection
                            against new variants.</span>
                    </li>
                    <li class="flex items-start" data-aos="fade-up" data-aos-delay="800">
                        <i class="fas fa-exclamation-triangle text-cc-green mt-1 mr-4 text-2xl flex-shrink-0"></i>
                        <span>**Continued Caution:** Vaccination is a layer of defense, not a replacement for masking,
                            ventilation, and social distancing.</span>
                    </li>
                </ul>
                <div class="mt-8 text-right" data-aos="fade-up" data-aos-delay="900">
                    <a href="login.php?type=patient"
                        class="text-cc-green hover:text-white font-bold text-lg transition duration-300">
                        Book Your Appointment Now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <section data-aos="fade-up" data-aos-delay="300">
            <h2 class="text-4xl font-bold text-white mb-10 border-b-4 border-cc-green inline-block pb-2"
                data-aos="fade-right">
                <i class="fas fa-vial mr-3 text-cc-green"></i>Testing & Isolation Guidance
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <div class="glass-card p-8 shadow-lg border-l-4 border-cc-orange" data-aos="fade-right"
                    data-aos-delay="500">
                    <h3 class="text-2xl font-bold text-white mb-4"><i class="fas fa-procedures text-cc-orange mr-2"></i>
                        When to Isolate</h3>
                    <ul class="list-disc list-inside space-y-3 text-gray-300 pl-4 text-lg">
                        <li data-aos="fade-right" data-aos-delay="600">If your test result is **positive** for COVID-19
                            (PCR or RAT).</li>
                        <li data-aos="fade-right" data-aos-delay="700">If you develop **symptoms** and are awaiting test
                            confirmation.</li>
                        <li data-aos="fade-right" data-aos-delay="800">If instructed by **local health officials**
                            following close contact with a confirmed case.</li>
                    </ul>
                </div>

                <div class="glass-card p-8 shadow-lg border-l-4 border-cc-orange" data-aos="fade-left"
                    data-aos-delay="500">
                    <h3 class="text-2xl font-bold text-white mb-4"><i class="fas fa-head-side-mask text-cc-orange mr-2"></i>
                        Isolation Best Practices</h3>
                    <ul class="list-disc list-inside space-y-3 text-gray-300 pl-4 text-lg">
                        <li data-aos="fade-left" data-aos-delay="600">Remain strictly **separated** from all other
                            household members.</li>
                        <li data-aos="fade-left" data-aos-delay="700">Use a **separate room and bathroom** if available to
                            minimize transmission risk.</li>
                        <li data-aos="fade-left" data-aos-delay="800">Monitor severe symptoms (e.g., breathing difficulty)
                            and call for **emergency medical help** immediately.</li>
                    </ul>
                </div>
            </div>
        </section>

    </main>



   



    

  <script src="./js/guidline.js"></script>

  <?php include './includes/footer_1.php'?>



</body>

</html>