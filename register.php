<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accesslevel = $_POST['accesslevel'];

    $sql = "INSERT INTO users (matric, name, password, accesslevel)
            VALUES ('$matric', '$name', '$password', '$accesslevel')";

    if (mysqli_query($conn, $sql)) {
        $message = "User registered successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Register User</h2>

        <form method="POST" action="">
            <label>Matric:</label>
            <input type="text" name="matric" required>

            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Access Level:</label>
            <select name="accesslevel" required>
                <option value="">Please select</option>
                <option value="admin">admin</option>
                <option value="user">user</option>
            </select>

            <input type="submit" value="Register">
        </form>

        <p><?php echo $message; ?></p>

        <p><a href="login.php">Back to Login</a></p>
    </div>

</body>
</html>