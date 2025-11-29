<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lifecoach-master"; 

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Bağlantı xətası: " . $conn->connect_error);
}
?>
