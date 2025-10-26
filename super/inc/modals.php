<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Modals</title>
</head>
<body>
<!-- New institution modal -->
<div class="modal fade" id="newInstitution">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Institution</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewInstitution">
					<div class="form-group">
						<label>School Code:<sup class="text-danger">*</sup></label>
						<input type="text" name="txtcode" class="form-control form-control-sm form-control-border border-width-1" placeholder="626103">
					</div>
					<div class="form-group">
						<label>Institution Name: </label>
						<input type="text" name="txtname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Example Technical Training Institute">
					</div>
					<div class="form-group">
						<label>Abbreviation: </label>
						<input type="text" name="txtabbrev" class="form-control form-control-sm form-control-border border-width-1" placeholder="Example TTI">
					</div>
					<div class="form-group">
						<label>Institution Type: </label>
						<select name="txttype" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="public">Public</option>
							<option value="private">Private</option>
						</select>
					</div>
					<div class="form-group">
						<label>Primary Email Address: </label>
						<input type="email" name="txtemail1" class="form-control form-control-sm form-control-border border-width-1" placeholder="exampleEmail1@gmail.com">
					</div>
					<div class="form-group">
						<label>Secondary Email Address: </label>
						<input type="email" name="txtemail2" class="form-control form-control-sm form-control-border border-width-1" placeholder="exampleEmail2@gmail.com">
					</div>
					<div class="form-group">
						<label>Telephone Line 1: </label>
						<input type="number" name="txttel1" class="form-control form-control-sm form-control-border border-width-1" placeholder="+254 713 644 611">
					</div>
					<div class="form-group">
						<label>Telephone Line 2: </label>
						<input type="number" name="txttel2" class="form-control form-control-sm form-control-border border-width-1" placeholder="+254 713 644 611">
					</div>
					<div class="form-group">
						<label>Address: </label>
						<input type="text" name="txtaddress" class="form-control form-control-sm form-control-border border-width-1" placeholder="P.O Box 77 - 50208">
					</div>
					<div class="form-group">
						<label>Website: </label>
						<input type="text" name="txtwebsite" class="form-control form-control-sm form-control-border border-width-1" placeholder="example.ac.ke">
					</div>
					<div class="form-group">
						<label>Has Branch?: </label>
						<select name="txthasbranch" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</div>
					<div class="form-group">
						<label>Date Registered: </label>
						<input type="date" name="txtregdate" class="form-control form-control-sm form-control-border border-width-1">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveInstitution" >Save</button> 
				</form>
			</div>
			
		</div>
	</div>
</div>

<!-- Javascript code link for all modals -->
<script type="text/javascript" src="../inc/save.js"></script>
</body>
</html>