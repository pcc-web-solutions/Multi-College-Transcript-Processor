<?php 
include "inc/select.php";
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Modals</title>
</head>
<body>
<div class="modal fade" id="newStudent">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Student</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewStudent" autocomplete="off">
					<div class="form-group">
						<label>Course: </label>
						<select name="std_course" class="form-control select2">
							<option value="">--choose--</option>
							<?php for ($i=0; $i < sizeof($courses); $i++) { 
								echo "<option value='".$courses[$i]['course_code']."' data-extra='".$courses[$i]['course_level']."'>".$courses[$i]['course_name']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Stage / Level:<sup class="text-danger">*</sup></label>
						<input type="text" name="std_level" class="form-control form-control-sm form-control-border border-width-1" readonly>
					</div>
					<div class="form-group">
						<label>Intake: </label>
						<select name="std_intake" class="form-control-sm form-control">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($intake); $i++) { 
								echo "<option value='".$intake[$i]['abbrev']."'>".$intake[$i]['int_name']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Admission Number:<sup class="text-danger">*</sup></label>
						<input type="text" name="std_adm" class="form-control form-control-sm form-control-border border-width-1" placeholder="25436 or DICT/23J">
					</div>
					<div class="form-group">
						<label>Full Name:<sup class="text-danger">*</sup><small>as it appears on birth-certificate</small></label>
						<input type="text" name="std_name" class="form-control form-control-sm form-control-border border-width-1" placeholder="Musee Makwa Abiud">
					</div>
					<div class="form-group">
						<label>Gender:<sup class="text-danger">*</sup></label>
						<select name="std_gender" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="Male">Male</option>
							<option value="Female">Female</option>
						</select>
					</div>
					<div class="form-group">
						<label>Date of Birth:<sup class="text-danger">*</sup></label>
						<input type="date" name="std_dob" class="form-control form-control-sm form-control-border border-width-1">
					</div>
					<div class="form-group">
						<label>Date of Admission:<sup class="text-danger">*</sup></label>
						<input type="date" name="std_doa" class="form-control form-control-sm form-control-border border-width-1">
					</div>
					<div class="form-group">
						<label>Email Address:<sup class="text-danger">*</sup></label>
						<input type="std_email" name="std_email" class="form-control form-control-sm form-control-border border-width-1" placeholder="abiud@gmail.com">
					</div>
					<div class="form-group">
						<label>Identity Number (ID No):<sup class="text-danger">*</sup></label>
						<input type="number" name="std_idno" class="form-control form-control-sm form-control-border border-width-1" placeholder="22334433">
					</div>
					<div class="form-group">
						<label>Phone Number:<sup class="text-danger">*</sup></label>
						<input type="number" name="std_contact" class="form-control form-control-sm form-control-border border-width-1" placeholder="0741915943">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveStudent" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(function(){
		//Initialize Select2 Elements
		$('.select2').select2()

		//Initialize Select2 Elements
		$('.select2bs4').select2({
		theme: 'bootstrap4'
		})
	})
</script>
</body>

</html>