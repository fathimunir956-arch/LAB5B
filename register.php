<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accessLevel = $_POST['accessLevel'];

    $sql = "INSERT INTO users (matric, name, password, accessLevel)
            VALUES ('$matric', '$name', '$password', '$accessLevel')";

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
</head>
<body>

    <h2>Register User</h2>

    <form method="POST" action="">
        <label>Matric:</label><br>
        <input type="text" name="matric" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Access Level:</label><br>
        <select name="accessLevel" required>
            <option value="">Please select</option>
            <option value="admin">admin</option>
            <option value="user">user</option>
        </select><br><br>

        <input type="submit" value="Register">
    </form>

    <p><?php echo $message; ?></p>

    <p><a href="login.php">Back to Login</a></p>

</body>
</html>