<?php
session_start();
require "session.php";
require "../asset/tcpdf/tcpdf.php";
require "report.php";

$response = array(); 
$user_agent = $_SERVER['HTTP_USER_AGENT'];

function no_request(){ echo json_encode(array("status"=>"error", "message"=>"No request sent to server!")); }

function unknown_request(){ echo json_encode(array("status"=>"error", "message"=>"Unknown request sent to server!")); }

function unable_to_handle(){ echo json_encode(array("status"=>"error", "message"=>"Unable to handle request")); }

function getOS() { 
    global $user_agent;
    $os_platform = "Unknown OS Platform";

    // Updated OS array with recent operating systems
    $os_array = array(
        '/windows nt 11.0/i'    => 'Windows 11',
        '/windows nt 10.0/i'    => 'Windows 10',
        '/windows nt 6.3/i'     => 'Windows 8.1',
        '/windows nt 6.2/i'     => 'Windows 8',
        '/windows nt 6.1/i'     => 'Windows 7',
        '/windows nt 6.0/i'     => 'Windows Vista',
        '/windows nt 5.2/i'     => 'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'     => 'Windows XP',
        '/windows xp/i'         => 'Windows XP',
        '/windows nt 5.0/i'     => 'Windows 2000',
        '/windows me/i'         => 'Windows ME',
        '/win98/i'              => 'Windows 98',
        '/win95/i'              => 'Windows 95',
        '/win16/i'              => 'Windows 3.11',
        '/macintosh|mac os x/i' => 'Mac OS X',
        '/mac_powerpc/i'        => 'Mac OS 9',
        '/linux/i'              => 'Linux',
        '/ubuntu/i'             => 'Ubuntu',
        '/iphone/i'             => 'iPhone',
        '/ipod/i'               => 'iPod',
        '/ipad/i'               => 'iPad',
        '/android/i'            => 'Android',
        '/blackberry/i'         => 'BlackBerry',
        '/webos/i'              => 'Mobile',
        '/cros/i'               => 'Chrome OS'
    );

    foreach ($os_array as $regex => $value) { 
        if (preg_match($regex, $user_agent)) {
            $os_platform = $value;
            break;
        }
    }   
    return $os_platform;
}

function getBrowser() {
    global $user_agent;
    $browser = "Unknown Browser";

    $browser_array = array(
        '/Edg/i'        => 'Microsoft Edge',
        '/Brave/i'      => 'Brave Browser',
        '/Vivaldi/i'    => 'Vivaldi',
        '/chrome/i'     => 'Google Chrome',
        '/safari/i'     => 'Safari',
        '/firefox/i'    => 'Mozilla Firefox',
        '/msie/i'       => 'Internet Explorer',
        '/opera/i'      => 'Opera',
        '/netscape/i'   => 'Netscape',
        '/maxthon/i'    => 'Maxthon',
        '/konqueror/i'  => 'Konqueror',
        '/mobile/i'     => 'Handheld Browser',
        '/CriOS/i'      => 'Chrome for iOS',
        '/FxiOS/i'      => 'Firefox for iOS',
        '/SamsungBrowser/i' => 'Samsung Internet'
    );

    foreach ($browser_array as $regex => $value) { 
        if (preg_match($regex, $user_agent)) {
            $browser = $value;
            break;
        }
    }

    return $browser;
}

function classes(){
	global $conn, $term, $year, $response; $data = array();
	$sql = "SELECT DISTINCT student.class, CONCAT(course.course_title,' ', mark.level) AS course,  count(DISTINCT mark.adm) AS ttl_students FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN class ON class.description = student.class INNER JOIN course ON mark.course = course.course_code AND mark.level = course.course_level WHERE mark.session = '$term' AND mark.year = '$year' GROUP BY student.class ORDER BY course ASC, student.class DESC";
	if ($conn->numRows($sql)>=1) {
		$rows = $conn->readData_array($sql);
		foreach ($rows as $key => $row) {
			$data[] = array($row['class']);
		}$response = array("status"=>TRUE, "data"=>$data);
	}else{$response = array("status"=>FALSE, "message"=>"Unable to get classes for analysis");}
	return $response;
}

