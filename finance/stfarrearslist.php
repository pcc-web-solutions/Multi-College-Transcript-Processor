<?php 
include 'inc/select.php';
?>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Fee Arrears list</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<style type="text/css">
	@media print{
		@page{size: A4; margin: 0;}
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
<div class="card card-danger card-outline">
	<div class="card-header"  style="margin: 0px; padding: 0px;">
		<h6 class="text_heading_1 text-muted">Choose a criteria to display student fee arrears</h6>
	</div>
	<div class="card-body" style="margin: 0px; padding: 3px;">
		<form id="frmFeeRemindersReport" class="noprint">
			<div class="row" style="margin: 0px; padding: 0px;">
				<div class="col-lg-2 col-md-2 col-sm-2" style="margin-bottom: 5px;">
					<label>&nbspFor All</label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">
                <input type="radio" name="Option" id="all">
              </span>
            </div>
            <input type="text" class="form-control form-control-sm" name='txtall' value="All" readonly></input>
          </div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4" style="margin-bottom: 5px;">
					<label>By Course</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">
							  <input type="radio" name="Option" id="course">
							</span>
						</div>
            	<select class="form-control form-control-sm select2" name="txtcourse">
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
	          	<input type="text" name="level" class="form-control form-control-sm" readonly />
          </div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-3" style="margin-bottom: 5px;">
					<label>By class</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">
							  <input type="radio" name="Option" id="class">
							</span>
						</div>
            	<select class="form-control form-control-sm select2" name="txtclass">
            		<option value="">--choose class--</option>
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
				<div class="col-lg-3 col-md-3 col-sm-3" style="margin-bottom: 5px;">
					<label>By Student</label>
					<div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">
                <input type="radio" name="Option" id="student">
              </span>
            </div>
            <select class="form-control form-control-sm select2" name="optadm">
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
			</div>
			<div class="row noprint">
				<div class="col-lg-6 col-md-6 col-sm-6">
					<h6 class="text_heading_1 text-muted">School Fees Votehead(s)</h6>
					<?php
					if ($pmt_voteheads != null) {
						$first = $pmt_voteheads[0]['votehead_id'];
						echo '
							<div class="input-group" style="margin-bottom: 2px;">
								<div class="input-group-prepend">
		              <strong class="text-info">Review only payments made for:&nbsp</strong>
		            </div>
								<select name="vhoption" class="form-control form-control-sm select2">
								<option value="">--choose votehead--</option>';
								for ($i=0; $i < sizeof($pmt_voteheads); $i++) { 
									$vhid = $pmt_voteheads[$i]['votehead_id'];
									$vhname = $pmt_voteheads[$i]['vh_name'];
									$vhid==$first?$selected='selected':$selected='';
									echo '<option value='.$vhid.' '.$selected.'>'.$vhname.'</option>';
								}
						echo '
								</select>
							</div>';
					}
				?>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6">
					<h6 class="text_heading_1 text-muted">Number Filters</h6>
					<div class='input-group' style='margin-bottom: 2px;'>
            <div class='input-group-prepend'>
              <strong class="text-info">Show fees greater than or equal to:&nbsp</strong>
            </div>
            <input type='number' class='form-control form-control-sm' name='greater' placeholder="Enter amount"></input>
          </div>
				</div>
			</div>
			<hr style="margin: 1px; padding: 1px;">
			<div class="row noprint">
				<div class="col-lg-6 col-md-6 col-sm-6">
					<div class="form-group">
						<input type="text" class="form-control form-control-sm border-width-1 search" placeholder="Type to search..." onkeyup="search_table('#std_vfreminder')">
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-3" style="margin-bottom: 5px;">
					<span class="input-group-append">
                <button type="submit" class="btn btn-sm btn-success btn-flat float-right" style="width: 100%;" name="btnGenerateFeeReminderList"><i class="fa fa-search"></i>&nbspGenerate</button>
            </span>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-3" style="margin-bottom: 5px;">
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-primary btn-flat float-right" style="width: 100%;" name="btnDownload" disabled><i class="fa fa-download"></i>&nbspDownload PDF</button>
					</div>
				</div>
			</div>
		</form>
		<div class="table-responsive text-muted" style="padding: 0px;">
			<table id="tblvfreminder" class="table-bordered table-head-fixed text-nowrap" style="width: 100%">
				<thead id="stdfr_thead">
				</thead>
				<tbody id="std_vfreminder">
				</tbody>
			</table>
		</div>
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

enable('input[name=txtall]');
disable('select[name=txtclass]');
disable('select[name=txtcourse]');
disable('input[name=level]');
disable('select[name=optadm]');

$('input[type=radio]').click(function(){
	if($(this).prop("checked") == true){
		var option = $(this).attr('id');
		
		if(option == 'student'){
			enable('select[name=optadm]');
			disable('select[name=txtclass]');
			disable('select[name=txtcourse]');
			disable('input[name=level]');
			disable('input[name=txtall]');
		}
		if(option == 'class'){
			enable('select[name=txtclass]');
			disable('select[name=optadm]');
			disable('input[name=level]');
			disable('select[name=txtcourse]');
			disable('input[name=txtall]');
		}
		if(option == 'course'){
			enable('select[name=txtcourse]');
			enable('input[name=level]');
			disable('select[name=optadm]');
			disable('select[name=txtclass]');
			disable('input[name=txtall]');
		}
		if(option == 'all'){
			enable('input[name=txtall]');
			disable('select[name=txtclass]');
			disable('select[name=txtcourse]');
			disable('input[name=level]');
			disable('select[name=optadm]');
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

var form = document.querySelector('#frmFeeRemindersReport');
var rules = {
  txtall: {required: true},
  txtclass: {required: true},
  txtcourse: {required: true},
  level: {required: true},
  greater: {required: true, number: true},
  optadm: {required: true}
};
var messages =  {
  txtall: {required: "This field is required"},
  txtclass: {required: "Select class"},
  txtcourse: {required: "Select Class"},
  level: {required: "Select level"},
  greater: {required: "This field is required", number: "Invalid Amount"},
  optadm: {required: "This field is required"}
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

function retrieveFeeArrearsList(form, url, method){
	let request = 'retrieveFeeArrearsList';
	let txtclass = $("select[name='txtclass']").children("option:selected").val();
	let txtcourse = $("select[name='txtcourse']").children("option:selected").val();
	let level = $("select[name='level']").children("option:selected").val();
	let greater = $("input[name='greater']").val();
	let optadm = $("select[name='optadm']").children("option:selected").val();
	let Option = $('input[name=Option]:checked').attr('id');
	let vhoption = $('select[name=vhoption]').children("option:selected").val();

	var datavalues = {
		request:request,
		txtclass:txtclass,
		txtcourse:txtcourse,
		level:level,
		greater:greater,
		optadm:optadm,
		Option:Option,
		vhoption:vhoption
	}

	$.ajax({
		url: url,
		method: method,
		data: datavalues,
		dataType: 'json',
		success: function(response){
		  if(response.status == "success"){
		  	$("#std_vfreminder").empty();
		  	$("#stdfr_thead").empty();
		  	$("#stdfr_thead").html('<tr><th>Sn</th><th>Adm</th><th>Name</th><th>Class</th><th>Votehead</th><th>Total Fee</th><th>Amt. Paid</th><th>Curr. Bal</th></tr>');
				var data = response.data;
				var len = data.length;
				var count = 1;
				for(var i=0; i<len; i++){
					var adm = data[i]['adm'];
					var name = data[i]['name'];
					var clas = data[i]['class'];
					var votehead = data[i]['votehead'];
					var ttlfee = data[i]['ttlfee'];
					var amtpaid = data[i]['amtpaid'];
					var currbal = data[i]['currbal'];
					// var prevbal = data[i]['prevbal'];
					var ttlbal = data[i]['ttlbal'];
					$("#std_vfreminder").append("<tr><td>"+count+"</td><td>"+adm+"</td><td>"+name+"</td><td>"+clas+"</td><td>"+votehead+"</td><td>"+ttlfee+"</td><td>"+amtpaid+"</td><td>"+currbal+"</td></tr>"); count++;
				}
				enable('button[name=btnDownload]');
				enable('button[name=btnPrint]');
			}
			else if(response.message == "no data"){
				$("#stdfr_thead").empty();
		  	$("#stdfr_thead").html('<tr><th>Sn</th><th>Adm</th><th>Name</th><th>Class</th><th>Total Fee</th><th>Amt. Paid</th><th>Curr. Bal</th><th>Prev. Bal</th><th>Total Arrears</th></tr>');
				$("#std_vfreminder").empty()
				$("#std_vfreminder").append("<tr><td colspan=10>No payments made</td></tr>")
				disable('button[name=btnDownload]');
				disable('button[name=btnPrint]');
			} 
			else{
				Toast.fire({icon:"error", title: response.message})
			}
		},
		error: function(){
		  Toast.fire({icon: 'error', title: response.message})
		}
	})
}

function execute(){
	if(checkErrors() == true){
		$("#response").empty();
		warningResponse("Please checkout the errors highlighted to proceed.")
	}
	else{
		$("#response").empty();
		retrieveFeeArrearsList(form, '../inc/request.php', 'POST');
	}
}

$('input[name=Option]').change(function(){
	execute();
})
$('select[name=vhoption]').change(function(){
	execute();
})

$("input[name='greater']").keyup(function(){
	execute();
})

$('select[name=txtclass]').change(function(){
	execute();
})
$('select[name=txtcourse]').change(function(){
	$('input[name=level]').val($('select[name=txtcourse]').children("option:selected").data('extra'))
	execute();
})

$("select[name='optadm']").change(function(){
	execute();
})

document.getElementById("frmFeeRemindersReport").addEventListener("submit", function(event){
	event.preventDefault();
	execute();
});
</script>

<script type="text/javascript">
	$(function(){ $('.select2').select2(); $('.select2bs4').select2({ theme: 'bootstrap4' }); })
</script>

</body> 
</html>