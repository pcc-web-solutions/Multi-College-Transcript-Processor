<?php
session_start();
require "server.php";

$response = [];

function no_request(){ echo json_encode(array("status"=>"error", "message"=>"No request sent to server!")); }

function unknown_request(){ echo json_encode(array("status"=>"error", "message"=>"Unknown request sent to server!")); }

function unable_to_handle(){ echo json_encode(array("status"=>"error", "message"=>"Unable to handle request")); }

function register_user(){
	global $response; $_SESSION['response'] = NULL;
	!empty($_REQUEST['institution'])? $db = $_REQUEST['institution'] : $db = NULL;
	$conn = new DBController($db);
	!empty($_REQUEST['adm'])?$username = $conn->cleanData($_REQUEST['adm']):$username = NULL;
	!empty($_REQUEST['newpass'])?$password = password_hash($conn->cleanData($_REQUEST['newpass']), PASSWORD_DEFAULT):$password = NULL;
	$userid = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'),0,3);
	
	$sql = "SELECT * FROM student WHERE adm='$username' ";
	if ($conn->numRows($sql) > 0){
		$result = $conn->readData_array($sql);
		$adm = $result[0]['adm'];
		$name = $result[0]['name'];
		$gender = $result[0]['gender'];
		if(!empty($result[0]['profile_image'])) {$img_name = $result[0]['profile_image'];}
		else{$img_name = "user.jpg";}

		$sql = "SELECT userid FROM user WHERE username = '$adm'";
		if($conn->numRows($sql) === 0){
			$sql = "INSERT INTO user (userid, displayname, username, password, profile_image, roll, db, attempts, status) VALUES ('$userid','$name','$username','$password','$img_name','student','$db','4','0') ";
			$sn = $conn->executeInsert($sql);
			if(!empty($sn)){ $response = array("status" => TRUE, "alertType"=>"success", "icon"=>"info", "title"=>"Success", "message" => "Account created successfully"); $_SESSION['response'] = $response; }
			else{ $response = array("status" => FALSE, "message" => "Problem creating account"); }
		}else{ $response = array("status" => FALSE, "message" => "Account already exists"); }
	}else{ $response = array("status" => FALSE, "message" => "Admission number doesn't exist"); }
	echo json_encode($response);
}

function login_user(){
	global $main, $response;
	$userdb = '';  $_SESSION['response'] = NULL; $_SESSION['activity'] = FALSE;
	!empty($_REQUEST['code'])?$code = $_REQUEST['code']:$code = NULL;
	!empty($_REQUEST['username'])?$username = $_REQUEST['username']:$username = NULL;
	!empty($_REQUEST['password'])?$password = $_REQUEST['password']:$password = NULL;

	$checklicense = $main->checkLicense($code);

	if($checklicense['status'] == "success"){
		$user = new User($username, $password);
		$db = $checklicense['db'];
		$conn = new DBController($db);
		$feedback = $user->exists($db);
		if($feedback == true){
			$userDetails = $user->getUserDetails($db);
			if($userDetails[0] != ""){
				$accountHealth = $user->accountHealth( $userDetails[0]['status'], $userDetails[0]['attempts'] );
				if($accountHealth === TRUE){
					$userid = $userDetails[0]['userid']; $password = $userDetails[0]['pass'];
					$attempts = $userDetails[0]['attempts']; $db = $userDetails[0]['database'];
					$pass_state = $user->verifyPassword($db, $userid, $password, $attempts);
					if($pass_state === TRUE){
						$loginstatus = $user->login($userDetails[0], $db);
						if ($loginstatus != TRUE) { $response = array("status" => "error", "message" => "login error"); }
						else{ $response = array("status" => "success", "redirect" => $loginstatus); $_SESSION['activity'] = TRUE; }
					}else{ $response = array("status" => "error", "message" => $pass_state); }
				}else{ $response = array("status" => "error", "message" => $accountHealth); }
			}else{ $response = array("status" => "error", "message" => "Error retrieving your details"); }
		}else{ $response = array("status" => "error", "message" => "Username does not exist"); }
	} else{ $response = array("status"=>"error", "message"=>$checklicense['message']); }
	echo json_encode($response);
}

function login_sadmin(){
	global $main_db, $response; 
	$_SESSION['response'] = NULL; $_SESSION['activity'] = FALSE;
	!empty($_REQUEST['username'])?$username = $_REQUEST['username']:$username = NULL;
	!empty($_REQUEST['password'])?$password = $_REQUEST['password']:$password = NULL;

	$user = new User($username, $password);
	$conn = new DBController($main_db);
	$feedback = $user->exists($main_db);
	if($feedback == true){
		$userDetails = $user->getUserDetails($main_db);
		if($userDetails[0] != ""){
			$accountHealth = $user->accountHealth( $userDetails[0]['status'], $userDetails[0]['attempts'] );
			if($accountHealth === TRUE){
				$userid = $userDetails[0]['userid']; $password = $userDetails[0]['pass'];
				$attempts = $userDetails[0]['attempts']; $main_db = $userDetails[0]['database'];
				$pass_state = $user->verifyPassword($main_db, $userid, $password, $attempts);
				if($pass_state === TRUE){
					$loginstatus = $user->login($userDetails[0], $main_db);
					if ($loginstatus != TRUE) { $response = array("status" => "error", "message" => "login error"); }
					else{ $response = array("status" => "success", "redirect" => $loginstatus); $_SESSION['activity'] = TRUE; }
				}else{ $response = array("status" => "error", "message" => $pass_state); }
			}else{ $response = array("status" => "error", "message" => $accountHealth); }
		}else{ $response = array("status" => "error", "message" => "Error retrieving your details"); }
	}else{ $response = array("status" => "error", "message" => "Username does not exist"); }
	echo json_encode($response);
}

