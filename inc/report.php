<?php
$letter_head = "../image/".$_SESSION['instimages']['letter_head'];
$watermark = "../image/".$_SESSION['instimages']['watermark'];
$stamp_holder = "../../asset/dist/img/logo/stamp-holder.jpg";
$schdata = $_SESSION['schdata'];

function generate_transcript($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"transcripts",
		"pdf_orientation"=>"portrait",
		"title"=>"Academic Transcript",
		"subject"=>"Transcript"
	));
	$file->render('transcript');
}

function generate_sessionwise_analysis_report($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Session Analysis Report",
		"pdf_orientation"=>"portrait",
		"title"=>"Session Analysis Report",
		"subject"=>"Session Analysis Report"
	));
	$file->render('sessionwise_analysis_report');
}

function generate_departmental_analysis_report($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A3"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"schdata"=>$schdata,
		"report_name"=>"Departmental Analysis Report",
		"pdf_orientation"=>"portrait",
		"title"=>"Departmental Analysis Report",
		"subject"=>"Departmental Analysis Report"
	));
	$file->render('departmental_analysis_report');
}

function generate_coursewise_analysis_report($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A3"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"schdata"=>$schdata,
		"report_name"=>"Course Analysis Report",
		"pdf_orientation"=>"portrait",
		"title"=>"Course Analysis Report",
		"subject"=>"Course Analysis Report"
	));
	$file->render('coursewise_analysis_report');
}

function generate_classwise_analysis_report($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Class Analysis Report",
		"pdf_orientation"=>"portrait",
		"title"=>"Class Analysis Report",
		"subject"=>"Class Analysis Report"
	));
	$file->render('classwise_analysis_report');
}

function generate_courseunitwise_analysis_report($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A3"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"schdata"=>$schdata,
		"report_name"=>"Course Unit Analysis Report",
		"pdf_orientation"=>"portrait",
		"title"=>"Course Unit Analysis Report",
		"subject"=>"Course Unit Analysis Report"
	));
	$file->render('courseunitwise_analysis_report');
}

function generate_passlist($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Pass list",
		"pdf_orientation"=>"portrait",
		"title"=>"Competent Trainees",
		"subject"=>"Passlist"
	));
	$file->render('passlist');
}

function generate_refferlist($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Reffer list",
		"pdf_orientation"=>"portrait",
		"title"=>"Incompetent Trainees",
		"subject"=>"Refferlist"
	));
	$file->render('refferlist');
}

function generate_studentlist(){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"trainees",
		"pdf_orientation"=>"portrait",
		"title"=>"Students",
		"subject"=>"Student Report"
	));
	$file->render('studentlist');
}

function generate_trainerlist(){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Trainers",
		"pdf_orientation"=>"portrait",
		"title"=>"Trainers",
		"subject"=>"Trainer Report"
	));
	$file->render('trainerlist');
}

function generate_marklist($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Marklist",
		"pdf_orientation"=>"portrait",
		"title"=>"Marklist",
		"subject"=>"marklist Report"
	));
	$file->render('marklist');
}

function generate_marksheet($session){
	global $letter_head, $watermark, $stamp_holder, $schdata;
	$file = new Report(array(
		"pdf" => $pdf = new TCPDF("P", "mm", "A4"),
		"session"=>$session,
		"letter_head"=>$letter_head,
		"watermark"=>$watermark,
		"stamp_holder"=>$stamp_holder,
		"report_name"=>"Marksheet",
		"pdf_orientation"=>"portrait",
		"title"=>"Marksheet",
		"subject"=>"Marksheet Report"
	));
	$file->render('marksheet');
}

?>