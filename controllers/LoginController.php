<?php

session_start();

include "../config/db.php";

if(isset($_POST["login"])){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    if($user && $password == $user["password_hash"]){

        if($user["role"] == "moderator"){

            $_SESSION["moderator_id"] = $user["id"];
            $_SESSION["moderator_name"] = $user["name"];

            header("Location: ../views/moderator/dashboard.php");
            exit();

        }else{

            echo "Only moderator can login here";

        }

    }else{

        echo "Wrong email or password";

    }

}

?>