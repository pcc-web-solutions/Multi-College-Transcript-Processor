<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Page</title>
  <link rel="icon" type="image/jpeg" href="../../asset/dist/img/logo/pis_app.jpg"/>
  <?php require "../inc/css/links.html"; ?>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="#"><b>Online Exam System</b></a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <div class="alert alert-info alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h5><i class="icon fas fa-info"></i> Info!</h5>
        Only students are allowed to create accounts here
      </div>
      <form id="frmRegister" autocomplete="off">

        <div class="input-group mb-3">
          <select class="custom-select select2 rounded-0" name="institution">
            <option value="">--Your Institution--</option>
            <option value="es_stvc">Sirisia Technical & Vocational College</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-school"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="adm" class="form-control" placeholder="Admission Number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="newpass" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="confirmpass" class="form-control" placeholder="Retype password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="input-group icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terms" value="agree">
              <label for="agreeTerms">
               I agree to the <a href="#">terms</a>
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" name="userRegistration" class="btn btn-primary btn-block">Register</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <a href="login.php" class="text-center">I already have an account</a>
    </div>
  </div>
</div>

<?php require "../inc/js/scripts.html"; ?>
<script type="text/javascript">
  $(function(){
    $('.select2').select2()
    $('.select2bs4').select2({ theme: 'bootstrap4' })
    
    $.validator.setDefaults({
      submitHandler: function () {
        $.ajax({
        url: '../inc/user_controller.php',
        method: 'POST',
        cache: true,
        data: $('#frmRegister').serialize(),
        dataType: 'json',
        success: function(response){
          if(response.status == true){ window.location.href = 'login.php'; }
          else{Toast.fire({icon: 'error', title: response.message})}
        },
        error: function(response){ Toast.fire({icon: 'error', title: response.message}) }
      })}
    });

    $('#frmRegister').validate({
      rules: {
        institution: { required: true },
        adm: { required: true },
        newpass: { required: true },
        confirmpass: { required: true, equalTo: "input[name=newpass]" },
        terms: { required: true }
      },
      messages: {
        institution: { required: "Please select your institution name" },
        adm: { required: "Admission number is required" },
        newpass: { required: "Password is required" },
        confirmpass: { required: "Please confirm password", equalTo: "Password Mismatch!" },
        terms: { required: "Please accept our terms" }        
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