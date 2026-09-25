<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?>  
<?php $crm->get_head('Search Docket');$check=$crm->check_higher();?> 
<body>
<?php $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Search Docket');?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
             <div class="card-header p-3">
                <h5>Docket Filter</h5>
              </div>
              <div class="card-body">
               
                  <div class="row">
                  <input type="hidden" id="searchD"  value="NO"/>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">First Name</span>
                      <input type="text" class="form-control" id="fname" placeholder="First Name" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  
                    <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Last Name</span>
                      <input type="text" class="form-control" id="lname" placeholder="Last Name" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Email</span>
                      <input type="email" class="form-control" id="email" placeholder="Email" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Phone</span>
                      <input type="text" class="form-control" id="phone" placeholder="Phone" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">PNR No </span>
                      <input type="email" class="form-control" id="pnr" placeholder="PNR No" aria-describedby="basic-addon1">
                    </div>
                  </div>
                 
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Ticket ID</span>
                      <input type="text" class="form-control" id="docket_id" placeholder="Ticket ID" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Departure Date</span>
                      <input type="text" class="form-control single_date" id="dep_date" placeholder="Departure Date" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  
                    <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Return Date</span>
                      <input type="text" class="form-control single_date " id="ret_date" placeholder="Arrival/Return" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text">Booking Status</span>
                      <select  id="book_status" class="form-select single-select validate[required]">
                        <option value="">All Status</option>
                        <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='5'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                        <option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                        <?php }?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text">Agent Name</span>
                      <select  id="added_by" class="form-select single-select validate[required]">
                      <?php if($check>0)
					  { 
					  	echo '<option value="">All Agent</option>';
                        $tag=$conn->query("select id,name from `tbl_agent` where `del_status`='0' and id!=1");
					  }
					  else
					  { 
						$tag=$conn->query("select id,name from `tbl_agent` where `del_status`='0' and id='".$_SESSION['id']."'");
					  } 
						while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                        <option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
                        <?php }?>
                      </select>
                    </div>
                  </div> 
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Created From</span>
                      <input type="text" class="form-control single_date" id="created_from" placeholder="Created From" aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Created Upto</span>
                      <input type="text" class="form-control single_date" id="created_upto" placeholder="Created Upto" aria-describedby="basic-addon1">
                    </div>
                  </div>
                 
                  <div class="col-lg-12">
                    <button type="button" class="btn btn-outline-danger float-end mx-1 px-2" onClick="Reset();"><i class="fa fa-refresh"></i> Reset</button>
                    <button type="button" class="btn btn-outline-info float-end mx-1 px-2" onClick="SearchData();"><i class="fa fa-search"></i> Search Docket</button>
                  </div> 
                  
                  </div>   
                  
              </div>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="card">
              <div class="card-header p-3">
                <h5>Docket List</h5>
              </div>
              <div class="card-body"> 
                <table id="data_table" class="display table-striped border" style="width:100%">
                  <thead class="table-dark" style="background-color:#6660ac;">
                    <tr>
                      <th style="width:30px">TID.</th>
                      <th>Created_On</th>
                      <th>Name</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Orgin</th>
                      <th>Destination</th>
                      <th>Departure</th>
                      <th>Arrival</th>
                      <th>PNR</th>
                      <th>Agent</th>
                      <th style="width:30px">Status</th>
                      <th style="width:70px">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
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
function Reset(){location.reload();}
 $(document).ready(function () {GetData() ;});  
 function SearchData(){$('#data_table').DataTable().clear().destroy();  GetData();}
 function GetData() 
 {
		var data="";
		data="?fname="+$("#fname").val(); 
		data= data + "&lname="+$("#lname").val();	 
		data= data + "&email="+$("#email").val(); 
		data= data + "&phone="+$("#phone").val();  
		data= data + "&pnr="+$("#pnr").val(); 
		<?php if(isset($_REQUEST['q'])){?> data= data + "&q=<?php echo $_REQUEST['q']?>"; <?php }?>
		<?php if($check>0){?>		
		data= data + "&docket_id="+$("#docket_id").val();
		data= data + "&dep_date="+$("#dep_date").val(); 
		data= data + "&ret_date="+$("#ret_date").val();  
		data= data + "&book_status="+$("#book_status :selected").val(); 
		data= data + "&added_by="+$("#added_by :selected").val();  
		data= data + "&created_from="+$("#created_from").val(); 
		data= data + "&created_upto="+$("#created_upto").val();
		<?php }?>
		var URL = "ajax/search_docket.php"+data;
		$('#data_table').DataTable({
		    order: [[1, 'desc']],
			processing: true,
			serverSide: true,
			"scrollX":        true,
              "scrollCollapse": true,
			  "fixedColumns":   {
              "leftColumns": 1,
              "rightColumns": 1,
			  "rightColumns": 2
			  },
			aoColumnDefs: [{ "bSortable": false, "aTargets": [0, 1, 2, 3, 4, 5,6,7,8,9, 10, 11,12] }, { "bSearchable": false, "aTargets": [0, 1, 2, 3, 4, 5,6,7,8,9, 10, 11,12] }],
			ajax: {
				url: URL,
				type: 'POST', 
			} 
			
		});
 }
</script>
</body>
</html>