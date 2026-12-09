<script>
const loggedInUserName = <?php
echo json_encode($_SESSION['user_name'] ?? 'User');
?>;

function toggleChatBox() {
    const chatWindow = document.getElementById('chat-window');

    chatWindow.style.display =
        chatWindow.style.display === 'flex' ? 'none' : 'flex';
}

function handleChatKeyPress(event) {
    if (event.key === 'Enter') {
        sendChatMessage();
    }
}

// User ke text ko safe banaye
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

// Chat mein message add kare
function addMessage(message, isUser = false) {
    const chatMessages = document.getElementById('chat-messages');
    const div = document.createElement('div');

    div.style.cssText = isUser
        ? "background:#0284c7;color:white;padding:10px 14px;border-radius:8px;max-width:85%;align-self:flex-end;word-break:break-word;line-height:1.4;"
        : "background:#334155;color:#f8fafc;padding:10px 14px;border-radius:8px;max-width:85%;align-self:flex-start;word-break:break-word;line-height:1.5;";

    // Messages ko plain text ke roop mein dikhaye
    div.textContent = message;

    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Chatbot ke answers
function getBotReply(message) {
    const msg = message.toLowerCase();

    // Job post karne ke liye
    if (
        msg.includes('post a job') ||
        msg.includes('post job') ||
        msg.includes('new job') ||
        msg.includes('hire') ||
        msg.includes('job listing') ||
        msg.includes('job details') ||
        msg.includes('employer')
    ) {
        return `To post a new job, please fill in these details:

1. Job Title: Software Engineer
2. Company Name: Google Inc.
3. Category: Software Engineering
4. Job Location: Ahmedabad, India
5. Job Type: Full-Time
6. Salary: Enter the offered salary.
7. Job Description: Explain the job role and required skills.

These are example details. Enter your actual job information in the form. Then click the Post Job or Submit button to publish your vacancy.`;
    }

    // Form bharne mein help
    if (
        msg.includes('fill') ||
        msg.includes('form') ||
        msg.includes('step by step') ||
        msg.includes('how to')
    ) {
        return `Here is how to fill in your job form:

Step 1: Enter the job title.
Step 2: Enter the company name.
Step 3: Select the job category.
Step 4: Enter the job location.
Step 5: Select the job type.
Step 6: Enter the salary and job description, if these fields are available.
Step 7: Check all details and click Submit.

Fill in all required fields marked with an asterisk (*).`;
    }

    // Greeting
    if (/^(hi|hello|hey|good morning|good evening)\b/.test(msg)) {
        return `Hello ${loggedInUserName}! Welcome to JobConnect. I can help you post jobs, find jobs, explore companies, and get career advice. What would you like to do?`;
    }

    // How are you
    if (
        msg.includes('how are you') ||
        msg.includes('are you fine')
    ) {
        return `I am working well, ${loggedInUserName}! Thank you for asking. How can I help you with JobConnect today?`;
    }

    // Job search
    if (
        msg.includes('find job') ||
        msg.includes('search job') ||
        msg.includes('looking for job') ||
        msg.includes('job search')
    ) {
        return `You can find jobs on our Find Jobs page. Search by job title, company, or location. Open jobs.php to explore available opportunities.`;
    }

    // Company
    if (
        msg.includes('company') ||
        msg.includes('companies')
    ) {
        return `Visit our Companies page to explore company profiles and learn about employers. Open companies.php to continue.`;
    }

    // Resume
    if (msg.includes('resume') || msg.includes('cv')) {
        return `Here are some resume tips:

1. Add your name and contact details.
2. Write a short career objective.
3. Mention your education and skills.
4. Add your projects and experience.
5. Check your spelling before applying.`;
    }

    // Interview
    if (msg.includes('interview')) {
        return `Here are some interview tips:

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

    // Help and contact
    if (
        msg.includes('help') ||
        msg.includes('contact') ||
        msg.includes('support')
    ) {
        return `I can help you with job posting, job searching, company information, resumes, and interviews. For more assistance, visit the Contact Us page if available.`;
    }

    // Default reply
    return `Hello ${loggedInUserName}! I can help you with:

1. How to post a job
2. How to fill in the job form
3. Finding jobs
4. Company information
5. Resume and interview tips

Please ask me about any of these topics.`;
}

// Send message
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