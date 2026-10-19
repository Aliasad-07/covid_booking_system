<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Get In Touch | COVID Care System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <link rel="stylesheet" href="./css/contact.css">


    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cc-green': '#10b981',
                        /* Emerald 500 */
                        'cc-dark': '#0d1117',
                        'cc-blue-light': '#3b82f6',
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
            <a href="about.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="500">About Us</a>
            <a href="privacy.php" class="text-gray-300 hover:text-cc-green transition duration-300 font-medium nav-link" data-aos="fade-down" data-aos-duration="600" data-aos-delay="600">Privacy Policy</a>
            <a href="contact.php" class="text-cc-green border-b-2 border-cc-green font-semibold transition duration-300 nav-link active" data-aos="fade-down" data-aos-duration="600" data-aos-delay="700">Contact Us</a>
            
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

    <?php
    $status = $_GET['status'] ?? '';
    if ($status === 'success') {
        echo '<div class="container mx-auto px-6 mb-8 p-4 bg-cc-green text-white rounded-lg shadow-lg text-center font-bold" data-aos="zoom-in">
               Your message has been sent safely! We will contact you soon. Thank you.

              </div>';
    } elseif ($status === 'error') {
        echo '<div class="container mx-auto px-6 mb-8 p-4 bg-red-600 text-white rounded-lg shadow-lg text-center font-bold" data-aos="zoom-in">
               An error occurred while sending your message. Please send it directly to **[support@covidcare.com](mailto:support@covidcare.com)**.

              </div>';
    }
?>

    <section class="contact-hero-bg text-white py-20 md:py-24">
        <div class="container mx-auto px-6 text-center"
            data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 leading-tight text-cc-green">
                Contact Our Support Team
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-4xl mx-auto text-gray-300">
                Have a question about booking, results, or technical support? We're here to help.
            </p>
        </div>
    </section>

    <main class="container mx-auto px-6 py-16">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <div class="lg:col-span-2 glass-card p-8 shadow-2xl"
                data-aos="fade-right" data-aos-duration="1000" data-aos-once="true" data-aos-delay="200">
                <h2 class="text-3xl font-bold text-white mb-6 border-b-2 border-white/10 pb-2">
                    Send Us a Message
                </h2>
                <form action="submit_contact.php" method="POST" class="space-y-6" onsubmit="return validateContactForm()">

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Full Name</label>
                        <input type="text" id="name" name="name"
                            class="form-input mt-1 block w-full px-4 py-2 border rounded-md focus:outline-none placeholder-gray-500">
                        <p id="nameError" class="error-message">Name must be at least 2 characters, contain a capital letter, and cannot contain numbers.</p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email Address</label>
                        <input type="email" id="email" name="email"
                            class="form-input mt-1 block w-full px-4 py-2 border rounded-md focus:outline-none placeholder-gray-500">
                        <p id="emailError" class="error-message">Please enter a valid email address (e.g., example@domain.com).</p>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-300 mb-1">Subject</label>
                        <select id="subject" name="subject"
                            class="form-input mt-1 block w-full px-4 py-2 border rounded-md focus:outline-none">
                            <option value="" class="bg-cc-dark text-gray-300">-- Select Query Type --</option>
                            <option value="Booking Support" class="bg-cc-dark text-gray-300">Booking Support</option>
                            <option value="Result Inquiry" class="bg-cc-dark text-gray-300">Test Result Inquiry</option>
                            <option value="Technical Issue" class="bg-cc-dark text-gray-300">Technical Support</option>
                            <option value="Hospital Enrolment" class="bg-cc-dark text-gray-300">Hospital Enrolment</option>
                            <option value="General Inquiry" class="bg-cc-dark text-gray-300">General Inquiry</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-1">Your Message</label>
                        <textarea id="message" name="message" rows="5"
                            class="form-input mt-1 block w-full px-4 py-2 border rounded-md focus:outline-none"></textarea>
                        <p id="messageError" class="error-message">Message must contain at least one word.</p>
                    </div>

                    <div>
                        <button type="submit" class="w-full py-3 px-4 border border-transparent rounded-full shadow-lg text-lg font-bold text-cc-dark bg-cc-green hover:bg-white hover:text-cc-green transition duration-300 transform hover:scale-[1.01]">
                            <i class="fas fa-paper-plane mr-2"></i> Submit Inquiry
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-1 space-y-12">

                <div class="glass-card glass-card-hover p-8 shadow-2xl border-l-4 border-cc-green"
                    data-aos="fade-up" data-aos-duration="1000" data-aos-once="true" data-aos-delay="400">
                    <h3 class="text-2xl font-bold mb-4 text-cc-green">Quick Contact Info</h3>
                    <ul class="space-y-5">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-cc-green mt-1 mr-3 text-xl flex-shrink-0"></i>
                            <div>
                                <strong class="block text-white">Head Office</strong>
                                <span class="text-gray-400 text-sm">Block A, Digital Health Tower, Sector 14, City, Country</span>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone-alt text-cc-green mt-1 mr-3 text-xl flex-shrink-0"></i>
                            <div>
                                <strong class="block text-white">Phone Support</strong>
                                <a href="tel:+1234567890" class="text-gray-400 hover:text-cc-green transition duration-300">+1 (234) 567-890</a>
                            </div>
                        </li>
                        <li id="ss" class="flex items-start">
                            <i class="fas fa-envelope text-cc-green mt-1 mr-3 text-xl flex-shrink-0"></i>
                            <div>
                                <strong class="block text-white">Email Support</strong>
                                <a href="mailto:support@covidcare.com" class="text-gray-400 hover:text-cc-green transition duration-300">support@covidcare.com</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="glass-card glass-card-hover p-6 shadow-xl"
                    data-aos="fade-up" data-aos-duration="1000" data-aos-once="true" data-aos-delay="600">
                    <h3 class="text-2xl font-bold text-white mb-4">Find Us</h3>

                    <div class="h-64 w-full rounded-lg overflow-hidden border border-white/20">

                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d28945.207928540625!2d67.01414862191606!3d24.926925688059782!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1saptech%20computer%20education%20north%20nazimabad%20center%20karachi!5e0!3m2!1sen!2s!4v1759478728198!5m2!1sen!2s"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Office Location Map">
                        </iframe>

                    </div>
                </div>
            </div>
        </div>

    </main>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            offset: 120, // default offset
            delay: 0, // default delay
            duration: 800, // values from 0 to 3000, with step 50ms
            easing: 'ease-in-out', // default easing for AOS animations
            once: true, // only animate once on scroll
        });
    </script>


 <!-- WhatsApp Floating Button -->
 <a href="https://wa.me/923310224219?text=Hello%20Covid%20Care%2C%20I%20need%20help%20."
        class="whatsapp-float" id="whatsapp-float"
        target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
            alt="Chat on WhatsApp">
    </a>

   

