<?php

session_start();

include "../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../views/auth/login.php");
    exit();
}

if(isset($_POST["add_warning"])){

    $user_id = $_POST["user_id"];
    $issued_by = $_SESSION["moderator_id"];
    $reason = $_POST["reason"];

    $sql = "INSERT INTO warnings
            (user_id, issued_by, reason)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iis",
        $user_id,
        $issued_by,
        $reason
    );

    mysqli_stmt_execute($stmt);

    header("Location: ../views/moderator/warnings.php");
    exit();
}

?>