function institution_list(){
	global $main; $response = array(); $institutions = array(); $conn = $main;
	$sql = "SELECT * FROM institution ORDER BY inst_id ASC";
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			if($row['status']='1'){$status="Active";}else{$status="Not Active";}
			$institutions[] = array(
				"sn"=>$row['sn'],
				"code"=>$row['inst_id'],
				"name"=>$row['inst_name'],
				"type"=>$row['inst_type'],
				"email1"=>$row['email1'],
				"email2"=>$row['email2'],
				"tel1"=>$row['tel1'],
				"tel2"=>$row['tel2'],
				"address"=>$row['address'],
				"website"=>$row['website'],
				"hasbranches"=>$row['hasbranches'],
				"regdate"=>$row['regdate'],
				"status"=>$status
			);
		}
		$response = array("status"=>"success", "data"=>$institutions, "rows"=>$numrows);
	}
	else{
		$response = array("status"=>"error", "message"=>"no data");
	}
	return json_encode($response);
}

function license_status(){
	global $main;
	$connecteddb = $_SESSION['user']['database'];
	
	$sql = "SELECT code FROM license WHERE school = '$connecteddb' LIMIT 1";
	$code = $main->readData_array($sql)[0]['code'];

	$checklicense = $main->checkLicense($code);
	$resp_type = $main->checkLicense($code);

	if($resp_type['status'] == "success"){
		if($resp_type['type'] == "warning"){
			echo json_encode(array("status"=>"success", "message"=>$checklicense['message']));
		}
		if ($resp_type['type'] == "danger") {
			echo json_encode(array("status"=>"critical", "message"=>$checklicense['message']));
		}
	}else{
		if ($resp_type['type'] == "danger") {
			echo json_encode(array("status"=>"expired", "message"=>$checklicense['message']));
		}
	}
	
}

function update_curr_session(){
	global $conn, $term, $year, $sn;
	!empty($_REQUEST['year'])? $new_year = $_REQUEST['year'] : $new_year = NULL;
	!empty($_REQUEST['term'])? $new_term = $_REQUEST['term'] : $new_term = NULL;
	!empty($_REQUEST['opening_date'])? $start_date = $_REQUEST['opening_date'] : $start_date = NULL;
	!empty($_REQUEST['closing_date'])? $end_date = $_REQUEST['closing_date'] : $end_date = NULL;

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
}

function populate_classes(){
	global $conn, $response;
	if(isset($_POST['selected_course'])){
		$selected_course = $_REQUEST["selected_course"];
		$selected_stage = $_REQUEST["selected_stage"];
		
		$classes = array();
		
		$sql = "SELECT DISTINCT (student.class) AS class_name, class.curr_term FROM student INNER JOIN class ON class.description = student.class INNER JOIN course ON course.course_code = '$selected_course' INNER JOIN course_level ON course_level.description = student.level WHERE class.course = '$selected_course' AND course_level.stage = '$selected_stage' AND student.status = 'Active' ORDER BY class_name ASC";
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$class_options = $conn->readData_array($sql);
			foreach ($class_options as $row) {
			  $class_name = $row['class_name'];
			  $curr_term = $row['curr_term'];
			  $classes[] = array("class_name" => $class_name, "curr_term" => $curr_term);
			}
		}
		echo json_encode($classes);
		exit();
	}
}

function courselist_per_department(){
	global $conn, $response;
	if(!empty($_REQUEST['dept'])){
		$dept_id = $_REQUEST["dept"];
		$_SESSION['dept'] = $dept_id;
		
		$courses = array();

		$panel = $conn->cleanData($_SESSION['user']['roll']);
		if ($panel == "hod" || $panel == "admin" || $panel == "super") {
			$sql = "SELECT DISTINCT course.course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_title FROM course inner join course_level ON course.course_level = course_level.description WHERE course.department = '$dept_id' ORDER BY course.course_code ASC, course_title ASC";
		}else if ($panel == "teacher") {
			$sql = "SELECT DISTINCT course.course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_title FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND course.department = '$dept_id' ORDER BY course.course_code ASC, course_title ASC";
		}else if ($panel == "student") {
			$sql = "SELECT DISTINCT course.course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_title FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level LEFT JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE course.course_code = '".$_SESSION['student']['course_code']."' AND course.course_level = '".$_SESSION['student']['course_level']."' ORDER BY course.course_code ASC, course_title ASC";
		}else{
			$sql = null;
		}
		if ($sql != null) {
			$result = $conn->readData_array($sql);
			foreach ($result as $row) {
				$course_code = $row['course_code'];
				$course_name = $row['course_title'];
				$course_level = $row['course_level'];
				$stage = $row['stage'];

				$courses[] = array("course_code" => $course_code, "course_name" => $course_name, "course_level" => $course_level, "stage" => $stage);
			}
			return json_encode($courses);
		}
	}
}

