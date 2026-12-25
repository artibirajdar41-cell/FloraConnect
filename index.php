  <?php require_once("lock.php"); ?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title></title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="UTF-8" />
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!-- //Meta tag Keywords -->
	<!-- Custom-Files -->
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
	<!-- Bootstrap css -->
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<!-- Main css -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<link href="css/popuo-box.css" rel="stylesheet" type="text/css" media="all" />
	<!-- pop-up-box -->
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="all" />
	<!-- menu style -->
	<!-- //Custom-Files -->
	<!-- web fonts -->
	<link href="//fonts.googleapis.com/css?family=Lato:100,100i,300,300i,400,400i,700,700i,900,900i&amp;subset=latin-ext" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
	<!-- //web fonts -->
</head>
<body id="allpro">
	<!-- top-header -->
	<?php require_once("header.php"); ?>
	<!-- //navigation -->

	
	<!-- banner -->
	<!--<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
		<!-- Indicators-->
	<!--	<ol class="carousel-indicators">
		<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
		<?php $sqlplist=$DBcon->query("select p.p_id,p.p_name,p.p_price,p.p_proimg,c.c_nm 
										  from product p,category c
										  where p.c_id=c.c_id"); 
				while($srrow=$sqlplist->fetch_array()){ ?>
			<li data-target="#carouselExampleIndicators" data-slide-to="<?php echo $srrow["p_id"]; ?>"></li>
				<?php } ?>
			
			
		</ol>
		<div class="carousel-inner">
		<?php $i=0;
		$sqlplide=$DBcon->query("select p.p_id,p.p_name,p.p_price,p.p_proimg,c.c_nm,p.token
										  from product p,category c
										  where p.c_id=c.c_id
										  AND p.p_flag=0"); 
		while($adrow=$sqlplide->fetch_array()){
										$ap_proimg=$adrow["p_proimg"];
												   $ap_name=$adrow["p_name"];
												   $ap_price=$adrow["p_price"];
												   $ac_nm=$adrow["c_nm"];
												  // $ab_name=$adrow["b_name"];
												   $ap_id=$adrow["p_id"];
												   $atoken=$adrow["token"];
												   $i++;
										  ?>
			<div class="carousel-item item<?php echo $adrow["p_id"]; ?> <?php if($i==1){ echo "active"; } ?>">
				<div class="container">
				<div class="w3l-space-banner">
				<div  style="height: 200px; width: 252px; position: relative; margin: 0 auto; float:right;">
	<img style="position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    top: 0;
    margin: 80px 10px 0px 48px;
    opacity: 1;
    max-width: 50%;
	background: white;
	padding:10px;
	border-radius: 10px;
	    max-height: 100%;
    box-sizing: content-box;
    " src="admin/uploads/<?php echo $ap_proimg;?>" alt="">
											<div class="men-cart-pro">
												<div class="inner-men-cart-pro">
											<a href="single.php?source_ref=<?php echo $atoken; ?>" class="link-product-add-cart">Quick View</a>
												</div>
											</div>
										</div>
										</div>
					<div class="w3l-space-banner">
					<div style=" padding: 6rem !important; " class="carousel-caption  p-sm-4 p-3">
							<p><?php echo $ap_name; ?></p>
							<h3 class="font-weight-bold pt-2 pb-lg-5 pb-4">
								<i class="fas fa-rupee-sign"></i> <span><?php echo $ap_price; ?></span>/-
							</h3>
							<a class="button2" href="single.php?source_ref=<?php echo $atoken; ?>">View Details </a>
						</div>
					</div>
					
				</div>
			</div>
				<?php } ?>
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	</div>-->
	<!-- //banner -->

	<!-- top Products -->
	<div id="page-content" class="ads-grid py-sm-5 py-4">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			<h3 class="tittle-w3l text-center mb-lg-5 mb-sm-4 mb-3">
				<span>Select</span>
				<span></span>Your
				<span>Plant</span></h3>
			<!-- //tittle heading -->
			<div  class="row">
				<!-- product left -->
				<div class="agileinfo-ads-display col-lg-12">
					<div class="wrapper">
						<!-- first section -->
														 <?php
$sqlct=$DBcon->query("SELECT * FROM category");
while($row=$sqlct->fetch_array())
     {
		 $c_id=$row['c_id'];
		 $c_nm=$row['c_nm'];
?>
						<div class="product-sec1 px-sm-4 px-3 py-sm-5  py-3 mb-4">
							<h3 class="heading-tittle text-center font-italic"><?php echo  $c_nm;?></h3>
							<div class="row">
							 <?php
										  $sqlplist=$DBcon->query("select p.p_id,p.p_name,p.p_price,p.token,p.up_price,p.p_proimg,c.c_nm 
										  from product p,category c
										  where p.c_id=c.c_id
										  AND  p.c_id='$c_id'										  
										  AND p.p_flag=0");
                                          while($row=$sqlplist->fetch_array())
                                               {
												   $p_proimg=$row["p_proimg"];
												   $p_name=$row["p_name"];
												   $p_price=$row["p_price"];
												   $up_price=$row["up_price"];
												   $c_nm=$row["c_nm"];
												  // $b_name=$row["b_name"];
												   $p_id=$row["p_id"];
												   $token=$row["token"]; ;
											   ?>
								<div class="col-md-4 product-men mt-5">
									<div class="men-pro-item simpleCart_shelfItem">
										<div class="men-thumb-item text-center" style="height: 200px; width: 200px; position: relative; margin: 0 auto;">
										
											<img  style="position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    top: 0;
    margin: 16px 10px 0px 48px;
    opacity: 1;
    max-width: 50%;
	  max-height: 100%;
    box-sizing: content-box;
    " src="admin/uploads/<?php echo $p_proimg;?>" alt=""/>
											<div class="men-cart-pro">
												<div class="inner-men-cart-pro">
													<a href="single.php?source_ref=<?php echo $token; ?>" class="link-product-add-cart">Quick View</a>
												</div>
											</div>
										</div>
										<div class="item-info-product text-center border-top mt-4 snipcart-details input.button">
											<h4 class="pt-1">
												<a href="#"><?php $string = strip_tags($p_name);

if(strlen($string) > 27){

    // truncate string
    $stringCut = substr($string, 0, 27);
    // make sure it ends in a word so assassinate doesn't become ass...
    $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'..'; 
}
echo $string ; ?></a></h4>
											<div class="info-product-price my-2">
										
<span class="item_price">  <i class="fas fa-rupee-sign"></i><?php echo $p_price;?> /-</span><img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=http%3A%2F%2F192.168.31.207/y2k5/plantsellold/single?source_ref=<?php echo $token;?>&choe=UTF-8" title="" />
											</div>
											<?php if(!isset($_SESSION['userSession'])){ ?>
											<a href="#" data-toggle="modal" data-target="#exampleModal" class="text-white button2 btn ">
								<i class="fas fa-sign-in-alt mr-2"></i> Log In </a>
											<?php }else{ 
											$crt=$DBcon->query("SELECT * FROM cart WHERE u_id='$u_id' AND p_id='$p_id' AND cr_flag='1'");
											$ccnt=$crt->num_rows;
											if($ccnt==0){
											?>
											<a class="button2 btn" href="#" onclick="addcart('<?php echo $p_id; ?>','<?php echo $p_price; ?>')">Add To Cart</a>
											<?php }else{ ?>
												<a class="button2 btn" href="cart.php" >Go To Cart</a>
											<?php } } ?>
										</div>
									</div>
								</div>
								<div style="background: white;
    padding: 20px 20px 30px 20px;
    text-align: left;
    max-width: 650px;
    margin: 40px auto;
    position: relative;
    text-align: center;" id="small-dialog<?php echo $p_id; ?>" class="mfp-hide">
		<div class="select-city">
			<h3>
				<i class="fas fa-rupee-sign"></i> Enter Your Biding Details</h3>
			<form id="fbform" action="javascript:;" name="fbform" onsubmit="savebid()" method="POST">
						<div class="form-group">
							<input type="text" class="form-control" placeholder=" name" id="u_name" name="b_name" value="<?php echo $unm; ?>" readonly required="">
						</div>
						<div class="form-group">
							<textarea  class="form-control" id="baddr" name="baddr"  placeholder="Enter Bid Delivery Address" ><?php echo $u_addr; ?></textarea>
						</div>
						<div class="form-group">
							<input type="text" class="form-control" id="pincode" name="pincode" onkeypress="return isNumberKey(event);" placeholder="pincode" minlength="6" maxlength="6" value="<?php echo $pincode; ?>">
						</div>
						<div class="form-group">
							<input type="text" class="form-control" id="bid_pr" name="bid_pr" onkeypress="return isNumberKey(event);" placeholder="Enter Your Bid Price" maxlength="6" value="">
							<input type="hidden" class="form-control" id="pid" name="pid" value="<?php echo $p_id; ?>">
							<input type="hidden" class="form-control" id="uid" name="uid" value="<?php echo $u_id; ?>">
						</div>
						<div class="sub-w3l">
							<div class="custom-control custom-checkbox mr-sm-2">
								<h3 id="berror"></h3>
							</div>
						</div>
						<div class="right-w3l">
							<input type="submit" class="form-control" id="login" value="Add Bid">
						</div>
						
					</form>
			<div class="clearfix"></div>
		</div>
	</div>
								<?php } ?>
							</div>
						</div>
	 <?php } ?>
						<!-- //first section -->
						<!-- second section -->
						
						<!-- //second section -->
						<!-- third section -->
						
						<!-- //third section -->
						<!-- fourth section -->
						
						<!-- //fourth section -->
					</div>
				</div>
				<!-- //product left -->

				<!-- product right -->
				
			</div>
		</div>
	</div>
	<!-- //top products -->

	<!-- middle section -->
	
	<!-- middle section -->

	<!-- footer -->
	
	<!-- //footer -->
	<!-- copyright -->
	<div class="copy-right py-3">
		<div class="container">
			<p class="text-center text-white">© All rights reserved | Design by
				<a href="#"> .</a>
			</p>
		</div>
	</div>
	<!-- //copyright -->

	<!-- js-files -->
	<!-- jquery -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- //jquery -->

	<!-- nav smooth scroll -->
	<script>
		$(document).ready(function () {
			$(".dropdown").hover(
				function () {
					$('.dropdown-menu', this).stop(true, true).slideDown("fast");
					$(this).toggleClass('open');
				},
				function () {
					$('.dropdown-menu', this).stop(true, true).slideUp("fast");
					$(this).toggleClass('open');
				}
			);
		});
	</script>
	<!-- //nav smooth scroll -->

	<!-- popup modal (for location)-->
	<script src="js/jquery.magnific-popup.js"></script>
	<script>
		$(document).ready(function () {
			$('.popup-with-zoom-anim').magnificPopup({
				type: 'inline',
				fixedContentPos: false,
				fixedBgPos: true,
				overflowY: 'auto',
				closeBtnInside: true,
				preloader: false,
				midClick: true,
				removalDelay: 300,
				mainClass: 'my-mfp-zoom-in'
			});

		});
	</script>
	<!-- //popup modal (for location)-->

	<!-- cart-js -->
	<script src="js/minicart.js"></script>
	<script>
		paypals.minicarts.render(); //use only unique class names other than paypals.minicarts.Also Replace same class name in css and minicart.min.js

		paypals.minicarts.cart.on('checkout', function (evt) {
			var items = this.items(),
				len = items.length,
				total = 0,
				i;

			// Count the number of each item in the cart
			for (i = 0; i < len; i++) {
				total += items[i].get('quantity');
			}

			if (total < 3) {
				alert('The minimum order quantity is 3. Please add more to your shopping cart before checking out');
				evt.preventDefault();
			}
		});
	</script>
	<!-- //cart-js -->

	<!-- password-script -->
	<script>
		window.onload = function () {
			document.getElementById("password1").onchange = validatePassword;
			document.getElementById("password2").onchange = validatePassword;
		}

		function validatePassword() {
			var pass2 = document.getElementById("password2").value;
			var pass1 = document.getElementById("password1").value;
			if (pass1 != pass2)
				document.getElementById("password2").setCustomValidity("Passwords Don't Match");
			else
				document.getElementById("password2").setCustomValidity('');
			//empty string means no validation error
		}
	</script>
	<!-- //password-script -->
	
	<!-- scroll seller -->
	<script src="js/scroll.js"></script>
	<!-- //scroll seller -->

	<!-- smoothscroll -->
	<script src="js/SmoothScroll.min.js"></script>
	<!-- //smoothscroll -->

	<!-- start-smooth-scrolling -->
	<script src="js/move-top.js"></script>
	<script src="js/easing.js"></script>
	<script>
		jQuery(document).ready(function ($) {
			$(".scroll").click(function (event) {
				event.preventDefault();

				$('html,body').animate({
					scrollTop: $(this.hash).offset().top
				}, 1000);
			});
		});
	</script>
	<!-- //end-smooth-scrolling -->

	<!-- smooth-scrolling-of-move-up -->
	<script>
		$(document).ready(function () {
			/*
			var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
			};
			*/
			$().UItoTop({
				easingType: 'easeOutQuart'
			});

		});
	</script>
	<!-- //smooth-scrolling-of-move-up -->

	<!-- for bootstrap working -->
	<script src="js/bootstrap.js"></script>
	<!-- //for bootstrap working -->
	<!-- //js-files -->
	<script type="text/javascript">
function saveuser(){ 
 var u_name=$("#u_name").val();
var u_cont=$("#u_cont").val();
var u_email=$("#u_email").val();
var pincode=$("#pincode").val();
var password=$("#password1").val();
var u_addr=$("#u_addr").val();
//alert(v_name+"xxx"+v_contact+"xxx"+s_id+"xxx"+v_amount+"xxx"+v_addr);
	if(u_name!="" && u_cont!="" && u_email!="" && pincode!="" && password!="" && u_addr!=""){
		var form = $("#fform");
	$.ajax({
            type: 'POST',
            url: 'userdata.php',
            data: form.serialize(),
            success: function(data){  
			//alert(data);
		  if(data == "Success")
		{ 
		  $('#fform')[0].reset();
			location.replace('index.php'); 
		}
		else
		{ 
		//alert(data);
		 $('#rerror').html(data);
		  $('#rerror').show();	
			$('#rerror').fadeOut(5000);
			//$('#fform')[0].reset();
		}
		}                                    	  
         }); 
	}else{
			 $('#rerror').html(data);
		  $('#rerror').show();	
			$('#rerror').fadeOut(5000);
			//$('#fform')[0].reset();
	}
	}
</script>
	<script>
function isCharKey(evt)
      {
	 var charCode= (evt.which) ? evt.which : event.keyCode
         if (charCode!=8 &&(charCode >122  || charCode < 97) && (charCode < 65 || charCode > 90))
		 {
            	    return false;
		  }
         return true;
      }
</script>
<script>
function isNumberKey(evt)
      {
	     var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
		 {
            return false;
		  }
         return true;
      }
</script>
<script type="text/javascript">
function loginData(){ 
$('#login').attr('value', 'Please Wait..');
		var form = $("#signInForm");
		//alert("aaa");
	$.ajax({
            type: 'POST',
            url: 'chk_login.php',
            data: form.serialize(),
            success: function(data){  
		//alert(data);			
		if(data == "Success")
		{ 
			location.reload(); 
		}
		else
		{ 
		  $('#error').html(data);
		  $('#error').show();	
		  $('#error').css('color', 'white');
		  $('#error').css('background', 'Red');
		  $('#error').fadeOut(3000);
		  $('#login').attr('value', 'Login');
		}           	   
		}                                    	  
         });                   
	}
</script>
<script type="text/javascript">
function savebid(){ 
 var uid=$("#uid").val();
var pid=$("#pid").val();
var bid_pr=$("#bid_pr").val();
var baddr=$("#baddr").val();
var pincode=$("#pincode").val();
//alert(v_name+"xxx"+v_contact+"xxx"+s_id+"xxx"+v_amount+"xxx"+v_addr);
	if(uid!="" && pid!="" && bid_pr!="" && baddr!="" && pincode!=""){
		var form = $("#fbform");
	$.ajax({
            type: 'POST',
            url: 'addbid.php',
            data: form.serialize(),
            success: function(data){  
			//alert(data);
		  if(data == "Success")
		{ 
		  $('#fbform')[0].reset();
			location.reload(); 
		}
		else
		{ 
		//alert(data);
		 $('#berror').html(data);
		  $('#berror').show();	
			$('#berror').fadeOut(5000);
			//$('#fform')[0].reset();
		}
		}                                    	  
         }); 
	}else{
			 $('#berror').html(data);
		  $('#berror').show();	
			$('#berror').fadeOut(5000);
			//$('#fform')[0].reset();
	}
	}
</script>
	<script type="text/javascript" >
	function addcart(p_id,p_price){
		//alert(p_id+"xxxx"+p_price);
		$.ajax({
		 type	: "POST",
		 url	: "addcart.php",
		 data   : {p_id:p_id, p_price:p_price},
		 success: function(result){
			 //alert(result);
			 $('#allpro').load(document.URL +  '#allpro');
	        }	
        });
		
	}
	</script>
<script type="text/javascript">
function ser() 
{
var searchbox = $("#searchbox").val();
var dataString = 'searchword='+ searchbox;
	//alert(searchbox);
if(searchbox=='')
{
}
else
{

$.ajax({
type: "POST",
url: "search.php",
data: dataString,
cache: false,
success: function(result)
{
	//alert(result);
$("#carouselExampleIndicators").html(result);
$("#page-content").hide();
	}
});
}return false; 
}
</script>
</body>

</html>