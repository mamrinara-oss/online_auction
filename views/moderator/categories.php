<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

if(!isset($_SESSION["moderator_id"])){
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT * FROM categories";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
  <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Manage Categories</h2>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<h3>Add Category</h3>

<form action="../../controllers/CategoryController.php" method="POST">

    <input type="text" name="name" placeholder="Category Name" required>
    <br><br>

    <textarea name="description" placeholder="Description"></textarea>
    <br><br>

    <input type="number" name="parent_id" placeholder="Parent ID optional">
    <br><br>

    <button type="submit" name="add_category">Add Category</button>

</form>

<br>
<hr>
<br>

<h3>AJAX Category Search</h3>

<input type="text" id="search" placeholder="Search Category">

<button onclick="searchCategory()">Search</button>

<br><br>

<div id="result"></div>

<br>
<hr>
<br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Parent ID</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["name"]; ?></td>
    <td><?php echo $row["description"]; ?></td>
    <td><?php echo $row["parent_id"]; ?></td>

    <td>
        <a href="../../controllers/DeleteCategoryController.php?id=<?php echo $row['id']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

<script>

function searchCategory(){

    var search = document.getElementById("search").value;

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){

        if(this.readyState == 4 && this.status == 200){

            var data = JSON.parse(this.responseText);

            var output = "";

            for(var i = 0; i < data.length; i++){

                output += "<p>" + data[i].name + "</p>";

            }

            document.getElementById("result").innerHTML = output;
        }
    };

    xhttp.open(
        "GET",
        "../../api/search_category.php?search=" + search,
        true
    );

    xhttp.send();
}

</script>

</body>
</html>