<?php
session_start();
require "session.php";
$response = array();

function no_request(){
	echo json_encode(array("status"=>"error", "message"=>"No request sent to server!"));
}

function unknown_request(){
	echo json_encode(array("status"=>"error", "message"=>"Unknown request sent to server!"));
}

function unable_to_handle(){
	echo json_encode(array("status"=>"error", "message"=>"Unable to handle request"));
}

function save_institution($conn){
	global $response, $main; $conn = $main;
	!empty($_REQUEST['txtcode'])?$code = $conn->cleanData($_REQUEST['txtcode']):$code = NULL;
	!empty($_REQUEST['txtname'])?$txtname = $conn->cleanData($_REQUEST['txtname']):$txtname = NULL;
	!empty($_REQUEST['txtabbrev'])?$txtabbrev = $conn->cleanData($_REQUEST['txtabbrev']):$txtabbrev = NULL;
	!empty($_REQUEST['txttype'])?$txttype = $conn->cleanData($_REQUEST['txttype']):$txttype = NULL;
	!empty($_REQUEST['txtemail1'])?$txtemail1 = $conn->cleanData($_REQUEST['txtemail1']):$txtemail1 = NULL;
	!empty($_REQUEST['txtemail2'])?$txtemail2 = $conn->cleanData($_REQUEST['txtemail2']):$txtemail2 = NULL;
	!empty($_REQUEST['txttel1'])?$txttel1 = $conn->cleanData($_REQUEST['txttel1']):$txttel1 = NULL;
	!empty($_REQUEST['txttel2'])?$txttel2 = $conn->cleanData($_REQUEST['txttel2']):$txttel2 = NULL;
	!empty($_REQUEST['txtaddress'])?$txtaddress = $conn->cleanData($_REQUEST['txtaddress']):$txtaddress = NULL;
	!empty($_REQUEST['txtwebsite'])?$txtwebsite = $conn->cleanData($_REQUEST['txtwebsite']):$txtwebsite = NULL;
	!empty($_REQUEST['txthasbranch'])?$txthasbranch = $conn->cleanData($_REQUEST['txthasbranch']):$txthasbranch = NULL;
	!empty($_REQUEST['txtregdate'])?$txtregdate = $conn->cleanData($_REQUEST['txtregdate']):$txtregdate = NULL;

	$sql = "SELECT inst_id FROM institution WHERE inst_id = '$code'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO institution (inst_id, inst_name, inst_abbrev, inst_type, email1, email2, tel1, tel2, address, website, hasbranches, regdate, status) VALUES ('$code','$txtname','$txtabbrev','$txttype','$txtemail1','$txtemail2','$txttel1','$txttel2','$txtaddress','$txtwebsite','$txthasbranch','$txtregdate','1')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Registration successful");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not register institution");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Institution code entered is already registered for another institution");
	}
	echo json_encode($response);
}

function save_session($conn){
	global $response;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;
	!empty($_REQUEST['year'])?$year = $conn->cleanData($_REQUEST['year']):$year = NULL;
	!empty($_REQUEST['opening'])?$opening = $conn->cleanData($_REQUEST['opening']):$opening = NULL;
	!empty($_REQUEST['closing'])?$closing = $conn->cleanData($_REQUEST['closing']):$closing = NULL;

	$sql = "SELECT sn FROM session WHERE term_name = '$term' AND year = '$year'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO session (term_name, year, opening_date, closing_date, term_no, status) VALUES ('$term','$year','$opening','$closing','0','1')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Session created successfully");
		}
		else{
			$response = array("status"=>"error", "message"=>"Server error");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Session already exists");
	}
	echo json_encode($response);
}

