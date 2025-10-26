<?php
session_start();	
include("../../inc/server.php");
$db = $_SESSION['user']['database'];
$conn = new DBController($db);

 	$trainer = $_POST['trainers'];
 	$class = $_POST['classes'];
 	$unit = $_POST['unitchoice'];

 	if (empty($_POST['trainers'])) {
 		echo("Problem sending the selected trainer");
 		exit();
 	}
 	if (empty($_POST['classes'])) {
 		echo("Problem sending the selected class");
 		exit();
 	}
 	elseif(empty($_POST['unitchoice'])){
 		echo("No unit choice selected");
 		exit();
 	}
 	else{

 		$sql = "SELECT DISTINCT(trainer) FROM trainer_unit WHERE class = '$class' AND unit = '$unit'";
 		$numrows = $conn->numRows($sql);
 		if ($numrows<1) {
 			$insert_records = $conn->executeInsert("INSERT INTO trainer_unit (trainer, class, unit) VALUES ('$trainer','$class','$unit')");
 			if(!$insert_records){
		 		echo "Problem saving data";
		 		exit();
		 	}
		 	else{
		 		echo "Success";
		 		exit();
		 	}
		 	exit();
 		}
 		else{
 			echo "Unit already assigned";
 			exit();
 		}
 	}
?>