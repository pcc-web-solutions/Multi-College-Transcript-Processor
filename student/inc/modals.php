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
				<h6 class="modal-title">New Payment</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger"><i class="fa fa-close"></i></a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewFeePayment" autocomplete="off">
					<div class="form-group">
						<label>Course: </label>
						<select name="std_course" class="form-control select2">
							<option value="">--choose--</option>
						</select>
					</div>
					<div class="form-group">
						<label>Stage / Level:<sup class="text-danger">*</sup></label>
						<input type="text" name="std_level" class="form-control form-control-sm form-control-border border-width-1" readonly>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveStudent" >Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(function(){ $('.select2').select2(); $('.select2bs4').select2({ theme: 'bootstrap4' }); })
</script>
</body>

</html>