function save_department($conn){
	global $response;
	!empty($_REQUEST['deptcode'])?$deptcode = $conn->cleanData($_REQUEST['deptcode']):$deptcode = NULL;
	!empty($_REQUEST['deptname'])?$deptname = $conn->cleanData($_REQUEST['deptname']):$deptname = NULL;
	!empty($_REQUEST['deptabbrev'])?$abbrev = $conn->cleanData($_REQUEST['deptabbrev']):$abbrev = NULL;

	$sql = "SELECT dept_name FROM department WHERE dept_code = '$deptcode' OR dept_name = '$deptname'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO department (dept_code, dept_name, abbreviation) VALUES ('$deptcode','$deptname','$abbrev')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Added successfully");
		}
		else{
			$response = array("status"=>"error", "message"=>"Server error");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Department is already registered");
	}
	echo json_encode($response);
}

function setDeptHOD($conn){
	global $response;
	!empty($_REQUEST['department'])?$department = $conn->cleanData($_REQUEST['department']):$department = NULL;
	!empty($_REQUEST['hod_name'])?$hod_name = $conn->cleanData($_REQUEST['hod_name']):$hod_name = NULL;
	!empty($_REQUEST['hod_roll'])?$hod_roll = $conn->cleanData($_REQUEST['hod_roll']):$hod_roll = NULL;

	$sql = "SELECT department FROM department_hod WHERE department = '$department' AND hod_roll = '$hod_roll'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO department_hod (department, hod_name, hod_roll) VALUES ('$department','$hod_name','$hod_roll')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"H.O.D successfully set");
		}
		else{
			$response = array("status"=>"error", "message"=>"Server error");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Department HOD already assigned");
	}
	echo json_encode($response);
}

function save_course($conn){
	global $response;
	!empty($_REQUEST['c_dept'])?$c_dept = $conn->cleanData($_REQUEST['c_dept']):$c_dept = NULL;
	!empty($_REQUEST['c_code'])?$c_code = $conn->cleanData($_REQUEST['c_code']):$c_code = NULL;
	!empty($_REQUEST['c_type'])?$c_type = $conn->cleanData($_REQUEST['c_type']):$c_type = NULL;
	!empty($_REQUEST['c_level'])?$c_level = $conn->cleanData($_REQUEST['c_level']):$c_level = NULL;
	!empty($_REQUEST['exambody'])?$exambody = $conn->cleanData($_REQUEST['exambody']):$exambody = NULL;
	!empty($_REQUEST['c_title'])?$c_title = $conn->cleanData($_REQUEST['c_title']):$c_title = NULL;
	!empty($_REQUEST['c_abbrev'])?$c_abbrev = $conn->cleanData($_REQUEST['c_abbrev']):$c_abbrev = NULL;
	!empty($_REQUEST['no_terms'])?$no_terms = $conn->cleanData($_REQUEST['no_terms']):$no_terms = NULL;
	
	$sql = "SELECT course_code, course_level FROM course WHERE course_code = '$c_code' AND course_level = '$c_level' ";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO course (department, course_code, course_type, course_level, examined_by, course_title, abbrev, terms, status) VALUES ('$c_dept','$c_code','$c_type','$c_level','$exambody','$c_title','$c_abbrev','$no_terms','1')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Successfully added");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not add course");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"A course with code $code already exists");
	}
	echo json_encode($response);
}

