<?php include '../script.php';

$bill = $conn->prepare("select * from billing_add where userid=?");
$bill->execute(array($_SESSION['user_id']));
$num = $bill->rowcount();
$bill = $bill->fetch();



if(isset($_SESSION['order_id'])){
$game_price = $conn->prepare("select * from orders where order_id=?");
$game_price->execute(array($_SESSION['order_id']));
$price = $game_price->fetch();
$amount = number_format($price['price']);
}

if(isset($_GET['add_to_wallet'])){
    $money = $_GET['add_to_wallet'];
}
else{
    $money = $amount;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Secure Payment Form</title>
<link rel="stylesheet" href="css/bootstrap-min.css">
<link rel="stylesheet" href="css/bootstrap-formhelpers-min.css" media="screen">
<link rel="stylesheet" href="css/bootstrapValidator-min.css"/>
<link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" />
<link rel="shortcut icon" type="image/x-icon" href="../img/icon.png">
<link rel="stylesheet" href="../css/style.css" />
<link rel="stylesheet" href="css/bootstrap-side-notes.css" />
<style type="text/css">
.col-centered {
    display:inline-block;
    float:none;
    text-align:left;
    margin-right:-4px;
}
.row-centered {
	margin-left: 9px;
	margin-right: 9px;
}
legend{
    color: #c4d5f6;
}
.main-pay{
    border: 1px solid #26253f;
    padding: 19px 30px 30px 30px;
    background: #26253f;
}
</style>
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script src="js/bootstrap-min.js"></script>
<script src="js/bootstrap-formhelpers-min.js"></script>
<script type="text/javascript" src="js/bootstrapValidator-min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#payment-form').bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
		submitHandler: function(validator, form, submitButton) {
                    // createToken returns immediately - the supplied callback submits the form if there are no errors
                    Stripe.card.createToken({
                        number: $('.card-number').val(),
                        cvc: $('.card-cvc').val(),
                        exp_month: $('.card-expiry-month').val(),
                        exp_year: $('.card-expiry-year').val(),
			name: $('.card-holder-name').val(),
			address_line1: $('.address').val(),
			address_city: $('.city').val(),
			address_zip: $('.zip').val(),
			address_state: $('.state').val(),
			address_country: $('.country').val()
                    }, stripeResponseHandler);
                    return false; // submit from callback
        },
        fields: {
            street: {
                validators: {
                    notEmpty: {
                        message: 'The street is required and cannot be empty'
                    },
					stringLength: {
                        min: 6,
                        max: 96,
                        message: 'The street must be more than 6 and less than 96 characters long'
                    }
                }
            },
            city: {
                validators: {
                    notEmpty: {
                        message: 'The city is required and cannot be empty'
                    }
                }
            },
			zip: {
                validators: {
                    notEmpty: {
                        message: 'The zip is required and cannot be empty'
                    },
					stringLength: {
                        min: 3,
                        max: 9,
                        message: 'The zip must be more than 3 and less than 9 characters long'
                    }
                }
            },
            email: {
                validators: {
                    notEmpty: {
                        message: 'The email address is required and can\'t be empty'
                    },
                    emailAddress: {
                        message: 'The input is not a valid email address'
                    },
					stringLength: {
                        min: 6,
                        max: 65,
                        message: 'The email must be more than 6 and less than 65 characters long'
                    }
                }
            },
			cardholdername: {
                validators: {
                    notEmpty: {
                        message: 'The card holder name is required and can\'t be empty'
                    },
					stringLength: {
                        min: 6,
                        max: 70,
                        message: 'The card holder name must be more than 6 and less than 70 characters long'
                    }
                }
            },
			cardnumber: {
		selector: '#cardnumber',
                validators: {
                    notEmpty: {
                        message: 'The credit card number is required and can\'t be empty'
                    },
					creditCard: {
						message: 'The credit card number is invalid'
					},
                }
            },
			expMonth: {
                selector: '[data-stripe="exp-month"]',
                validators: {
                    notEmpty: {
                        message: 'The expiration month is required'
                    },
                    digits: {
                        message: 'The expiration month can contain digits only'
                    },
                    callback: {
                        message: 'Expired',
                        callback: function(value, validator) {
                            value = parseInt(value, 10);
                            var year         = validator.getFieldElements('expYear').val(),
                                currentMonth = new Date().getMonth() + 1,
                                currentYear  = new Date().getFullYear();
                            if (value < 0 || value > 12) {
                                return false;
                            }
                            if (year == '') {
                                return true;
                            }
                            year = parseInt(year, 10);
                            if (year > currentYear || (year == currentYear && value > currentMonth)) {
                                validator.updateStatus('expYear', 'VALID');
                                return true;
                            } else {
                                return false;
                            }
                        }
                    }
                }
            },
            expYear: {
                selector: '[data-stripe="exp-year"]',
                validators: {
                    notEmpty: {
                        message: 'The expiration year is required'
                    },
                    digits: {
                        message: 'The expiration year can contain digits only'
                    },
                    callback: {
                        message: 'Expired',
                        callback: function(value, validator) {
                            value = parseInt(value, 10);
                            var month        = validator.getFieldElements('expMonth').val(),
                                currentMonth = new Date().getMonth() + 1,
                                currentYear  = new Date().getFullYear();
                            if (value < currentYear || value > currentYear + 100) {
                                return false;
                            }
                            if (month == '') {
                                return false;
                            }
                            month = parseInt(month, 10);
                            if (value > currentYear || (value == currentYear && month > currentMonth)) {
                                validator.updateStatus('expMonth', 'VALID');
                                return true;
                            } else {
                                return false;
                            }
                        }
                    }
                }
            },
			cvv: {
		selector: '#cvv',
                validators: {
                    notEmpty: {
                        message: 'The cvv is required and can\'t be empty'
                    },
					cvv: {
                        message: 'The value is not a valid CVV',
                        creditCardField: 'cardnumber'
                    }
                }
            },
        }
    });
});
</script>
<script type="text/javascript">
            // this identifies your website in the createToken call below
            Stripe.setPublishableKey('YOUR_STRIPE_PUBLISHABLE_KEY');
 
            function stripeResponseHandler(status, response) {
                if (response.error) {
                    // re-enable the submit button
                    $('.submit-button').removeAttr("disabled");
					// show hidden div
					document.getElementById('a_x200').style.display = 'block';
                    // show the errors on the form
                    $(".payment-errors").html(response.error.message);
                } else {
                    var form$ = $("#payment-form");
                    // token contains id, last4, and card type
                    var token = response['id'];
                    // insert the token into the form so it gets submitted to the server
                    form$.append("<input type='hidden' name='stripeToken' value='" + token + "' />");
                    // and submit
                    form$.get(0).submit();
                }
            }
 

