<?php include('inc/lib.php'); if(isset($_SESSION['id'])){header('location:dashboard.php');}  $crm = new CRM_Library();$conn=$crm->conn();?>
<?php $crm->get_head('Login');?>
<style>
.login-card {
	min-height: 100vh;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto;
	background: url("assets/images/worldwide1.jpg") no-repeat;
	background-position: center;
	padding: 30px 12px;
	background-size:cover;
}
.login-card .login-main {
	width: 450px;
	padding: 40px;
	border-radius: 10px;
	box-shadow: 0 0 37px rgba(8, 21, 66, 0.05);
	margin: 0 auto;
	background-color: #ffffffd9;
}
</style>
<body>
<div class="container-fluid">
  <div class="row">
    <div class="col-12 p-0">
      <div class="login-card login-dark">
        <div>
          <div><a class="logo text-center" href="#"><img class="img-fluid for-light" src="assets/images/logo/omaha-fares.png" alt="looginpage" style="max-width:300px"> </a></div>
          <div class="login-main">
            <?php $crm->get_alert();?>
            <?php if(isset($_SESSION['otpid'])){?>
            <?php $data = $conn->query("select * from `tbl_agent` where `id`='".$_SESSION['otpid']."'")->fetch(PDO::FETCH_ASSOC); ?>
            <form class="theme-form" method="post" action="action.php">
              <input type="hidden" value="<?php echo $_SESSION['otp'];?>">
              <h4 class="text-center">Account Authentication </h4>
              <p class="text-center">Enter OTP Recived on your email to login</p>
              <div class="form-group">
                <label class="col-form-label">Email Address</label>
                <input class="form-control" type="email" name="username" value="<?php echo $data['uname'];?>" disabled>
              </div> 
              <div class="form-group">
                <label class="col-form-label">Enter OTP</label>
                <div class="form-input position-relative">
                  <input class="form-control" type="password" name="login_otp" required=""> 
                </div>
              </div>
              
              <div class="form-group mb-0">
                <div class="checkbox p-0">
                  <input id="checkbox1" type="checkbox">
                  <label class="text-muted" for="checkbox1">Remember password</label>
                </div>
                <a class="link" href="#">Forgot password?</a>
                <div class="text-end mt-3 text-center"> 
                  <button class="btn btn-primary btn-block" type="submit" name="SignInOtp">Submit OTP</button>
                </div>
              </div>
            </form>
            <?php }else{?>
            <form class="theme-form" method="post" action="action.php">
              <h4 class="text-center">Sign in to account</h4>
              <p class="text-center">Enter your email & password to login</p>
              <div class="form-group">
                <label class="col-form-label">Email Address</label>
                <input class="form-control" type="email" name="username" required="">
              </div>
              <div class="form-group">
                <label class="col-form-label">Password</label>
                <div class="form-input position-relative">
                  <input class="form-control" type="password" name="password" required="">
                  <div class="show-hide"><span class="show"></span></div>
                </div>
              </div>
              <div class="form-group mb-0">
                <div class="checkbox p-0">
                  <input id="checkbox1" type="checkbox">
                  <label class="text-muted" for="checkbox1">Remember password</label>
                </div>
                <a class="link" href="#">Forgot password?</a>
                <div class="text-end mt-3">
                  <button class="btn btn-primary btn-block w-100" type="submit" name="SignIn">Sign in</button>
                </div>
              </div>
            </form>
            <?php }?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php $crm->get_footer_script();?>
  <script>
        $(document).on('click', '#error', function(e) {
          if($('.email').val() == '' || $('.pwd').val() == ''){
          swal(
            "Error!", "Sorry, looks like some data are not filled, please try again !", "error"           
          )
          }
        });
      </script>
</div>
</body>
</html>