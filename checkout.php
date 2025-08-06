<?php include('header.php');

if(!isset($_SESSION['user_id'])){
	print('<script>window.location.href="index.php"</script>');
}

if(isset($_SESSION['user_id']))
{
		if(!isset($_SESSION['order_id'])){
		$order='0123456789';
        $number='OR'.substr(str_shuffle($order), 0,6);
        $_SESSION['order_id']=$number;
    }

	    $sql=$conn->prepare("select * from billing_add where userid=?");
        $sql->execute(array($_SESSION['user_id']));
        $numB=$sql->rowCount();
		
	
	$all_games=$conn->prepare("select * from game where game_id=?");
	$all_games->execute(array($_GET['chk']));
	$numProduct=$all_games->rowcount();
	$item=$all_games->fetch();
}



if(isset($_POST['next'])){

	if(empty($_POST['payment_method'])){
		$msg1="Please select payment method";
	}
	elseif(empty($_POST['name'])){
		$msg1="Please enter name";
	}
	elseif(empty($_POST['email'])){
		$msg1="Please enter email";
	}
	elseif(empty($_POST['phone'])){
		$msg1="Please enter phone number";
	}
	elseif(empty($_POST['state'])){
		$msg1="Please enter state";
	}
	elseif(empty($_POST['city'])){
		$msg1="Please enter city";
	}
	elseif (empty($_POST['country'])) {
		$msg1="Please select country";
	}
	elseif (empty($_POST['zip'])) {
		$msg1="Please enter Pin code";
	}
	elseif (empty($_POST['address'])) {
		$msg1="Please enter address";
	}
	else{

if($numB>0){
$insertBilling=$conn->prepare("update billing_add set billing_name=?,billing_email=?,billing_phone=?,billing_state=?,billing_city=?,billing_country=?,billing_zip=?,billing_address=? where userid=?");
$insertBilling->execute(array($_POST['name'],$_POST['email'],$_POST['phone'],$_POST['state'],$_POST['city'],$_POST['country'],$_POST['zip'],$_POST['address'],$_SESSION['user_id']));
}
else
{
	$insertBilling=$conn->prepare("insert into billing_add set billing_name=?,billing_email=?,billing_phone=?,billing_state=?,billing_city=?,billing_country=?,billing_zip=?,billing_address=?,userid=?");
$insertBilling->execute(array($_POST['name'],$_POST['email'],$_POST['phone'],$_POST['state'],$_POST['city'],$_POST['country'],$_POST['zip'],$_POST['address'],$_SESSION['user_id']));
}

		
		
		$check=$conn->query("select * from orders where product_id='".$_GET['chk']."' and order_id='".$_SESSION['order_id']."' ");
		$num=$check->rowCount();
		$game=$conn->prepare("select * from game where game_id=?");
		$game->execute(array($_GET['chk']));
		$game=$game->fetch();

		if($_POST['payment_method']==1){
		
	}

if($num>0)
{
	$conn->query("delete from orders where order_id='".$_SESSION['order_id']."'");
	$insertorder=$conn->query("insert into orders set product_id='".$_GET['chk']."',price='".$game['game_price']."',qty=1,order_id='".$_SESSION['order_id']."',user_id='".$_SESSION['user_id']."', totalprice='".$game['game_price']."',date='".date('Y-m-d H:i:s')."',added_by='".$game['userid']."' ");

}
else{
		$insertorder=$conn->query("insert into orders set product_id='".$_GET['chk']."',price='".$game['game_price']."',qty=1,order_id='".$_SESSION['order_id']."',user_id='".$_SESSION['user_id']."', totalprice='".$game['game_price']."',date='".date('Y-m-d H:i:s')."',added_by='".$game['userid']."' ");
		
	} 

		if($insertBilling){
			if($_POST['payment_method']==2){
			echo '<script>window.location.href="stripe/index.php"</script>';
			}
			else{
				$wallet_money = $conn->prepare("select * from users where user_id=?");
		$wallet_money->execute(array($_SESSION['user_id']));
		$wallet_money = $wallet_money->fetch();

		if($wallet_money['wallet_balance'] < $game['game_price']){
			print('<script>alert("Your wallet balance is low. Select other option.")</script>');
		}
		else{
			$current_balance = $wallet_money['wallet_balance']-$game['game_price'];
			$new_update = $conn->prepare("update users set wallet_balance=? where user_id=?");
			$new_update->execute(array(number_format($current_balance),$_SESSION['user_id']));
			echo '<script>window.location.href="success-process.php"</script>';
			}
			
			}
		}
		else{
			$msg1="Something Went Wrong";
		}
	}
}


