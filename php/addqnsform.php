<?php // addqnsform.php
include "index.php";
?>

<h2> Question Bank -> Add Questions </h2>
<form action = "addqnsbackend.php" method = "post">
	<label for="category_select">Select Category:</label>
    <select id="category_select" name="category_select">
        <option value="1">Health and Wellness</option>
        <option value="2">Studies</option>
        <option value="3">Business and Entrepreneurship</option>
        <option value="4">Cultural Diversity and Global Studies</option>
        <option value="5">Critical Thinking and Problem Solving</option>
    </select><br>
	<label for = "question_text">Question: </label>
	<input type = "text" id = "question_text" name = "question_text"><br>
	<label for = "option_1">Option 1: </label>
	<input for = "text" id = "option_1" name = "option_1"><br>
	<label for = "option_2">Option 2: </label>
	<input for = "text" id = "option_2" name = "option_2"><br>
	<label for = "option_3">Option 3: </label>
	<input for = "text" id = "option_3" name = "option_3"><br>
	<label for = "option_4">Option 4: </label>
	<input for = "text" id = "option_4" name = "option_4"><br>
	<label for = "correct_option">Correct Option(1,2,3, or 4): </label>
	<input for = "text" id = "correct_option" name = "correct_option" maxlength = "1"><br>
	<label for = "opt_explanation">Explanation(Why is this the correct choice?): </label>
	<input for = "text" id = "opt_explanation" name = "opt_explanation"><br><br>
	<input type = "submit" value = "Submit">
</form>