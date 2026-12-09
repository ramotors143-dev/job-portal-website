<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $userId = intval($_GET['id']);
    $deleteQuery = "DELETE FROM users WHERE id = $userId";
    mysqli_query($conn, $deleteQuery);
    header("Location: admin-manage-users.php");
    exit();
}

$whereClause = "";
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $roleVal = mysqli_real_escape_string($conn, $_GET['role']);
    $whereClause = " WHERE role = '$roleVal'";
}

// 'created' ko 'created_at' se replace kiya gaya hai
$query = "SELECT id, name, email, role, created_at FROM users" . $whereClause;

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
    <title>Manage Users - JobConnect Admin</title>
    <link rel="stylesheet" href="admin-dashboard.css">
</head>
<body>

    <div class="admin-container">
        <h2>Manage Users</h2>
        
        <div class="filter-links">
            <a href="admin-manage-users.php">All Users</a>
            <a href="admin-manage-users.php?role=job_seeker">Job Seekers</a>
            <a href="admin-manage-users.php?role=employer">Employers</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered Date</th>
                <th>Action</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['role']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="admin-manage-users.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Kya aap sach mein is user ko delete karna chahte hain?');">Delete</a>
                </td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="6" class="no-data-msg">Koi users nahi mile.</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>