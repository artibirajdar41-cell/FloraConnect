<?php
include('lock.php');
if(!isset($_SESSION['userSession'])) {
	header("Location: index.php");
}else{
$query = $DBcon->query("SELECT * FROM user WHERE u_id=".$_SESSION['userSession']);
$userRow=$query->fetch_array();
  $u_id=$userRow['u_id']; 
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
{
	$p_id = $_POST['p_id'];
	$p_price = $_POST['p_price'];
	$ca_dt = time();
	$cr_flag = 1;
						$order=$DBcon->query("SELECT o_id, o_code FROM obill WHERE u_id='$u_id' AND o_flag=1 ORDER BY o_id DESC limit 1");
						$orow=$order->fetch_array();
						$ocnt=$order->num_rows;
										if($ocnt == 0){
											$incode=$ocnt + 1;
											$o_code=date("Y")."ord"."-".$incode;
											$auth=md5($o_code);
										}else{
										$icode=$orow['o_code'];
										$parts = explode('-', "$icode");
										$icnt = $parts[1];
										$incode=$icnt + 1;
										$o_code=date("Y")."ord"."-".$incode;
											$auth=md5($o_code);
										}
									
				if($qry=$DBcon->query("INSERT INTO cart (u_id, p_id, cr_flag, ca_dt, o_code, cr_qty, cr_tot) VALUES ('$u_id', '$p_id', '$cr_flag', '$ca_dt', '$o_code','1','$p_price')"))
				{	
				echo "Success" ;
				}
				else
				{
				echo "Fails upload";
				}
}
}
?>