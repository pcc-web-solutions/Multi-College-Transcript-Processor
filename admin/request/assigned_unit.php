<?php
include "inc/select.php";
?>
<html>
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="../inc/css/assign_units.css">
	</head>
	<script type="text/javascript">
		function unassign(obj){
			var selected_trainer = $('#trainer').children("option:selected").val();
			var selected_class = $('#class').children("option:selected").val();
			var selected_unit = $(obj).attr('class');

			if($(obj).prop("checked") == true){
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
			else if($(obj).prop("checked") == false){
				$.ajax({
		            url: 'request/delete_trainer_unit.php',
		            method: 'post',
		            data: {trainers:selected_trainer,classes:selected_class,unitchoice:selected_unit},
		            success:function(data){
		            	if(data == 'Success'){
		            		toastr.success(selected_unit+' unassigned successfully');
		            	}else{
		            		toastr.error(data);
		            	}
		            } 
		        });
			}
		}
	</script>
	<body>
		<?php
		if(isset($_POST['selected_course'])){
			if(isset($_POST['selected_class'])){
				$selected_course = $_POST["selected_course"];
				$selected_class = $_POST["selected_class"];
				$selected_trainer = $_POST["selected_trainer"];
				$selected_level = $_POST["selected_level"];

				$unit = array();

				$sql="SELECT trainer_unit.unit, unit.unit_title FROM trainer_unit INNER JOIN unit ON unit.unit_code = trainer_unit.unit WHERE course='$selected_course' AND class = '$selected_class' AND trainer = '$selected_trainer' ORDER BY trainer_unit.unit";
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
							$result = $conn->readData_array($sql);
								foreach ($result as $row) {
								$unit_code = $row['unit'];
								$unit_name = strtoupper($row['unit_title']); ?>
									<tr>
										<td><input type="checkbox" name="ass_unitchoice[]" class=<?php echo $unit_code; ?> onclick='unassign(this)' checked></input></center></td>
										<td><?php echo ++$sn; ?></td>
										<td><?php echo $unit_code; ?></td>
										<td><?php echo $unit_name; ?></td>
									</tr> 
							<?php } ?>
						</tbody>
					</table>
				<?php	
				exit();
				}
				exit();
			}
			else{
				echo "No class selected";
			}
		}
		?>	
	</body>
</html>