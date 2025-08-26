<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$comment = $conn->real_escape_string($_POST['comment']);

if (!empty($comment)) {
    $conn->query("INSERT INTO comments (user_id, post_id, comment) VALUES ('$user_id', '$post_id', '$comment')");

    // Post owner
    $post = $conn->query("SELECT user_id FROM posts WHERE id='$post_id'")->fetch_assoc();
    $post_owner = $post['user_id'];

    // Notification add only if not self-comment
    if ($post_owner != $user_id) {
        $conn->query("INSERT INTO notifications (user_id, from_user, type, post_id)
                      VALUES ('$post_owner', '$user_id', 'comment', '$post_id')");
    }
}

header("Location: home.php");
exit();
?>