<div id="chatbot">
    <div id="chatbot-header">
        <div class="center-control">
            <i class="fas fa-comment-dots"></i>
            Text Support
        </div>

        <div class="right-controls">
            <i class="fas fa-times close-btn cursor-pointer" onclick="toggleChatbot()"></i>
        </div>
    </div>

    <div id="chatbot-messages">
        <div class="message bot">
            <div class="message-badge"><i class="fas fa-comment-dots"></i></div>
            <div class="bot-message">I am here for your Help Tell me what do you want to ask.</div>
        </div>

        <div id="typing-indicator" style="display: none; color: #666; margin: 8px 0;">
            <span id="dots">...</span>
        </div>
    </div>

    <div id="emoji-picker-box"
        style="display: none; padding: 10px; background-color: #fff; border-top: 1px solid #eee; position: absolute; bottom: 50px; right: 20px; width: 250px; border-radius: 8px; box-shadow: 0 -4px 10px rgba(0,0,0,0.15); z-index: 100;">

        <div
            style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 5px; margin-bottom: 10px; border-bottom: 1px solid #eee;">
            <span style="font-weight: bold; color: #333;">Emoji Panel</span>
            <i class="fas fa-times" onclick="toggleEmojiBox()"
                style="cursor: pointer; color: #999; font-size: 16px;"></i>
        </div>

        <div style="font-size: 24px; cursor: pointer;">
            😀 😃 😄 😁 😆 😅 😂 🤣 😊 😇
        </div>
        <div style="font-size: 24px; cursor: pointer; margin-top: 5px;">
            🙂 🙃 😉 😌 😍 🥰 😘 😗 😙 😚
        </div>
        <div style="font-size: 24px; cursor: pointer; margin-top: 5px;">
            😴 😫 😩 😨 😰 😥 😢 😭 🥺
        </div>
        <div style="font-size: 12px; color: #999; margin-top: 10px; text-align: center;">
            (Click an emoji to insert it)
        </div>
    </div>

    <div id="chatbot-input">
        <label for="file-upload" class="file-picker-label">
            <i class="fas fa-plus"></i>
        </label>
        <input type="file" id="file-upload" style="display: none;" multiple />
        <input type="text" id="user-input" placeholder="Write a message..." />
        <i class="fas fa-smile smile-icon" onclick="toggleEmojiBox()"></i>
        <button onclick="sendMessage()"><i class="fas fa-arrow-up"></i></button>
    </div>

    <div id="chatbot-footer">
        Powered by <span style="color:#ff6600; font-weight:bold;">Covid Care</span>
    </div>
</div>

<button id="chatbot-toggle" onclick="toggleChatbot()">
    <i class="fas fa-robot"></i>
</button>


<script src="./js/contact.js"></script>



<?php include './includes/footer_1.php'?>



</body>

</html>