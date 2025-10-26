<?php
session_start();
if(isset($_SESSION['user'])){
  $roll = $_SESSION['user']['roll'];
  switch($roll){
    case "admin": header("location: admin/home.php"); break;
    case "hod": header("location: hod/home.php"); break;
    case "teacher": header("location: teacher/home.php"); break;
    case "student": header("location: student/home.php"); break;
    default: header("location: default.php");
  } 
}else{
  header("location: user/login.php");
}
header("location: user/login.php");
?>