<!DOCTYPE html>
<html>
<head>
    <title>Moderator Login</title>
    <link rel="stylesheet" href="/ONLINE_AUCTION/assets/css/style.css">
</head>
<body>

<h2>Moderator Login</h2>

<form action="../../controllers/LoginController.php" method="POST">

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
<button type="submit" name="dummmy">Dummy</button>

</form>

</body>
</html>