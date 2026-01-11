<?php //addscorebackend.php
include "dbconninc.php";
echo "<h3>Score submission</h3>";
// Get input from the form
if(!isset($_POST["playername"])||!isset($_POST["score"]))die("no playername or score
supplied!");
// Prepare and bind the SQL statement
$sql="INSERT INTO tb_scoreboard (playername, score) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $_POST["playername"], $_POST["score"]);
// Execute the statement
$stmt->execute();
echo "score added! ";
$stmt->close();
$conn->close();
?>
<p><a href="showscoreboard.php">Show scoreboard</a></p>