function retrieve_session(){
	global $response; $_SESSION['activity'] = FALSE;
	!empty($_REQUEST['password'])?$password = $_REQUEST['password']:$password = NULL;
	if(!isset($_SESSION['user'])){
		header("location: ../../user/login.php");
		exit();
	}
	$user = new User($_SESSION['user']['username'], $password);
	$db = $_SESSION['user']['database'];
	$conn = new DBController($db);
	$feedback = $user->exists($db);
	if($feedback == true){
		$userDetails = $user->getUserDetails($db);
		if($userDetails[0] != ""){
			$accountHealth = $user->accountHealth( $userDetails[0]['status'], $userDetails[0]['attempts'] );
			if($accountHealth === TRUE){
				$userid = $userDetails[0]['userid']; $password = $userDetails[0]['pass'];
				$attempts = $userDetails[0]['attempts']; $db = $userDetails[0]['database'];
				$pass_state = $user->verifyPassword($db, $userid, $password, $attempts);
				if($pass_state === TRUE){
					$loginstatus = $user->login($userDetails[0], $db);
					if ($loginstatus != TRUE) { $response = array("status" => "error", "message" => "login error"); }
					else{ $response = array("status" => "success", "redirect" => $loginstatus); $_SESSION['activity'] = TRUE; }
				}else{ $response = array("status" => "error", "message" => $pass_state); }
			}else{ $response = array("status" => "error", "message" => $accountHealth); }
		}else{ $response = array("status" => "error", "message" => "Error retrieving your details"); }
	}else{ $response = array("status" => "error", "message" => "Username does not exist"); }
	echo json_encode($response);
}

function request_new_password(){
	global $main, $response;
	$_SESSION['activity'] = FALSE; $_SESSION['response'] = NULL;
	!empty($_REQUEST['code'])?$code = $_REQUEST['code']:$code = NULL;
	!empty($_REQUEST['username'])?$username = $_REQUEST['username']:$username = NULL;

	$checklicense = $main->checkLicense($code);

	if($checklicense['status'] == "success"){
		$db = $checklicense['db'];
		$conn = new DBController($db);

		$sql = "SELECT userid, username, password FROM user WHERE username = '$username' ";
		if ($conn->numRows($sql)>=1) {
			$password = $conn->readData_array($sql)[0]['password'];
			$_SESSION['activity'] = TRUE;
			$response = array("status"=>"success", "redirect" => "../user/recover_password.php", "code"=> $code,"username" => $username, "password" => $password, "alertType"=>"success", "icon"=>"info", "title"=>"Success","message"=>"You are only one step a way from your new password, recover your password now!"); $_SESSION['response'] = $response;
		}else{ $response = array("status"=>"error", "message" => "Username does not exist"); }
	}else{ $response = array("status"=>"error", "message"=>$checklicense['message']); }
	echo json_encode($response);
}

function change_password(){
	global $main, $response; $_SESSION['response'] = NULL; 
	!empty($_REQUEST['code'])?$code = $_REQUEST['code']:$code = NULL;
	$checklicense = $main->checkLicense($code);

	if($checklicense['status'] == "success"){
		$db = $checklicense['db'];
		$conn = new DBController($db);

		!empty($_REQUEST['username'])?$username = $conn->cleanData($_REQUEST['username']):$username = NULL;
		!empty($_REQUEST['old_password'])?$old_password = $_REQUEST['old_password']:$old_password = NULL;
		!empty($_REQUEST['new_password'])?$new_password = password_hash($_REQUEST['new_password'], PASSWORD_DEFAULT):$new_password = NULL;

		if (password_verify($new_password, $old_password) != TRUE) {
			$sql = "UPDATE user SET password = '$new_password', attempts = '4' WHERE username = '$username' ";
			if ( $conn->executeUpdate($sql) == TRUE) {
				$response = array("status"=>"success", "redirect" => "../user/login.php", "alertType"=>"success", "icon"=>"info", "title"=>"Success", "message" => "Your account has been successfully reset. You can login now!"); $_SESSION['response'] = $response;
			}else{ $response = array("status"=>"error", "message" => "An error occured while resetting your password"); }
		}else{ $response = array("status"=>"error", "message" => "You entered an old password"); }		
	}else{ $response = array("status"=>"error", "message"=>$checklicense['message']); }
	echo json_encode($response);
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
	if (isset($_POST['userRegistration'])) { register_user(); exit(); }
	if (isset($_POST['sadminLogin'])) { login_sadmin(); exit(); }
	if (isset($_POST['userLogin'])) { login_user(); exit(); }
	if (isset($_POST['retrieveSession'])) { retrieve_session(); exit(); }
	if (isset($_POST['ReqNewPassword'])) { request_new_password(); exit(); }
	if (isset($_POST['ChangePassword'])) { change_password(); exit(); }
}else{ unable_to_handle(); }
?>