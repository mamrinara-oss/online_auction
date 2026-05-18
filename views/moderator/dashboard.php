<?php

session_start();

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Moderator Dashboard</title>
  <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Moderator Dashboard</h2>

<p>
    Welcome <?php echo $_SESSION["moderator_name"]; ?>
</p>

<hr>

<a href="pending_listings.php">Pending Listings</a>
<br><br>

<a href="active_listings.php">Active Listings</a>
<br><br>

<a href="categories.php">Categories</a>
<br><br>

<a href="listing_reports.php">Listing Reports</a>
<br><br>

<a href="user_reports.php">User Reports</a>
<br><br>

<a href="warnings.php">Warnings</a>

</body>
</html>