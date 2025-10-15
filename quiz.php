<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: index.html");
  exit;
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Interactive Quiz App</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    flex-direction: column;
  }

  #top-bar {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  #welcome {
    font-size: 1rem;
    color: #333;
    margin-right: 10px;
  }

  #top-bar form {
    margin: 0;
  }

  button {
    background: #3498db;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
  }

  button:hover {
    background: #2980b9;
  }

  #view-scores-btn {
    background: #2ecc71;
  }

  #view-scores-btn:hover {
    background: #27ae60;
  }

  #logout-btn {
    background: #e74c3c;
  }

  #logout-btn:hover {
    background: #c0392b;
  }

  #quiz-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    width: 400px;
    padding: 30px;
    text-align: center;
  }

  #question {
    font-size: 1.2rem;
    margin-bottom: 20px;
  }

  .answer {
    background: #e0e0e0;
    margin: 8px 0;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    user-select: none;
    transition: background 0.3s;
  }

  .answer:hover {
    background: #d0d0d0;
  }

  .answer.correct {
    background: #a4de02;
    color: white;
  }

  .answer.wrong {
    background: #e74c3c;
    color: white;
  }

  #next-btn {
    margin-top: 20px;
    padding: 10px 20px;
    font-size: 1rem;
    cursor: pointer;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
  }

  #next-btn:disabled {
    background: #aaa;
    cursor: not-allowed;
  }

  #score-container {
    font-size: 1.4rem;
    text-align: center;
  }
</style>
</head>
<body>

<!-- Top Bar -->
<div id="top-bar">
  <div id="welcome">Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</div>
  <form action="scores.php" method="POST">
    <button id="view-scores-btn" type="submit">View Scores</button>
  </form>
  <form action="logout.php" method="POST">
    <button id="logout-btn" type="submit">Logout</button>
  </form>
</div>

<!-- Quiz Box -->
<div id="quiz-container">
  <div id="question"></div>
  <div id="answers"></div>
  <button id="next-btn" disabled>Next</button>
  <div id="score-container" style="display:none;"></div>
</div>

<script>
  const quizData = [
    {
      question: "What is the capital of France?",
      answers: [
        { text: "Berlin", correct: false },
        { text: "Madrid", correct: false },
        { text: "Paris", correct: true },
        { text: "Lisbon", correct: false }
      ]
    },
    {
      question: "Which language runs in a web browser?",
      answers: [
        { text: "Java", correct: false },
        { text: "C", correct: false },
        { text: "Python", correct: false },
        { text: "JavaScript", correct: true }
      ]
    },
    {
      question: "What does CSS stand for?",
      answers: [
        { text: "Central Style Sheets", correct: false },
        { text: "Cascading Style Sheets", correct: true },
        { text: "Cascading Simple Sheets", correct: false },
        { text: "Cars SUVs Sailboats", correct: false }
      ]
    },
    {
      question: "What year was JavaScript launched?",
      answers: [
        { text: "1996", correct: false },
        { text: "1995", correct: true },
        { text: "1994", correct: false },
        { text: "None of the above", correct: false }
      ]
    }
  ];

  const questionEl = document.getElementById('question');
  const answersEl = document.getElementById('answers');
  const nextBtn = document.getElementById('next-btn');
  const scoreContainer = document.getElementById('score-container');

  let currentQuestionIndex = 0;
  let score = 0;

  function startQuiz() {
    currentQuestionIndex = 0;
    score = 0;
    scoreContainer.style.display = 'none';
    nextBtn.innerText = 'Next';
    showQuestion();
  }

  function showQuestion() {
    resetState();
    let currentQuestion = quizData[currentQuestionIndex];
    questionEl.innerText = currentQuestion.question;

    currentQuestion.answers.forEach(answer => {
      const button = document.createElement('div');
      button.innerText = answer.text;
      button.classList.add('answer');
      button.addEventListener('click', () => selectAnswer(button, answer.correct));
      answersEl.appendChild(button);
    });
  }

  function resetState() {
    nextBtn.disabled = true;
    while (answersEl.firstChild) {
      answersEl.removeChild(answersEl.firstChild);
    }
  }

  function selectAnswer(selectedButton, isCorrect) {
    if (isCorrect) {
      selectedButton.classList.add('correct');
      score++;
    } else {
      selectedButton.classList.add('wrong');
    }

    Array.from(answersEl.children).forEach((button, index) => {
      button.style.pointerEvents = 'none';
      if (quizData[currentQuestionIndex].answers[index].correct) {
        button.classList.add('correct');
      }
    });

    nextBtn.disabled = false;
  }

  nextBtn.addEventListener('click', () => {
    currentQuestionIndex++;
    if (currentQuestionIndex < quizData.length) {
      showQuestion();
    } else {
      showScore();
    }
  });

  function showScore() {
    resetState();
    questionEl.innerText = "Quiz Completed!";
    scoreContainer.style.display = 'block';
    scoreContainer.innerText = `Your score: ${score} out of ${quizData.length}`;
    nextBtn.innerText = 'Restart Quiz';
    nextBtn.disabled = false;

    // Save score to database
    fetch('save_score.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'score=' + score
    });

    nextBtn.onclick = () => {
      nextBtn.onclick = null;
      startQuiz();
    };
  }

  startQuiz();
</script>

</body>
</html>
