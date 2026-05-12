<?php
include 'session_check.php';
include 'db.php';

$sql = "SELECT matric, name, accesslevel FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Users</title>
</head>
<body>

    <h2>Users List</h2>
    <p>Welcome, <?php echo $_SESSION['name']; ?> | <a href="logout.php">Logout</a></p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['matric'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['accesslevel'] . "</td>";
                echo "<td>
                        <a href='update.php?matric=" . $row['matric'] . "'>Update</a> |
                        <a href='delete.php?matric=" . $row['matric'] . "' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>

    </table>

</body>
</html>