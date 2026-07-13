<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "reuse_db";
$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if (!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
?>