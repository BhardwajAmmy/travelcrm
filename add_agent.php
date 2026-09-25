<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();?>
<?php $crm->get_head('Add Agent');?>
<body>
<?php $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Add Agent');?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
              <div class="card-body">
                <form action="action.php" class="" method="post">
                  <fieldset class="content-group">
                  <legend class="text-bold">Basic Information</legend>
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Full Name</span>
                        <input type="text" class="form-control" name="name" placeholder="Full Name" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Email </span>
                        <input type="email" class="form-control" name="email" placeholder="Email" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Mobile</span>
                        <input type="text" class="form-control" name="mobile" placeholder="Phone" aria-describedby="basic-addon1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Address</legend>
                  <div class="row">
                    <div class="col-lg-8">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Address</span>
                        <input type="text" class="form-control" name="address" placeholder="Address" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">City</span>
                        <input type="text" class="form-control" name="city" placeholder="City" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">State</span>
                        <input type="text" class="form-control" name="state" placeholder="State" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Country</span>
                        <input type="text" class="form-control" name="country" placeholder="Country" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Pincode</span>
                        <input type="text" class="form-control" name="pincode" placeholder="Pincode" aria-describedby="basic-addon1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Login Information</legend>
                  <div class="row">
                  <div class="col-lg-6">
                    <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Username</span>
                      <input type="text" class="form-control" name="uname" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Password</span>
                      <input type="password" class="form-control" name="passvalue" placeholder="Password" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  </div>
                  </fieldset>
                  <div class="col-lg-12 text-right pull-right">
                    <button type="submit" class="btn btn-primary legitRipple" name="Add_Agent"><i class="icon-user-plus position-left"></i> Add Agent</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php $crm->get_footer();?>
</div>
</div>
<?php $crm->get_footer_script();?>
</body>
</html>