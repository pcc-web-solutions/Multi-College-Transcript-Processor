<?php
require "server.php";

function checkLicense($code){
	$response = array();
	$sql = "SELECT * FROM license WHERE code = '$code'";
	if($main->numRows($sql)>0){
		$result = $main->readData_array($sql);
		$db = $result[0]['school'];
		$validfrom = $result[0]['valid_from'];
		$validto = $result[0]['valid_to'];
		$canrenew = $result[0]['can_renew'];

		$today = date('Y-m-d');

		if(strtotime($today) >= strtotime($validfrom) AND strtotime($today) <= strtotime($validto)){
			$date1 = new DateTime($today); 
			$date2 = new DateTime($validto);
			$interval = $date1->diff($date2);

			$days = $interval->d;
			$months = $interval->m;
			$years = $interval->y;

			$expiry = $years." year(s) ".$months." month(s) ".$days." day(s)";

			if($years == 0 && $months == 0 && $days <= 30){
				$response = array("status"=>"success", "type"=>"warning", "message"=>"Your license will expire in $days day(s)", "db"=>$db);
				$main->unlockInstitution($db);
			}
			else{
				$response = array("status"=>"success", "type"=>"info", "message"=>"license ok", "db"=>$db);
				$main->unlockInstitution($db);
			}
		}
		else{
			$response = array("status"=>"danger", "message"=>"Your license has expired.");
			$main->lockInstitution($db);
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Access Denied");
	}
	return $response;
}
?>