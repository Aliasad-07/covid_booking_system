  // JS for Mobile Menu Toggle (Unchanged)
  const btn = document.getElementById("menu-btn");
  const menu = document.getElementById("menu");
  btn.addEventListener("click", () => {
      // Toggle the hidden class to show/hide the menu
      menu.classList.toggle("hidden");
      // Optionally, change the icon from bars to close (or vice versa)
      const icon = btn.querySelector('i');
      if (menu.classList.contains('hidden')) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
      } else {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
      }
  });

  function validateContactForm() {
    // Form field values
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();

    // Error message elements
    const nameError = document.getElementById('nameError');
    const emailError = document.getElementById('emailError');
    const messageError = document.getElementById('messageError');

    // Reset all errors
    let isValid = true;
    nameError.style.display = 'none';
    emailError.style.display = 'none';
    messageError.style.display = 'none';

    // --- 1. Full Name Validation ---
    // Requirements: No numbers, Min 2 chars, Must contain 1 capital letter
    const nameRegex = /^[A-Za-z\s]{2,}$/; // Only letters and spaces, min 2 chars
    const hasCapital = /[A-Z]/.test(name);
    const hasNumber = /\d/.test(name);

    if (!nameRegex.test(name) || name.length < 2 || !hasCapital || hasNumber) {
        nameError.style.display = 'block';
        nameError.textContent = "Name must be min 2 chars, contain a capital letter, and cannot contain numbers.";
        isValid = false;
    }

    // --- 2. Email Validation ---
    // Requirements: Standard email format (using a robust regex)
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (!emailRegex.test(email)) {
        emailError.style.display = 'block';
        isValid = false;
    }

    // --- 3. Message Validation ---
    // Requirements: Minimum 1 word (check if it's not empty and not just whitespace)
    // Using /\S+/ to check for at least one non-whitespace character
    if (message.length === 0 || !/\S+/.test(message)) {
        messageError.style.display = 'block';
        messageError.textContent = "Message must contain at least one word.";
        isValid = false;
    }

    return isValid; // Agar isValid false hai, toh form submit nahi hoga
}


 // Function to add a message
 function addMessage(sender, text) {
    const messages = document.getElementById('chatbot-messages');

    const wrapper = document.createElement('div');
    wrapper.classList.add('message', sender);

    const messageDiv = document.createElement('div');
    messageDiv.classList.add(sender === 'bot' ? 'bot-message' : 'user-message');
    
    // Custom style for user message 'jkh' (if needed for screenshot match)
    if (sender === 'user' && text === 'jkh') {
        messageDiv.style.cssText = "background-color: #f7f7f7; color: #333; max-width: fit-content; padding: 6px 10px; border-radius: 12px; margin-right: 0; box-shadow: none; font-size: 14px;";
    }

    messageDiv.innerHTML = text;

    // Add robot badge for bot messages
    if (sender === 'bot') {
        const badge = document.createElement('div');
        badge.classList.add('message-badge');
        badge.innerHTML = '<i class="fas fa-comment-dots"></i>';
        wrapper.appendChild(badge);
    }

    wrapper.appendChild(messageDiv);

    messages.appendChild(wrapper);
    messages.scrollTop = messages.scrollHeight;
}

// Typing Indicator Functions
function showTypingIndicator() {
    const messages = document.getElementById('chatbot-messages');

    if (document.querySelector('.typing-indicator-wrapper')) return;

    const wrapper = document.createElement('div');
    wrapper.classList.add('message', 'bot', 'typing-indicator-wrapper');

    const badge = document.createElement('div');
    badge.classList.add('message-badge');
    badge.innerHTML = '<i class="fas fa-comment-dots"></i>';

    const typingDiv = document.createElement('div');
    typingDiv.classList.add('bot-message');
    typingDiv.style.width = '50px';
    typingDiv.style.textAlign = 'center';
    typingDiv.innerHTML = `<span id="dots" style="font-size: 20px; line-height: 0;">&middot;&middot;&middot;</span>`;


    wrapper.appendChild(badge);
    wrapper.appendChild(typingDiv);

    messages.appendChild(wrapper);
    messages.scrollTop = messages.scrollHeight;
}

