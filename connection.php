<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "ims480";

if (!$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)) {
    die("failed to connect!");
}
