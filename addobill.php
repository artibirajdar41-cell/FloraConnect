<?php
include('lock.php');
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
{
	$cuid = $_POST['uid'];
	$cocode = $_POST['ocode'];
	$o_auth=md5($cocode.$cuid);
	$gtot = $_POST['gtot'];
	$addr= $_POST['addr'];
	$ob_dt = time();
	$ob_flag = 1;
if($qryi=$DBcon->query("INSERT INTO obill (o_code, u_id, o_flag, o_tot, o_auth, o_addr, ob_dt) VALUES ('$cocode', '$cuid', '$ob_flag', '$gtot', '$o_auth', '$addr', '$ob_dt')"))
				{
					$last = $DBcon->insert_id; 	
				if($edit_cart=$DBcon->query("UPDATE  cart SET  on_id = '$last', cr_flag='2' WHERE  o_code='$cocode' AND u_id='$cuid'")){
						echo "Success" ;
					
				}
				else
				{
				echo "Fails upload";
				}
				}
				else
				{
				echo "Fails upload";
				}
}
?>