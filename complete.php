<?php 
include("lock.php");
$outh_url=$_GET['source_ref'];
if(empty($_GET['source_ref'])) {
  header("location: 404");
}
else{
	$rowup = $DBcon->query("SELECT * FROM  obill WHERE u_id='$u_id' AND o_auth='$outh_url'");
	$obrow=$rowup->fetch_array();
	$obcnt=$rowup->num_rows;
	if($obcnt<=0){
	header("location: 404");
	}else{
	$ord_code =$obrow['o_code'];
	$o_id =$obrow['o_id'];
	$ob_dt=date("d/m/Y",$obrow['ob_dt']);
	$o_tot=$obrow['o_tot'];
	$o_addr=$obrow['o_addr'];
}
}
	?>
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
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //web fonts -->

</head>

<body>
	<!-- top-header -->
	<?php require_once("header.php"); ?>
	<!-- shop locator (popup) -->
	<!-- //header-bottom -->
	<!-- navigation -->
	<!-- //navigation -->

	<!-- banner-2 -->
	<!-- //banner-2 -->
	<!-- page -->
	<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
						<a href="index.php">Home</a>
						<i>|</i>
					</li>
					<li>Checkout</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->
	<!-- checkout page -->
	<div class="privacy py-sm-5 py-4">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			<!-- //tittle heading -->
			<div id="done" class="checkout-right">
				<div class="table-responsive">
					<table class="timetable_sub">
						<thead>
							<tr>
								<th>Order ID.</th>
								<th>Order Date</th>
								<th>Delivery Address</th>
								<th>Payable Amount</th>
							</tr>
						</thead>
						<tbody>
							<tr class="rem1">
								<td class="invert"><?php echo $ord_code; ?></td>
								<td class="invert">
									<?php echo $ob_dt; ?>
								</td>
								<td class="invert">
									<?php echo $o_addr; ?>
								</td>
								
								<td class="invert">
									<i class="fas fa-rupee-sign"></i>  <?php echo $o_tot; ?> /-
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			
		</div>
	</div>
	<!-- //checkout page -->

	<!-- middle section -->
	
	<!-- middle section -->

	<!-- footer -->
	
	<!-- //footer -->
	<!-- copyright -->
	<div class="copy-right py-3">
		<div class="container">
	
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

	<!-- quantity -->
	<script>
		$('.value-plus').on('click', function () {
			var divUpd = $(this).parent().find('.value'),
				newVal = parseInt(divUpd.text(), 10) + 1;
			divUpd.text(newVal);
		});

		$('.value-minus').on('click', function () {
			var divUpd = $(this).parent().find('.value'),
				newVal = parseInt(divUpd.text(), 10) - 1;
			if (newVal >= 1) divUpd.text(newVal);
		});
	</script>
	<!--quantity-->
	<script>
		$(document).ready(function (c) {
			$('.close1').on('click', function (c) {
				$('.rem1').fadeOut('slow', function (c) {
					$('.rem1').remove();
				});
			});
		});
	</script>
	<script>
		$(document).ready(function (c) {
			$('.close2').on('click', function (c) {
				$('.rem2').fadeOut('slow', function (c) {
					$('.rem2').remove();
				});
			});
		});
	</script>
	<script>
		$(document).ready(function (c) {
			$('.close3').on('click', function (c) {
				$('.rem3').fadeOut('slow', function (c) {
					$('.rem3').remove();
				});
			});
		});
	</script>
	<!-- //quantity -->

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
	<script type="text/javascript" >
	function qtaddChange(p_id,cr_id,price){
		//alert(p_id+"xxx"+cr_id+"xxx"+price);
		var qty = $("#qty"+p_id).val();
		var qtty= parseInt(qty)+ parseInt("1");
			//alert(p_id+"xxx"+qtty+"xxxx"+cr_id+"xxx"+price);
		$.ajax({
		 type	: "POST",
		 url	: "editqty.php",
		 data   : {p_id:p_id,qtty:qtty,cr_id:cr_id,price:price},
		 success: function(result){
			$('#done').load(document.URL +  ' #done');
	        }	
        });
	}
	</script>
	<script type="text/javascript" >
	function qtcutChange(p_id,cr_id,price){
	//alert(p_id+"xxx"+cr_id+"xxx"+price);
		var qty = $("#qty"+p_id).val();
		var qtty= parseInt(qty) - parseInt("1");
		if(qtty > 0){
		//alert(p_id+"xxx"+qtty+"xxxx"+cr_id+"xxx"+price);
		$.ajax({
		 type	: "POST",
		 url	: "editqty.php",
		 data   : {p_id:p_id,qtty:qtty,cr_id:cr_id,price:price},
		 success: function(result){
			$('#done').load(document.URL +  ' #done');
	        }	
        });
		}
	}
	</script>
		<script type="text/javascript" >
	function rcart(i,cr_id){
		//alert("rcart"+i);
		$("#it"+i).attr("onclick","cart("+i+")");
		$.ajax({
		 type	: "POST",
		 url	: "removecart.php",
		 data   : {i:i,cr_id:cr_id},
		 success: function(result){
			 $('#ccnt').load(document.URL +  ' #ccnt');
			  $('#ccntee').load(document.URL +  ' #ccntee');
			  $('#done').load(document.URL +  ' #done');
	        }	
        });
	}
	</script>
	   
	<script type="text/javascript" >
	function checkout(uid, ocode, gtot){
			var addr = $("#addr").val();
			$("#final").attr("onclick","");
			$("#final").attr("value","please Wait");
			if(addr!="" && ocode!="" && gtot!=""){
			alert(uid+"xxxxx"+ocode+"xxxxx"+gtot+"xxx"+addr);
		$.ajax({
		 type	: "POST",
		 url	: "addobill.php",
		 data   : {uid:uid, ocode:ocode, gtot:gtot, addr:addr},
		 success: function(result){
			 alert(result);
			$('#done').load(document.URL +  ' #done');
			$("#final").attr("onclick","");
			setTimeout(' window.location.href = "complete?source_ref=<?php echo $o_auth; ?>"; ',1000);
	        }	
        });
			}else{
				 $("#final").attr("onclick","");
			}
	}
	</script>
	<!-- for bootstrap working -->
	<script src="js/bootstrap.js"></script>
	<!-- //for bootstrap working -->
	<!-- //js-files -->

</body>

</html>