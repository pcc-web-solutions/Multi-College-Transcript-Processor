<?php 
session_start();
if(!isset($_SESSION['user'])){
  header("location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lockscreen</title>
  <link rel="icon" type="image/png" href="../image/<?php echo $_SESSION['instimages']['logo']; ?>"/>
  <?php require "../inc/css/links.html" ?>
</head>
<body class="hold-transition lockscreen">
<div class="lockscreen-wrapper">
  <div class="lockscreen-logo">
    <a href="#"><b>Online Exam System</b></a>
  </div>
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
  <!-- User name -->
  <div class="lockscreen-name"><?php echo($_SESSION['user']['displayname']) ?></div>

  <div class="lockscreen-item">
    <div class="lockscreen-image">
      <img src="<?php echo "../../asset/dist/img/user/".$_SESSION['user']['image']." "; ?>" alt="Profile Image">
    </div>

    <form class="lockscreen-credentials" id="frmLockScreen" autocomplete="off">
      <div class="input-group">
        <input type="password" class="form-control" name="password" placeholder="password">
        <div class="input-group-append">
          <button type="submit" class="btn" name="retrieveSession">
            <i class="fas fa-arrow-right text-info"></i>
          </button>
        </div>
      </div>
    </form>

  </div>

  <div class="help-block text-center">
    Enter your password to retrieve your session
  </div>
  <div class="text-center">
    Or <a href="login.php"> Sign in to an account</a>
  </div>
  <div class="lockscreen-footer text-muted" >
    <marquee><b><?php echo $_SESSION['schdata']['inst_name'] ?> - Examination Management System - Powered by PCC Web Solutions.</b></marquee>
  </div>
</div>

<?php require "../inc/js/scripts.html"; ?>
</body>

<script type="text/javascript">
$(function(){
  $.validator.setDefaults({
    submitHandler: function(){
      $.ajax({
        url: '../inc/user_controller.php',
        method: 'POST',
        data: $('#frmLockScreen').serialize(),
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
  
  $('#frmLockScreen').validate({
    rules: { password: {required: true} },
    messages: { password: { required: "Please enter password to proceed" } },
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