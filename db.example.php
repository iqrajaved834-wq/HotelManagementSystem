<?php

$conn = mysqli_connect("localhost", "root", "", "hoteldb");

if (!$conn) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

?>