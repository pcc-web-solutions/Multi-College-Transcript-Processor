<?php include "../../inc/server.php"; ?>
<style type="text/css">

	td.txtamt:focus, td.txtmethod:focus, td.txtdate:focus{
		border: 1px solid white;

	}
	select[name='txtmethod[]'], select[name='txtmethod[]']:focus{
		background-color: inherit;
		border-color: transparent;
	}
	button.save{
		background-color: seagreen;
		color: white;
		border: 2px solid seagreen;
		width: 100px;
	}

	button.save:hover{
		background-color: inherit;
		color: seagreen;
	}

	button.save:focus{
		background-color: inherit;
		color: seagreen;
	}

	button.update{
		background-color: lightseagreen;
		color: white;
		border: 2px solid lightseagreen;
	}

	button.update:hover{
		background-color: inherit;
		color: lightseagreen;
	}

	button.update:focus{
		background-color: inherit;
		color: lightseagreen;
	}
</style>
<div class="card card-info card-outline">
	<div class="card-header">
		<h4 class="card-title text-muted">Payments per class</h4>
	</div>
	<div class="card-body">
		<form id="frmNewPaymentM">
			<div class="row">
				<div class="col-lg-3 col-md-3 col-sm-3">
					<div class="form-group">
						<label>Course Title:</label>
						<select name="txtsession" id="txtcourse" class="custom-select form-control-sm form-control-border border-width-1" style="width: 100%">
							<?php 
								/*$sessions = $conn->query("SELECT DISTINCT id, term, year FROM session ORDER BY year DESC, term DESC");
								while ($row=$sessions->fetch_array()) {
									$id = $row['id']; 
									$description = "Term ".$row['term']." ".$row['year'];
									echo "<option value=".$id." >".strtoupper($description)."</option>";
								}*/
							?>
						</select>
					</div>
				</div>

				<div class="col-lg-3 col-md-3 col-sm-3">
					<div class="form-group">
						<label>Level:</label>
						<input type="text" name="txtlevel" class="form-control form-control-sm" readonly />
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-3">
					<div class="form-group">
						<label>Class:</label>
						<select name="txtstream" id="txtclass" class="custom-select form-control-sm form-control-border border-width-1"  style="width: 100%">
							<option>--select--</option>
							
						</select>
					</div>
				</div>

				<div class="col-lg-3 col-md-3 col-sm-3">
					<div class="form-group">
						<label>Votehead: </label>
						<select name="txtvh" id="txtvh" class="custom-select form-control-sm form-control-border border-width-1" style="width: 100%;">
							<option value="">--choose--</option>
							<?php 
								/*$votehead = $conn->query("SELECT * FROM votehead");
								while ($row=$votehead->fetch_array()) {
									$vhid = $row['vh_id']; 
									$vhname = $row['vh_name'];
									echo "<option value=".$vhid.">".strtoupper($vhname)."</option>";
								}*/
							?>
						</select>
					</div>
				</div>
				
			</div>
			<table class="table-bordered table-head-fixed text-nowrap table-responsive" style="width: 100%">
				<thead>
					<tr>
						<th>Sn</th>
						<th>Adm. No</th>
						<th>Student Name</th>
						<th>Amount</th>
						<th>Paid Via</th>
						<th>Date Paid</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody id="pmtM_records">
				</tbody>
			</table>
		</form>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn-sm btn-danger btn-flat float-left" name="closePaymentM" onclick="$('#container').load('payment.php'); loadPayments();" >Close</button>
		<button type="button" class="btn-sm btn-info btn-flat float-right" name="savePaymentM">Save</button>
	</div>
</div>
<script type="text/javascript" src="../inc/retrieve.js"></script>
<script type="text/javascript" src="../inc/save.js"></script>
<script type="text/javascript">
  $(function(){
  	loadStudentsForBulkVoteheadPayment()
  	$('select[id=txtsession]').change(function(){
      loadStudentsForBulkVoteheadPayment()
    })
  	$('select[id=txtvh]').change(function(){
      loadStudentsForBulkVoteheadPayment()
    })
    $('select[id=txtform]').change(function(){
      loadStudentsForBulkVoteheadPayment()
    })
    $('select[id=txtstream]').change(function(){
      loadStudentsForBulkVoteheadPayment()
    })

    var row = $(this).parentNode.parentNode;
  })

	function submitThis(button){

  	var row = button.parentNode.parentNode;

  	var action = button.innerHTML.replace(/<\/?[^>]+(>|$)|&nbsp;/g, "");

  	var admInput = row.querySelector('.adm');
  	var amtInput = row.querySelector('.txtamt')
  	var pmethodInput = row.querySelector('input[name=txtmethod]');
  	var pdateInput = row.querySelector('.txtdate');

  	var context = "single";

  	if(admInput){var adm = admInput.innerText; }
  	if(amtInput){var amt = amtInput.innerText; }
  	if(pmethodInput){var pmethod = pmethodInput.innerText; }
  	if(pdateInput){var pdate = pdateInput.innerText; }

  	var admErrors = row.querySelector(".adm").classList.contains("error")
  	var amtErrors = row.querySelector(".txtamt").classList.contains("error")
  	var pmethodErrors = row.querySelector("input[name=txtmethod]").classList.contains("error")
  	var pdateErrors = row.querySelector(".txtdate").classList.contains("error")

  	if(catErrors === true || examErrors === true || cat=="" || exam==""){toastr.error("Cannot "+action)}

  	else{
  		var dataValues = {action:action,context:context,adm:adm,cat:cat,exam:exam,term:term,year:year,unit:unit,course:course}
	  	$.ajax({
	  		url: 'inc/insert.php',
	  		method: 'post',
	  		data: dataValues,
	  		success: function(data){
	  			if(data != "success"){toastr.error(data)}
	  			else{
	  				toastr.info(action+" successful")
	  			}
	  		}
	  	})
  	}	
	}
</script>