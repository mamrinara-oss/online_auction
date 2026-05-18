<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM listings 
        WHERE status='pending_review'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Listings</title>
    <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Pending Listings</h2>

<a href="dashboard.php">
    Back to Dashboard
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Condition</th>
    <th>Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

    <td>
        <?php echo $row["id"]; ?>
    </td>

    <td>
        <?php echo $row["title"]; ?>
    </td>

    <td>
        <?php echo $row["description"]; ?>
    </td>

    <td>
        <?php echo $row["item_condition"]; ?>
    </td>

    <td>
        <?php echo $row["starting_price"]; ?>
    </td>

    <td>
        <?php echo $row["status"]; ?>
    </td>

    <td>

        <a href="../../controllers/ApproveListingController.php?id=<?php echo $row['id']; ?>">
            Approve
        </a>

        |

        <a href="../../controllers/RejectListingController.php?id=<?php echo $row['id']; ?>">
            Reject
        </a>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>