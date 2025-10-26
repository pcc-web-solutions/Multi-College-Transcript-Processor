<?php
function uploadImage($logoFile, $allowedExt, $maxSize, $maxWidth, $maxHeight, $targetDir, $suggestedLogoName){
	$fileinfo = getimagesize($logoFile);
	$width = $fileinfo[0]; $height = $fileinfo[1]; $size = $_FILES['txtlogo']['size'];

	$file_extention = pathinfo($logoFile);

	if (!file_exists($logoFile)) {
		$response = array("status"=>"error", "message"=>"Choose an image to upload");
	}
	else if(! in_array($file_extention, $allowedExt)){
		$response = array("status"=>"error", "message"=>"Only JPG, PNG and JPEG images are allowed");
	}
	else if ($size > $maxSize) {
		$response = array("status"=>"error", "message"=>"Logo size should not exceed 2MBs");
	}
	else if ($width > $maxWidth || $height > $maxHeight) {
		$response = array("status"=>"error", "message"=>"Logo dimension should be within 300 x 200");
	}
	else{
		$newfilename = $suggestedLogoName.".".$file_extention;
		// $target = "../asset/dist/img/logos/".basename($_FILES['txtlogo']['name']);
		if (move_uploaded_file($newfilename, $target)) {
			$logoname = $_FILES['txtlogo']['tmp_name'];
			$sql = "SELECT inst_code FROM institution WHERE inst_code = '$inst_code'";
			
		}
		else{
			$response = array("status"=>"error", "message"=>"Problem uploading logo");
		}
	}
}
?>