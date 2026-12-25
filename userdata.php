<?php require_once("dbconnect.php");
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
{
			$u_name=$_POST['u_name'];						  
			$u_cont=$_POST['u_cont'];	
			$u_pass=md5($_POST['rpassword']);
			$u_flag="1";
			$u_email=$_POST['u_email'];
			$u_addr=$_POST['u_addr'];
			$pincode=$_POST['pincode'];	
			$qry=$DBcon->query("SELECT * FROM  user WHERE  u_contact ='$u_cont'");
			$count=$qry->num_rows;
	if($count >= 1){
		echo "Contact No Already Registered";
	}else{	
				if($regi=$DBcon->query("INSERT INTO user (u_name, u_addr, u_contact, u_email, u_pass, u_flag, pincode) values('$u_name', '$u_addr', '$u_cont', '$u_email', '$u_pass', '$u_flag', '$pincode')"))
				{	
				echo "Success" ;
				}
				else
				{
				echo "registration Fails";
				}
	}
}
?>