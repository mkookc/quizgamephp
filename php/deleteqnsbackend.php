<?php //deleteqnsbackend.php
if($_SERVER["REQUEST_METHOD"] == "GET"){
	include "index.php";
	
	$qid = $_GET["qid"];
	
	$stmt = $conn->prepare("delete from tb_correctoptions where QuestionID =?");
	$stmt->bind_param('i', $qid);
	$stmt->execute();
	
	$stmt = $conn->prepare("delete from tb_options where QuestionID = ?");
	$stmt->bind_param('i', $qid);
	$stmt->execute();
	
	$stmt = $conn->prepare("delete from tb_questions where QuestionID = ?");
	$stmt->bind_param('i', $qid);
	$stmt->execute();
	
	echo "Deleted!";
	$stmt->close();
	$conn->close();
}
?>
<p>
<a href = "qnsbank.php">Delete another question. </a>