function hideTypingIndicator() {
    const wrapper = document.querySelector('.typing-indicator-wrapper');
    if (wrapper) wrapper.remove();
}

// Type Bot Reply Function
function typeReply(text, quickReplies = []) {
    const messages = document.getElementById('chatbot-messages');
    let i = 0;
    let current = '';

    const wrapper = document.createElement('div');
    wrapper.classList.add('message', 'bot');

    const badge = document.createElement('div');
    badge.classList.add('message-badge');
    badge.innerHTML = '<i class="fas fa-comment-dots"></i>';

    const replyDiv = document.createElement('div');
    replyDiv.classList.add('bot-message');
    replyDiv.innerHTML = "";

    wrapper.appendChild(badge);
    wrapper.appendChild(replyDiv);
    messages.appendChild(wrapper);

    const interval = setInterval(() => {
        if (i < text.length) {
            current += text.charAt(i);
            replyDiv.innerHTML = current;
            i++;
            messages.scrollTop = messages.scrollHeight;
        } else {
            clearInterval(interval);
            if (quickReplies.length > 0) {
                let qrHtml = '<div style="margin-top: 10px; display:flex; flex-wrap:wrap; gap:5px;">';
                quickReplies.forEach(qr => {
                    qrHtml += `<button class="quick-reply-btn" onclick="sendQuickReply('${qr.replace(/'/g, "\\'")}')" style="background-color: #f1f1f1; border: 1px solid #ddd; padding: 5px 10px; border-radius: 15px; font-size: 13px; cursor: pointer; color: #333; transition: all 0.2s;">${qr}</button>`;
                });
                qrHtml += '</div>';
                replyDiv.innerHTML += qrHtml;
            }
            messages.scrollTop = messages.scrollHeight;
        }
    }, 25);
}

// Function to send Quick Reply
function sendQuickReply(msg) {
    document.getElementById('user-input').value = msg;
    sendMessage();
}


// === UPDATED: Chatbot Toggle Function with WhatsApp Logic ===
function toggleChatbot() {
    const bot = document.getElementById('chatbot');
    const toggle = document.getElementById('chatbot-toggle');
    
    // WhatsApp floating icon ko target karein. 
    // ID ko 'whatsapp-float' se badal dein agar aapka ID alag hai.
    const whatsappIcon = document.getElementById('whatsapp-float'); 

    // Emoji box ko band karna behtar hai
    document.getElementById('emoji-picker-box').style.display = 'none';


    if (bot.style.display === 'flex') {
        // Chatbot open hai, band karo
        bot.style.display = 'none';
        toggle.style.display = 'flex';
        toggle.innerHTML = '<i class="fas fa-robot"></i>';
        
        // WhatsApp Icon ko dobara dikhao (if it exists)
        if (whatsappIcon) {
            whatsappIcon.style.display = 'flex'; // Ya 'block'
        }

    } else {
        // Chatbot band hai, kholo
        bot.style.display = 'flex';
        toggle.style.display = 'none';
        
        // WhatsApp Icon ko chhipao (if it exists)
        if (whatsappIcon) {
            whatsappIcon.style.display = 'none'; 
        }

        // Reset initial message on open
        document.getElementById('chatbot-messages').innerHTML = `
            <div class="message bot">
                <div class="message-badge"><i class="fas fa-comment-dots"></i></div>
                <div class="bot-message">I am here for your Help Tell me what do you want to ask.</div>
            </div>
        `;
        document.getElementById('chatbot-messages').scrollTop = document.getElementById('chatbot-messages').scrollHeight;
    }
}
// === END OF UPDATED TOGGLE FUNCTION ===


// Emoji Picker Toggle Function
function toggleEmojiBox() {
    const emojiBox = document.getElementById('emoji-picker-box');

    if (emojiBox.style.display === 'none') {
        emojiBox.style.display = 'block';
    } else {
        emojiBox.style.display = 'none';
    }
}

