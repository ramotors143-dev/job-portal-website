<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$userName = $_SESSION['user_name'] ?? 'User';

// Latest 6 jobs database se
$latestJobs = [];
$result = $conn->query("SELECT id, title, company_name, location, job_type, salary FROM jobs ORDER BY created_at DESC LIMIT 6");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $latestJobs[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobConnect - Find Your Dream Job Today</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-container">

    <!-- Header -->
    <header>
        <a href="index.php" class="logo">JobConnect</a>

        <div class="nav-center">
            <a href="index.php" class="active-nav">Home</a>
            <span class="nav-divider">|</span>
            <a href="jobs.php">Find Jobs</a>
            <span class="nav-divider">|</span>
            <a href="companies.php">Companies</a>
            <span class="nav-divider">|</span>
            <a href="career-advice.php">Career Advice</a>
			<a href="plans.php">My Plan</a>
			<a href="my-applications.php">My Applications</a>
        </div>

        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo htmlspecialchars($userName); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <div class="main-content">

        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Find Your Dream Job Today</h1>
                <p class="hero-subtitle">Discover thousands of job opportunities &amp; high-paying jobs from top global companies.</p>
            </div>

            <form action="jobs.php" method="GET" class="search-box-container">
                <div class="search-input-group">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="keyword" placeholder="Job title, keywords, or company">
                </div>
                <div class="search-divider"></div>
                <div class="search-input-group">
                    <i class="fa-solid fa-location-dot"></i>
                    <input type="text" name="location" placeholder="City, state, or remote">
                </div>
                <button type="submit" class="search-btn">Search Jobs</button>
            </form>
        </div>

        <!-- Categories -->
        <h2 class="section-title">Most Popular Job Categories</h2>
        <div class="categories-grid">
            <a href="jobs.php?category=Software" class="category-card">
                <i class="fa-solid fa-laptop-code"></i>
                <span>Software Engineering</span>
            </a>
            <a href="jobs.php?category=Marketing" class="category-card">
                <i class="fa-solid fa-bullhorn icon-sky"></i>
                <span>Marketing &amp; Sales</span>
            </a>
            <a href="jobs.php?category=Healthcare" class="category-card">
                <i class="fa-solid fa-house-medical icon-sky"></i>
                <span>Healthcare</span>
            </a>
            <a href="jobs.php?category=Finance" class="category-card">
                <i class="fa-solid fa-wallet icon-sky"></i>
                <span>Finance</span>
            </a>
            <a href="jobs.php?category=Design" class="category-card">
                <i class="fa-solid fa-pen-nib icon-sky"></i>
                <span>Design &amp; Creative</span>
            </a>
        </div>

        <!-- Latest Jobs -->
        <?php if (!empty($latestJobs)): ?>
        <div class="latest-jobs-section">
            <h2 class="section-title">Latest Job Openings</h2>
            <div class="jobs-grid">
                <?php foreach ($latestJobs as $job): ?>
                    <div class="job-card">
                        <div class="job-card-top">
                            <div class="job-avatar">
                                <?php echo htmlspecialchars(mb_strtoupper(mb_substr($job['company_name'], 0, 1))); ?>
                            </div>
                            <div class="job-info">
                                <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                                <p class="job-company"><?php echo htmlspecialchars($job['company_name']); ?></p>
                            </div>
                        </div>

                        <div class="job-meta">
                            <span><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                            <?php if (!empty($job['salary'])): ?>
                                <span><i class="fa-solid fa-money-bill-wave"></i> <?php echo htmlspecialchars($job['salary']); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="job-card-bottom">
                            <?php if (!empty($job['job_type'])): ?>
                                <span class="job-badge"><?php echo htmlspecialchars($job['job_type']); ?></span>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            <a href="jobs.php?keyword=<?php echo urlencode($job['title']); ?>" class="job-link">View Details <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all-wrap">
                <a href="jobs.php" class="view-all-btn">View All Jobs</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Features -->
        <div class="features-section">
            <h2 class="section-title">Why Professionals Choose JobConnect</h2>
            <p class="features-desc">We connect top-tier talent with world-class organizations seamlessly.</p>

            <div class="features-grid">
                <div class="feature-item">
                    <h4><i class="fa-solid fa-circle-check icon-sky"></i> Verified Companies</h4>
                    <p>Every single employer and organization on our portal is verified to guarantee complete security and genuine career growth.</p>
                </div>
                <div class="feature-item">
                    <h4><i class="fa-solid fa-bolt icon-sky"></i> Instant Application</h4>
                    <p>Apply to your dream jobs with just a single click using our high-speed, streamlined application submission system.</p>
                </div>
                <div class="feature-item">
                    <h4><i class="fa-solid fa-headset icon-sky"></i> 24/7 Career Support</h4>
                    <p>Access specialized career advice, resume-building guides, and expert tips to accelerate your professional journey.</p>
                </div>
            </div>
        </div>

    </div><!-- /main-content -->

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <h3>JobConnect</h3>
                <p>Connecting talented professionals with top global companies. Your next career move starts here.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="jobs.php">Find Jobs</a></li>
                    <li><a href="companies.php">Companies</a></li>
                    <li><a href="career-advice.php">Career Advice</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Company</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Legal</h3>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms &amp; Conditions</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 JobConnect. All rights reserved.
        </div>
    </footer>

</div><!-- /app-container -->

<!-- Chat Widget -->
<div id="jobconnect-chat-widget">
    <button class="chat-toggle-btn" onclick="toggleChatBox()">
        <i class="fa-solid fa-comment-dots"></i>
    </button>

    <div id="chat-window">
        <div class="chat-header">
            <div class="chat-header-info">
                <span class="status-dot"></span>
                <span>JobConnect Professional Support</span>
            </div>
            <button class="chat-close-btn" onclick="toggleChatBox()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div id="chat-messages">
            <div class="chat-msg bot-msg">
                Hello <b><?php echo htmlspecialchars($userName); ?></b>! 👋 Welcome to JobConnect. How can I assist your career or job search today?
            </div>
        </div>

        <div class="chat-footer">
            <input type="text" id="chat-user-input" placeholder="Type your message here..." onkeypress="handleChatKeyPress(event)">
            <button class="chat-send-btn" onclick="sendChatMessage()"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<script>
const loggedInUserName = <?php echo json_encode($userName); ?>;

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function toggleChatBox() {
    const chatWindow = document.getElementById('chat-window');
    chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
}

function handleChatKeyPress(event) {
    if (event.key === 'Enter') {
        sendChatMessage();
    }
}

function sendChatMessage() {
    const inputField = document.getElementById('chat-user-input');
    const messageText = inputField.value.trim();
    if (!messageText) return;

    const chatMessages = document.getElementById('chat-messages');
    const safeName = escapeHtml(loggedInUserName);

    // User message
    const userMsgDiv = document.createElement('div');
    userMsgDiv.className = 'chat-msg user-msg';
    userMsgDiv.textContent = messageText;
    chatMessages.appendChild(userMsgDiv);

    inputField.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Typing indicator
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'chat-msg typing-msg';
    typingDiv.textContent = 'JobConnect Assistant is typing...';
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    setTimeout(() => {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) typingIndicator.remove();

        const botMsgDiv = document.createElement('div');
        botMsgDiv.className = 'chat-msg bot-msg';

        const lowerMsg = messageText.toLowerCase();

        if (lowerMsg.includes('you fine') || lowerMsg.includes('you are fine') || lowerMsg.includes('how are you') || lowerMsg.includes('are you fine')) {
            botMsgDiv.innerHTML = `Yes, I am fine, <b>${safeName}</b>! 😊 Thank you for asking. How can I assist you with your job search today?`;
        }
        else if (/\b(hello|hi|hey)\b/.test(lowerMsg)) {
            botMsgDiv.innerHTML = `Hello <b>${safeName}</b>! 👋 Hope you're having a great day. How can I help you navigate JobConnect?`;
        }
        else if (lowerMsg.includes('post') || lowerMsg.includes('hire') || lowerMsg.includes('employer')) {
            botMsgDiv.innerHTML = `Looking to post job listings, <b>${safeName}</b>? You can easily list your openings by clicking the <b>'Post a Job'</b> button in the top navigation header.`;
        }
        else if (lowerMsg.includes('job') || lowerMsg.includes('find') || lowerMsg.includes('search') || lowerMsg.includes('work') || lowerMsg.includes('opening')) {
            botMsgDiv.innerHTML = `To search for jobs by title, keyword, or location, please visit our <a href="jobs.php" class="chat-link">Find Jobs</a> page or use the search filter at the top of this home page.`;
        }
        else if (lowerMsg.includes('company') || lowerMsg.includes('companies') || lowerMsg.includes('employer list')) {
            botMsgDiv.innerHTML = `You can explore verified corporate profiles and organizations by navigating to our <a href="companies.php" class="chat-link">Companies</a> section.`;
        }
        else if (lowerMsg.includes('career') || lowerMsg.includes('advice') || lowerMsg.includes('resume') || lowerMsg.includes('tip')) {
            botMsgDiv.innerHTML = `Looking to improve your profile? Check out expert advice and professional tips on our <a href="career-advice.php" class="chat-link">Career Advice</a> page.`;
        }
        else if (lowerMsg.includes('contact') || lowerMsg.includes('support') || lowerMsg.includes('help')) {
            botMsgDiv.innerHTML = `If you need further assistance, feel free to reach out to our administration team via the <a href="contact.php" class="chat-link">Contact Us</a> page.`;
        }
        else {
            botMsgDiv.innerHTML = `I understand you are asking about "<em>${escapeHtml(messageText)}</em>". As your JobConnect assistant, <b>${safeName}</b>, I recommend using our search bar or checking out <a href="jobs.php" class="chat-link">Find Jobs</a> and <a href="companies.php" class="chat-link">Companies</a> pages for relevant listings!`;
        }

        chatMessages.appendChild(botMsgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }, 700);
}
</script>

</body>
</html>