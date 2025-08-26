<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$notifications = $conn->query("
    SELECT notifications.*, users.name, posts.content
    FROM notifications
    JOIN users ON notifications.from_user = users.id
    JOIN posts ON notifications.post_id = posts.id
    WHERE notifications.user_id='$user_id'
    ORDER BY notifications.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
</head>
<body>
    <h2>Your Notifications</h2>
    <a href="home.php">⬅ Back to Home</a>
    <hr>

    <?php while ($n = $notifications->fetch_assoc()): ?>
        <p>
            <b><?php echo $n['name']; ?></b>
            <?php if ($n['type'] == 'like') echo "❤️ liked"; else echo "💬 commented on"; ?>
            your post: "<?php echo $n['content']; ?>"
            <small>(<?php echo $n['created_at']; ?>)</small>
        </p>
    <?php endwhile; ?>
</body>
</html>
