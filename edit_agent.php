<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?>
<?php if(isset($_REQUEST['id'])) { $data=$conn->query("SELECT *  FROM `tbl_agent`  where `id`='".base64_decode($_REQUEST['id'])."'")->fetch(PDO::FETCH_ASSOC);  }else{header("locatiob:agent_list.php");}?>
<?php $crm->get_head("Update User - ".$data['name']);?>
<body>
<?php  $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb("Update User - ".$data['name']);?>
      <div class="container-fluid datatable-init">
       <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
              <div class="card-body">
                <form action="action.php" class="" method="post" enctype="multipart/form-data" >
                  <input type="hidden" name="id" value="<?php echo $data['id'];?>">
                  <fieldset class="content-group">
                  <legend class="text-bold">Basic Information</legend>
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Full Name</span>
                        <input type="text" class="form-control" name="name" placeholder="Full Name" value="<?php echo $data['name'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Email </span>
                        <input type="email" class="form-control" name="email" placeholder="Email" value="<?php echo $data['email'];?>"aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Mobile</span>
                        <input type="text" class="form-control" name="mobile" placeholder="Phone" value="<?php echo $data['mobile'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Address</legend>
                  <div class="row">
                    <div class="col-lg-8">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Address</span>
                        <input type="text" class="form-control" name="address" placeholder="Address" value="<?php echo $data['address'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">City</span>
                        <input type="text" class="form-control" name="city" placeholder="City"  value="<?php echo $data['city'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">State</span>
                        <input type="text" class="form-control" name="state" placeholder="State" value="<?php echo $data['state'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Country</span>
                        <input type="text" class="form-control" name="country" placeholder="Country" value="<?php echo $data['country'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Pincode</span>
                        <input type="text" class="form-control" name="pincode" placeholder="Pincode" value="<?php echo $data['pincode'];?>" aria-describedby="basic-addon1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Login Information</legend>
                  <div class="row">
                  <div class="col-lg-6">
                    <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Username</span>
                      <input type="text" class="form-control" name="uname" placeholder="Username" value="<?php echo $data['uname'];?>" aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Password</span>
                      <input type="text" class="form-control" name="passvalue" value="<?php echo $data['passvalue'];?>" placeholder="Password" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">User Position</legend>
                  <div class="row">
					<?php  
                    $stmt = $conn->prepare("select id,name from `tbl_tag` where `del_status`='0' and `idt`='2'");
                    $stmt->execute(); 
                    while( $tag_row = $stmt->fetch(PDO::FETCH_ASSOC))
                    {    
                        $data1 ="<div class='col-lg-3 mt-3'>";   
                        $check = $conn->prepare("select id from tbl_perm where uf=1 and idm='".$data['id']."' and iduf='".$tag_row['id']."'");
                        $check->execute(); 
                        
                        if($check->fetchColumn()>0)
                        {
                            $data1 = $data1 . "<label><input class='flat-red' checked='' onclick='updatepos(".$data['id'].",".$tag_row['id'].",1);'  type='checkbox'> $tag_row[name] </label>"; 
                        }
                        else
                        {
                            $data1 = $data1 . "<label><input class='flat-red' onclick='updatepos(".$data['id'].",".$tag_row['id'].",1);'  type='checkbox'> $tag_row[name] </label> ";
                        }
                        echo $data1 = $data1 ."</div>"; 
                    }?>
                  </div>
                  </fieldset>
                  <div class="col-lg-12 text-right pull-right">
                    <button type="submit" class="btn btn-primary legitRipple" name="Update_Agent"><i class="icon-user-plus position-left"></i> Update Agent</button>
                  </div>
                </form>
              </div>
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
<script>
 function updatepos(IDU,IDP,UF)
	 { 
			$.ajax({type: "POST",data: {USERPOS:'',IDU:IDU,IDP:IDP,UF:UF},url: "/inc/ajax.php",dataType: "html",async: false,success: function(data) 
			{
			  alert(data); 
			}
		  });  
	 }
</script>
</body>
</html>