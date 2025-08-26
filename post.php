<?php include "config.php"; ?>
<?php if (!isset($_SESSION['user_id'])) header("Location: index.php"); ?>

<?php
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $content = $_POST['content'];
    $image   = "";

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO posts (user_id, content, image) VALUES ('$user_id', '$content', '$image')";
    if ($conn->query($sql)) {
        header("Location: home.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
