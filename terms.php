<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions - JobConnect</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-[#f8f9fa] text-gray-800">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="text-2xl font-bold text-slate-800 tracking-tight">JobConnect</span>
            </div>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-blue-600 transition">Home</a>
                <a href="jobs.php" class="hover:text-blue-600 transition">Find Jobs</a>
                <a href="companies.php" class="hover:text-blue-600 transition">Companies</a>
                <a href="career-advice.php" class="hover:text-blue-600 transition">Career Advice</a>
                <a href="about.php" class="hover:text-blue-600 transition">About Us</a>
            </nav>

            <div class="flex items-center space-x-4">
                <a href="post-job.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-4 py-2 rounded-lg text-sm font-medium transition">Post a Job</a>
                <a href="login.php" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">Log In</a>
                <a href="signup.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Sign Up</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="bg-slate-900 rounded-2xl overflow-hidden text-white py-16 px-8 md:px-16 text-center relative shadow-xl">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Terms and Conditions</h1>
            <p class="text-gray-300 max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
                Please read these terms and conditions carefully before using JobConnect.
            </p>
        </div>
    </section>

    <!-- Terms Content Section -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100 space-y-8 text-gray-700 leading-relaxed">
            
            <div class="text-sm text-gray-500 border-b border-gray-100 pb-4">
                Last updated: August 14, 2026
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">1. Agreement to Terms</h2>
                <p>
                    These Terms and Conditions constitute a legally binding agreement made between you, whether personally or on behalf of an entity ("you") and JobConnect ("we," "us," or "our"), concerning your access to and use of the JobConnect website as well as any other media form, media channel, mobile website or mobile application related, linked, or otherwise connected thereto.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">2. User Accounts and Registration</h2>
                <p class="mb-3">
                    To access certain features of the platform, you must register for an account. You agree to keep your password confidential and will be responsible for all use of your account and password. We reserve the right to remove, reclaim, or change a username you select if we determine, in our sole discretion, that such username is inappropriate.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">3. Job Postings and Applications</h2>
                <p class="mb-3">
                    Employers are solely responsible for their job postings and compliance with local employment laws. Job seekers agree to provide accurate, truthful resume and background information when applying for positions through JobConnect. We do not guarantee employment or hiring outcomes for any user.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">4. Prohibited Activities</h2>
                <p class="mb-3">
                    You may not access or use the site for any purpose other than that for which we make the site available. Prohibited activities include:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-gray-600">
                    <li>Systematically retrieving data or other content from the site to create a compilation or database.</li>
                    <li>Trick, defraud, or mislead us and other users, especially in any attempt to learn sensitive account information.</li>
                    <li>Using the site to advertise or offer to sell goods and services unauthorized by us.</li>
                    <li>Engaging in any automated use of the system, such as using scripts to send comments or messages.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">5. Modifications and Interruptions</h2>
                <p>
                    We reserve the right to change, modify, or remove the contents of the site at any time or for any reason at our sole discretion without notice. We also cannot guarantee the site will be available at all times due to hardware, software, or other maintenance issues.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-3">6. Contact Information</h2>
                <p class="mb-2">
                    If you have any questions about these Terms and Conditions, please contact us at:
                </p>
                <p class="font-medium text-slate-900">
                    Address: 4th Floor, Signature Business Park, SG Highway, Ahmedabad, Gujarat, India<br>
                    Email: support@jobconnect.com
                </p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-500">
        <p>&copy; 2026 JobConnect. All rights reserved.</p>
    </footer>
<?php include 'chat-widget.php'; ?>
</body>
</html>