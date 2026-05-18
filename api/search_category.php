<?php

include "../config/db.php";

if(isset($_GET["search"])){

    $search = $_GET["search"];

    $sql = "SELECT * FROM categories WHERE name LIKE ?";

    $search_text = "%$search%";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $search_text);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }

    echo json_encode($data);
}

?>