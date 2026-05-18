<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM warnings";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Warnings</title>
    <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Warnings</h2>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<h3>Issue New Warning</h3>

<form action="../../controllers/WarningController.php" method="POST">

    <input type="number"
           name="user_id"
           placeholder="User ID"
           required>

    <br><br>

    <textarea name="reason"
              placeholder="Warning reason"
              required></textarea>

    <br><br>

    <button type="submit"
            name="add_warning">

        Add Warning

    </button>

</form>

<br>
<hr>
<br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Issued By</th>
    <th>Reason</th>
    <th>Created At</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

    <td>
        <?php echo $row["id"]; ?>
    </td>

    <td>
        <?php echo $row["user_id"]; ?>
    </td>

    <td>
        <?php echo $row["issued_by"]; ?>
    </td>

    <td>
        <?php echo $row["reason"]; ?>
    </td>

    <td>
        <?php echo $row["created_at"]; ?>
    </td>

</tr>

<?php } ?>

</table>

</body>
</html>