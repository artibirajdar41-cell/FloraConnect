<?php
require_once('lock.php');
if($_SERVER['REQUEST_METHOD'] == "POST")
{
	$p_id = $_POST['p_id'];
	$cr_id = $_POST['cr_id'];
	$qty = $_POST['qtty'];
	$price = $_POST['price'];
	$cr_tot=$price*$qty;
	$u_id = $user['u_id'];
	$ca_dt = time();		
				if($DBcon->query("UPDATE cart SET cr_qty='$qty', cr_tot='$cr_tot' WHERE  cr_id = '$cr_id'"))
				{	
				echo "Success" ;
				}
				else
				{
				echo "Fails upload";
				}
}
?>