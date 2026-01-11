<?php // qnsbank.php
include "index.php";
echo "<h3>Questions Bank - List Questions</h3>";

// Define the SQL query to fetch questions and their options
$sql = "SELECT tb_questions.QuestionID, QuestionStems, GROUP_CONCAT(Options SEPARATOR ' | ')
        FROM tb_questions 
        LEFT JOIN tb_options 
        ON tb_questions.QuestionID = tb_options.QuestionID 
        GROUP BY tb_questions.QuestionID";

$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($QuestionID, $QuestionStems, $Options);
$questionNumber = 1;

while ($stmt->fetch()) {
    echo "<p>$questionNumber . $QuestionStems ";
	echo "<a href = 'deleteqnsbackend.php?qid=$QuestionID'>Delete </a>";
	echo "<a href = 'editqnsbackend.php?qid=$QuestionID'>Edit </a>";
	echo "</p>";
    echo "<p>Answers: $Options</p>";
	$questionNumber++;
}

$stmt->close();
$conn->close();
?>
<p>
<a href = "addqnsform.php"> Add Questions </a>
</p>
