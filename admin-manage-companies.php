<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

// Add Company Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_company'])) {
    $companyName = trim($_POST['company_name'] ?? '');
    $location = trim($_POST['location'] ?? '');

    if ($companyName !== '' && $location !== '') {
        $stmt = $conn->prepare('INSERT INTO companies (company_name, location) VALUES (?, ?)');
        if ($stmt) {
            $stmt->bind_param('ss', $companyName, $location);
            $stmt->execute();
            $stmt->close();
        }
        header('Location: admin-manage-companies.php');
        exit();
    }
}

// Delete Company Action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $companyId = intval($_GET['id']);
    $deleteQuery = "DELETE FROM companies WHERE id = $companyId";
    mysqli_query($conn, $deleteQuery);
    header("Location: admin-manage-companies.php");
    exit();
}

$query = "SELECT id, company_name, location FROM companies";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Companies - JobConnect Admin</title>
    <link rel="stylesheet" href="admin-manage-companies.css">
</head>
<body>

    <div class="admin-container">
        <h2>Manage Companies</h2>

        <!-- Add Company Form -->
        <div class="form-container">
            <h3>Add New Company</h3>
            <form action="" method="POST" class="add-company-form">
                <input type="text" name="company_name" placeholder="Company Name" required>
                <input type="text" name="location" placeholder="Location" required>
                <button type="submit" name="add_company" class="btn-add">Add Company</button>
            </form>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Company Name</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td>
                    <a href="admin-manage-companies.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Kya aap sach mein is company ko delete karna chahte hain?');">Delete</a>
                </td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="4" class="no-data-msg">Koi companies nahi mili.</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>