function courses_for_mark_entry(){
	global $conn, $response;

	$courses = array();

	$panel = $conn->cleanData($_SESSION['user']['roll']);
	!empty($_REQUEST['dept_code'])? $dept_id = $conn->cleanData($_REQUEST['dept_code']) : $dept_id = null;

	if ($panel == "hod" || $panel == "admin" || $panel == "super") {
		$sql = "SELECT DISTINCT course.course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_title FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN student on student.course = course.course_code WHERE course.department = '$dept_id' ORDER BY course.course_code ASC, course_title ASC";
	}else if ($panel == "teacher") {
		$sql = "SELECT DISTINCT course.course_code, course_level, course_level.stage, CONCAT(course_title, ' ', course_level) AS course_title FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN student on student.course = course.course_code INNER JOIN unit ON unit.course = course.course_code AND unit.level = course.course_level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND course.department = '$dept_id' ORDER BY course.course_code ASC, course_title ASC";
	}else{
		$sql = null;
	}
	if ($sql != null) {
		if( $conn->numRows($sql) > 0){
			$get_courses = $conn->readData_array($sql);
			foreach ($get_courses as $data) {
				$code = $data['course_code'];
				$course_title = $data['course_title'];
				$stage = $data['stage'];

				$courses[] = array("course_code" => $code, "course_title" => $course_title, "stage" => $stage);
			}
			return json_encode($courses);
			exit();
		}else{ return "Problem retrieving courses"; }
	}
}

function populate_terms(){
	global $conn, $response;
	if(isset($_POST['course']) && isset($_POST['level'])){
		$course = $_REQUEST["course"];
		$level = $_REQUEST["level"];
			
		$data = array();
		
		$sql = "SELECT DISTINCT terms AS no FROM course inner join course_level ON course.course_level = course_level.description INNER JOIN department ON department.dept_code = course.department WHERE course.course_code = '$course' AND course_level.stage = '$level'";
		$result = $conn->readData_array($sql);
		foreach ($result as $row) {
		  $not = $row['no'];
		  $data[] = array("not" => $not);
		}
		echo json_encode($data);
		exit();
	}
}

function units_for_ass_paper_types(){
	global $conn, $response;
	!empty($_REQUEST['course'])?$course = $conn->cleanData($_REQUEST['course']):$course = NULL;
	!empty($_REQUEST['stage'])?$stage = $conn->cleanData($_REQUEST['stage']):$stage = NULL;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;

	$panel = $conn->cleanData($_SESSION['user']['roll']);

	if ($panel == "student" || $panel == "hod" || $panel == "admin" || $panel == "super") {
		$sql = "SELECT DISTINCT unit_code, unit_title FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level WHERE unit.course = '$course' AND course_level.stage = '$stage' AND '$term' BETWEEN unit.ass_from AND unit.ass_to ORDER BY unit_title";
	}else if ($panel == "teacher") {
		$sql = "SELECT DISTINCT unit_code, unit_title FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND unit.course = '$course' AND course_level.stage = '$stage' AND '$term' BETWEEN unit.ass_from AND unit.ass_to ORDER BY unit_title";
	}else{
		$sql = null;
	}
	if ($sql != null) {
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$unit_results = $conn->readData_array($sql);
			foreach ($unit_results as $row) {
				$unit_code = $row['unit_code'];
				$unit_title = $row['unit_title'];
				$theory_state = "";
				$prac_state = "";
				$sql = "SELECT theory, practical FROM unit_ass_paper_type WHERE course = '$course' AND level = '$stage' AND term = '$term' AND unit = '$unit_code' ";
				if($conn->numRows($sql)>=1){
					$theory_state = $conn->readData_array($sql)[0]['theory'];
					$prac_state = $conn->readData_array($sql)[0]['practical'];
				}
				$data[] = array("unit_code" => $unit_code, "unit_name" => $unit_title, "theory_state"=>$theory_state, "prac_state"=>$prac_state);
			}
			$response = array("status"=>"success", "numrows"=>$numrows, "data"=>$data);
		}else{$response = array("status"=>"error", "message"=>"Could not find units set to be assessed on term $term");}
	}
	return json_encode($response);
}

