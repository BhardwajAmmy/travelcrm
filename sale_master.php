<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?>
<?php $title="Sale Master";$uf=1; if(isset($_REQUEST['uf'])){$uf=$_REQUEST['uf'];}else{header('location:sale_master.php?uf=1');}?>
<?php if($uf==2){$title="PostSale Master";}?>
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
              <div class="card-header header-top py-3">
                <h5>Filter</h5> 
              </div>
              <div class="card-body horizontal-icons-tab">
                <ul class="nav nav-tabs border-tab mb-0" id="bottom-tab" role="tablist">
                  <li class="nav-item nf"><a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="sale_master.php?uf=1" role="tab"> <i class="icofont icofont-building-alt"></i><span>Sale Master</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="sale_master.php?uf=2" role="tab"> <i class="icofont icofont-user-male"></i><span>Post Sale Master</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <div class="row">
                        <div class="col-lg-5">
                          <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Date From</span>
                            <input type="text" class="form-control single_date" id="from_date" placeholder="Date From" aria-describedby="basic-addon1">
                          </div>
                        </div>
                        <div class="col-lg-5">
                          <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">Date Upto</span>
                            <input type="text" class="form-control single_date" id="to_date" placeholder="Date Upto" aria-describedby="basic-addon1">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <button type="button" class="btn btn-outline-danger float-end mx-1 px-2" onClick="Reset();"><i class="fa fa-refresh"></i> Reset</button>
                          <button type="button" class="btn btn-outline-info float-end mx-1 px-2" onClick="SearchData();"><i class="fa fa-search"></i> Search Docket</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="card">
              <div class="card-header header-top py-2">
                <h5>Docket List</h5>
                <div class="dropdown icon-dropdown">
                  <button type="button" onClick="Download();" class="btn btn-outline-danger px-2 py-1"><i aria-hidden="true" class="fa fa-file-excel"></i> Download Excel </button>
                </div>
              </div>
              <div class="card-body horizontal-icons-tab">
                <ul class="nav nav-tabs border-tab mb-0" id="bottom-tab" role="tablist">
                  <li class="nav-item nf"><a class="nav-link tab-info <?php if($uf==1){echo "active";}?>" href="sale_master.php?uf=1" role="tab"> <i class="icofont icofont-building-alt"></i><span>Sale Master</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==2){echo "active";}?>" href="sale_master.php?uf=2" role="tab"> <i class="icofont icofont-user-male"></i><span>Post Sale Master</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                      <table id="data_table" class="display table-striped border" style="width:100%">
                        <thead class="table-dark" style="background-color:#6660ac;">
                          <tr>
                            <th style="width:30px">CRM_ID.</th>
                            <th>SALE_DATE</th>
                            <th>AIRLINE</th>
                            <th>ADDED_BY</th>
                            <th>ORIGIN</th>
                            <th>DEST.</th>
                            <th>DEPART_DATE</th>
                            <th>RETURN_DATE</th>
                            <th>ADULT</th>
                            <th>CHILD</th>
                            <th>INFANT</th>
                            <th>SUPPLIER</th>
                            <th>GPM</th>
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
 function SearchData()
 {	  
		$('#data_table').DataTable().clear().destroy(); 
		GetData(); 
	    
 } 
 function GetData() 
 {
		var data="";
		data="?from_date="+$("#from_date").val(); 
		data= data + "&to_date="+$("#to_date").val();	
		 <?php  if($uf==2){ ?>var URL = "ajax/postsale_master.php"+data;<?php }else{ ?>var URL = "ajax/sale_master.php"+data;<?php }?> 
		
		$('#data_table').DataTable({
			processing: true,
			serverSide: true,
			paging: false,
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
 
  function Download() 
 {
	    <?php  if($uf==2){ ?>var data="?Download_PostSale_Master=";<?php }else{ ?>var data="?Download_Sale_Master=";<?php }?>
		data= data +"&from_date="+$("#from_date").val(); 
		data= data + "&to_date="+$("#to_date").val(); 
		var URL = "download_sale_master.php"+data; 
		window.location.replace(URL);
 }
 </script>
</body>
</html>