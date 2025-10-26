<?php
class DBController {
	const host = "127.0.0.1:3308";
	const user ="root";
	const password = "pccws.2024";
	private $database;
	private $conn;
	
	public function __construct($db){
		$this->database = $db;
		$this->conn = $this->connectDB();
	}
	
	public function connectDB() {
		$conn = new mysqli(self::host,self::user,self::password,$this->database);
		if ($conn->connect_error)
			die (FALSE);
		else
			return $conn;
	}
	
	public function readData($query) {
		$result = mysqli_query($this->conn,$query);
		while($row=mysqli_fetch_array($result)) {
			$resultset[] = $row;
		}		
		if(!empty($resultset))
			foreach($resultset as $resultsets)
			return $resultsets[0];
	}
	
	public function readData_array($query) {
		$result = mysqli_query($this->conn,$query);
		while($row=mysqli_fetch_assoc($result)) {
			$resultset[] = $row;
		}		
		if(!empty($resultset))
			return $resultset;
	}
	
	public function numRows($query) {
		$result  = mysqli_query($this->conn,$query);
		$rowcount = mysqli_num_rows($result);
		return $rowcount;	
	}
	
	public function executeInsert($query) {
		$result = mysqli_query($this->conn,$query);
		$insert_id = mysqli_insert_id($this->conn);
		return $insert_id;		
	}

	public function executeUpdate($query){
		$result = mysqli_query($this->conn, $query);
		if($result)
			return TRUE;
		else
			return FALSE;
	}
	
	public function executeDelete($query){
		$result = mysqli_query($this->conn, $query);
		if($result)
			return TRUE;
		else
			return FALSE;
	}
	
	public function cleanData($data) {
		$data = strip_tags($data);
		$data = htmlspecialchars($data);
		return $data;
	}

	public function lockInstitution($name){
		$sql = "UPDATE institution SET status = '0' WHERE inst_id = '$name' ";
		$result = $this->executeUpdate($sql);
		if($result)
			return TRUE;
		else
			return FALSE;
	}

	public function unlockInstitution($name){
		$sql = "UPDATE institution SET status = '1' WHERE inst_id = '$name' ";
		$result = $this->executeUpdate($sql);
		if($result)
			return TRUE;
		else
			return FALSE;
	}

	public function todaysDate(){
		$date = date('Y-m-d');
		$today = new DateTime($date);
		$today->modify('+0 days');
		$today = $today->format('Y-m-d');
		return $today;
	}

	public function currentSession(){
		$response = array(); $data = array();
		// $sql="SELECT * from session WHERE '$date' BETWEEN opening_date AND closing_date ORDER BY year DESC, term_no DESC ";
		$sql="SELECT * from session WHERE status = '1' ORDER BY year DESC, term_no DESC ";
		$result = mysqli_query($this->conn, $sql);
		$rowcount = mysqli_num_rows($result);
		if ($rowcount>0) {
			while ($row = mysqli_fetch_array($result)) {
				$sn = $row['sn'];
				$term = $row['term_name'];
				$year = $row['year'];
				$opening = $row['opening_date'];
				$closing = $row['closing_date'];
				$termno = $row['term_no'];
			}	
			$data = array("sn"=>$sn, "term"=>$term, "year"=>$year, "opening_date"=>$opening, "closing_date"=>$closing, "term_no"=>$termno);
			$response = array("status"=>TRUE, "data"=>$data);
		}else{$response = array("status"=>FALSE);}
		return $response;
	}
	
	public function checkLicense($code){
		$response = array();
		$sql = "SELECT * FROM license WHERE code = '$code'";
		if($this->numRows($sql)>0){
			$result = $this->readData_array($sql);
			$db = $result[0]['school'];
			$validfrom = $result[0]['valid_from'];
			$validto = $result[0]['valid_to'];
			$canrenew = $result[0]['can_renew'];

			$today = $this->todaysDate();

			if(strtotime($today) >= strtotime($validfrom) AND strtotime($today) <= strtotime($validto)){
				$date1 = new DateTime($today);
				$date2 = new DateTime($validto);
				$interval = $date1->diff($date2);

				$days = $interval->d;
				$months = $interval->m;
				$years = $interval->y;

				$expiry = $years." year(s) ".$months." month(s) ".$days." day(s)";

				if($years == 0 && $months == 0 && $days >= 5 && $days <= 30){
					if($canrenew){
						$response = array("status"=>"success", "type"=>"warning", "message"=>"You will be required to renew your license in $days day(s) time", "db"=>$db);
						$this->unlockInstitution($db);
					}
					else{
						$response = array("status"=>"success", "type"=>"warning", "message"=>"Your license will expire in $days day(s) time. Please subscribe to enjoy our services. Thank you", "db"=>$db);
						$this->unlockInstitution($db);
					}
				}
				else if($years == 0 && $months == 0 && $days < 5){
					if($canrenew){
						$response = array("status"=>"success", "type"=>"danger", "message"=>"Please renew your license in $days day(s) time to avoid denial of access to the system. Call PCC Softwares Limited for assistance.", "db"=>$db);
						$this->unlockInstitution($db);
					}
					else{
						$response = array("status"=>"success", "type"=>"danger", "message"=>"Your license will expire in $days day(s) time. Please subscribe to enjoy our services. Thank you", "db"=>$db);
						$this->unlockInstitution($db);
					}
				}
				else{
					$response = array("status"=>"success", "type"=>"info", "message"=>"license ok", "db"=>$db);
					$this->unlockInstitution($db);
				}
			}
			else{
				$response = array("status"=>"danger", "type"=>"danger", "message"=>"Your license has expired. Please contact the system administrator for assistance. <br>Thank you");
				$this->lockInstitution($db);
			}
		}
		else{
			$response = array("status"=>"error", "message"=>"Access Denied");
		}
		return $response;
	}
}

// connection to the main database
$main_db = "es";
$main = new DBController($main_db);

class User extends DBController{
	private $username; private $password;

	public function __construct($username, $password){
		$this->username=$username;
		$this->password=$password;
	}
	public function conn($db){
		$obj = new DBController($db); 
		$obj = $obj->connectDB();
		return $obj;
	}
	public function exists($db){
		$sql = $this->conn($db)->query("SELECT userid,username FROM user WHERE username = '$this->username' LIMIT 1");
		if($sql->num_rows>0){return true;}else{return false;}
	}
	public function getUserDetails($db){
		$userDetails = array();
		$sql = $this->conn($db)->query("SELECT * FROM user WHERE username = '$this->username' LIMIT 1");
		if($sql->num_rows>0){

			while ($row=$sql->fetch_assoc()) {
				$pass = $row['password'];
				$userid = $row['userid'];
				$displayname = $row['displayname'];
				$username = $row['username'];
				$roll = $row['roll'];
				$image = $row["profile_image"];
				$database = $row['db'];
				$attempts = $row['attempts'];
				$status = $row['status'];
				
				$userDetails[]=array(
					"pass"=>$pass, "userid"=>$userid, "displayname"=>$displayname, "username"=>$username, "image"=>$image, "roll"=>$roll, "database"=>$database, "attempts"=>$attempts, "status"=>$status
				);
			}
		}
		return $userDetails;
	}
	public function accountHealth($status, $attempts){
		if($status == '0'){return "Account is inactive";}
		else if($attempts <= 0){
			return "Account blocked";
		}else{return TRUE;}
	}
	public function verifyPassword($db, $userid, $password, $attempts){
		if(password_verify($this->password, $password) === TRUE) {
			$sql = $this->conn($db)->query("UPDATE user SET attempts = '4' WHERE userid = '".$userid."' ");
			return TRUE;
		}else{
			$attempts--;
			$sql = $this->conn($db)->query("UPDATE user SET attempts = ".$attempts." WHERE userid = '".$userid."' ");
			if($attempts > 0){return "Incorrect password: $attempts attempts remaining";}
			else{return "Account blocked";}
		}
		
	}

