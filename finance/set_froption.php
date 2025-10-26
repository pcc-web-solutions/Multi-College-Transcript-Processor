<?php
session_start();
require '../inc/session.php';
if( $_SESSION['user']['roll'] != 'accounts_clerk' ){
	echo "<h5>You do not have permission to access this report. Kindly login first</h5>";
	exit();
}

function unknown_request(){
	echo "Unknown request sent to server";
}

function check($criteria){
	global $conn, $term, $year;
	!empty($_REQUEST['frclass'])?$frclass = $conn->cleanData($_REQUEST['frclass']):$frclass = NULL;
	!empty($_REQUEST['frcourse'])?$frcourse = $conn->cleanData($_REQUEST['frcourse']):$frcourse = NULL;
	!empty($_REQUEST['frlevel'])?$frlevel = $conn->cleanData($_REQUEST['frlevel']):$frlevel = NULL;
	!empty($_REQUEST['froptadm'])?$froptadm = $conn->cleanData($_REQUEST['froptadm']):$froptadm = NULL;
	!empty($_REQUEST['froption'])?$froption = $conn->cleanData($_REQUEST['froption']):$froption = NULL;

	switch ($criteria) {
		case 'by_all':
			$students = "SELECT DISTINCT student.adm, student.name, student.gender, student.class FROM payment INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE student.status = 'Active' AND student.deleted = 0 AND payment.term = '$term'AND payment.year = '$year'";
			$docname = $term." ".$year." all fee statements.pdf";
			break;
		
		case 'by_class':
			$students = "SELECT DISTINCT student.adm, student.name, student.gender, student.class FROM payment INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE student.status = 'Active' AND student.deleted = 0 AND student.class = '$frclass' AND payment.term = '$term'AND payment.year = '$year'";
			$docname = $frclass." term ".$term." ".$year." fee statements.pdf";
			break;
		
		case 'by_course':
			$students = "SELECT DISTINCT student.adm, student.name, student.gender, student.class FROM payment INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE student.status = 'Active' AND student.deleted = 0 AND course.course_code = '$frcourse' AND course.course_level = '$frlevel' AND payment.term = '$term'AND payment.year = '$year'";
			$docname = $frcourse." ".$frlevel." term ".$term." ".$year." fee statements.pdf";
			break;

		case 'by_student':
			$students = "SELECT DISTINCT student.adm, student.name, student.gender, student.class FROM payment INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE student.status = 'Active' AND student.deleted = 0 AND student.adm = '$froptadm' AND payment.term = '$term'AND payment.year = '$year'";
			$docname = strtoupper($froptadm." term ".$term." ".$year." fee statement.pdf");
			break;
		
		default:
			$students = "";
			$docname = "";
			break;
	}
	if(!empty($students)){
		if($conn->numRows($students)<1){
			$response = array("status"=>"error","message"=>"No records found");
		} else{
			$data = array("numrows"=>$conn->numRows($students), "sql"=>$students, "docname"=>$docname);
			$_SESSION['students'] = $data;
			$response = array("status"=>"success", "redirect"=>"../report/rptfeereminder.php");
		}
	}else {
		$response = array("status"=>"error", "message"=>"Invalid option made");
	}
	return json_encode($response);
}

function handle($request){
	global $conn;
	switch ($request) {
		case 'setfroption':
			!empty($_REQUEST['froption'])?$criteria = $conn->cleanData($_REQUEST['froption']):$criteria = 'by_all';
			echo check($criteria);
			break;
		
		default:
			unknown_request();
			break;
	}
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	!empty($_REQUEST['request'])?$request = $conn->cleanData($_REQUEST['request']):$request = NULL;
	handle($request);
}
else{
	unknown_request();
}
?>