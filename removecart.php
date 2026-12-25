<?php
include('lock.php');
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
{
	$p_id = $_POST['i'];
	$cr_id=$_POST['cr_id'];
	$ca_dt = time();
	$cr_flag = 1;
					
				if($DBcon->query("DELETE FROM cart WHERE cr_id='$cr_id'"))
				{	
				echo "Success" ;
				}
				else
				{
				echo "Fails upload";
				}
}
?>