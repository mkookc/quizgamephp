<?php // quizqns.php
include "index.php";

echo "<form method='post' action='quizgrade.php'>"; // Form to submit quiz

if(isset($_GET['CategoryID']) && !empty($_GET['CategoryID'])) {
    $categoryID = $_GET['CategoryID'];
    $stmt = $conn->prepare("SELECT CategoryName FROM tb_category WHERE CategoryID = ?");
    $stmt->bind_param("i", $categoryID);
    $stmt->execute();
    $stmt->bind_result($category_name);
    $stmt->fetch();
    $stmt->close();

    echo "<h3>Questions - $category_name</h3>";
    
    $sql = "SELECT tb_questions.QuestionID, QuestionStems, GROUP_CONCAT(Options) 
            FROM tb_questions 
            LEFT JOIN tb_options 
            ON tb_questions.QuestionID = tb_options.QuestionID 
            WHERE CategoryID = ?
            GROUP BY tb_questions.QuestionID";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $categoryID);
    $stmt->execute();
    $stmt->bind_result($QuestionID, $QuestionStems, $AllOptions);
    
	$questionNumber = 1;
	
    while($stmt->fetch()) {
        echo "<p>$questionNumber . $QuestionStems</p>";
        $optionsArray = explode(',', $AllOptions);
        foreach ($optionsArray as $option) {
            echo "<input type='radio' name='answer_$QuestionID' value='$option'> $option<br>";
        }
        echo "<input type='hidden' name='questionID_$QuestionID' value='$QuestionID'>";
        echo "<br>"; 
		$questionNumber++;
    }

    $stmt->close();
} 
elseif(isset($_GET['random'])) {
    echo "<h3>Questions - Random</h3>";
	$sql = "SELECT tb_questions.QuestionID, QuestionStems, GROUP_CONCAT(Options) 
            FROM tb_questions 
            LEFT JOIN tb_options 
            ON tb_questions.QuestionID = tb_options.QuestionID 
            GROUP BY tb_questions.QuestionID
            ORDER BY RAND() LIMIT 10";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stmt->bind_result($QuestionID, $QuestionStems, $AllOptions);
    
	$questionNumber = 1;
    while($stmt->fetch()) {
        echo "<p>$QuestionStems</p>";
        $optionsArray = explode(',', $AllOptions);
        foreach ($optionsArray as $option) {
            echo "<input type='radio' name='answer_$QuestionID' value='$option'> $option<br>";
        }
        echo "<input type='hidden' name='questionID_$QuestionID' value='$QuestionID'>";
        echo "<br>"; 
		$questionNumber++;
    }

    $stmt->close();
} 
else {
    echo "<h3>No questions available</h3>";
}

echo "<input type='submit' value='Submit Quiz'>";
echo "</form>";
?>
