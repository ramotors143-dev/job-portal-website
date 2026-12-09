
<?php
require_once 'config.php';

$msg = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $cname = trim($_POST['company_name'] ?? '');
    $cemail = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($cname === '' || $cemail === '' || $password === '') {
        $msg = "Please fill in all fields.";
        $msg_type = "error";
    } else {

        $cpass = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, 'employer')"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $cname,
                $cemail,
                $cpass
            );

            if (mysqli_stmt_execute($stmt)) {
                $msg = "Company registered successfully!";
                $msg_type = "success";
            } else {
                if (mysqli_stmt_errno($stmt) == 1062) {
                    $msg = "This email is already registered.";
                } else {
                    $msg = "Registration failed. Please try again.";
                }

                $msg_type = "error";
            }

            mysqli_stmt_close($stmt);
        } else {
            $msg = "Unable to process registration.";
            $msg_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Company Registration - JobConnect</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="company_register.css">
</head>

<body>

<div class="app-container">

    <header>
        <a href="index.php" class="logo">JobConnect</a>
        <a href="login.php" class="login-link">Log In</a>
    </header>

    <div class="main-layout">

        <div class="hero-section">
            <h1>Register Your Company</h1>
            <p>Post vacancies and connect with top-tier professional talents seamlessly.</p>
        </div>

        <?php if ($msg !== ''): ?>
            <div class="alert <?php echo $msg_type === 'error' ? 'alert-error' : ''; ?>">
                <i class="fa-solid <?php echo $msg_type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check'; ?>"></i>
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="form-card">

            <form action="company-register.php" method="POST">

                <div class="form-group">
                    <label>Company Name *</label>
                    <input
                        type="text"
                        name="company_name"
                        class="form-control"
                        placeholder="e.g. Acme Corp"
                        required>
                </div>

                <div class="form-group">
                    <label>Official Email *</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="hr@acme.com"
                        required>
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required>
                </div>

                <button type="submit" class="btn">
                    Register Company Account
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
