<?php include('inc/lib.php'); $crm = new CRM_Library(); $crm->auth();$conn=$crm->conn();?>
<?php $crm->get_head('Create Docket');?>
<body>
<?php //$crm->loader();?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Create Docket');?>
      <div class="container-fluid datatable-init">
      <?php $crm->get_alert();?>
        <div class="row">
         
          <div class="col-xxl-12">
            <div class="card">
              <div class="card-body">
               <form class="row g-3 needs-validation custom-input" action="action.php" novalidate="" enctype="multipart/form-data">
                  <fieldset class="content-group">
                  <legend class="text-bold">Personal Information</legend>
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Title</span>
                        <select class="form-select single-select" name="title" required> sss
                        <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='21'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?> 
                        </select>
                      </div>
                    </div> 
                      
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">First Name</span>
                        <input type="text" class="form-control px-1 py-1" name="fname" placeholder="First Name" required="">
                        <div class="invalid-feedback">Please Enter First Name.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Last Name</span>
                        <input type="text" class="form-control px-1 py-1" name="lname" placeholder="Last Name" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Email-1 </span>
                        <input type="email" class="form-control px-1 py-1" name="email1" placeholder="Email" aria-describedby="basic-addon1" required="">
                         <div class="invalid-feedback">Please Enter Email.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Number</span>
                        <input type="text" class="form-control px-1 py-1" name="phone1" placeholder="Phone" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Alt Number</span>
                        <input type="text" class="form-control px-1 py-1" name="phone2" placeholder="Alt Number" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Email-2 </span>
                        <input type="email" class="form-control px-1 py-1" name="email2" placeholder="Email-2" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">India Number</span>
                        <input type="text" class="form-control px-1 py-1" name="phone3" placeholder="India Number" aria-describedby="basic-addon1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Booking Information</legend>
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Orgin</span>
                        <input type="text" class="form-control px-1 py-1 autoairport" name="book_origin" placeholder="Orgin" required="">
                        <div class="invalid-feedback">Please choose origin from list.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Destination</span>
                        <input type="text" class="form-control px-1 py-1 autoairport" name="book_desti" placeholder="Destination" required="">
                         <div class="invalid-feedback">Please choose destination from list.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Departure Date</span>
                        <input type="text" class="form-control px-1 py-1 single_date" name="dep_date" placeholder="Departure Date" required="">
                         <div class="invalid-feedback">Please choose departure Date.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Arrival/Return</span>
                        <input type="text" class="form-control px-1 py-1 single_date" name="ret_date" placeholder="Arrival/Return" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Customer Type</span>
                        <select class="form-select single-select" name="cust_type" required="">
                          <option value="">Select Customer Type</option>
                           <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='27'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>  
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Booking Source</span>
                        <select class="form-select single-select" name="book_source" required>
                          <option>Select Booking Source</option>
                           <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='34'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text">Booking Status</span>
                        <select name="book_status" id="book_status" class="form-select single-select" onChange="Check_Status();" required="">
                          <option value="">Select Booking Status</option>
                          <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='5'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                        </select>
                         <div class="invalid-feedback">Please choose Booking Status.</div> 
                      </div>
                    </div>
                    <div class="col-lg-4" id="lost_reason_div"  style="display:none;">
                      <div class="input-group mb-1"> <span class="input-group-text">Lost Reason</span>
                        <select  name="lost_reason" id="lost_reason" class="form-select single-select" onChange="Check_Reason();">
                          <option value="">Select Booking Status</option>
                           <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='37'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4" id="follow_up_div"  style="display:none;">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Follow Up Date </span>
                        <input type="text" name="follow_up" id="follow_up" class="form-control px-1 py-1 single_date" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4" id="sale_date_div" style="display:none;">
                      <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Sold Date</span>
                        <input  type="text" name="sale_date" id="sale_date"  class="form-control px-1 py-1 single_date" aria-describedby="basic-addon1">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text">Visa Status</span>
                        <select name="v_status" class="form-select single-select validate[required]">
                          <option value="">Select Visa Status</option>
                          <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='39'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="input-group mb-1"> <span class="input-group-text">Nationality </span>
                        <select name="nationality" class="form-select single-select validate[required]">
                          <option value="">Select Nationality </option>
                         <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='38'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-12" id="lost_other_reason_div"  style="display:none;">
                      <div class="input-group text"> <span class="input-group-text">Lost Other Reason</span>
                        <input autocomplete="off" type="text" name="lost_other" id="lost_other"  class="form-control px-1 py-1">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group mt-15" id="passenger_detail"  >
                  <legend class="text-bold">Passenger  Information</legend>
                  <table class="table table-bordered" id="myTable" width="100%">
                    <thead>
                      <tr>
                        <th>First name</th>
                        <th>Last name</th>
                        <th>Nationality</th>
                        <th width="15%">Visa Status</th>
                      </tr>
                    </thead>
                  </table>
                  <br>
                  <button onClick="Add_Passenger()" type="button" class="btn btn-outline-primary btn-sm px-2 py-1">ADD MORE <i class="fa fa-user-plus"></i></button>
                  <button onClick="Del_Passenger()" type="button" class="btn btn-outline-danger btn-sm px-2 py-1" >DELETE <i class="fa fa-user-minus"></i></button>
                  </fieldset>
                  <fieldset class="content-group">
                  <legend class="text-bold">Flight Information</legend>
                  <div class="row">
                    <div class="col-lg-12">
                      <fieldset class="content-group autofill mt-15 mb-10 p-10">
                      <legend class="text-bold">Topline  Management</legend>
                      <div class="row">
                        <div class="col-lg-4 mb-10">
                          <div class="input-group "> <span class="input-group-text">Topline</span>
                            <input type="text" name="topline" id="topline" class="form-control px-1 py-1"  onkeyup="GetTopline();">
                          </div>
                        </div>
                        <div class="col-lg-4 mb-10">
                          <div class="input-group mb-1"> <span class="input-group-text">Currency</span>
                            <select data-placeholder="Select Currency" name="currency" id="currency" class="form-select single-select form-control" onChange="GetTopline();">
                               <?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='1'");
						 while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?>
						<option value="<?php echo $tag_row['id'];?>"><?php echo $tag_row['name'];?></option>
						<?php }?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="input-group mb-1"> <span class="input-group-text" id="basic-addon1">Amount In USD</span>
                            <input  type="text" name="topline_usd" id="topline_usd" class="form-control" aria-describedby="basic-addon1">
                          </div>
                        </div>
                      </div>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset class="content-group">
                      <legend class="text-bold">PNR Information</legend>
                      <div class="col-lg-12" id="pnr_div"></div>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                     <button onClick="Add_PNR()" type="button" class="btn btn-outline-primary btn-sm px-2 py-1">ADD MORE PNR<i class="mx-1 fa fa-id-card"></i></button> 
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group mt-15" id="attachment_detail">
                  <legend class="text-bold">Attachment  Information</legend>
                  <div class="form-group">
                    <div class="col-lg-12">
                      <div class="input-group mb-1">
                        <input type="file" class="form-control" id="inputGroupFile02" name="attach[]" multiple="multiple">
                      </div>
                    </div>
                  </div>
                  </fieldset>
                  <fieldset class="content-group mt-15">
                  <legend class="text-bold">Comment/Remarks</legend>
                  <textarea rows="3" cols="5" class="form-control validate[required]" name="remark_data" placeholder="Enter Your Comment/Remark"></textarea>
                  </fieldset>
                  <div class="col-lg-12">
                    <button type="submit" class="btn btn-success btn-sm float-end" name="Create_Docket">Create Docket <i class="bx bx-check-double"></i></button>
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
		