function save_unit($conn){
	global $response;
	!empty($_REQUEST['u_ccode'])?$course = $conn->cleanData($_REQUEST['u_ccode']):$course = NULL;
	!empty($_REQUEST['u_clevel'])?$level = $conn->cleanData($_REQUEST['u_clevel']):$level = NULL;
	!empty($_REQUEST['unitcode'])?$unitcode = $conn->cleanData($_REQUEST['unitcode']):$unitcode = NULL;
	!empty($_REQUEST['unitname'])?$unitname = $conn->cleanData($_REQUEST['unitname']):$unitname = NULL;
	!empty($_REQUEST['category'])?$category = $conn->cleanData($_REQUEST['category']):$category = NULL;
	!empty($_REQUEST['duration'])?$duration = $conn->cleanData($_REQUEST['duration']):$duration = NULL;
	!empty($_REQUEST['factors'])?$factors = $conn->cleanData($_REQUEST['factors']):$factors = NULL;
	!empty($_REQUEST['unit_assessed_from'])?$ass_from = $conn->cleanData($_REQUEST['unit_assessed_from']):$ass_from = NULL;
	!empty($_REQUEST['unit_assessed_to'])?$ass_to = $conn->cleanData($_REQUEST['unit_assessed_to']):$ass_to = NULL;
	
	$sql = "SELECT unit_code, unit_title FROM unit WHERE unit_code = '$unitcode' AND course = '$course' AND level = '$level' ";
	if($conn->numRows($sql)<1 && $ass_to <= $ass_from){
		$sql = "INSERT INTO unit (course, level, unit_code, unit_title, category, duration, crd_factors, ass_from, ass_to) VALUES ('$course','$level','$unitcode','$unitname','$category','$duration','$factors', '$ass_from', '$ass_to')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Unit added successful");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not add unit");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Unit already exists");
	}
	echo json_encode($response);
}

function set_unit_assessment_type($conn){
	global $response;
	!empty($_REQUEST['course'])?$course = $conn->cleanData($_REQUEST['course']):$course = NULL;
	!empty($_REQUEST['level'])?$level = $conn->cleanData($_REQUEST['level']):$level = NULL;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;
	!empty($_REQUEST['unit'])?$unit = $conn->cleanData($_REQUEST['unit']):$unit = NULL;
	!empty($_REQUEST['paper_type'])?$paper_type = $conn->cleanData($_REQUEST['paper_type']):$paper_type = NULL;
	!empty($_REQUEST['status'])?$status = $conn->cleanData($_REQUEST['status']):$status = 0;
	
	$sql = "SELECT sn FROM unit_ass_paper_type WHERE course = '$course' AND level = '$level' AND term = '$term' AND unit = '$unit' ";
	if($conn->numRows($sql)<1){
		if($paper_type == "theory"){
			$sql = "INSERT INTO unit_ass_paper_type (course, level, term, unit, theory) VALUES ('$course','$level','$term','$unit','$status')";
			$insertId = $conn->executeInsert($sql);
			if($insertId !== ""){$response = array("status"=>"success", "message"=>"Set successfully");}
			else{$response = array("status"=>"error", "message"=>"Could not set");}
		}
		if($paper_type == "practical"){
			$sql = "INSERT INTO unit_ass_paper_type (course, level, term, unit, practical) VALUES ('$course','$level','$term','$unit','$status')";
			$insertId = $conn->executeInsert($sql);
			if($insertId !== ""){$response = array("status"=>"success", "message"=>"Set successfully");}
			else{$response = array("status"=>"error", "message"=>"Could not set");}
		}	
	}
	else{
		if($paper_type == "theory"){
			$sql = "UPDATE unit_ass_paper_type SET theory = '$status' WHERE course = '$course' AND level = '$level' AND term = '$term' AND unit = '$unit' ";
			$result = $conn->executeUpdate($sql);
			if($result == TRUE){$response = array("status"=>"success", "message"=>"Updated successfully");}
			else{$response = array("status"=>"error", "message"=>"Could not update");}
		}
		if($paper_type == "practical"){
			$sql = "UPDATE unit_ass_paper_type SET practical = '$status' WHERE course = '$course' AND level = '$level' AND term = '$term' AND unit = '$unit' ";
			$result = $conn->executeUpdate($sql);
			if($result == TRUE){$response = array("status"=>"success", "message"=>"Updated successfully");}
			else{$response = array("status"=>"error", "message"=>"Could not update");}
		}
	}
	echo json_encode($response);
}

