<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();?>
<?php $title="Tag Type";$uf=1; if(isset($_REQUEST['uf'])){$uf=$_REQUEST['uf'];}else{header('location:tag_list.php?uf=1');}?>
<?php if($uf==2){$title="Tag";}?>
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
                  <li class="nav-item nf"><a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="tag_list.php?uf=1" role="tab"> <i class="icofont icofont-building-alt"></i><span>Manage Type</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="tag_list.php?uf=2" role="tab"> <i class="icofont icofont-user-male"></i><span>Manage Tag</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <?php if($uf==1){?>
                      <?php if(!isset($_REQUEST['id'])){?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Add Tag Type</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Type Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Alt Name </span>
                              <input type="text" class="form-control" name="name1" placeholder="Alt Name" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3 ">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Add_Tag_Type"><i class="icon-user-plus position-left"></i> Add Tag Type</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }else{ $data=$crm->conn()->query("SELECT *  FROM `tbl_tag`  where `id`='".base64_decode($_REQUEST['id'])."'")->fetch(PDO::FETCH_ASSOC);?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <input type="hidden" name="id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Update Primary Menu</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Type Name</span>
                              <input type="text" class="form-control" name="name" placeholder="Name" value="<?php echo $data['name'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Alt Name </span>
                              <input type="text" class="form-control" name="name1" placeholder="Alt Name" value="<?php echo $data['name1'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" value="<?php echo $data['ord'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3 lg-float-end">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Update_Tag_Type"><i class="icon-user-plus position-left"></i> Update Tag Type</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }?>
                      <?php }elseif($uf==2){?>
                      <?php if(!isset($_REQUEST['id'])){?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Add Tag</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Tag Type</span>
                              <select class="form-select single-select" name="idt" id="idt" onChange="SearchData();" required>
                                <option selected value="">Select Tag Type</option> 
                                <?php $tag=$crm->conn()->query("select id,name from `tbl_tag` where del_status='0' and idt='0'");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                 <option <?php if(isset($_REQUEST['idt'])){if($tag_row['id']== $_REQUEST['idt']){ echo "selected='selected'";}}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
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
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Alt Name </span>
                              <input type="text" class="form-control" name="name1" placeholder="Alt Name" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Currency</span>
                              <select class="form-select single-select" name="idc" required>
                                <option selected value="0">Select Currency</option>
                                <?php $tag=$crm->conn()->query("select id,name from `tbl_tag` where del_status=0 and idt='1'");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-9  pull-right">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Add_Tag"><i class="icon-user-plus position-left"></i> Add Tag</button>
                          </div>
                        </div>
                        </fieldset>
                      </form>
                      <?php }else{ $data=$crm->conn()->query("SELECT *  FROM `tbl_tag`  where `id`='".base64_decode($_REQUEST['id'])."'")->fetch(PDO::FETCH_ASSOC);?>
                      <form action="action.php" class="" method="post" >
                        <input type="hidden" name="uf" value="<?php echo $uf;?>">
                        <input type="hidden" name="id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Update Tag</legend>
                        <div class="row">
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Tag Type</span>
                              <select class="form-select single-select" name="idt" id="idt" onChange="SearchData();" required>
                                <option selected value="">Select Tag Type</option>
                                <?php $tag=$crm->conn()->query("select id,name from `tbl_tag` where del_status=0 and idt=0");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['idt']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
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
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Alt Name </span>
                              <input type="text" class="form-control" name="name1" placeholder="Alt Name" value="<?php echo $data['name1'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Order</span>
                              <input type="text" class="form-control" name="ord" placeholder="Order" value="<?php echo $data['ord'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="input-group mb-3"> <span class="input-group-text" id="basic-addon1">Currency</span>
                              <select class="form-select single-select" name="idc" required>
                                <option selected value="0">Select Currency</option>
                                <?php $tag=$crm->conn()->query("select id,name from `tbl_tag` where del_status=0 and idt='1'");
								 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['idc']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-9  pull-right">
                            <button type="submit" class="btn btn-primary legitRipple float-end" name="Update_Tag"><i class="icon-user-plus position-left"></i> Update Tag</button>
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
                  <li class="nav-item nf"> <a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="tag_list.php?uf=1" role="tab" aria-controls="h-home" aria-selected="true"> <i class="icofont icofont-building-alt"></i><span>Manage Type</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="tag_list.php?uf=2" role="tab" aria-controls="h-profile" aria-selected="false"> <i class="icofont icofont-user-male"></i><span>Manage Tag</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <?php if($uf==1){?>
                      <div class="table-responsive custom-scrollbar">
                        <table id="data_table" class="display table-striped border" style="width:100%">
                           <thead class="table-dark" style="background-color:#6660ac;">
                            <tr>
                              <th>ID</th>
                              <th>Name</th>
                              <th>Alt Name</th>
                              <th>Order</th>
                              <th>Added By</th>
                              <th style="width:80px">Action</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                      <?php }elseif($uf==2){?>
                      <div class="table-responsive custom-scrollbar">
                         <table id="data_table" class="display table-striped border" style="width:100%">
                          <thead class="table-dark" style="background-color:#6660ac;">
                            <tr>
                              <th>ID</th>
                              <th>Tag Type</th>
                              <th>Name</th>
                              <th>Alt Name</th>
                              <th>Order</th>
                              <th>Currency</th>
                              <th>Added By</th>
                              <th style="width:80px">Action</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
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
	var idt='';
	<?php if($uf==2){?> idt=$("#idt :selected").val();<?php }?> 
	$('#data_table').DataTable({processing: true,serverSide: true,ajax: {url: 'ajax/tag_list.php',type: 'POST',data:{'uf':'<?php echo $uf;?>','idt':idt}}});
}
 
function Del(ID)
{ 
	if(confirm("Are you sure you want to Delete This Tag...?"))
	{
	window.location.href = 'action.php?uf=<?php echo $uf;?>&Del_Tag=' + ID;
	}
} 
</script>
</body>
</html>