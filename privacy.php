<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; color: #1e293b; display: flex; justify-content: center; padding: 20px 0; }
        
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); display: flex; flex-direction: column; }
        
        header { background: #ffffff; padding: 18px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        
        .nav-center { display: flex; align-items: center; gap: 15px; font-size: 15px; font-weight: 500; color: #475569; }
        .nav-center a { text-decoration: none; color: #475569; transition: color 0.2s; }
        .nav-center a:hover { color: #2563eb; }
        .nav-divider { color: #94a3b8; font-weight: 400; font-size: 16px; }

        .nav-right { display: flex; align-items: center; gap: 12px; }
        .btn-post { background: #0f172a; color: #fff; padding: 9px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; }
        .btn-login, .btn-signup { background: #f1f5f9; color: #0f172a; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px; border: 1px solid #e2e8f0; }

        .main-content { padding: 40px; flex: 1; }
        
        .policy-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title { font-size: 28px; font-weight: 700; color: #0f172a; margin-bottom: 10px; display: flex; align-items: center; gap: 12px; }
        .section-title i { color: #2563eb; }
        .update-date { font-size: 14px; color: #64748b; margin-bottom: 30px; font-style: italic; }

        .policy-section { margin-bottom: 25px; }
        .policy-section h3 { font-size: 18px; font-weight: 600; color: #0f172a; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .policy-section h3 i { color: #2563eb; font-size: 15px; }
        .policy-section p { font-size: 15px; color: #475569; line-height: 1.7; margin-bottom: 10px; }
        .policy-section ul { list-style: disc; margin-left: 20px; color: #475569; font-size: 15px; line-height: 1.6; }
        .policy-section ul li { margin-bottom: 6px; }

        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 50px 40px 30px 40px;
            border-top: 1px solid #1e293b;
        }
        .footer-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 30px; 
            max-width: 1000px; 
            margin: 0 auto 40px auto; 
        }
        .footer-col {
            text-align: center;
        }
        .footer-col h3 { color: #ffffff; font-size: 16px; font-weight: 600; margin-bottom: 18px; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: #94a3b8; text-decoration: none; font-size: 14px; transition: color 0.2s; }
        .footer-col ul li a:hover { color: #ffffff; }
        .footer-bottom { text-align: center; border-top: 1px solid #1e293b; padding-top: 20px; font-size: 13px; color: #64748b; max-width: 1000px; margin: 0 auto; }

        @media (max-width: 768px) {
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<div class="app-container">
    <header>
        <a href="index.php" class="logo">JobConnect</a>
        
        <div class="nav-center">
            <a href="index.php">Home</a>
            <span class="nav-divider">|</span>
            <a href="jobs.php">Find Jobs</a>
            <span class="nav-divider">|</span>
            <a href="companies.php">Companies</a>
            <span class="nav-divider">|</span>
            <a href="profile.php"><i class="fa-solid fa-user"></i> My Profile</a>
        </div>

        <div class="nav-right">
            <a href="post-job.php" class="btn-post">Post a Job</a>
            <a href="login.php" class="btn-login">Log In</a>
            <a href="signup.php" class="btn-signup">Sign Up</a>
        </div>
    </header>

    <div class="main-content">
        <div class="policy-container">
            <h2 class="section-title"><i class="fa-solid fa-shield-halved"></i> Privacy Policy</h2>
            <p class="update-date">Last updated: February 2026</p>

            <div class="policy-section">
                <p>Welcome to JobConnect. We respect your privacy and are committed to protecting your personal data. This privacy policy will inform you as to how we look after your personal data when you visit our website and tell you about your privacy rights and how the law protects you.</p>
            </div>

            <div class="policy-section">
                <h3><i class="fa-solid fa-circle-chevron-right"></i> 1. Information We Collect</h3>
                <p>We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>
                <ul>
                    <li><strong>Identity Data:</strong> Includes first name, last name, username or similar identifier.</li>
                    <li><strong>Contact Data:</strong> Includes email address and telephone numbers.</li>
                    <li><strong>Profile Data:</strong> Includes your educational degrees, professional qualifications, key skills, achievements, and uploaded certificates or resumes.</li>
                    <li><strong>Technical Data:</strong> Includes internet protocol (IP) address, browser type and version, time zone setting, and location.</li>
                </ul>
            </div>

            <div class="policy-section">
                <h3><i class="fa-solid fa-circle-chevron-right"></i> 2. How We Use Your Information</h3>
                <p>We will only use your personal data when the law allows us to. Most commonly, we will use your personal data in the following circumstances:</p>
                <ul>
                    <li>To register you as a new user and manage your candidate profile.</li>
                    <li>To match your profile, qualifications, and skills with suitable job openings posted by employers.</li>
                    <li>To process your job applications and enable direct communication with recruiters.</li>
                    <li>To improve our website, services, marketing, and customer relationships.</li>
                </ul>
            </div>

            <div class="policy-section">
                <h3><i class="fa-solid fa-circle-chevron-right"></i> 3. Data Security</h3>
                <p>We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used, or accessed in an unauthorized way, altered, or disclosed. In addition, we limit access to your personal data to those employees, agents, contractors, and other third parties who have a business need to know.</p>
            </div>

            <div class="policy-section">
                <h3><i class="fa-solid fa-circle-chevron-right"></i> 4. Data Retention</h3>
                <p>We will only retain your personal data for as long as necessary to fulfill the purposes we collected it for, including for the purposes of satisfying any legal, accounting, or reporting requirements.</p>
            </div>

            <div class="policy-section">
                <h3><i class="fa-solid fa-circle-chevron-right"></i> 5. Contact Us</h3>
                <p>If you have any questions about this privacy policy or our privacy practices, please feel free to contact us through our <a href="contact.php" style="color: #2563eb; text-decoration: none; font-weight: 600;">Contact Us</a> page.</p>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h3>About Us</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <ul>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Privacy Policy</h3>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Terms of Service</h3>
                <ul>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 JobConnect. All rights reserved.
        </div>
    </footer>
</div>
<?php include 'chat-widget.php'; ?>
</body>
</html>