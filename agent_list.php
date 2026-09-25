<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth(); $conn=$crm->conn();?>
<?php $crm->get_head('Agent List');?>
  <body>  
    <?php $crm->loader();?>  
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
       <?php $crm->get_header();?> 
      <div class="page-body-wrapper"> 
         <?php $crm->get_sidebar();?>  
        <div class="page-body">
          <?php $crm->get_breadcrumb('Agent List');?>  
          <div class="container-fluid datatable-init">
           <?php $crm->get_alert();?>
            <div class="row"> 
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-header p-3">
                    <h5>Agent List</h5> 
                  </div>
                  <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                      <table class="display table-striped border" id="data_table">
                        <thead class="table-dark" style="background-color:#6660ac;">
                          <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Position</th>
                            <th>Added By</th>
                            <th style="width:80px">Action</th>
                          </tr>
                        </thead>
                         
                      </table>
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

	$(document).ready(function () {
		$('#data_table').DataTable({
			processing: true,
			serverSide: true,
			ajax: {
				url: 'ajax/agent_list.php',
				type: 'POST',
			}  
		});
	}); 
	
	function Del(ID)
	{
		 
		if(confirm("Are you sure you want to Delete This Agent...?"))
		{
		window.location.href = 'action.php?Del_Agent=' + ID;
		}
	}
	  </script>
    
  </body>
</html>