function units_for_mark_entry(){
	global $conn, $response;
	!empty($_REQUEST['course'])?$course = $conn->cleanData($_REQUEST['course']):$course = NULL;
	!empty($_REQUEST['stage'])?$stage = $conn->cleanData($_REQUEST['stage']):$stage = NULL;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;

	$panel = $conn->cleanData($_SESSION['user']['roll']);

	if ($panel == "hod" || $panel == "admin" || $panel == "super") {
		$sql = "SELECT DISTINCT unit_code, unit_title FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level WHERE unit.course = '$course' AND course_level.stage = '$stage' AND '$term' BETWEEN unit.ass_from AND unit.ass_to ORDER BY unit_title";
	}else if ($panel == "teacher") {
		$sql = "SELECT DISTINCT unit_code, unit_title FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level INNER JOIN trainer_unit ON trainer_unit.unit = unit.unit_code WHERE trainer_unit.trainer = '".$_SESSION['teacher']['trainer_id']."' AND unit.course = '$course' AND course_level.stage = '$stage' AND '$term' BETWEEN unit.ass_from AND unit.ass_to ORDER BY unit_title";
	}else{
		$sql = null;
	}
	if ($sql != null) {
		if ($conn->numRows($sql)>=1) {
			$unit = array();
			$unit_results = $conn->readData_array($sql);
			foreach ($unit_results as $row) {
				$unit_code = $row['unit_code'];
				$unit_title = $row['unit_title'];
				$unit[] = array("unit_code" => $unit_code, "unit_name" => $unit_title);
			}
			return json_encode($unit);
		}
	}
	
}


function units_for_trainer_assignment(){
	global $conn, $response;
	!empty($_REQUEST['course'])?$course = $conn->cleanData($_REQUEST['course']):$course = NULL;
	!empty($_REQUEST['stage'])?$stage = $conn->cleanData($_REQUEST['stage']):$stage = NULL;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;
	!empty($_REQUEST['class'])?$class = $conn->cleanData($_REQUEST['class']):$class = NULL;

	$unit = array();
	$sql="SELECT DISTINCT unit.unit_code, unit.unit_title, concat(trainer.first_name,' ', trainer.last_name) AS assigned_to FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level LEFT JOIN trainer_unit ON trainer_unit.unit = unit.unit_code LEFT JOIN trainer ON trainer_unit.trainer = trainer.trainer_id AND trainer_unit.class = '$class' WHERE unit.course = '$course' AND course_level.stage = '$stage' AND '$term' BETWEEN unit.ass_from AND unit.ass_to GROUP BY unit.unit_code ORDER BY unit_title";
	$numrows = $conn->numRows($sql);
	if ($numrows>0) {
		$unit_results = $conn->readData_array($sql);
		foreach ($unit_results as $row) {
			$unit_code = $conn->cleanData($row['unit_code']);
			$unit_title = $conn->cleanData($row['unit_title']);
			$assigned_to = $conn->cleanData($row['assigned_to']);
			$unit[] = array("unit_code" => $unit_code, "unit_name" => $unit_title, "assigned_to" => $assigned_to);
		}
	}
	return json_encode($unit);
}

function update_mark_entry_deadline(){
	global $conn, $term, $year, $sn, $opening_date, $closing_date;
	$start_date = $_POST['start_date'];
	$end_date = $_POST['end_date'];
	$update_terms = "UPDATE session SET opening_date = '$start_date', closing_date = '$end_date' WHERE sn = '$sn'";

	$term_name = $term;
	$curr_year = $year;
	$prev_start_date = $opening_date;
	$pre_end_date = $closing_date;

	$sql = "SELECT sn FROM mark_entry_date WHERE term = '$term_name' AND year = '$curr_year'";
	$comeds = $conn->numRows($sql);
	$check_if_exists = $conn->readData_array($sql);
	$sno = null;
	if ($comeds>0){
		$sno = $check_if_exists[0]['sn'];
		// update terms
		// $conn->executeUpdate($update_terms);

		// update mark entry dates
		$sql2 = $conn->executeUpdate("UPDATE mark_entry_date SET start_date = '$start_date', end_date = '$end_date', status = 'Open' WHERE sn = '$sno' ");
	}
	else{
		// update terms
		// $conn->executeUpdate($update_terms);

		// insert into mark entry dates
		$sql2 = $conn->executeInsert("INSERT INTO mark_entry_date (year, term, start_date, end_date, status) VALUES ('$curr_year', '$term_name', '$prev_start_date', '$pre_end_date', 'Open')");
		// update mark entry dates
		$sql3 = $conn->executeUpdate("UPDATE mark_entry_date SET status = 'Closed' WHERE sn != '$sno' ");
	}
	if(!$update_terms AND !$sql2){echo "Problem setting deadline"; exit();}
		else{echo "success"; exit();}
}