?>
<style>
	input[type="text"],input[type="email"],.text-area,.country{
		color: #000;
	}
</style>

 <script>

function Falias11R(e) {
    var regex = new RegExp("^\s*[\A-Za-z _\]\+\s*$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}
 </script>
 <!-- Start Bottom Header -->
        <div class="page-area">
            <div class="breadcumb-overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="breadcrumb">
                            <div class="section-headline">
                                <h2>Checkout</h2>
                            </div>
                            <ul>
                                <li class="home-bread"><a href="index.php">Home</a></li>
                                <li>Checkout</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Header -->
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-sm-12 col-xs-12 ">
				<div class="">
				  
					<div class="woocommerce_billing step">

						 <?php
            
                     if(isset($msg1))
                {
                    ?>
        <p style="color:#e74c3c; font-weight:bold" align="center"><i class="fa fa-times"></i><?php echo $msg1; ?></p>
        <?php } ?>
        <?php if(isset($_GET['msg'])){ ?>
        				<div class="row">
            				<div class="col-md-12">
                				<p class="text-center" style="color:#00C700; font-weight:bold"><i class="fa fa-check"></i> <?php echo $_GET['msg'];?></p>
            				</div>
        				</div>
    				<?php } ?>



						<div class="row">
							<div class="col-sm-6">
	                         <div class="panel-group" id="">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="" href="" class="text-orange">Buy
                                                Your Game</a>
                                        </h4>
                                    </div>
                                    <div id="" class="panel-collapse collapse in">
                                        <div class="panel-body">
										
                                            <div class="items">
                                            
                                                    
							<?php
                                if($numProduct>0){		
                                ?>
								    <div class="col-md-12" style="margin-bottom:10px; border-bottom:1px solid #ccc">
                                                       
														<div class="col-md-2" style="margin-top:5px" ><img src="upload/feature/<?php echo $item['game_feature_img'] ?>" style="height:70px; width:100%" class="thumbnail checkout-img"></div>
                                                       
                                                            <div class="col-md-4" style="margin-top:5px" >
                                                                
                                                                <b>
                                                                  <?php echo $item['game_title']; ?></b>
																  
																  
																  
																   </div>
																	<div class="col-md-3" style="margin-top:5px" >Qty: 1</div>
																	<div class="col-md-3 text-center" style="margin-top:5px" ><b style="color:#fff">$<?php echo $item['game_price']; ?></b></div>
                                                       
                                                           
                                                        </div>
														 
														
														
														<?php
														}
														?>
														
                                                      
                                                   
                                                
												<?php
												 if($numProduct>0){
													 ?>
                                                <div class="col-md-12">
                                                    <div style="text-align: right;">
                                                        <h3>Total : <span style="color:#fff;">$<?php echo number_format($item['game_price'],2)?></span></h3>
                                                    </div>
                                                </div>
												<?php
												 }else
												 {
												 	echo "No Order Found.";
												 }
												 ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
	                  </div>
	                  <?php if(isset($_SESSION['user_id']))
                             {

                             	

                             	if($numB>0){
                             		$row = $sql->fetch();


                             		$billingname=$row['billing_name'];
                             		$billingemail=$row['billing_email'];
                             		$billingphone=$row['billing_phone'];
                             		$billingcity=$row['billing_city'];
                             		$billingstate=$row['billing_state'];
                             		$billingcountry=$row['billing_country'];
                             		$billingzip=$row['billing_zip'];
                             		$billingaddress=$row['billing_address'];



                             	}else
                             	{
                             		$sql = $conn->prepare("select * from users where user_id = '".$_SESSION['user_id']."'");
	                         $sql->execute();
	                       $row = $sql->fetch();

	                                $billingname=$row['name'];
                             		$billingemail=$row['email'];
                             		$billingphone=$row['mobile'];
                             		$billingcity=$row['city'];
                             		$billingstate=$row['state'];
                             		$billingcountry=$row['country'];
                             		$billingzip=$row['pin_code'];
                             		$billingaddress=$row['present_add'];
                             	}
 
                             }
					?>
                             
						<form method="post" onsubmit="return checkvalidityC()">
							<div class="col-lg-6 col-md-6 main-d">
							
								
								<h3 style="margin-top:0px" class="text-orange">Billing Address</h3>
								<div class="form-group">
									<input type="text" placeholder="Name*" class="form-control" name="name" value="<?php echo $billingname;?>" id="fnameC" onkeypress="return Falias11R(event)" required>
								</div>
								<div class="form-group">
									<input type="text" placeholder="Phone*" class="form-control" name="phone" value="<?php echo $billingphone;?>" id="phoneC" onkeypress="return isNumberKey(event)" required>
								</div>
							
							
								<div class="form-group">
									<input type="text" placeholder="Email*" class="form-control" name="email" value="<?php echo $billingemail;?>" id="emailC" required>
								</div>
							
							
								<div class="form-group">
									<select id="country" name="country"  class="form-control">
    <option>select country</option>
    <option value="AF">Afghanistan</option>
    <option value="AX">Aland Islands</option>
    <option value="AL">Albania</option>
    <option value="DZ">Algeria</option>
    <option value="AS">American Samoa</option>
    <option value="AD">Andorra</option>
    <option value="AO">Angola</option>
    <option value="AI">Anguilla</option>
    <option value="AQ">Antarctica</option>
    <option value="AG">Antigua and Barbuda</option>
    <option value="AR">Argentina</option>
    <option value="AM">Armenia</option>
    <option value="AW">Aruba</option>
    <option value="AU">Australia</option>
    <option value="AT">Austria</option>
    <option value="AZ">Azerbaijan</option>
    <option value="BS">Bahamas</option>
    <option value="BH">Bahrain</option>
    <option value="BD">Bangladesh</option>
    <option value="BB">Barbados</option>
    <option value="BY">Belarus</option>
    <option value="BE">Belgium</option>
    <option value="BZ">Belize</option>
    <option value="BJ">Benin</option>
    <option value="BM">Bermuda</option>
    <option value="BT">Bhutan</option>
    <option value="BO">Bolivia</option>
    <option value="BQ">Bonaire, Sint Eustatius and Saba</option>
    <option value="BA">Bosnia and Herzegovina</option>
    <option value="BW">Botswana</option>
    <option value="BV">Bouvet Island</option>
    <option value="BR">Brazil</option>
    <option value="IO">British Indian Ocean Territory</option>
    <option value="BN">Brunei Darussalam</option>
    <option value="BG">Bulgaria</option>
    <option value="BF">Burkina Faso</option>
    <option value="BI">Burundi</option>
    <option value="KH">Cambodia</option>
    <option value="CM">Cameroon</option>
    <option value="CA">Canada</option>
    <option value="CV">Cape Verde</option>
    <option value="KY">Cayman Islands</option>
    <option value="CF">Central African Republic</option>
    <option value="TD">Chad</option>
    <option value="CL">Chile</option>
    <option value="CN">China</option>
    <option value="CX">Christmas Island</option>
    <option value="CC">Cocos (Keeling) Islands</option>
    <option value="CO">Colombia</option>
    <option value="KM">Comoros</option>
    <option value="CG">Congo</option>
    <option value="CD">Congo, Democratic Republic of the Congo</option>
    <option value="CK">Cook Islands</option>
    <option value="CR">Costa Rica</option>
    <option value="CI">Cote D'Ivoire</option>
    <option value="HR">Croatia</option>
    <option value="CU">Cuba</option>
    <option value="CW">Curacao</option>
    <option value="CY">Cyprus</option>
    <option value="CZ">Czech Republic</option>
    <option value="DK">Denmark</option>
    <option value="DJ">Djibouti</option>
    <option value="DM">Dominica</option>
    <option value="DO">Dominican Republic</option>
    <option value="EC">Ecuador</option>
    <option value="EG">Egypt</option>
    <option value="SV">El Salvador</option>
    <option value="GQ">Equatorial Guinea</option>
    <option value="ER">Eritrea</option>
    <option value="EE">Estonia</option>
    <option value="ET">Ethiopia</option>
    <option value="FK">Falkland Islands (Malvinas)</option>
    <option value="FO">Faroe Islands</option>
    <option value="FJ">Fiji</option>
    <option value="FI">Finland</option>
    <option value="FR">France</option>
    <option value="GF">French Guiana</option>
    <option value="PF">French Polynesia</option>
    <option value="TF">French Southern Territories</option>
    <option value="GA">Gabon</option>
    <option value="GM">Gambia</option>
    <option value="GE">Georgia</option>
    <option value="DE">Germany</option>
    <option value="GH">Ghana</option>
    <option value="GI">Gibraltar</option>
    <option value="GR">Greece</option>
    <option value="GL">Greenland</option>
    <option value="GD">Grenada</option>
    <option value="GP">Guadeloupe</option>
    <option value="GU">Guam</option>
    <option value="GT">Guatemala</option>
    <option value="GG">Guernsey</option>
    <option value="GN">Guinea</option>
    <option value="GW">Guinea-Bissau</option>
    <option value="GY">Guyana</option>
    <option value="HT">Haiti</option>
    <option value="HM">Heard Island and Mcdonald Islands</option>
    <option value="VA">Holy See (Vatican City State)</option>
    <option value="HN">Honduras</option>
    <option value="HK">Hong Kong</option>
    <option value="HU">Hungary</option>
    <option value="IS">Iceland</option>
    <option value="IN">India</option>
    <option value="ID">Indonesia</option>
    <option value="IR">Iran, Islamic Republic of</option>
    <option value="IQ">Iraq</option>
    <option value="IE">Ireland</option>
    <option value="IM">Isle of Man</option>
    <option value="IL">Israel</option>
    <option value="IT">Italy</option>
    <option value="JM">Jamaica</option>
    <option value="JP">Japan</option>
    <option value="JE">Jersey</option>
    <option value="JO">Jordan</option>
    <option value="KZ">Kazakhstan</option>
    <option value="KE">Kenya</option>
    <option value="KI">Kiribati</option>
    <option value="KP">Korea, Democratic People's Republic of</option>
    <option value="KR">Korea, Republic of</option>
    <option value="XK">Kosovo</option>
    <option value="KW">Kuwait</option>
    <option value="KG">Kyrgyzstan</option>
    <option value="LA">Lao People's Democratic Republic</option>
    <option value="LV">Latvia</option>
    <option value="LB">Lebanon</option>
    <option value="LS">Lesotho</option>
    <option value="LR">Liberia</option>
    <option value="LY">Libyan Arab Jamahiriya</option>
    <option value="LI">Liechtenstein</option>
    <option value="LT">Lithuania</option>
    <option value="LU">Luxembourg</option>
    <option value="MO">Macao</option>
    <option value="MK">Macedonia, the Former Yugoslav Republic of</option>
    <option value="MG">Madagascar</option>
    <option value="MW">Malawi</option>
    <option value="MY">Malaysia</option>
    <option value="MV">Maldives</option>
    <option value="ML">Mali</option>
    <option value="MT">Malta</option>
    <option value="MH">Marshall Islands</option>
    <option value="MQ">Martinique</option>
    <option value="MR">Mauritania</option>
    <option value="MU">Mauritius</option>
    <option value="YT">Mayotte</option>
    <option value="MX">Mexico</option>
    <option value="FM">Micronesia, Federated States of</option>
    <option value="MD">Moldova, Republic of</option>
    <option value="MC">Monaco</option>
    <option value="MN">Mongolia</option>
    <option value="ME">Montenegro</option>
    <option value="MS">Montserrat</option>
    <option value="MA">Morocco</option>
    <option value="MZ">Mozambique</option>
    <option value="MM">Myanmar</option>
    <option value="NA">Namibia</option>
    <option value="NR">Nauru</option>
    <option value="NP">Nepal</option>
    <option value="NL">Netherlands</option>
    <option value="AN">Netherlands Antilles</option>
    <option value="NC">New Caledonia</option>
    <option value="NZ">New Zealand</option>
    <option value="NI">Nicaragua</option>
    <option value="NE">Niger</option>
    <option value="NG">Nigeria</option>
    <option value="NU">Niue</option>
    <option value="NF">Norfolk Island</option>
    <option value="MP">Northern Mariana Islands</option>
    <option value="NO">Norway</option>
    <option value="OM">Oman</option>
    <option value="PK">Pakistan</option>
    <option value="PW">Palau</option>
    <option value="PS">Palestinian Territory, Occupied</option>
    <option value="PA">Panama</option>
    <option value="PG">Papua New Guinea</option>
    <option value="PY">Paraguay</option>
    <option value="PE">Peru</option>
    <option value="PH">Philippines</option>
    <option value="PN">Pitcairn</option>
    <option value="PL">Poland</option>
    <option value="PT">Portugal</option>
    <option value="PR">Puerto Rico</option>
    <option value="QA">Qatar</option>
    <option value="RE">Reunion</option>
    <option value="RO">Romania</option>
    <option value="RU">Russian Federation</option>
    <option value="RW">Rwanda</option>
    <option value="BL">Saint Barthelemy</option>
    <option value="SH">Saint Helena</option>
    <option value="KN">Saint Kitts and Nevis</option>
    <option value="LC">Saint Lucia</option>
    <option value="MF">Saint Martin</option>
    <option value="PM">Saint Pierre and Miquelon</option>
    <option value="VC">Saint Vincent and the Grenadines</option>
    <option value="WS">Samoa</option>
    <option value="SM">San Marino</option>
    <option value="ST">Sao Tome and Principe</option>
    <option value="SA">Saudi Arabia</option>
    <option value="SN">Senegal</option>
    <option value="RS">Serbia</option>
    <option value="CS">Serbia and Montenegro</option>
    <option value="SC">Seychelles</option>
    <option value="SL">Sierra Leone</option>
    <option value="SG">Singapore</option>
    <option value="SX">Sint Maarten</option>
    <option value="SK">Slovakia</option>
    <option value="SI">Slovenia</option>
    <option value="SB">Solomon Islands</option>
    <option value="SO">Somalia</option>
    <option value="ZA">South Africa</option>
    <option value="GS">South Georgia and the South Sandwich Islands</option>
    <option value="SS">South Sudan</option>
    <option value="ES">Spain</option>
    <option value="LK">Sri Lanka</option>
    <option value="SD">Sudan</option>
    <option value="SR">Suriname</option>
    <option value="SJ">Svalbard and Jan Mayen</option>
    <option value="SZ">Swaziland</option>
    <option value="SE">Sweden</option>
    <option value="CH">Switzerland</option>
    <option value="SY">Syrian Arab Republic</option>
    <option value="TW">Taiwan, Province of China</option>
    <option value="TJ">Tajikistan</option>
    <option value="TZ">Tanzania, United Republic of</option>
    <option value="TH">Thailand</option>
    <option value="TL">Timor-Leste</option>
    <option value="TG">Togo</option>
    <option value="TK">Tokelau</option>
    <option value="TO">Tonga</option>
    <option value="TT">Trinidad and Tobago</option>
    <option value="TN">Tunisia</option>
    <option value="TR">Turkey</option>
    <option value="TM">Turkmenistan</option>
    <option value="TC">Turks and Caicos Islands</option>
    <option value="TV">Tuvalu</option>
    <option value="UG">Uganda</option>
    <option value="UA">Ukraine</option>
    <option value="AE">United Arab Emirates</option>
    <option value="GB">United Kingdom</option>
    <option value="US" selected>United States</option>
    <option value="UM">United States Minor Outlying Islands</option>
    <option value="UY">Uruguay</option>
    <option value="UZ">Uzbekistan</option>
    <option value="VU">Vanuatu</option>
    <option value="VE">Venezuela</option>
    <option value="VN">Viet Nam</option>
    <option value="VG">Virgin Islands, British</option>
    <option value="VI">Virgin Islands, U.s.</option>
    <option value="WF">Wallis and Futuna</option>
    <option value="EH">Western Sahara</option>
    <option value="YE">Yemen</option>
    <option value="ZM">Zambia</option>
    <option value="ZW">Zimbabwe</option>
</select>
									
								</div>
							
							
								<div class="form-group">
									<input type="text" placeholder="State*" class="form-control" name="state" value="<?php echo $billingstate;?>" id="stateC" required>
								</div>
							
							
								<div class="form-group">
									<input type="text" placeholder="City*" class="form-control" name="city" value="<?php echo $billingcity;?>" id="cityC" required>
								</div>
							
							
								<div class="form-group">
									<input type="text" name="zip" placeholder="Pincode*" class="form-control" value="<?php echo $billingzip;?>" onkeypress="return isNumberKey(event)" required id="zipC">
								</div>
							
							
								<div class="form-group">
									<textarea placeholder="Address*" class="form-control text-area" name="address" id="addressC" required><?php echo $billingaddress;?></textarea>
								</div>
							
							<select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="1">Wallet Payment</option>
                                    <option value="2">Card Payment</option>
                                </select>
								<div class="form-group">
									<button type="submit" name="next" class="review-btn">Place Order</button>
								</div>
							</div>
						</form>
						</div>
					
						<!--<div class="form-group checkbox">
							<label>Ship To This Address
								<input type="checkbox">
								<span class="checkmark"></span>
							</label>
						</div> -->

					</div>
					
					
				</div>
			</div>
		</div>
	</div>
</div>

    

<?php include('footer.php');?>

<script>
	function isNumberKey(e) {
    var regex = new RegExp("^[0-9-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}
</script>