function save_trainer($conn){
	global $response;
	!empty($_REQUEST['tr_dept'])?$tr_dept = $conn->cleanData($_REQUEST['tr_dept']):$tr_dept = NULL;
	!empty($_REQUEST['tr_fname'])?$tr_fname = $conn->cleanData($_REQUEST['tr_fname']):$tr_fname = NULL;
	!empty($_REQUEST['tr_lname'])?$tr_lname = $conn->cleanData($_REQUEST['tr_lname']):$tr_lname = NULL;
	!empty($_REQUEST['tr_gender'])?$tr_gender = $conn->cleanData($_REQUEST['tr_gender']):$tr_gender = NULL;
	!empty($_REQUEST['tr_email'])?$tr_email = $conn->cleanData($_REQUEST['tr_email']):$tr_email = NULL;
	!empty($_REQUEST['tr_contact'])?$tr_contact = $conn->cleanData($_REQUEST['tr_contact']):$tr_contact = NULL;
	!empty($_REQUEST['tr_emplterms'])?$tr_emplterms = $conn->cleanData($_REQUEST['tr_emplterms']):$tr_emplterms = NULL;
	$tr_code = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 3);

	$sql = "SELECT trainer_id, first_name FROM trainer WHERE email = '$tr_email' || phone_no = '$tr_contact' || trainer_id = '$tr_code' ";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO trainer (department, trainer_id, first_name, last_name, gender, email, phone_no, empl_terms) VALUES ('$tr_dept','$tr_code','$tr_fname','$tr_lname','$tr_gender','$tr_email','$tr_contact','$tr_emplterms')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Successfully registered $tr_fname");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not register $tr_fname");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Trainer already exists");
	}
	echo json_encode($response);
}

function save_student($conn){
	global $response;
	!empty($_REQUEST['std_course'])?$std_course = $conn->cleanData($_REQUEST['std_course']):$std_course = NULL;
	!empty($_REQUEST['std_level'])?$std_level = $conn->cleanData($_REQUEST['std_level']):$std_level = NULL;
	!empty($_REQUEST['std_intake'])?$std_intake = $conn->cleanData($_REQUEST['std_intake']):$std_intake = NULL;
	!empty($_REQUEST['std_adm'])?$std_adm = $conn->cleanData($_REQUEST['std_adm']):$std_adm = NULL;
	!empty($_REQUEST['std_name'])?$std_name = $conn->cleanData($_REQUEST['std_name']):$std_name = NULL;
	!empty($_REQUEST['std_gender'])?$std_gender = $conn->cleanData($_REQUEST['std_gender']):$std_gender = NULL;
	!empty($_REQUEST['std_dob'])?$std_dob = $conn->cleanData($_REQUEST['std_dob']):$std_dob = NULL;
	!empty($_REQUEST['std_doa'])?$std_doa = $conn->cleanData($_REQUEST['std_doa']):$std_doa = NULL;
	!empty($_REQUEST['std_email'])?$std_email = $conn->cleanData($_REQUEST['std_email']):$std_email = NULL;
	!empty($_REQUEST['std_idno'])?$std_idno = $conn->cleanData($_REQUEST['std_idno']):$std_idno = NULL;
	!empty($_REQUEST['std_contact'])?$std_contact = $conn->cleanData($_REQUEST['std_contact']):$std_contact = NULL;
	$added_by = $_SESSION['user']['userid'];

	$sql = "SELECT adm FROM student WHERE adm = '$std_adm' ";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO student (adm, name, gender, dob, doa, email, id_no, phone_no, course, level, intake, class, added_by) VALUES ('$std_adm','$std_name','$std_gender','$std_dob','$std_doa','$std_email','$std_idno','$std_contact','$std_course','$std_level','$std_intake','','$added_by')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"$std_name successfully registered");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not register $std_name");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"A student with admission $std_adm already exists");
	}
	echo json_encode($response);
}

