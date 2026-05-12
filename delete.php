<?php
include 'session_check.php';
include 'db.php'

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $sql = "DELETE FROM users WHERE matric = '$matric'";

    if (mysqli_query($conn, $sql)) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>