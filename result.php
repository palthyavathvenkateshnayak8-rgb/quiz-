<?php
session_start();

include("db.php");

$score = 0;

$result = mysqli_query($conn,"SELECT * FROM questions");

$total = mysqli_num_rows($result);

while($row = mysqli_fetch_assoc($result))
{
$id = $row['id'];

if(isset($_POST[$id]))
{
if($_POST[$id] == $row['answer'])
{
$score++;
}
}
}

$wrong = $total - $score;

$percentage = ($score / $total) * 100;
?>

<!DOCTYPE html>
<html>

<head>

<title>Quiz Result</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>🎉 Quiz Completed!</h1>

<div class="result-card">

<div class="left">

<h2>Your Score</h2>

<div class="score-circle">
<?php echo $score; ?>/<?php echo $total; ?>
</div>

<h3><?php echo $percentage; ?>%</h3>

</div>

<div class="right">

<p>✅ Correct Answers: <?php echo $score; ?></p>

<p>❌ Wrong Answers: <?php echo $wrong; ?></p>

<p>📚 Total Questions: <?php echo $total; ?></p>

</div>

</div>

<div class="tabs">

<button onclick="showResult()">
Result
</button>

<button onclick="showPerformance()">
Performance
</button>

<button onclick="showAnswers()">
Answers
</button>

</div>

</div>

<div class="performance-box">

<h2>Good Job! 👏</h2>

<p>You completed the quiz successfully.</p>

<p>Keep practicing to improve more.</p>

<a href="quiz.php">
<button class="retry-btn">Try Again</button>
</a>

</div>

</div>
<div id="answersBox" class="performance-box" style="display:none;">

<h2>Correct Answers ✅</h2>

<p>1. Capital of India → Delhi</p>

<p>2. 2 + 2 → 4</p>

<p>3. National Animal → Tiger</p>

<p>4. CSS used for Styling</p>

<p>5. Java developed by Sun Microsystems</p>

</div>

<script>

function showAnswers()
{
document.getElementById("answersBox").style.display = "block";
}

function showResult()
{
document.getElementById("answersBox").style.display = "none";
}

function showPerformance()
{
document.getElementById("answersBox").style.display = "none";
}

</script>
</body>
</html>