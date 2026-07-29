<?php
$dbname = 'crud';
$dbhost = 'localhost';
$dbpass = '';
$username = 'root';
$conn = mysqli_connect($dbhost, $username, $dbpass, $dbname);
if (!$conn) {

    die("Error:" . mysqli_connect_error());
}
