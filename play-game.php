<?php include("header-game.php");

$game=$conn->prepare("select * from game where game_id=?");
$game->execute(array($_GET['play']));
$g=$game->fetch();

$rock=explode('.',$g['rock_img']);
$paper=explode('.',$g['paper_img']);
$scissors=explode('.',$g['scissors_img']);
 ?>
 <style>
  .modal-header{border: none;}
  .modal-footer{border: none;}
  .modal-body h3{color: #000;}
</style>
<!-- Start Bottom Header -->
        <!--<div class="page-area">
            <div class="breadcumb-overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="breadcrumb">
                            <div class="section-headline">
                                <h2>Play Game</h2>
                            </div>
                            <ul>
                                <li class="home-bread"><a href="index.php">Home</a></li>
                                <li>Play Game</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- END Header -->
        <section class="game" style="background: #000">
          <div class="backbtn">
            <p class="hidden-hm"><a href="index.php"><i class="fa fa-home"></i> <span class="hidden-xs">Home</span></a></p>
            <p class="hidden-or"><a href="my-orders.php"><i class="fa fa-angle-double-left"></i> <span class="hidden-xs">Previous</span></a></p>
          </div>
      <div class="score" style="height: 0px">
        <div class="player-score">
          <h2>Player</h2>
          <p>0</p>
        </div>
        <div>
        <!--<h2 class="winner">Choose an option</h2>-->
        </div>
        <div class="computer-score">
          <h2>Computer</h2>
          <p>0</p>
        </div>
      </div> 
      
      <div class="intro">
      <video id="video" class="video"  autoplay   style="height: 100vh; width: 100%">
      <source src="img/videos/RPSintro.mp4" type="video/mp4">  
      </video>
      <script type="text/javascript">
      
       //$('#video')[0].load();
       //document.getElementById("video").volume = 1;
      </script>
    
        <button style="display: none">Let's Play</button>
        
        
      </div>

      <div class="match">
        
        <div class="hands">
          <!--<img class="player-hand" src="img/rock1.png" alt="" /> -->
          <img class="computer-hand" src="img/rock1.png" alt="" /> 
           <h2 class="winner">Choose an option</h2>
        </div>
        <div class="options">
          <button class="rock" style="color: transparent;">rock<br/><img src="img/rock1.png" class="rock"></button>
          <button class="paper" style="color: transparent;">paper<br/><img src="img/paper1.png" class="paper"></button>
          <button class="scissors" style="color: transparent;">scissors<br/><img src="img/sc1.png" class="scissors"></button>
          
        </div>
        <div class="hrt" style="text-align: center;font-size: 30px; color: #d5057f"><i class="fa fa-heart heart1"></i><i class="fa fa-heart heart2"></i><i class="fa fa-heart heart3" ></i><i class="fa fa-heart heart4"></i></div>
      </div>
    </section>
    <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
          <h3 class="text-center">Welcome to Game : <?php echo $g['game_title'];?></h3>
          <center><button type="button" class="g-control-btn" onclick="myFunction()">Play Now</button></center>
        </div>
        <div class="modal-footer">
        </div>
      </div>
      
    </div>
  </div>
<?php include("footer-game.php"); ?>

<script>
  $(document).ready(function(){
    $('#myModal').modal('show');
  })

  $('#myModal').modal({
    backdrop: 'static',
    keyboard: false
})

function myFunction() {  
   var mediaVideo = $("#video").get(0);
   
       mediaVideo.play();
       $('#myModal').modal('hide');
  
}
const game = () => {
  let pScore = 0;
  let cScore = 0;

  let girlState = 0;
  let playerState = 0;

  function vidpick (pScore){
    let prizeVid = "";
    if (pScore == 1) {
        prizeVid = "upload/removing_clothes/<?php echo $g['remove_clothes_video'];?>";
        
     } else if (pScore == 2) {
       prizeVid = "upload/topless_gestures/<?php echo $g['topless_video'];?>";
    } else if (pScore == 3) {
      prizeVid = "upload/braless_gestures/<?php echo $g['braless_video'];?>";
    } else if (pScore == 4) {
      prizeVid = "upload/skirtless_gestures/<?php echo $g['skirtless_video'];?>";
    } 
    return prizeVid;
  }
  //Start the Game
  const startGame = () => {
    const playBtn = document.querySelector(".intro button");
    const introScreen = document.querySelector(".intro");
    const match = document.querySelector(".match");
    let vid = document.getElementById("video");
    vid.addEventListener('ended', myHandler,false);
    
    function myHandler(e){
      //introScreen.classList.add("fadeOut");
      match.classList.add("fadeIn");
    }
    playBtn.addEventListener("click", () => {
      //introScreen.classList.add("fadeOut");
      match.classList.add("fadeIn");
    });
  };
  //Play Match
  const playMatch = () => {
    const introScreen = document.querySelector(".intro");
    const options = document.querySelectorAll(".options button");
    const playerHand = document.querySelector(".player-hand");
    const computerHand = document.querySelector(".computer-hand");
    const hands = document.querySelectorAll(".hands img");

    hands.forEach(hand => {
      hand.addEventListener("animationend", function() {
        this.style.animation = "";
      });
    });
    //Computer Options
    const computerOptions = ["rock","paper","scissors"];
    options.forEach(option => {
      option.addEventListener("click", function() {
        //Computer Choice
        const computerNumber = Math.floor(Math.random() * 3);
        const computerChoice = computerOptions[computerNumber];

        

        setTimeout(() => {
          //Here is where we call compare hands
          compareHands(this.textContent, computerChoice);
          //Update Images
          //playerHand.src = `upload/${this.textContent}`;
          
     if(this.textContent=='rock')
          {
            var hand='img/rock1.png';
            
          }
          else if(this.textContent=='paper')
          {
            var hand='img/paper1.png';
           
          }
          else if(this.textContent=='scissors')
          {
            var hand='img/sc1.png';
           
          }
          else
          {
            var hand=this.textContent;
           
          }

           if(computerChoice=='rock')
          {
           
            var handC='img/rock1.png';
          }
          else if(computerChoice=='paper')
          {
            var handC='img/paper1.png';
          }
          else if(computerChoice=='scissors')
          {
            var handC='img/sc1.png';
          }
          else
          {
            var handC=computerChoice;
          }

          //alert(hand);
          //playerHand.src = hand;
          computerHand.src = handC;
        }, 2000);
        //Animation
        //playerHand.style.animation = "shakePlayer 2s ease";
        computerHand.style.animation = "shakeComputer 2s ease";
      });
    });
  };

  const updateScore = () => {
    const playerScore = document.querySelector(".player-score p");
    const computerScore = document.querySelector(".computer-score p");
    playerScore.textContent = pScore;
    computerScore.textContent = cScore;

    if(cScore==1)
    {
      $('.heart1').css('color','#333');
    }
    if(cScore==2)
    {
      $('.heart2').css('color','#333');
    }
    if(cScore==3)
    {
      $('.heart3').css('color','#333');
    }
    if(cScore==4)
    {
      $('.heart4').css('color','#333');
      alert('game over');
      location.reload();
    }
   
  };

  const compareHands = (playerChoice, computerChoice) => {
    const match = document.querySelector(".match");
    const playerHand = document.querySelector(".player-hand");
    const computerHand = document.querySelector(".computer-hand");
    const introScreen = document.querySelector(".intro");
    let vid = document.getElementById("video");
    //Update Text
    const winner = document.querySelector(".winner");
    //Checking for a tie

    //alert(playerChoice+','+computerChoice);
    if (playerChoice === computerChoice) {
      winner.textContent = "It is a tie";
      return;
    }
    //Check for Rock
    if (playerChoice === "rock") {
      if (computerChoice === "scissors") {
        winner.textContent = "You Win";
        
        girlState ++;
        pScore++;
        updateScore();
        
        // playerHand.classList.add("fadeOut");
        // computerHand.classList.add("fadeOut");
        introScreen.classList.add("fadeIn");
        match.className = "match fadeOut";
        video.setAttribute("src", vidpick(pScore));
        //vid.src = vidpick(pScore);
        video.load();
        video.play();
        vid.addEventListener('ended', myHandler,false);
        function myHandler(e){
          // introScreen.classList.add("fadeOut");
          //introScreen.className = "intro fadeOut";
          match.className = "match fadeIn";
          // match.classList.add("fadeIn");
        }
        //match.classList.add("fadeOut");
        return;
      } else {
        winner.textContent = "You Lose";
        cScore++;
        updateScore();
        return;
      }
    }
    //Check for Paper
    if (playerChoice === "paper") {
      if (computerChoice === "scissors") {
        winner.textContent = "You Lose";
        cScore++;
        updateScore();
        return;
      } else {
        winner.textContent = "You Win";
        
        pScore++;
        updateScore();
        // introScreen.classList.add("fadeIn");
        introScreen.classList.add("fadeIn");
        match.className = "match fadeOut";
        //vid.src = vidpick(pScore);
        video.setAttribute("src", vidpick(pScore));
        video.load();
        video.play();
        vid.addEventListener('ended', myHandler,false);
        function myHandler(e){
          // introScreen.classList.add("fadeOut");
          //introScreen.className = "intro fadeOut";
          match.className = "match fadeIn";
          // match.classList.add("fadeIn");
        }
        // introScreen.classList.add("fadeOut");
        // playerHand.classList.add("fadeOut");
        // computerHand.classList.add("fadeOut");
        return;
      }
    }
    //Check for Scissors
    if (playerChoice === "scissors") {
      if (computerChoice === "rock") {
        winner.textContent = "You Lose";
        
        cScore++;
        updateScore();
        return;
      } else {
        winner.textContent = "You Win";
        pScore++;
        updateScore();
        introScreen.classList.add("fadeIn");
        video.setAttribute("src", vidpick(pScore));
        //vid.src = vidpick(pScore);
        video.load();
        video.play();
        match.classList.add("fadeOut");
        playerHand.classList.add("fadeOut");
        computerHand.classList.add("fadeOut");
        return;
      }
    }
  };

  //Is call all the inner function
  startGame();
  playMatch();
};

//start the game function
game();
</script>