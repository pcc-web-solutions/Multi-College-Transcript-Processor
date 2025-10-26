<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in</title>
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
      session_start();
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
      <form id="frmLogin" autocomplete="off">
        <div class="input-group mb-3">
          <input type="text" name="code" class="form-control" placeholder="Security Code">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-key"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <strong class="mb-0"> <a href="forgot_password.php" style="align-items: center;">I forgot my password</a> </strong><br>
        <strong class="mb-0"> <a href="register.php" style="align-items: center;">I don't have an account</a> </strong>
        <hr>
        <div class="row">
          <div class="col-6">
            <button type="button" name="quit" class="btn btn-default btn-flat float-left text-danger"><i class="fa fa-times"></i>&nbspQuit App</button>
          </div>
          <div class="col-6">
            <button type="submit" name="userLogin" class="btn btn-info btn-flat float-right"><i class="fa fa-sign-in"></i>&nbspSign In</button>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>

<?php require "../inc/js/scripts.html"; ?>
<script type="text/javascript">
$(function(){
  $.validator.setDefaults({
    submitHandler: function(){
      $.ajax({
        url: '../inc/user_controller.php',
        method: 'POST',
        data: $('#frmLogin').serialize(),
        dataType: 'json',
        success: function(response){
          if(response.status=='success'){ window.location.href = response.redirect; }
          else{ showAlert("warning", 'exclamation', 'Warning', '#resp', response.message) }
        },
        error: function(response){
          showAlert("danger", 'ban', 'Danger', '#resp', response.message)
        }
      })
    }
  })
  $('#frmLogin').validate({
    rules: {
      code: {required: true, minlength: 6, maxlength: 6},
      username: {required: true},
      password: {required: true}
    },
    messages: {
      code: {required: "Security code is mandatory", minlength: "Must be 6 digits", maxlength: "Must be 6 digits"},
      username: { required: "Username is required" },
      password: { required: "Password is required" }
    },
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
</body>
</html>