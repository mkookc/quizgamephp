<?php
include "index.php";
echo "<h3> Grading Page v2</h3>";

// Fetch all questions and options from the database
$sql = "SELECT tb_questions.questionid, questionstems, explanation, categoryid, tb_options.optionsid, options, iscorrect
        FROM tb_questions 
        LEFT JOIN tb_options ON tb_questions.questionid = tb_options.questionid
        LEFT JOIN tb_correctoptions ON tb_questions.questionid = tb_correctoptions.questionid
		GROUP BY tb_questions.questionid";
$result = $conn->query($sql);

$totalQuestions = 0; // Track how many questions attempted
$correctAnswers = 0; // Track how many answers correct

if ($result->num_rows > 0) {
    // Go through all questions to check one by one
    while ($row = $result->fetch_assoc()) {
        $qid = $row["questionid"];
        $qntext = $row["questionstems"];
        $explanation = $row["explanation"];
        $categoryID = $row["categoryid"];
        $optionID = $row["optionsid"];
        $option = $row["options"];
        $isCorrect = $row["iscorrect"];

        // Check if an answer is provided for this question (qid)
        if (!isset($_POST["answer_" . $qid])) {
            continue; // Skip if no answer provided
        }
        $totalQuestions++; // Increment questions attempted
        $selectedAnswer = $_POST["answer_" . $qid]; // Extract selected answer

       // Fetch correct options for this question from the database
$correctOptions = [];
$stmt_options = $conn->prepare("SELECT o.options FROM tb_options o JOIN tb_correctoptions co ON o.optionsid = co.optionsid WHERE co.questionid = ? AND co.iscorrect = 1");
$stmt_options->bind_param("i", $qid);
$stmt_options->execute();
$stmt_options->bind_result($correctOption);
while ($stmt_options->fetch()) {
    $correctOptions[] = $correctOption;
}
$stmt_options->close();

echo "Question: " . $qntext . "<br>";
echo "Your answer: " . $option . "<br>";
echo "Correct answer(s): " . implode(", ", $correctOptions) . "<br>";

// Check if the selected answer is correct
if (in_array($option, $correctOptions)) {
    $correctAnswers++;
    echo "<p>Your answer is correct!</p>";
} else {
    echo "<p>Your answer is incorrect.</p>";
}
echo "<br>";
    }
} else {
    echo "0 results found.";
}

$conn->close();

// Calculate and display the score
$score = ($totalQuestions > 0) ? (($correctAnswers / $totalQuestions) * 100) : 0;
echo "<h3>Your score: " . $score . "%</h3>";
?>

<form action = "addscorebackend.php" method = "post">
	<input name = "playername" type = "text" placeholder = "enter name">
	<input type = "hidden" name = "score" value=<?php echo $score ?>">
	<input type = "submit" name = "submitscore" value = "Submit score">
</form>