// Main Send Message Function
function sendMessage() {
    const input = document.getElementById('user-input');
    const message = input.value.trim();
    if (message === '') return;

    addMessage('user', message);
    input.value = '';

    showTypingIndicator();

    const replyObject = getDynamicAction(message);

    const replyText = replyObject.text;
    const quickReplies = replyObject.qr || [];

    setTimeout(() => {
        hideTypingIndicator();
        typeReply(replyText, quickReplies);
    }, 1200);
}


// Bot Static Replies Logic
function getBotReply(msg) {
    msg = msg.toLowerCase().trim();

    let coreQR = ['Website Pages', 'Our Modules', 'Book Appointment', 'WhatsApp Support'];

    // --- 1. GREETINGS & THANKS ---
    if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey')) {
        return {
            text: 'Hello! 👋 I am your **COVID Care Website Assistant**. I can guide you through our **Modules, Services (Test & Vaccination)**, and essential pages (Guidelines, Contact).',
            qr: coreQR
        };
    } else if (msg.includes('thanks') || msg.includes('thank you')) {
        return {
            text: 'You are most welcome! Stay safe. Let me know if you need any other assistance. 😊',
            qr: coreQR
        };
    }

    // --- 2. WEBSITE PAGES ---
    else if (msg.includes('website pages') || msg.includes('page')) {
        return {
            text: 'Which page would you like information on? We have **Guidelines, About, Privacy&Policy, and Contact Us** pages.',
            qr: ['Guidelines Page', 'About Page', 'P&P Page', 'Contact Page']
        };
    }

    // --- 3. WHATSAPP SUPPORT ---
    else if (msg.includes('whatsapp') || msg.includes('chat now') || msg.includes('contact')) {
        return {
            text: `You can contact us instantly on **WhatsApp**! Our official number is: **03310224219**. Click below to start a chat.`,
            qr: ['Open WhatsApp Chat', 'Call Support']
        };
    }

    // --- 4. FALLBACK ---
    else {
        const fallback = [
            'I apologize, I didn\'t quite understand that. Could you please type **"Modules"**, **"Appointment"**, or **"WhatsApp"**? 💡',
            'I am here to guide you through the website. Ask about our services or pages! 😊',
        ];
        return {
            text: fallback[Math.floor(Math.random() * fallback.length)],
            qr: coreQR
        };
    }
}

