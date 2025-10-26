<?php
	require_once "../../inc/server.php";
	session_start();
	$connecteddb = $_SESSION['user']['database'];
	
	$sql = "SELECT code FROM license WHERE school = '$connecteddb' LIMIT 1";
	$code = $main->readData_array($sql)[0]['code'];

	$checklicense = $main->checkLicense($code);
	$resp_type = $main->checkLicense($code)['type'];

	if($resp_type == "warning"){
		echo json_encode(array("status"=>"success", "message"=>$checklicense['message']));
	}
	if ($resp_type == "danger") {
		echo json_encode(array("status"=>"expired", "message"=>$checklicense['message']));
	}
?>