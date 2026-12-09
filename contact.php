<?php
session_start();
require_once 'config.php';

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $db = isset($conn) ? $conn : (isset($pdo) ? $pdo : null);

        if ($db) {
            if ($db instanceof mysqli) {
                $stmt = $db->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("ssss", $name, $email, $subject, $message);
                    if ($stmt->execute()) {
                        $success_msg = "Your message has been sent successfully!";
                    } else {
                        $error_msg = "Something went wrong. Please try again.";
                    }
                    $stmt->close();
                }
            } elseif ($db instanceof PDO) {
                $stmt = $db->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$name, $email, $subject, $message])) {
                    $success_msg = "Your message has been sent successfully!";
                } else {
                    $error_msg = "Something went wrong. Please try again.";
                }
            }
        } else {
            $error_msg = "Database connection failed!";
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - JobConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="contact-style.css">
</head>
<body>

    <!-- Header / Navbar -->
    <header>
        <div class="container navbar">
            <div>
                <a href="index.php" class="logo">JobConnect</a>
            </div>

            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="jobs.php">Find Jobs</a>
                <a href="companies.php">Companies</a>
                <a href="career-advice.php">Career Advice</a>
                <a href="about.php">About Us</a>
            </nav>

            <div class="nav-buttons">
                <a href="post-job.php" class="btn-post">Post a Job</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="nav-auth">Log Out</a>
                <?php else: ?>
                    <a href="login.php" class="nav-auth">Log In</a>
                    <a href="signup.php" class="btn-signup">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="container hero-section">
        <div class="hero-box">
            <h1>Get in Touch with Us</h1>
            <p>
                Have questions, feedback, or need help with your job search? We are here to support you every step of the way from our Ahmedabad headquarters.
            </p>
        </div>
    </section>

    <!-- Contact Section (Form & Info) -->
    <section class="container main-grid">
        
        <!-- Left Side: Contact Information -->
        <div>
            <h2 class="info-title">Let's Talk & Collaborate</h2>
            <p class="info-desc">
                Fill out the form or reach out to us directly through our support channels. Our team is available Monday through Saturday to assist you with any queries.
            </p>

            <div class="info-cards">
                <div class="info-card">
                    <div class="info-icon">📍</div>
                    <div>
                        <h3>Our Office Address</h3>
                        <p>4th Floor, Signature Business Park, SG Highway, Ahmedabad, Gujarat, India</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">✉️</div>
                    <div>
                        <h3>Email Support</h3>
                        <p>support@jobconnect.com</p>
                        <p class="sub-text">We reply within 24 hours</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">⏰</div>
                    <div>
                        <h3>Business Hours</h3>
                        <p>Monday – Saturday: 9:00 AM – 7:00 PM</p>
                        <p class="sub-text">Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Contact Form -->
        <div class="form-container">
            <h3>Send Us a Message</h3>

            <!-- Success / Error Alerts -->
            <?php if (!empty($success_msg)): ?>
                <div class="alert-success">
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_msg)): ?>
                <div class="alert-error">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email address" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="What is this about?" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="4" placeholder="Write your message here..." class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    Send Message
                </button>
            </form>
        </div>

    </section>

    <!-- Support Departments Section -->
    <section class="departments-section">
        <div class="container">
            <div class="dept-header">
                <h2>Other Ways to Reach Us</h2>
                <p>Need specialized assistance? Connect directly with our specific departments.</p>
            </div>
            <div class="dept-grid">
                <div class="dept-card">
                    <div class="dept-icon">💼</div>
                    <h4>For Employers</h4>
                    <p>Looking to hire top talent or post a job opening on our platform?</p>
                    <span class="dept-email">hiring@jobconnect.com</span>
                </div>
                <div class="dept-card">
                    <div class="dept-icon">🎓</div>
                    <h4>Career Support</h4>
                    <p>Need guidance regarding your resume or job applications?</p>
                    <span class="dept-email">careers@jobconnect.com</span>
                </div>
                <div class="dept-card">
                    <div class="dept-icon">🤝</div>
                    <h4>Partnerships</h4>
                    <p>Interested in media collaborations or corporate partnerships?</p>
                    <span class="dept-email">partners@jobconnect.com</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 JobConnect. All rights reserved.</p>
    </footer>
<?php include 'chat-widget.php'; ?>
</body>
</html>