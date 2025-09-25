<?php
$hostName = "db3";
$dbUser = "justthisuser2";
$dbPassword = "mysqlpass2211";
$dbName = "my_database2";
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
if (!$conn) {
    die("Something went wrong");
}
?>