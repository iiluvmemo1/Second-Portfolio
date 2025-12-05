<?php 

$server = "localhost";
$Username = "root";
$Pass = "";
$database = "db_esha";

$conn = mysqli_connect($server, $Username, $Pass, $database);

if (!$conn) {
    die("<script>alert('Connection Failed.')</script>");
}

?>