	public function login($user, $db){
		switch($user['roll']) {
			case 'super':
				$page = "../super/home.php"; $_SESSION['user'] = $user;
				break;
			
			case 'admin':
				$page = "../admin/home.php"; $_SESSION['user']=$user;
				break;
			
			case 'accounts_clerk':
				$page = "../finance/home.php"; $_SESSION['user']=$user;
				break;
			
			case 'hod':
				$sql = $this->conn($db)->query("SELECT DISTINCT department_hod.department, department.dept_name, hod_name, hod_roll, trainer.first_name, trainer.last_name FROM department_hod INNER JOIN department ON department_hod.department = department.dept_code INNER JOIN trainer ON department_hod.hod_name = trainer.trainer_id WHERE trainer.phone_no = '".$user['username']."' ");
				if ($sql->num_rows>0) {
					while ($row = $sql->fetch_array() ) {
						$dept_code = $row['department']; $dept_name = $row['dept_name']; $trainer_id = $row['hod_name']; $hod_roll = $row['hod_roll']; $first_name = $row['first_name']; $last_name = $row['last_name'];
					}
					$data = array( "dept_code"=>$dept_code, "dept_name"=>$dept_name, "trainer_id"=>$trainer_id, "hod_roll"=>$hod_roll, "first_name"=>$first_name, "last_name"=>$last_name	);
					$_SESSION['department'] = $data;
					$page = "../hod/home.php"; $_SESSION['user'] = $user;
				}else{$_SESSION['department'] = NULL; $page = FALSE;}

				break;
			
			case 'teacher':
				$sql = $this->conn($db)->query("SELECT DISTINCT trainer.trainer_id, trainer.first_name, trainer.last_name, trainer.gender, trainer.email, trainer.phone_no, trainer.empl_terms FROM trainer INNER JOIN user ON trainer.phone_no = user.username WHERE trainer.phone_no = '".$user['username']."' ");
				if ($sql->num_rows>0) {
					while ($row = $sql->fetch_array() ) {
						$trainer_id = $row['trainer_id']; $first_name = $row['first_name']; $last_name = $row['last_name']; $gender = $row['gender']; $email = $row['email']; $phone_no = $row['phone_no']; $empl_terms = $row['empl_terms'];
					}
					$data = array( "trainer_id"=>$trainer_id, "first_name"=>$first_name, "last_name"=>$last_name, "gender"=>$gender, "email"=>$email, "phone_no"=>$phone_no, "empl_terms"=>$empl_terms );
					$_SESSION['teacher'] = $data;
					$page = "../teacher/home.php"; $_SESSION['user'] = $user;
				}else{$_SESSION['teacher'] = NULL; $page = FALSE;}

				break;
			
			case 'student':
				$sql = $this->conn($db)->query("SELECT DISTINCT student.adm, student.name, student.gender, student.doa, student.dob, student.email, student.id_no, student.phone_no, student.course AS course_code, course.course_title, student.level, student.class FROM student INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level INNER JOIN user ON user.username = student.adm WHERE student.adm = '".$user['username']."' ");
				if ($sql->num_rows>0) {
					while ($row = $sql->fetch_array() ) {
						$adm = $row['adm']; $name = $row['name']; $gender = $row['gender']; $doa = $row['doa']; $dob = $row['dob']; $email = $row['email']; $id_no = $row['id_no']; $phone_no = $row['phone_no']; $course_code = $row['course_code']; $course_title = $row['course_title']; $course_level = $row['level']; $class = $row['class'];
					}
					$data = array( "adm"=>$adm, "name"=>$name, "gender"=>$gender, "doa"=>$doa, "dob"=>$dob, "email"=>$email, "id_no"=>$id_no, "phone_no"=>$phone_no, "course_code"=>$course_code, "course_title"=>$course_title, "course_level"=>$course_level, "class"=>$class );
					$_SESSION['student'] = $data;
					$page = "../student/home.php"; $_SESSION['user'] = $user;
				}else{$_SESSION['student'] = NULL; $page = FALSE;}
				break;
			
			default:
				$page = FALSE;
				break;
		}
		return $page;
	}

};

class File extends DBController{
	private $filename;
	private $contents;
	private $filetype;

	public function __construct($filename, $filetype, $contents){
		$this->filename=$filename; $this->filetype=$filetype; $this->contents=$contents;
	}

	public function createFile(){
		file_put_contents($this->filename.".".$this->filetype, $this->contents);
	}
	public function uploadImage($image, $targetDir, $imageName){
		
	}
};

class Analysis{
	private $params;
	
	public function set_params($params){ $this->params = $params; }

	public function get_signatories($report, $orientation){
		global $conn; $response = array();
		$sql = "SELECT DISTINCT designation.description, trainer.first_name, trainer.last_name FROM rpt_signatory INNER JOIN designation ON designation.code = rpt_signatory.designation INNER JOIN signatory ON signatory.sname = rpt_signatory.sname INNER JOIN trainer ON trainer.trainer_id = rpt_signatory.sname WHERE rpt_signatory.report = '$report' ORDER BY signatory.rankpos ASC";
		$numrows = $conn->numRows($sql);

		if($numrows>0){
			$signatories = array(); $results = $conn->readData_array($sql);
			foreach ($results as $result) {
				$designation = $result['description'];
				$signame = $result['first_name']." ".$result['last_name'];
				$signatories[] = array(
					"designation"=>$designation,
					"signame"=>$signame
				);
			}
			$response = array("status"=>true, "data"=>$signatories);
		}
		else{
			$response = array("status"=>false);
		}
		return $response;
	}

