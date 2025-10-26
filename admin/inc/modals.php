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
<div class="modal fade" id="NewUser">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New User</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewUser" autocomplete="off">
					<div class="form-group">
						<label>User Roll: </label>
						<select name="userroll" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="hod">Head of Department</option>
							<option value="trainer">Trainer</option>
							<option value="student">Student</option>
						</select>
					</div>
					<div class="form-group">
						<label id="lblusertitle">Display Name:</label>
						<select name="displayname" class="form-control select2">
							<option value="">--choose--</option>
						</select>
					</div>
					<div class="form-group">
						<label>Alias: </label>
						<input type="text" name="alias" class="form-control form-control-sm form-control-border border-width-1" placeholder="aby">
					</div>
					
					<div class="form-group">
						<label>Create Password: </label>
						<input type="password" name="new_password" class="form-control form-control-sm form-control-border border-width-1" placeholder="Create a strong password">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveUser" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="newDepartment">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Department</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewDepartment" autocomplete="off">
					<div class="form-group">
						<label>Department Code: </label>
						<input type="number" name="deptcode" class="form-control form-control-sm form-control-border border-width-1" placeholder="100">
					</div>
					<div class="form-group">
						<label>Department Name: </label>
						<input type="text" name="deptname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Computing and Informatics">
					</div>
					<div class="form-group">
						<label>Abbreviation: </label>
						<input type="text" name="deptabbrev" class="form-control form-control-sm form-control-border border-width-1" placeholder="Computing and Informatics">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveDepartment" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="NewProgram">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Program</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewProgram" autocomplete="off">
					<div class="form-group">
						<label>Department: </label>
						<select name="c_dept" class="form-control select2">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($depts); $i++) { 
								echo "<option value='".$depts[$i]['dept_code']."'>".$depts[$i]['dept_name']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Course Code:<sup class="text-danger">*</sup></label>
						<input type="text" name="c_code" class="form-control form-control-sm form-control-border border-width-1" placeholder="2920">
					</div>
					<div class="form-group">
						<label>Course Type: </label>
						<select name="c_type" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($type); $i++) { 
								echo "<option value='".$type[$i]['code']."'>".$type[$i]['description']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Stage / Level: </label>
						<select name="c_level" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($level); $i++) { 
								echo "<option value='".$level[$i]['description']."'>".$level[$i]['description']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Examined By: </label>
						<select name="exambody" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($exambody); $i++) { 
								echo "<option value='".$exambody[$i]['code']."'>".$exambody[$i]['description']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Course Name: </label>
						<input type="text" name="c_title" class="form-control form-control-sm form-control-border border-width-1" placeholder="Diploma in Information and Communication Technology">
					</div>
					<div class="form-group">
						<label>Abbreviation: </label>
						<input type="text" name="c_abbrev" class="form-control form-control-sm form-control-border border-width-1" placeholder="DICT">
					</div>
					<div class="form-group">
						<label>No. of Terms: </label>
						<input type="number" name="no_terms" class="form-control form-control-sm form-control-border border-width-1" placeholder="6">
					</div>
					
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveCourse" >Save</button> 
				</form>
			</div>
			
		</div>
	</div>
</div>

<div class="modal fade" id="NewUnit">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Unit</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewUnit" autocomplete="off">
					<div class="form-group">
						<label>Course: </label>
						<select name="u_ccode" class="form-control select2">
							<option value="">--choose--</option>
							<option value="new">--New Course--</option>
							<?php for ($i=0; $i < sizeof($courses); $i++) { 
								echo "<option value='".$courses[$i]['course_code']."' data-extra='".$courses[$i]['course_level']."'>".$courses[$i]['course_name']."</option>";
							}?>
						</select>
					</div>
					<input type="hidden" name="u_clevel" value="">
					<div class="form-group">
						<label>Unit Code: </label>
						<input type="text" name="unitcode" class="form-control form-control-sm form-control-border border-width-1" placeholder="100">
					</div>
					<div class="form-group">
						<label>Unit Name: </label>
						<input type="text" name="unitname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Environmental Literacey">
					</div>
					<div class="form-group">
						<label>Category: </label>
						<select name="category" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<?php for ($i=0; $i < sizeof($unit_cat); $i++) { 
								echo "<option value='".$unit_cat[$i]['description']."'>".$unit_cat[$i]['description']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Duration: </label>
						<input type="number" name="duration" class="form-control form-control-sm form-control-border border-width-1" placeholder="120">
					</div>
					<div class="form-group">
						<label>Credit Factors: <small><strong class="text-muted">10% of total duration</strong></small></label>
						<input type="number" name="factors" class="form-control form-control-sm form-control-border border-width-1" placeholder="12">
					</div>
					<div class="form-group">
						<label>First Term of Assessment: </label>
						<select name="unit_assessed_from" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
						</select>
					</div>
					<div class="form-group">
						<label>Last Term of Assessment: </label>
						<select name="unit_assessed_to" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
						</select>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveUnit" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="newTrainer">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Trainer</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewTrainer" autocomplete="off">
					<div class="form-group">
						<label>Department:<sup class="text-danger">*</sup></label>
						<select name="tr_dept" class="form-control-sm select2">
							<option value="">--choose--</option>
							<?php for ($i=0; $i < sizeof($depts); $i++) { 
								echo "<option value='".$depts[$i]['dept_code']."'>".$depts[$i]['dept_name']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>First Name:<sup class="text-danger">*</sup></label>
						<input type="text" name="tr_fname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Abiud">
					</div>
					<div class="form-group">
						<label>Last Name:<sup class="text-danger">*</sup></label>
						<input type="text" name="tr_lname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Musee">
					</div>
					<div class="form-group">
						<label>Gender:<sup class="text-danger">*</sup></label>
						<select name="tr_gender" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="Male">Male</option>
							<option value="Female">Female</option>
						</select>
					</div>
					<div class="form-group">
						<label>Email Address:<sup class="text-danger">*</sup></label>
						<input type="email" name="tr_email" class="form-control form-control-sm form-control-border border-width-1" placeholder="abiud@gmail.com">
					</div>
					<div class="form-group">
						<label>Phone Number:<sup class="text-danger">*</sup></label>
						<input type="number" name="tr_contact" class="form-control form-control-sm form-control-border border-width-1" placeholder="0741915943">
					</div>
					<div class="form-group">
						<label>Employment Terms:<sup class="text-danger">*</sup></label>
						<select name="tr_emplterms" class="custom-select form-control form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<?php for ($i=0; $i < sizeof($empl_term); $i++) { 
								echo "<option value='".$empl_term[$i]['description']."'>".$empl_term[$i]['description']."</option>";
							}?>
						</select>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveTrainer" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="newClass">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Class</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewClass" autocomplete="off">
					<div class="form-group">
						<label>Course: </label>
						<select name="cl_course" class="form-control select2 form-control-sm">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($courses); $i++) { 
								echo "<option value='".$courses[$i]['course_code']."' data-extra='".$courses[$i]['stage']."'>".$courses[$i]['course_name']."</option>";
							}?>
						</select>
					</div>
					<div class="form-group">
						<label>Stage / Level: </label>
						<input type="text" name="cl_level" class="form-control form-control-sm" readonly>
					</div>
					<div class="form-group">
						<label>Year: </label>
						<input type="year" name="cl_year" class="form-control form-control-sm" placeholder="2024">
					</div>
					<div class="form-group">
						<label>Intake: </label>
						<select name="cl_intake" class="form-control-sm form-control">
							<option value="">--choose--</option>
							<option value="new">--Add New--</option>
							<?php for ($i=0; $i < sizeof($intake); $i++) { 
								echo "<option value='".$intake[$i]['abbrev']."'>".$intake[$i]['int_name']."</option>";
							}?>
						</select>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveClass" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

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

<div class="modal fade" id="NewExam">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Examination</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewExam" autocomplete="off">
					<div class="form-group">
						<label>Abbreviation Name: </label>
						<input type="text" name="excode" class="form-control form-control-sm form-control-border border-width-1" placeholder="EOT">
					</div>
					<div class="form-group">
						<label>Examination Name: </label>
						<input type="text" name="exname" class="form-control form-control-sm form-control-border border-width-1" placeholder="End of Term Examination">
					</div>
					<div class="form-group">
						<label>Exam Number: </label>
						<input type="number" name="exno" class="form-control form-control-sm form-control-border border-width-1" placeholder="1,2,3,4....">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveExam" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="CreateNewTerm">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title">Set New Term</h6>
        <span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
      </div>
      <div class="modal-body">
        <form class="" id="frmCreateNewTerm">
          <div class="form-group">
            <label>Term:</label>
            <select name="term" class="custom-select form-control-sm form-control-border border-width-1">
              <option value="">--select--</option>
              <option value="Jan - March">Jan - March</option>
              <option value="May - July">May - July</option>
              <option value="Sep - Nov">Sep - Nov</option>
            </select>
          </div>
          <div class="form-group">
            <label>Year:</label>
            <input type="year" name="year" class="form-control form-control-sm form-control-border border-width-1" value="<?php echo date('Y'); ?>" readonly>
          </div>
          <div class="form-group">
            <label>Opening Date:</label>
            <input type="date" name="opening" class="form-control form-control-sm form-control-border border-width-1" >
          </div>
          <div class="form-group">
            <label>Closing Date:</label>
            <input type="date" name="closing" class="form-control form-control-sm form-control-border border-width-1" >
          </div>
          <button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveNewTerm">Save</button> 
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