function save_class($conn){
	global $response;
	!empty($_REQUEST['cl_course'])?$course = $conn->cleanData($_REQUEST['cl_course']):$course = NULL;
	!empty($_REQUEST['cl_level'])?$level = $conn->cleanData($_REQUEST['cl_level']):$level = NULL;
	!empty($_REQUEST['cl_year'])?$year = $conn->cleanData($_REQUEST['cl_year']):$year = NULL;
	!empty($_REQUEST['cl_intake'])?$intake = $conn->cleanData($_REQUEST['cl_intake']):$intake = NULL;
	$classformed = $course."/".$level."/".$year."/".$intake;

	$sql = "SELECT description FROM class WHERE course = '$course' AND level = '$level' AND year = '$year' AND intake = '$intake'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO class (course, level, year, intake, description) VALUES ('$course','$level','$year','$intake','$classformed')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Class created successfully");
		}
		else{
			$response = array("status"=>"error", "message"=>"Server error");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"$classformed already created");
	}
	echo json_encode($response);
}

function save_designation($conn){
	global $response, $session_id;
	!empty($_REQUEST['rptdesignation'])?$rptdesignation = $conn->cleanData($_REQUEST['rptdesignation']):$rptdesignation = NULL;
	$id = substr(str_shuffle('0123456789'), 0, 3);

	$sql = "SELECT DISTINCT code FROM designation WHERE description = '$rptdesignation'";
	if($conn->numRows($sql) < 1){
		$sql = "INSERT INTO designation (code, description) VALUES ('$id','$rptdesignation')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Successfully added");
		}
		else{
			$response = array("status"=>"error", "message"=>"Problem adding designation");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"$rptdesignation already exists");
	}
	echo json_encode($response);
}

function save_signatory($conn){
	global $response, $session_id;
	!empty($_REQUEST['sigdesignation'])?$sigdesignation = $conn->cleanData($_REQUEST['sigdesignation']):$sigdesignation = NULL;
	!empty($_REQUEST['sigtitle'])?$sigtitle = $conn->cleanData($_REQUEST['sigtitle']):$sigtitle = NULL;

	$sql = "INSERT INTO signatory (designation, sname, rankpos) VALUES ('$sigdesignation','$sigtitle','0')";
	$insertId = $conn->executeInsert($sql);
	if($insertId !== ""){ $response = array("status"=>"success", "message"=>"Registration successful"); }
	else{ $response = array("status"=>"error", "message"=>"Could not register signatory"); }
	echo json_encode($response);
}

function set_signatory($conn){
	global $response, $session_id;
	!empty($_REQUEST['report'])?$report = $conn->cleanData($_REQUEST['report']):$report = NULL;
	!empty($_REQUEST['signatories'])?$signatories = $_REQUEST['signatories']:$signatories = NULL;
	!empty($_REQUEST['designations'])?$designations = $_REQUEST['designations']:$designations = NULL;
	
	if($report !== null && $signatories !== null && $designations !== null){
		// Delete current set signatories for the selected report
		$sql = $conn->executeDelete("DELETE FROM rpt_signatory WHERE report = '$report'");

		// Initialize count, total failures and success queries
		$cnt = 0; $fails=0; $success=0;

		// Set signatories for every designation posted
		foreach ($designations as $designation) {
			$signatory = $signatories[$cnt];
			$sql = "INSERT INTO rpt_signatory (report, designation, sname) VALUES ('$report','$designation','$signatory')";
			$insertId = $conn->executeInsert($sql);
			if($insertId !== ""){
				$success++;
			}
			else{$fails++;}
			$cnt++;
		}
		if($success>0){$response = array("status"=>"success", "message"=>"Report signatories set successfully");}
		else{$response = array("status"=>"error", "message"=>"Could not set signatory(s)");}
	}
	else{
		$response = array("status"=>"error", "message"=>"No report or signatories selected");
	}
	echo json_encode($response);
}

