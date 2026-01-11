<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    include "dbconninc.php"; // Assuming this file contains database connection information
    
    $category_select = $_POST["category_select"]; 
    $question_text = $_POST["question_text"];
    $option_1 = $_POST["option_1"];
    $option_2 = $_POST["option_2"];
    $option_3 = $_POST["option_3"];
    $option_4 = $_POST["option_4"];
    $correct_option = $_POST["correct_option"];
    $opt_explanation = $_POST["opt_explanation"];
    
    $stmt_question = $conn->prepare("INSERT INTO tb_questions (CategoryID, QuestionStems, Explanation) VALUES (?, ?, ?)");
    $stmt_question->bind_param("iss", $category_select, $question_text, $opt_explanation);
    $stmt_question->execute();
    
    $question_id = $stmt_question->insert_id;
    
    $stmt_option = $conn->prepare("INSERT INTO tb_options (QuestionID, Options) VALUES (?, ?)");
    $stmt_option->bind_param("is", $question_id, $option);
    
    for ($i = 1; $i <= 4; $i++) {
        $option = ${"option_$i"}; 
        $stmt_option->execute();
    }
    
    $stmt_option->close();
    
    $stmt_correct_option = $conn->prepare("INSERT INTO tb_correctoptions(QuestionID, OptionsID) VALUES (?, ?)");
    $correct_option_id = $correct_option; // Assuming your option IDs are named like "option_1", "option_2", etc.
    $stmt_correct_option->bind_param("ii", $question_id, $$correct_option_id);
    $stmt_correct_option->execute();
    
    // Close the statement for correct option
    $stmt_correct_option->close();
    
    // Close the connection
    $conn->close();
    
    // Output success message
    echo "New Question added successfully! <br>";
    echo "$question_text: $option_1, $option_2, $option_3, $option_4, $opt_explanation<br>";
}
?>
<a href = "qnsbank.php">Add Another Question. </a>