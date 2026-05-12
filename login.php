<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE matric = '$matric' 
            AND password = '$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['matric'] = $row['matric'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['accesslevel'] = $row['accesslevel'];

        header("Location: display.php");
        exit();
    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Login</h2>

        <form method="POST" action="">
            <label>Matric:</label>
            <input type="text" name="matric" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Login">
        </form>

        <p style="color:red;"><?php echo $error; ?></p>

        <p><a href="register.php">Register</a> here if you have not.</p>
    </div>

</body>
</html>