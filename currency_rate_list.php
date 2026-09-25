<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?>  
<?php $crm->get_head('Currency Rate List');?>
<?php $check=$conn->prepare("SELECT id FROM `tbl_perm` WHERE `idm`='$_SESSION[id]' AND uf=1 and iduf in(9,10,15,17,18)");$check->execute();$check=$check->rowCount();?>
<body>
<?php $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Currency Rate');?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
             <div class="card-header p-3">
                <h5>Currency Rate Diffrence </h5>
              </div>
              <div class="card-body">   
               <form action="action.php" class="" method="post" enctype="multipart/form-data" >                
               <div class="row">
               <?php $data=$conn->query("SELECT *  FROM `tbl_rate` where  `id`='1'")->fetch(PDO::FETCH_ASSOC);?>
                  <input type="hidden" id="searchD"  value="NO"/>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">USD (+/-)</span>
                      <input type="text" class="form-control" value="<?php echo $data['USD_DIFF']?>" name="USD_DIFF" aria-describedby="basic-addon1">
                    </div>
                  </div> 
                    <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">CAD (+/-)</span>
                      <input type="text" class="form-control" value="<?php echo $data['CAD_DIFF']?>" name="CAD_DIFF"  aria-describedby="basic-addon1">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="input-group mb-2"> <span class="input-group-text" id="basic-addon1">INR (+/-)</span>
                      <input type="text" class="form-control" value="<?php echo $data['INR_DIFF']?>" name="INR_DIFF" aria-describedby="basic-addon1">
                    </div>
                  </div> 
                  <div class="col-lg-3"> 
                    <button type="submit" class="btn btn-outline-info float-end mx-1 px-2" name="Update_Rate_Diffrence"><i class="fa fa-refresh"></i> Update Rate Diffrence</button>
                  </div> 
                  
                  </div>   
                  </form>
              </div>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="card">
              <div class="card-header p-3">
                <h5>Currency Rate List</h5>
              </div>
              <div class="card-body"> 
                <table id="data_table" class="display table-striped border" style="width:100%">
                  <thead class="table-dark" style="background-color:#6660ac;">
                    <tr> 
                      <th>Date</th>
                      <th>USD</th>
                      <th>CAD</th>
                      <th>INR</th>
                      <th>USD_DIFF</th>
                      <th>CAD_DIFF</th>
                      <th>INR_DIFF</th>
                      <th>USD_FINAL</th>
                      <th>CAD_FINAL</th>
                      <th>INR_FINAL</th> 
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
	 
		var URL = "ajax/currency_rate_list.php";
		$('#data_table').DataTable({
		    order: [[0, 'desc']],
			 aLengthMenu: [[30, 50, 100, 200],[30, 50, 100, 200]],
			processing: true,
			serverSide: true, 
			aoColumnDefs: [{ "bSortable": false, "aTargets": [0, 1, 2, 3, 4, 5,6,7,8,9] }, { "bSearchable": false, "aTargets": [0, 1, 2, 3, 4, 5,6,7,8,9] }],
			ajax: {
				url: URL,
				type: 'POST', 
			} 
			
		});
 }
</script>
</body>
</html>