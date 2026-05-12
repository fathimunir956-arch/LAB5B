<?php
include 'session_check.php';
include 'db.php';

if (!isset($_GET['matric'])) {
    header("Location: display.php");
    exit();
}

$matric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric = '$matric'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "User not found.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accesslevel = $_POST['accesslevel'];

    $update_sql = "UPDATE users 
                   SET name = '$name', 
                       password = '$password',
                       accesslevel = '$accesslevel' 
                   WHERE matric = '$matric'";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Update User</h2>

        <form method="POST" action="">
            <label>Matric:</label>
            <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly>

            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

            <label>Password:</label>
            <input type="text" name="password" value="<?php echo $row['password']; ?>" required>

            <label>Access Level:</label>
            <select name="accesslevel" required>
                <option value="admin" <?php if ($row['accesslevel'] == "admin") echo "selected"; ?>>admin</option>
                <option value="user" <?php if ($row['accesslevel'] == "user") echo "selected"; ?>>user</option>
            </select>

            <input type="submit" value="Update">
        </form>

        <p><a href="display.php">Back to Users List</a></p>
    </div>

</body>
</html>