function toggle_save_mark($conn){
	global $response;
	!empty($_REQUEST['sn'])?$sn = $conn->cleanData($_REQUEST['sn']):$sn = NULL;
	!empty($_REQUEST['course'])?$course = $conn->cleanData($_REQUEST['course']):$course = NULL;
	!empty($_REQUEST['level'])?$level = $conn->cleanData($_REQUEST['level']):$level = NULL;
	!empty($_REQUEST['unit'])?$unit = $conn->cleanData($_REQUEST['unit']):$unit = NULL;
	!empty($_REQUEST['term'])?$term = $conn->cleanData($_REQUEST['term']):$term = NULL;
	!empty($_REQUEST['exam'])?$exam = $conn->cleanData($_REQUEST['exam']):$exam = NULL;
	!empty($_REQUEST['session'])?$session = $conn->cleanData($_REQUEST['session']):$session = NULL;
	!empty($_REQUEST['year'])?$year = $conn->cleanData($_REQUEST['year']):$year = NULL;
	!empty($_REQUEST['adm'])?$adm = $conn->cleanData($_REQUEST['adm']):$adm = NULL;
	!empty($_REQUEST['paperType'])?$paper_type = $conn->cleanData($_REQUEST['paperType']):$paper_type = NULL;
	!empty($_REQUEST['theory'])?$theory = $conn->cleanData($_REQUEST['theory']):$theory = NULL;
	!empty($_REQUEST['practical'])?$practical = $conn->cleanData($_REQUEST['practical']):$practical = NULL;
	!empty($_REQUEST['mark'])?$mark = $conn->cleanData($_REQUEST['mark']):$mark = NULL;
	
	$check = "SELECT sn, theory, practical, mark FROM mark WHERE adm = '$adm' AND course = '$course' AND level = '$level' AND unit = '$unit' AND term = '$term' AND exam = '$exam' AND session = '$session' AND year = '$year' ";
	$numrows = $conn->numRows($check);
	if ($numrows<1) {
		if($paper_type == "theory"){
			$sql = "INSERT INTO mark (adm, course, level, unit, term, exam, session, year, theory, mark) VALUES ('$adm','$course','$level','$unit','$term','$exam','$session','$year','$theory','$mark')";
			$insertId = $conn->executeInsert($sql);
			if($insertId !== ""){$response = array("status"=>TRUE);}
			else{$response = array("status"=>"error", "message"=>"Could not save");}
		}
		if($paper_type == "practical"){
			$sql = "INSERT INTO mark (adm, course, level, unit, term, exam, session, year, practical, mark) VALUES ('$adm','$course','$level','$unit','$term','$exam','$session','$year','$practical','$mark')";
			$insertId = $conn->executeInsert($sql);
			if($insertId !== ""){$response = array("status"=>TRUE);}
			else{$response = array("status"=>"error", "message"=>"Could not save");}
		}	
	}
	else{
		$sn = $conn->readData_array($check)[0]['sn'];
		if($paper_type == "theory"){
			$sql = "UPDATE mark SET theory = '$theory', mark = '$mark' WHERE sn = '$sn' ";
			$result = $conn->executeUpdate($sql);
			if($result == TRUE){$response = array("status"=>TRUE);}
			else{$response = array("status"=>"error", "message"=>"Could not update");}
		}
		if($paper_type == "practical"){
			$sql = "UPDATE mark SET practical = '$practical', mark = '$mark' WHERE sn = '$sn' ";
			$result = $conn->executeUpdate($sql);
			if($result == TRUE){$response = array("status"=>TRUE);}
			else{$response = array("status"=>"error", "message"=>"Could not update");}
		}
	}
	echo json_encode($response);
}

