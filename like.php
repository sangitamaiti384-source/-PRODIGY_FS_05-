<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_GET['post_id'];

// Post owner
$post = $conn->query("SELECT user_id FROM posts WHERE id='$post_id'")->fetch_assoc();
$post_owner = $post['user_id'];

$result = $conn->query("SELECT * FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");

if ($result->num_rows > 0) {
    // Unlike
    $conn->query("DELETE FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
} else {
    // Like
    $conn->query("INSERT INTO likes (user_id, post_id) VALUES ('$user_id', '$post_id')");

    // Notification add only if not self-like
    if ($post_owner != $user_id) {
        $conn->query("INSERT INTO notifications (user_id, from_user, type, post_id)
                      VALUES ('$post_owner', '$user_id', 'like', '$post_id')");
    }
}

header("Location: home.php");
exit();
?>
