<?php
// Copy this file to dbconnect.php and enter your own MySQL details.
// Never upload your real dbconnect.php to GitHub.
$DBhost = "localhost";
$DBuser = "root";
$DBpass = "";          // your MySQL password
$DBname = "plantsell";
$DBcon = new MySQLi($DBhost, $DBuser, $DBpass, $DBname);
if ($DBcon->connect_errno) {
    die("ERROR : -> " . $DBcon->connect_error);
}
?>
