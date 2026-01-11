<?php //startpage.php
include "index.php";

echo "<h3>Categories </h3>";

// Check if form is submitted
if(isset($_GET['submit'])) {
    // Check if a category is selected
    if(empty($_GET['CategoryID'])) {
        echo "<p>Please select a category.</p>";
    } else {
        // Retrieve the selected category ID
        $selectedCategoryID = $_GET['CategoryID'];

        // Redirect to quizqns.php with the selected category ID
        header("Location: quizqns.php?CategoryID=$selectedCategoryID");
        exit(); // Stop executing the current script
    }
}
elseif(isset($_GET['random'])) {
    // Redirect to quizqns.php for random questions
    header("Location: quizqns.php?random=true");
    exit(); // Stop executing the current script
}
// Display the form to select a category or choose random questions
echo "<form method='GET' action='startpage.php'>"; // Change action to startpage.php
echo "<select name='CategoryID'>";
echo "<option value=''>Select Category</option>";

// Fetch categories from the database
$sql = "SELECT * FROM tb_category";
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($CategoryID, $CategoryName);

while($stmt->fetch()){
    echo "<option value='$CategoryID'>$CategoryName</option>";
}

echo "</select>";
echo "<input type='submit' name='submit' value='Select Category'>";
echo "<input type='submit' name='random' value='Get Random Questions'>";
echo "</form>";

// close statement and database connection
$stmt->close();
$conn->close();
?>
