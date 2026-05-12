<?php
include 'session_check.php';
include 'db.php';

$matric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric = '$matric'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $accesslevel = $_POST['accesslevel'];

    $update_sql = "UPDATE users 
                   SET name = '$name', accesslevel = '$accesslevel' 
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
</head>
<body>

    <h2>Update User</h2>

    <form method="POST" action="">
        <label>Matric:</label><br>
        <input type="text" name="matric" value="<?php echo $row['matric']; ?>" readonly><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

        <label>Access Level:</label><br>
        <input type="text" name="accesslevel" value="<?php echo $row['accesslevel']; ?>" required><br><br>

        <input type="submit" value="Update">
        <a href="display.php">Cancel</a>
    </form>

</body>
</html>