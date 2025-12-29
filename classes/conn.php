<?php 
$servername = "localhost";
$username = "root";
$password = "root123"; // Needs to be empty prior to github posting
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>