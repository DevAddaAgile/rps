<div class="col-lg-3 col-md-3 ">
				<div class="" >	
					<aside class="">
						<ul class="list-group userside">
							<?php if($rowS['usertype']==2){ ?>
						  <li class="list-group-item"><a href="dashboard.php"><img src="img/dashboard.png" /> Dashboard</a></li>
						<?php } ?>
						  <li class="list-group-item"><a href="my-account.php"><img src="img/user.png" /> My Account</a></li>
						  <li class="list-group-item"><a href="edit-profile.php"><img src="img/editing.png" /> Edit Profile</a></li>
						  <?php if($rowS['usertype']==2){ ?>
						  <li class="list-group-item"><a href="privacy.php"><img src="img/privacy.png"> Privacy and Security</a></li>
						  
						  <li class="list-group-item"><a href="create-game.php"><img src="img/console.png" /> Create Game</a></li>
						  <li class="list-group-item"><a href="my-games.php"><img src="img/console.png" /> My Games</a></li>
						  <?php } ?>
						 
						  
						  <li class="list-group-item"><a href="payment.php"><img src="img/debit-card.png"> Payment</a></li>
						  <li class="list-group-item"><a href="wallet.php"><img src="img/wallet1.png" /> My Wallet</a></li>
						  <li class="list-group-item"><a href="withdrawal-method.php"><img src="img/money-withdrawal.png"> Withdrawal Method</a></li>
						  <li class="list-group-item"><a href="my-orders.php"><img src="img/received.png"> My Orders</a></li>
						  <li class="list-group-item"><a href="change-password.php"><img src="img/key.png"> Change Password</a></li>
						  <li class="list-group-item"><a href="logout.php"><img src="img/logout.png"> Log Out</a></li>
						</ul>
					</aside>	
				</div>
			</div>