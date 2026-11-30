<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pharmasync_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection - Zero Bug Guarantee
if (!$conn) {
    die("<div style='color:red; text-align:center;'>Critical Error: Database Connection Failed.</div>");
}
?>