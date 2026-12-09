<!-- FontAwesome CDN for Chat Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Highly Professional Interactive Chat Widget -->
<div id="jobconnect-chat-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 2147483647; font-family: inherit;">
    <!-- Chat Toggle Button -->
    <button onclick="toggleChatBox()" style="background-color: #0284c7; color: white; border: none; width: 55px; height: 55px; border-radius: 50%; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; font-size: 22px; transition: transform 0.2s; position: relative; z-index: 2147483647;">
        <i class="fa-solid fa-comment-dots"></i>
    </button>

    <!-- Chat Window -->
    <div id="chat-window" style="display: none; position: absolute; bottom: 70px; right: 0; width: 360px; height: 480px; background-color: #1e293b; border: 1px solid #334155; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); flex-direction: column; overflow: hidden; z-index: 2147483647;">
        <!-- Chat Header -->
        <div style="background-color: #0f172a; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="width: 10px; height: 10px; background-color: #22c55e; border-radius: 50%;"></span>
                <span style="color: #ffffff; font-weight: 600; font-size: 15px;">JobConnect Professional Support</span>
            </div>
            <button onclick="toggleChatBox()" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 16px;"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Chat Body / Messages -->
        <div id="chat-messages" style="flex: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; font-size: 14px; color: #f8fafc;">
            <div style="background-color: #334155; padding: 10px 14px; border-radius: 8px; max-width: 85%; align-self: flex-start; line-height: 1.4;">
                Hello <b><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></b>! 👋 Welcome to JobConnect. How can I assist your career or job search today?
            </div>
        </div>

        <!-- Chat Input Footer -->
        <div style="padding: 12px; background-color: #0f172a; border-top: 1px solid #334155; display: flex; gap: 8px;">
            <input type="text" id="chat-user-input" placeholder="Type your message here..." style="flex: 1; background-color: #1e293b; border: 1px solid #334155; border-radius: 6px; padding: 9px 12px; color: #fff; outline: none; font-size: 13px;" onkeypress="handleChatKeyPress(event)">
            <button onclick="sendChatMessage()" style="background-color: #0284c7; color: white; border: none; padding: 9px 14px; border-radius: 6px; cursor: pointer; font-weight: 600;"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<script>
const loggedInUserName = <?php echo json_encode($_SESSION['user_name'] ?? 'User'); ?>;

function toggleChatBox() {
    const chatWindow = document.getElementById('chat-window');
    chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
}

function handleChatKeyPress(event) {
    if (event.key === 'Enter') {
        sendChatMessage();
    }
}

function escapeHTML(text) {
    return text.replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[char];
    });
}

