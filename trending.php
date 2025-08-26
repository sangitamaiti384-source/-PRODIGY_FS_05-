<?php include "config.php"; ?>
<?php if (!isset($_SESSION['user_id'])) header("Location: index.php"); ?>
<?php include "header.php"; ?>

<h2>🔥 Trending Posts</h2>

<?php
$sql = "
SELECT posts.*, users.name,
       (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS like_count,
       (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comment_count
FROM posts
JOIN users ON posts.user_id = users.id
ORDER BY like_count + comment_count DESC
LIMIT 10
";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<b>".$row['name']."</b>: ".$row['content']."<br>";
    if ($row['image']) {
        echo "<img src='uploads/".$row['image']."' width='200'><br>";
    }
    echo "👍 ".$row['like_count']." | 💬 ".$row['comment_count']."<br>";
    echo "<hr>";
}
?>
