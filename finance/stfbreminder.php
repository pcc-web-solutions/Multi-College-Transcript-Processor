<?php 
include 'inc/select.php';
?>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Fee Reminders</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<style type="text/css">
	@media print{

		@page{size: A4 portrait; margin: 0;}

		table{
			width: 100%;
			border-collapse: collapse;
		}
		thead{
			display: table-header-group;
		}

		tbody{
			display: table-row-group;
		}

		tr{
			page-break-inside: avoid;
		}
	}
</style>
<div class="card card-info card-outline">
	<div class="card-header" style="margin: 0px; padding: 0px;">
		<h6 class="text_heading_1 text-muted" style="margin-bottom: 0px;">You can generate fee reminders based on the following criteria choices</h6>
	</div>
	<div class="card-body" style="margin: 0px; padding: 0px;">
		<form id="frmFeeReminders" class="noprint" style="margin-top: 0px;">
			<div class="row" style="margin-bottom: 0px; margin-top: 0px;">
				<div class="col-lg-2 col-md-2 col-sm-2" style="margin-bottom: 5px;">
					<label>For All</label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">
                <input type="radio" name="froption" id="by_all" checked>
              </span>
            </div>
            <input type="text" class="form-control form-control-sm" name='frall' value="All" readonly></input>
          </div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4" style="margin-bottom: 5px;">
					<label>By Course</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">
							  <input type="radio" name="froption" id="by_course">
							</span>
						</div>
          	<select class="form-control form-control-sm select2" name="frcourse">
          		<option value="">--course--</option>
          		<?php
								if($courses != null){
									for ($i=0; $i < sizeof($courses); $i++) { 
										$course_code = $courses[$i]['course_code'];
										$course_name = $courses[$i]['course_name'];
										$course_level = $courses[$i]['course_level'];
										echo "<option value='".$course_code."' data-extra='".$course_level."'>".$course_name."</option>";
									}
								}
							?>
          	</select>
          	<input type="text" name="frlevel" class="form-control form-control-sm" readonly />
        	</div>
				</div>
				<div class="col-lg-2 col-md-2 col-sm-2" style="margin-bottom: 5px;">
					<label>By class</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">
							  <input type="radio" name="froption" id="by_class">
							</span>
						</div>
            	<select class="form-control form-control-sm select2" name="frclass">
            		<option value="">--class--</option>
	            	<?php 
									if($classes != null){
										for ($i=0; $i < sizeof($classes); $i++) { 
											$description = $classes[$i]['description'];
											echo "<option value=".$description.">".$description."</option>";
										}
									}
								?>
            	</select>
          </div>
				</div>
				<div class="col-lg-2 col-md-2 col-sm-2" style="margin-bottom: 5px;">
					<label>By Student</label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">
                <input type="radio" name="froption" id="by_student">
              </span>
            </div>
            <select class="form-control form-control-sm select2" name="froptadm">
            	<option value="">--adm no--</option>
            	<?php 
								if($students != null){
									for ($i=0; $i < sizeof($students); $i++) { 
										$adm = $students[$i]['adm'];
										$name = $students[$i]['name'];
										echo "<option value=".$adm.">".$adm." - ".$name."</option>";
									}
								}
							?>
            </select>
          </div>
				</div> 
				<div class="col-lg-2 col-md-2 col-sm-2" style="margin-bottom: 5px;">
					<label>Action</label>
					<div class="input-group">
	          <button type="submit" class="btn btn-sm btn-success btn-flat float-right" style="width: 100%;" name="btnFeeReminders"><i class="fa fa-search"></i>&nbspGenerate</button>
	        </div>
	      </div>  
			</div>

			<hr style="margin-top: 0px; margin-bottom: 0px;">
		</form>
		<div id="pdfreport">
		</div>
		<div id="btnDownload">
		</div>
	</div>

	<div class="card-footer">
		
	</div>
</div>
<script type="text/javascript" src="../inc/retrieve.js"></script>
<script type="text/javascript">
function disable(id){
	$(id).prop('disabled', true);
}

function enable(id){
	$(id).prop('disabled', false);
}

function reset(form){
	$(form).trigger('reset');
}
enable('input[name=frall]');
disable('select[name=frclass]');
disable('select[name=frcourse]');
disable('input[name=frlevel]');
disable('select[name=froptadm]');

