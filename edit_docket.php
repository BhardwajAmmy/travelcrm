<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn()?>
<?php 
if(isset($_REQUEST['id'])) 
{ 
	$data= $conn->query("SELECT *  FROM `tbl_docket`  where `id`='".base64_decode($_REQUEST['id'])."'")->fetch(PDO::FETCH_ASSOC);  
	$uf=0; if(isset($_REQUEST['uf'])){$uf=$_REQUEST['uf'];}else{header('location:edit_docket.php?id='.$_REQUEST['id'].'&uf=1');}
}
else
{
	header("locatiob:search_docket.php");
}
?>
<?php $check=$crm->check_higher(); $check_costing_update=$crm->check_costing_update();?>
<?php $title = 'Edit Docket - '.$data['id'];$crm->get_head($title);?>
<body>
<?php //$crm->loader();?>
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
                  <li class="nav-item nf"><a class="nav-link tab-info <?php if($uf==0){echo "active";}?>" href="edit_docket.php?id=<?php echo $_REQUEST['id'];?>&uf=0" role="tab"> <i class="icofont icofont-building-alt"></i><span>EDIT DOCKET</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="edit_docket.php?id=<?php echo $_REQUEST['id'];?>&uf=1" role="tab"> <i class="icofont icofont-user-male"></i><span>POST SALE</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="view_docket.php?id=<?php echo $_REQUEST['id'];?>&uf=0" role="tab"> <i class="icofont icofont-user-male"></i><span>VIEW DOCKET</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <?php if($uf==0){?>
                      <form class="row g-3 needs-validation custom-input" action="action.php" method="post" novalidate enctype="multipart/form-data"> 
                        <input type="hidden" name="added_on" value="<?php echo substr($data['added_on'],0,10);?>">
                        <input type="hidden" name="docket_id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Personal Information</legend>
                        <div class="row">
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Title</span>
                              <select class="form-select form-select-sm single-select" name="title" required>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='21'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">First Name</span>
                              <input type="text" class="form-control px-1 py-1 input-sm" name="fname" placeholder="First Name" value="<?php echo $data['fname'];?>" required>
                              <div class="invalid-feedback">Please Enter First Name.</div> 
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Last Name</span>
                              <input type="text" class="form-control px-1 py-1" name="lname" placeholder="Last Name" value="<?php echo $data['lname'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Email-1 </span>
                              <input type="email" class="form-control px-1 py-1" name="email1" placeholder="Email" value="<?php echo $data['email1'];?>" required>
                               <div class="invalid-feedback">Please Enter Email.</div> 
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Number</span>
                              <input type="text" class="form-control px-1 py-1" name="phone1" placeholder="Phone" value="<?php echo $data['phone1'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Alt Number</span>
                              <input type="text" class="form-control px-1 py-1" name="phone2" placeholder="Alt Number" value="<?php echo $data['phone2'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Email-2 </span>
                              <input type="email" class="form-control px-1 py-1" name="email2" placeholder="Email-2" value="<?php echo $data['email2'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">India Number</span>
                              <input type="text" class="form-control px-1 py-1" name="phone3" placeholder="India Number" value="<?php echo $data['phone3'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group">
                        <legend class="text-bold">Booking Information</legend>
                        <div class="row">
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Orgin</span>
                              <input type="text" class="form-control px-1 py-1 autoairport " name="book_origin" placeholder="Orgin" value="<?php echo $data['book_origin'];?>" required>
                              <div class="invalid-feedback">Please choose origin from list.</div> 
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Destination</span>
                              <input type="text" class="form-control px-1 py-1 autoairport" name="book_desti" placeholder="Destination" value="<?php echo $data['book_desti'];?>" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Depart Date</span>
                              <input type="text" class="form-control px-1 py-1 single_date" name="dep_date" placeholder="Depart Date" value="<?php echo substr($data['dep_date'],0,4)!="0000"?substr($data['dep_date'],0,10):'';?>">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Return Date</span>
                              <input type="text" class="form-control px-1 py-1 single_date" name="ret_date" placeholder="Arrival/Return" value="<?php echo substr($data['ret_date'],0,4)!="1970"?substr($data['ret_date'],0,10):'';?>">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Customer Type</span>
                              <select class="form-select form-select-sm single-select" name="cust_type" required>
                                <option value="">Select Customer Type</option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='27'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['cust_type']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Booking Source</span>
                              <select class="form-select form-select-sm single-select" name="book_source" required>
                                <option>Select Booking Source</option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='34'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['book_source']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Booking Status</span>
                              <select name="book_status" id="book_status" class="form-select form-select-sm single-select validate[required]" onChange="Check_Status();" required>
                                <option value="0">Select Booking Status</option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='5'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['book_status']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4" id="lost_reason_div" <?php if($data['book_status']!='32'){echo 'style="display:none;"';}?>>
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Lost Reason</span>
                              <select  name="lost_reason" id="lost_reason" class="form-select form-select-sm single-select" onChange="Check_Reason();" >
                                <option value="">Select Lost Reason</option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='37'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['lost_reason']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4" id="follow_up_div" <?php if($data['book_status']!='33'){echo 'style="display:none;"';}?>>
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Follow Up Date </span>
                              <input type="text" name="follow_up" id="follow_up" value="<?php  if(substr($data['sale_date'],0,10)!="1970-01-01"){echo substr($data['follow_up'],0,10);}?>" class="form-control px-1 py-1 single_date" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4" id="sale_date_div" <?php if($data['book_status']!='30'){echo 'style="display:none;"';}?>>
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Sold Date</span>
                              <input  type="text" name="sale_date" id="sale_date"  value="<?php  if(substr($data['sale_date'],0,10)!="1970-01-01"){echo substr($data['sale_date'],0,10);}?>" class="form-control px-1 py-1 single_date" aria-describedby="basic-addon1">
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Visa Status</span>
                              <select name="v_status" class="form-select form-select-sm single-select validate[required]">
                                <option value="0">Select Visa Status</option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='39'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['v_status']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Nationality </span>
                              <select name="nationality" class="form-select form-select-sm single-select validate[required]">
                                <option value="">Select Nationality </option>
                                <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='38'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                <option <?php if($tag_row['id']== $data['nationality']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                <?php }?>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-12" id="lost_other_reason_div"  <?php if($data['lost_reason']!='40'){echo 'style="display:none;"';}?>>
                            <div class="input-group text"> <span class="input-group-text px-1 py-1">Lost Other Reason</span>
                              <input autocomplete="off" type="text" name="lost_other" id="lost_other"  class="form-control px-1 py-1">
                            </div>
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group mt-15" id="passenger_detail"  >
                        <legend class="text-bold">Passenger  Information</legend>
                        <table class="display table-bordered border text-center"  width="100%">
                          <thead class="table-dark" style="background-color:#6660ac;">
                            <tr>
                              <th class="p-1 text-center">First name</th>
                              <th class="p-1 text-center">Last name</th>
                              <th class="p-1 text-center">Nationality</th>
                              <th class="p-1 text-center">Visa Status</th>
                              <th class="p-1 text-center" style="width: 100px;">Action</th>
                            </tr>
                          </thead>
                          <tbody id="myTable">
                            <?php $data3=$conn->query("select * from `tbl_passenger` where `docket_id`='$data[id]'");while($row3 = $data3->fetch(PDO::FETCH_ASSOC)){?>
                            <tr id="passenger_<?php echo $row3['id'];?>">
                              <td><input type="hidden" name="passenger_info[]" value="<?php echo $row3['id'];?>">
                                <input type="text" class="form-control px-1 py-1 w-100" name="first_name<?php echo $row3['id'];?>" value="<?php echo $row3['first_name'];?>"></td>
                              <td><input type="text" class="form-control px-1 py-1 w-100" name="last_name<?php echo $row3['id'];?>"  value="<?php echo $row3['last_name'];?>"></td>
                              <td><select name="nationality1<?php echo $row3['id'];?>" class="form-select form-select-sm single-select validate[required]">
                                  <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='38'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                  <option <?php if($tag_row['id']== $row3['nationality']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                  <?php }?>
                                </select></td>
                              <td><select name="visa_status<?php echo $row3['id'];?>" class="form-select form-select-sm single-select validate[required]">
                                  <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='39'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                  <option <?php if($tag_row['id']== $row3['visa_status']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                  <?php }?>
                                </select></td>
                              <td><button class="btn btn-outline-danger btn-sm px-2 py-1 float-center" type="button" title="View" onClick="DelPassen(<?php echo $row3['id'];?>);" ><i class="fa fa-trash"></i></button></td>
                            </tr>
                            <?php }?>
                          </tbody>
                        </table>
                        <br>
                        <button onClick="Add_Passenger()" type="button" class="btn btn-outline-primary btn-sm px-2 py-1">ADD MORE <i class="fa fa-user-plus"></i></button>
                        <button onClick="Del_Passenger()" type="button" class="btn btn-outline-danger btn-sm px-2 py-1" >DELETE <i class="fa fa-user-minus"></i></button>
                        </fieldset>
                        <fieldset class="content-group">
                        <legend class="text-bold">Flight Information</legend>
                        <div class="row">
                          <div class="col-lg-12">
                            <fieldset class="content-group autofill mt-15 mb-10 p-1">
                            <legend class="text-bold">Topline  Management</legend>
                            <div class="row">
                              <div class="col-lg-4 mb-10">
                                <div class="input-group "> <span class="input-group-text px-1 py-1">Topline</span>
                                  <input type="text" name="topline" id="topline" value="<?php echo $data['topline'];?>"  class="form-control px-1 py-1"  onkeyup="GetTopline();">
                                </div>
                              </div>
                              <div class="col-lg-4 mb-10">
                                <div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Currency</span>
                                  <select data-placeholder="Select Currency" name="currency" id="currency" class="form-select form-select-sm single-select form-control px-1 py-1" onChange="GetTopline();">
                                    <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='1'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                                    <option <?php if($tag_row['id']== $data['currency']){ echo "selected='selected'";}?> value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                                    <?php }?>
                                  </select>
                                </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="input-group mb-1"> <span class="input-group-text px-1 py-1" id="basic-addon1">Amount In USD</span>
                                  <input  type="text" name="topline_usd"  value="<?php echo $data['topline_usd'];?>" id="topline_usd" class="form-control px-1 py-1" aria-describedby="basic-addon1">
                                </div>
                              </div>
                            </div>
                            </fieldset>
                          </div>
                          <div class="col-lg-12">
                            <fieldset class="content-group">
                            <legend class="text-bold">PNR Information</legend>
                            <div class="row">
                              <div class="col-lg-12">
                                <?php   
								 $topline_total_usd="0.00"; 
								 $cost_total_usd="0.00"; 
								 $margin_total_usd="0.00";   
		
								 $topline_total_cad="0.00"; 
								 $cost_total_cad="0.00"; 
								 $margin_total_cad="0.00"; 						 
		
								 $topline_total_inr="0.00"; 
								 $cost_total_inr="0.00"; 
								 $margin_total_inr="0.00"; 
								 
								 $update_pnr="";
								 $readonly="";
		   
		   
							      $data3=$conn->query("select * from `tbl_pnrinfo` where `docket_id`='$data[id]'");while($row3 = $data3->fetch(PDO::FETCH_ASSOC))
								  {
								    
							      $update_pnr.='<fieldset class="content-group mt-10" id="pnr_'.$row3['id'].'"><legend class="text-bold">PNR - '.$row3['pnr'].'</legend><div class="row">'; 
								  $update_pnr.='<input type="hidden" class="form-control px-1 py-1 w-100" name="pnr_info[]" value="'.$row3['id'].'"/>';  
								   
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">PNR</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[6],maxSize[6]]" name="pnr1'.$row3['id'].'" value="'.$row3['pnr'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Adult</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="adult'.$row3['id'].'" value="'.$row3['adult'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Child</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="child'.$row3['id'].'" value="'.$row3['child'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-2 ">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Infant</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="infant'.$row3['id'].'" value="'.$row3['infant'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';  
								  
								  $update_pnr.='<div class="col-lg-1  text-right">';
								  $update_pnr.='<button class="btn btn-outline-danger btn-sm px-2 py-1 float-end"  type="button" title="Delete"  onClick="DelPNR('.$row3['id'].');"> <i class="fa fa-trash"></i> </button>';  
								  $update_pnr.='</div>';  
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Airline</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[2],maxSize[2]]" name="airlines'.$row3['id'].'" value="'.$row3['airlines'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								 
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">GDS</span>'; 
								  $update_pnr.='<select name="gds'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]">'; 
								  $update_pnr.='<option value="">Select GDS</option>';  
								  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='41'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))  
								  { 						  
									  if($readonly!="")
									  {  
											$update_pnr.='<option ';
											if($row3['gds']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
									  }
									  else
									  {  
											$update_pnr.='<option ';
											if($row3['gds']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
									  }   
								  } 						 
								  $update_pnr.='</select>'; 
								  $update_pnr.='</div></div>'; 
								 
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Topline</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="topline1'.$row3['id'].'" value="'.$row3['topline'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>'; 
								  
								  if($check_costing_update>0){
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Supplier</span>'; 
								  $update_pnr.='<select name="supplier'.$row3['id'].'" class="form-select form-select-sm single-select" required="">'; 
								  $update_pnr.='<option value="">Select Supplier</option>';  
								  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='3'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 
								  { 						  
									  if($readonly!="")
									  {  
											$update_pnr.='<option ';
											if($row3['supplier']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
									  }
									  else
									  {  
											$update_pnr.='<option ';
											if($row3['supplier']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
									  }   
								  } 						 
								  $update_pnr.='</select>'; 
								  $update_pnr.='</div></div>';   
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Ticket Cost</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="cost'.$row3['id'].'" value="'.$row3['cost'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Issuance</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="isuance'.$row3['id'].'" value="'.$row3['isuance'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">SVC MCO</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="mco'.$row3['id'].'" value="'.$row3['mco'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">GST</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="gst'.$row3['id'].'" value="'.$row3['gst'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Commission</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="commi'.$row3['id'].'" value="'.$row3['commi'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Drop Net</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="dopnet'.$row3['id'].'" value="'.$row3['dopnet'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Insurance/Other</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="insurance'.$row3['id'].'" value="'.$row3['insurance'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';
								  
								   
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Breaking Charge</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="bank_chrg'.$row3['id'].'" value="'.$row3['bank_chrg'].'" '.$readonly.'/>';
								  $update_pnr.='</div></div>'; 
								  
								  if(substr($row3['pnr_departure'],0,4)=='1970'){$row3['pnr_departure']="";}
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Depart Date</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date validate[required]" name="pnr_departure'.$row3['id'].'" value="'.substr($row3['pnr_departure'],0,10).'" '.$readonly.'/>';
								  $update_pnr.='</div></div>'; 
								  
								  if(substr($row3['pnr_return'],0,4)=='1970'){$row3['pnr_return']="";}
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Return Date</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="pnr_return'.$row3['id'].'" value="'.substr($row3['pnr_return'],0,10).'" '.$readonly.'/>';
								  $update_pnr.='</div></div>';  
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">Ticket Status</span>'; 
								  $update_pnr.='<select name="pnr_st'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]">'; 
								  $update_pnr.='<option value="">Select Ticket Status</option>';                     
								 $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='43'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))  
								  { 						  
									  if($readonly!="")
									  {  
											$update_pnr.='<option ';
											if($row3['pnr_st']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
									  }
									  else
									  {  
											$update_pnr.='<option ';
											if($row3['pnr_st']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
									  }   
								  } 						 
								  $update_pnr.='</select>'; 
								  $update_pnr.='</div></div>'; 
								  
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">COST FINAL</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" value="'.$row3['final_cost'].'"  />';
								  $update_pnr.='</div></div>';
								  }
								  $update_pnr.='<div class="col-lg-3">';
								  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1 px-1 py-1">GPM FINAL</span>';
								  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" value="'.$row3['margin'].'"  />';
								  $update_pnr.='</div></div>';  
									
								  $update_pnr.='</row></fieldset>';						  
		
								 /*$topline_total_usd=$topline_total_usd+$row3['topline_usd']; 
								 $cost_total_usd=$cost_total_usd+$row3['cost_usd']; 
								 $margin_total_usd=$margin_total_usd+$row3['margin']; 						 
		
								 $topline_total_cad=$topline_total_cad+$row3['topline_cad'];
								 $cost_total_cad=$cost_total_cad+$row3['cost_cad']; 
								 $margin_total_cad=$margin_total_cad+$row3['margin_cad'];						 
		
								 $topline_total_inr=$topline_total_inr+$row3['topline_inr']; 
								 $cost_total_inr=$cost_total_inr+$row3['cost_inr']; 
								 $margin_total_inr=$margin_total_inr+$row3['margin_inr']; */
		
							  }  
							   $update_pnr.='<div class="row"><div class="col-lg-12" id="pnr_div"></div></div>';  
							   ?>
                                <?php echo $update_pnr;?> </div>
                            </div>
                            <div class="col-lg-12" id="pnr_div"></div>
                            </fieldset>
                          </div>
                          <div class="col-lg-6">
                            <button onClick="Add_PNR()" type="button" class="btn btn-outline-primary btn-sm px-2 py-1">ADD MORE PNR<i class="mx-1 fa fa-id-card"></i></button>
                          </div>
                          <div class="col-lg-6">
                            <button type="submit" class="btn btn-success btn-sm float-end px-2" name="Update_Docket">Update Docket <i class="fa fa-check-double"></i></button>
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group mt-15" id="attachment_detail">
                        <legend class="text-bold">Attachment  Information</legend>
                        <div class="form-group">
                          <div class="col-lg-12">
                            <div class="input-group mb-1">
                              <input type="file" class="form-control" id="inputGroupFile02" name="attach[]" multiple>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <table class="display table-bordered border text-center" width="100%">
                              <thead class="table-dark" style="background-color:#6660ac;">
                                <tr>
                                <tr>
                                  <th class="p-1 text-center">SR.NO</th>
                                  <th class="p-1 text-center">File Name</th>
                                  <th class="p-1 text-center">File Type</th>
                                  <th class="p-1 text-center">File Size</th>
                                  <th class="p-1 text-center" style="width: 100px;">Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php $sr=1; $data3=$conn->query("select * from `tbl_attach` where `docket_id`='$data[id]'");while($row3 = $data3->fetch(PDO::FETCH_ASSOC)){?>
                                <tr id="attach_<?php echo $row3['id'];?>">
                                  <td><?php echo $sr;?></td>
                                  <td><?php echo $row3['file_name'];?></td>
                                  <td><?php echo $row3['file_type'];?></td>
                                  <td><?php echo $row3['file_size'];?></td>
                                  <td><a title="Delete" href="attach/DID_<?php echo $data['id'];?>/<?php echo $row3['file_name'];?>" target="_blank">
                                    <button class="btn btn-outline-success btn-sm px-2 py-1 float-center mx-1" type="button" title="View"><i class="fa fa-eye"></i></button>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm px-2 py-1 float-center mx-1" type="button" title="Delete" onClick="DelAttach(<?php echo $row3['id'];?>);"> <i class="fa fa-trash"></i> </button></td>
                                </tr>
                                <?php $sr++;}?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group mt-15">
                        <legend class="text-bold">Comment/Remarks</legend>
                        <textarea rows="3" cols="5" class="form-control validate[required]" name="remark_data" placeholder="Enter Your Comment/Remark"></textarea>
                        <ul class="nav nav-tabs nav-primary mt-3" role="tablist">
                          <li class="nav-item" role="presentation"> <a class="nav-link active" data-bs-toggle="tab" href="#Remarks" role="tab" aria-selected="true">
                            <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class='bx bx-message-rounded-detail font-18 me-1'></i> </div>
                              <div class="tab-title">Remarks</div>
                            </div>
                            </a> </li>
                          <?php if($check>0){?>
                          <li class="nav-item" role="presentation"> <a class="nav-link" data-bs-toggle="tab" href="#Complete" role="tab" aria-selected="false">
                            <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class='bx bx-message-detail font-18 me-1'></i> </div>
                              <div class="tab-title">Complete Remarks</div>
                            </div>
                            </a> </li>
                          <?php }?>
                        </ul>
                        <div class="tab-content py-3">
                          <div class="tab-pane fade active show" id="Remarks" role="tabpanel">
                            <table class="display table-bordered border text-center" width="100%">
                              <thead class="table-dark" style="background-color:#6660ac;">
                                <tr>
                                <tr>
                                  <th class="p-1 text-center">SR.NO</th>
                                  <th class="p-1 text-center">Remark</th>
                                  <th class="p-1 text-center">Remark_By</th>
                                  <th class="p-1 text-center">Remark_Date</th>
                                </tr>
                              </thead>
                              <?php $sr=1;$data5=$conn->query("select *,(SELECT name FROM `tbl_agent` where `tbl_remark`.`added_by`=id )byname from `tbl_remark` where docket_id='$data[id]' and uf='0' and remark like '%Commented%' ");
						  while($row5 = $data5->fetch(PDO::FETCH_ASSOC))
						 { ?>
                              <tr>
                                <td><?php echo $sr;?></td>
                                <td><?php echo $row5['remark'];?></td>
                                <td><?php echo $row5['byname'];?></td>
                                <td><?php echo $row5['added_on'];?></td>
                              </tr>
                              <?php $sr++; }?>
                              </tbody>
                              
                            </table>
                          </div>
                          <div class="tab-pane fade" id="Complete" role="tabpanel">
                            <table class="display table-bordered border text-center" width="100%">
                              <thead class="table-dark" style="background-color:#6660ac;">
                                <tr>
                                <tr>
                                  <th class="p-1 text-center">SR.NO</th>
                                  <th class="p-1 text-center">Remark</th>
                                  <th class="p-1 text-center">Remark_By</th>
                                  <th class="p-1 text-center">Remark_Date</th>
                                </tr>
                              </thead>
                              <?php $sr=1;$data5=$conn->query("select *,(SELECT name FROM `tbl_agent` where `tbl_remark`.`added_by`=id )byname from `tbl_remark` where docket_id='$data[id]' and uf='0' and remark like '%Commented%' ");while($row5 = $data5->fetch(PDO::FETCH_ASSOC)){?>
                              <tr>
                                <td><?php echo $sr;?></td>
                                <td><?php echo $row5['remark'];?></td>
                                <td><?php echo $row5['byname'];?></td>
                                <td><?php echo $row5['added_on'];?></td>
                              </tr>
                              <?php $sr++; }?>
                              </tbody>
                              
                            </table>
                          </div>
                        </div>
                        </fieldset>
                        <div class="row">
                          <div class="col-lg-12">
                            <button type="submit" class="btn btn-success btn-sm float-end  px-2" name="Update_Docket">Update Docket <i class="fa fa-check-double"></i></button>
                          </div>
                        </div>
                      </form>
                      <?php } elseif($uf==1){?>
                      <form class="row g-3 needs-validation custom-input" action="action.php"  method="post" novalidate enctype="multipart/form-data">
                        <input type="hidden" name="added_on" value="<?php echo substr($data['added_on'],0,10);?>">
                        <input type="hidden" name="docket_id" value="<?php echo $data['id'];?>">
                        <fieldset class="content-group">
                        <legend class="text-bold">Flight Information</legend>
                        <div class="row">
                          <div class="col-lg-12">
                            <fieldset class="content-group">
                            <legend class="text-bold">PNR Information</legend>
                            <div class="row">
                              <div class="col-lg-12">
                                <?php   
						 $topline_total_usd="0.00"; 
						 $cost_total_usd="0.00"; 
						 $margin_total_usd="0.00";   

						 $topline_total_cad="0.00"; 
						 $cost_total_cad="0.00"; 
						 $margin_total_cad="0.00"; 						 

						 $topline_total_inr="0.00"; 
						 $cost_total_inr="0.00"; 
						 $margin_total_inr="0.00"; 
						 
					     $update_pnr="";
						 $readonly="";
						 
						 $data3=$conn->query("select * from `tbl_pspnrinfo` where `docket_id`='$data[id]'");while($row3 = $data3->fetch(PDO::FETCH_ASSOC))
						 { 

						  $update_pnr.='<fieldset class="content-group mt-10" id="pnr_'.$row3['id'].'"><legend class="text-bold">PNR - '.$row3['pnr'].'</legend><div class="row">'; 
						  $update_pnr.='<input type="hidden" class="form-control w-100" name="ps_pnrinfo[]" value="'.$row3['id'].'"/>';  
						   
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Concern</span>'; 
						  $update_pnr.='<select name="concern'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]" >'; 
						  $update_pnr.='<option value="">Select Concern</option>';                     
						   $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='89'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
						  {   
							$update_pnr.='<option ';if($row3['concern']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
						  } 						 
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Agent</span>'; 
						  $update_pnr.='<select name="agent'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]">'; 
						  $update_pnr.='<option value="">Select Agent</option>';                     
						   $tag=$conn->query("select id,name from `tbl_agent` where `del_status`='0' and id!=1");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
						  {   
							$update_pnr.='<option ';if($row3['agent']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
						  } 						 
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Status</span>'; 
						  $update_pnr.='<select name="status'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]">';  
						  $update_pnr.='<option value="">Select Status</option>';  
						  $update_pnr.='<option ';if($row3['status']== "Open"){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="Open">Open</option>';
						  $update_pnr.='<option ';if($row3['status']== "Close"){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="Close">Close</option>';  
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
						  
						  if(substr($row3['ps_date'],0,4)=='0000'){$row3['ps_date']="";} 
						  $update_pnr.='<div class="col-lg-2">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Date</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="ps_date'.$row3['id'].'" value="'.$row3['ps_date'].'" />';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-1  text-right">';
						  $update_pnr.='<button class="btn btn-outline-danger btn-sm px-2 py-1 float-end"  type="button" title="Delete" onClick="DelPSPNR('.$row3['id'].');"> <i class="fa fa-trash"></i> </button>';  
						  $update_pnr.='</div>';  
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">PNR</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[6],maxSize[6]]" name="pnr'.$row3['id'].'" value="'.$row3['pnr'].'"/>';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Adult</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="adult'.$row3['id'].'" value="'.$row3['adult'].'" />';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Child</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="child'.$row3['id'].'" value="'.$row3['child'].'" />';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Infant</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="infant'.$row3['id'].'" value="'.$row3['infant'].'" />';
						  $update_pnr.='</div></div>';  
						  
						 
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Airline</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[2],maxSize[2]]" name="airlines'.$row3['id'].'" value="'.$row3['airlines'].'" />';
						  $update_pnr.='</div></div>';
						  
						//  if($check>0){ 
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GDS</span>'; 
						  $update_pnr.='<select name="gds'.$row3['id'].'"  class="form-select form-select-sm single-select validate[required]">'; 
						  $update_pnr.='<option value="">Select GDS</option>';                     
						  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='41'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
						  {   
							$update_pnr.='<option ';if($row3['gds']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
						  } 						 
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
						 
						 
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Supplier</span>'; 
						  $update_pnr.='<select name="supplier'.$row3['id'].'"  class="form-select form-select-sm single-select" required="">'; 
						  $update_pnr.='<option value="">Select Supplier</option>';                     
						  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='3'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
						  {   
							$update_pnr.='<option ';if($row3['supplier']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>'; 
						  } 						 
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
						   
						 
						 
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Topline</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="topline'.$row3['id'].'" value="'.$row3['topline'].'" />';
						  $update_pnr.='</div></div>';
						  
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Penalty</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="cost'.$row3['id'].'" value="'.$row3['cost'].'" />';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Fare Diff.</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="fare_diff'.$row3['id'].'" value="'.$row3['fare_diff'].'"/>';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Re-Issuance</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="isuance'.$row3['id'].'" value="'.$row3['isuance'].'" />';
						  $update_pnr.='</div></div>';
						  
							$update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">SVC MCO</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="mco'.$row3['id'].'" value="'.$row3['mco'].'" />';
						  $update_pnr.='</div></div>';
						  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GST</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="gst'.$row3['id'].'" value="'.$row3['gst'].'" />';
						  $update_pnr.='</div></div>'; 
							
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Insurance/Other</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="insurance'.$row3['id'].'" value="'.$row3['insurance'].'" />';
						  $update_pnr.='</div></div>'; 
						   
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Breaking Charge</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="bank_chrg'.$row3['id'].'" value="'.$row3['bank_chrg'].'" />';
						  $update_pnr.='</div></div>'; 
						  
						  if(substr($row3['pnr_departure'],0,4)=='0000'){$row3['pnr_departure']="";}  
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Depart Date</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date validate[required]" name="pnr_departure'.$row3['id'].'" value="'.$row3['pnr_departure'].'" />';
						  $update_pnr.='</div></div>'; 
						  
						  if(substr($row3['pnr_return'],0,4)=='0000'){$row3['pnr_return']="";} 
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Return Date</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="pnr_return'.$row3['id'].'" value="'.$row3['pnr_return'].'" />';
						  $update_pnr.='</div></div>';  
							
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Ticket Status</span>'; 
						  $update_pnr.='<select name="pnr_st'.$row3['id'].'" class="form-select form-select-sm single-select validate[required]">'; 
						  $update_pnr.='<option value="">Select Ticket Status</option>';                     
						  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='43'"); while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))  			
						  {   
							$update_pnr.='<option ';if($row3['pnr_st']== $tag_row['id']){  $update_pnr.=' selected="selected"';}   $update_pnr.=' value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';  
						  } 						 
						  $update_pnr.='</select>'; 
						  $update_pnr.='</div></div>';
							
						 
						  $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">COST FINAL</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" value="'.$row3['final_cost'].'"  />';
						  $update_pnr.='</div></div>';
						  
						   $update_pnr.='<div class="col-lg-3">';
						  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GPM FINAL</span>';
						  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" value="'.$row3['margin'].'"  />';
						  $update_pnr.='</div></div>'; 

                          $update_pnr.='</row></fieldset>';		 
					  } 
					  
					   
					   $update_pnr.='<div class="row"><div class="col-lg-12" id="pnr_div"></div></div>'; 
					   
					   ?>
                                <?php echo $update_pnr;?> </div>
                            </div>
                            <div class="col-lg-12" id="pnr_div"></div>
                            </fieldset>
                          </div>
                          <div class="col-lg-6">
                            <button onClick="Add_PSPNR()" type="button" class="btn btn-outline-primary btn-sm px-2 py-1">ADD MORE PNR<i class="mx-1 fa fa-id-card"></i></button> 
                          </div>
                          <div class="col-lg-6">
                          <button type="submit" class="btn btn-info btn-sm float-end px-2" name="Update_PS_Docket">Update Docket <i class="fa fa-check-double"></i></button> 
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group mt-15" id="attachment_detail">
                        <legend class="text-bold">Attachment  Information</legend>
                        <div class="form-group">
                          <div class="col-lg-12">
                            <div class="input-group mb-3">
                              <input type="file" class="form-control" id="inputGroupFile02" name="attach[]" multiple>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <table class="display table-bordered  border dataTable text-center"  width="100%">
                               <thead class="table-dark" style="background-color:#6660ac;">
                                <tr>
                                  <th class="p-1 text-center" width="10%">Sr No.</th>
                                  <th class="p-1 text-center"> File Name</th>
                                  <th class="p-1 text-center"> File Type</th>
                                  <th class="p-1 text-center"> File Size</th>
                                  <th class="p-1 text-center" width="120px" > <strong>Action</strong>
                                    </td>
                                </tr>
                              </thead> 
                              <tbody>
                                <?php  $sr=1; 
								
								$tag=$conn->query("select * from `tbl_attach` where `docket_id`='$data[id]' and `uf`='1'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))  
								{?>
                                <tr id="attach_<?php echo $row3['id'];?>">
                                  <td><?php echo $sr;?></td>
                                  <td><?php echo $row3['file_name'];?></td>
                                  <td><?php echo $row3['file_type'];?></td>
                                  <td><?php echo $row3['file_size'];?></td>
                                  <td><a title="Delete" href="attach/DID_<?php echo $data['id'];?>/<?php echo $row3['file_name'];?>" target="_blank">
                                    <button class="btn btn-info btn-sm" type="button" title="View"><i class="bi bi-eye-fill"></i></button>
                                    </a>
                                    <button class="btn btn-danger btn-sm" type="button" title="Delete" onClick="DelAttach(<?php echo $row3['id'];?>);"> <i class="bi bi-trash-fill"></i> </button></td>
                                </tr>
                                <?php $sr++;}?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                        </fieldset>
                        <fieldset class="content-group mt-15">
                        <legend class="text-bold">Comment/Remarks</legend>
                        <textarea rows="3" cols="5" class="form-control validate[required]" name="remark_data" placeholder="Enter Your Comment/Remark"></textarea>
                        <ul class="nav nav-tabs nav-primary mt-3" role="tablist">
                          <li class="nav-item" role="presentation"> <a class="nav-link active" data-bs-toggle="tab" href="#Remarks" role="tab" aria-selected="true">
                            <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class='bx bx-message-rounded-detail font-18 me-1'></i> </div>
                              <div class="tab-title">Remarks</div>
                            </div>
                            </a> </li>
                        </ul>
                        <div class="tab-content py-3">
                          <div class="tab-pane fade active show" id="Remarks" role="tabpanel">
                            <table class="table table-bordered mt-15" width="100%">
                              <thead>
                                <tr>
                                  <th width="30px">SR.NO</th>
                                  <th>Remark</th>
                                  <th width="100px">Remark_By</th>
                                  <th width="190px">Remark_Date</th>
                                </tr>
                              </thead>
                              <?php $sr=1; 
							  $data5=$conn->query("select *,(SELECT name FROM `tbl_agent` where `tbl_remark`.`added_by`=id )byname from `tbl_remark` where docket_id='$data[id]' and uf='1'");while($row5 = $data5->fetch(PDO::FETCH_ASSOC))  
							  { ?>
                              <tr>
                                <td><?php echo $sr;?></td>
                                <td><?php echo $row5['remark'];?></td>
                                <td><?php echo $row5['byname'];?></td>
                                <td><?php echo $row5['added_on'];?></td>
                              </tr>
                              <?php $sr++; }?>
                              </tbody>
                              
                            </table>
                          </div>
                        </div>
                        </fieldset>
                        <div class="row">
                          <div class="col-lg-12 text-right pull-right">
                           <button type="submit" class="btn btn-info btn-sm float-end px-2" name="Update_PS_Docket">Update Docket <i class="fa fa-check-double"></i></button>
                          </div>
                        </div>
                      </form>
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
<script src="assets/js/form-validation-custom.js"></script>
<script src="assets/js/height-equal.js"></script>
<script>
$(document).ready(function () {
		$('.autoairport').typeahead({
			source: function (query, result) {
				$.ajax({
					url: "airport.php",
					data: 'query=' + query,            
					dataType: "json",
					type: "POST",
					success: function (data) {
						result($.map(data, function (item) {
							return item;
						}));
					}
				});
			}
		}); 
	});
		
		
 function DelAttach(ID)
{
  if(confirm("Are you sure you want to Delete This Attachment ...?"))
  { 
		 $.ajax({type: "POST",data: {Del_Attach:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){$("#attach_"+ID).hide();}}); 
  } 
}

 function DelPSAttach(ID)
{
  if(confirm("Are you sure you want to Delete This Attachment ...?"))
  { 
		 $.ajax({type: "POST",data: {Del_PSAttach:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){$("#attach_"+ID).hide();}}); 
  } 
}

function DelPNR(ID)
{
  if(confirm("Are you sure you want to Delete This PNR ...?"))
  { 
		 $.ajax({type: "POST",data: {Del_PNR:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){$("#pnr_"+ID).hide();}}); 
  } 
}

function DelPSPNR(ID)
{
  if(confirm("Are you sure you want to Delete This PNR ...?"))
  { 
		 $.ajax({type: "POST",data: {Del_PSPNR:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){$("#pnr_"+ID).hide();}}); 
  } 
}


 function DelPassen(ID)
{
   if(confirm("Are you sure you want to Delete This Passenger ...?"))
  { 
		 $.ajax({type: "POST",data: {Del_Passen:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){$("#passenger_"+ID).hide();}}); 
  } 
}
 
function Add_PNR()
{ 
	 $.ajax({type: "POST",data: {Add_PNR:''},url: "action.php",dataType: "html",async: false,success: function(data){ $('#pnr_div').append(data); flatpickr(".single_date",{minDate: "today",dateFormat: "Y-m-d"});}});  
	  
}
function Add_PSPNR()
{ 
	 $.ajax({type: "POST",data: {Add_PSPNR:''},url: "action.php",dataType: "html",async: false,success: function(data){ $('#pnr_div').append(data); flatpickr(".single_date",{minDate: "today",dateFormat: "Y-m-d"});}});  
	  
}

function DelPnr1(ID)
{
		 $("#rand_"+ID).hide();  
} 
function Check_Reason()
{
       if($("#lost_reason :selected").val()=='40')
		{
		     $("#lost_other_reason_div").show(); 
			 $("#lost_other_reason").removeClass("form-control");
			 $("#lost_other_reason").addClass("form-control validate[required]");
		}
		else 
		{
		    $("#lost_other_reason_div").hide();
		    $("#lost_other_reason").removeClass("form-control validate[required]");
			$("#lost_other_reason").addClass("form-control");
		}
}

function Check_Status()
{
		if($("#book_status :selected").val()=='32')
		{
		     $("#follow_up_div").hide();
			 $("#lost_reason_div").show();
		     $("#sale_date_div").hide();
			 $("#lost_reason").removeClass("form-control"); 
			 $("#lost_reason").addClass("form-control validate[required]"); 
		}
		else if($("#book_status :selected").val()=='33')
		{
		     $("#follow_up_div").show();
		     $("#sale_date_div").hide();
			 $("#lost_reason_div").hide();
			 $("#sale_date").removeClass("validate[required]");
			 $("#lost_reason").removeClass("validate[required]");
			 $("#lost_other_reason").removeClass("validate[required]");
			 $("#follow_up").addClass("form-control single_date validate[required]");
		}
		else if($("#book_status :selected").val()=='30')
		{
		   $("#follow_up_div").hide();
		   $("#sale_date_div").show(); 
		   $("#lost_reason_div").hide(); 
		   $("#follow_up").removeClass("validate[required]");
		   $("#lost_reason").removeClass("validate[required]");
		   $("#lost_other_reason").removeClass("validate[required]"); 
		   //$("#sale_date").addClass("form-control satedate validate[required]");
		} 
		else
		{
		   $("#follow_up_div").hide();
		   $("#sale_date_div").hide();
		   $("#lost_reason_div").hide();
		   $("#lost_other_reason_div").hide();
		   $("#follow_up").removeClass("validate[required]");
		   $("#lost_reason").removeClass("validate[required]");
		   $("#lost_other_reason").removeClass("validate[required]");
		   $("#sale_date").removeClass("validate[required]");
		} 
}
var globalTimeout = null; 
 
function Add_Passenger() 
{
    var table = document.getElementById("myTable");  
	var rowCount = table.rows.length;
	var row = table.insertRow(rowCount); 
    var cell1 = row.insertCell(0);
    var cell2 = row.insertCell(1); 
	var cell3 = row.insertCell(2);
	var cell4 = row.insertCell(3);  
	var cell5 = row.insertCell(4);  
    cell1.innerHTML = " <input type='text' class='form-control w-100' name='first_name[]'> ";
    cell2.innerHTML = " <input type='text' class='form-control w-100' name='last_name[]'> "; 
		cell3.innerHTML = "<select name='nationality1[]' class='form-select form-select-smvalidate[required]'><option value=''>Select Nationality</option><?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='38'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?><option value='<?php echo $tag_row['id'];?>'><?php echo $tag_row['name'];?></option><?php }?></select>";
    cell4.innerHTML = "<select name='visa_status[]' class='form-select form-select-smvalidate[required]'><option value=''>Select Visa Status</option><?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='39'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?><option value='<?php echo $tag_row['id'];?>'><?php echo $tag_row['name'];?></option><?php }?></select>"; 
	cell5.innerHTML ='<button class="btn btn-outline-danger btn-sm px-2 py-1 float-center" type="button" title="View" onClick="Del_Passenger()" ><i class="fa fa-trash"></i></button>';
	 
} 

function Del_Passenger() 
{

     var table = document.getElementById("myTable"); 
     var rowCount = table.rows.length; 
     document.getElementById("myTable").deleteRow(rowCount-1);
} 
function GetTopline()
{
    var topline=$("#topline").val(); 
  	if(topline!='')
	{
		var added_date=$("#added_on").val(); 
		var currency=$("#currency :selected").val(); 
		$.ajax({type: "POST",data: {Get_Topline:'',topline:topline,currency:currency,added_date:added_date},url: "action.php",dataType: "html",async: false,success: function(data){ $("#topline_usd").val(data);  }});
	}
}


</script>
</body>
</html>