// Dynamic Action/Flow Logic (The main brain)
function getDynamicAction(msg) {
    msg = msg.toLowerCase().trim();

    // 1. MODULES
    if (msg.includes('our modules') || msg.includes('module')) {
        return {
            text: 'Our website features three main modules: **1. Patient, 2. Hospital, and 3. Admin**. Which module would you like details on?',
            qr: ['Admin Module Info', 'Hospital Module Info', 'Patient Module Info']
        };
    } else if (msg.includes('admin module info') || msg.includes('admin')) {
        return {
            text: 'The **Admin Module** oversees the entire system. Admin manages user verification, system settings, and global data analytics. **Access is strictly restricted.** 🖥️',
            qr: ['Hospital Registration Process', 'View Patient Module']
        };
    } else if (msg.includes('hospital module info') || msg.includes('hospital') || msg.includes('register')) {
        if (msg.includes('register')) {
            return {
                text: 'The first step for Hospital registration is **approval from the Admin Module**. After registration, the Hospital adds **Vaccine Stock** and **Services** (Test/Vaccination).',
                qr: ['Add Vaccine Stock', 'What is Patient Module?']
            };
        }
        return {
            text: 'The **Hospital Module** allows registered hospitals to **approve appointments**, update **Test/Vaccination status**, and manage their **vaccine stock/services**.',
            qr: ['Hospital Registration Process', 'Manage Vaccine Stock']
        };
    } else if (msg.includes('patient module info') || msg.includes('patient')) {
        return {
            text: 'The **Patient Module** is for users to **book appointments** for COVID Test or Vaccination, view their **report status**, and manage their profile.',
            qr: ['Book COVID Test', 'Book Vaccination', 'How to Download Report?']
        };
    }

    // 2. SERVICES & APPOINTMENT FLOW
    else if (msg.includes('book appointment') || msg.includes('test') || msg.includes('vaccination')) {
        return {
            text: 'Which service would you like to book an appointment for? **1. COVID Test** or **2. COVID Vaccination**?',
            qr: ['Book COVID Test', 'Book COVID Vaccination', 'Check All Prices']
        };
    } else if (msg.includes('book covid test') || msg.includes('covid test')) {
        return {
            text: 'For the COVID Test: Go to the **Patient Module**, choose a date and hospital. The hospital will approve and update your status.',
            qr: ['Check Test Fees', 'Check Appointment Status']
        };
    } else if (msg.includes('book covid vaccination') || msg.includes('vaccination')) {
        return {
            text: 'For Vaccination: In the **Patient Module**, check the available **vaccine name** and **stock**, then book your appointment. Hospital approval is required.',
            qr: ['Vaccine Price List', 'How to check status?']
        };
    }

    // 3. PRICING & REPORT DETAILS
    else if (msg.includes('check test fees') || msg.includes('testing fee') || msg.includes('test rates')) {
        return {
            text: `COVID Test Fees vary by hospital:
            <br>• **Aga Khan Hospital:** PKR 1000
            <br>• **Saifee Hospital:** PKR 500
            <br>• **Hamdard Hospital:** Free of Cost (Community Service)
            <br><br>Choose your desired hospital in the Patient Module to book.`,
            qr: ['Vaccine Price List', 'How to book a test?']
        };
    } else if (msg.includes('vaccine price list') || msg.includes('vaccine rates') || msg.includes('check all prices')) {
        return {
            text: `All registered hospitals follow these standard vaccination rates (per dose):
            <br>• **Pfizer:** PKR 6000
            <br>• **Moderna:** PKR 4500
            <br>• **Covidsheild:** PKR 3300
            <br>• **Sinopharm:** PKR 2500`,
            qr: ['Check Test Fees', 'Book an Appointment']
        };
    } else if (msg.includes('check appointment status') || msg.includes('report download') || msg.includes('how to get report')) {
        return {
            text: `After booking, the hospital will **Approve** the appointment and conduct the service. Once the result (Test/Vaccination) is **updated by the hospital**, you can log into the **Patient Module** and **download your official report** (e.g., test result or vaccination card).`,
            qr: ['Patient Module Info', 'I need my report']
        };
    }

    // 4. WEBSITE PAGES (Detail)
    else if (msg.includes('guidelines page')) {
        return {
            text: 'The **Guidelines Page** provides you with the **latest government advisories**, testing protocols, and safety measures. This page is updated regularly.',
            qr: ['Latest Rules', 'Go to Guidelines Page']
        };
    } else if (msg.includes('about page')) {
        return {
            text: 'On the **About Page**, you can read about our company\'s **mission, vision**, and the **objective** behind creating this health platform.',
            qr: ['Our Mission', 'Go to About Page']
        };
    } else if (msg.includes('p&p page') || msg.includes('privacy')) {
        return {
            text: 'The **Privacy & Policy Page** details how we collect, use, and protect your **personal data**. We take data security very seriously.',
            qr: ['Data Security Info', 'Go to P&P Page']
        };
    } else if (msg.includes('contact page')) {
        return {
            text: 'The **Contact Us Page** will provide our **office address, official email ID**, and phone support timings. You can also send us a direct message through the form.',
            qr: ['WhatsApp Support', 'Call Support']
        };
    }


    // 5. FALLBACK
    return getBotReply(msg);
}

// DOM Loaded Events (Initialization & Event Handlers)
document.addEventListener('DOMContentLoaded', function() {

    // File Picker Logic
    const fileInput = document.getElementById('file-upload');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const fileName = e.target.files[0].name;
                const message = `Attachment selected: ${fileName}`;
                document.getElementById('user-input').value = message;
            }
        });
    }


    // Enter Key Logic for sending message
    const input = document.getElementById('user-input');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    // Set initial toggle button icon
    const toggle = document.getElementById('chatbot-toggle');
    toggle.innerHTML = '<i class="fas fa-robot"></i>';
});