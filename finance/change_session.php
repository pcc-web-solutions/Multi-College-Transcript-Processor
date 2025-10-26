<?php
session_start();
$user = $_SESSION['user'];
require "../inc/session.php";
$conn = new DBController($user['database']);

$new_year = $_POST['year'];
$new_term = $_POST['term'];
$start_date = $_POST['opening_date'];
$end_date = $_POST['closing_date'];

if($term == ""){ echo "Term not selected"; }
elseif ($year == "") { echo "Year not selected";}
else{
	if($new_term == "1"){$term_name="Jan - March";}
	elseif($new_term == "2"){$term_name="May - July";}
	elseif($new_term == "3"){$term_name="Sep - Nov";}
	else{$term_name = "";}

	$query = $conn->executeUpdate("UPDATE session SET term_name='$term_name', year='$new_year', opening_date='$start_date', closing_date='$end_date' WHERE sn = '$sn'");

	if(!$query){echo 'Error updating session';}
	else{echo "success";}
}
?>