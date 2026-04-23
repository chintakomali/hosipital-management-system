<?php
// Host, Username, Password, Database Name
$conn = mysqli_connect("localhost", "root", "", "hospital_db",3308);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>