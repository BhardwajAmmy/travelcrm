<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth(); $conn=$crm->conn();?>
<?php $crm->get_head('Manage Menu Access');?>
<body>
<?php  $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Manage Menu Access');?>
      <div class="container-fluid datatable-init">
        <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
              <div class="card-header p-3">
                <h5>Manage Menu Access</h5>
              </div>
              <div class="card-body">
                <div class="tab-content py-3">
                  <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-5-vertical-tabs@2.0.0/dist/b5vtabs.min.css" />
                    <style> 
				.vtab .nav-link.active {
					color: #008cff;
					border-color: #008cff #008cff #008cff!important;
					border-radius: 15px 0px 0px 15px!important;
				}
			  </style>
                    <div class="row">
                      <div class="col-lg-2">
                        <ul class="nav nav-tabs flex-column vtab" role="tablist">
                          <?php $tag=$conn->query("select id,name from `tbl_tag` where del_status=0 and idt='2'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
                          <li class="nav-item" role="presentation"> <a class="nav-link <?php if($_REQUEST['id']==$tag_row['id']){echo "active";}?>" href="menu_access.php?id=<?php echo $tag_row['id'];?>" role="tab" aria-selected="true">
                            <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class='bx bx-send font-18 me-1'></i> </div>
                              <div class="tab-title"><?php echo $tag_row['name'];?></div>
                            </div>
                            </a> </li>
                          <?php }?>
                        </ul>
                      </div>
                      <div class="col-lg-10">
                        <?php   $tag_data=$conn->query("select id,name from `tbl_tag` where `id`='".$_REQUEST['id']."'")->fetch(PDO::FETCH_ASSOC); ?>
                        <fieldset class="content-group">
                        <legend class="text-bold"> <?php echo $tag_data['name']." Permission" ;?> </legend>
                        <div class="tab-pane has-padding active" id="scontent"> </div>
                        </fieldset>
                      </div>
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

     function updateperm(IDUF,IDM,UF)
	 { 
			$.ajax({type: "POST",data: {MenuPerm:'',IDUF:IDUF,IDM:IDM,UF:UF},url: "/inc/ajax.php",dataType: "html",async: false,success: function(data) 
			{
			  alert(data); 
			}
		  });  
	 }
 
    function Setting(ID)
	{
         $("#scontent").html('<div class="loader-wrapper"><div class="loader-index"><span></span></div><svg><defs></defs><filter id="goo"><fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur><fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix></filter></svg></div>');
		 $.ajax({
			type: "POST",
			data: {ID:ID},
			url: "ajax/menu_perm.php",
			dataType: "html",
			async: false,
			success: function(data) {
			   $("#scontent").html(data);
			}
		  }); 
   
	}	 
      $(document).ready(function ()
	   {   
            Setting(<?php echo $_REQUEST['id'];?>); 
			 
        }); 
  
	  </script>
</body>
</html>