<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

// Mark Message as Read / Status Update
if (isset($_GET['action']) && $_GET['action'] == 'read' && isset($_GET['id'])) {
    $msgId = intval($_GET['id']);
    $updateQuery = "UPDATE contact_messages SET status = 'Read' WHERE id = $msgId";
    mysqli_query($conn, $updateQuery);
    header("Location: admin-manage-messages.php");
    exit();
}

// Delete Message Action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $msgId = intval($_GET['id']);
    $deleteQuery = "DELETE FROM contact_messages WHERE id = $msgId";
    mysqli_query($conn, $deleteQuery);
    header("Location: admin-manage-messages.php");
    exit();
}

$query = "SELECT id, name, email, message, status, created_at FROM contact_messages ORDER BY id DESC";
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
    <link rel="stylesheet" href="admin-manage-messages.css">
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
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
                    // Status default 'Unread' maan kar chal rahe hain agar column khali ho
                    $status = !empty($row['status']) ? $row['status'] : 'Unread';
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td class="msg-text"><?php echo htmlspecialchars($row['message']); ?></td>
                <td>
                    <span class="status-badge <?php echo strtolower($status); ?>">
                        <?php echo $status; ?>
                    </span>
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <?php if($status != 'Read') { ?>
                        <a href="admin-manage-messages.php?action=read&id=<?php echo $row['id']; ?>" class="btn-read">Mark Read</a>
                    <?php } ?>
                    <a href="admin-manage-messages.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Kya aap sach mein is message ko delete karna chahte hain?');">Delete</a>
                </td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="7" class="no-data-msg">Koi messages nahi mile.</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>