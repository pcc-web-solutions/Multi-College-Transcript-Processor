<?php
require "inc/modals.php";

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script type="text/javascript">
function load_units(){
	$.ajax({
		url: '../inc/request.php',
        type: 'post',
        data: {request:'units_for_trainer_assignment',course:course(), stage:selected_level(), term:curr_term(), class:selected_class()},
        dataType: 'json',
        success:function(response){
        	$('#unit_assignment_records').empty();
        	var len = response.length; var count = 1;
			if(len > 0){
				for (var i = 0; i < len; i++) {
					var assigned_to;
					response[i]['assigned_to'] != null ? assigned_to = response[i]['assigned_to'] : assigned_to = "";
					$('#unit_assignment_records').append('<tr><td>'+count+'</td><td>'+response[i]['unit_code']+'</td><td>'+response[i]['unit_name']+'</td><td>Term '+curr_term()+'</td><td>'+assigned_to+'</td><td><select name="cl_unit_trainer[]" class="form-control form-control-sm" onfocusin=load_trainers(this) onchange=change_trainer(this,"'+selected_class()+'","'+response[i]['unit_code']+'")><option value="">--select trainer--</option></select></td></tr>'); count++;
				}
			}
			else{ $('#unit_assignment_records').html('<tr><td colspan=6><center>The current term / semister of the class has no allocated units</center></td></tr>'); }
        } 
    });
}

function dept(){return $('#dept').children("option:selected").val();}
function course(){return $('#course').children("option:selected").val();}
function selected_class(){return $('#class').children("option:selected").val();}
function curr_term(){return $('#class').children("option:selected").data('extra');}
function selected_unit(code){return code}
function selected_level(){return $('#course').children("option:selected").data('extra');}

function validate_inputs(){
	if(dept() != '' != '' && course() != '' && selected_class() != ''){return 'success'}else{return 'error';}
}

function load_courses(){
	$.ajax({
        url: '../inc/request.php',
        type: 'post',
        data: {request:'courselist_per_department', dept:dept()},
        dataType: 'json',
        success:function(response){
            var len = response.length;
            $("#course").empty();
            $("#course").append("<option value=''>--select course--</option>");
			for( var i = 0; i < len; i++){
                var course_code = response[i]['course_code'];
                var course_name = response[i]['course_name'];
                var stage = response[i]['stage'];
                $("#course").append("<option value='"+course_code+"' data-extra='"+stage+"'>"+course_name+"</option>");
            }
        } 
    });
}

function load_classes(){
	$.ajax({
		url: '../inc/request.php',
        type: 'post',
        data: {request:'classlist_for_unit_allocation',selected_course:course(), selected_level:selected_level()},
        dataType: 'json',
        success:function(response){
        	if (response.status == "success") {
        		var data = response.data;
                var len = data.length;
                $("#class").empty();
                $("#class").append("<option value=''>--select class--</option>");
				for( var i = 0; i < len; i++){
                    var class_name = data[i]['class_name'];
                    var curr_term = data[i]['curr_term'];
                    $("#class").append("<option value='"+class_name+"' data-extra='"+curr_term+"'>"+class_name+"</option>");
                }
        	}   
        } 
    });
}

function load_trainers(obj){
	// Toast.fire({icon:"info",title:obj})
	$.ajax({
		url: '../inc/request.php',
        type: 'post',
        data: {request:'trainerlist_per_department',dept:dept()},
        dataType: 'json',
        success:function(response){
        	var len = response.length;
        	if (len > 0) {
                $(obj).empty();
                $(obj).append("<option value=''>--select trainer--</option>");
				for( var i = 0; i < len; i++){
                    var trainer_code = response[i]['trainer_code'];
                    var trainer_name = response[i]['trainer_name'];
                    $(obj).append("<option value='"+trainer_code+"'>"+trainer_name+"</option>");
                }
        	}   
        } 
    });
}

function change_trainer(obj, selected_class, selected_unit) {
	var trainer_code = $(obj).children("option:selected").val();
	
	$.ajax({
		url: '../inc/edit.php',
        type: 'post',
        data: {request:'change_trainer',trainer:trainer_code, class:selected_class, unit:selected_unit},
        dataType: 'json',
        success:function(response){
        	if (response.status == true) { Toast.fire({icon:"info",title:response.message}); }
        	else{Toast.fire({icon:"error",title:response.message});}   
        },
        error:function(){Toast.fire({icon:"error",title:response.message});}
    });
}
</script>
</head>
<body>
	<div class="card card-info card-outline">
		<div class="card-body">
			<form id="form">
				<div class="row">
					<div class="col-md-4 col-sm-4">
						<div class="form-group">
							<label>Department Title: </label>
							<select class="form-control select2" name="dept" id="dept">
								<option value="">--select department--</option>
								<?php for ($i=0; $i < sizeof($depts); $i++) { 
									echo "<option value='".$depts[$i]['dept_code']."'>".$depts[$i]['dept_name']."</option>";
								}?>
							</select>
						</div>	
					</div>
					<div class="col-md-5 col-sm-5">
						<div class="form-group">
							<label>Course Title: </label>
							<select class="form-control select2" name="courses" id="course">
								<option value="">--select course--</option>
							</select>
						</div>	
					</div>
					<div class="col-md-3 col-sm-3">
						<div class="form-group">
							<label>Class / Intake: </label>
							<select class="form-control select2" name="classes" id="class">
								<option value="">--select class--</option>
							</select>
						</div>
							
					</div>
				</div>

				<hr style="margin-bottom: 10px; margin-top: 10px;">

				<div class="table-responsive">
					<table id="tblunit_assignment" class="table-bordered table-head-fixed table-striped text-nowrap" style="width: 100%;">
						<thead>
							<tr style="height: 40px;">
								<th>#</th>
								<th>Unit Code</th>
								<th>Unit Title</th>
								<th>Curr.Term</th>
								<th>Assigned To</th>
								<th>Assign To</th>
							</tr>
						</thead>
						<tbody id="unit_assignment_records">
						</tbody>
					</table>
				</div>
			</form>
		</div>
	</div>
<script type="text/javascript">
$(function(){ $('.select2').select2(); $('.select2bs4').select2({ theme: 'bootstrap4' }) })  
</script>
<script type="text/javascript">
$(document).ready(function(){
	$('#dept').change(function(){
		$("#class").empty();
        $("#class").append("<option value=''>--select class--</option>");
		load_courses()
	})

	$('#course').change(function(){ load_classes() }); 

	$('#class').change(function(){ if(validate_inputs() == 'success'){ load_units() } });
});
</script>
</body>
</html>