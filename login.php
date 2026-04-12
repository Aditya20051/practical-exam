 
<?php
$conn = mysqli_connect("localhost", "root", "", "test_db");

if (isset($_GET["login"])) {
    $username = $_GET["username"];
    $password = $_GET["password"];

    $sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        echo "<h2>Login successful</h2>";
    } else {
        echo "<h2>Login failed</h2>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<form method="get">
    <input name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button name="login">Login</button>
</form>

</body>
</html>
