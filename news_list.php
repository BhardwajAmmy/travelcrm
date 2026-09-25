<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth(); $conn=$crm->conn();?>
<?php $uf=83; $title="Internal News";if(!isset($_REQUEST['uf'])){header("location:news_list.php?uf=83"); }else{ $uf=$_REQUEST['uf'];}?>
<?php if($uf==84){$title="External News";}?>
<?php $crm->get_head($title.' List');?>
<body>
<?php $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb($title.' List');?>
      <div class="container-fluid datatable-init">
        <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-sm-12">
            <div class="card">
              <div class="card-header p-3">
                <h5><?php echo $title;?> List</h5>
              </div>
              <div class="card-body horizontal-icons-tab">
                <ul class="nav nav-tabs border-tab mb-0" id="bottom-tab" role="tablist">
                  <li class="nav-item nf"> <a class="nav-link tab-info <?php if($uf==83){echo "active";}?>" href="news_list.php?uf=83" role="tab" aria-controls="h-home" aria-selected="true"> <i class="icofont icofont-building-alt"></i><span>Internal News</span> </a></li>
                  <li class="nav-item"> <a class="nav-link tab-info <?php if($uf==84){echo "active";}?>" href="news_list.php?uf=84" role="tab" aria-controls="h-profile" aria-selected="false"> <i class="icofont icofont-user-male"></i><span>External News</span> </a></li>
                </ul>
                <div class="tab-content" id="bottom-tabContent">
                  <div class="tab-pane fade show active" id="h-profile" role="tabpanel" aria-labelledby="h-profile-tab">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                       <table id="data_table" class="display table-striped border text-center" style="width:100%">
                      <thead class="table-dark" style="background-color:#6660ac;">
                        <tr>
                          <th width="200px">Updated_Date</th>
                          <th align="center">News/Updates</th>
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
<div id="modal_theme_primary" class="modal fade mt-5">
  <div class="modal-dialog modal-full" style="max-width:1200px; margin:0 auto;">
    <div class="modal-content">
      <div class="modal-header bg-primary">
       <h4 class="modal-title" id="myLargeModalLabel">View Knowledge (<span id="u_name"></span>)</h4>
       <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
        
      </div>
      <div class="modal-body">
        <div class="tabbable tab-content-bordered">
          <ul class="nav nav-tabs nav-tabs-highlight" runat="server">
            <li class="active"><a href="#scontent" data-toggle="tab"><i class="fa fa-coz position-left"></i> <span id="u_name1"></span></a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane has-padding active" id="scontent"> </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div id="modal_theme_primary" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
       
        <button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body dark-modal">
      <div id="scontent"></div> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
                    
                    
<?php $crm->get_footer_script();?>
<script type="text/javascript" language="javascript" > 

 function Search(){$('#data_table').DataTable().clear().destroy();  GetData(); }
 
$(document).ready(function () 
{
		GetData();
	}); 
	
 function GetData()
 {
 
 $('#data_table').DataTable({
			processing: true,
			serverSide: true,
			ajax: {
				url: 'ajax/news_list.php?uf=<?php echo $uf;?>',
				type: 'POST',
			}  
		});
 }
 
 function Setting(ID,name)
	{
	     $("#u_name").html(name);
		 $("#u_name1").html(name); 
         $("#scontent").html("<h3 class='text-center'><i class='fa fa-spinner fa-pulse fa-fw fa-lg'></i> Please Wait..</h3>");
		 $.ajax({
			type: "POST",
			data: {GET_News:"",ID:ID},
			url: "action.php",
			dataType: "html",
			async: false,
			success: function(data) {
			    $("#scontent").html(data); 
			}
		  }); 
	}
	
function Del(ID)
{ 
        
	if(confirm("Are you sure you want to Delete...?"))
	{ 
	   $.ajax({type: "POST",data: {Del_News:'',ID:ID},url: "action.php",dataType: "html",async: false,success: function(data){alert("News Deleted Successfully.."); Search();}});  
	}
}
</script>
</body>
</html>