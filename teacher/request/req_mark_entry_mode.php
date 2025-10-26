<?php
session_start();
require "../inc/session.php";
if(isset($_POST['sn'])){
	$id = $_POST['sn'];

	$sql = $conn->readData_array("SELECT * FROM mark_entry_date WHERE sn = '$id'");
	foreach ($sql as $result) {
		$status = $result['status'];
		$session_year = $result['year'];
		$session_term = $result['term'];
		$start_date = $result['start_date'];
		$end_date = $result['end_date'];
	}
	
	if($status == "Open"){
		$lock = $conn->executeUpdate("UPDATE mark_entry_date SET status = 'Closed' WHERE sn = '$id'");
		if (!$lock) {
			echo "Unable to lock this session"; exit();
		}else{echo "lock_success";exit();}
	}
	if ($status == "Closed") {
		$unlock = $conn->executeUpdate("UPDATE mark_entry_date SET status = 'Open' WHERE sn = '$id'");
		$lockrest = $conn->executeUpdate("UPDATE mark_entry_date SET status = 'Closed' WHERE sn != '$id'");
		if (!$unlock) {
			echo "Unable to unlock this session"; exit();
		}else{echo "unlock_success";exit();}
	}
}
?>