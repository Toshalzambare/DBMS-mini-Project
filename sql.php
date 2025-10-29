<?php
// Database connection settings
$host = "localhost";       // server
$user = "root";            // MySQL username
$ps   = "";                // MySQL password (empty if you didn’t set one)
$project = "examdb";       // your database name

// Create connection
$con = mysqli_connect($host, $user, $ps, $project);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
