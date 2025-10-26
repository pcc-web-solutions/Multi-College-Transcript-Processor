<?php
session_start();
require_once "../../inc/server.php";
$dbname = $_SESSION['user']['database'];
$conn = new DBController($dbname);

$response = array();

function no_request(){
	echo json_encode(array("status"=>"error", "message"=>"No request sent to server!"));
}
function unknown_request(){
	echo json_encode(array("status"=>"error", "message"=>"Unknown request sent to server!"));
}
function getReport_set_designations($rptoption){
	global $main, $conn; $response = array(); $data = array();
	!empty($_REQUEST['rptoption'])?$rptoption = $conn->cleanData($_REQUEST['rptoption']):$rptoption = null;
	$sql = "SELECT DISTINCT designation.code, designation.description, rankpos FROM signatory INNER JOIN designation ON designation.code = signatory.designation ORDER BY rankpos ASC";

	$sql2 = "SELECT min_nos, max_nos FROM report WHERE description = '$rptoption'";
	$rows2 = $main->readData_array($sql2);
	$min_nos = $rows2[0]['min_nos'];
	$max_nos = $rows2[0]['max_nos'];
	
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			
			$code = $row['code'];
			$designation = $row['description'];
			$signatories = '';

			// checking for the existence of the signatory to mark them set already
			$check = "SELECT designation.description, rpt_signatory.sname FROM rpt_signatory INNER JOIN designation ON designation.code = rpt_signatory.designation WHERE designation = '$code' AND rpt_signatory.report = '$rptoption'";
			if($conn->numRows($check)>0){$status = "checked";}else{$status="";}
			
			$sql = "SELECT DISTINCT sname, first_name, last_name FROM trainer INNER JOIN signatory ON trainer.trainer_id = signatory.sname WHERE signatory.designation = '$code'";
			$numrows = $conn->numRows($sql);
			if ($numrows > 0) {
				$rows = $conn->readData_array($sql);

				$signatories .='<select class="form-control form-control-sm signfor" name="signfor[]" onchange="toggle_signatory(this)">';
				foreach($rows AS $row){
					$sigselected="";
					$scode = $row['sname'];
					$sname = $row['first_name']." ".$row['last_name'];

					if($status == "checked"){
						$chkStatus = $conn->readData_array($check);
						$sigselected = $chkStatus[0]['sname'];
					}

					if($sigselected == $scode){$state = "selected";}else{$state = "";}

					$signatories .='
						<option value='.$scode.' '.$state.'>'.$sname.'</option>';
				}
				$signatories .='<option value="new">--Add New--</option>';
				$signatories .='</select>';
			}

			$data[] = array(
				"code"=>$code,
				"description"=>$code." - ".$designation,
				"signatory"=>$signatories,
				"status"=>$status
			);
		}
		$response = array("status"=>"success", "data"=>$data, "rows"=>$numrows, "minnos"=>$min_nos, "maxnos"=>$max_nos);
	}
	else{
		$response = array("status"=>"error", "message"=>"no data");
	}
	return json_encode($response);
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
	if(isset($_POST['rptoption'])) {
 		$request = $_POST['rptoption']; echo getReport_set_designations($request);
 	}
}
else{
	unknown_request();
}

?>