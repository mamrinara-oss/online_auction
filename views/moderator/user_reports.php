<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM user_reports
        WHERE status='pending'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Reports</title>
    <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>User Reports</h2>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Reporter ID</th>
    <th>Reported User ID</th>
    <th>Reason</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["reporter_id"]; ?></td>
    <td><?php echo $row["reported_user_id"]; ?></td>
    <td><?php echo $row["reason"]; ?></td>
    <td><?php echo $row["description"]; ?></td>
    <td><?php echo $row["status"]; ?></td>

    <td>
        <a href="../../controllers/ResolveUserReportController.php?id=<?php echo $row['id']; ?>">
            Resolve
        </a>

        |

        <a href="../../controllers/EscalateUserReportController.php?id=<?php echo $row['id']; ?>">
            Escalate
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>