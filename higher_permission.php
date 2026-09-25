<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();$conn=$crm->conn();?> 
<?php $crm->get_head("Higher Permission");?>
<body>
<?php  $crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb("Higher Permission");?>
      <div class="container-fluid datatable-init">
       <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
               <div class="card-header p-3">
                <h5>Higher Permission</h5>
              </div>
              <div class="card-body">
                <form action="action.php" class="" method="post" enctype="multipart/form-data" >
                  <input type="hidden" name="id" value="<?php echo $data['id'];?>"> 
                  <fieldset class="content-group">
                  <legend class="text-bold">Higher Permission Position</legend>
                  <div class="row">
					<?php  
                    $stmt = $conn->prepare("select id,name from `tbl_tag` where `del_status`='0' and `idt`='2'");
                    $stmt->execute(); 
                    while( $tag_row = $stmt->fetch(PDO::FETCH_ASSOC))
                    {    
                        $data1 ="<div class='col-lg-3 mt-3'>";   
                        $check = $conn->prepare("select id from tbl_perm where uf=3 and idm='0' and iduf='".$tag_row['id']."'");
                        $check->execute();  
                        if($check->fetchColumn()>0)
                        {
                            $data1 = $data1 . "<label><input class='flat-red' checked='' onclick='updatepos(0,".$tag_row['id'].",3);'  type='checkbox'> $tag_row[name] </label>"; 
                        }
                        else
                        {
                            $data1 = $data1 . "<label><input class='flat-red' onclick='updatepos(0,".$tag_row['id'].",3);'  type='checkbox'> $tag_row[name] </label> ";
                        }
                        echo $data1 = $data1 ."</div>"; 
                    }?>
                  </div>
                  </fieldset>
                  
                  <fieldset class="content-group">
                  <legend class="text-bold">Costing Update Permission</legend>
                  <div class="row">
					<?php  
                    $stmt = $conn->prepare("select id,name from `tbl_tag` where `del_status`='0' and `idt`='2'");
                    $stmt->execute(); 
                    while( $tag_row = $stmt->fetch(PDO::FETCH_ASSOC))
                    {    
                        $data1 ="<div class='col-lg-3 mt-3'>";   
                        $check = $conn->prepare("select id from tbl_perm where uf=4 and idm='0' and iduf='".$tag_row['id']."'");
                        $check->execute();  
                        if($check->fetchColumn()>0)
                        {
                            $data1 = $data1 . "<label><input class='flat-red' checked='' onclick='updatepos(0,".$tag_row['id'].",4;'  type='checkbox'> $tag_row[name] </label>"; 
                        }
                        else
                        {
                            $data1 = $data1 . "<label><input class='flat-red' onclick='updatepos(0,".$tag_row['id'].",4);'  type='checkbox'> $tag_row[name] </label> ";
                        }
                        echo $data1 = $data1 ."</div>"; 
                    }?>
                  </div>
                  </fieldset>
                 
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