<?php include "config.php"; ?>
<?php if (!isset($_SESSION['user_id'])) header("Location: index.php"); ?>

<?php
$user_id     = $_SESSION['user_id'];
$follow_user = $_GET['user_id'];

$result = $conn->query("SELECT * FROM followers WHERE user_id='$follow_user' AND follower_id='$user_id'");

if ($result && $result->num_rows > 0) {
    $conn->query("DELETE FROM followers WHERE user_id='$follow_user' AND follower_id='$user_id'");
} else {
    if ($conn->query("INSERT INTO followers (user_id, follower_id) VALUES ('$follow_user', '$user_id')")) {
        if ($follow_user != $user_id) {
            $conn->query("INSERT INTO notifications (user_id, from_user, type)
                          VALUES ('$follow_user', '$user_id', 'follow')");
        }
    }
}
header("Location: profile.php?user_id=$follow_user");
exit;
?>
