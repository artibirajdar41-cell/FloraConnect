<?php require_once("dbconnect.php");
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
{
			$u_id=$_POST['uid'];						  
			$p_id=$_POST['pid'];	
			$baddr=$_POST['baddr'];
			$pincode=$_POST['pincode'];	
			$bid_pr=$_POST['bid_pr'];
			$flag="1";
			$time=time();
			$qry=$DBcon->query("SELECT * FROM  product WHERE p_id='$p_id' AND up_price <'$bid_pr'");
			$count=$qry->num_rows;
	if($count == 1){
if($DBcon->query("INSERT INTO bid_his (p_id, u_id, bd_price, bd_time, bd_flag) VALUES ('$p_id', '$u_id', '$bid_pr', '$time', '$flag')") && $DBcon->query("UPDATE  product SET  u_id='$u_id', up_price ='$bid_pr' WHERE  p_id ='$p_id'"))
				{	
				echo "Success" ;
				}
				else
				{
				echo "registration Fails";
				}
	}else{	
				echo "Please Enter higher bid";
	}
}
?>