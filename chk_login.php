<?php Session_start();
require_once("dbconnect.php");
$error="";
if($_SERVER["REQUEST_METHOD"] == "POST")
{
	if($_POST['username'] && $_POST['lpassword'])
	{
// username and password sent from Form
 $uname=$_POST['username']; 
 $mypassword=$_POST['lpassword']; 
 $upass=md5($mypassword); // Encrypted Password
 $salt=$DBcon->query("SELECT * FROM user WHERE u_contact='$uname' AND u_pass='$upass'");
 $uct=$salt->num_rows;
if($uct==1)
	{
		$userd=$salt->fetch_array();
		$_SESSION['userSession']= $userd["u_id"];
		echo"Success";
	}
	else
	{
		echo "Invalid Username password !";
	}
	}
	}
