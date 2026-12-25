<?php
require_once('lock.php');
if($_POST)
{
$q=$_POST['searchword'];
$sqlplist=$DBcon->query("SELECT p.p_id, p.p_name, p.p_price, p.token, p.up_price, p.p_proimg, c.c_nm, b.b_name
FROM product p, category c, brand b
WHERE p.c_id = c.c_id
AND p.b_id = b.b_id
AND p.p_name LIKE  '%$q%'"); ?>
<div class="ads-grid py-sm-5 py-4">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			<!-- //tittle heading -->
			<div class="row">
				<!-- product left -->
				<div class="agileinfo-ads-display col-lg-12">
					<div class="wrapper">
						<!-- first section -->			 
						<div class="product-sec1 px-sm-4 px-3 py-sm-5  py-3 mb-4">
							<div class="row">
							 <?php  
                                          while($row=$sqlplist->fetch_array())
                                               {
												   $p_proimg=$row["p_proimg"];
												   $p_name=$row["p_name"];
												   $p_price=$row["p_price"];
												   $up_price=$row["up_price"];
												   $c_nm=$row["c_nm"];
												   $b_name=$row["b_name"];
												   $p_id=$row["p_id"];
												   $b_end_t=$row['token'] ;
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
													<a href="single.php?source_ref=<?php echo base64_encode($p_id); ?>" class="link-product-add-cart">Quick View</a>
												</div>
											</div>
										</div>
										<div class="item-info-product text-center border-top mt-4 snipcart-details input.button">
											<h4 class="pt-1">
												<a href="single.php"><?php $string = strip_tags($p_name);

if(strlen($string) > 27){

    // truncate string
    $stringCut = substr($string, 0, 27);
    // make sure it ends in a word so assassinate doesn't become ass...
    $string = substr($stringCut, 0, strrpos($stringCut, ' ')).'..'; 
}
echo $string ; ?></a></h4>
											<div class="info-product-price my-2">
										<b id="demo<?php echo $p_id; ?>"></b><br>
												<span class="item_price"><i class="fas fa-rupee-sign"></i><?php echo $p_price;?> /-</span><br>
											</div>
											<?php if(!isset($_SESSION['userSession'])){ ?>
											<a href="#" data-toggle="modal" data-target="#exampleModal" class="text-white button2 btn ">
								<i class="fas fa-sign-in-alt mr-2"></i> Log In </a>
											<?php }else{ 
											?>
											<a class="button2 btn  popup-with-zoom-anim " href="#small-dialog<?php echo $p_id; ?>">Add to cart</a>
											<?php } ?>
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
<?php } } ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>