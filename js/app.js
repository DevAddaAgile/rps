const game = () => {
  let pScore = 0;
  let cScore = 0;

  let girlState = 0;
  let playerState = 0;

  function vidpick (pScore){
    let prizeVid = "";
    if (pScore == 1) {
        prizeVid = "img/videos/remove_top.mp4";
        
     } else if (pScore == 2) {
       prizeVid = "img/videos/remove_skirt.mp4";
    } else if (pScore == 3) {
      prizeVid = "img/videos/remove_bra.mp4";
    } else if (pScore == 4) {
      prizeVid = "img/videos/remove_panties.mp4";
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
      introScreen.classList.add("fadeOut");
      match.classList.add("fadeIn");
    }
    playBtn.addEventListener("click", () => {
      introScreen.classList.add("fadeOut");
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
    const computerOptions = ["rock", "paper", "scissors"];

    options.forEach(option => {
      option.addEventListener("click", function() {
        //Computer Choice
        const computerNumber = Math.floor(Math.random() * 3);
        const computerChoice = computerOptions[computerNumber];

        setTimeout(() => {
          //Here is where we call compare hands
          compareHands(this.textContent, computerChoice);
          //Update Images
          playerHand.src = `img/${this.textContent}.png`;

          computerHand.src = `img/${computerChoice}.png`;
        }, 2000);
        //Animation
        playerHand.style.animation = "shakePlayer 2s ease";
        computerHand.style.animation = "shakeComputer 2s ease";
      });
    });
  };

  const updateScore = () => {
    const playerScore = document.querySelector(".player-score p");
    const computerScore = document.querySelector(".computer-score p");
    playerScore.textContent = pScore;
    computerScore.textContent = cScore;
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
    if (playerChoice === computerChoice) {
      winner.textContent = "It is a tie";
      return;
    }
    //Check for Rock
    if (playerChoice === "rock") {
      if (computerChoice === "scissors") {
        winner.textContent = "Player Wins";
        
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
          introScreen.className = "intro fadeOut";
          match.className = "match fadeIn";
          // match.classList.add("fadeIn");
        }
        //match.classList.add("fadeOut");
        return;
      } else {
        winner.textContent = "Computer Wins";
        cScore++;
        updateScore();
        return;
      }
    }
    //Check for Paper
    if (playerChoice === "paper") {
      if (computerChoice === "scissors") {
        winner.textContent = "Computer Wins";
        cScore++;
        updateScore();
        return;
      } else {
        winner.textContent = "Player Wins";
        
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
          introScreen.className = "intro fadeOut";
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
        winner.textContent = "Computer Wins";
        
        cScore++;
        updateScore();
        return;
      } else {
        winner.textContent = "Player Wins";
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
