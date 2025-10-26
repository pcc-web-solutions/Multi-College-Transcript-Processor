<?php
session_start();
require "session.php";

$response = array();

function deleterecord($table, $column, $value){
	global $conn, $response;
	$sql = "DELETE FROM ".$table. " WHERE ".$column." = '".$value."' ";
	
	if(!$conn->executeDelete($sql)){$response = array("status"=>"error", "message"=>"Unable to delete record");}
	else{$response = array("status"=>"success", "message"=>"$table deleted successfully");}
	return json_encode($response);
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
	$table = $_POST['table'];
	$column = $_POST['column'];
	$value = $_POST['value'];
	echo deleterecord($table, $column, $value);
}
else{
	$response = array("status"=>"error", "message"=>"Request sent with unknown method");
	echo json_encode($response);
}

?>