function addMessage(message, isUser = false) {
    const chatMessages = document.getElementById('chat-messages');
    const div = document.createElement('div');

    div.style.cssText = isUser
        ? "background:#0284c7;color:white;padding:10px 14px;border-radius:8px;max-width:85%;align-self:flex-end;word-break:break-word;line-height:1.4;"
        : "background:#334155;color:#f8fafc;padding:10px 14px;border-radius:8px;max-width:85%;align-self:flex-start;word-break:break-word;line-height:1.5;";

    div.textContent = message;

    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function getBotReply(message) {
    const msg = message.toLowerCase();

    // Suitable job / job search
    if (
        msg.includes('suitable job') ||
        msg.includes('find a job') ||
        msg.includes('find job') ||
        msg.includes('new job') ||
        msg.includes('want a job') ||
        msg.includes('search job') ||
        msg.includes('looking for job') ||
        msg.includes('job search')
    ) {
        return `To find a suitable job:

1. Open the Find Jobs page (jobs.php) and search by title, keyword or location.
2. Use Categories on the home page to narrow results.
3. Open a job and check that its requirements match your skills.
4. Click Apply and submit your details.
5. Track your application in My Applications.`;
    }

    // Plans
    if (
        msg.includes('plan') ||
        msg.includes('premium') ||
        msg.includes('pricing') ||
        msg.includes('subscription') ||
        msg.includes('upgrade') ||
        msg.includes('limit') ||
        msg.includes('expired')
    ) {
        return `JobConnect plans:

Free: 4 days, 5 applications
Premium: 8 days, 15 applications
Premium Plus: 11 days, 20 applications

Open My Plan to upgrade when your limit is over or your plan has expired.`;
    }

    // Payment
    if (
        msg.includes('payment') ||
        msg.includes('razorpay') ||
        msg.includes('pay ')
    ) {
        return `Payments are processed securely through Razorpay. Open My Plan, choose a plan and complete the payment to activate it.`;
    }

    // Application status
    if (
        msg.includes('status') ||
        msg.includes('shortlisted') ||
        msg.includes('selected') ||
        msg.includes('hired') ||
        msg.includes('rejected') ||
        msg.includes('pending') ||
        msg.includes('my applications')
    ) {
        return `Open My Applications to see your status: Pending, Shortlisted, Selected, Hired or Rejected.`;
    }

    // Job application
    if (
        msg.includes('apply') ||
        msg.includes('application') ||
        msg.includes('submit application')
    ) {
        return `Here is how to submit your application:

Step 1: Enter your Full Name.
Step 2: Enter your Email Address.
Step 3: Enter your Phone Number.
Step 4: Provide your GitHub or Portfolio URL.
Step 5: Upload your Degree or Resume (PDF or Photo).
Step 6: Click 'Confirm & Submit Application'.

Your plan decides how many applications you can send.`;
    }

    // Employer / post job
    if (
        msg.includes('post a job') ||
        msg.includes('post job') ||
        msg.includes('employer') ||
        msg.includes('hire') ||
        msg.includes('job listing') ||
        msg.includes('applicant') ||
        msg.includes('candidate')
    ) {
        return `For companies:

1. Log in using the Employer option on the login page (new companies can sign up with any email and password).
2. In the Employer Panel, post a job with Title, Company, Category, Location, Job Type, Salary and Description.
3. See applicants for your own jobs only and update their status: Pending, Shortlisted, Selected, Hired or Rejected.`;
    }

    // Admin
    if (msg.includes('admin')) {
        return `The Admin Panel is only for JobConnect administrators to manage the whole site. Companies should use the Employer option on the login page.`;
    }

    // Login
    if (
        msg.includes('login') ||
        msg.includes('log in') ||
        msg.includes('sign in') ||
        msg.includes('signin') ||
        msg.includes('log into') ||
        msg.includes('google')
    ) {
        return `To log in:

Job seekers: click 'Log In' and continue with your Google account.
Companies: click 'Log In', choose the Employer option and enter your email and password.`;
    }

    // Sign up
    if (
        msg.includes('sign up') ||
        msg.includes('signup') ||
        msg.includes('register') ||
        msg.includes('create account') ||
        msg.includes('new account')
    ) {
        return `To create an account:

Job seekers: click 'Log In' and continue with Google. Your account is created automatically.
Companies: sign up with any email and password, then log in via the Employer option.`;
    }

    // Logout
    if (
        msg.includes('logout') ||
        msg.includes('log out') ||
        msg.includes('sign out')
    ) {
        return `Click 'Log Out' at the top right of the page, next to your name.`;
    }

    // Forgot password
    if (
        msg.includes('password') ||
        msg.includes('forgot') ||
        msg.includes('reset')
    ) {
        return `Job seekers log in with Google, so no password is needed. Companies can reach out via our Contact Us page for account recovery.`;
    }

    // Categories
    if (
        msg.includes('categor') ||
        msg.includes('finance') ||
        msg.includes('design') ||
        msg.includes('remote')
    ) {
        return `Browse jobs by Categories on the home page (Finance, Design & Creative and more), or type 'remote' in the search bar to see remote jobs.`;
    }

    // Company
    if (
        msg.includes('company') ||
        msg.includes('companies')
    ) {
        return `Visit our Companies page (companies.php) to explore company profiles and learn about employers.`;
    }

    // About Us
    if (
        msg.includes('about us') ||
        msg.includes('who are you') ||
        msg.includes('what is jobconnect')
    ) {
        return `JobConnect is a professional job portal dedicated to bridging the gap between talented professionals and top global enterprises. We offer verified company listings, instant applications, and complete privacy control.`;
    }

    // Privacy Policy
    if (
        msg.includes('privacy') ||
        msg.includes('data protection')
    ) {
        return `Our Privacy Policy ensures your personal data (Identity, Contact, Profile, and Technical data) remains safe and is only used to match your qualifications with suitable job openings.`;
    }

    // Terms of Service
    if (
        msg.includes('terms') ||
        msg.includes('conditions')
    ) {
        return `Our Terms of Service outline the rules, guidelines, and user responsibilities required for using the JobConnect platform safely and effectively.`;
    }

    // Contact Us
    if (
        msg.includes('contact') ||
        msg.includes('support') ||
        msg.includes('reach out')
    ) {
        return `You can reach out to us through our Contact Us page for any inquiries, technical support, or account recovery assistance.`;
    }

    // Resume
    if (msg.includes('resume') || msg.includes('cv')) {
        return `Resume tips:

1. Add your name and contact details.
2. Write a short career objective.
3. Mention your education and skills.
4. Add your projects and experience.
5. Check your spelling before applying.`;
    }

    // Interview
    if (msg.includes('interview')) {
        return `Interview tips:

1. Learn about the company.
2. Practise common interview questions.
3. Explain your projects clearly.
4. Speak politely and confidently.
5. Ask relevant questions about the role.`;
    }

    // Career advice
    if (
        msg.includes('career') ||
        msg.includes('advice') ||
        msg.includes('skills') ||
        msg.includes('developer')
    ) {
        return `For a Web Developer career, start with HTML, CSS, JavaScript, PHP, and MySQL. Practise by building small projects, such as a Job Portal, and keep your resume updated.`;
    }

    // Thanks
    if (msg.includes('thank')) {
        return `You're welcome, ${loggedInUserName}! Good luck with your job search.`;
    }

    // How are you
    if (
        msg.includes('how are you') ||
        msg.includes('are you fine')
    ) {
        return `I am working well, ${loggedInUserName}! Thank you for asking. How can I help you with JobConnect today?`;
    }

    // Greeting
    if (/^(hi|hello|hey|good morning|good evening)\b/.test(msg)) {
        return `Hello ${loggedInUserName}! Welcome to JobConnect. I can help you with finding jobs, applying, plans, login, posting jobs, and site policies. What would you like to do?`;
    }

    // Default reply
    return `Hello ${loggedInUserName}! I can help you with:

1. Finding jobs and applying
2. Plans, payment and application status
3. Login and account creation
4. Posting jobs (for companies)
5. About Us, Privacy Policy, Terms and Contact
6. Resume and interview tips

Please ask me about any of these topics.`;
}
function sendChatMessage() {
    const inputField = document.getElementById('chat-user-input');
    const message = inputField.value.trim();

    if (!message) return;

    addMessage(message, true);
    inputField.value = '';

    const chatMessages = document.getElementById('chat-messages');

    const typing = document.createElement('div');
    typing.id = 'typing-indicator';
    typing.textContent = 'JobConnect Assistant is typing...';
    typing.style.cssText =
        'background:#334155;color:#cbd5e1;padding:8px 12px;border-radius:8px;align-self:flex-start;font-size:12px;';

    chatMessages.appendChild(typing);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    setTimeout(function () {
        const indicator = document.getElementById('typing-indicator');

        if (indicator) {
            indicator.remove();
        }

        const reply = getBotReply(message);
        addMessage(reply);

    }, 500);
}
</script>