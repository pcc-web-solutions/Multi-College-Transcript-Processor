<?php
if($_SESSION['activity'] == FALSE ){
  header("location: ../../user/lockscreen.php");
  exit();
}

$user = $_SESSION['user'];
$userdb = $user['database'];

require "server.php";
$conn = new DBController($userdb); 

// Logged in user session
$userid = $user['userid'];
$sql = "SELECT * FROM user WHERE userid = '$userid'";
$fullname =  $conn->readData_array($sql)[0]['displayname'];

if($conn->currentSession()){
	$terminfo = $conn->currentSession();
	$sn = $terminfo['data']['sn'];
	$term = $terminfo['data']['term'];
	$year = $terminfo['data']['year'];
	$opening_date = $terminfo['data']['opening_date'];
	$closing_date = $terminfo['data']['closing_date'];
	$term_no = $terminfo['data']['term_no'];
}
else{
	$sn = NULL;
	$term = NULL;
	$year = NULL;
	$opening_date = NULL;
	$closing_date = NULL;
	$term_no = NULL;
}
?>