<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// New Post Add
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['content'])) {
    $content = $conn->real_escape_string($_POST['content']);
    if (!empty($content)) {
        $conn->query("INSERT INTO posts (user_id, content) VALUES ('$user_id', '$content')");
    }
}

// Get Posts
$posts = $conn->query("
    SELECT posts.*, users.name
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - Social Media</title>
</head>
<body>
    <h2>Welcome, <?php echo $user_name; ?> !</h2>
    <h3>Create Post</h3>
    <form method="POST">
        <textarea name="content" placeholder="What's on your mind?" required></textarea><br><br>
        <button type="submit">Post</button>
    </form>

    <h3>Recent Posts</h3>
    <?php while ($row = $posts->fetch_assoc()) : ?>
        <div style="border:1px solid #ccc; margin:10px; padding:10px;">
            <b><?php echo $row['name']; ?></b>
            <small><?php echo $row['created_at']; ?></small>
            <p><?php echo $row['content']; ?></p>

            <?php
            // Like count বের করা
            $post_id = $row['id'];
            $likes = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE post_id='$post_id'");
            $like_count = $likes->fetch_assoc()['total'];

            // User already liked কিনা check
            $already = $conn->query("SELECT * FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
            ?>

            <a href="like.php?post_id=<?php echo $row['id']; ?>">
                <?php echo ($already->num_rows > 0) ? "💔 Unlike" : "❤️ Like"; ?>
            </a>
            (<?php echo $like_count; ?> Likes)

            <!-- Comments -->
            <div style="margin-top:10px; padding-left:20px;">
                <b>Comments:</b><br>
                <?php
                $comments = $conn->query("
                    SELECT comments.*, users.name
                    FROM comments
                    JOIN users ON comments.user_id = users.id
                    WHERE comments.post_id='$post_id'
                    ORDER BY comments.created_at ASC
                ");
                while ($c = $comments->fetch_assoc()) {
                    echo "<p><b>{$c['name']}:</b> {$c['comment']} <small>({$c['created_at']})</small></p>";
                }
                ?>

                <!-- Add new comment -->
                <form method="POST" action="comment.php">
                    <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                    <input type="text" name="comment" placeholder="Write a comment..." required>
                    <button type="submit">Reply</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</body>
</html>
