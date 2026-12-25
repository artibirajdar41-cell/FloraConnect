<?php session_start();
require_once("dbconnect.php");
if(isset($_SESSION['userSession'])){
$query = $DBcon->query("SELECT * FROM user WHERE u_id=".$_SESSION['userSession']);
$userRow=$query->fetch_array();
  $u_id=$userRow['u_id'];
}else{}
?>