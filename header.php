<?php
if (!isset($_SESSION)) session_start();
?>
<div style="padding:10px; background:#333; color:white;">
    <a href="home.php" style="color:white; margin-right:15px;">Home</a>
    <a href="trending.php" style="color:white; margin-right:15px;">Trending</a>
    <a href="notifications.php" style="color:white; margin-right:15px;">Notifications</a>
    <a href="profile.php?user_id=<?php echo $_SESSION['user_id']; ?>" style="color:white; margin-right:15px;">My Profile</a>
    <a href="logout.php" style="color:white;">Logout</a>
</div>
<hr>
