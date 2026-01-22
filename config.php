<?php
$conn = mysqli_connect("localhost", "root", "", "coinbaselogin");

if (!$conn) {
    die("DB Connection Failed: " . mysqli_connect_error());
}
?>