function classlist_for_unit_allocation(){
	global $conn, $response, $term, $year;
	if(!empty($_REQUEST['selected_course']) && !empty($_REQUEST['selected_level'])){
		$selected_course = $_REQUEST["selected_course"];
		$selected_level = $_REQUEST['selected_level'];
		$data = array();
		
		$sql = "SELECT CONCAT(course,'/',course_level.stage,'/',year,'/',intake) AS class_name, curr_term FROM class INNER JOIN course ON course.course_code = class.course INNER JOIN course_level ON course_level.stage = class.level INNER JOIN intake ON intake.abbrev = class.intake WHERE course.course_code = '$selected_course' AND course_level.stage = '$selected_level' GROUP BY class_name ORDER BY class_name DESC";
		$numrows = $conn->numRows($sql);
		if ($numrows> 0) {
			$class_options = $conn->readData_array($sql);
			foreach ($class_options as $row) {
			  $class_name = $row['class_name'];
			  $curr_term = $row['curr_term'];

			  $data[] = array("class_name" => $class_name,"curr_term" => $curr_term);
			}
		}	
		$response = array("status"=>"success", "data"=>$data);
	}else{$response = array("status"=>"error", "message"=>"Problem handling the request");}	
	return json_encode($response);
}

function trainerlist_per_department(){
	global $conn, $response;
	if(!empty($_REQUEST['dept'])){
		$dept = $_REQUEST['dept'];
		$trainers = array();
		$sql = "SELECT trainer_id, first_name, last_name FROM trainer INNER JOIN department ON department.dept_code = trainer.department WHERE department.dept_code = '$dept' ORDER BY trainer_id ASC";
		if($conn->numRows($sql)>=1){
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $trainer) {
				$trainer_id = $trainer['trainer_id'];
				$firstname =  $trainer['first_name']; 
				$lastname = $trainer['last_name'];
				$trainers[] = array("trainer_code" => $trainer_id, "trainer_name" => $firstname." ".$lastname);
			}
		}	
		return json_encode($trainers);
	}
}

