<?php
require "inc/modals.php";

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<body>
   
	<div class="card card-info card-outline">
		<div class="card-header">
			<span class="card-title">
				<button type="button" class="btn-sm btn-info btn-flat" data-toggle="modal"  onclick="showModal('#newDepartment'); initSelect2('#newDepartment')" >
					<i class="fa fa-plus"></i>&nbsp New Department
				</button>

				<button type="button" class="btn-sm btn-success btn-flat" onclick="refresh('assign_hod.php')" >
					<i class="fa fa-refresh"></i>&nbsp Refresh list
				</button>
			</span>
		</div>
		<div class="card-body">
			<form id="frmAssignHODs">
				<div class="row">
					<div class="col-md-3" style="margin-bottom: 10px;">
						<label>Department Name:</label>
						<div class="form-group">
							<select class="form-control form-control-sm" id="department" name="department">
								<option value="">--choose department--</option>
								<?php
									foreach ($depts as $dept) {
										echo "<option value=" .$dept['dept_code']. "> ".strtoupper($dept['dept_name'])." </option>";
									}
								?>
							</select>
						</div>	
					</div>
					<div class="col-md-3" style="margin-bottom: 10px;">
						<label>HOD Name:</label>
						<div class="form-group">
							<select class="form-control form-control-sm" id="hod_name" name="hod_name">
								<option value="">--choose trainer--</option>
							</select>
						</div>	
					</div>
					<div class="col-md-3" style="margin-bottom: 10px;">
						<div class="form-group">
							<label>Acting as the?</label>
							<select class="form-control form-control-sm" id="hod_roll" name="hod_roll">
								<option value="">--choose hod roll--</option>
								<option value="main">Main HOD</option>
								<option value="assistant">Assistant</option>
							</select>
						</div>	
					</div>
					<div class="col-md-3" style="margin-bottom: 10px;">
						<label>Action:</label>
						<div class="form-group">
							<button type="submit" class="btn-sm btn-primary btn-block float-right" id="setDeptHOD" name="setDeptHOD"><i class="fa fa-save"></i>&nbsp Click here to assign</button>
						</div>
					</div>
				</div>
			</form>
			<hr style="margin: 2px auto;">
			<table id="tbldepartment" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
		<thead>
			<tr style="height: 40px;">
				<th>#</th>
				<th>Code</th>
				<th>Department Name</th>
				<th>H.O.D Name</th>
				<th>Roll</th>
				<th>Delete</th>
				<th>Change</th>
			</tr>
		</thead>
		<tbody id="dept_records">
		<?php 
		$response = get_dept_hods(); $count=1;
		if($response['numrows'] > 0){
			foreach ($response['data'] as $row) { $sn = $row['sn']; ?>
				<tr>
					<td><?php echo $count ?></td>
					<td><?php echo $row['department'] ?></td>
					<td><?php echo $row['dept_name'] ?></td>
					<td><?php echo $row['first_name']." ".$row['last_name'] ?></td>
					<td><?php echo $row['hod_roll'] ?></td>
					<td><button type='button' class='btn-xs btn-flat btn-danger' class='delete' onclick="deleteRecord(this,'delete','department_hod','sn','<?php echo $sn ?>')"><i class='fa fa-trash'></i> Delete</button></td>
					<td><button type='button' class='btn-xs btn-flat btn-info' class='change_hod'><i class='fa fa-refresh'></i>&nbspChange</button></td>
				</tr>
		<?php $count++; } }?>
		</tbody>
	</table>
		</div>
	</div>
<script type="text/javascript" src="../inc/save.js"></script>
<script>
$(document).ready(function(){
	$('#department').on("change", function(e){
		e.preventDefault();
		var department = $('#department').children("option:selected").val();
		$.ajax({
			url:'../inc/request.php',
			method: 'post',
			data: {request:'trainerlist_per_department', dept:department},
			dataType: 'json',
			success: function(response){
				var len = response.length;
                $('#hod_name').empty();
				for( var i = 0; i < len; i++){
                    var trainer_id = response[i]['trainer_code'];
                    var trainer_name = response[i]['trainer_name'];
                    $('#hod_name').append("<option value='"+trainer_id+"'>"+trainer_name+"</option>");
                }
			}
		});		
	});
	$('#setDeptHOD').click(function(){
		assignDeptHOD();
	});
});
</script>

</body>
<script type="text/javascript">
	$(function(){
		$("#tbldepartment").DataTable({
		  "responsive": false, "lengthChange": true, "autoWidth": true
		}).buttons().container().appendTo('#tbldepartment_wrapper .col-md-6:eq(0)');
	})
</script>
</html>