//Add_PNR();
function Add_PNR()
{ 
	 $.ajax({type: "POST",data: {Add_PNR:''},url: "action.php",dataType: "html",async: false,success: function(data){ $('#pnr_div').append(data); flatpickr(".single_date",{minDate: "today",dateFormat: "Y-m-d"});}});   
	   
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
    cell1.innerHTML = " <input type='text' class='form-control w-100' name='first_name[]'> ";
    cell2.innerHTML = " <input type='text' class='form-control w-100' name='last_name[]'> "; 
	cell3.innerHTML = "<select name='nationality1[]' class='form-select validate[required]'><option value=''>Select Nationality</option><?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='38'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?><option value='<?php echo $tag_row['id'];?>'><?php echo $tag_row['name'];?></option><?php }?></select>";
    cell4.innerHTML = "<select name='visa_status[]' class='form-select validate[required]'><option value=''>Select Visa Status</option><?php $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='39'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)){?><option value='<?php echo $tag_row['id'];?>'><?php echo $tag_row['name'];?></option><?php }?></select>"; 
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
  	var added_date=$("#added_date").val(); 
	var currency=$("#currency :selected").val(); 
    $.ajax({type: "POST",data: {Get_Topline:'',topline:topline,currency:currency,added_date:added_date},url: "action.php",dataType: "html",async: false,success: function(data){ $("#topline_usd").val(data);  }});
	}
}
 
</script>
</body>
</html>