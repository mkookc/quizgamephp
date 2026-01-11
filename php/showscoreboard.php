<?php //showscoreboard.php
include "index.php";
echo "<h3>Scoreboard</h3>";
$sql = "SELECT * FROM tb_scoreboard order by score desc limit 10";
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($ScoreboardID, $PlayerName,$Score,$ts);
while($stmt->fetch()){
echo "$PlayerName : $Score ($ts)<br>";
}
$stmt->close();
$conn->close();
?>
