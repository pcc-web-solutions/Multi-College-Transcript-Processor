
<footer class="main-footer">
<?php 
$date=date('d-M-Y');
?>
  <div class="row text-muted">
		<div class="col-md-4">
			<div class="float-left d-none d-sm-inline-block">
				<strong>Copyright&copy;</strong>05-Jun-2022 <strong>All rights reserved.</strong>
			</div>
		</div>
		<div class="col-md-6">
			<div class="float-center d-none d-sm-inline-block">
				<marquee><b><?php echo $_SESSION['schdata']['inst_name'] ?> - Examination Management System - Powered by Paramount Communication Centre</b></marquee>
			</div>
		</div>
		<div class="col-md-2">
			<div class="float-left d-none d-sm-inline-block">
				<h6><b>System Version</b> 8.1.2</h6>
			</div>
		</div>
	</div>

	<style type="text/css">
		.row{margin-top: 0px; margin-bottom: 0px; margin-left: 0px; margin-right: 0px;}
		.main-footer{margin-bottom: 0px;}
	</style>
</footer>