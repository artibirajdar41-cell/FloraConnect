<?php include("lock.php");
if(!isset($_SESSION['userSession'])){
	header("location:index.php");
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
								<th>SL No.</th>
								<th>Product</th>
								<th>Quantity</th>
								<th>Plant Name</th>
								<th>Price</th>
								<th>Remove</th>
							</tr>
						</thead>
						<tbody>
						<?php $grandtotal="";
						while($cartdata=$cr->fetch_array()){
							$p_id=$cartdata['p_id'];
							$p_price=$cartdata['p_price'];
							$p_proimg=$cartdata['p_proimg'];
						$cr_id=$cartdata['cr_id'];
						$ocode=$cartdata['o_code'];
						$o_auth=md5($ocode.$u_id);
						$cr_tot=$cartdata['cr_tot'];
						$cr_qty=$cartdata['cr_qty'];
						$grandtotal += $cr_tot;
						?>
							<tr class="rem1">
								<td class="invert">1</td>
								<td class="invert-image">
									<div class="men-thumb-item text-center" style="height: 120px; width: 200px; position: relative; margin: 0 auto;">
										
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
										</div>
								</td>
								<td class="invert">
									<div class="quantity">
										<div class="quantity-select">
											<a  class="add-qty" onclick="qtaddChange('<?php echo $p_id ;?>','<?php echo $cr_id ;?>','<?php echo $p_price ;?>')"><i class="fa fa-plus"></i></a>
<input id="qty<?php echo $p_id ;?>" style=" width: 20%;" type="text" readonly="readonly" value="<?php echo $cr_qty; ?>" class="qty" name="qty<?php echo $p_id ;?>" >
<a  onclick="qtcutChange('<?php echo $p_id ;?>','<?php echo $cr_id ;?>','<?php echo $p_price ;?>')" class="substract-qty"><i class="fa fa-minus"></i></a>
										</div>
									</div>
								</td>
								<td class="invert"><?php echo $cartdata["p_name"];?></td>
							<td class="invert"><i class="fas fa-rupee-sign"></i> <?php echo $cr_tot;?>/-</td>
								<td class="invert">
									<a class="remove-cart-item" id="it<?php echo $p_id ;?>" onclick="rcart('<?php echo $p_id ;?>','<?php echo $cr_id ;?>')" href="#"><i class="fas fa-times"></i></a>
								</td>
							</tr>
						<?php } ?>
						<tr>
						<td colspan="4" >Grand total</td>
						<td colspan="2"><i class="fas fa-rupee-sign"></i> <?php echo $grandtotal ;?> /-</td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="checkout-left">
				<div class="address_form_agile mt-sm-5 mt-4">
					<h4 class="mb-sm-4 mb-3">Delivery address Details</h4>
					
						<div class="creditly-wrapper wthree, w3_agileits_wrapper">
							<div class="information-wrapper">
								<div class="first-row">
									<div class="controls form-group">
										<input type="text" class="form-control" placeholder="Your Delivery address" value="<?php echo $userRow['u_addr']; ?>" name="addr" id="addr">
									</div>
								</div>
							</div>
						</div>
					
					<div class="checkout-right-basket">
						<a style="color: #fff !important;" onclick="checkout('<?php echo $u_id; ?>','<?php echo $ode; ?>','<?php echo $grandtotal; ?>')">Place order
							<span class="far fa-hand-point-right"></span>
						</a>
					</div>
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
			//alert(uid+"xxxxx"+ocode+"xxxxx"+gtot+"xxx"+addr);
		$.ajax({
		 type	: "POST",
		 url	: "addobill.php",
		 data   : {uid:uid, ocode:ocode, gtot:gtot, addr:addr},
		 success: function(result){
			// alert(result);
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