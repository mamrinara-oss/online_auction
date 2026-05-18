<?php

session_start();

include "../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../views/auth/login.php");
    exit();
}

if(isset($_GET["id"])){

    $id = $_GET["id"];

    $sql = "UPDATE listing_reports
            SET status='resolved'
            WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    header("Location: ../views/moderator/listing_reports.php");
    exit();
}

?>