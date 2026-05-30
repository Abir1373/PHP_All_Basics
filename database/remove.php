<?php
include("connection.php");

// Check if ID exists in URL
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Delete query
    $qry = "DELETE FROM employees
            WHERE employee_id = '$id'";

    mysqli_query($conn, $qry);
}

// Redirect back to index page
header("Location: index.php");
exit();
?>