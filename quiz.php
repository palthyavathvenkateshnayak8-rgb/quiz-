<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM questions");
?>

<!DOCTYPE html>
<html>

<head>

<title>Online Quiz</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Online Quiz System</h1>

<div id="timer">Time Left: 60</div>

<form action="result.php" method="POST">

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="question-box">

<p>
<?php echo $row['question']; ?>
</p>

<input type="radio"
name="<?php echo $row['id']; ?>"
value="<?php echo $row['option1']; ?>">

<?php echo $row['option1']; ?>

<br>

<input type="radio"
name="<?php echo $row['id']; ?>"
value="<?php echo $row['option2']; ?>">

<?php echo $row['option2']; ?>

<br>

<input type="radio"
name="<?php echo $row['id']; ?>"
value="<?php echo $row['option3']; ?>">

<?php echo $row['option3']; ?>

<br>

<input type="radio"
name="<?php echo $row['id']; ?>"
value="<?php echo $row['option4']; ?>">

<?php echo $row['option4']; ?>

<br><br>

</div>

<?php
}
?>

<button type="submit">
Submit Quiz
</button>

</form>

</div>

</body>
</html>