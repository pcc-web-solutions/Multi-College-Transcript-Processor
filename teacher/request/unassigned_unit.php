<?php
session_start();	
include("../../inc/server.php");
$db = $_SESSION['user']['database'];
$conn = new DBController($db);
?>
<html>
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="../inc/css/assign_units.css">
	</head>
	<body>
	<?php
	if(isset($_POST['selected_trainer'])){
		if(isset($_POST['selected_course'])){
			if(isset($_POST['selected_class'])){
				$selected_course = $_POST["selected_course"];
				$selected_class = $_POST["selected_class"];
				$term = $_POST["curr_term"];
				$selected_trainer = $_POST["selected_trainer"];
				$selected_level = $_POST["selected_level"];
				$unit = array();
				$sql="SELECT DISTINCT unit_code, unit_title FROM unit INNER JOIN course ON course.course_code = unit.course INNER JOIN course_type ON course_type.code = course.course_type INNER JOIN course_level ON course_level.description = unit.level WHERE unit.course = '$selected_course' AND course_level.stage = '$selected_level' AND '$term' BETWEEN unit.ass_from AND unit.ass_to AND unit_code NOT IN (SELECT trainer_unit.unit FROM trainer_unit INNER JOIN unit ON unit.unit_code = trainer_unit.unit WHERE course='$selected_course' AND trainer_unit.class = '$selected_class' ORDER BY trainer_unit.unit) ORDER BY unit_code ASC";
				$numrows = $conn->numRows($sql);
				
			    if($numrows > 0){
					$sn = 0;
					?>
					<table class="table-striped text-nowrap">
						<thead>
							<tr> 
								<th><center>#</center></th> 
								<th>SN</th>	
								<th>UNIT CODE</th> 
								<th>UNIT NAME</th> 
							</tr>
						</thead>
						<tbody>
							<?php
							$unitsquery = $conn->readData_array($sql);
							foreach ($unitsquery as $row) {
								$unit_code = $row['unit_code'];
								$unit_name = strtoupper($row['unit_title']); ?>
								<tr>
									<td><center><input type="checkbox" name="unass_unitchoice[]" id=<?php echo $unit_code; ?> ></input></center></td>
									<td><?php echo ++$sn; ?></td>
									<td><?php echo $unit_code; ?></td>
									<td><?php echo $unit_name; ?></td>
								</tr> 
							<?php } ?>
						</tbody>
					</table>
				<?php	
				}
				else{
					echo 'No units';
					exit();
				}
			}
			else{
				echo "No class selected";
			}
		}
		else{
			echo "Unable to submit selected course";
			exit();
		}
	}
	else{
		echo "Trainer not selected";
	}
?>
<script type="text/javascript">
	$(document).ready(function(){
		$('input[type=checkbox]').click(function(){
			var selected_trainer = $('#trainer').children("option:selected").val();
			var selected_class = $('#class').children("option:selected").val();
			var selected_unit = $(this).attr('id');

			if($(this).prop("checked") == true){
				$.ajax({
		            url: 'request/save_trainer_unit.php',
		            method: 'post',
		            data: {trainers:selected_trainer,classes:selected_class,unitchoice:selected_unit},
		            success:function(data){
		            	if(data == 'Success'){
		            		toastr.success(selected_unit+' assigned successfully');
		            	}else{
		            		toastr.error(data);
		            	}
		            } 
		        });
			}
			else if($(this).prop("checked") == false){
				$.ajax({
		            url: 'request/delete_trainer_unit.php',
		            method: 'post',
		            data: {trainers:selected_trainer,classes:selected_class,unitchoice:selected_unit},
		            success:function(data){
		            	if(data == 'Success'){
		            		toastr.info(selected_unit+' unassigned successfully');
		            	}else{
		            		toastr.error(data);
		            	}
		            } 
		        });
			}
		});
	})
</script>
</body>
</html>