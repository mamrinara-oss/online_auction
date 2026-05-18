<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM listing_reports
        WHERE status='pending'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Listing Reports</title>
    <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Listing Reports</h2>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Listing ID</th>
    <th>Reporter ID</th>
    <th>Reason</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["listing_id"]; ?></td>
    <td><?php echo $row["reporter_id"]; ?></td>
    <td><?php echo $row["reason"]; ?></td>
    <td><?php echo $row["description"]; ?></td>
    <td><?php echo $row["status"]; ?></td>

    <td>
        <a href="../../controllers/ResolveListingReportController.php?id=<?php echo $row['id']; ?>">
            Resolve
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>