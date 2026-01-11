<?php // editqnsbackend.php

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    include "index.php";

    $qid = $_GET["qid"];

    // Fetch the question details, options, correct options, and explanation from the database
    $stmt = $conn->prepare("SELECT QuestionStems, Explanation FROM tb_questions WHERE QuestionID = ?");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $stmt->bind_result($QuestionStems, $Explanation);
    $stmt->fetch();
    $stmt->close();

    // Fetch options from the database and initialize $Options
$Options = [];
$stmt = $conn->prepare("SELECT OptionsID, Options FROM tb_options WHERE QuestionID = ?");
$stmt->bind_param("i", $qid);
$stmt->execute();
$result = $stmt->get_result();

// Check if options are fetched successfully
if ($result->num_rows > 0) {
    // Fetch options and store them in $Options array
    while ($row = $result->fetch_assoc()) {
        $Options[$row["OptionsID"]] = $row["Options"];
    }
} else {
    // Handle the case when no options are found
    echo "No options found.";
}

$stmt->close();

// Check if $Options is not null before using it
if (!is_null($Options)) {
    // Use $Options variable safely
    $newCorrectOptions = array_intersect($newCorrectOptions, array_keys($Options));
    // Other code using $Options...
} else {
    // Handle the case when $Options is null
    echo "Options are null.";
}

    // Fetch the correct options for the question
    $correctOptions = [];
    $stmt = $conn->prepare("SELECT OptionsID FROM tb_correctoptions WHERE QuestionID = ? AND IsCorrect = 1");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $correctOptions[] = $row["OptionsID"];
    }
    $stmt->close();
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle the form submission to update the question, options, correct options, and explanation
    include "index.php";

    $qid = $_POST["qid"];
    $newQuestionStems = $_POST["newQuestionStems"];
    $newOptions = explode("\n", $_POST["newOptions"]);
    $newExplanation = $_POST["newExplanation"];
    $newCorrectOptions = isset($_POST["newCorrectOptions"]) ? $_POST["newCorrectOptions"] : [];

    // Check if any of the selected correct options are also being deleted
    $deletedCorrectOptions = array_intersect($newOptions, $newCorrectOptions);
    if (!empty($deletedCorrectOptions)) {
        // Error handling: Redirect back with an error message
        header("Location: editqns.php?qid=$qid&error=deleted_correct_option");
        exit();
    }

    // Update the question stems and explanation in the database
    $stmt = $conn->prepare("UPDATE tb_questions SET QuestionStems = ?, Explanation = ? WHERE QuestionID = ?");
    $stmt->bind_param("ssi", $newQuestionStems, $newExplanation, $qid);
    $stmt->execute();
    $stmt->close();
	
    $stmt = $conn->prepare("DELETE FROM tb_correctoptions WHERE QuestionID = ?");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $stmt->close();

    // Delete existing options and their corresponding correct options
    $stmt = $conn->prepare("DELETE FROM tb_options WHERE QuestionID = ?");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $stmt->close();

    // Insert new options into the database
    foreach ($newOptions as $option) {
        $option = trim($option);
        if (!empty($option)) {
            $stmt = $conn->prepare("INSERT INTO tb_options (QuestionID, Options) VALUES (?, ?)");
            $stmt->bind_param("is", $qid, $option);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Update the correct options in the database
    $stmt = $conn->prepare("UPDATE tb_correctoptions SET IsCorrect = 0 WHERE QuestionID = ?");
    $stmt->bind_param("i", $qid);
    $stmt->execute();
    $stmt->close();

    // Remove any selected correct options that don't exist anymore
    $newCorrectOptions = array_intersect($newCorrectOptions, array_keys($Options));

    // Insert new correct options into the database
    foreach ($newCorrectOptions as $optionsId) {
        $stmt = $conn->prepare("INSERT INTO tb_correctoptions (QuestionID, OptionsID, IsCorrect) VALUES (?, ?, 1)");
        $stmt->bind_param("ii", $qid, $optionId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: qnsbank.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
</head>
<body>
    <?php if ($_SERVER["REQUEST_METHOD"] == "GET") { ?>
    <h3>Edit Question</h3>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="qid" value="<?php echo $qid; ?>">
        <label for="newQuestionStems">New Question Stems:</label><br>
        <textarea id="newQuestionStems" name="newQuestionStems" rows="4" cols="50"><?php echo $QuestionStems; ?></textarea><br>
        <label for="newOptions">New Options (one per line):</label><br>
        <textarea id="newOptions" name="newOptions" rows="4" cols="50"><?php echo implode("\n", $options ?? []); ?></textarea><br>
        <label for="newExplanation">New Explanation:</label><br>
        <textarea id="newExplanation" name="newExplanation" rows="4" cols="50"><?php echo $Explanation; ?></textarea><br>
        <label for="newCorrectOptions">Select Correct Options:</label><br>
			<?php foreach ($Options as $optionId => $option) { ?>
			<input type="checkbox" id="option_<?php echo $optionId; ?>" name="newCorrectOptions[]" value="<?php echo $optionId; ?>" <?php if (in_array($optionId, $correctOptions)) echo "checked"; ?>>
			<label for="option_<?php echo $optionId; ?>"><?php echo $option; ?></label><br>
			<?php } ?>

        <input type="submit" value="Update">
    </form>
    <?php } ?>
    <p><a href="qnsbank.php">Cancel</a></p>
</body>
</html>