</script>
</head>
<style type="text/css">
    .form-horizontal .form-group{ margin: 0 }
    .page-header{ padding: 0; margin: 0; border:none; text-align: center;color: #d5057f }
</style>
<body>
<div class="games-area bg-color1 area-padding" style="background: url(../img/banner.jpg); background-size: 100% 100%">
<form action="" method="POST" id="payment-form" class="form-horizontal">
  <div class="row row-centered">
  <div class="col-md-4 col-md-offset-4 main-pay">
  <div class="page-header">
    <h3 class="gdfg">Secure Payment Form</h3>
  </div>
  <noscript>
  <div class="bs-callout bs-callout-danger">
    <h4>JavaScript is not enabled!</h4>
    <p>This payment form requires your browser to have JavaScript enabled. Please activate JavaScript and reload this page. Check <a href="http://enable-javascript.com" target="_blank">enable-javascript.com</a> for more informations.</p>
  </div>
  </noscript>
  <?php
require 'lib/Stripe.php';

$error = '';
	  
if ($_POST) {
  Stripe::setApiKey("YOUR_STRIPE_SECRET_KEY");

  try {
	if (empty($_POST['street']) || empty($_POST['city']) || empty($_POST['zip']))
      throw new Exception("Fill out all required fields.");
    if (!isset($_POST['stripeToken']))
      throw new Exception("The Stripe Token was not generated correctly");
    Stripe_Charge::create(array("amount" => $money,
                                "currency" => "usd",
                                "card" => $_POST['stripeToken'],
								"description" => $_POST['email']));
    if(isset($_SESSION['order_id'])){
    print('<script>window.location.href="../success-process.php"</script>');
    }
    else{
        $user = $conn->prepare("select * from users where user_id=?");
        $user->execute(array($_SESSION['user_id']));
        $user = $user->fetch();
        $amount = $_GET['add_to_wallet'];

        $total = number_format($user['wallet_balance'])+$amount;

        $update = $conn->prepare("update users set wallet_balance=? where user_id=?");
        $update->execute(array($total,$_SESSION['user_id']));
        print('<script>window.location.href="../wallet.php"</script>');
    }
  }
  catch (Exception $e) {
	$error = '<div class="alert alert-danger">
			  <strong>Error!</strong> '.$e->getMessage().'
			  </div>';
  }
}
?>
  <div class="alert alert-danger" id="a_x200" style="display: none;"> <strong>Error!</strong> <span class="payment-errors"></span> </div>
  <span class="payment-success">
  <?= $error ?>
  </span>
  <!-- Form Name -->
  <legend>Billing Details</legend>
  
  <!-- Street -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Street</label>
      <input type="text" name="street" <?php if($num>0){ ?> value="<?php echo $bill['billing_address'];?>" <?php } ?> placeholder="Street" class="address form-control">
  </div>
  
  <!-- City -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">City</label>
      <input type="text" name="city" <?php if($num>0){ ?> value="<?php echo $bill['billing_city'];?>" <?php } ?> placeholder="City" class="city form-control">
  </div>
  
  <!-- State -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">State</label>
      <input type="text" name="state" <?php if($num>0){ ?> value="<?php echo $bill['billing_state'];?>" <?php } ?> maxlength="65" placeholder="State" class="state form-control">
  </div>
  
  <!-- Postcal Code -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Postal Code</label>
      <input type="text" name="zip" maxlength="9" <?php if($num>0){ ?> value="<?php echo $bill['billing_zip'];?>" <?php } ?> placeholder="Postal Code" class="zip form-control">
  </div>
  
  <!-- Country -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Country</label> 
      <input type="text" name="country" <?php if($num>0){ ?> value="<?php echo $bill['billing_country'];?>" <?php } ?> placeholder="Country" class="country form-control">
  </div>
  
  <!-- Email -->
  <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Email</label>
      <input type="text" name="email" maxlength="65" <?php if($num>0){ ?> value="<?php echo $bill['billing_email'];?>" <?php } ?> placeholder="Email" class="email form-control">
  </div>
    <legend>Card Details</legend>
    
    <!-- Card Holder Name -->
    <div class="form-group">
      <label for="exampleInputEmail1" class="text-gold">Card Holder's Name</label>
        <input type="text" name="cardholdername" maxlength="70" placeholder="Card Holder Name" class="card-holder-name form-control">
    </div>
    
    <!-- Card Number -->
    <div class="form-group">
      <label for="exampleInputEmail1" class="text-gold">Card Number</label>
        <input type="text" id="cardnumber" maxlength="19" placeholder="Card Number" class="card-number form-control">
    </div>
    
    <!-- Expiry-->
    <div class="form-group">
      <label for="exampleInputEmail1" class="text-gold">Card Expiry Date</label>
        <div class="form-inline">
          <select name="select2" data-stripe="exp-month" class="card-expiry-month stripe-sensitive required form-control">
            <option value="01" selected="selected">01</option>
            <option value="02">02</option>
            <option value="03">03</option>
            <option value="04">04</option>
            <option value="05">05</option>
            <option value="06">06</option>
            <option value="07">07</option>
            <option value="08">08</option>
            <option value="09">09</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
          <span> / </span>
          <select name="select2" data-stripe="exp-year" class="card-expiry-year stripe-sensitive required form-control">
          </select>
          <script type="text/javascript">
            var select = $(".card-expiry-year"),
            year = new Date().getFullYear();
 
            for (var i = 0; i < 12; i++) {
                select.append($("<option value='"+(i + year)+"' "+(i === 0 ? "selected" : "")+">"+(i + year)+"</option>"))
            }
        </script> 
        </div>
    </div>
    
    <!-- CVV -->
    <div class="form-group">
      <label for="exampleInputEmail1" class="text-gold">CVV</label>
        <input type="text" id="cvv" placeholder="CVV" maxlength="4" class="card-cvc form-control">
    </div>
    
    <!-- Important notice -->
    <!--<div class="form-group">
    <div class="panel panel-success">
      <div class="panel-heading">
        <h3 class="panel-title">Important notice</h3>
      </div>
      <div class="panel-body">
        <p>Your card will be charged 30€ after submit.</p>
        <p>Your account statement will show the following booking text:
          XXXXXXX </p>
      </div>
    </div>-->
    <!-- Submit -->
    <div class="control-group">
      <div class="controls">
        <center>
          <button class="g-control-btn" name="pay" type="submit">Pay Now</button>
        </center>
      </div>
    </div>
</form>
</div>
