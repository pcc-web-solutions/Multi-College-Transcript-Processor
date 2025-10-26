<?php
session_start();
require "../inc/session.php";
$sql = "SELECT DISTINCT dept_code, dept_name FROM department INNER JOIN course ON department.dept_code = course.department INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level LEFT JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE course.course_code = '".$_SESSION['student']['course_code']."' AND course.course_level = '".$_SESSION['student']['course_level']."' ORDER BY dept_name ASC";
$conn->numRows($sql)>=1?$depts = $conn->readData_array($sql) : $depts = [];

$sql = "SELECT DISTINCT course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_name FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE course.course_code = '".$_SESSION['student']['course_code']."' AND course.course_level = '".$_SESSION['student']['course_level']."' ORDER BY course_title ASC, course_title ASC";
$conn->numRows($sql)>=1?$courses = $conn->readData_array($sql) : $courses = [];

$sql = "SELECT DISTINCT code, description FROM course_type ORDER BY description ASC";
$conn->numRows($sql)>=1?$type = $conn->readData_array($sql) : $type = [];

$sql = "SELECT DISTINCT description FROM course_level ORDER BY description ASC";
$conn->numRows($sql)>=1?$level = $conn->readData_array($sql) : $level = [];

$sql = "SELECT DISTINCT code, description FROM exam_body ORDER BY code ASC";
$conn->numRows($sql)>=1?$exambody = $conn->readData_array($sql) : $exambody = [];

$sql = "SELECT DISTINCT sn, description FROM unit_category ORDER BY sn ASC";
$conn->numRows($sql)>=1?$unit_cat = $conn->readData_array($sql) : $unit_cat = [];

$sql = "SELECT DISTINCT int_name, abbrev FROM intake ORDER BY int_name ASC";
$conn->numRows($sql)>=1?$intake = $conn->readData_array($sql) : $intake = [];

function select_course_level($course){
	global $conn; $response = [];
	$sql = "SELECT DISTINCT description, stage FROM course_level INNER JOIN course_type ON course_level.course_type = course_type.code ORDER BY description ASC";
	$numrows = $conn->numRows($sql);
	$result = $conn->readData_array($sql);
	$response = array("status"=>"success", "numrows"=>$numrows, "data"=>$result);
	return $response;
}
?>