	public function exams($session){
		global $conn, $response; $exams = array();
		$term = $session['term'];
		$year = $session['year'];
		$sql = "SELECT exam_code, exam_name FROM exam WHERE session = '$term' AND year = '$year' AND analysis = 1";
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$result = $conn->readData_array($sql);
			for ($i=0; $i < sizeof($result); $i++) {
				$exams[] = array("initial"=>$result[$i]['exam_code'],"title"=>$result[$i]['exam_name']);
			}
			$response = array("status"=>TRUE, "data"=>$exams);
		}else{
			$response = array("status"=>FALSE, "message"=>"No exam is set for analysis this term session");
		}
		return $response;	
	}

	public function student_data($admission, $session){
		global $conn, $response;

		$term = $session['term'];
		$year = $session['year'];

		$sql = "SELECT student.name, student.class, mark.course, course.examined_by AS curriculum, mark.term AS curr_term, CONCAT(course.course_title,' ',course.course_level) AS course_title, department.dept_name FROM mark inner join student on student.adm = mark.adm inner join unit on mark.unit = unit.unit_code inner join course on mark.course = course.course_code AND mark.level = course.course_level inner join department on course.department = department.dept_code where mark.adm='$admission' and mark.year = '$year' and mark.session='$term' LIMIT 1";
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$traineeinfo = $conn->readData_array($sql)[0];
			$data = array(
				"std_name" => $traineeinfo['name'],
				"deptname" => $traineeinfo['dept_name'],
				"class" => $traineeinfo['class'],
				"course_title" => $traineeinfo['course_title'],
				"course_code" => $traineeinfo['course'],
				"curr_term" => $traineeinfo['curr_term'],
				"curriculum" => $traineeinfo['curriculum']
			);
			$response = array("status"=>TRUE, "data"=>$data);
		}else{
			$response = array("status"=>FALSE, "message"=>"Error retrieving information for student a with adm. no: $admission");
		}
		return $response;	
	}

	public function student_performance($admission, $session){
		global $conn; $data = array(); $response = array();
		$term = $session['term'];
		$year = $session['year'];

		$curr_term = $this->student_data($admission, $session)['data']['curr_term'];
		$curriculum = $this->student_data($admission, $session)['data']['curriculum'];

		$exams = $this->exams($session)['data'];

		$sql = "SELECT DISTINCT mark.unit, unit.unit_title FROM mark INNER JOIN unit ON unit.unit_code = mark.unit INNER JOIN student ON student.adm = mark.adm WHERE mark.adm = '$admission' AND mark.term = '$curr_term' AND mark.session = '$term' AND mark.year = '$year' ";
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$cnt = 0; $aggregate_grade = ""; $missing_mark = 0; $ttl_mark=0; $subject_performance = array();
			$results = $conn->readData_array($sql);
			foreach ($results as $row) {
				$unitcode = $row['unit'];
				$unitname = $row['unit_title'];

				$average = 0; $sum = 0; $count = 0;
				$grade_value = ''; $grade = '';
				// Populating marks for set exams
				$mark = '-';  $scores = array();
				foreach ($exams as $exam) {
					$xname = $exam['initial'];
					$sql = "SELECT mark FROM mark WHERE adm='$admission' AND unit = '$unitcode' AND term = '$curr_term' AND exam = '$xname' AND session = '$term'  AND year = '$year' ";
					$numrows = $conn->numRows($sql);
					
					if($numrows>0){ 
						$mark = $conn->readData_array($sql)[0]['mark'];
						$sum += $mark; $count++;
					}
					else{$missing_mark++;}
					$scores[] = array("mark"=>$mark);
					$mark = '-';
				}
				$avgdispay = '-';
				if ($sum != 0) {
					$average = $sum / $count;
					$cnt++; $ttl_mark += $average;
					$avgdispay = number_format($average);

					$sql = "SELECT grade_value, grade FROM grading WHERE curriculum = '$curriculum' AND '$average' BETWEEN min_mark AND max_mark";
					if ($conn->numRows($sql)>=1) {
						$grade_value = $conn->readData_array($sql)[0]['grade_value'];
						$grade = $conn->readData_array($sql)[0]['grade'];
					}
					
				}else{$average = '-'; $grade = "Missing mark";}

				$subject_performance[] = array("unitcode"=>$unitcode,"unitname"=>$unitname,"scores"=>$scores,"ave"=>$avgdispay,"grade"=>$grade);
			}
			$ttl_mark != 0?$avg = $ttl_mark / $cnt: $avg = 0;

			$sql = "SELECT grade_value, grade FROM grading WHERE curriculum = '$curriculum' AND '$avg' BETWEEN min_mark AND max_mark";
			!empty($conn->readData_array($sql)[0]['grade_value'])?$grade_value = $conn->readData_array($sql)[0]['grade_value'] : $grade_value = 0;
			!empty($conn->readData_array($sql)[0]['grade'])?$grade = $conn->readData_array($sql)[0]['grade'] : $grade = 'C.R.N.M';

			if ($missing_mark > 0) { $aggregate_grade = "C.R.N.M"; } 
			else{$aggregate_grade = $grade;}

			$data = array("subject_performance"=>$subject_performance, "aggregate_grade"=>$aggregate_grade);
			$response = array("status"=>TRUE, "data"=>$data);

		}else{
			$response = array("status"=>FALSE, "message"=>"Error! performance for adm. no: $admission could not be retrieved.");
		}
		return $response;
	}

	public function session_departments($session){
		global $conn; $data = array();
		$term = $session['term']; $year = $session['year'];
		$sql = "SELECT DISTINCT department.dept_code, department.dept_name FROM mark INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON course.department = department.dept_code WHERE mark.session = '$term' AND mark.year = '$year' ORDER BY department.dept_name ASC";
		if ($conn->numRows($sql)>=1) {
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $row) {
				$data[] = array("deptcode"=>$row['dept_code'], "deptname"=>$row['dept_name']);
			}$response = array("status"=>TRUE, "data"=>$data);
		}else{ $response = array("status"=>FALSE, "message"=>"Unable to get departments for $term $year"); }
		return $response;
	}

	public function session_dept_courses($exambody, $department, $session){
		global $conn; $data = array();
		$term = $session['term']; $year = $session['year'];

		$sql = "SELECT DISTINCT course_code, course_level, CONCAT(course_title, ' ', course_level) AS course_name FROM mark INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON course.department = '$department' WHERE course.examined_by = '$exambody' AND mark.session = '$term' AND mark.year = '$year' ORDER BY course_title ASC, course_title ASC";
		if ($conn->numRows($sql)>=1) {
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $row) {
				$data[] = array("course"=>$row['course_code'], "title"=>$row['course_name'], "level"=>$row['course_level']);
			}$response = array("status"=>TRUE, "data"=>$data);
		}else{ $response = array("status"=>FALSE, "data"=>"Unable to get departments form $term $year"); }
		return $response;
	}

}

class Report extends Analysis{
	private $params, $rpt_name;
	
	function __construct($params){	$this->params = $params; }

	public function get_departments(){
		global $conn; $data = []; $response = [];
		$session = $this->params['session']; 
		$term = $session['term']; $year = $session['year'];

		if($_SESSION['user']['roll'] == "admin" || $_SESSION['user']['roll'] == "super"){
			$sql = "SELECT DISTINCT department.dept_code, department.dept_name FROM department INNER JOIN course ON course.department = department.dept_code INNER JOIN mark ON course.course_code = mark.course AND course.course_level = mark.level WHERE mark.session = '$term' AND year = '$year' ORDER BY dept_name ASC";
			
			if ($conn->numRows($sql)>=1) {
				$result = $conn->readData_array($sql);
				for($i=0; $i < sizeof($result); $i++) { 
					$deptcode = $result[$i]['dept_code'];
					$deptname = $result[$i]['dept_name'];
					$data[] = array("deptcode"=>$deptcode, "deptname"=>$deptname);
				}
				$response = array("status"=>TRUE, "data"=>$data);
				$_SESSION['department'] = array("status"=>TRUE, "data"=>$data);
			}else{ $response = array("status"=>FALSE, "message"=>"Problem fetching departments");}
			return $response;
		}
		if($_SESSION['user']['roll'] == "hod" ){
			$deptcode = $_SESSION['department']['dept_code'];
			$deptname = $_SESSION['department']['dept_name'];
			$data = array("deptcode"=>$deptcode, "deptname"=>$deptname);
			$response = array("status"=>TRUE, "data"=>$data);
			return $response;
		}
	}

	public function get_adm_numbers(){
		$admissions = $_SESSION["admissions"];
		return $admissions;
	}


	public function grade_count($session, $grade){
		$adms = $this->get_adm_numbers(); $count = 0;
		foreach ($adms as $key => $adm) {
			if ($this->student_performance($adm, $session)['status'] == TRUE) {
				$aggregate_grade = $this->student_performance($adm, $session)['data']['aggregate_grade'];
				if ($aggregate_grade == $grade) { $count++; }
			}else{ die($this->student_performance($adm, $session)['status']); }
		}
		return $count;
	}

	public function set_properties(){
		$this->params['pdf']->setPrintHeader(false);
		$this->params['pdf']->setPrintFooter(false);
		$this->params['pdf']->SetAutoPageBreak(true, 5);
		$this->params['pdf']->SetTitle($this->params['title']);
		$this->params['pdf']->SetSubject($this->params['subject']);
		$this->params['pdf']->SetAuthor(PDF_CREATOR);
		$this->params['pdf']->SetCreator(PDF_AUTHOR);
	}

	public function set_heading($heading){
		$this->params['pdf']->SetFont('Times', 'B', 14);
		$this->params['pdf']->SetTextColor(184,134,11);
		$this->params['pdf']->Cell(190,5,$heading,0,0,'C');
		$this->params['pdf']->SetFont('Times', '', 10);
		$this->params['pdf']->Ln(7);
		$this->params['pdf']->SetTextColor(0,0,0);
	}

	public function add_letter_head(){ 
		$this->params['pdf']->Image($this->params['letter_head'],11,7,190);
		$this->params['pdf']->Ln(35);
	}

	public function add_watermark(){ $this->params['pdf']->Image($this->params['watermark'],90,95,50); }

	public function add_stamp_holder(){ $this->params['pdf']->Image($this->params['stamp_holder'],120,250,70); }
	
