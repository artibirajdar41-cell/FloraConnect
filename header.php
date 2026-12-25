<div class="agile-main-top">
		<div class="container-fluid">
			<div class="row main-top-w3l py-2">
				<div class="col-lg-4 header-most-top">
					<p class="text-white text-lg-left text-center">
					</p>
				</div>
				<div class="col-lg-8 header-right mt-lg-0 mt-2">
					<!-- header lists -->
					<ul>
						<li class="text-center border-right text-white">
							<a href="ordhis.php"  class="text-white">
								 Last Order</a>
						</li>
					<?php if(!isset($_SESSION['userSession'])){ ?>
						<li class="text-center border-right text-white">
							<a href="#" data-toggle="modal" data-target="#exampleModal" class="text-white">
								<i class="fas fa-sign-in-alt mr-2"></i> SignIn </a>
						</li>
						<li class="text-center text-white">
							<a href="#" data-toggle="modal" data-target="#exampleModal2" class="text-white">
								<i class="fas fa-sign-out-alt mr-2"></i>Signup </a>
						</li>
					<?php }else{ 
					$query = $DBcon->query("SELECT * FROM user WHERE u_id=".$_SESSION['userSession']);
$userRow=$query->fetch_array();
  $unm=$userRow['u_name']; 
  $u_addr=$userRow['u_addr']; 
  $u_id=$userRow['u_id'];
  $pincode=$userRow['pincode'];
					?>
						<li class="text-center border-right text-white">
							<a href="#"  class="text-white">
								<i class="fa fa-user mr-2"></i> <?php echo $unm ; ?> </a>
						</li>
						<li class="text-center text-white">
							<a href="logout.php?logout" class="text-white">
								<i class="fas fa-sign-out-alt mr-2"></i> logout </a>
						</li>
						
					<?php } ?>
					</ul>
					<!-- //header lists -->
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title text-center">Log In</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form  action='javascript:;' name="signInForm" id="signInForm" method="post" onsubmit="loginData()">
						<div class="form-group">
							<label class="col-form-label">Username</label>
							<input type="text" class="form-control" id="username" maxlength="10" value="" placeholder="Contact No" name="username">
						</div>
						<div class="form-group">
							<label class="col-form-label">Password</label>
							<input class="form-control" type="password" id="password" value="" placeholder="Password" name="lpassword" required="">
						</div>
						<div class="right-w3l">
							<input type="submit" class="form-control" value="Log in">
						</div>
						<div class="sub-w3l">
							<div class="custom-control custom-checkbox mr-sm-2">
								
								<div id="error"></div>
							</div>
						</div>
						<p class="text-center dont-do mt-3">Don't have an account?
							<a href="#" data-toggle="modal" data-target="#exampleModal2">
								Register Now</a>
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- register -->
	<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Register</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
				
					<form id="fform" action='javascript:;' name="fform" onsubmit="saveuser()" Method="POST" >
						<div class="form-group">
							<label class="col-form-label">Your Name</label>
							<input type="text" class="form-control" placeholder=" name" id="u_name" onKeyPress="return isCharKey(event);" name="u_name" required="">
						</div>
						<div class="form-group">
							<label class="col-form-label">Email</label>
							<input type="email" class="form-control"id="u_email" name="u_email" placeholder="Email" required="">
						</div>
						<div class="form-group">
							<label class="col-form-label">Contact</label>
							<input type="text" class="form-control"id="u_cont" maxlength="10" minlength="10" name="u_cont" placeholder="Contact" value="" onKeyPress="return isNumberKey(event);">
						</div>
						<div class="form-group">
							<label class="col-form-label">Pincode</label>
							<input type="text" class="form-control" id="pincode" name="pincode" onKeyPress="return isNumberKey(event);" placeholder="pincode" minlength="6" maxlength="6" value="">
						</div>
						
						<div class="form-group">
							<label class="col-form-label">Address</label>
							<input type="text" class="form-control"type="text" id="u_addr" name="u_addr" placeholder="Address" value="">
						</div>
						
						<div class="form-group">
							<label class="col-form-label">Password</label>
							<input type="password" class="form-control" placeholder=" " maxlength="15"  minlength="8" name="rpassword" id="password1" required="">
						</div>
						<div class="form-group">
							<label class="col-form-label">Confirm Password</label>
							<input type="password" maxlength="15"  minlength="8" class="form-control" placeholder=" " name="Confirm Password" id="password2" required="">
						</div>
						<div class="sub-w3l">
							<div class="custom-control custom-checkbox mr-sm-2">
								<div id="rerror"></div>
								
							</div>
						</div>
						
						<div class="right-w3l">
							<input type="submit" class="form-control" id="login" value="Register">
						</div>
						
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- //modal -->
	<!-- //top-header -->

	<!-- header-bottom-->
	<div class="header-bot">
		<div class="container">
			<div class="row header-bot_inner_wthreeinfo_header_mid">
				<!-- logo -->
				<div class="col-md-3 logo_agile">
					<h1 class="text-center">
						<a href="index.php" class="font-weight-bold font-italic">
							<img src="images/logo2.png" alt=" " class="img-fluid" style="
    margin-left: -28px;
">
						     PLANTSELL</a>
					</h1>
				</div>
				<!-- //logo -->
				<!-- header-bot -->
				<div class="col-md-9 header mt-4 mb-md-0 mb-4">
					<div class="row">
						<!-- search -->
						<div class="col-10 agileits_search">
							
							 <input class="form-control mr-sm-2" type="text" placeholder="Search By Products" id="searchbox"  onkeyup="ser()">
						</div>
						<!-- //search -->
						<!-- cart details -->
						<div class="col-2 top_nav_right text-center mt-sm-0 mt-2">
							<div class="wthreecartaits wthreecartaits2 cart cart box_1">
							<a style="font-size:20px;" href="cart.php"><i style="font-size: 29px;" class="fas fa-cart-arrow-down"></i><span style="color: #fff;
    top: -21px;
    left: 35px;
    font-size: small;
    font-weight: 900;
    border-radius: 24px;" class="product-new-top">
	<?php if(isset($_SESSION['userSession'])){
	$order=$DBcon->query("SELECT o_id, o_code FROM obill WHERE u_id='$u_id' AND o_flag=1 ORDER BY o_id DESC limit 1");
						$orow=$order->fetch_array();
						$ocnt=$order->num_rows;
										if($ocnt == 0){
											$incode=$ocnt + 1;
											$ode=date("Y")."ord"."-".$incode;
											$auth=md5($ode);
										}else{
										$icode=$orow['o_code'];
										$parts = explode('-', "$icode");
										$icnt = $parts[1];
										$incode=$icnt + 1;
										$ode=date("Y")."ord"."-".$incode;
											$auth=md5($ode);
										}
	 $cr=$DBcon->query("SELECT c.*,p.*
FROM cart c, product p
WHERE c.p_id=p.p_id
AND c.o_code ='$ode'
AND c.u_id ='$u_id'");
										echo $ocnt=$cr->num_rows;
	}else{echo"0";} ?></span></a>
									
								</form>
							</div>
						</div>
						<!-- //cart details -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- shop locator (popup) -->
	<!-- //header-bottom -->
	<!-- navigation -->
	