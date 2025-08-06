<?php include('script.php');

$s=$conn->prepare("update orders set status=? where order_id=?");
$s->execute(array(1,$_SESSION['order_id']));

$order=$conn->prepare("SELECT * FROM orders WHERE order_id=?");
$order->execute(array($_SESSION['order_id']));
$order_price=$order->fetch();

$game=$conn->prepare("SELECT * FROM game WHERE game_id=?");
$game->execute(array($order_price['product_id']));
$game=$game->fetch();

$game_buyer = $conn->prepare("SELECT * FROM users WHERE user_id=?");
$game_buyer->execute(array($order_price['user_id']));
$game_buyer = $game_buyer->fetch();

$wallet_balance=$conn->prepare("SELECT * FROM users WHERE user_id=?");
$wallet_balance->execute(array($game['userid']));
$wallet_balance=$wallet_balance->fetch();

$user=(number_format($order_price['price'])*90)/100;
$total=number_format($wallet_balance['wallet_balance']+$user);

$update_balance=$conn->prepare("UPDATE users SET wallet_balance=? WHERE user_id=? AND usertype=?");
$update_balance->execute(array($total,$game['userid'],2));


		 $to2= $game_buyer['email'];
  		 $subject2='[RPS] GAME ORDER SUCCESSFULLY';
  		 $message2='<div style="border:5px solid #d5057f ;">
    <center>
    <div style="padding:20px; background:#fff">
    <img src="http://www.highflyerweb.in/projects/RPS/img/avatar.png">
    </div>
    </center>
                        <div style=" padding:20px 30px; box-shadow:0 0 5px #000">
                        
                        <p>Hello </p>
                        <p>'.$game_buyer['name'].'</p>
                        <p>Thank you for buy '.$game['game_title'].'</p>
                    
                        
        <p>&nbsp;</p><p>Thanking You</p>
                        <p>RPS</p>
                        </div></div>';
         
                
                $headers2 = "MIME-Version: 1.0" . "\r\n";
        $headers2 .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers2 .= "From:RPS<contact@highflyerweb.in>\r\n";

        $mail=mail($to2,$subject2,$message2,$headers2);


        		 $to= $wallet_balance['email'];
  		 $subject='[RPS] NEW ORDER';
  		 $message='<div style="border:5px solid #d5057f ;">
    <center>
    <div style="padding:20px; background:#fff">
    <img src="http://www.highflyerweb.in/projects/RPS/img/avatar.png">
    </div>
    </center>
                        <div style=" padding:20px 30px; box-shadow:0 0 5px #000">
                        
                        <p>Hello </p>
                        <p>'.$wallet_balance['name'].'</p>
                        <p>'.$game_buyer['name'].' buy your game</p>
                    
                        
        <p>&nbsp;</p><p>Thanking You</p>
                        <p>RPS</p>
                        </div></div>';
         
                
                $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers .= "From:RPS<contact@highflyerweb.in>\r\n";

        $mail=mail($to,$subject,$message,$headers);

        unset($_SESSION['order_id']);

print('<script>window.location.href="success.php"</script>');

?>