	public function display_signatories(){
		$signatories = array();
		$report_name = $this->params['report_name']; 
		$orientation = $this->params['pdf_orientation']; 
			
		if ($this->get_signatories($report_name, $orientation)['status'] == TRUE) {
			$signatories = $this->get_signatories($report_name, $orientation)['data'];
			$date = date('d-M-Y');
			$total_signatories = sizeof($signatories);
			switch ($orientation) {
				case 'portrait':
				$this->params['pdf']->Ln(10);
				for ($i=0; $i < $total_signatories; $i++) { 
					$this->params['pdf']->SetFont('Times','B',10);
					$this->params['pdf']->Cell(190,5,$signatories[$i]['designation'].':',0,0);
					$this->params['pdf']->Ln(5);
					$this->params['pdf']->SetFont('Times','',10);
					$this->params['pdf']->Cell(15,5,'NAME:    _________________________________',0,0);
					$this->params['pdf']->Cell(70,5,'   '.$signatories[$i]['signame'],0,0);
					$this->params['pdf']->Cell(60,5,'SIGN: ____________________',0,0);
					$this->params['pdf']->Cell(15,5,'DATE:    _____________',0,0);
					$this->params['pdf']->Cell(25,5,$date,0,0);
					$this->params['pdf']->Ln(7);
				}	
				break;

				case 'landscape':
					$signatory = [];
				for ($i=0; $i < $total_signatories; $i++) { 
					$this->params['pdf']->SetFont('Times','B',10);
					$this->params['pdf']->Cell(270,5,$signatory[$i]['designation'].':',0,0);
					$this->params['pdf']->Ln(5);
					$this->params['pdf']->SetFont('Times','',10);
					$this->params['pdf']->Cell(15,5,'NAME:    _________________________________',0,0);
					$this->params['pdf']->Cell(105,5,$signatory[$i]['signame'],0,0);
					$this->params['pdf']->Cell(105,5,'SIGN: ____________________',0,0);
					$this->params['pdf']->Cell(15,5,'DATE:    _____________',0,0);
					$this->params['pdf']->Cell(30,5,$date,0,0);
					$this->params['pdf']->Ln(7);
				}	
				break;
				
				default:
					$this->params['pdf']->Cell(190,5,'',0,0);
			}
		}
	}

	public function display_student_info($admission, $session){
		if ($this->student_data($admission, $session)['status'] == TRUE) {
			$studentinfo = $this->student_data($admission, $session)['data'];
			$tr_table = '
				<table>
					<tbody style="font-size: 18px; text-transform: uppercase;">
						<tr>
							<td style = "width: 70px;"><b>Full Name:</b></td>
							<td style = "width: 290px;">'.$studentinfo['std_name'].'</td>
							<td style = "width: 90px;"><b>Admission No:</b></td>
							<td>'.$admission.'</td>
						</tr>
						<tr>
							<td style = "width: 70px;"><b>Department:</b></td>
							<td style = "width: 290px;">'.$studentinfo['deptname'].'</td>
							<td style = "width: 90px;"><b>Class:</b></td>
							<td>'.$studentinfo['class'].'</td>
						</tr>
						<tr>
							<td style = "width: 70px;"><b>Course Title:</b></td>
							<td style = "width: 290px;">'.$studentinfo['course_title']." (".$studentinfo['course_code'].")".'</td>
							<td style = "width: 90px;"><b>Term Session:</b></td>
							<td>'.$session['term'].'</td>
						</tr>
						<tr>
							<td style = "width: 70px;"><b>Semister:</b></td>
							<td style = "width: 290px;">'.$studentinfo['curr_term'].'</td>
							<td style = "width: 90px;"><b>Academic Year:</b></td>
							<td>'.$session['year'].'</td>
						</tr>
					</tbody>
				</table>
			';
			$this->params['pdf']->WriteHTMLCell(0,0,'','',$tr_table,0);
			$this->params['pdf']->Ln();
		}else{ echo $this->student_data($admission, $session)['message']; exit(); }
	}

	public function get_grading_scale($admission, $session)	{
		global $conn; $data = array(); $response = array();
		$curriculum = $this->student_data($admission, $session)['data']['curriculum'];

		$sql = "SELECT DISTINCT sn, min_mark, max_mark, grade, initial FROM grading WHERE curriculum = '$curriculum' ORDER BY grade_value ASC";
		$numrows = $conn->numRows($sql);
		if ($numrows>0) {
			$results = $conn->readData_array($sql);
			for ($i=0; $i < $numrows; $i++){
				$data[] = array(
					"sn"=>$i+1,
					"range"=>$results[$i]['min_mark'].' - '.$results[$i]['max_mark'],
					"grade"=>$results[$i]['grade'],
					"initial"=>$results[$i]['initial']
				);
			}
			$response = array("status"=>TRUE, "data"=>$data);
		}else{$response = array("status"=>FALSE,"message"=>"An error occured while retrieving the grading scale used.");}

		return $response;
	}

	public function display_grading_scale($data) {
		global $conn;
		$this->params['pdf']->Ln(7);
		$this->params['pdf']->SetFont('Times','B',10);
		$this->params['pdf']->Cell(90,5,'GRADING SYSTEM',1,0,'C'); 
		$this->params['pdf']->Cell(10,5,'',0,0);
		$this->params['pdf']->Cell(90,5,'KEY EXAM INITIALS',1,0,'C');
		$this->params['pdf']->Ln();
		$this->params['pdf']->Cell(10,5,'Sn',1,0);
		$this->params['pdf']->Cell(30,5,'Mark Range',1,0,'C');
		$this->params['pdf']->Cell(30,5,'Grade',1,0);
		$this->params['pdf']->Cell(20,5,'Initial',1,0);
		$this->params['pdf']->Cell(10,5,'',0,0);
		$this->params['pdf']->Cell(20,5,'Initial',1,0);
		$this->params['pdf']->Cell(70,5,'Exam Title',1,0);
		$this->params['pdf']->Ln();

		$this->params['pdf']->SetFont('Times','',10);
		$exams = $this->exams($this->params['session'])['data'];
		for ($i=0; $i < sizeof($data); $i++){
			$this->params['pdf']->Cell(10,5,$data[$i]['sn'],1,0);
			$this->params['pdf']->Cell(30,5,$data[$i]['range'],1,0,'C');
			$this->params['pdf']->Cell(30,5,$data[$i]['grade'],1,0);
			$this->params['pdf']->Cell(20,5,$data[$i]['initial'],1,0);
			$this->params['pdf']->Cell(10,5,'',0,0);

			if (!empty($exams[$i]['initial']) && !empty($exams[$i]['title'])) {
				$this->params['pdf']->Cell(20,5,$exams[$i]['initial'],1,0);
				$this->params['pdf']->Cell(70,5,$exams[$i]['title'],1,0);
			}
			$this->params['pdf']->Ln();
		}
	}

