<?php 
session_start();
if (!empty($_SESSION['response']) ) { ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recover Password</title>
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

      <form id="frmRecoverPassword" action="off">
        <input type="hidden" name="code" value="<?php echo $_SESSION['response']['code']; ?>" >
        <input type="hidden" name="username" value="<?php echo $_SESSION['response']['username']; ?>" >
        <input type="hidden" name="old_password" value="<?php echo $_SESSION['response']['password']; ?>" >
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="new_password" placeholder="New Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block" name="ChangePassword">Change password</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <p class="mt-3 mb-1">
        <a href="login.php">Login</a>
      </p>
    </div>
  </div>
</div>
<!-- /.login-box -->
<?php require "../inc/js/scripts.html"; ?>
</body>

<script type="text/javascript">
$(function(){
  $.validator.setDefaults({
    submitHandler: function(){
      $.ajax({
        url: '../inc/user_controller.php',
        method: 'POST',
        data: $('#frmRecoverPassword').serialize(),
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
  $('#frmRecoverPassword').validate({
    rules: {
      new_password: {required: true, minlength:8},
      confirm_password: {required: true, equalTo: "input[name=new_password]"}
    },
    messages: { 
      new_password: { required: "Type a new password", minlength:"Must be atleast 8 characters"},
      confirm_password: {required: "Re-type the new password", equalTo: "Password Mismatch!"}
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
</html>

<?php }else{
  echo "Problem sending request to server";
}
?>