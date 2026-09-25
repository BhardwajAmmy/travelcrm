<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();?>
<?php if(isset($_REQUEST['id'])) { $data=$crm->conn()->query("SELECT *  FROM `tbl_news`  where `id`='".base64_decode($_REQUEST['id'])."'")->fetch(PDO::FETCH_ASSOC);  }else{header("locatiob:agent_list.php");}?>
<?php $crm->get_head("Update News - ".$data['news_title']);?> 
<script src="assets/ckeditor/ckeditor.js"></script>
<script src="assets/js/editor_ckeditor.js"></script>
<body>
<?php //$crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb("Update News - ".$data['news_title']);?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12">
            <div class="card">
             <div class="card-header p-3">
                <h5>Add News/Updates</h5>
              </div>
              <div class="card-body">
                <form action="action.php" class="" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="<?php echo $data['id'];?>">
              <div class="row"> 
              <div class="col-lg-6">
                <div class="input-group mb-6"> <span class="input-group-text" id="basic-addon1">News Title</span>
                  <input type="text" class="form-control" name="news_title" value="<?php echo $data['news_title'];?>" placeholder="">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="input-group mb-3 flatpicker-calender"> <span class="input-group-text" id="basic-addon1">Updated Date</span>  
                            
                  <input id="datetime-local" type="text" class="form-control single_date" value="<?php if(substr($data['updated_on'],0,4)!="0000"){echo substr($data['updated_on'],0,10);}?>" name="updated_on">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="input-group mb-3"> <span class="input-group-text">Type</span>
                  <select  id="news_type"  name="news_type"  class="form-select single-select" required>
                    <option value="">Choose Type</option>
                    <?php $tag=$crm->conn()->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='82'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option <?php if($tag_row['id']== $data['news_type']){ echo "selected='selected'";}?>  value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?> 
                   
                  </select>
                </div>
              </div>
              <div class="col-lg-12">
                <fieldset class="content-group">
                <legend class="text-bold">News/Update</legend>
                <textarea name="news_content" id="conditions" rows="4" cols="4"><?php echo $data['news_content'];?></textarea>
                </fieldset>
              </div>
              <div class="col-lg-9">
                <div class="input-group mb-3"> <span class="input-group-text">Attach File (PDF)</span>
                  <input type="file" class="form-control form-control-sm" name="pdffile"  multiple="multiple">
                </div>
              </div>
              <div class="col-lg-3">
                <button type="submit" class="btn btn-primary float-end" name="Update_News"><i class="icon-user-plus position-left"></i> Update News/Updates</button>
              </div>
            </form>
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
</body>
</html>