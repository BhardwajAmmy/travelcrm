<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?>
<?php $title="Primary Menu";$uf=1; if(isset($_REQUEST['uf'])){$uf=$_REQUEST['uf'];}else{header('location:manu_list.php?uf=1');}?>
<?php if($uf==2){$title="Secondary Menu";}?>
<?php $crm->get_head($title);?>
<body>
<?php $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb($title);?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
              <div class="card-body horizontal-icons-tab">
                <ul class="nav nav-tabs border-tab mb-0" id="bottom-tab" role="tablist">
                  <li class="nav-item nf"> <a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="manu_list.php?uf=1" role="tab"><i class="icofont icofont-building-alt"></i><span>Primary Menu</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="manu_list.php?uf=2" role="tab"><i class="icofont icofont-user-male"></i><span>Secondary Menu</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <?php if($uf==1){?>
                      <?php if(!isset($_REQUEST['idm'])){?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Add Primary Menu</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Page </span>
                              <input type="text" class="form-control" name="page" placeholder="Page" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Icon</span>
                              <input type="text" class="form-control" name="icon" placeholder="Icon" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Add_Primary_Menu"><i class="icon-user-plus position-left"></i> Add Primary Menu</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }else{ $data=$conn->query("SELECT *  FROM `tbl_menu`  where `id`='".base64_decode($_REQUEST['idm'])."'")->fetch(PDO::FETCH_ASSOC); ?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <input type="hidden" name="id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Update Primary Menu</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" value="<?php echo $data['name'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Page </span>
                              <input type="text" class="form-control" name="page" placeholder="Page" value="<?php echo $data['page'];?>"aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Icon</span>
                              <input type="text" class="form-control" name="icon" placeholder="Icon" value="<?php echo $data['icon'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" value="<?php echo $data['ord'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Update_Primary_Menu"><i class="icon-user-plus position-left"></i> Update Primary Menu</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }?>
                      <?php }elseif($uf==2){?>
                      <?php if(!isset($_REQUEST['idm'])){?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Add Secondary Menu</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Primary Menu</span>
                              <select class="form-select single-select" name="idm" id="idm" onChange="SearchData();" required>
                                <option selected value="">Select Primary Menu</option>
                                <?php $tag=$conn->query("select id,name from `tbl_menu` where del_status=0 and idm=0");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Page </span>
                              <input type="text" class="form-control" name="page" placeholder="Page" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-12  pull-right">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Add_Secondaryy_Menu"><i class="icon-user-plus position-left"></i> Add Secondary Menu</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }else{  $data = $conn->query("SELECT *  FROM `tbl_menu`  where `id`='".base64_decode($_REQUEST['idm'])."'")->fetch(PDO::FETCH_ASSOC);  ?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <input type="hidden" name="id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Update Secondary Menu</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Primary Menu</span>
                              <select class="form-select single-select" name="idm" id="idm" onChange="SearchData();" required>
                                <option  value="">Select Primary Menu</option>
                                 <?php $tag=$conn->query("select id,name from `tbl_menu` where del_status=0 and idm=0");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['idm']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?> 
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" value="<?php echo $data['name'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Page </span>
                              <input type="text" class="form-control" name="page" placeholder="Page" value="<?php echo $data['page'];?>"aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" value="<?php echo $data['ord'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-12  pull-right">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Update_Secondary_Menu"><i class="icon-user-plus position-left"></i> Update Secondary Menu</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }?>
                      <?php }?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="card">
              <div class="card-header p-3">
                <h5><?php echo $title;?> List</h5>
              </div>
              <div class="card-body horizontal-icons-tab">
                <ul class="nav nav-tabs border-tab mb-0" id="bottom-tab" role="tablist">
                  <li class="nav-item nf"> <a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="manu_list.php?uf=1" role="tab" aria-controls="h-home" aria-selected="true"> <i class="icofont icofont-building-alt"></i><span>Primary Menu</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="manu_list.php?uf=2" role="tab" aria-controls="h-profile" aria-selected="false"> <i class="icofont icofont-user-male"></i><span>Secondary Menu</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <?php if($uf==1){?>
                      <table id="data_table" class="display table-striped border" style="width:100%">
                        <thead class="table-dark" style="background-color:#6660ac;">
                          <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Page</th>
                            <th>Ord</th>
                            <th>Icon</th>
                            <th>Added By</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                      <?php }elseif($uf==2){?>
                      <table id="data_table" class="display table-striped border"   style="width:100%">
                        <thead class="table-dark" style="background-color:#6660ac;">
                          <tr>
                            <th>ID</th>
                            <th>Primary Menu</th>
                            <th>Name</th>
                            <th>Page</th>
                            <th>Ord</th>
                            <th>Added By</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                      <?php }?>
                    </div>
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
<script type="text/javascript" language="javascript" > 
$(document).ready(function () {GetData(); }); 
function SearchData(){ $('#data_table').DataTable().clear().destroy();  GetData();}
function GetData()
{
	var idm='';
	<?php if($uf==2){?> idm=$("#idm :selected").val();<?php }?>
	$('#data_table').DataTable({processing: true,serverSide: true,ajax: {url: 'ajax/manu_list.php',type: 'POST',data:{'uf':'<?php echo $uf;?>','idm':idm}}});
}
 
function Del(ID)
{ 
	if(confirm("Are you sure you want to Delete This Menu...?"))
	{
	window.location.href = 'action.php?uf=<?php echo $uf;?>&Del_Menu=' + ID;
	}
} 
</script>
</body>
</html>