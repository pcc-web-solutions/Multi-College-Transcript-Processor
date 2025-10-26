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
						<select name="userroll" class="custom-select form-control form-control-sm form-control-border border-width-1" readonly>
							<option value="accounts_clerk" selected>Accounts Clerk</option>
						</select>
					</div>
					<div class="form-group">
						<label id="lblusertitle">Clerk Name:</label>
						<input type="text" name="displayname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Musee Abiud">
					</div>
					<div class="form-group">
						<label>Alias: </label>
						<input type="text" name="alias" class="form-control form-control-sm form-control-border border-width-1" placeholder="abiud">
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

<!-- New Votehead modal -->
<div class="modal fade" id="newVotehead">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Votehead</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewVotehead">
					<div class="form-group">
						<label>Identity:</label>
						<input type="text" name="txtvhid" class="form-control form-control-sm form-control-border border-width-1" placeholder="hf7">
					</div>
					<div class="form-group">
						<label>Description: </label>
						<input type="text" name="txtvhname" class="form-control form-control-sm form-control-border border-width-1" placeholder="Tution Fee">
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveVotehead">Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="newVoteheadFee">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Votehead Fee</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewVoteheadFee">
					<div class="form-group">
						<label>Votehead: </label>
						<select name="txtvotehead" id="txtvotehead" class="custom-select form-control-sm form-control-border border-width-1"  style="width: 100%">
							<option value="">--select--</option>
							<?php 
							for ($i=0; $i < sizeof($voteheads); $i++) { echo "<option value=".$voteheads[$i]['vh_id'].">".$voteheads[$i]['vh_name']."</option>"; }
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Amount: </label>
						<input type="number" name="txtamount" class="form-control form-control-sm rounded-0 form-control-border border-width-1" placeholder="4000">
					</div>
					<button type="submit" class="btn-sm btn-primary btn-flat float-right" name="setvhfee">Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<!-- New payment modal for a single votehead-->
<div class="modal fade" id="newPayment">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Payment</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewPayment">
					<div class="form-group">
						<label>Student Admission Number:</label>
						<select class="form-control form-control-sm select2" name="txtadmno">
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
					<div class="form-group">
						<label>Amount Paid: </label>
						<input type="number" name="txtamt" class="form-control form-control-sm form-control-border border-width-1" placeholder="2000">
					</div>
					<div class="form-group">
						<label>Being Paid For (Votehead): </label>
						<select name="txtvh" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--choose--</option>
							<?php 
								for ($i=0; $i < sizeof($voteheads); $i++) { echo "<option value=".$voteheads[$i]['vh_id'].">".$voteheads[$i]['vh_name']."</option>"; }
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Payment Date: </label>
						<input type="date" name="txtdate" class="form-control form-control-sm form-control-border border-width-1">
					</div>

					<div class="form-group">
						<label>Payment Method: </label>
						<select name="txtmethod" class="custom-select form-control-sm form-control-border border-width-1">
							<option>--choose--</option>
							<option>Cash</option>
							<option>Pay Bill</option>
							<option>Cheque</option>
							<option>Mobile Money Transfer</option>
							<option>Fees In-Kind</option>
						</select>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="savePayment">Save</button> 
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="newExpense">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">New Expense</h6>
				<span class="card-tools"><a href="#" data-dismiss="modal" class="text-danger">&times</a></span>
			</div>
			<div class="modal-body">
				<form id="frmNewExpense">
					<div class="form-group">
						<label>Date Due:</label>
						<input type="date" name="expdate" class="form-control form-control-sm form-control-border border-width-1" value="<?php echo date('Y-m-d'); ?>">
					</div>
					<div class="form-group">
						<label>Expense For?:</label>
						<textarea name='expreason' class="form-control" rows="3" placeholder="Type in an expense reason ..."></textarea>
					</div>
					<div class="form-group">
						<label>Total Amount:</label>
						<input type="number" name="expamt" class="form-control form-control-sm form-control-border border-width-1" >
					</div>
					<div class="form-group">
						<label>Money taken from?:</label>
						<select name="expacc" class="custom-select form-control-sm form-control-border border-width-1">
							<option value="">--select votehead--</option>
							<?php 
								for ($i=0; $i < sizeof($voteheads); $i++) { echo "<option value=".$pmt_voteheads[$i]['votehead_id']." >".$pmt_voteheads[$i]['vh_name']."</option>"; }
							?>
						</select>
					</div>
					<button type="submit" class="btn-sm btn-info btn-flat float-right" name="saveExpense">Save</button> 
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