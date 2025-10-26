<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Forgot Password</title>
  <link rel="icon" type="image/jpeg" href="../../asset/dist/img/logo/pis_app.jpg"/>
  <?php require "../inc/css/links.html" ?>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Online Exam System</b></a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <?php
      echo "
      <div id='resp' >";
        if( !empty($_SESSION['response']) ){
          echo "
          <div class='alert alert-".$_SESSION['response']['alertType']." alert-dismissible'>
            <button type='button' class='close'data-dismiss='alert' aria-hidden='true'>&times;</button>
            <h6><i class='icon fas fa-".$_SESSION['response']['icon']."'></i> ".$_SESSION['response']['title']."</h6>
            ".$_SESSION['response']['message']."
          </div> "; 
        }
      echo "</div>";
      ?>
      <form id="frmForgotPassword" autocomplete="off">
        <div class="input-group mb-3">
          <input type="number" class="form-control" name="code" placeholder="College Code">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-key"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" placeholder="Enter Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" name="ReqNewPassword" class="btn btn-success btn-block">Request new password</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <p class="mt-3 mb-1">
        <a href="login.php">Back to login</a>
      </p>
      <p class="mb-0">
        <a href="register.php" class="text-center">I don't have an account</a>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<?php require "../inc/js/scripts.html"; ?>
</body>

<script type="text/javascript">
showAlert("info", 'info', 'Info', '#resp', 'You forgot your password? Here you can easily retrieve a new password.')
$(function(){
  $.validator.setDefaults({
    submitHandler: function(){
      $.ajax({
        url: '../inc/user_controller.php',
        method: 'POST',
        data: $('#frmForgotPassword').serialize(),
        dataType: 'json',
        success: function(response){
          if(response.status=='success'){ window.location.href = response.redirect; }
          else{ showAlert("warning", 'warning', 'Warning', '#resp', response.message); }
        },
        error: function(response){
          showAlert("danger", 'ban', 'Danger', '#resp', response.message)
        }
      })
    }
  })
  $('#frmForgotPassword').validate({
    rules: { username: {required: true}, code: {required: true, number: true, minlength:6, maxlength:6} },
    messages: { username: { required: "Provide your username to proceed" }, code: {required: "Provide your college login code", number: "Invalid code", minlength:"Must be a 6 digit code", maxlength:"Must be a 6 digit code"} },
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.input-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>
</html>