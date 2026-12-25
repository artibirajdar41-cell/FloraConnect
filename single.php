<?php 
include("lock.php");
 $cotp=$_GET['source_ref'];
if(empty($_GET['source_ref'])){
  header("location: 404");
}
else{
	$token=$cotp;
    $fetchpro=$DBcon->query("select p.*,c.c_nm
										  from product p,category c 
										  where p.c_id=c.c_id
										  AND p.token='$token'");
	$cnt=$fetchpro->num_rows;								  
	if($cnt<=0){
	header("location: 404");
	}else{
								$adrow=$fetchpro->fetch_array();
								   $p_proimg=$adrow["p_proimg"];
												   $p_name=$adrow["p_name"];
												   $p_price=$adrow["p_price"];
												   $up_price=$adrow["up_price"];
												   $c_nm=$adrow["c_nm"];
												  // $b_name=$adrow["b_name"];
												   $p_desc=$adrow["p_desc"];
												   $p_id=$adrow["p_id"];
												   $plink=$adrow["p_link"];
	}
} ?>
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
<script>
// Set the date we're counting down to
var countDownDate<?php echo $p_id; ?> = new Date("<?php echo $b_end_t; ?>").getTime();

// Update the count down every 1 second
var x = setInterval(function() {

    // Get todays date and time
    var now = new Date().getTime();
    
    // Find the distance between now and the count down date
    var distance = countDownDate<?php echo $p_id; ?> - now; 
    
    // Time calculations for days, hours, minutes and seconds
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
    // Output the result in an element with id="demo"
    document.getElementById("demo"+<?php echo $p_id; ?>).innerHTML = days + "d " + hours + "h "
    + minutes + "m " + seconds + "s ";
    
    // If the count down is over, write some text 
    if (distance < 0) {
        clearInterval(x);
        document.getElementById("demo"+<?php echo $p_id; ?>).innerHTML = "EXPIRED";
    }
}, 1000);
</script>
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
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //web fonts -->
</head>
<body>
	<!-- top-header -->
	<?php require_once("header.php"); ?>
	<!-- //navigation -->
	<!-- banner-2 -->
	<!-- //banner-2 -->
	<!-- page -->
	<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
					</li>
					<li><?php echo $p_name; ?> / <?php echo $c_nm; ?>  </li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->

	<!-- Single Page -->
	<div class="banner-bootom-w3-agileits py-5">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			
			<!-- //tittle heading -->
			<div class="row">
				<div class="col-lg-5 col-md-8 single-right-left ">
					<div class="grid images_3_of_2">
						<div class="flexslider">
							<ul class="slides">
								<li data-thumb="admin/uploads/<?php echo $p_proimg;?>" >
									<div class="thumb-image">
										<img style="width:250px;"  src="admin/uploads/<?php echo $p_proimg;?>" data-imagezoom="true" class="img-fluid" alt=""> </div>
								</li>
								
							</ul>
							<div class="clearfix">
							
                        <h5> video </h5>
                          <iframe width="100%" height="315" src="http://www.youtube.com/embed/<?php echo  $plink; ?>?autoplay=1">
</iframe>
                    
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-7 single-right-left simpleCart_shelfItem">
					<h3 class="mb-3"><?php echo $p_name; ?></h3>
					<p class="mb-3">
						<span class="item_price">  <i class="fas fa-rupee-sign"></i><?php echo $p_price;?> /-</span>
					</p>
					
					<div class="product-single-w3l">
						<p class="my-3">
							<i class="far fa-hand-point-right mr-2"></i>
							<ul>
							<?php echo $p_desc; ?>
						</ul>
						<p class="my-sm-4 my-3">
							<i class="fas fa-retweet mr-3"></i><?php //echo $b_name; ?> | <?php echo $c_nm; ?>
						</p>
					</div>
					<div class="occasion-cart">
						<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
						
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
								</fieldset>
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
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- //Single Page -->

	<!-- middle section -->

	<!-- middle section -->

	<!-- footer -->
	
	<!-- //footer -->
	<!-- copyright -->
	<div class="copy-right py-3">
		<div class="container">
			<p class="text-center text-white"> All rights reserved | Design by Virtual Shopping Team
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

	<!-- imagezoom -->
	<script src="js/imagezoom.js"></script>
	<!-- //imagezoom -->

	<!-- flexslider -->
	<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />

	<script src="js/jquery.flexslider.js"></script>
	<script>
		// Can also be used with $(document).ready()
		$(window).load(function () {
			$('.flexslider').flexslider({
				animation: "slide",
				controlNav: "thumbnails"
			});
		});
	</script>
	<!-- //FlexSlider-->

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
			location.replace('index.php'); 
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
			location.reload();
			//$('#allpro').load(document.URL +  '#allpro');
	        }	
        });
		
	}
	</script>
</body>

</html>