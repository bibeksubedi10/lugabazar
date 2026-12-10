<?php

$server = "localhost";
$user = "root";
$pass = "";
$db = "lugabazar";

$conn = mysqli_connect($server, $user, $pass, $db);
if (!$conn) {
    die("Database connection failed.");
}