function toggle_set_exam($conn){
	global $response;
	!empty($_REQUEST['column'])?$column = $conn->cleanData($_REQUEST['column']):$column = NULL;
	!empty($_REQUEST['value'])?$value = $conn->cleanData($_REQUEST['value']):$value = NULL;
	!empty($_REQUEST['sn'])?$sn = $conn->cleanData($_REQUEST['sn']):$sn = NULL;

	$sql = "UPDATE exam SET ".$column." = $value WHERE sn = '".$sn."' ";
	$result = $conn->executeUpdate($sql);
	if($result == TRUE){$response = array("status"=>"success", "message"=>"Updated successfully");}
	else{$response = array("status"=>"error", "message"=>"Could not update");}

	echo json_encode($response);
}

function saveExam($conn){
	global $response, $term, $year;
	!empty($_REQUEST['excode'])?$examcode = $conn->cleanData($_REQUEST['excode']):$examcode = NULL;
	!empty($_REQUEST['exname'])?$examname = $conn->cleanData($_REQUEST['exname']):$examname = NULL;
	!empty($_REQUEST['exno'])?$examno = $conn->cleanData($_REQUEST['exno']):$examno = NULL;

	$sql = "SELECT sn FROM exam WHERE session = '$term' AND year = '$year' AND exam_code = '$examcode'";
	if($conn->numRows($sql)<1){
		$sql = "INSERT INTO exam (session, year, exam_code, exam_name, exam_no, entry, analysis) VALUES ('$term','$year','$examcode','$examname','$examno','0','0')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Exam successfully added");
		}
		else{
			$response = array("status"=>"error", "message"=>"Server error");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Exam already exists");
	}
	echo json_encode($response);
}

// Finance module
function save_votehead($conn){
	global $response;
	!empty($_REQUEST['txtvhid'])?$vhid = $conn->cleanData($_REQUEST['txtvhid']):$vhid = NULL;
	!empty($_REQUEST['txtvhname'])?$vhname = $conn->cleanData($_REQUEST['txtvhname']):$vhname = NULL;
	
	$sql = "SELECT count(DISTINCT vh_id) AS voteheads FROM votehead WHERE vh_id = '$vhid'";
	$result = $conn->readData_array($sql);
	$tottalfound = $result[0]['voteheads'];
	
	if($tottalfound < 1){
		$sql = "INSERT INTO votehead (vh_id, vh_name) VALUES ('$vhid','$vhname')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Votehead added");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not add votehead");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Identity already exists");
	}
	echo json_encode($response);
}

function save_voteheadfee($conn){
	global $response, $term, $year;
	!empty($_REQUEST['txtvotehead'])?$txtvotehead = $conn->cleanData($_REQUEST['txtvotehead']):$txtvotehead = NULL;
	!empty($_REQUEST['txtamount'])?$txtamount = $conn->cleanData($_REQUEST['txtamount']):$txtamount = NULL;
	
	$sql = "SELECT count(sn) AS vhfees FROM votehead_fee WHERE term = '$term' AND year = '$year' AND vh_id = '$txtvotehead' ";
	$result = $conn->readData_array($sql);
	$tottalfound = $result[0]['vhfees'];
	
	if($tottalfound < 1){
		$sql = "INSERT INTO votehead_fee (term, year, vh_id, fee) VALUES ('$term','$year','$txtvotehead','$txtamount')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Votehead fee set");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not set votehead fee");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Votehead fee already set. Type in the respective column to update");
	}
	echo json_encode($response);
}