function mark_entry_mode(){
	global $conn;
	if(!empty($_REQUEST['sn'])){
		$id = $_REQUEST['sn'];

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
}

// reports
function load_department_transcript(){
	global $conn, $response, $term, $year;
	if (!empty($_REQUEST['department'])) {
		$dept = $_REQUEST['department']; $adms = array();
		$sql = "SELECT DISTINCT(mark.adm) AS adm FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON department.dept_code = course.department WHERE student.status = 'Active' AND department.dept_code = '$dept' AND mark.session = '$term' AND mark.year = '$year' ORDER BY mark.course ASC, mark.level DESC, student.class DESC, mark.adm ASC ";
		$numrows = $conn->numRows($sql);
		if ($numrows<1) {
			$response = array("status"=>"error", "message"=>"Problem retrieving courses for the selected department");
		}
		else{
			$result = $conn->readData_array($sql); 
			for ($i=0; $i < $numrows; $i++) { 
				$adms[] = $result[$i]['adm'];
			}
			$_SESSION['admissions'] = $adms;
			$response = array("status"=>"success","filename"=>"transcript");
		}
	}else{$response = array("status"=>"error", "message"=>"Problem sending department code");}
	return json_encode($response);
}

function load_course_transcript(){
	global $conn, $response, $term, $year;
	if (!empty($_REQUEST['course']) && !empty($_REQUEST['level'])) {
		$course = $_REQUEST['course'];
		$level = $_REQUEST['level']; $adms = array();

		$sql = "SELECT DISTINCT(mark.adm) AS adm FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON department.dept_code = course.department WHERE student.status = 'Active' AND mark.course = '$course' AND mark.level = '$level' AND mark.session = '$term' AND mark.year = '$year' ORDER BY student.class DESC, mark.adm ASC ";
		$numrows = $conn->numRows($sql);
		if ($numrows<1) {
			$response = array("status"=>"error", "message"=>"Problem getting students for the selected course");
		}
		else{
			$result = $conn->readData_array($sql); 
			for ($i=0; $i < $numrows; $i++) { 
				$adms[] = $result[$i]['adm'];
			}
			$_SESSION['admissions'] = $adms;
			$response = array("status"=>"success","filename"=>"transcript");
		}
	}else{$response = array("status"=>"error", "message"=>"Problem sending course code");}
	return json_encode($response);
}

function load_class_transcript(){
	global $conn, $response, $term, $year;
	if (!empty($_REQUEST['class_name'])) {
		$class = $_REQUEST['class_name']; $adms = array();

		$sql = "SELECT distinct(mark.adm) as adm from mark INNER JOIN student ON student.adm = mark.adm INNER JOIN class ON class.description = student.class where student.status = 'Active' AND student.class = '$class' AND session = '$term' AND mark.year = '$year' ORDER BY mark.adm ASC ";
		$numrows = $conn->numRows($sql);
		if ($numrows<1) {
			$response = array("status"=>"error", "message"=>"Problem getting students for the selected class");
		}
		else{
			$result = $conn->readData_array($sql); 
			for ($i=0; $i < $numrows; $i++) { 
				$adms[] = $result[$i]['adm'];
			}
			$_SESSION['admissions'] = $adms;
			$response = array("status"=>"success","filename"=>"transcript");
		}
	}else{$response = array("status"=>"error", "message"=>"Problem sending the class name");}
	return json_encode($response);
}

function load_student_transcript(){
	global $response; $adms = array();
	if (!empty($_REQUEST['adm_no'])) {
		$adms[] = $_REQUEST['adm_no'];
		$_SESSION['admissions'] = $adms;
		$response = array("status"=>"success","filename"=>"transcript");
	}else{$response = array("status"=>"error", "message"=>"Problem sending admission number");}
	return json_encode($response);
}

function backup_database(){
    if (!empty($_SESSION['user']['database'])) {
    	$db = $_SESSION['user']['database'];
    	return json_encode( array("status"=>"success", "dbname"=>$db) );
    }else{
    	return json_encode( array("status"=>"error", "message"=>"Unable to perform database backup") );
    }
}

function retrieveFeeArrearsList(){
	global $conn, $term, $year; $response = array(); $data = array();
	!empty($_REQUEST['Option'])?$Option = $conn->cleanData($_REQUEST['Option']):$Option = NULL;
	!empty($_REQUEST['vhoption'])?$vhoption = $conn->cleanData($_REQUEST['vhoption']):$vhoption = NULL;
	!empty($_REQUEST['txtclass'])?$txtclass = $conn->cleanData($_REQUEST['txtclass']):$txtclass = NULL;
	!empty($_REQUEST['txtcourse'])?$txtcourse = $conn->cleanData($_REQUEST['txtcourse']):$txtcourse = NULL;
	!empty($_REQUEST['level'])?$level = $conn->cleanData($_REQUEST['level']):$level = NULL;
	!empty($_REQUEST['greater'])?$greater = $conn->cleanData($_REQUEST['greater']):$greater = NULL;
	!empty($_REQUEST['optadm'])?$optadm = $conn->cleanData($_REQUEST['optadm']):$optadm = NULL;

	if($Option == 'class'){
		$sql = "SELECT student.adm, student.name, student.class, votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' AND votehead.vh_id = '$vhoption' AND student.class = '$txtclass' GROUP BY student.adm, votehead.vh_name ORDER BY student.course ASC, student.level ASC, payment.adm ASC";
	}
	else if($Option == 'course'){
		$sql = "SELECT student.adm, student.name, student.class, votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' AND votehead.vh_id = '$vhoption' AND course.course_code = '$txtcourse' AND course.course_level = '$level' GROUP BY student.adm, votehead.vh_name ORDER BY student.course ASC, student.level ASC, payment.adm ASC";
	}
	else if($Option == 'student'){
		$sql = "SELECT student.adm, student.name, student.class, votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' AND votehead.vh_id = '$vhoption' AND student.adm = '$optadm' GROUP BY student.adm, votehead.vh_name ORDER BY student.course ASC, student.level ASC, payment.adm ASC";
	}

	else{
		$sql = "SELECT student.adm, student.name, student.class, votehead.vh_name, votehead_fee.fee AS total_fee, SUM(payment.amt_paid) AS amt_paid, votehead_fee.fee-SUM(payment.amt_paid) AS fee_bal FROM payment INNER JOIN session ON payment.term = session.term_name AND payment.year = session.year INNER JOIN votehead ON votehead.vh_id = payment.votehead_id INNER JOIN votehead_fee ON votehead_fee.vh_id = payment.votehead_id INNER JOIN student ON student.adm = payment.adm INNER JOIN course ON course.course_code = student.course AND course.course_level = student.level WHERE payment.term = '$term' AND payment.year = '$year' AND votehead_fee.term = '$term' AND votehead_fee.year = '$year' AND votehead.vh_id = '$vhoption' GROUP BY student.adm, votehead.vh_name ORDER BY student.course ASC, student.level ASC, payment.adm ASC";
	}
	$numrows = $conn->numRows($sql);
	if ($numrows > 0) {
		$rows = $conn->readData_array($sql);
		foreach($rows AS $row){
			$prevbal = 0;
			$ttlbal = $row['fee_bal']+$prevbal;
			if($ttlbal >= $greater){
				$data[] = array(
					"adm"=>$row['adm'],
					"name"=>$row['name'],
					"class"=>$row['class'],
					"votehead"=>$row['vh_name'],
					"ttlfee"=>number_format($row['total_fee'], 2),
					"amtpaid"=>number_format($row['amt_paid'], 2),
					"currbal"=>number_format($row['fee_bal'], 2)
				);
			}else{$response = array("status"=>"error", "message"=>"no data");}			
		}
		$response = array("status"=>"success", "data"=>$data, "rows"=>$numrows);
	}
	else{
		$response = array("status"=>"error", "message"=>"no data");
	}
	return json_encode($response);
}

function load_sessionwise_analysis_report(){ return json_encode( array("status"=>"success","filename"=>"sessionwise_analysis_report") ); }
function load_departmental_analysis_report(){ return json_encode( array("status"=>"success","filename"=>"departmental_analysis_report") ); } 
function load_coursewise_analysis_report(){ return json_encode( array("status"=>"success","filename"=>"coursewise_analysis_report") ); }
function load_classwise_analysis_report(){ return json_encode( array("status"=>"success","filename"=>"classwise_analysis_report") ); }
function load_courseunitwise_analysis_report(){ return json_encode( array("status"=>"success","filename"=>"courseunitwise_analysis_report") ); }
function load_marklist(){ global $response; if (classes()['status'] == TRUE) { $_SESSION['classes'] = classes()['data']; $response = array("status"=>"success","filename"=>"marklist"); }else{$response = array("status"=>"error", "message"=>classes()['message']);} return json_encode($response); }
function load_marksheet(){ global $response; if (classes()['status'] == TRUE) { $_SESSION['classes'] = classes()['data']; $response = array("status"=>"success","filename"=>"marksheet"); }else{$response = array("status"=>"error", "message"=>classes()['message']);} return json_encode($response); }
function load_studentlist(){ return json_encode( array("status"=>"success","filename"=>"studentlist") ); }
function load_trainerlist(){ return json_encode( array("status"=>"success","filename"=>"trainerlist") ); }
function load_passlist(){ return json_encode( array("status"=>"success","filename"=>"passlist") ); }
function load_refferlist(){ return json_encode( array("status"=>"success","filename"=>"refferlist") ); }

function logout(){
	global $response;
    if( session_destroy() ){ $response = array("status"=>"success", "alertType"=>"success", "icon"=>"info", "title"=>"Success","message"=>"You successfully logged out"); $_SESSION['response'] = $response; }
    else{ $response = array("status"=>"error", "message"=>"There was a problem logging you out!"); }
    return json_encode($response);
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
	if(isset($_POST['request'])) {
		if($_POST['request'] == "institution_list"){ echo institution_list(); }
		if($_POST['request'] == "license_status"){ license_status(); }
		if($_POST['request'] == "populate_classes"){ populate_classes(); }
		if($_POST['request'] == "update_curr_session"){ update_curr_session(); }
		if($_POST['request'] == "courselist_per_department"){ echo courselist_per_department(); }
		if($_POST['request'] == "courses_for_mark_entry"){ echo courses_for_mark_entry(); }
		if($_POST['request'] == "classlist_for_unit_allocation"){ echo classlist_for_unit_allocation(); }
		if($_POST['request'] == "trainerlist_per_department"){ echo trainerlist_per_department(); }
		if($_POST['request'] == "populate_terms"){ populate_terms(); }
		if($_POST['request'] == "units_for_ass_paper_types"){ echo units_for_ass_paper_types(); }
		if($_POST['request'] == "units_for_mark_entry"){ echo units_for_mark_entry(); }
		if($_POST['request'] == "units_for_trainer_assignment"){ echo units_for_trainer_assignment(); }
		if($_POST['request'] == "update_mark_entry_deadline"){ update_mark_entry_deadline(); }
		if($_POST['request'] == "mark_entry_mode"){ echo mark_entry_mode(); }
		if($_POST['request'] == "logout"){ echo logout(); }
		if($_POST['request'] == "backup_database"){ echo backup_database(); }

		// Finance module
		if($_POST['request'] == "retrieveFeeArrearsList"){ echo retrieveFeeArrearsList(); }

		// Reports
		if($_POST['request'] == "department_transcript"){ echo load_department_transcript(); }
		if($_POST['request'] == "course_transcript"){ echo load_course_transcript(); }
		if($_POST['request'] == "class_transcript"){ echo load_class_transcript(); }
		if($_POST['request'] == "student_transcript"){ echo load_student_transcript(); }
		if($_POST['request'] == "sessionwise_analysis_report"){ echo load_sessionwise_analysis_report(); }
		if($_POST['request'] == "departmental_analysis_report"){ echo load_departmental_analysis_report(); }
		if($_POST['request'] == "coursewise_analysis_report"){ echo load_coursewise_analysis_report(); }
		if($_POST['request'] == "classwise_analysis_report"){ echo load_classwise_analysis_report(); }
		if($_POST['request'] == "courseunitwise_analysis_report"){ echo load_courseunitwise_analysis_report(); }
		if($_POST['request'] == "marklist"){ echo load_marklist(); }
		if($_POST['request'] == "marksheet"){ echo load_marksheet(); }
		if($_POST['request'] == "passlist"){ echo load_passlist(); }
		if($_POST['request'] == "refferlist"){ echo load_refferlist(); }
		if($_POST['request'] == "studentlist"){ echo load_studentlist(); }
		if($_POST['request'] == "trainerlist"){ echo load_trainerlist(); }
 	}
 	else{ unable_to_handle(); }
 	exit();
}

// Reports
if($_SERVER['REQUEST_METHOD'] == "GET"){
	$session = array("term"=>$term, "year"=>$year, "opening_date"=>$opening_date, "closing_date"=>$closing_date, "term_no"=>$term_no);
	switch ($_REQUEST['request']) {
		case 'transcript': generate_transcript($session); break;
		case 'marklist': generate_marklist($session); break;
		case 'marksheet': generate_marksheet($session); break;
		case 'list_of_shame': generate_list_of_shame($session); break;
		case 'sessionwise_analysis_report': generate_sessionwise_analysis_report($session); break;		
		case 'departmental_analysis_report': generate_departmental_analysis_report($session); break;		
		case 'coursewise_analysis_report': generate_coursewise_analysis_report($session); break;		
		case 'classwise_analysis_report': generate_classwise_analysis_report($session); break;		
		case 'courseunitwise_analysis_report': generate_courseunitwise_analysis_report($session); break;		
		case 'passlist': generate_passlist($session); break;		
		case 'refferlist': generate_refferlist($session); break;
		case 'class_attendance': generate_class_attendance(); break;
		case 'exam_attendance': generate_exam_attendance(); break;	
		case 'courselist': generate_courselist(); break;		
		case 'courseunitlist': generate_courseunitlist(); break;		
		case 'studentlist': generate_studentlist(); break;		
		case 'trainerlist': generate_trainerlist(); break;			
		default: unknown_request(); break;
	} exit();
}
?>