	public function add_endnote($content){
		$endnote = '
			<p class="endnote"><i><b>Note:</b> '.$content.'</i> </p>
			<style> p{ text-align: left; font-size: 10;	} </style>
		';
		$this->params['pdf']->Ln(10);
		$this->params['pdf']->WriteHTMLCell(0,0,'','',$endnote,'',0);
	}
	public function add_transcript_content($admission, $session){
		$this->add_letter_head(); 
		$this->add_watermark();
		$this->set_heading('ACADEMIC TRANSCRIPT');
		$this->params['pdf']->SetTextColor(184,134,11);
		$this->params['pdf']->WriteHTMLCell(0,0,'','','<h4 style="color: red;"><u>TRAINEE DETAILS</u></h4>',0);
		$this->params['pdf']->SetTextColor(0,0,0);
		$this->params['pdf']->Ln(7);

		$this->display_student_info($admission, $session);
		$this->params['pdf']->Ln(5);
		$this->params['pdf']->SetTextColor(184,134,11);
		$this->params['pdf']->WriteHTMLCell(0,0,'','','<h4 style="color: red;"><u>SUBJECT PERFORMANCE</u></h4>',0,0);
		$this->params['pdf']->SetTextColor(0,0,0);
		$this->params['pdf']->Ln(7);

		if ($this->student_performance($admission, $session)['status'] == TRUE) {
			$subject_performance = $this->student_performance($admission, $session)['data']['subject_performance'];
			$aggregate_grade = $this->student_performance($admission, $session)['data']['aggregate_grade'];
			$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
			$this->params['pdf']->SetTextColor(0,0,0);	
			$this->params['pdf']->SetFont('Times', 'B', 10);	
			$this->params['pdf']->Cell(35,5,'Unit Code',1,0);
			$this->params['pdf']->Cell(90,5,'Unit Title',1,0);
			$this->params['pdf']->SetFont('Times', 'B', 8);
			foreach ($this->exams($session)['data'] as $exam) { $this->params['pdf']->Cell(10,5,$exam['initial'],1,0,'L'); }
			$this->params['pdf']->Cell(10,5,'AVE',1,0,'L');
			$this->params['pdf']->Cell(30,5,'GRADE',1,0);
			$this->params['pdf']->Ln();

			for ($i=0; $i < sizeof($subject_performance); $i++) {
				$unitcode = $subject_performance[$i]['unitcode'];
				$unitname = $subject_performance[$i]['unitname'];
				$this->params['pdf']->SetFont('Times', '', 8);
				$this->params['pdf']->Cell(35,5,$subject_performance[$i]['unitcode'],1,0);
				$this->params['pdf']->SetFont('Times', '', 10);
				$this->params['pdf']->Cell(90,5,$subject_performance[$i]['unitname'],1,0);
				foreach ($subject_performance[$i]['scores'] as $val) { $this->params['pdf']->Cell(10,5,$val['mark'],1,0,'L'); }
				$this->params['pdf']->Cell(10,5,$subject_performance[$i]['ave'],1,0);
				$this->params['pdf']->Cell(30,5,$subject_performance[$i]['grade'],1,0);
				$this->params['pdf']->Ln();
			}

			// display aggregate grade
			$this->params['pdf']->Ln(5);
			$this->params['pdf']->SetFont('Times','B',14);
			$this->params['pdf']->SetTextColor(0,0,0);
			$this->params['pdf']->Cell(40,5,'Aggregate Grade: ',0,0,'L');
			$this->params['pdf']->SetFont('Times','B',14);
			$this->params['pdf']->SetTextColor(184,134,11);
			$this->params['pdf']->Cell(100,5,$aggregate_grade,0,0,'L');
			$this->params['pdf']->SetTextColor(0,0,0);
			$this->params['pdf']->Ln();

			// display key to grading scale and analysed exams
			if ($this->get_grading_scale($admission, $session) == TRUE) {
				$data = $this->get_grading_scale($admission, $session)['data'];
				$this->display_grading_scale($data);
			}

		}else{ die("<strong>Error:</strong>&nbsp".$this->student_performance($admission, $this->params['session'])['message']);}
		$this->display_signatories();
		$this->add_endnote('This transcript is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_sessionwise_analysis_report_content($curriculum){
		global $conn;
		$exambody = $curriculum['code'];
		
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading('General Performance Analysis Summary');
		$this->params['pdf']->SetFont('Times','B',12);
		$this->params['pdf']->Cell(190,5,$curriculum['description'].' ('.$curriculum['code'].')',0,0,'C');

		$sql = "SELECT DISTINCT initial, grade, grade_value, min_mark, max_mark FROM grading WHERE curriculum = '$exambody' ORDER BY grade_value ASC";
		if ($conn->numRows($sql)>=1) {
			$grades = $conn->readData_array($sql);
			$this->params['pdf']->Ln(10);
			$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
			$this->params['pdf']->SetTextColor(0,0,0);	
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(10,5,'S/N',1,0);
			$this->params['pdf']->Cell(30,5,'Term Session',1,0);
			$this->params['pdf']->Cell(15,5,'T.Entry',1,0);
			$this->params['pdf']->SetFont('Times', 'B', 8);
			$cell_width = 105 / sizeof($grades);
			foreach ($grades as $key => $grade) { $this->params['pdf']->Cell($cell_width,5,$grade['initial'].' '.$grade['grade_value'],1,0); }
			$this->params['pdf']->Cell(15,5,'C.R.N.M',1,0);
			$this->params['pdf']->Cell(15,5,'Pass Rate',1,0);
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Ln();

			$sql = "SELECT mark.session, mark.year, session.sn, session.opening_date, session.closing_date, session.term_no FROM mark INNER JOIN session ON mark.session = session.term_name AND mark.year = session.year INNER JOIN course ON course.examined_by = '$exambody' GROUP BY mark.session, mark.year ORDER BY mark.year DESC, mark.session DESC";
			if ($conn->numRows($sql)>=1) {
				$result = $conn->readData_array($sql); $serial = 1;
				foreach ($result as $key => $term_session) {
					$term = $term_session['session'];
					$year = $term_session['year'];
					$adms = array();
					$session = array("term"=>$term_session['session'], "year"=>$term_session['year'], "opening_date"=>$term_session['opening_date'], "closing_date"=>$term_session['closing_date'], "term_no"=>$term_session['term_no']);
					$sql = "SELECT DISTINCT(mark.adm) AS adm FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON department.dept_code = course.department WHERE student.status = 'Active' AND course.examined_by = '$exambody' AND mark.session = '$term' AND mark.year = '$year' ORDER BY mark.course ASC, mark.level DESC, student.class DESC, mark.adm ASC ";
					if ($conn->numRows($sql)>=1) {
						for ($i=0; $i < $conn->numRows($sql); $i++) { 
							$adms[] = $conn->readData_array($sql)[$i]['adm'];
						}$_SESSION['admissions'] = $adms;
					}
					$this->params['pdf']->Cell(10,5,$serial++,1,0);
					$this->params['pdf']->Cell(30,5,$term_session['session'].' '.$term_session['year'],1,0);
					$this->params['pdf']->Cell(15,5,$conn->numRows($sql),1,0);
					foreach ($grades as $key => $grade) { $this->params['pdf']->Cell($cell_width,5,$this->grade_count($session, $grade['grade']),1,0); }
					$this->params['pdf']->Cell(15,5,$this->grade_count($session, 'C.R.N.M'),1,0);
					$this->params['pdf']->Cell(15,5,'',1,0);
					$this->params['pdf']->Ln();
				}
			}
		}
		
		$this->display_signatories();
		$this->add_endnote('This sessionwise analysis report is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_departmental_analysis_report_content($curriculum){
		global $conn; $dept = array();
		$exambody = $curriculum['code'];
				
		if($_SESSION['user']['roll'] == "admin") {

			$this->params['pdf']->SetFont('Times', 'B', 12);
			$this->params['pdf']->Cell(280,5,'MINISTRY OF EDUCATION',0,0,'C'); $this->params['pdf']->Ln();
			$this->params['pdf']->Cell(280,5,'STATE DEPARTMENT OF VOCATIONAL AND TECHNICAL TRAINING',0,0,'C'); $this->params['pdf']->Ln();
			$this->params['pdf']->SetFont('Times', 'B', 18);
			$this->params['pdf']->Cell(280,5,strtoupper($this->params['schdata']['inst_name']),0,0,'C'); $this->params['pdf']->Ln();
			$this->params['pdf']->SetFont('Times', 'B', 15);
			$this->params['pdf']->Cell(280,5,"Tel. ".$this->params['schdata']['tel1']." Or ".$this->params['schdata']['tel2']." ".$this->params['schdata']['address'],0,0,'C'); $this->params['pdf']->Ln();
			$this->params['pdf']->SetFont('Times', 'B', 12);
			$this->params['pdf']->Cell(280,5,"Email. ".$this->params['schdata']['email1']." Or ".$this->params['schdata']['email2'],0,0,'C');  $this->params['pdf']->Ln();
			$this->params['pdf']->Cell(280,5,"Website: ".$this->params['schdata']['website'],0,0,'C'); $this->params['pdf']->Ln();
			$this->params['pdf']->Ln(7);

			$this->params['pdf']->SetFont('Times', 'B', 13);
			$this->params['pdf']->SetTextColor(184,134,11);
			$this->params['pdf']->Cell(280,5,'Departmental Performance Analysis Summary',0,0,'C');
			$this->params['pdf']->Ln();
			$this->params['pdf']->SetTextColor(0,0,0);
			$this->params['pdf']->SetFont('Times', 'B', 14);
			$this->params['pdf']->Cell(280,5,$curriculum['description'].' ('.$curriculum['code'].')',0,0,'C');
			
			$this->params['pdf']->Ln(7);

			$sql = "SELECT DISTINCT initial, grade, grade_value, min_mark, max_mark FROM grading WHERE curriculum = '$exambody' ORDER BY grade_value ASC";
			if ($conn->numRows($sql)>=1) { $grades = $conn->readData_array($sql); }

			$exam_sessions = "SELECT mark.session, mark.year, session.sn, session.opening_date, session.closing_date, session.term_no FROM mark INNER JOIN session ON mark.session = session.term_name AND mark.year = session.year INNER JOIN course ON course.examined_by = '$exambody' GROUP BY mark.session, mark.year ORDER BY mark.year DESC, mark.session DESC";

			if ($conn->numRows($exam_sessions)>0) {

				$result = $conn->readData_array($exam_sessions);
				foreach ($result as $key => $term_session) {
					$term = $term_session['session'];
					$year = $term_session['year'];
					$adms = array();
					$session = array("term"=>$term_session['session'], "year"=>$term_session['year'], "opening_date"=>$term_session['opening_date'], "closing_date"=>$term_session['closing_date'], "term_no"=>$term_session['term_no']);

					$this->params['pdf']->SetFont('Times', 'B', 12);
					$this->params['pdf']->Cell(280,5,$term." ".$year." Analysis",0,0,'L');
					$this->params['pdf']->Ln();
					$this->params['pdf']->Ln(5);
					
					$serial = 1; $departments = [];
					if ($this->session_departments($session)['status'] == TRUE) {
						$departments[] = $this->session_departments($session)['data'];
						foreach ($departments as $key => $department) {
							$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
							$this->params['pdf']->SetTextColor(0,0,0);	
							$this->params['pdf']->SetFont('Times', 'B', 10);
							$this->params['pdf']->Cell(280,5*$serial,$department['deptname'],1,0,'L');
							$this->params['pdf']->Ln();
							$this->params['pdf']->Cell(10,5,'S/N',1,0);
							$this->params['pdf']->Cell(105,5,'Course Title',1,0);
							$this->params['pdf']->Cell(15,5,'T.Entry',1,0);
							$this->params['pdf']->SetFont('Times', 'B', 8);
							$cell_width = 100 / sizeof($grades);
							foreach ($grades as $key => $grade) { $this->params['pdf']->Cell($cell_width,5,$grade['initial'].' '.$grade['grade_value'],1,0); }
							$this->params['pdf']->Cell(15,5,'C.R.N.M',1,0);
							$this->params['pdf']->Cell(15,5,'Pass Rate',1,0);
							$this->params['pdf']->Cell(20,5,'Remark',1,0);
							$this->params['pdf']->SetFont('Times', '', 10);
							$this->params['pdf']->Ln();
							
							if ($this->session_dept_courses($exambody, $department['deptcode'], $session)['status'] == TRUE) {
								$courses = [];
								$courses[] = $this->session_dept_courses($exambody, $department['deptcode'], $session)['data'];
								foreach ($courses as $key => $course_data) {
									$course = $course_data['course']; $level = $course_data['level'];

									$sql = "SELECT DISTINCT(mark.adm) AS adm FROM mark INNER JOIN student ON student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN department ON department.dept_code = course.department WHERE student.status = 'Active' AND mark.course = '$course' AND mark.level = '$level' AND mark.session = '$term' AND mark.year = '$year' ORDER BY student.class DESC, mark.adm ASC";
									if ($conn->numRows($sql)>=1) {
										for ($i=0; $i < $conn->numRows($sql); $i++) { 
											$adms[] = $conn->readData_array($sql)[$i]['adm'];
										}$_SESSION['admissions'] = $adms;
									}

									$this->params['pdf']->Cell(10,5,$key+1,1,0);
									$this->params['pdf']->Cell(105,5,$course_data['title'],1,0);
									$this->params['pdf']->Cell(15,5,$conn->numRows($sql),1,0);
									foreach ($grades as $key => $grade) { $this->params['pdf']->Cell($cell_width,5,$this->grade_count($session, $grade['grade']),1,0); }
									$this->params['pdf']->Cell(15,5,$this->grade_count($session, 'C.R.N.M'),1,0);
									$this->params['pdf']->Cell(15,5,'',1,0);
									$this->params['pdf']->Cell(20,5,'',1,0);
									$this->params['pdf']->Ln();
								}
							}
						}
					}
				}
			}
		}else if($_SESSION['user']['roll'] == "hod") {
			$dept = $_REQUEST['department'];
		}else{
			$response = array("status"=>"error", "message"=>$_SESSION['user']['roll']."s are not allowed to view this report");
		}
	}

	public function add_coursewise_analysis_report_content($course){
		// $this->add_letter_head(); $this->add_watermark();
		$this->set_heading($course['course_title'].' Performance Analysis Summary');
		$this->display_signatories();
		$this->add_endnote('This course-wise analysis report is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_classwise_analysis_report_content($class){
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading($class['description'].' Performance Analysis Summary');
		$this->display_signatories();
		$this->add_endnote('This class-wise analysis report is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_courseunitwise_analysis_report_content($unit){
		// $this->add_letter_head(); $this->add_watermark();
		$this->set_heading($unit['unitcode'].' Performance Analysis Summary');
		$this->display_signatories();
		$this->add_endnote('This course-unit-wise analysis report is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_passlist_content($department){
		global $conn; $year = $this->params['session']['year']; $term = $this->params['session']['term'];
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading('Passlist (Competent Students)');

		$deptcode = $department['deptcode'];
		$deptname = $department['deptname'];

		// Get students in this department
		$sql = "SELECT DISTINCT mark.adm, student.name, student.gender, student.course AS course, student.class, class.level AS std_level FROM mark INNER JOIN student on student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN class ON class.description = student.class INNER JOIN department ON department.dept_code = course.department WHERE department.dept_code = '$deptcode' AND mark.year='$year' AND mark.session = '$term' ";
		if($conn->numRows($sql)>=1){

			$admissions = array();

			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'TERM:                    _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.$term.' '.$year,0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);
			
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'DEPARTMENT:    _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.$deptname,0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);

			$this->params['pdf']->Ln();
			$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(10,5,'SN',1,0);
			$this->params['pdf']->Cell(20,5,'ADM NO',1,0);
			$this->params['pdf']->Cell(55,5,'STUDENT NAME',1,0,'L');
			$this->params['pdf']->Cell(25,5,'COURSE',1,0,'L');
			$this->params['pdf']->Cell(30,5,'CLASS',1,0,'L');
			$this->params['pdf']->Cell(30,5,'GRADE',1,0,'L');
			$this->params['pdf']->Cell(20,5,'SIGN',1,0,'L');
			$this->params['pdf']->Ln();
			$serial = 0;

			// Analysis for this student
			$rows = $conn->readData_array($sql); $aggregate_grade = "";
			$grades = array("Mastery", "Proficient", "Competent", "Distinction 1", "Distinction 2", "Credit 3", "Credit 4", "Pass 5", "Pass 6");

			for ($i=0; $i < sizeof($rows); $i++) {
				$adm = $rows[$i]['adm'];
				$name = $rows[$i]['name'];
				$course = $rows[$i]['course'];
				$class = $rows[$i]['class'];

				if ($this->student_performance($adm, $this->params['session'])['status'] == TRUE) {
					$aggregate_grade = $this->student_performance($adm, $this->params['session'])['data']['aggregate_grade'];
				}
				
				if (in_array($aggregate_grade, $grades)) {
					$serial++;
					$this->params['pdf']->SetFont('Times', '', 10);
					$this->params['pdf']->Cell(10,5,$serial,1,0);
					$this->params['pdf']->Cell(20,5,$adm,1,0);
					$this->params['pdf']->Cell(55,5,$name,1,0);
					$this->params['pdf']->Cell(25,5,$course,1,0);
					$this->params['pdf']->Cell(30,5,$class,1,0);
					$this->params['pdf']->Cell(30,5,$aggregate_grade,1,0);
					$this->params['pdf']->Cell(20,5,'',1,0);
					$this->params['pdf']->Ln();
				}
			}
			if ($serial == 0){
				$this->params['pdf']->Cell(190,5,'	No records found',1,0,'C'); $this->params['pdf']->Ln();
			}
			$this->params['pdf']->Ln();
			$this->display_signatories();
			$this->add_endnote('This passlist is system generated and therefore not valid without the school official stamp.');
			$this->add_stamp_holder();
		}
	}

	public function add_referlist_content($department){
		global $conn; $year = $this->params['session']['year']; $term = $this->params['session']['term'];
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading('Reffer List (Non-Competent Students)');

		$deptcode = $department['deptcode'];
		$deptname = $department['deptname'];

		// Get students in this department
		$sql = "SELECT DISTINCT mark.adm, student.name, student.gender, student.course AS course, student.class, class.level AS std_level FROM mark INNER JOIN student on student.adm = mark.adm INNER JOIN course ON course.course_code = mark.course AND course.course_level = mark.level INNER JOIN class ON class.description = student.class INNER JOIN department ON department.dept_code = course.department WHERE department.dept_code = '$deptcode' AND mark.year='$year' AND mark.session = '$term' ";
		if($conn->numRows($sql)>=1){

			$admissions = array();

			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'TERM:                    _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.$term.' '.$year,0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);
			
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'DEPARTMENT:    _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.$deptname,0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);

			$this->params['pdf']->Ln();
			$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(10,5,'SN',1,0);
			$this->params['pdf']->Cell(20,5,'ADM NO',1,0);
			$this->params['pdf']->Cell(55,5,'STUDENT NAME',1,0,'L');
			$this->params['pdf']->Cell(25,5,'COURSE',1,0,'L');
			$this->params['pdf']->Cell(30,5,'CLASS',1,0,'L');
			$this->params['pdf']->Cell(30,5,'GRADE',1,0,'L');
			$this->params['pdf']->Cell(20,5,'SIGN',1,0,'L');
			$this->params['pdf']->Ln();
			$serial = 0;

			// Analysis for this student
			$rows = $conn->readData_array($sql); $aggregate_grade = "";
			$grades = array("Not Yet Competent", "C.R.N.M", "Fail 7", "Fail 8");

			for ($i=0; $i < sizeof($rows); $i++) {
				$adm = $rows[$i]['adm'];
				$name = $rows[$i]['name'];
				$course = $rows[$i]['course'];
				$class = $rows[$i]['class'];

				if ($this->student_performance($adm, $this->params['session'])['status'] == TRUE) {
					$aggregate_grade = $this->student_performance($adm, $this->params['session'])['data']['aggregate_grade'];
				}
				
				if (in_array($aggregate_grade, $grades)) {
					$serial++;
					$this->params['pdf']->SetFont('Times', '', 10);
					$this->params['pdf']->Cell(10,5,$serial,1,0);
					$this->params['pdf']->Cell(20,5,$adm,1,0);
					$this->params['pdf']->Cell(55,5,$name,1,0);
					$this->params['pdf']->Cell(25,5,$course,1,0);
					$this->params['pdf']->Cell(30,5,$class,1,0);
					$this->params['pdf']->Cell(30,5,$aggregate_grade,1,0);
					$this->params['pdf']->Cell(20,5,'',1,0);
					$this->params['pdf']->Ln();
				}
			}
			if ($serial == 0){ $this->params['pdf']->Cell(190,5,'	No records found',1,0,'C'); $this->params['pdf']->Ln(); }
			$this->params['pdf']->Ln();
			$this->display_signatories();
			$this->add_endnote('This referlist is system generated and therefore not valid without the school official stamp.');
			$this->add_stamp_holder();
		}
	}

	public function add_marklist_content($class){
		global $conn; $year = $this->params['session']['year']; $term = $this->params['session']['term'];
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading($term.' '.$year.' '.$class[0].' Marklist');

			$this->params['pdf']->Ln();
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'DEPARTMENT:    _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.'',0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);
			
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'COURSE NAME:  _________________________________________________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(160,5,' '.''.' - ()',0,0,'L');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);
			
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'SUBJECT NAME: _______________________________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(100,5,' '.''.' - ()',0,0,'L');
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'MODULE/STAGE: ______________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(30,5,'  '.'',0,0,'C');
			$this->params['pdf']->Ln();
			$this->params['pdf']->Ln(2);

			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(30,5,'TRAINER:              ________________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(60,5,' '.'',0,0,'L');
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(10,5,'DATE: ______________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(30,5,'   '.'',0,0,'L');
			$this->params['pdf']->SetFont('Times', 'B', 10);
			$this->params['pdf']->Cell(10,5,'SIGN: __________________________',0,0,'L');
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Ln();

		$this->params['pdf']->Ln();
		$this->display_signatories();
		$this->add_endnote('This marklist is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_marksheet_content($class){
		global $conn; $year = $this->params['session']['year']; $term = $this->params['session']['term'];
		$this->add_letter_head(); $this->add_watermark();
		$this->set_heading($term.' '.$year.' '.$class[0].' Marksheet');

		$this->params['pdf']->Ln();
		$this->display_signatories();
		$this->add_endnote('This referlist is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_studentlist_content(){
		global $conn;
		$this->add_letter_head(); $this->add_watermark(); $this->set_heading('STUDENTS REPORT');

		$sql = "SELECT student.adm, student.name, student.gender, student.phone_no, CONCAT(student.course, '/', course_level.stage) AS course, student.class FROM student INNER JOIN course ON student.course = course.course_code AND student.level = course.course_level INNER JOIN class ON class.description = student.class INNER JOIN course_level ON course_level.description = student.level";
		if ($conn->numRows($sql) > 0) {
			$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
			$this->params['pdf']->SetFont('Times', 'B', 11);		
			$this->params['pdf']->Cell(15,5,'S/No',1,0);
			$this->params['pdf']->Cell(20,5,'Adm. No',1,0);
			$this->params['pdf']->Cell(60,5,'Student Name',1,0);
			$this->params['pdf']->Cell(20,5,'Gender',1,0);
			$this->params['pdf']->Cell(25,5,'Contact',1,0);
			$this->params['pdf']->Cell(20,5,'Course',1,0);
			$this->params['pdf']->Cell(30,5,'Class',1,0);
			$this->params['pdf']->Ln();
			$serial = 1;

			foreach ($conn->readData_array($sql) as $student) {
				$this->params['pdf']->SetFont('Times', '', 10);
				$this->params['pdf']->Cell(15,5,$serial,1,0,'L');
				$this->params['pdf']->Cell(20,5,$student['adm'],1,0,'L');
				$this->params['pdf']->Cell(60,5,$student['name'],1,0,'L');
				$this->params['pdf']->Cell(20,5,$student['gender'],1,0,'L');
				$this->params['pdf']->Cell(25,5,$student['phone_no'],1,0,'L');
				$this->params['pdf']->Cell(20,5,$student['course'],1,0,'L');
				$this->params['pdf']->SetFont('Times', '', 8);
				$this->params['pdf']->Cell(30,5,$student['class'],1,0,'L');
				$serial++;
				$this->params['pdf']->Ln();
				$this->params['pdf']->SetFont('Times', '', 10);
			}
		}
		$this->display_signatories();
		$this->add_endnote('This student list is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function add_trainerlist_content(){
		global $conn;
		$this->add_letter_head(); $this->add_watermark(); $this->set_heading('TRAINERS REPORT');
		$sql = "SELECT DISTINCT trainer.trainer_id, trainer.sn, trainer.first_name, trainer.last_name, trainer.gender, trainer.email, trainer.phone_no, department.dept_name, department.abbreviation, empl_terms FROM trainer INNER JOIN employment_term ON employment_term.description = trainer.empl_terms INNER JOIN department ON department.dept_code = trainer.department ORDER BY trainer.trainer_id ASC, department.dept_name ASC, empl_terms DESC";
		$this->params['pdf']->SetLineStyle(array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(184,134,11)));
		$this->params['pdf']->SetFont('Times', 'B', 11);		
		$this->params['pdf']->Cell(10,5,'S/No',1,0);
		$this->params['pdf']->Cell(10,5,'Code',1,0);
		$this->params['pdf']->Cell(50,5,'Trainer Name',1,0);
		$this->params['pdf']->Cell(15,5,'Gender',1,0);
		$this->params['pdf']->Cell(25,5,'Contact',1,0);
		$this->params['pdf']->Cell(20,5,'Terms',1,0);
		$this->params['pdf']->Cell(65,5,'Department',1,0);
		$this->params['pdf']->Ln();
		if ($conn->numRows($sql) > 0) {
			
			$serial = 1;
			foreach ($conn->readData_array($sql) as $trainer) {
				$this->params['pdf']->SetFont('Times', '', 10);
				$this->params['pdf']->Cell(10,5,$serial,1,0,'L');
				$this->params['pdf']->Cell(10,5,$trainer['trainer_id'],1,0,'L');
				$this->params['pdf']->Cell(50,5,$trainer['first_name'].' '.$trainer['last_name'],1,0,'L');
				$this->params['pdf']->Cell(15,5,$trainer['gender'],1,0,'L');
				$this->params['pdf']->Cell(25,5,$trainer['phone_no'],1,0,'L');
				$this->params['pdf']->Cell(20,5,$trainer['empl_terms'],1,0,'L');
				$this->params['pdf']->Cell(65,5,$trainer['dept_name'],1,0,'L');
				$serial++;
				$this->params['pdf']->Ln();
			}
		}else{
			$this->params['pdf']->SetFont('Times', '', 10);
			$this->params['pdf']->Cell(195,5,'No trainer is currently registered on the system',1,0,'C');
		}
		$this->display_signatories();
		$this->add_endnote('This trainers list is system generated and therefore not valid without the school official stamp.');
		$this->add_stamp_holder();
	}

	public function define_file_name($name) { $this->rpt_name = $name; }

	public function create_transcript($admissions){
		$this->set_params($this->params);
		if ($this->exams($this->params['session'])['status'] == FALSE) { die("<strong>Error:</strong>&nbsp".$this->exams($this->params['session'])['message']);}
		foreach ($admissions as $admission) { $this->set_properties(); $this->params['pdf']->AddPage(); $this->add_transcript_content($admission, $this->params['session']); }
		$this->define_file_name('Academic Transcript.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_sessionwise_analysis_report() {
		global $conn;
		$this->set_params($this->params);
		$this->set_properties();
		$sql = "SELECT DISTINCT exam_body.code, exam_body.description FROM mark INNER JOIN course ON mark.course = course.course_code AND mark.level = course.course_level INNER JOIN exam_body ON course.examined_by = exam_body.code";
		if ($conn->numRows($sql)>=1) {
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $curriculum) {
				$this->params['pdf']->AddPage();
				$this->add_sessionwise_analysis_report_content($curriculum);
			}
		}	
		$this->define_file_name('Session Performance Analysis Report.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_departmental_analysis_report() {
		global $conn;
		$this->set_params($this->params);
		$this->set_properties();
		$sql = "SELECT DISTINCT exam_body.code, exam_body.description FROM mark INNER JOIN course ON mark.course = course.course_code AND mark.level = course.course_level INNER JOIN exam_body ON course.examined_by = exam_body.code";
		if ($conn->numRows($sql)>=1) {
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $curriculum) {
				$this->params['pdf']->AddPage();
				$this->add_departmental_analysis_report_content($curriculum);
			}
		}
		$this->define_file_name('Departmental Performance Analysis Report.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_coursewise_analysis_report() {
		global $conn;
		$this->set_params($this->params);
		$this->set_properties();
		$sql = "SELECT DISTINCT mark.course, course.course_name FROM mark INNER JOIN course ON mark.course = course.course_code AND mark.level = course.course_level INNER JOIN exam_body ON course.examined_by = exam_body.code";
		if ($conn->numRows($sql)>=1) {
			$result = $conn->readData_array($sql);
			foreach ($result as $key => $course) {
				$this->params['pdf']->AddPage();
				$this->add_coursewise_analysis_report_content($course);
			}
		}
		$this->define_file_name('Coursewise Performance Analysis Report.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_classwise_analysis_report() {
		$this->set_params($this->params);
		$this->set_properties();
		$this->params['pdf']->AddPage();
		$this->add_classwise_analysis_report_content($class = null);
		$this->define_file_name('Classwise Performance Analysis Report.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_courseunitwise_analysis_report() {
		$this->set_params($this->params);
		$this->set_properties();
		$this->params['pdf']->AddPage();
		$this->add_courseunitwise_analysis_report_content($unit = null);
		$this->define_file_name('Course Unitwise Performance Analysis Report.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_passlist($departments){
		$this->set_params($this->params);
		if ($this->exams($this->params['session'])['status'] == FALSE) { die("<strong>Error:</strong>&nbsp".$this->exams($this->params['session'])['message']);}
		foreach ($departments as $department) { $this->set_properties(); $this->params['pdf']->AddPage(); $this->add_passlist_content($department); }
		$this->define_file_name('Passlist.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_refferlist($departments){
		$this->set_params($this->params);
		if ($this->exams($this->params['session'])['status'] == FALSE) { die("<strong>Error:</strong>&nbsp".$this->exams($this->params['session'])['message']);}
		foreach ($departments as $department) { $this->set_properties(); $this->params['pdf']->AddPage(); $this->add_referlist_content($department); }
		$this->define_file_name('Refferlist.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_studentlist(){
		$this->set_params($this->params);
		$this->set_properties();
		$this->params['pdf']->AddPage();
		$this->add_studentlist_content();
		$this->define_file_name('Registered Students.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_trainerlist(){
		$this->set_params($this->params);
		$this->set_properties();
		$this->params['pdf']->AddPage();
		$this->add_trainerlist_content();
		$this->define_file_name('Registered Trainers.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_marklist($classes){
		$this->set_params($this->params);
		if ($this->exams($this->params['session'])['status'] == FALSE) { die("<strong>Error:</strong>&nbsp".$this->exams($this->params['session'])['message']);}
		for($i=0; $i<sizeof($classes); $i++) { $this->set_properties(); $this->params['pdf']->AddPage(); $this->add_marklist_content($classes[$i]); }
		$this->define_file_name('Marklist.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function create_marksheet($classes){
		$this->set_params($this->params);
		if ($this->exams($this->params['session'])['status'] == FALSE) { die("<strong>Error:</strong>&nbsp".$this->exams($this->params['session'])['message']);}
		for($i=0; $i<sizeof($classes); $i++) { $this->set_properties(); $this->params['pdf']->AddPage(); $this->add_marksheet_content($classes[$i]); }
		$this->define_file_name('Marksheet.pdf');
		$this->params['pdf']->Output($this->rpt_name);
	}

	public function unknown($report){ die("<strong>Error:</strong>&nbsp$report could not be found"); }

	public function render($report){
		switch ($report) {
			case 'transcript': $this->create_transcript($this->get_adm_numbers()); break;
			case 'passlist':
				if ($this->get_departments()['status'] == TRUE) {
					$this->create_passlist($this->get_departments()['data']);
				}else{echo $this->get_departments()['message'];}
				break;
			case 'refferlist':
				if ($this->get_departments()['status'] == TRUE) {
					$this->create_refferlist($this->get_departments()['data']);
				}else{echo $this->get_departments()['message'];}
				break;
			case 'studentlist': $this->create_studentlist(); break;
			case 'trainerlist': $this->create_trainerlist(); break;
			case 'sessionwise_analysis_report': $this->create_sessionwise_analysis_report(); break;
			case 'departmental_analysis_report': $this->create_departmental_analysis_report(); break;
			case 'coursewise_analysis_report': $this->create_coursewise_analysis_report(); break;
			case 'classwise_analysis_report': $this->create_classwise_analysis_report(); break;
			case 'courseunitwise_analysis_report': $this->create_courseunitwise_analysis_report(); break;
			case 'marklist': $this->create_marklist($_SESSION['classes']); break;
			case 'marksheet': $this->create_marksheet($_SESSION['classes']); break;
			default: $this->unknown($report); break;
		}
	}
}
?>