<?php
session_start();
require "../inc/session.php";

$sql = "SELECT DISTINCT dept_code, dept_name FROM department ORDER BY dept_name ASC";
$conn->numRows($sql)>=1?$depts = $conn->readData_array($sql) : $depts = [];

$sql = "SELECT DISTINCT course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_name FROM course inner join course_level ON course.course_level = course_level.description ORDER BY course_title ASC, course_title ASC";
$conn->numRows($sql)>=1?$courses = $conn->readData_array($sql) : $courses = [];

$sql = "SELECT DISTINCT code, description FROM course_type ORDER BY description ASC";
$conn->numRows($sql)>=1?$type = $conn->readData_array($sql) : $type = [];

$sql = "SELECT DISTINCT description FROM employment_term ORDER BY description ASC";
$conn->numRows($sql)>=1?$empl_term = $conn->readData_array($sql) : $empl_term = [];

$sql = "SELECT DISTINCT description FROM course_level ORDER BY description ASC";
$conn->numRows($sql)>=1?$level = $conn->readData_array($sql) : $level = [];

$sql = "SELECT DISTINCT int_name, abbrev FROM intake ORDER BY int_name ASC";
$conn->numRows($sql)>=1?$intake = $conn->readData_array($sql) : $intake = [];

$sql = "SELECT * FROM session ORDER BY year DESC, term_name DESC";
$conn->numRows($sql)>=1?$sessions = $conn->readData_array($sql) : $sessions = [];

$sql = "SELECT * FROM votehead ORDER BY vh_name ASC";
$conn->numRows($sql)>=1?$voteheads = $conn->readData_array($sql) : $voteheads = [];

$sql = "SELECT * FROM class GROUP BY description ORDER BY course ASC, level ASC, year DESC, intake DESC, description DESC";
$conn->numRows($sql)>=1?$classes = $conn->readData_array($sql) : $classes = [];

$sql = "SELECT DISTINCT adm, name FROM student WHERE status = 'Active' AND deleted = 0 ORDER BY adm ASC, name ASC";
$conn->numRows($sql)>=1?$students = $conn->readData_array($sql) : $students = [];

$sql = "SELECT DISTINCT payment.votehead_id, votehead.vh_name FROM votehead INNER JOIN payment ON votehead.vh_id = payment.votehead_id ORDER BY votehead.vh_name ASC";
$conn->numRows($sql)>=1?$pmt_voteheads = $conn->readData_array($sql) : $pmt_voteheads = [];

function select_course_level($course){
	global $conn; $response = array();
	$sql = "SELECT DISTINCT description, stage FROM course_level INNER JOIN course_type ON course_level.course_type = course_type.code ORDER BY description ASC";
	$numrows = $conn->numRows($sql);
	$result = $conn->readData_array($sql);
	$response = array("status"=>"success", "numrows"=>$numrows, "data"=>$result);
	return $response;
}

function get_dept_hods(){
	global $conn; $response = array();
	$sql = "SELECT department_hod.department, department.dept_name, department_hod.sn, hod_name, trainer.first_name, trainer.last_name, hod_roll FROM department_hod INNER JOIN department ON department.dept_code = department_hod.department INNER JOIN trainer ON trainer.trainer_id = department_hod.hod_name ORDER BY department ASC, hod_roll ASC";
	$numrows = $conn->numRows($sql);
	$result = $conn->readData_array($sql);
	$response = array("status"=>"success", "numrows"=>$numrows, "data"=>$result);
	return $response;
}

?>