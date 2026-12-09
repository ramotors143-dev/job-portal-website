<?php
require_once 'config.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $degree = $_POST['degree'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $achievements = $_POST['achievements'] ?? '';
    
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['certificate']['name'];
        $filetmp = $_FILES['certificate']['tmp_name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $new_filename = uniqid('cert_', true) . '.' . $ext;
            $destination = $upload_dir . $new_filename;
            
            if (move_uploaded_file($filetmp, $destination)) {
                $success_msg = "Your profile and certificate have been uploaded successfully!";
            } else {
                $error_msg = "Failed to upload the certificate.";
            }
        } else {
            $error_msg = "Invalid file type. Only JPG, JPEG, PNG, and PDF are allowed.";
        }
    } else {
        $success_msg = "Profile details updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - JobConnect</title>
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
        
        /* Template Profile Card Design */
        .profile-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            max-width: 900px;
            margin: 0 auto;
        }

        .section-title { font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
        .section-title i { color: #2563eb; }
        .section-subtitle { font-size: 15px; color: #64748b; margin-bottom: 30px; }

        .form-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #334155; font-size: 14px; }
        .form-group input[type="text"], .form-group input[type="file"], .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            background: #ffffff;
            color: #0f172a;
        }
        .form-group input:focus, .form-group textarea:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-group textarea { resize: vertical; height: 110px; }
        .form-group input[type="file"] { padding: 10px; cursor: background #f8fafc; background: #f8fafc; }

        .btn-submit {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }
        .btn-submit:hover { background: #1d4ed8; }

        .alert-success { background: #dcfce7; color: #166534; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }

        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 50px 40px 30px 40px;
            border-top: 1px solid #1e293b;
        }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 30px; margin-bottom: 40px; }
        .footer-col h3 { color: #ffffff; font-size: 16px; font-weight: 600; margin-bottom: 18px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: #94a3b8; text-decoration: none; font-size: 14px; transition: color 0.2s; }
        .footer-col ul li a:hover { color: #ffffff; }
        .footer-bottom { text-align: center; border-top: 1px solid #1e293b; padding-top: 20px; font-size: 13px; color: #64748b; }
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
            <a href="profile.php" style="color: #2563eb; font-weight: 600;"><i class="fa-solid fa-user"></i> My Profile</a>
        </div>

        <div class="nav-right">
            <a href="post-job.php" class="btn-post">Post a Job</a>
            <a href="login.php" class="btn-login">Log In</a>
            <a href="signup.php" class="btn-signup">Sign Up</a>
        </div>
    </header>

    <div class="main-content">
        <div class="profile-container">
            <h2 class="section-title"><i class="fa-solid fa-user-pen"></i> Candidate Profile Setup</h2>
            <p class="section-subtitle">Add your qualifications, professional skills, achievements, and upload your certificates.</p>
            
            <?php if (!empty($success_msg)): ?>
                <div class="alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <?php if (!empty($error_msg)): ?>
                <div class="alert-error"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form action="profile.php" method="POST" enctype="multipart/form-data" class="form-grid">
                <div class="form-group">
                    <label for="degree">Highest Degree / Education</label>
                    <input type="text" id="degree" name="degree" placeholder="e.g. B.Tech in Software Engineering / Master in UX Design" required>
                </div>

                <div class="form-group">
                    <label for="qualification">Qualifications & Experience</label>
                    <textarea id="qualification" name="qualification" placeholder="Briefly describe your work history, expertise, or academic background..."></textarea>
                </div>

                <div class="form-group">
                    <label for="skills">Key Skills (Comma separated)</label>
                    <input type="text" id="skills" name="skills" placeholder="e.g. UI/UX Design, Figma, PHP, JavaScript, Project Management" required>
                </div>

                <div class="form-group">
                    <label for="achievements">Achievements & Awards</label>
                    <textarea id="achievements" name="achievements" placeholder="Highlight any notable awards, recognitions, or projects completed..."></textarea>
                </div>

                <div class="form-group">
                    <label for="certificate">Upload Certificate / Document (JPG, PNG, or PDF)</label>
                    <input type="file" id="certificate" name="certificate" accept=".jpg, .jpeg, .png, .pdf">
                </div>

                <div>
                    <button type="submit" class="btn-submit">Save Profile Information</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h3>About Us</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="companies.php">Our Companies</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <ul>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Privacy Policy</h3>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Use</a></li>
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

</body>
</html>