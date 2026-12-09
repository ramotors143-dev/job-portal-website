<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

// Delete Message Action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $msgId = intval($_GET['id']);
    $deleteQuery = "DELETE FROM contact_messages WHERE id = $msgId";
    mysqli_query($conn, $deleteQuery);
    header("Location: admin-contact-messages.php");
    exit();
}

$query = "SELECT id, name, email, message FROM contact_messages ORDER BY id DESC";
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
    <title>Manage Contact Messages - JobConnect Admin</title>
    <link rel="stylesheet" href="admin-contact-messages.css">
</head>
<body>

    <div class="admin-container">
        <h2>Manage Contact Messages</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Sender Name</th>
                <th>Email</th>
                <th>Message</th>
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
                <td class="msg-text"><?php echo htmlspecialchars($row['message']); ?></td>
                <td>
                    <a href="admin-contact-messages.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Kya aap sach mein is message ko delete karna chahte hain?');">Delete</a>
                </td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="5" class="no-data-msg">Koi messages nahi mile.</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>