$('input[type=radio]').click(function(){
	if($(this).prop("checked") == true){
		var option = $(this).attr('id');
		
		if(option == 'by_student'){
			enable('select[name=froptadm]');
			disable('select[name=frclass]');
			disable('select[name=frcourse]');
			disable('input[name=frlevel]');
			disable('input[name=frall]');
		}
		if(option == 'by_class'){
			enable('select[name=frclass]');
			disable('select[name=froptadm]');
			disable('input[name=frlevel]');
			disable('select[name=frcourse]');
			disable('input[name=frall]');
		}
		if(option == 'by_course'){
			enable('select[name=frcourse]');
			enable('input[name=frlevel]');
			disable('select[name=froptadm]');
			disable('select[name=frclass]');
			disable('input[name=frall]');
		}
		if(option == 'by_all'){
			enable('input[name=frall]');
			disable('select[name=frclass]');
			disable('select[name=frcourse]');
			disable('input[name=frlevel]');
			disable('select[name=froptadm]');
		}
	}
})

function checkErrors(){
	var formElements = document.querySelectorAll('form input, form select, form textarea');
	var hasError = false;
	formElements.forEach(function(element){
		if(element.classList.contains('is-invalid')){
			hasError = true;
		}
	})

	return hasError;
}

var form = document.querySelector('#frmFeeReminders');
var rules = {
  frall: {required: true},
  frclass: {required: true},
  frcourse: {required: true},
  frlevel: {required: true},
  froptadm: {required: true, number: true}
};
var messages =  {
  frall: {required: "This field is required"},
  frclass: {required: "Select class"},
  frcourse: {required: "Select Class"},
  frlevel: {required: "Select level"},
  froptadm: {required: "This field is required", number: "Invalid admission"}
};

function validateData(form, rules, messages){
	$(form).validate({
		rules: rules,
		messages: messages,
		errorPlacement: function (error, element) {
		  error.addClass('invalid-feedback');
		  element.closest('.form-group').append(error);
		},
		highlight: function (element, errorClass, validClass) {
		   $(element).addClass('is-invalid');
		},
		unhighlight: function (element, errorClass, validClass){
		  $(element).removeClass('is-invalid');
		}
	})
}
validateData(form, rules, messages)

function printreport() {
	var pdfreport = document.getElementById('ifrm');
	pdfreport.contentWindow.print();
}
function loadFeeReminder(form, url, method){
	let request = 'setfroption';
	let frclass = $("select[name='frclass']").children("option:selected").val();
	let frcourse = $("select[name='frcourse']").children("option:selected").val();
	let frlevel = $("input[name='frlevel']").val();
	let froptadm = $("select[name='froptadm']").children("option:selected").val();
	let froption = $('input[name=froption]:checked').attr('id');

	var datavalues = {
		request:request,
		frclass:frclass,
		frcourse:frcourse,
		frlevel:frlevel,
		froptadm:froptadm,
		froption:froption
	}

	$.ajax({
		url: url,
		method: method,
		data: datavalues,
		dataType: 'json',
		success: function(response){
			if(response.status == 'success'){
				$("#pdfreport").empty();
				$("#pdfreport").html('<iframe id="ifrm" type="application/pdf" style="width: 100%; height: 450px; border: 2px solid orange; display: hidden;"></iframe>');
				$("#ifrm").attr("src", response.redirect);
			}
			else{
				$("#pdfreport").empty();
				warningResponse(response.message)
			}
		},
		error: function(){
			$("#pdfreport").empty();
		  errorResponse("Unable to load report")
		}
	})
}

$('select[name=frclass]').change(function(){
	$("#pdfreport").empty();
})
$('select[name=frcourse]').change(function(){
	$('input[name=frlevel]').val($('select[name=frcourse]').children("option:selected").data('extra'))
	$("#pdfreport").empty();
})
$('input[name=froptadm]').change(function(){
	$("#pdfreport").empty();
})

document.getElementById("frmFeeReminders").addEventListener("submit", function(event){
	event.preventDefault();
	$('#response').empty();
	if(checkErrors() == true){
		$("#pdfreport").empty();
		warningResponse("Please checkout the errors highlighted to proceed.")
	}
	else{
		$("#pdfreport").empty();
		loadFeeReminder(form, 'set_froption.php', 'POST');
		// reset("#frmFeeReminders");
	}
	
})
</script>
<script type="text/javascript">
	$(function(){ $('.select2').select2(); $('.select2bs4').select2({ theme: 'bootstrap4' }); })
</script>
</body> 
</html>