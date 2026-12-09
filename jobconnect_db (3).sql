-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 05:18 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jobconnect_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `job_id` int(10) UNSIGNED NOT NULL,
  `user_name` varchar(191) NOT NULL,
  `user_email` varchar(191) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `job_title` varchar(191) NOT NULL,
  `github_link` varchar(500) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_updated_at` datetime DEFAULT NULL,
  `notified_status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `job_id`, `user_name`, `user_email`, `phone`, `resume`, `job_title`, `github_link`, `status`, `applied_at`, `status_updated_at`, `notified_status`) VALUES
(1, 1, 216, 'Arsh Khan', 'arsh505@gmail.com', '7202014313', '1793974304_7881.jpeg', 'Healthcare Communications Specialist', 'https://github.com/ramotors143-dev/job-connect', 'Rejected', '2026-11-06 14:11:44', '2026-11-07 05:44:13', 'Rejected'),
(2, 4, 216, 'VASIM KHAN', 'r.a.motors143@gmail.com', '2345678901', '1794056885_3318.jpeg', 'Healthcare Communications Specialist', 'https://github.com/ramotors143-dev/job-connect', 'Hired', '2026-11-07 13:08:05', '2026-11-08 23:52:37', 'Hired'),
(3, 4, 147, 'RAVI', 'ravisingh87584@gmail.com', '2345678901', '1794058374_3940.jpeg', 'Cloud Solutions Engineer', 'https://github.com/ramotors143-dev/job-connect', 'Hired', '2026-11-07 13:32:54', '2026-11-08 09:00:11', 'Hired'),
(5, 1, 251, 'ARSH', 'r.a.motors143@gmail.com', '7202014312', '1794209209_9968.jpeg', 'Brand Designer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:26:49', NULL, NULL),
(6, 38, 251, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209604_3671.jpeg', 'Brand Designer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:33:24', NULL, NULL),
(7, 38, 237, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209629_3772.jpeg', 'Android Developer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:33:49', NULL, NULL),
(8, 38, 239, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209652_7609.jpeg', 'Software Engineer II', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:34:12', NULL, NULL),
(9, 38, 181, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209674_6412.jpeg', 'Power Platform Developer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:34:34', NULL, NULL),
(10, 38, 216, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209699_2350.jpeg', 'Healthcare Communications Specialist', 'https://github.com/ramotors143-dev/job-connect', 'Hired', '2026-11-09 07:34:59', '2026-11-08 23:55:39', NULL),
(11, 38, 253, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209730_5332.jpeg', 'Treasury Analyst', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:35:30', NULL, NULL),
(12, 38, 238, 'Rehan', 'rehan1@gmail.com', '7202014313', '1794209789_5293.jpeg', 'Interaction Designer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-09 07:36:29', NULL, NULL),
(13, 4, 147, 'ARSH', 'rehan1@gmail.com', '7202014313', '1795524381_2958.jpeg', 'Cloud Solutions Engineer', 'https://github.com/ramotors143-dev/job-connect', 'pending', '2026-11-24 12:46:21', NULL, NULL),
(14, 1, 237, 'ARSH', 'arsh.mansuri505@gmail.com', '+91 7202014312', '1796822265_2104.jpeg', 'Android Developer', 'https://github.com/ramotors143-dev/job-connect', 'Hired', '2026-12-09 13:17:45', '2026-12-09 05:39:48', 'Hired');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(80) NOT NULL,
  `content` longtext NOT NULL,
  `meta` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `category`, `content`, `meta`, `image_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'How to Build a Winning Resume', 'resume-building', 'Resume building is the first step towards landing your dream job. A strong resume highlights your skills, professional experience, and key achievements effectively. To create an impactful resume, start with a clear and concise professional summary that captures the hiring manager\'s attention within seconds. Follow this with a well-organized work history section, using action verbs and quantifiable metrics to demonstrate your past success and contributions. Tailor your resume for every job application by carefully reviewing the job description and incorporating relevant keywords. Include a dedicated skills section highlighting both hard and soft skills pertinent to your target role. Ensure your formatting is clean, professional, and easy to read, avoiding clutter or overly complex fonts. Proofread your document multiple times to eliminate any grammatical errors or typos before final submission. Keeping your resume concise—typically one to two pages—ensures that recruiters can quickly scan for vital information. Finally, save and export your resume in a standard format like PDF to preserve its formatting across different devices and operating systems.', 'Learn essential tips for resume building.', 'uploads/resume1.jpg', 'published', '2026-11-02 14:14:35', '2026-11-03 13:29:24'),
(2, 'Top 10 Interview Questions & Answers', 'interview-prep', 'Preparing for an interview can be stressful, but knowing common questions helps build your confidence and readiness. One of the most frequent opening questions is \'Tell me about yourself,\' which requires a structured elevator pitch summarizing your professional background. Another critical question is \'What are your greatest strengths and weaknesses?\' where you should highlight genuine attributes paired with self-improvement steps. Behavioral questions starting with \'Tell me about a time when...\' are best answered using the STAR method (Situation, Task, Action, Result). Employers often ask \'Why do you want to work for us?\' to test your research and alignment with their company culture and core values. Discussing your career goals with \'Where do you see yourself in five years?\' demonstrates your long-term commitment and ambition. Handling questions about salary expectations requires preparation through market research to provide a realistic and fair range. Always prepare insightful questions to ask the interviewer at the end, as this shows active engagement and deep interest in the position. Practice mock interviews with a peer or record yourself to improve your body language, tone, and pacing. Staying calm, composed, and authentic throughout the interview process significantly increases your chances of securing a job offer.', 'Ace your next job interview with these tips.', 'uploads/interview.jpg', 'published', '2026-11-02 14:14:35', '2026-11-03 13:24:19'),
(3, 'Strategies for Rapid Career Growth', 'career-growth', 'To advance in your career, you need continuous learning, networking, and proactive leadership initiative. Professional growth rarely happens by accident; it requires setting clear milestones and pursuing advanced certifications or skills relevant to your industry. Building strong relationships with mentors and industry peers opens doors to unadvertised opportunities and valuable career guidance. Take on high-impact projects outside your normal job description to showcase your dedication, versatility, and problem-solving capabilities. Master the art of effective communication, ensuring your achievements and contributions are visible to management and key stakeholders. Embrace feedback constructively, viewing criticism as a catalyst for professional development rather than a setback. Adapt quickly to industry trends, new software tools, and changing business strategies to remain an indispensable asset to your team. Demonstrate leadership qualities by supporting junior colleagues, taking ownership of failures, and driving team-oriented solutions. Periodically review your career trajectory to assess whether you are moving closer to your long-term professional aspirations. Maintaining a strong work ethic combined with strategic networking ensures steady and accelerated career progression.', 'Boost your career trajectory with smart habits.', 'uploads/career.jpg', 'published', '2026-11-02 14:14:35', '2026-11-03 13:24:19'),
(4, 'Effective Workplace Communication', 'career-growth', 'Good communication skills are essential for collaboration, leadership, and long-term professional success in any organization. Active listening is the foundation of clear communication, requiring you to fully concentrate, understand, and respond thoughtfully to colleagues. Written communication, such as emails and slack messages, must be concise, professional, and free of ambiguity to prevent misunderstandings. Constructive feedback should be delivered with empathy, focusing on specific behaviors and actionable improvements rather than personal traits. Non-verbal cues, including eye contact, posture, and tone of voice, play a massive role in how your message is received during meetings. Cross-functional collaboration improves dramatically when team members maintain transparent channels and share updates regularly. Public speaking and presentation skills allow you to pitch ideas effectively and command respect in group settings. Resolving workplace conflicts requires a diplomatic approach, seeking win-win solutions through open dialogue and emotional intelligence. Cultivating an inclusive communication style ensures that every voice on the team feels valued and respected. By continuously refining your communication habits, you build stronger trust and rapport across all organizational levels.', 'Master the art of effective communication at work.', 'uploads/comm.jpg', 'published', '2026-11-02 14:14:35', '2026-11-03 13:24:19'),
(5, 'How to Negotiate Your Salary', 'career-growth', 'Salary negotiation is a critical skill that can impact your earning potential and long-term financial wellbeing. Researching industry standards and average compensation packages for your role in your geographic area is the essential first step. Document your unique accomplishments, successful projects, and extra responsibilities to justify your compensation expectations with concrete evidence. Timing matters immensely; the best moment to negotiate salary is after receiving an official job offer or during annual performance reviews. Practice your negotiation script beforehand to maintain a calm, confident, and professional demeanor during the conversation. Focus on the total compensation package, which can include bonuses, equity, remote work flexibility, and professional development stipends. Avoid naming your salary expectations too early in the hiring process, and instead let the employer make the initial offer if possible. Express strong enthusiasm for the role and company while advocating fairly for your market value. If a company cannot meet your base salary requirement, negotiate for alternative perks like extra paid time off or performance bonuses. Approaching negotiation as a collaborative problem-solving discussion rather than a confrontation leads to a mutually beneficial outcome.', 'Learn how to confidently negotiate your salary.', 'uploads/salary.jpg', 'published', '2026-11-02 14:14:35', '2026-11-03 13:24:19'),
(6, 'Top Resume Formatting Mistakes to Avoid', 'resume-building', 'Resume formatting plays a crucial role in passing through the automated Applicant Tracking Systems (ATS) used by modern companies. One of the most common mistakes job seekers make is using overly complex designs, graphics, or tables that confuse parsing software. Stick to clean, standard fonts like Arial, Calibri, or Times New Roman, and maintain a consistent font size throughout the document. Avoid using non-standard section headings, as ATS relies on recognizable titles like Work Experience, Education, and Skills. Another major error is inconsistent date formatting or leaving employment gaps unexplained without proper context. Ensure your margins are standard (one inch) and avoid cramming too much text into a single page without adequate white space. Proofreading is vital because even a single typo or grammatical error can lead to immediate rejection by recruiters. Save your final document in PDF format unless specifically instructed otherwise by the job application guidelines. Keeping your layout professional and recruiter-friendly maximizes your chances of landing an interview call.', 'Avoid common resume errors', 'uploads/resume2.jpg', 'published', '2026-11-02 14:14:35', '2026-11-02 14:14:35'),
(7, 'Mastering Technical Interviews', 'interview-prep', 'Mastering technical interviews requires a deep understanding of core concepts, problem-solving methodologies, and practical implementation skills. Whether you are interviewing for a software engineering, data science, or IT role, preparation should begin with reviewing fundamental algorithms and data structures. Practice coding problems on platforms like LeetCode or HackerRank, focusing not just on getting the right answer, but on optimizing time and space complexity. During the interview, always communicate your thought process clearly, explaining your approach before diving into writing code or solving equations. If you get stuck, do not panic; calmly discuss potential alternative solutions or edge cases with the interviewer. Behavioral and situational technical questions are also common, where you must explain how you handled past technical challenges or system failures under tight deadlines. Prepare a few well-thought-out questions regarding the company’s tech stack, deployment pipelines, and engineering culture. Consistent mock interviews will help reduce anxiety and build the fluency needed to excel in rigorous technical evaluations.', 'Ace your coding and technical rounds', 'uploads/interview2.jpg', 'published', '2026-11-02 14:14:35', '2026-11-02 14:14:35'),
(8, 'How to Ask for a Promotion Effectively', 'interview-prep', 'Asking for a promotion requires careful timing, documented achievements, and a professional strategy aligned with your company goals. Start by keeping a detailed portfolio of your accomplishments, successful projects, and extra responsibilities you have taken on over time. Schedule a dedicated one-on-one meeting with your manager specifically to discuss your career trajectory and performance development. Frame the conversation around how you can bring even more value to the team and organization, rather than just focusing solely on a title or pay raise. Demonstrate leadership by showing how you have gone above and beyond your standard job description to solve critical business problems. Be open to constructive feedback from your manager regarding areas where you still need growth or skill enhancement. Timing is everything; choose a moment when the company is financially stable and your recent projects have delivered measurable positive results. If the promotion is delayed, ask for a clear, actionable roadmap with specific milestones to achieve over the next few months.', 'Steps to grow in your current role', 'uploads/career2.jpg', 'published', '2026-11-02 14:14:35', '2026-11-02 14:14:35'),
(9, 'Building an Impressive LinkedIn Profile', 'interview-prep', 'An optimized LinkedIn profile acts as your digital resume and networking powerhouse in today\'s competitive professional landscape. Begin with a high-resolution, professional profile picture and a clean background banner that reflects your industry. Craft a compelling headline that goes beyond your current job title by including key skills and value propositions for recruiters. In the \'About\' section, write a engaging summary in the first person, highlighting your career journey, core competencies, and professional passions. Populate your experience section with detailed descriptions of your achievements, using bullet points and quantifiable metrics similar to a great resume. Request recommendations from former colleagues, managers, or clients to add social proof and credibility to your profile. Engage actively with industry content by sharing insightful posts, commenting on relevant discussions, and publishing professional articles. Turn on the \'Open to Work\' feature discreetly for recruiters to let hiring managers know you are actively exploring new career opportunities.', 'Optimize your online professional presence', 'uploads/linkedin.jpg', 'published', '2026-11-02 14:14:35', '2026-11-02 14:14:35'),
(10, 'Handling Stress and Burnout at Work', 'interview-prep', 'Managing workplace stress and preventing burnout is essential for maintaining long-term physical health and professional productivity. Recognize the early warning signs of burnout, such as chronic fatigue, irritability, lack of concentration, and declining work quality. Establish strict boundaries between professional and personal life, especially if you are working remotely or managing hybrid schedules. Prioritize your daily tasks using methods like the Eisenhower Matrix to focus on what is truly important and urgent. Take regular short breaks throughout the day to stretch, walk, or practice deep breathing exercises to reset your mental focus. Communicate openly with your team lead or manager if your workload becomes unmanageable, proposing realistic solutions or timeline adjustments. Engage in hobbies, physical exercise, and adequate sleep outside of work hours to disconnect completely from professional obligations. Remember that self-care is not a luxury, but a necessity for sustained career success and personal happiness.', 'Maintain mental wellbeing and productivity', 'uploads/burnout.jpg', 'published', '2026-11-02 14:14:35', '2026-11-02 14:14:35'),
(11, '5 Tips to Build a Successful Career', 'career-growth', 'Building a successful career requires planning, learning, and consistent effort. Here are five useful tips to help you grow in your career.\r\n\r\n1. Set Clear Goals\r\nDecide what type of career you want and set small, achievable goals.\r\n\r\n2. Improve Your Skills\r\nLearn new skills related to your field. Online courses and practical projects can help you improve.\r\n\r\n3. Create a Good Resume\r\nKeep your resume clear and updated. Mention your education, skills, projects, and experience.\r\n\r\n4. Prepare for Interviews\r\nPractice common interview questions and learn how to explain your skills confidently.\r\n\r\n5. Keep Learning\r\nTechnology and job requirements change over time. Keep learning and improving yourself.\r\n\r\nConclusion:\r\nA successful career takes time and effort. Set goals, improve your skills, and stay motivated to achieve your career dreams.', '5 min read | December 2026', 'images/article.jpg (agar image available hai; warna blank chhod do, agar optional ho)', 'published', '2026-12-09 13:44:56', '2026-12-09 13:44:56');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(191) NOT NULL,
  `location` varchar(191) NOT NULL DEFAULT '',
  `industry` varchar(120) NOT NULL DEFAULT 'General',
  `employees` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `founded` varchar(30) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `hq` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `location`, `industry`, `employees`, `description`, `website`, `founded`, `logo`, `hq`, `created_at`) VALUES
(1, 'Google', '', 'Technology', '180k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(2, 'Microsoft', '', 'Software & Technology', '220k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(3, 'Amazon', '', 'E-Commerce & Technology', '1.5M+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(5, 'TCS', '', 'IT Services', '600k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(6, 'Infosys', '', 'IT & Consulting', '320k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(7, 'Wipro', '', 'IT Services', '230k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(8, 'Stripe', '', 'FinTech', '8k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00'),
(9, 'Mayo Clinic', '', 'Healthcare', '80k+ employees', NULL, NULL, NULL, NULL, NULL, '2026-11-02 13:58:00');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'ARSH', 'arsh.mansuri505@gmail.com', 'Question about Premium plan', 'Hello Jobconnect Team,\r\nI want to know more about the Premium paln.', 'Unread', '2026-12-09 13:22:24');

-- --------------------------------------------------------

--
-- Table structure for table `free_plan_used`
--

CREATE TABLE `free_plan_used` (
  `id` int(11) NOT NULL,
  `email` varchar(190) NOT NULL,
  `used_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `free_plan_used`
--

INSERT INTO `free_plan_used` (`id`, `email`, `used_at`) VALUES
(1, 'arsh.mansuri505@gmail.com', '2026-11-05 05:14:47'),
(2, 'r.a.motors143@gmail.com', '2026-11-05 05:16:51'),
(3, 'techsolutions@gmail.com', '2026-11-08 02:55:03'),
(4, 'techsolution@gmail.com', '2026-11-08 02:56:07'),
(5, 'techsolutionspvtltd@gmail.com', '2026-11-08 03:00:06'),
(6, 'google@comapny.jobconnect.com', '2026-11-08 03:09:58'),
(7, 'stripe505@gmail.com', '2026-11-08 05:00:38'),
(8, 'google123@gmail.com', '2026-11-08 05:17:35'),
(9, 'microsoft550@gmail.com', '2026-11-08 08:47:00'),
(10, 'microsoft505@gmail.com', '2026-11-08 08:48:26'),
(11, 'google1@gmail.com', '2026-11-08 09:01:07'),
(12, 'mayo5@gmail.com', '2026-11-08 09:02:22'),
(13, 'mayo505@gmail.com', '2026-11-08 09:03:22'),
(14, 'rehan1@gmail.com', '2026-11-08 23:32:41'),
(15, 'microsoft123@gmail.com', '2026-11-10 06:57:57'),
(16, 'mayoclinic@gamil.com', '2026-11-18 04:47:50'),
(17, 'google12@gmail.com', '2026-11-22 05:04:12'),
(18, 'google5@gmail.com', '2026-11-22 05:07:03'),
(19, 'tcscom@gmail.com', '2026-12-09 05:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(10) UNSIGNED NOT NULL,
  `employer_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(191) NOT NULL,
  `company_name` varchar(191) NOT NULL,
  `location` varchar(191) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `job_type` varchar(50) NOT NULL DEFAULT 'Full-Time',
  `salary` varchar(120) DEFAULT NULL,
  `description` longtext NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `skills` varchar(400) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `employer_id`, `title`, `company_name`, `location`, `category_id`, `job_type`, `salary`, `description`, `status`, `created_at`, `skills`) VALUES
(138, NULL, 'Backend Engineer', 'Google', 'Bengaluru, India', 1, 'Full-time', '$43k - $58k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-02 08:45:39', NULL),
(139, NULL, 'Frontend Engineer', 'Google', 'Mountain View, USA', 1, 'Full-time', '$145k - $165k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-24 07:45:39', NULL),
(140, NULL, 'Machine Learning Engineer', 'Google', 'Gurugram, India', 1, 'Full-time', '$43k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-19 07:45:39', NULL),
(141, NULL, 'Site Reliability Engineer', 'Google', 'Hyderabad, India', 1, 'Contract', '$35k - $50k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-11-02 08:45:39', NULL),
(142, NULL, 'Software Engineering Intern', 'Google', 'Bengaluru, India', 1, 'Internship', '$8k - $18k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-11-02 08:45:39', NULL),
(143, NULL, 'Product Marketing Manager', 'Google', 'Mountain View, USA', 2, 'Full-time', '$90k - $105k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-18 07:45:39', NULL),
(144, NULL, 'Digital Marketing Specialist', 'Google', 'Gurugram, India', 2, 'Full-time', '$18k - $28k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-17 07:45:39', NULL),
(145, NULL, 'UX Designer', 'Google', 'Hyderabad, India', 5, 'Part-time', '$14k - $22k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. Flexible part-time hours.', 'active', '2026-10-15 07:45:39', NULL),
(146, NULL, 'Visual Designer', 'Google', 'Bengaluru, India', 5, 'Contract', '$50k - $75k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-10-17 07:45:39', NULL),
(147, NULL, 'Cloud Solutions Engineer', 'Microsoft', 'Hyderabad, India', 1, 'Full-time', '$43k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-03 08:45:39', NULL),
(148, NULL, 'Full Stack Developer', 'Microsoft', 'Bengaluru, India', 1, 'Full-time', '$38k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-18 07:45:39', NULL),
(149, NULL, 'DevOps Engineer', 'Microsoft', 'Noida, India', 1, 'Full-time', '$28k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-26 07:45:39', NULL),
(150, NULL, 'Security Engineer', 'Microsoft', 'Redmond, USA', 1, 'Full-time', '$110k - $130k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-18 07:45:39', NULL),
(151, NULL, 'QA Automation Engineer', 'Microsoft', 'Hyderabad, India', 1, 'Contract', '$35k - $50k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-10-26 07:45:39', NULL),
(152, NULL, 'Software Engineering Intern', 'Microsoft', 'Bengaluru, India', 1, 'Internship', '$8k - $14k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-11-01 07:45:39', NULL),
(153, NULL, 'Content Marketing Manager', 'Microsoft', 'Noida, India', 2, 'Full-time', '$28k - $43k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-24 07:45:39', NULL),
(154, NULL, 'Financial Analyst', 'Microsoft', 'Redmond, USA', 4, 'Full-time', '$90k - $120k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-13 07:45:39', NULL),
(155, NULL, 'Product Designer', 'Microsoft', 'Hyderabad, India', 5, 'Part-time', '$14k - $24k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. Flexible part-time hours.', 'active', '2026-10-16 07:45:39', NULL),
(156, NULL, 'UI Designer', 'Microsoft', 'Bengaluru, India', 5, 'Contract', '$50k - $65k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-10-14 07:45:39', NULL),
(157, NULL, 'Software Development Engineer I', 'Amazon', 'Bengaluru, India', 1, 'Full-time', '$28k - $38k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-11 07:45:39', NULL),
(158, NULL, 'Software Development Engineer II', 'Amazon', 'Chennai, India', 1, 'Full-time', '$33k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-17 07:45:39', NULL),
(159, NULL, 'Data Scientist', 'Amazon', 'Hyderabad, India', 1, 'Full-time', '$28k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-26 07:45:39', NULL),
(160, NULL, 'Cloud Support Engineer', 'Amazon', 'Seattle, USA', 1, 'Full-time', '$140k - $160k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-13 07:45:39', NULL),
(161, NULL, 'Java Developer', 'Amazon', 'Bengaluru, India', 1, 'Contract', '$40k - $65k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-11-02 08:45:39', NULL),
(162, NULL, 'SDE Intern', 'Amazon', 'Chennai, India', 2, 'Internship', '$8k - $16k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-10-19 07:45:39', NULL),
(163, NULL, 'Brand Marketing Manager', 'Amazon', 'Hyderabad, India', 2, 'Full-time', '$23k - $38k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-12 07:45:39', NULL),
(164, NULL, 'Finance Analyst', 'Amazon', 'Seattle, USA', 4, 'Full-time', '$95k - $125k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-16 07:45:39', NULL),
(165, NULL, 'Accounts Payable Specialist', 'Amazon', 'Bengaluru, India', 4, 'Part-time', '$16k - $30k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required. Flexible part-time hours.', 'active', '2026-10-19 07:45:39', NULL),
(166, NULL, 'Graphic Designer', 'Amazon', 'Chennai, India', 5, 'Contract', '$45k - $60k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-10-11 07:45:39', NULL),
(167, NULL, 'Java Developer', 'TCS', 'Mumbai, India', 1, 'Full-time', '$28k - $38k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-20 07:45:39', NULL),
(168, NULL, '.NET Developer', 'TCS', 'Pune, India', 1, 'Full-time', '$43k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-14 07:45:39', NULL),
(169, NULL, 'Python Developer', 'TCS', 'Chennai, India', 1, 'Full-time', '$43k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-17 07:45:39', NULL),
(170, NULL, 'Software Testing Engineer', 'TCS', 'Kolkata, India', 1, 'Full-time', '$33k - $48k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-25 07:45:39', NULL),
(171, NULL, 'Mainframe Developer', 'TCS', 'Mumbai, India', 1, 'Contract', '$40k - $65k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-10-16 07:45:39', NULL),
(172, NULL, 'Java Developer Intern', 'TCS', 'Pune, India', 1, 'Internship', '$6k - $16k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-10-10 07:45:39', NULL),
(173, NULL, 'Banking Process Associate', 'TCS', 'Chennai, India', 4, 'Full-time', '$23k - $38k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-02 08:45:39', NULL),
(174, NULL, 'Financial Reporting Analyst', 'TCS', 'Kolkata, India', 4, 'Full-time', '$23k - $38k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-13 07:45:39', NULL),
(175, NULL, 'Business Development Executive', 'TCS', 'Mumbai, India', 2, 'Part-time', '$14k - $22k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results. Flexible part-time hours.', 'active', '2026-11-03 08:45:39', NULL),
(176, NULL, 'Healthcare Data Analyst', 'TCS', 'Pune, India', 3, 'Contract', '$35k - $50k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards. This is a fixed-term contract role.', 'active', '2026-10-15 07:45:39', NULL),
(177, NULL, 'Systems Engineer', 'Infosys', 'Bengaluru, India', 1, 'Full-time', '$43k - $58k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-26 07:45:39', NULL),
(178, NULL, 'Full Stack Developer', 'Infosys', 'Pune, India', 1, 'Full-time', '$33k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-14 07:45:39', NULL),
(179, NULL, 'Cloud Engineer', 'Infosys', 'Mysuru, India', 1, 'Full-time', '$33k - $48k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-21 07:45:39', NULL),
(180, NULL, 'Data Analyst', 'Infosys', 'Hyderabad, India', 1, 'Full-time', '$33k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-16 07:45:39', NULL),
(181, NULL, 'Power Platform Developer', 'Infosys', 'Bengaluru, India', 1, 'Contract', '$50k - $75k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-11-03 08:45:39', NULL),
(182, NULL, 'AI/ML Intern', 'Infosys', 'Pune, India', 1, 'Internship', '$8k - $18k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-10-31 07:45:39', NULL),
(183, NULL, 'Finance Associate', 'Infosys', 'Mysuru, India', 4, 'Full-time', '$18k - $28k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-23 07:45:39', NULL),
(184, NULL, 'Risk Analyst', 'Infosys', 'Hyderabad, India', 4, 'Full-time', '$18k - $28k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-02 08:45:39', NULL),
(185, NULL, 'Digital Marketing Executive', 'Infosys', 'Bengaluru, India', 2, 'Part-time', '$18k - $32k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results. Flexible part-time hours.', 'active', '2026-10-23 07:45:39', NULL),
(186, NULL, 'UI/UX Designer', 'Infosys', 'Pune, India', 5, 'Contract', '$35k - $55k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-10-31 07:45:39', NULL),
(187, NULL, 'Project Engineer', 'Wipro', 'Bengaluru, India', 1, 'Full-time', '$28k - $43k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-18 07:45:39', NULL),
(188, NULL, 'Salesforce Developer', 'Wipro', 'Hyderabad, India', 1, 'Full-time', '$38k - $48k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-24 07:45:39', NULL),
(189, NULL, 'Network Engineer', 'Wipro', 'Chennai, India', 1, 'Full-time', '$43k - $53k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-28 07:45:39', NULL),
(190, NULL, 'DevOps Engineer', 'Wipro', 'Noida, India', 1, 'Full-time', '$33k - $48k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-30 07:45:39', NULL),
(191, NULL, 'Android Developer', 'Wipro', 'Bengaluru, India', 1, 'Contract', '$45k - $70k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. This is a fixed-term contract role.', 'active', '2026-10-14 07:45:39', NULL),
(192, NULL, 'React Developer Intern', 'Wipro', 'Hyderabad, India', 1, 'Internship', '$6k - $12k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-10-20 07:45:39', NULL),
(193, NULL, 'Health Informatics Analyst', 'Wipro', 'Chennai, India', 3, 'Full-time', '$20k - $30k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-27 07:45:39', NULL),
(194, NULL, 'Inside Sales Executive', 'Wipro', 'Noida, India', 2, 'Full-time', '$23k - $33k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-31 07:45:39', NULL),
(195, NULL, 'Accounts Executive', 'Wipro', 'Bengaluru, India', 4, 'Part-time', '$20k - $34k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required. Flexible part-time hours.', 'active', '2026-10-24 07:45:39', NULL),
(196, NULL, 'Graphic Designer', 'Wipro', 'Hyderabad, India', 5, 'Contract', '$40k - $60k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-10-31 07:45:39', NULL),
(197, NULL, 'Payments Risk Analyst', 'Stripe', 'Bengaluru, India', 4, 'Full-time', '$18k - $33k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-16 07:45:39', NULL),
(198, NULL, 'Fraud Operations Analyst', 'Stripe', 'San Francisco, USA', 4, 'Full-time', '$95k - $125k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-11 07:45:39', NULL),
(199, NULL, 'Financial Systems Analyst', 'Stripe', 'Dublin, Ireland', 4, 'Full-time', '$90k - $120k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-23 07:45:39', NULL),
(200, NULL, 'Billing Support Specialist', 'Stripe', 'Singapore', 4, 'Full-time', '$85k - $105k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-01 07:45:39', NULL),
(201, NULL, 'Finance Manager', 'Stripe', 'Bengaluru, India', 4, 'Contract', '$40k - $65k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required. This is a fixed-term contract role.', 'active', '2026-10-23 07:45:39', NULL),
(202, NULL, 'API Engineer Intern', 'Stripe', 'San Francisco, USA', 1, 'Internship', '$30k - $38k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-11-02 08:45:39', NULL),
(203, NULL, 'API Engineer', 'Stripe', 'Dublin, Ireland', 1, 'Full-time', '$120k - $135k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-30 07:45:39', NULL),
(204, NULL, 'Security Engineer', 'Stripe', 'Singapore', 1, 'Full-time', '$130k - $155k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-10-16 07:45:39', NULL),
(205, NULL, 'Product Designer', 'Stripe', 'Bengaluru, India', 5, 'Part-time', '$14k - $28k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. Flexible part-time hours.', 'active', '2026-11-04 08:45:39', NULL),
(206, NULL, 'Growth Marketing Manager', 'Stripe', 'San Francisco, USA', 2, 'Contract', '$100k - $115k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results. This is a fixed-term contract role.', 'active', '2026-10-18 07:45:39', NULL),
(207, NULL, 'Registered Nurse', 'Mayo Clinic', 'Rochester, USA', 3, 'Full-time', '$70k - $90k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-16 07:45:39', NULL),
(208, NULL, 'Clinical Research Coordinator', 'Mayo Clinic', 'Phoenix, USA', 3, 'Full-time', '$65k - $95k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-29 07:45:39', NULL),
(209, NULL, 'Medical Laboratory Technologist', 'Mayo Clinic', 'Jacksonville, USA', 3, 'Full-time', '$65k - $85k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-31 07:45:39', NULL),
(210, NULL, 'Radiology Technician', 'Mayo Clinic', 'Rochester, USA', 3, 'Full-time', '$65k - $95k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-16 07:45:39', NULL),
(211, NULL, 'Patient Care Coordinator', 'Mayo Clinic', 'Rochester, USA', 3, 'Contract', '$85k - $100k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards. This is a fixed-term contract role.', 'active', '2026-11-01 07:45:39', NULL),
(212, NULL, 'Clinical Research Intern', 'Mayo Clinic', 'Phoenix, USA', 3, 'Internship', '$35k - $41k', 'Hands-on internship with mentorship from senior team members. Great opportunity for students and fresh graduates to learn real-world skills.', 'active', '2026-10-21 07:45:39', NULL),
(213, NULL, 'Physical Therapist', 'Mayo Clinic', 'Jacksonville, USA', 3, 'Full-time', '$75k - $100k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-26 07:45:39', NULL),
(214, NULL, 'Medical Records Analyst', 'Mayo Clinic', 'Rochester, USA', 3, 'Full-time', '$80k - $110k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-11-01 07:45:39', NULL),
(215, NULL, 'Health IT Software Engineer', 'Mayo Clinic', 'Rochester, USA', 1, 'Part-time', '$35k - $45k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required. Flexible part-time hours.', 'active', '2026-10-20 07:45:39', NULL),
(216, NULL, 'Healthcare Communications Specialist', 'Mayo Clinic', 'Phoenix, USA', 2, 'Contract', '$90k - $110k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results. This is a fixed-term contract role.', 'active', '2026-11-04 08:45:39', NULL),
(237, NULL, 'Android Developer', 'Google', 'Bengaluru, India', 1, 'Full-time', '$40k - $60k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-07 11:57:00', 'Python, SQL, APIs, Git'),
(238, NULL, 'Interaction Designer', 'Google', 'Mountain View, USA', 5, 'Full-time', '$110k - $135k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers.', 'active', '2026-11-06 11:57:00', 'Figma, UX research, Prototyping, Visual design'),
(239, NULL, 'Software Engineer II', 'Microsoft', 'Hyderabad, India', 1, 'Full-time', '$38k - $55k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-05 11:57:00', 'Python, SQL, APIs, Git'),
(240, NULL, 'Corporate Finance Manager', 'Microsoft', 'Redmond, USA', 4, 'Full-time', '$115k - $140k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-04 11:57:00', 'Excel, Financial reporting, Budgeting, Analysis'),
(241, NULL, 'Motion Designer', 'Microsoft', 'Bengaluru, India', 5, 'Contract', '$45k - $65k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-11-03 11:57:00', 'Figma, UX research, Prototyping, Visual design'),
(242, NULL, 'Data Engineer', 'Amazon', 'Hyderabad, India', 1, 'Full-time', '$35k - $50k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-02 11:57:00', 'Python, SQL, APIs, Git'),
(243, NULL, 'Sales Account Manager', 'Amazon', 'Mumbai, India', 2, 'Full-time', '$25k - $40k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-11-01 11:57:00', 'Campaigns, Analytics, CRM, Communication'),
(244, NULL, 'Digital Marketing Analyst', 'TCS', 'Mumbai, India', 2, 'Full-time', '$16k - $28k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-31 10:57:00', 'Campaigns, Analytics, CRM, Communication'),
(245, NULL, 'Accounts Receivable Analyst', 'TCS', 'Chennai, India', 4, 'Full-time', '$18k - $30k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-10-30 10:57:00', 'Excel, Financial reporting, Budgeting, Analysis'),
(246, NULL, 'UX Researcher', 'TCS', 'Pune, India', 5, 'Part-time', '$14k - $24k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. Flexible part-time hours.', 'active', '2026-10-29 10:57:00', 'Figma, UX research, Prototyping, Visual design'),
(247, NULL, 'Pre-Sales Consultant', 'Infosys', 'Bengaluru, India', 2, 'Full-time', '$28k - $45k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-28 10:57:00', 'Campaigns, Analytics, CRM, Communication'),
(248, NULL, 'Healthcare Analytics Consultant', 'Infosys', 'Pune, India', 3, 'Full-time', '$30k - $48k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-27 10:57:00', 'Patient care, Clinical records, Compliance, Teamwork'),
(249, NULL, 'Marketing Operations Executive', 'Wipro', 'Noida, India', 2, 'Full-time', '$18k - $30k', 'Plan and run campaigns, grow brand reach and work closely with sales and product teams to drive measurable results.', 'active', '2026-10-26 10:57:00', 'Campaigns, Analytics, CRM, Communication'),
(250, NULL, 'Medical Coding Specialist', 'Wipro', 'Chennai, India', 3, 'Full-time', '$16k - $26k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-10-25 10:57:00', 'Patient care, Clinical records, Compliance, Teamwork'),
(251, NULL, 'Brand Designer', 'Wipro', 'Hyderabad, India', 5, 'Contract', '$38k - $55k', 'Design clean, user-friendly experiences from research to final visuals, working closely with product managers and engineers. This is a fixed-term contract role.', 'active', '2026-11-07 11:57:00', 'Figma, UX research, Prototyping, Visual design'),
(252, NULL, 'Backend Engineer', 'Stripe', 'San Francisco, USA', 1, 'Full-time', '$140k - $170k', 'Build, test and ship reliable software features with a collaborative engineering team. Strong problem solving and clean coding skills required.', 'active', '2026-11-06 11:57:00', 'Python, SQL, APIs, Git'),
(253, NULL, 'Treasury Analyst', 'Stripe', 'Dublin, Ireland', 4, 'Full-time', '$85k - $110k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-05 11:57:00', 'Excel, Financial reporting, Budgeting, Analysis'),
(254, NULL, 'Clinical Nurse Specialist', 'Mayo Clinic', 'Rochester, USA', 3, 'Full-time', '$80k - $105k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-11-04 11:57:00', 'Patient care, Clinical records, Compliance, Teamwork'),
(255, NULL, 'Pharmacist', 'Mayo Clinic', 'Phoenix, USA', 3, 'Full-time', '$110k - $130k', 'Support patient care and clinical operations in a fast-paced healthcare environment while following all safety and quality standards.', 'active', '2026-11-03 11:57:00', 'Patient care, Clinical records, Compliance, Teamwork'),
(256, NULL, 'Healthcare Finance Analyst', 'Mayo Clinic', 'Jacksonville, USA', 4, 'Full-time', '$75k - $100k', 'Analyse financial data, support reporting and help the business make sound decisions. Attention to detail and strong Excel skills required.', 'active', '2026-11-02 11:57:00', 'Excel, Financial reporting, Budgeting, Analysis'),
(257, NULL, 'Senior PHP Developer', 'Google', 'Bengaluru, India', 1, 'Remote', '$120K - $150K', 'We are looking for an experienced Senior PHP Developer to join our engineering team. You will design, build and maintain scalable web applications and work closely with product and design teams to deliver features that millions of users rely on.\r\n\r\nKey Responsibilities:\r\n- Develop and maintain web applications using PHP and MySQL.\r\n- Write clean, secure and well-tested code.\r\n- Review code and mentor junior developers.\r\n- Optimize database queries and application performance.\r\n- Work with front-end developers on APIs and integrations.\r\n\r\nRequired Skills:\r\n- 4+ years of experience in PHP (PHP 8 preferred).\r\n- Strong knowledge of MySQL and database design.\r\n- Experience with HTML, CSS and JavaScript.\r\n- Familiarity with Git and version control.\r\n- Good problem-solving and communication skills.\r\n\r\nGood to Have:\r\n- Experience with Laravel or any PHP framework.\r\n- Knowledge of REST APIs and Docker.', 'active', '2026-11-25 07:10:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `job_categories`
--

CREATE TABLE `job_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_categories`
--

INSERT INTO `job_categories` (`id`, `category_name`) VALUES
(5, 'Design & Creative'),
(4, 'Finance'),
(3, 'Healthcare'),
(2, 'Marketing & Sales'),
(1, 'Software Engineering');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan` varchar(20) NOT NULL,
  `amount` int(11) NOT NULL,
  `razorpay_order_id` varchar(64) NOT NULL,
  `razorpay_payment_id` varchar(64) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'created',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `plan`, `amount`, `razorpay_order_id`, `razorpay_payment_id`, `status`, `created_at`) VALUES
(1, 2, 'premium', 299, 'demo_2_1793798567', 'demo_pay_1793798567', 'paid', '2026-11-04 13:22:47'),
(2, 3, 'premium', 299, 'demo_3_1793800649', NULL, 'created', '2026-11-04 13:57:29'),
(3, 5, 'standard', 199, 'demo_5_1793884694', 'DEMO261105663388', 'paid', '2026-11-05 13:18:14'),
(4, 4, 'standard', 199, 'demo_4_1793885795', 'DEMO261105534873', 'paid', '2026-11-05 13:36:35'),
(5, 1, 'standard', 199, 'demo_1_1793886536', 'DEMO261105628156', 'paid', '2026-11-05 13:48:56'),
(6, 6, 'premium', 399, 'demo_6_1793887021', 'DEMO261105338264', 'paid', '2026-11-05 13:57:01'),
(7, 7, 'standard', 199, 'demo_7_1793887676', NULL, 'created', '2026-11-05 14:07:56'),
(8, 8, 'premium', 399, 'demo_8_1793888487', NULL, 'created', '2026-11-05 14:21:27'),
(9, 9, 'standard', 199, 'demo_9_1793889629', NULL, 'created', '2026-11-05 14:40:29'),
(10, 10, 'standard', 199, 'demo_10_1793889778', NULL, 'created', '2026-11-05 14:42:58'),
(11, 10, 'standard', 199, 'demo_10_1793889893', 'DEMO261105664395', 'paid', '2026-11-05 14:44:53'),
(12, 7, 'premium', 399, 'demo_7_1793890432', NULL, 'created', '2026-11-05 14:53:52'),
(13, 1, 'premium', 399, 'demo_1_1793970532', NULL, 'created', '2026-11-06 13:08:52'),
(14, 1, 'premium', 399, 'demo_1_1793970574', 'DEMO261106286127', 'paid', '2026-11-06 13:09:34'),
(15, 7, 'standard', 199, 'demo_7_1794059739', 'DEMO261107868830', 'paid', '2026-11-07 13:55:39'),
(16, 1, 'standard', 199, 'demo_1_1794209389', NULL, 'created', '2026-11-09 07:29:49'),
(17, 1, 'standard', 199, 'demo_1_1794209433', 'DEMO261109200470', 'paid', '2026-11-09 07:30:33'),
(18, 1, 'premium', 399, 'demo_1_1796822160', 'DEMO261209974783', 'paid', '2026-12-09 13:16:00'),
(19, 43, 'standard', 199, 'demo_43_1796824126', 'DEMO261209976968', 'paid', '2026-12-09 13:48:46');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(11) NOT NULL,
  `plan_key` varchar(20) NOT NULL,
  `label` varchar(60) NOT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `period_text` varchar(30) NOT NULL DEFAULT '',
  `days` int(11) NOT NULL DEFAULT 30,
  `app_limit` int(11) NOT NULL DEFAULT 0,
  `features` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_popular` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `plan_key`, `label`, `price`, `period_text`, `days`, `app_limit`, `features`, `is_active`, `is_popular`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'free', 'Free Plan', 0, 'Free', 4, 5, 'Account creation free\nBasic profile\nBasic job search', 1, 0, 1, '2026-11-06 05:37:35', '2026-11-06 05:37:35'),
(2, 'standard', 'Standard Plan', 199, '1 Month', 30, 25, 'Resume builder\nDaily job alerts\nApplication tracking', 1, 0, 2, '2026-11-06 05:37:35', '2026-11-06 06:30:26'),
(3, 'premium', 'Premium Plan', 399, '2 Months', 60, 0, 'Advanced resume builder\nPriority profile visibility\nPersonalized job alerts\nAdvanced application tracking', 1, 1, 3, '2026-11-06 05:37:35', '2026-11-06 05:37:35');

-- --------------------------------------------------------

--
-- Table structure for table `qr_scans`
--

CREATE TABLE `qr_scans` (
  `id` int(11) NOT NULL,
  `order_id` varchar(64) NOT NULL,
  `token` varchar(64) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `scanned_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `qr_scans`
--

INSERT INTO `qr_scans` (`id`, `order_id`, `token`, `user_id`, `created_at`, `scanned_at`) VALUES
(1, 'demo_1_1793886536', '5ffaabfe395422e48c75f6b2', 1, '2026-11-05 05:48:56', '2026-11-05 05:50:18'),
(2, 'demo_6_1793887021', 'fe94bbc66e337896be54bb51', 6, '2026-11-05 05:57:01', '2026-11-05 05:57:52'),
(3, 'demo_7_1793887676', '59cc3b2ab53347b21e4c9a81', 7, '2026-11-05 06:07:56', NULL),
(4, 'demo_8_1793888487', 'dc7aa9d6bb2046a401f1d9e9', 8, '2026-11-05 06:21:27', NULL),
(5, 'demo_9_1793889629', 'e3e5bccddeca09fdf934dab3', 9, '2026-11-05 06:40:29', '2026-11-05 06:41:15'),
(6, 'demo_10_1793889778', '53e67dac07bd3e39c2a42e22', 10, '2026-11-05 06:42:58', '2026-11-05 06:43:35'),
(7, 'demo_10_1793889893', '07389947416ec90dfde2345b', 10, '2026-11-05 06:44:53', '2026-11-05 06:46:04'),
(8, 'demo_7_1793890432', '3fb09acad489129ae59886fb', 7, '2026-11-05 06:53:52', NULL),
(9, 'demo_1_1793970532', '72873b0497ce9ab217376a09', 1, '2026-11-06 05:08:52', NULL),
(10, 'demo_1_1793970574', '77f1a9dce38bd4026d0317fd', 1, '2026-11-06 05:09:34', '2026-11-06 05:09:41'),
(11, 'demo_7_1794059739', 'db74da75fdc436364d59607d', 7, '2026-11-07 05:55:39', '2026-11-07 05:55:46'),
(12, 'demo_1_1794209389', 'e08b0c9dee2c9fbc77dbce43', 1, '2026-11-08 23:29:49', NULL),
(13, 'demo_1_1794209433', '3c0db6ceee663c9f852d8acf', 1, '2026-11-08 23:30:33', '2026-11-08 23:30:38'),
(14, 'demo_1_1796822160', 'fb0563a8124b44c05f7d7ae4', 1, '2026-12-09 05:16:00', '2026-12-09 05:16:11'),
(15, 'demo_43_1796824126', '2f921a0f64cbd8cf1cf08503', 43, '2026-12-09 05:48:46', '2026-12-09 05:48:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'job_seeker',
  `resume` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `plan` varchar(20) NOT NULL DEFAULT 'free',
  `plan_start` datetime DEFAULT NULL,
  `plan_end` datetime DEFAULT NULL,
  `company_claimed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `resume`, `created_at`, `plan`, `plan_start`, `plan_end`, `company_claimed`) VALUES
(1, 'ARSH', 'arsh.mansuri505@gmail.com', '$2y$12$a/U/o3HWvnjYO7mgtAnxqO6nkjEOC845yKYkuz51cLqIhSlWQzJBy', 'job_seeker', NULL, '2026-11-02 13:39:28', 'premium', '2026-12-09 05:16:14', '2027-02-07 05:16:14', 0),
(2, 'SALMAN', 'salman@gmail.com', '$2y$12$InnScJlZHCsMWYBMXQaliuIhxKModOLGip8Ax3L4j7TjYViQPiPh6', 'job_seeker', NULL, '2026-11-04 13:22:47', 'premium', '2026-11-04 05:22:53', '2026-11-12 05:22:53', 0),
(3, 'VASIM KHAN', 'vasim143@gmail.com', '$2y$12$jXVpS.nXp0.pnyO/AmXSgeaM0qy5uphwux8/mHGaUOjl.EDa6v7rW', 'job_seeker', NULL, '2026-11-04 13:57:29', 'free', NULL, NULL, 0),
(4, 'ARSH', 'r.a.motors143@gmail.com', '$2y$12$XsnSGT3HUMwTxF2xUwkyTOoa6eVUj5lhz..uZB5Gfqc6VSn7xv2DS', 'job_seeker', NULL, '2026-11-05 13:16:51', 'standard', '2026-11-05 05:36:40', '2026-12-05 05:36:40', 0),
(5, 'ARSH MANSURI', 'arsh143@gmail.com', '$2y$12$xCYOPfxn5VSN3ttlUy.PTO.f3JiZafceXNLCHwpPTR8JiJZQlETye', 'job_seeker', NULL, '2026-11-05 13:18:14', 'standard', '2026-11-05 05:22:35', '2026-12-05 05:22:35', 0),
(6, 'arsh', 'arsh1@gamil.com', '$2y$12$bJDTYTXOicNdEmluihXX8uP5.nxcOK46f1vvb3Y9dzgtaedMn8hDG', 'job_seeker', NULL, '2026-11-05 13:57:01', 'premium', '2026-11-05 05:57:56', '2027-01-04 05:57:56', 0),
(7, 'JAMIN', 'JAMIN@gmail.com', '$2y$12$cW8gFfyKTRmVJGEZFG8z7OSgQrtJD5QaE0NG0W/V9X21qQluUNbxC', 'job_seeker', NULL, '2026-11-05 14:07:56', 'standard', '2026-11-07 05:55:49', '2026-12-07 05:55:49', 0),
(9, 'arsh vasim mansuri', 'av@gmail.com', '$2y$12$IvdtsLoLhcvqa6Dy2Gw1tessU5QFGn3Ic0/Rhrx6XiTB63YQZybAS', 'job_seeker', NULL, '2026-11-05 14:40:29', 'free', NULL, NULL, 0),
(38, 'Rehan', 'rehan1@gmail.com', '$2y$12$WRILtRXKTxjWIlYknxprhe/NV4J653htJUwO8wCkBsnXycTsLHav6', 'job_seeker', NULL, '2026-11-09 07:32:41', 'free', '2026-11-08 23:32:41', '2026-11-12 23:32:41', 0),
(39, 'Microsoft', 'Microsoft123@gmail.com', '$2y$12$R2OjM4Dc6tbVCdXJr6SIw.qhY6xrN.kYDbvHpN.ubNYcxwCJBmF7a', 'employer', NULL, '2026-11-10 14:57:57', 'free', '2026-11-10 06:57:57', '2026-11-14 06:57:57', 0),
(40, 'Mayo Clinic', 'MayoClinic@gamil.com', '$2y$12$jaq0ywYbGzVITYyviV1sPu6IYoxo9tH8BQPdcX0dBsh8k1dIkA5Ei', 'employer', NULL, '2026-11-18 12:47:50', 'free', '2026-11-18 04:47:50', '2026-11-22 04:47:50', 0),
(41, 'GOOGLE COMPANY', 'google12@gmail.com', '$2y$12$LJC8Clo3dFz.4Iest0pZLuV/g3vxKY.ifv.MYrKVxTN0DJkZapZ5q', 'employer', NULL, '2026-11-22 13:04:12', 'free', '2026-11-22 05:04:12', '2026-11-26 05:04:12', 0),
(42, 'Google', 'google5@gmail.com', '$2y$12$el1L9g/2IcOrlVJDOeI4/OiXy8lHoZVaXPnZOWCdcKKoattu1vi9C', 'employer', NULL, '2026-11-22 13:07:03', 'free', '2026-11-22 05:07:03', '2026-11-26 05:07:03', 0),
(43, 'VASIM', 'a.505@gamil.com', '$2y$12$ZinHDamxM04Zo8RuzJz6hupWfE7jt0CFLcnWCG8RxvgsPNNPeeije', 'job_seeker', NULL, '2026-12-09 13:48:46', 'standard', '2026-12-09 05:49:00', '2027-01-08 05:49:00', 0),
(44, 'TCS', 'TCScom@gmail.com', '$2y$12$HL7NgKTusXTnZRyVdUmMrukFQsHjdp8B0EKiWnqpCgimBxSGTa5K2', 'employer', NULL, '2026-12-09 13:52:32', 'free', '2026-12-09 05:52:32', '2026-12-13 05:52:32', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_subscriptions`
--

CREATE TABLE `user_subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_key` varchar(20) NOT NULL,
  `plan_label` varchar(60) NOT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `days` int(11) NOT NULL,
  `app_limit` int(11) NOT NULL DEFAULT 0,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_subscriptions`
--

INSERT INTO `user_subscriptions` (`id`, `user_id`, `plan_key`, `plan_label`, `price`, `days`, `app_limit`, `start_at`, `end_at`, `created_at`) VALUES
(1, 1, 'premium', 'Premium Plan', 399, 60, 0, '2026-11-06 05:09:47', '2027-01-05 05:09:47', '2026-11-06 05:37:51'),
(2, 4, 'standard', 'Standard Plan', 199, 30, 25, '2026-11-05 05:36:40', '2026-12-05 05:36:40', '2026-11-07 03:02:51'),
(3, 7, 'standard', 'Standard Plan', 199, 30, 25, '2026-11-07 05:55:49', '2026-12-07 05:55:49', '2026-11-07 05:55:49'),
(4, 11, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 02:55:03', '2026-11-12 02:55:03', '2026-11-08 02:55:03'),
(5, 12, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 02:56:07', '2026-11-12 02:56:07', '2026-11-08 02:56:07'),
(6, 13, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 03:00:06', '2026-11-12 03:00:06', '2026-11-08 03:00:06'),
(7, 29, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 03:09:58', '2026-11-12 03:09:58', '2026-11-08 03:09:58'),
(8, 30, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 05:00:38', '2026-11-12 05:00:38', '2026-11-08 05:00:38'),
(9, 32, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 05:17:35', '2026-11-12 05:17:35', '2026-11-08 05:17:35'),
(10, 33, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 08:47:00', '2026-11-12 08:47:00', '2026-11-08 08:47:00'),
(11, 34, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 08:48:26', '2026-11-12 08:48:26', '2026-11-08 08:48:26'),
(12, 35, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 09:01:07', '2026-11-12 09:01:07', '2026-11-08 09:01:07'),
(13, 36, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 09:02:22', '2026-11-12 09:02:22', '2026-11-08 09:02:22'),
(14, 37, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 09:03:22', '2026-11-12 09:03:22', '2026-11-08 09:03:22'),
(15, 1, 'standard', 'Standard Plan', 199, 30, 25, '2026-11-08 23:30:42', '2026-12-08 23:30:42', '2026-11-08 23:30:42'),
(16, 38, 'free', 'Free Plan', 0, 4, 5, '2026-11-08 23:32:41', '2026-11-12 23:32:41', '2026-11-08 23:32:41'),
(17, 39, 'free', 'Free Plan', 0, 4, 5, '2026-11-10 06:57:57', '2026-11-14 06:57:57', '2026-11-10 06:57:57'),
(18, 40, 'free', 'Free Plan', 0, 4, 5, '2026-11-18 04:47:50', '2026-11-22 04:47:50', '2026-11-18 04:47:50'),
(19, 10, 'standard', 'Standard Plan', 199, 30, 25, '2026-11-05 06:46:08', '2026-12-05 06:46:08', '2026-11-22 04:40:04'),
(20, 6, 'premium', 'Premium Plan', 399, 60, 0, '2026-11-05 05:57:56', '2027-01-04 05:57:56', '2026-11-22 04:40:04'),
(21, 5, 'standard', 'Standard Plan', 199, 30, 25, '2026-11-05 05:22:35', '2026-12-05 05:22:35', '2026-11-22 04:40:04'),
(22, 2, 'premium', 'Premium Plan', 399, 60, 0, '2026-11-04 05:22:53', '2026-11-12 05:22:53', '2026-11-22 04:40:04'),
(23, 41, 'free', 'Free Plan', 0, 4, 5, '2026-11-22 05:04:12', '2026-11-26 05:04:12', '2026-11-22 05:04:12'),
(24, 42, 'free', 'Free Plan', 0, 4, 5, '2026-11-22 05:07:03', '2026-11-26 05:07:03', '2026-11-22 05:07:03'),
(25, 1, 'premium', 'Premium Plan', 399, 60, 0, '2026-12-09 05:16:14', '2027-02-07 05:16:14', '2026-12-09 05:16:14'),
(26, 43, 'standard', 'Standard Plan', 199, 30, 25, '2026-12-09 05:49:00', '2027-01-08 05:49:00', '2026-12-09 05:49:00'),
(27, 44, 'free', 'Free Plan', 0, 4, 5, '2026-12-09 05:52:32', '2026-12-13 05:52:32', '2026-12-09 05:52:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_application_job_email` (`job_id`,`user_email`),
  ADD KEY `idx_applications_user` (`user_id`),
  ADD KEY `idx_applications_applied` (`applied_at`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_articles_status` (`status`),
  ADD KEY `idx_articles_category` (`category`),
  ADD KEY `idx_articles_created` (`created_at`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_companies_name` (`company_name`),
  ADD KEY `idx_companies_industry` (`industry`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_messages_created` (`created_at`),
  ADD KEY `idx_contact_messages_status` (`status`);

--
-- Indexes for table `free_plan_used`
--
ALTER TABLE `free_plan_used`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_jobs_created` (`created_at`),
  ADD KEY `idx_jobs_category` (`category_id`),
  ADD KEY `idx_jobs_employer` (`employer_id`),
  ADD KEY `idx_jobs_company` (`company_name`),
  ADD KEY `idx_jobs_location` (`location`);

--
-- Indexes for table `job_categories`
--
ALTER TABLE `job_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_job_categories_name` (`category_name`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_order` (`razorpay_order_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plan_key` (`plan_key`);

--
-- Indexes for table `qr_scans`
--
ALTER TABLE `qr_scans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- Indexes for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sub_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `free_plan_used`
--
ALTER TABLE `free_plan_used`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=258;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `qr_scans`
--
ALTER TABLE `qr_scans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `fk_applications_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_applications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `fk_jobs_category` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jobs_employer` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