function save_payment($conn){
	global $response, $term, $year;
	!empty($_REQUEST['txtadmno'])?$txtadm = $conn->cleanData($_REQUEST['txtadmno']):$txtadm = NULL;
	!empty($_REQUEST['txtamt'])?$txtamt = $conn->cleanData($_REQUEST['txtamt']):$txtamt = NULL;
	!empty($_REQUEST['txtvh'])?$txtvh = $conn->cleanData($_REQUEST['txtvh']):$txtvh = NULL;
	!empty($_REQUEST['txtdate'])?$txtdate = $conn->cleanData($_REQUEST['txtdate']):$txtdate = NULL;
	!empty($_REQUEST['txtmethod'])?$txtmethod = $conn->cleanData($_REQUEST['txtmethod']):$txtmethod = NULL;
	$pid = substr(str_shuffle('adcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 10);
	$sql = "SELECT DISTINCT adm FROM student WHERE adm = '$txtadm'";
	if($conn->numRows($sql) > 0){
		$sql = "INSERT INTO payment (p_id, term, year, adm, votehead_id, amt_paid, p_date, p_method) VALUES ('$pid','$term','$year','$txtadm','$txtvh','$txtamt','$txtdate','$txtmethod')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Payment recorded successfully");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not record payment");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Admission number not found");
	}
	echo json_encode($response);
}

function save_expense($conn){
	global $response, $term, $year;
	!empty($_REQUEST['expdate'])?$expdate = $conn->cleanData($_REQUEST['expdate']):$expdate = NULL;
	!empty($_REQUEST['expreason'])?$expreason = $conn->cleanData($_REQUEST['expreason']):$expreason = NULL;
	!empty($_REQUEST['expamt'])?$expamt = $conn->cleanData($_REQUEST['expamt']):$expamt = NULL;
	!empty($_REQUEST['expacc'])?$expacc = $conn->cleanData($_REQUEST['expacc']):$expacc = NULL;
	$code = substr(str_shuffle('adcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 3);
	
	$sql = "SELECT * FROM expense WHERE id='$code' ";
	$numrows = $conn->numRows($sql);
	if($conn->numRows($sql) < 1){
		$sql = "INSERT INTO expense (id, term, year, date, reason, amt, account) VALUES ('$code','$term','$year','$expdate','$expreason','$expamt','$expacc')";
		$insertId = $conn->executeInsert($sql);
		if($insertId !== ""){
			$response = array("status"=>"success", "message"=>"Expense recorded successfully");
		}
		else{
			$response = array("status"=>"error", "message"=>"Could not record expense");
		}
	}
	else{
		$response = array("status"=>"error", "message"=>"Expense already recorded");
	}
	echo json_encode($response);
}


if($_SERVER['REQUEST_METHOD'] == "POST"){
 	if(isset($_POST['saveInstitution'])) { save_institution($conn); }
	else if(isset($_POST['saveNewTerm'])) { save_session($conn); }
	else if(isset($_POST['saveDepartment'])) { save_department($conn); }
 	else if(isset($_POST['setDeptHOD'])) { setDeptHOD($conn); }
 	else if(isset($_POST['saveCourse'])) { save_course($conn); }
 	else if(isset($_POST['saveUnit'])) { save_unit($conn); }
 	else if(isset($_POST['set_unit_assessment_type'])) { set_unit_assessment_type($conn); }
 	else if(isset($_POST['saveClass'])) { save_class($conn); }
 	else if(isset($_POST['saveTrainer'])) { save_trainer($conn); }
 	else if(isset($_POST['saveStudent'])) { save_student($conn); }
 	else if(isset($_POST['saveDesignation'])) { save_designation($conn); }
 	else if(isset($_POST['saveSignatory'])) { save_signatory($conn); }
 	else if(isset($_POST['setSignatory'])) { set_signatory($conn); }
 	else if(isset($_POST['saveExam'])) { saveExam($conn); }
 	else if(isset($_POST['toggle_set_exam'])) { toggle_set_exam($conn); }
 	else if(isset($_POST['toggle_save_mark'])) { toggle_save_mark($conn); }
 	
 	else if(isset($_POST['saveVotehead'])) { save_votehead($conn); }
 	else if(isset($_POST['setvhfee'])) { save_voteheadfee($conn); }
 	else if(isset($_POST['savePayment'])) { save_payment($conn); }
 	else if(isset($_POST['saveExpense'])) { save_expense($conn); }

 	else{ unable_to_handle(); }
}else{ unknown_request(); }
?>