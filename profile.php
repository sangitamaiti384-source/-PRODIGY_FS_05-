<?php include "config.php"; ?>
<?php if (!isset($_SESSION['user_id'])) header("Location: index.php"); ?>
<?php include "header.php"; ?>

<?php
$user_id = $_GET['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

$logged_in = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM followers WHERE user_id='$user_id' AND follower_id='$logged_in'");
$is_following = $result->num_rows > 0;
?>

<h2><?php echo $user['name']; ?>'s Profile</h2>

<?php if ($user_id != $logged_in): ?>
    <a href="follow.php?user_id=<?php echo $user_id; ?>">
        <?php echo $is_following ? "Unfollow" : "Follow"; ?>
    </a>
<?php endif; ?>

<hr>
<h3>Posts</h3>

<?php
$result = $conn->query("SELECT * FROM posts WHERE user_id='$user_id' ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    echo "<p>".$row['content']."</p>";
    if ($row['image']) {
        echo "<img src='uploads/".$row['image']."' width='200'><br>";
    }
    echo "<hr>";
}
?>
