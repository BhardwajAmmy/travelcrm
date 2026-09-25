<?php  include('inc/lib.php'); include_once("mail_function.php"); $crm = new CRM_Library();$conn=$crm->conn();extract($_REQUEST);   

if(isset($_POST['SignInOtp']))
{  
	if($login_otp==$_SESSION['otp'])
	{
		$created=date('Y-m-d H:i:s'); 
		$data = $conn->query("select * from `tbl_agent` where `id`='".$_SESSION['otpid']."'")->fetch(PDO::FETCH_ASSOC); 
		$_SESSION['id']=$data['id'];  
		if(isset($_SESSION['break_id']))
		{ 
		   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['break_id']."'")->fetch(PDO::FETCH_ASSOC);  
		   $start_date =new DateTime($data['s_start']);
		   $since_start = $start_date->diff(new DateTime($created));	
		   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s;  
		   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['break_id']."'");
		   $statement->execute(); 
		   unset($_SESSION["break_id"]);
		}						 
		if(isset($_SESSION['login_id']))
		{
		   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['login_id']."'")->fetch(PDO::FETCH_ASSOC);  
		   $start_date =new DateTime($data['s_start']);
		   $since_start = $start_date->diff(new DateTime($created));	
		   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s; 
		   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['login_id']."'");
		   $statement->execute();  
		   unset($_SESSION["login_id"]);
		}
		
		$statement =$conn->prepare("INSERT INTO `tbl_userlog` (`idlogin`, `s_start`, `uf`) VALUES ('".$_SESSION['id']."','$created','0')");
		$statement->execute();    
		$_SESSION['login_id']=$conn->lastInsertId();
		$crm->alert_success('Loggedin Succcessfully'); 
		header("location:dashboard.php");
	}	
	else
	{
	 	$crm->alert_danger('Login OTP Not Matched, Try Again..');
		header("location:index.php");
	}
}
if(isset($_POST['SignIn']))
{ 
	if(isset($_SESSION['break_id']))
	{ 
	   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['break_id']."'")->fetch(PDO::FETCH_ASSOC);  
	   $start_date =new DateTime($data['s_start']);
	   $since_start = $start_date->diff(new DateTime($created));	
	   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s;  
	   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['break_id']."'");
	   $statement->execute(); 
	   unset($_SESSION["break_id"]);
	}						 
	if(isset($_SESSION['login_id']))
	{
	   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['login_id']."'")->fetch(PDO::FETCH_ASSOC);  
	   $start_date =new DateTime($data['s_start']);
	   $since_start = $start_date->diff(new DateTime($created));	
	   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s; 
	   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['login_id']."'");
	   $statement->execute();  
	   unset($_SESSION["login_id"]);
	} 	 
	 
	$email=$_REQUEST['username'];
	$pass=md5($_REQUEST['password']); 
	if($_REQUEST['username']!="" and $_REQUEST['password']!="")
	{ 
		$query="select * from tbl_agent where (`email`='$email' or `uname`='$email') and `pass`='$pass'";
		$check = $conn->prepare($query);
		$check->execute();  
		if($check->rowCount()>0)
		{      
			 $created=date('Y-m-d H:i:s');
			 $data = $conn->prepare($query);
			 $data->execute();  
			 $data=$data->fetch(PDO::FETCH_ASSOC);   					  
			 if($data['agent_status']=='0')
			 {					
				  	$_SESSION['otpid']=$data['id'];   
					$_SESSION['otp']=rand(100000,900000);     
					$txt = '<html><head>';
					$txt .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
					$txt .= '<title>Omaha Fares</title></head><body>'; 
					$txt .= '<div name="Compose message area" style="width:100%;">'; 
					$txt .= '<div style="BACKGROUND:none transparent scroll repeat 0% 0%;FONT-FAMILY:Arial,Helvetica,sans-serif">';
					$txt .= '<div style="float:left;width:500px;border: 2px double #eb1b23;padding: 10px;">';
					$txt .= '<div style="BACKGROUND:#fff;width: 100%;float: left;box-sizing: border-box;border-bottom: 2px dotted #eb1b23;">';
					$txt .= '<div style="WIDTH:100%;float: left;text-align: center;padding: 10px 0px;">';
					$txt .= '<img style="width: 100%;max-width: 190px" src="https://omahafares.com/wp-content/uploads/2023/05/omaha-fares.png"></div></div>';
					$txt .= '<div style="BACKGROUND:#fcfcfc;">';
					$txt .= '<div style="padding: 20px 0px;min-height:200px;float: left;width: 100%;"><strong>Dear '.$data['name'].'</strong> <br>';  
					$txt .= '<div style="padding-top: 30px;"><p style="font-size: 14px;">Login OTP for your OmahaFares Protal is below.</p></div>';
					$txt .= '<div style="PADDING-BOTTOM:20px;COLOR:#35363f;font-size:16px;">';
					$txt .= '<h2 style="color:#3CC7F3;text-align: center;padding: 20px 0px;">'.$_SESSION['otp'].'</h2></div></div>';  
					$txt .= '<p style="font-size: 14px;;line-height: 20px;"><br><br>Thank You,<br><strong>Omaha Fares</strong></p>'; 
					$txt .= '</div>';
					$txt .= '<div style="padding-top: 7px;float: left;width: 100%;">';
					$txt .= '<img style="width: 100%;max-width: 140px" src="https://omahafares.com/wp-content/uploads/2023/05/omaha-fares.png">';
					$txt .= '<p style="font-size:12px;width: 100%;float: left;">www.omahafares.com';
					$txt .= '<br>Date : '.date('Y-m-d H:i:s').'</p>';
					$txt .= '</div></div></div></div></div></body></html>';   
					$subject="Your Login OTP For Omaha Fares"; 
					if($data['id']!=1){	OutlookSend($data['email'],'','',$subject,$txt,'','');}
					$crm->alert_success('Login OTP sent to your email..'); 
					header("location:index.php");			  
			  }
			  else
			  {
				 $crm->alert_danger('You Account is disabled please contact your Opration Manager');
				  header("location:index.php"); 
			  }				  
		}
		else
		{
		    $crm->alert_danger('Invalid Username Or Password');
		    header("location:index.php"); 
		}
	}
	else
	{
	   $crm->alert_danger('Enter Username and Password');
	   header("location:index.php"); 		
	}
}

if(isset($_REQUEST['Add_Agent']))
{
	$added_by=$_SESSION['id']; 
    $added_date=date('Y-m-d H:i:s');
	$pass=md5($passvalue); 
	$check=$conn->prepare("select * from `tbl_agent` where `email`='$email'");
 	$check->execute();  
	if($check->rowCount()==0)
	{ 
	   $query="INSERT INTO `tbl_agent` (`name`, `mobile`, `email`, `address`, `city`, `state`, `country`, `pincode`, `uname`, `pass`, `passvalue`, `added_by`, `del_status`, `agent_status`, `added_date`, `login_otp`) VALUES ('$name', '$mobile', '$email', '$address', '$city', '$state', '$country', '$pincode', '$uname', '$pass', '$passvalue', '$added_by', '0', '0', '$added_date', '')";	   
	   $statement =$conn->prepare($query); 
 	   if($statement->execute() )
	   { 
	        $crm->alert_success("User Added Successfully.."); 
			 header("location:edit_agent.php?id=".base64_encode($conn->lastInsertId()));	   
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			header("location:add_agent.php");
	   }
	}
	else
	{
	      
			$crm->alert_danger("Email already exist on database");
			 header("location:add_agent.php"); 
	
	}
  
}

if(isset($_REQUEST['Update_Agent']))
{
  
	   $pass=md5($passvalue); 
	   $query="UPDATE `tbl_agent`  set `name`='$name', `mobile`='$mobile', `email`='$email', `address`='$address', `city`='$city', `state`='$state',`country`='$country', `uname`='$uname' where `id`='$id'";
	   $statement =$conn->prepare($query); 
 	   if($statement->execute() )
	   {  
	        if($passvalue!=''){$stmt =$conn->prepare("UPDATE `tbl_agent`  set  `pass`='$pass', `passvalue`='$passvalue' where `id`='$id'");$stmt->execute();} 
	        $crm->alert_success("Agent Updated Successfully.."); 
			header("location:edit_agent.php?id=".base64_encode($_REQUEST['id']));
	   
	   } 
	   else
	   {  	
			 $crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:edit_agent.php?id=".base64_encode($_REQUEST['id']));
	   }
	 
}
  
 
if(isset($_REQUEST['Update_Rate_Diffrence']))
{
  
	   $pass=md5($passvalue); 
	   $query="UPDATE `tbl_rate` set `USD_DIFF`='$USD_DIFF', `CAD_DIFF`='$CAD_DIFF', `INR_DIFF`='$INR_DIFF' where `id`='1'";
	   $statement =$conn->prepare($query); 
 	   if($statement->execute() )
	   {   
	        $crm->alert_success("Rate Diffrence Updated Successfully.."); 
			header("location:currency_rate_list.php");
	   
	   } 
	   else
	   {  	
			 $crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:currency_rate_list.php");
	   }
	 
}

if(isset($_REQUEST['Del_Agent']))
{ 
	   $query="Update `tbl_agent`  set `del_status`='1' where `id`='".$_REQUEST['Del_Agent']."'";
	   $statement =$conn->prepare($query); 
	   if($statement->execute() )
	   { 
	          $crm->alert_success("Agent Delete Successfully.."); 
			 header("location:agent_list.php");
	   
	   } 
	   else
	   {  	
			 $crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			header("location:agent_list.php");
	   }
	 
}
 
if(isset($_REQUEST['Add_Primary_Menu']))
{
	$added_by=$_SESSION['id'];   
	$check=$conn->prepare("select * from `tbl_menu` where `name`='$name' and `idm`='0'");
 	$check->execute();  
	if($check->rowCount()==0)
	{ 
	  echo $query="INSERT INTO `tbl_menu` (`name`, `page`, `idm`, `ord`, `icon`, `del_status` , `added_by`) VALUES ('$name', '$page', '0', '$ord', '$icon', '0', '$added_by')";
	    $statement =$conn->prepare($query); 
 if($statement->execute() )
	   { 
	        $crm->alert_success("Menu Added Successfully.."); 
			 header("location:manu_list.php?uf=$uf");
	   
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:manu_list.php?uf=$uf");
	   }
	}
	else
	{
	       
			$crm->alert_danger("Menu already exist on database");
		 	header("location:manu_list.php?uf=$uf");  
	} 
}

if(isset($_REQUEST['Update_Primary_Menu']))
{	  
	$statement =$conn->prepare("UPDATE `tbl_menu` SET `name`='$name', `page`='$page', `ord`='$ord', `icon`='$icon' where `id`='$id'"); 
	if($statement->execute() )
	{ 
		$crm->alert_success("Menu Updated Successfully..");  
	} 
	else
	{  	
		$crm->alert_danger("There is somthing wrong with server please try after some time..");  
	}	 
	header("location:manu_list.php?uf=$uf&idm=".base64_encode($id)); 
}

if(isset($_REQUEST['Del_Menu']))
{ 
	$query="Update `tbl_menu`  set `del_status`='1' where `id`='".$_REQUEST['Del_Menu']."'";
	$statement =$conn->prepare($query); 
	if($statement->execute())
	{ 
		$crm->alert_success("Menu Delete Successfully..");			 
	} 
	else
	{  	
		$crm->alert_danger("There is somthing wrong with server please try after some time.."); 			
	}
	header("location:manu_list.php?uf=$uf");	 
}

if(isset($_REQUEST['Add_Secondaryy_Menu']))
{
	$added_by=$_SESSION['id'];  
    $check=$conn->prepare("select * from `tbl_menu` where `name`='$name' and `idm`='$idm'");
 	$check->execute();  
	if($check->rowCount()==0)
	{  
	   $query="INSERT INTO `tbl_menu` (`name`, `page`, `idm`, `ord`, `icon`, `del_status` , `added_by`) VALUES ('$name', '$page', '$idm', '$ord', '', '0', '$added_by')";
	   $statement =$conn->prepare($query); 
 	   if($statement->execute() )
	   { 
	        $crm->alert_success("Menu Added Successfully.."); 
			 header("location:manu_list.php?uf=$uf");
	   
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:manu_list.php?uf=$uf");
	   }
	}
	else
	{
	       
			$crm->alert_danger("Menu already exist on database");
		 	header("location:manu_list.php?uf=$uf");  
	} 
}

if(isset($_REQUEST['Update_Secondary_Menu']))
{	 
	$statement =$conn->prepare("UPDATE `tbl_menu` SET `name`='$name', `page`='$page', `idm`='$idm', `ord`='$ord' where `id`='$id'"); 
	if($statement->execute() )
	{ 
		$crm->alert_success("Menu Updated Successfully..");  
	} 
	else
	{  	
		$crm->alert_danger("There is somthing wrong with server please try after some time..");  
	}	 
	header("location:manu_list.php?uf=$uf&idm=".base64_encode($id));  
}

if(isset($_REQUEST['Add_Tag_Type']))
{
	$added_by=$_SESSION['id'];  
	$added_on=date('Y-m-d H:i:s'); 
	$check=$conn->prepare("select * from `tbl_tag` where `name`='$name'");
 	$check->execute();  
	if($check->rowCount()==0)
	{ 
	   $query="INSERT INTO `tbl_tag` (`name`, `name1`, `idt`, `idc`, `ord`, `del_status`, `added_by`, `added_on`) VALUES ('$name', '$name1', '0', '0', '$ord', '0', '$added_by', '$added_on')";
	    $statement =$conn->prepare($query); 
 		if($statement->execute() )
	   { 
	        $crm->alert_success("Tag Type Added Successfully.."); 
			 header("location:tag_list.php?uf=$uf");
	   
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:tag_list.php?uf=$uf");
	   }
	}
	else
	{
	       
			$crm->alert_danger("Tag Type already exist on database");
		 	header("location:tag_list.php?uf=$uf");  
	} 
}

if(isset($_REQUEST['Update_Tag_Type']))
{	 
	$statement =$conn->prepare("UPDATE `tbl_tag` SET `name`='$name', `name1`='$name1', `ord`='$ord'  where `id`='$id'"); 
	if($statement->execute() )
	{ 
		$crm->alert_success("Tag Type Updated Successfully..");  
	} 
	else
	{  	
		$crm->alert_danger("There is somthing wrong with server please try after some time..");  
	}	 
	header("location:tag_list.php?uf=$uf&id=".base64_encode($id));  
}


if(isset($_REQUEST['Add_Tag']))
{
	$added_by=$_SESSION['id'];  
	$added_on=date('Y-m-d H:i:s');  
	$check=$conn->prepare("select * from `tbl_tag` where `name`='$name' and `idt`='$idt'");
 	$check->execute();  
	if($check->rowCount()==0)
	{ 
	  echo $query="INSERT INTO `tbl_tag` (`name`, `name1`, `idt`, `idc`, `ord`, `del_status`, `added_by`, `added_on`) VALUES ('$name', '$name1', '$idt', '$idc', '$ord', '0', '$added_by', '$added_on')";
	    $statement =$conn->prepare($query); 
 		if($statement->execute() )
	   { 
	        $crm->alert_success("Tag Added Successfully.."); 
			 header("location:tag_list.php?uf=$uf&idt=$idt");
	   
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
			 header("location:tag_list.php?uf=$uf");
	   }
	}
	else
	{
	       
			$crm->alert_danger("Tag already exist on database");
		 	header("location:tag_list.php?uf=$uf");  
	} 
}

if(isset($_REQUEST['Update_Tag']))
{	 
	$statement =$conn->prepare("UPDATE `tbl_tag` SET `name`='$name', `name1`='$name1', `idt`='$idt', `idc`='$idc', `ord`='$ord' where `id`='$id'"); 
	if($statement->execute() )
	{ 
		$crm->alert_success("Tag Updated Successfully..");  
	} 
	else
	{  	
		$crm->alert_danger("There is somthing wrong with server please try after some time..");  
	}	 
	header("location:tag_list.php?uf=$uf&id=".base64_encode($id));   
}


if(isset($_REQUEST['Del_Tag']))
{ 
	   $query="Update `tbl_tag`  set `del_status`='1' where `id`='".$_REQUEST['Del_Tag']."'";
	   $statement =$conn->prepare($query); 
       if($statement->execute() )
	   { 
	        $crm->alert_success("Tag Delete Successfully..");  
	   } 
	   else
	   {  	
			$crm->alert_danger("There is somthing wrong with server please try after some time..");  
	   }	
	   header("location:tag_list.php?uf=$uf"); 
}
if(isset($_REQUEST['Get_Topline']))
{
	//7 	CAD  
	//6 	USD 
	//8 	INR 
	if(empty($added_date)){$added_date=date('Y-m-d');}
	switch($currency)
	{
		case'8':
		$data= $conn->query("SELECT INR as rate FROM `tbl_rate` WHERE `date`<='$added_date 00:00:00' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
		break;
		case'6':
		$data= $conn->query("SELECT USD as rate FROM `tbl_rate` WHERE `date`<='$added_date 00:00:00' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC); 
		break;
		case'7':
		$data= $conn->query("SELECT CAD as rate FROM `tbl_rate` WHERE `date`<='$added_date 00:00:00' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
		break;
		default:
		$data= $conn->query("SELECT USD as rate FROM `tbl_rate` WHERE `date`<='$added_date 00:00:00' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
		break;
	}
	if(!empty($data))
	{
		if($data['rate']=="" || $data['rate']=="0")
		{
			switch($currency)
			{
				case'8':
				$data= $conn->query("SELECT INR as rate FROM `tbl_rate` order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
				break;
				case'6':
				$data= $conn->query("SELECT USD as rate FROM `tbl_rate` order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC); 
				break;
				case'7':
				$data= $conn->query("SELECT CAD as rate FROM `tbl_rate` order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
				break;
				default:
				$data= $conn->query("SELECT USD as rate FROM `tbl_rate`  order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
				break;
			} 
		}	
	
	
	//print_r($data);
	echo round(($topline/$data['rate']),2);
	}
	else
	{
		echo round($topline,2);
	}
   
}


if(isset($_REQUEST['Add_PNR']))
{
			  //$check=mysqli_num_rows(mysqli_query($conn,"SELECT idtag FROM `tbusertags` WHERE `iduser`='$_SESSION[uid]' AND uf=3 and idparent=13 and idtag in(15,16,17,18,19,20,23)")); 
			  $id=rand("123456789",1); 
			  $update_pnr='<fieldset class="content-group" id="rand_'.$id.'" ><legend class="text-bold">PNR - </legend><div class="row">'; 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">PNR</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[6],maxSize[6]]" name="pnr1[]" required=""/>';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Adult</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="adult[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Child</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="child[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-2 ">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Infant</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="infant[]" />';
			  $update_pnr.='</div></div>';  
			  
			  $update_pnr.='<div class="col-lg-1  text-right">';
			  $update_pnr.='<button class="btn btn-outline-danger btn-sm px-2 py-1 float-end"  type="button" title="Delete"  onClick="DelPnr1('.$id.');"> <i class="fa fa-trash"></i> </button>';  
			  $update_pnr.='</div>';  
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Airline</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[2],maxSize[2]]" name="airlines[]" />';
			  $update_pnr.='</div></div>';
			  
			//  if($check>0){ 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GDS</span>'; 
			  $update_pnr.='<select name="gds[]" class="form-select form-select-sm single-select" required="">'; 
			  $update_pnr.='<option value="">Select GDS</option>';    
			  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='41'"); while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 		                 
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Topline</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="topline1[]" />';
			  $update_pnr.='</div></div>'; 
		 
			  if($crm->check_costing_update()>0)
			  {
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Supplier</span>'; 
			  $update_pnr.='<select name="supplier[]" class="form-select form-select-sm single-select" required="">'; 
			  $update_pnr.='<option value="">Select Supplier</option>';   
			  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='3'"); while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 								 
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			   
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Ticket Cost</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="cost[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Issuance</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="isuance[]"/>';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">SVC MCO</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="mco[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GST</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="gst[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Commission</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="commi[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Drop Net</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="dopnet[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Insurance/Other</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="insurance[]" />';
			  $update_pnr.='</div></div>';
			  
			   
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Breaking Charge</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="bank_chrg[]" />';
			  $update_pnr.='</div></div>'; 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Depart Date</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="pnr_departure[]" />';
			  $update_pnr.='</div></div>'; 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Return Date</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="pnr_return[]" />';
			  $update_pnr.='</div></div>'; 
			 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Ticket Status</span>'; 
			  $update_pnr.='<select name="pnr_st[]" class="form-select form-select-sm single-select validate[required]">'; 
			  $update_pnr.='<option value="">Select Ticket Status</option>';                     
			  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='43'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			  
     			 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">COST USD</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" />';
			  $update_pnr.='</div></div>';
			  
			   $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GPM USD</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" />';
			  $update_pnr.='</div></div>'; 
		      }
		 echo $update_pnr.='</row></fieldset>';

}

if(isset($_REQUEST['Add_PSPNR']))
{
			  
			   /* $check=$conn->prepare("SELECT idtag FROM `tbusertags` WHERE `iduser`='$_SESSION[uid]' AND uf=3 and idparent=13 and idtag in(15,16,17,18,19,20,23)");
			  $check->execute(); 
			  $check=$check->rowCount();   
			  */
			  $id=rand("123456789",1);  
			  $update_pnr='<fieldset class="content-group" id="rand_'.$id.'" ><legend class="text-bold">PNR - </legend><div class="row">'; 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Concern</span>'; 
			  $update_pnr.='<select name="ps_concern[]" class="form-select form-select-sm single-select validate[required]">'; 
			  $update_pnr.='<option value="">Select Concern</option>';                     
			   $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='89'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Agent</span>'; 
			  $update_pnr.='<select name="ps_agent[]" class="form-select form-select-sm single-select validate[required]">'; 
			  $update_pnr.='<option value="">Select Agent</option>';                     
			   $tag=$conn->query("select id,name from `tbl_agent` where `del_status`='0' and id!=1");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Status</span>'; 
			  $update_pnr.='<select name="ps_status[]" class="form-select form-select-sm single-select validate[required]">';  
			  $update_pnr.='<option value="">Select Status</option><option value="Open">Open</option><option value="Close">Close</option>';  
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-2">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Date</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="ps_date[]"/>';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-1  text-right">';
			  $update_pnr.='<button class="btn btn-outline-danger btn-sm px-2 py-1 float-end"  type="button" title="Delete"  onClick="DelPnr1('.$id.');"> <i class="fa fa-trash"></i> </button>';  
			  $update_pnr.='</div>';  
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">PNR</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[6],maxSize[6]]" name="ps_pnr[]"/>';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Adult</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_adult[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Child</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_child[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Infant</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_infant[]" />';
			  $update_pnr.='</div></div>';  
			  
			 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Airline</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 validate[minSize[2],maxSize[2]]" name="ps_airlines[]" />';
			  $update_pnr.='</div></div>';
			  
			//  if($check>0){ 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GDS</span>'; 
			  $update_pnr.='<select name="ps_gds[]" class="form-select form-select-sm single-select" required="">'; 
			  $update_pnr.='<option value="">Select GDS</option>';                     
			   $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='41'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			 
			 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Supplier</span>'; 
			  $update_pnr.='<select name="ps_supplier[]" class="form-select form-select-sm single-select" required="">'; 
			  $update_pnr.='<option value="">Select Supplier</option>';                     
			  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='3'");while($tag_row = $tag->fetch(PDO::FETCH_ASSOC)) 			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
			   
			 
			 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Topline</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_topline[]" />';
			  $update_pnr.='</div></div>';
			  
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Penalty</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_cost[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Fare Diff.</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_fare_diff[]"/>';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Re-Issuance</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_isuance[]" />';
			  $update_pnr.='</div></div>';
			  
			    $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">SVC MCO</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_mco[]" />';
			  $update_pnr.='</div></div>';
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GST</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_gst[]" />';
			  $update_pnr.='</div></div>'; 
			    
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Insurance/Other</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_insurance[]" />';
			  $update_pnr.='</div></div>'; 
			   
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Breaking Charge</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" name="ps_bank_chrg[]" />';
			  $update_pnr.='</div></div>'; 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Depart Date</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date validate[required]" name="ps_pnr_departure[]" />';
			  $update_pnr.='</div></div>'; 
			  
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Return Date</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1 single_date" name="ps_pnr_return[]" />';
			  $update_pnr.='</div></div>';  
			    
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">Ticket Status</span>'; 
			  $update_pnr.='<select name="ps_pnr_st[]" class="form-select form-select-sm single-select validate[required]">'; 
			  $update_pnr.='<option value="">Select Ticket Status</option>';                     
			  $tag=$conn->query("select id,name from `tbl_tag` where `del_status`='0' and `idt`='43'"); while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))  			
			  {  
				$update_pnr.='<option  value="'.$tag_row['id'].'">'.$tag_row['name'].'</option>';
			  } 						 
			  $update_pnr.='</select>'; 
			  $update_pnr.='</div></div>';
				
			 
			  $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">COST USD</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" />';
			  $update_pnr.='</div></div>';
			  
			   $update_pnr.='<div class="col-lg-3">';
			  $update_pnr.='<div class="input-group mb-1"> <span class="input-group-text px-1 py-1">GPM USD</span>';
			  $update_pnr.='<input type="text" class="form-control px-1 py-1" readonly="readonly" />';
			  $update_pnr.='</div></div>'; 
		  
		 echo $update_pnr.='</row></fieldset>';

}



if(isset($_REQUEST['Create_Docket']))
{
	 
	$check=$crm->check_higher(); 
	 $check_costing_update=$crm->check_costing_update();
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$remark="<p>New Docket Created</p>";
	if(empty($dep_date)){$dep_date="1970-01-01 00:00:00.000000";}
	if(empty($ret_date)){$ret_date="1970-01-01 00:00:00.000000";}
	if(empty($follow_up)){$follow_up="1970-01-01 00:00:00.000000";}
	if(empty($sale_date)){$sale_date="1970-01-01 00:00:00.000000";} 
	if(empty($book_status)){$book_status="0";}
	$docket="INSERT INTO `tbl_docket` (`title`, `fname`, `lname`, `email1`, `phone1`, `phone2`, `email2`, `phone3`, `book_origin`, `book_desti`, `dep_date`, `ret_date`, `cust_type`, `book_source`, `book_status`, `lost_reason`, `follow_up`, `sale_date`, `v_status`, `nationality`, `lost_other`, `topline` , `currency`, `topline_usd`, `added_by`, `del_status`, `added_on`) VALUES ('$title', '$fname', '$lname', '$email1', '$phone1', '$phone2', '$email2', '$phone3', '$book_origin', '$book_desti', '$dep_date', '$ret_date', '$cust_type', '$book_source', '$book_status', '$lost_reason', '$follow_up', '$sale_date', '$v_status', '$nationality', '$lost_other', '$topline', '$currency', '$topline_usd', '$added_by', '0', '$added_on');";	   
	 $statement =$conn->prepare($docket);
	 $statement->execute(); 
	 $docket_id=$conn->lastInsertId();  
	 if(isset($_REQUEST['first_name']))
	{  
		for($i=0;$i<count($first_name);$i++)
		{ 
			if($first_name[$i]!="")
			{
			 $visa=$conn->query("select name from tbl_tag where id='$visa_status[$i]'")->fetch(PDO::FETCH_ASSOC); 
			 $nati=$conn->query("select name from tbl_tag where id='$nationality1[$i]'")->fetch(PDO::FETCH_ASSOC); 
			 $remark.="<p>Passenger Detail Added ";
			 $remark.="First Name=<strong>$first_name[$i]</strong>,";
			 $remark.="Last Name=<strong>$last_name[$i]</strong>,";
			 $remark.="Visa Status=<strong>$visa[name]</strong>,";
			 $remark.="Nationality=<strong>$nati[name]</strong></p>"; 	 
			 $passenger="INSERT INTO `tbl_passenger` (`docket_id`, `first_name`, `last_name`, `nationality`, `visa_status`) VALUES ('$docket_id', '$first_name[$i]', '$last_name[$i]','$nationality1[$i]','$visa_status[$i]')";
			 $stmt =$conn->prepare($passenger);	
			 $stmt->execute();  
			}
		}
	}
	
		
	if(isset($_REQUEST['pnr1']))
	{
		for($i=0;$i<count($pnr1);$i++)
		{ 
			if($check_costing_update>0)
			{
				if(!empty($supplier[$i]) &  $supplier[$i]!=0)
				{ 				  
					if(!is_numeric($cost[$i])){$cost[$i]="0";}
					if(!is_numeric($isuance[$i])){$isuance[$i]="0";}
					if(!is_numeric($mco[$i])){$mco[$i]="0";}
					if(!is_numeric($commi[$i])){$commi[$i]="0";}
					if(!is_numeric($dopnet[$i])){$dopnet[$i]="0";}
					if(!is_numeric($insurance[$i])){$insurance[$i]="0";}
					if(!is_numeric($bank_chrg[$i])){$bank_chrg[$i]="0";}	
					if(!is_numeric($rebate[$i])){$rebate[$i]="0";}	
					if(!is_numeric($loss[$i])){$loss[$i]="0";}	
					if(!is_numeric($gds[$i])){$gds[$i]="0";}
					if(!is_numeric($adult[$i])){$adult[$i]="0";}
					if(!is_numeric($child[$i])){$child[$i]="0";}
					if(!is_numeric($infant[$i])){$infant[$i]="0";}	
					if(!is_numeric($topline1[$i])){$topline1[$i]="0";}   
					if(empty($pnr_st[$i])){$pnr_st[$i]="44";} 
					$sup1=$conn->query("select idc from tbl_tag where id='$supplier[$i]'")->fetch(PDO::FETCH_ASSOC);    
					$final_cost=$cost[$i]+$isuance[$i]+$mco[$i]-$commi[$i]-$dopnet[$i]+$insurance[$i]+$bank_chrg[$i];   
					$margin=$topline1[$i]-$final_cost; 
					$pnr_info="INSERT INTO `tbl_pnrinfo` (`docket_id`, `pnr`, `airlines`, `adult`, `child`, `infant`, `gds`, `topline`, `cost`, `final_cost`, `pnr_cur`, `margin`, `supplier`, `client`, `mco`, `gst`, `isuance`, `dopnet`, `commi`, `insurance`, `bank_chrg`, `pnr_departure`, `pnr_return`, `pnr_st`, `added_on`, `update_by`, `update_on`) VALUES ('$docket_id','$pnr1[$i]', '$airlines[$i]', '$adult[$i]', '$child[$i]', '$infant[$i]','$gds[$i]', '$topline1[$i]', '$cost[$i]',  '$final_cost', '$sup1[idc]', '$margin', '$supplier[$i]', '$client[$i]', '$mco[$i]', '$gst[$i]', '$isuance[$i]', '$dopnet[$i]','$commi[$i]', '$insurance[$i]', '$bank_chrg[$i]','$pnr_departure[$i]','$pnr_return[$i]','$pnr_st[$i]','$added_on','$added_by','$added_on')"; 
					$stmt =$conn->prepare($pnr_info);	
					$stmt->execute();  
					$pnr_id=$conn->lastInsertId();
					   
					if($gds[$i]!="" && $gds[$i]!="0")
					{
						$drop=$conn->query("select name from tbl_tag where id='$gds[$i]'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$pnr_id.") GDS  Added <strong>".$drop['name']."</strong></p>";
					} 					 
					if($supplier[$i]!="" && $supplier[$i]!="0")
					{ 
						$drop=$conn->query("select name from tbl_tag where id='$supplier[$i]'")->fetch(PDO::FETCH_ASSOC); 
						$remark.="<p>PNR (".$pnr_id.") Supplier Added <strong>".$drop['name']."</strong></p>";
					}   				
					if($topline1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  Topline Added <strong>".$topline1[$i]."</strong></p>";}   
					if($cost[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Ticket Cost Added <strong>".$cost[$i]."</strong></p>"; }   
					if($isuance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Issuance Added <strong>".$isuance[$i]."</strong></p>";} 
					if($mco[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  SVC MCO Added <strong>".$mco[$i]."</strong></p>"; } 
					if($commi[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Commission Added <strong>".$commi[$i]."</strong></p>"; } 
					if($dopnet[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Drop Net Added <strong>".$dopnet[$i]."</strong></p>"; } 
					if($insurance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Insurance/Other Added <strong>".$insurance[$i]."</strong></p>";} 
					if($bank_chrg[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Breaking Charge Added <strong>".$bank_chrg[$i]."</strong></p>";} 			
					if($pnr_st[$i]!="" && $pnr_st[$i]!="0")
					{
						$drop=$conn->query("select name from tbl_tag where id='$pnr_st[$i]'")->fetch(PDO::FETCH_ASSOC); 
						$remark.="<p>PNR (".$pnr_id.") Status Added <strong>".$drop['name']."</strong></p>";
					} 
						
				}
			}
			else
			{
					if(!is_numeric($gds[$i])){$gds[$i]="0";}
					if(!is_numeric($adult[$i])){$adult[$i]="0";}
					if(!is_numeric($child[$i])){$child[$i]="0";}
					if(!is_numeric($infant[$i])){$infant[$i]="0";}	
					if(!is_numeric($topline1[$i])){$topline1[$i]="0";} 
				    $pnr_info="INSERT INTO `tbl_pnrinfo` (`docket_id`, `pnr`, `airlines`, `adult`, `child`, `infant`, `gds`, `topline`) VALUES ('$docket_id','$pnr1[$i]', '$airlines[$i]', '$adult[$i]', '$child[$i]', '$infant[$i]','$gds[$i]', '$topline1[$i]')"; 
					$stmt =$conn->prepare($pnr_info);	
					$stmt->execute();  
					$pnr_id=$conn->lastInsertId();
					if($pnr1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  PNR Added <strong>".$topline1[$i]."</strong></p>";}   
					if($gds[$i]!="" && $gds[$i]!="0")
					{
						$drop=$conn->query("select name from tbl_tag where id='$gds[$i]'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$pnr_id.") GDS  Added <strong>".$drop['name']."</strong></p>";
					}  			
					if($topline1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  Topline Added <strong>".$topline1[$i]."</strong></p>";}   
			}
		}
	}
	
	 if(isset($_FILES['attach']))
	{
		 foreach($_FILES['attach']['tmp_name'] as $key => $tmp_name )
		{	
			$file_name=$_FILES['attach']['name'][$key];		
			$file_size=$_FILES['attach']['size'][$key];
			$file_tmp =$_FILES['attach']['tmp_name'][$key];
			$file_type=$_FILES['attach']['type'][$key];
			if($file_name!="")
			{
				echo $attach="INSERT into `tbl_attach` (`docket_id`,`file_name`,`file_type`,`file_size`,`added_by`,`added_on`,`uf`) VALUES('$docket_id','$file_name','$file_type','$file_size','$added_by','$added_on','0')";
				$desired_dir="attach/DID_".$docket_id;			 
				if(is_dir($desired_dir)==false){mkdir("$desired_dir", 0777);}				
				move_uploaded_file($file_tmp,"$desired_dir/".$file_name);  
				$stmt =$conn->prepare($attach); 
				$stmt->execute();  
			}
		}
	}	
	
    if($remark_data!=''){$remark.="<p><strong>Commented : </strong>".$remark_data."</p>";} 	 
	if($remark!="")
	{
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`,`added_on` ,`uf`) VALUES ('$docket_id', '".$remark."', '$added_by', '$added_on','0')";
    $stmt =$conn->prepare($remarks); 
	$stmt->execute(); 
	} 
    $docket_id=base64_encode($docket_id);
	$crm->alert_success("Docket Created Successfully"); 
	header("location:edit_docket.php?id=$docket_id&uf=0");
	 

}
if(isset($_REQUEST['Update_Docket']))
{ 
	 $added_by=$_SESSION['id'];
	 $added_on=date('Y-m-d H:i:s');
	 $remark="";  
	 $check=$crm->check_higher(); 
	 $check_costing_update=$crm->check_costing_update();
	 $old=$conn->query("select * from tbl_docket where id='$docket_id'")->fetch(PDO::FETCH_ASSOC);
	 if($fname!=$old['fname']){$remark.="<p>First name changed from <strong>".$old['fname']."</strong> to <strong>".$fname."</strong></p>";}
	 if($lname!=$old['lname']){$remark.="<p>Last name changed from <strong>".$old['lname']."</strong> to <strong>".$lname."</strong></p>";}
	 if($email1!=$old['email1']){$remark.="<p>Email-1 changed from <strong>".$old['email1']."</strong> to <strong>".$email1."</strong></p>";}
	 if($email2!=$old['email2']){$remark.="<p>Email-2 changed from <strong>".$old['email2']."</strong> to <strong>".$email2."</strong></p>";}
	 if($phone1!=$old['phone1']){$remark.="<p>Phone-1 changed from <strong>".$old['phone1']."</strong> to <strong>".$phone1."</strong></p>";}
	 if($phone2!=$old['phone2']){$remark.="<p>Alt Number changed from <strong>".$old['phone2']."</strong> to <strong>".$phone2."</strong></p>";}
	 if($phone3!=$old['phone3']){$remark.="<p>India Number changed from <strong>".$old['phone3']."</strong> to <strong>".$phone3."</strong></p>";} 
	 if($book_origin!=$old['book_origin']){$remark.="<p>Origin changed from <strong>".$old['book_origin']."</strong> to <strong>".$book_origin."</strong></p>";} 
	 if($book_desti!=$old['book_desti']){$remark.="<p>Destination changed from <strong>".$old['book_desti']."</strong> to <strong>".$book_desti."</strong></p>";} 
	 if($dep_date!="")
	 { 
		if($dep_date.' 00:00:00'!=$old['dep_date']){$remark.="<p>Depart Date changed from <strong>".$old['dep_date']."</strong> to <strong>".$dep_date."</strong></p>";}
	 }
	 
	 if($ret_date!="")
	 {
		if($ret_date.' 00:00:00'!=$old['ret_date']){$remark.="<p>Return Date changed from <strong>".$old['ret_date']."</strong> to <strong>".$arrival_return."</strong></p>";}
	 }
	 
	 if($cust_type!=$old['cust_type'])
	 {
	   $dold=$conn->query("select name from tbl_tag where id='$cust_type'")->fetch(PDO::FETCH_ASSOC); 
	   $dnew=$conn->query("select name from tbl_tag where id='$old[cust_type]'")->fetch(PDO::FETCH_ASSOC); 
	   $remark.="<p>Customer Type changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
	 }
	 
	  if($book_source!=$old['book_source'])
	 {
	   $dold=$conn->query("select name from tbl_tag where id='$book_source'")->fetch(PDO::FETCH_ASSOC); 
	   $dnew=$conn->query("select name from tbl_tag where id='$old[book_source]'")->fetch(PDO::FETCH_ASSOC); 
	   $remark.="<p>Booking Source changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
	 }
	 
	 if(!empty($book_status))
	 {
		  if($book_status!=$old['book_status'])
		 {
		   $dold=$conn->query("select name from tbl_tag where id='$book_status'")->fetch(PDO::FETCH_ASSOC); 
		   $dnew=$conn->query("select name from tbl_tag where id='$old[book_status]'")->fetch(PDO::FETCH_ASSOC); 
		   $remark.="<p>Booking Status changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
		 }
	 }
	 if(!empty($lost_reason))
	 {
		 if($lost_reason!=$old['lost_reason'])
		 {
		   $dold=$conn->query("select name from tbl_tag where id='$lost_reason'")->fetch(PDO::FETCH_ASSOC); 
		   $dnew=$conn->query("select name from tbl_tag where id='$old[lost_reason]'")->fetch(PDO::FETCH_ASSOC); 
		   $remark.="<p>Lost Reason changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
		 }
	 }
	 
	 if($follow_up!="")
	 {
		if($follow_up.' 00:00:00'!=$old['follow_up']){$remark.="<p>Follow Up Date changed from <strong>".$old['follow_up']."</strong> to <strong>".$follow_up."</strong></p>";}
	 }
	 
	 if($sale_date!="")
	 {
		if($sale_date.' 00:00:00'!=$old['sale_date']){$remark.="<p>Sale Date changed from <strong>".$old['sale_date']."</strong> to <strong>".$sale_date."</strong></p>";}
	 }
	 
	 if($v_status!=$old['v_status'])
	 {
	   $dold=$conn->query("select name from tbl_tag where id='$v_status'")->fetch(PDO::FETCH_ASSOC); 
	   $dnew=$conn->query("select name from tbl_tag where id='$old[v_status]'")->fetch(PDO::FETCH_ASSOC); 
	   $remark.="<p>Visa Status changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
	 }
	 
	  if($nationality!=$old['nationality'])
	 {
	   $dold=$conn->query("select name from tbl_tag where id='$nationality'")->fetch(PDO::FETCH_ASSOC); 
	   $dnew=$conn->query("select name from tbl_tag where id='$old[nationality]'")->fetch(PDO::FETCH_ASSOC); 
	   $remark.="<p>Nationality changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
	 } 
	 if($topline!=$old['topline'] && $old['topline']!="0.00"){$remark.="<p>Topline changed from <strong>".$old['lost_other']."</strong> to <strong>".$lost_other."</strong></p>";}
	 if($lost_other!=$old['lost_other']){$remark.="<p>Follow Up Date changed from <strong>".$old['lost_other']."</strong> to <strong>".$lost_other."</strong></p>";}
	 if($currency!=$old['currency'])
	 {
	   $dold=$conn->query("select name from tbl_tag where id='$currency'")->fetch(PDO::FETCH_ASSOC); 
	   $dnew=$conn->query("select name from tbl_tag where id='$old[currency]'")->fetch(PDO::FETCH_ASSOC); 
	   $remark.="<p>Currency changed from <strong>".$dold['name']."</strong> to <strong>".$dnew['name']."</strong></p>";
	 } 
	 if(empty($dep_date)){$dep_date="1970-01-01 00:00:00.000000";}
	 if(empty($ret_date)){$ret_date="1970-01-01 00:00:00.000000";}
	 if(empty($follow_up)){$follow_up="1970-01-01 00:00:00.000000";}
	 if(empty($sale_date)){$sale_date="1970-01-01 00:00:00.000000";} 
	 if(empty($book_status)){$book_status="0";}
	 $docket="UPDATE `tbl_docket` SET `title`='$title', `fname`='$fname', `lname`='$lname', `email1`='$email1', `phone1`='$phone1', `phone2`='$phone2', `email2`='$email2', `phone3`='$phone3', `book_origin`='$book_origin', `book_desti`='$book_desti', `dep_date`='$dep_date', `ret_date`='$ret_date', `cust_type`='$cust_type', `book_source`='$book_source', `book_status`='$book_status', `lost_reason`='$lost_reason', `follow_up`='$follow_up', `sale_date`='$sale_date', `v_status`='$v_status', `nationality`='$nationality', `lost_other`='$lost_other', `topline`='$topline', `currency`='$currency', `topline_usd`='$topline_usd' where `id`='$docket_id'"; 
	  $statement =$conn->prepare($docket);	 
	  $statement->execute(); 
	if(isset($_REQUEST['first_name']))
	{  
		for($i=0;$i<count($first_name);$i++)
		{ 
			if($first_name[$i]!="")
			{
			 $visa=$conn->query("select name from tbl_tag where id='$visa_status[$i]'")->fetch(PDO::FETCH_ASSOC); 
			 $nati=$conn->query("select name from tbl_tag where id='$nationality1[$i]'")->fetch(PDO::FETCH_ASSOC); 
			 $remark.="<p>Passenger Detail Added";
			 $remark.="First Name=<strong>$first_name[$i]</strong>,";
			 $remark.="Last Name=<strong>$last_name[$i]</strong>,";
			 $remark.="Visa Status=<strong>$visa[name]</strong>,";
			 $remark.="Nationality=<strong>$nati[name]</strong></p>"; 	 
			 $passenger="INSERT INTO `tbl_passenger` (`docket_id`, `first_name`, `last_name`, `nationality`, `visa_status`) VALUES ('$docket_id', '$first_name[$i]', '$last_name[$i]','$nationality1[$i]','$visa_status[$i]')";
			 $stmt =$conn->prepare($passenger);
 			 $stmt->execute();  		 
			}
		}
	}
	
	if(isset($_REQUEST['passenger_info']))
	{  
		foreach($passenger_info as $p)
		{		
			$first_name="first_name".$p; $first_name=$_REQUEST[$first_name];
			$last_name="last_name".$p; $last_name=$_REQUEST[$last_name];
			$nationality1="nationality1".$p;$nationality=$_REQUEST[$nationality1];
			$visa_status="visa_status".$p;$visa_status=$_REQUEST[$visa_status]; 
			$visa=$conn->query("select name from tbl_tag where id='$visa_status'")->fetch(PDO::FETCH_ASSOC); 
			$nati=$conn->query("select name from tbl_tag where id='$nationality1'")->fetch(PDO::FETCH_ASSOC);  
			$passenger="UPDATE `tbl_passenger` SET `first_name`='$first_name', `last_name`='$last_name', `nationality`='$nationality1', `visa_status`='$visa_status' where id='$p'";
			$stmt =$conn->prepare($passenger);
 			$stmt->execute();  			 
		}
	}
	 
		
	if(isset($_REQUEST['pnr1']))
	{
		for($i=0;$i<count($pnr1);$i++)
		{ 
			if($check_costing_update>0)
			{
				if(!empty($supplier[$i]) &  $supplier[$i]!=0)
				{  					 
					  
						if(!is_numeric($cost[$i])){$cost[$i]="0";}
						if(!is_numeric($isuance[$i])){$isuance[$i]="0";}
						if(!is_numeric($mco[$i])){$mco[$i]="0";}
						if(!is_numeric($commi[$i])){$commi[$i]="0";}
						if(!is_numeric($dopnet[$i])){$dopnet[$i]="0";}
						if(!is_numeric($insurance[$i])){$insurance[$i]="0";}
						if(!is_numeric($bank_chrg[$i])){$bank_chrg[$i]="0";}	
						if(!is_numeric($rebate[$i])){$rebate[$i]="0";}	
						if(!is_numeric($loss[$i])){$loss[$i]="0";}	
						if(!is_numeric($gds[$i])){$gds[$i]="0";}
						if(!is_numeric($adult[$i])){$adult[$i]="0";}
						if(!is_numeric($child[$i])){$child[$i]="0";}
						if(!is_numeric($infant[$i])){$infant[$i]="0";}	
						if(!is_numeric($topline1[$i])){$topline1[$i]="0";} 
						if(!is_numeric($client[$i])){$client[$i]="0";} 
						if(empty($pnr_departure[$i])){$pnr_departure[$i]="1970-01-01 00:00:00.000000";} 
						if(empty($pnr_departure[$i])){$pnr_departure[$i]="1970-01-01 00:00:00.000000";} 
						if(empty($rebate_date[$i])){$rebate_date[$i]="1970-01-01 00:00:00.000000";} 
						if(empty($loss_date[$i])){$loss_date[$i]="1970-01-01 00:00:00.000000";} 
						if(empty($pnr_st[$i])){$pnr_st[$i]="44";} 
						$sup1=$conn->query("select idc from tbl_tag where id='$supplier[$i]'")->fetch(PDO::FETCH_ASSOC);    
						$final_cost=$cost[$i]+$isuance[$i]+$mco[$i]-$commi[$i]-$dopnet[$i]+$insurance[$i]+$bank_chrg[$i];   
						$margin=$topline1[$i]-$final_cost;  
						$pnr_info="INSERT INTO `tbl_pnrinfo` (`docket_id`, `pnr`, `airlines`, `adult`, `child`, `infant`, `gds`, `topline`, `cost`, `final_cost`, `pnr_cur`, `margin`, `supplier`, `client`, `mco`, `gst`, `isuance`, `dopnet`, `commi`, `insurance`, `bank_chrg`, `pnr_departure`, `pnr_return`, `pnr_st`, `added_on`, `update_by`, `update_on`) VALUES ('$docket_id','$pnr1[$i]', '$airlines[$i]', '$adult[$i]', '$child[$i]', '$infant[$i]','$gds[$i]', '$topline1[$i]', '$cost[$i]',  '$final_cost', '$sup1[idc]', '$margin', '$supplier[$i]', '$client[$i]', '$mco[$i]', '$gst[$i]', '$isuance[$i]', '$dopnet[$i]','$commi[$i]', '$insurance[$i]', '$bank_chrg[$i]','$pnr_departure[$i]','$pnr_return[$i]','$pnr_st[$i]','$added_on','$added_by','$added_on')"; 
						$stmt =$conn->prepare($pnr_info);
	 				    $stmt->execute();  
						$pnr_id=$conn->lastInsertId();
						   
						if($gds[$i]!="")
						{
							$drop=$conn->query("select name from tbl_tag where id='$gds[$i]'")->fetch(PDO::FETCH_ASSOC);
							$remark.="<p>PNR (".$pnr_id.") GDS  Added <strong>".$drop['name']."</strong></p>";
						} 					 
						if($supplier[$i]!="")
						{ 
							$drop=$conn->query("select name from tbl_tag where id='$supplier[$i]'")->fetch(PDO::FETCH_ASSOC); 
							$remark.="<p>PNR (".$pnr_id.") Supplier Added <strong>".$drop['name']."</strong></p>";
						}   				
						if($topline1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  Topline Added <strong>".$topline1[$i]."</strong></p>";}   
						if($cost[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Ticket Cost Added <strong>".$cost[$i]."</strong></p>"; }   
						if($isuance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Issuance Added <strong>".$isuance[$i]."</strong></p>";} 
						if($mco[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  SVC MCO Added <strong>".$mco[$i]."</strong></p>"; } 
						if($commi[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Commission Added <strong>".$commi[$i]."</strong></p>"; } 
						if($dopnet[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Drop Net Added <strong>".$dopnet[$i]."</strong></p>"; } 
						if($insurance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Insurance/Other Added <strong>".$insurance[$i]."</strong></p>";} 
						if($bank_chrg[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Breaking Charge Added <strong>".$bank_chrg[$i]."</strong></p>";} 			
						if($pnr_st[$i]!="")
						{
							$drop=$conn->query("select name from tbl_tag where id='$pnr_st[$i]'")->fetch(PDO::FETCH_ASSOC); 
							$remark.="<p>PNR (".$pnr_id.") Status Added <strong>".$drop['name']."</strong></p>";
						} 
						
				}
			}
			else
			{
					if(!is_numeric($gds[$i])){$gds[$i]="0";}
					if(!is_numeric($adult[$i])){$adult[$i]="0";}
					if(!is_numeric($child[$i])){$child[$i]="0";}
					if(!is_numeric($infant[$i])){$infant[$i]="0";}	
					if(!is_numeric($topline1[$i])){$topline1[$i]="0";} 
				    $pnr_info="INSERT INTO `tbl_pnrinfo` (`docket_id`, `pnr`, `airlines`, `adult`, `child`, `infant`, `gds`, `topline`) VALUES ('$docket_id','$pnr1[$i]', '$airlines[$i]', '$adult[$i]', '$child[$i]', '$infant[$i]','$gds[$i]', '$topline1[$i]')"; 
					$statement =$conn->prepare($pnr_info);	
					$pnr_id=$conn->lastInsertId();
					if($pnr1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  PNR Added <strong>".$topline1[$i]."</strong></p>";}   
					if($gds[$i]!="" && $gds[$i]!="0")
					{
						$drop=$conn->query("select name from tbl_tag where id='$gds[$i]'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$pnr_id.") GDS  Added <strong>".$drop['name']."</strong></p>";
					}  			
					if($topline1[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  Topline Added <strong>".$topline1[$i]."</strong></p>";}   
			}
		}
	}
	
	 if(isset($_REQUEST['pnr_info']))
	 {
	    $pnr_info=$_REQUEST['pnr_info'];
		foreach($pnr_info as $p)
		{
		    $pold=$conn->query("select * from tbl_pnrinfo where id='$p'")->fetch(PDO::FETCH_ASSOC);
			$pnr="pnr1".$p; $pnr=$_REQUEST[$pnr];
			$airlines="airlines".$p; $airlines=$_REQUEST[$airlines];
			$adult="adult".$p;$adult=$_REQUEST[$adult];
			$child="child".$p;$child=$_REQUEST[$child];
			$infant="infant".$p;$infant=$_REQUEST[$infant]; 	 
			$gds="gds".$p;$gds=$_REQUEST[$gds]; 
			$topline1="topline1".$p;$topline1=$_REQUEST[$topline1];  
			if($check_costing_update>0)
			{
				$supplier="supplier".$p;$supplier=$_REQUEST[$supplier];  
				$cost="cost".$p;$cost=$_REQUEST[$cost];   
				$isuance="isuance".$p;  $isuance=$_REQUEST[$isuance];
				$mco="mco".$p;$mco=$_REQUEST[$mco];
				$gst="gst".$p;$gst=$_REQUEST[$gst];
				$commi="commi".$p;$commi=$_REQUEST[$commi];
				$dopnet="dopnet".$p;$dopnet=$_REQUEST[$dopnet]; 
				$insurance="insurance".$p;$insurance=$_REQUEST[$insurance]; 
				$bank_chrg="bank_chrg".$p;$bank_chrg=$_REQUEST[$bank_chrg]; 		
				$pnr_departure="pnr_departure".$p;$pnr_departure=$_REQUEST[$pnr_departure]; 
				$pnr_return="pnr_return".$p;$pnr_return=$_REQUEST[$pnr_return];  		
				$rebate="rebate".$p;$rebate=$_REQUEST[$rebate]; 
				$rebate_date="rebate_date".$p;$rebate_date=$_REQUEST[$rebate_date]; 		
				$loss_date="loss_date".$p;$loss_date=$_REQUEST[$loss_date]; 
				$loss="loss".$p;$loss=$_REQUEST[$loss]; 
				$pnr_st="pnr_st".$p;$pnr_st=$_REQUEST[$pnr_st];  
				if(!empty($supplier) &  $supplier!=0)
				{ 
					if(!is_numeric($cost)){$cost="0";}
					if(!is_numeric($isuance)){$isuance="0";}
					if(!is_numeric($mco)){$mco="0";}
					if(!is_numeric($commi)){$commi="0";}
					if(!is_numeric($dopnet)){$dopnet="0";}
					if(!is_numeric($insurance)){$insurance="0";}
					if(!is_numeric($bank_chrg)){$bank_chrg="0";}	
					if(!is_numeric($rebate)){$rebate="0";}	
					if(!is_numeric($loss)){$loss="0";}	
					if(!is_numeric($gds)){$gds="0";}
					if(!is_numeric($adult)){$adult="0";}
					if(!is_numeric($child)){$child="0";}
					if(!is_numeric($infant)){$infant="0";}  
				 	if(!is_numeric($topline1)){$topline1="0";}  
					if(empty($pnr_departure)){$pnr_departure="1970-01-01 00:00:00.000000";} 
					if(empty($pnr_departure)){$pnr_departure="1970-01-01 00:00:00.000000";} 
					if(empty($rebate_date)){$rebate_date="1970-01-01 00:00:00.000000";} 
					if(empty($loss_date)){$loss_date="1970-01-01 00:00:00.000000";} 
					if(empty($pnr_st)){$pnr_st="44";} 
					$sup1=$conn->query("select idc from tbl_tag where id='$supplier'")->fetch(PDO::FETCH_ASSOC);   
					
					$final_cost=$cost+$isuance+$mco-$commi-$dopnet+$insurance+$bank_chrg;   
					$margin=$topline1-$final_cost; 
					$pnr_info="UPDATE `tbl_pnrinfo` SET  `pnr`='$pnr', `airlines`='$airlines', `adult`='$adult', `child`='$child', `infant`='$infant', `gds`='$gds', `topline`='$topline1', `cost`='$cost', `final_cost`='$final_cost', `pnr_cur`='$sup1[idc]',  `margin`='$margin', `supplier`='$supplier', `mco`='$mco', `gst`='$gst', `isuance`='$isuance', `dopnet`='$dopnet', `commi`='$commi', `insurance`='$insurance', `bank_chrg`='$bank_chrg', `pnr_departure`='$pnr_departure', `pnr_return`='$pnr_return', `pnr_st`='$pnr_st', `update_by`='$added_by', `update_on`='$added_on' where `id`='$p'"; 
					if($pold['gds']!=$gds)
					{
						$drop1=$conn->query("select name from tbl_tag where id='$pold[gds]'")->fetch(PDO::FETCH_ASSOC);
						$drop2=$conn->query("select name from tbl_tag where id='$gds'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$p.") GDS Changed from <strong>".$drop1['name']."</strong> to <strong>".$drop2['name']."</strong></p>"; 	
					} 
					
					if($pold['supplier']!=$supplier) 
					{
						$drop1=$conn->query("select name from tbl_tag where id='$pold[supplier]'")->fetch(PDO::FETCH_ASSOC);
						$drop2=$conn->query("select name from tbl_tag where id='$supplier'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$p.") GDS Changed from <strong>".$drop1['name']."</strong> to <strong>".$drop2['name']."</strong></p>"; 	
					} 					
					if($pold['topline']!=$topline1){$remark.="<p>PNR (".$p.") Topline Changed from <strong>".$pold['topline']."</strong> to <strong>".$topline."</strong></p>";}
					if($pold['cost']!=$cost){$remark.="<p>PNR (".$p.") Cost Changed from <strong>".$pold['cost']."</strong> to <strong>".$cost."</strong></p>";}
					if($pold['isuance']!=$isuance){$remark.="<p>PNR (".$p.") Isuance Changed from <strong>".$pold['isuance']."</strong> to <strong>".$isuance."</strong></p>";}
					if($pold['mco']!=$mco){$remark.="<p>PNR (".$p.") MCO Changed from <strong>".$pold['mco']."</strong> to <strong>".$mco."</strong></p>";}
					if($pold['commi']!=$commi){$remark.="<p>PNR (".$p.") Commission Changed from <strong>".$pold['commi']."</strong> to <strong>".$commi."</strong></p>";}
					if($pold['dopnet']!=$dopnet){$remark.="<p>PNR (".$p.") Drop Net Changed from <strong>".$pold['dopnet']."</strong> to <strong>".$dopnet."</strong></p>";}
					if($pold['insurance']!=$insurance){$remark.="<p>PNR (".$p.") Insurance/Other Changed from <strong>".$pold['insurance']."</strong> to <strong>".$insurance."</strong></p>";}
					if($pold['bank_chrg']!=$bank_chrg){$remark.="<p>PNR (".$p.") Breaking Charge Changed from <strong>".$pold['bank_chrg']."</strong> to <strong>".$bank_chrg."</strong></p>";}
					if($pold['pnr_st']!=$pnr_st)
					{
						$drop1=$conn->query("select name from tbl_tag where id='$pold[pnr_st]'")->fetch(PDO::FETCH_ASSOC);
						$drop2=$conn->query("select name from tbl_tag where id='$pnr_st'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$p.") Status Added from <strong>".$drop1['name']."</strong> to <strong>".$drop2['name']."</strong></p>"; 	
					}
					$stmt =$conn->prepare($pnr_info);
	 				$stmt->execute();  
				}
				
			}
			else
			{ 
				   $pnr_info="UPDATE `tbl_pnrinfo` SET  `pnr`='$pnr', `airlines`='$airlines', `adult`='$adult', `child`='$child', `infant`='$infant', `gds`='$gds', `topline`='$topline1'  where `id`='$p'"; 
					if($pold['gds']!=$gds)
					{
						$drop1=$conn->query("select name from tbl_tag where id='$pold[gds]'")->fetch(PDO::FETCH_ASSOC);
						$drop2=$conn->query("select name from tbl_tag where id='$gds'")->fetch(PDO::FETCH_ASSOC);
						$remark.="<p>PNR (".$p.") GDS Changed from <strong>".$drop1['name']."</strong> to <strong>".$drop2['name']."</strong></p>"; 	
					}  			
					if($pold['topline']!=$topline1){$remark.="<p>PNR (".$p.") Topline Changed from <strong>".$pold['topline']."</strong> to <strong>".$topline."</strong></p>";}
					$stmt =$conn->prepare($pnr_info);
	 				$stmt->execute();  
			}
			
		}
	}
	 
	if(isset($_FILES['attach']))
	{
		 foreach($_FILES['attach']['tmp_name'] as $key => $tmp_name )
		{	
			$file_name=$_FILES['attach']['name'][$key];		
			$file_size=$_FILES['attach']['size'][$key];
			$file_tmp =$_FILES['attach']['tmp_name'][$key];
			$file_type=$_FILES['attach']['type'][$key];
			if($file_name!="")
			{
				echo $attach="INSERT into `tbl_attach` (`docket_id`,`file_name`,`file_type`,`file_size`,`added_by`,`added_on`,`uf`) VALUES('$docket_id','$file_name','$file_type','$file_size','$added_by','$added_on','0')";
				$desired_dir="attach/DID_".$docket_id;			 
				if(is_dir($desired_dir)==false){mkdir("$desired_dir", 0777);}				
				move_uploaded_file($file_tmp,"$desired_dir/".$file_name);   
				$stmt =$conn->prepare($attach);
				$stmt->execute(); 
				
			}
		}
	}  
	if($remark_data!=''){$remark.="<p><strong>Commented : </strong>".$remark_data."</p>";} 	 
	if($remark!="")
	{
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`,`added_on` ,`uf`) VALUES ('$docket_id', '".$remark."', '$added_by', '$added_on','0')";
     $stmt =$conn->prepare($remarks);
	 $stmt->execute(); 
	} 
	$docket_id=base64_encode($docket_id);
	$crm->alert_success("Docket Updated Successfully"); 
	header("location:edit_docket.php?uf=0&id=$docket_id"); 
}
if(isset($_REQUEST['Update_PS_Docket']))
{
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$remark=""; 
	if(isset($_REQUEST['ps_pnr']))
	{    
		for($i=0;$i<count($ps_pnr);$i++) 
		{ 
			if($ps_pnr[$i]!="") 
			{   	 
					if(!is_numeric($ps_adult[$i])){$ps_adult[$i]=0;}
					if(!is_numeric($ps_child[$i])){$ps_child[$i]=0;}
					if(!is_numeric($ps_infant[$i])){$ps_infant[$i]=0;}
					if(!is_numeric($ps_topline[$i])){$ps_topline[$i]=0;} 
					if(!is_numeric($ps_cost[$i])){$ps_cost[$i]=0;}
					if(!is_numeric($ps_fare_diff[$i])){$ps_fare_diff[$i]=0;}
					if(!is_numeric($ps_isuance[$i])){$ps_isuance[$i]=0;}
					if(!is_numeric($ps_mco[$i])){$ps_mco[$i]=0;}
					if(!is_numeric($ps_gst[$i])){$ps_gst[$i]=0;} 
					if(!is_numeric($ps_insurance[$i])){$ps_insurance[$i]=0;} 
					if(!is_numeric($ps_bank_chrg[$i])){$ps_bank_chrg[$i]=0;} 
					
					$sup1=$conn->query("select idc from tbl_tag where id='$ps_supplier[$i]'")->fetch(PDO::FETCH_ASSOC); 
					$final_cost=$ps_cost[$i]+$ps_isuance[$i]+$ps_gst[$i]+$ps_mco[$i]+$ps_fare_diff[$i]+$ps_insurance[$i]+$ps_bank_chrg[$i]; 					
					$margin=$ps_topline[$i]-$final_cost;   
						
					echo $pnr_info="INSERT INTO `tbl_pspnrinfo` (`docket_id`, `concern`, `agent`, `status`, `ps_date`, `pnr`, `airlines`, `adult`, `child`, `infant`, `gds`, `topline`, `cost`, `final_cost`, `pnr_cur`, `margin`, `supplier`, `fare_diff`, `isuance`, `mco`, `gst`, `insurance`, `bank_chrg`, `pnr_departure`, `pnr_return`, `pnr_st`,  `added_on`, `update_by`, `update_on`) VALUES ('$docket_id','$ps_concern[$i]','$ps_agent[$i]','$ps_status[$i]','$ps_date[$i]','$ps_pnr[$i]','$ps_airlines[$i]', '$ps_adult[$i]', '$ps_child[$i]', '$ps_infant[$i]','$ps_gds[$i]', '$ps_topline[$i]', '$ps_cost[$i]', '$final_cost', '$sup1[idc]', '$margin', '$ps_supplier[$i]', '$ps_fare_diff[$i]', '$ps_isuance[$i]', '$ps_mco[$i]', '$ps_gst[$i]', '$ps_insurance[$i]', '$ps_bank_chrg[$i]', '$ps_pnr_departure[$i]', '$ps_pnr_return[$i]', '$ps_pnr_st[$i]', '$added_on', '$added_by', '$added_on')";   
					$stmt =$conn->prepare($pnr_info);	
					$stmt->execute(); 
					$pnr_id=$conn->lastInsertId();  
					if($ps_concern[$i]!=""){$gdsnew=$conn->query("select name from tbl_tag where id='$ps_concern[$i]'")->fetch(PDO::FETCH_ASSOC);$remark.="<p>PNR (".$pnr_id.") Concern  Added <strong>".$gdsnew['name']."</strong></p>";}
					if($ps_status[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Status Added <strong>".$ps_status[$i]."</strong></p>";} 
					if($ps_date[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Date Added <strong>".$ps_date[$i]."</strong></p>";} 
					if($ps_pnr[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") PNR Added <strong>".$ps_pnr[$i]."</strong></p>";} 
					if($ps_adult[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Adult Added <strong>".$ps_adult[$i]."</strong></p>";} 
					if($ps_child[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Child Added <strong>".$ps_child[$i]."</strong></p>";} 
					if($ps_infant[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Infant Added <strong>".$ps_infant[$i]."</strong></p>";} 
					if($ps_airlines[$i]!=""){  $remark.="<p>PNR (".$pnr_id.") Airline Added <strong>".$ps_airlines[$i]."</strong></p>";}
					if($ps_gds[$i]!=""){$gdsnew=$conn->query("select name from tbl_tag where id='$ps_gds[$i]'")->fetch(PDO::FETCH_ASSOC);$remark.="<p>PNR (".$pnr_id.") GDS  Added <strong>".$gdsnew['name']."</strong></p>";}  
					if($ps_supplier[$i]!=""){ $gdsnew=$conn->query("select name from tbl_tag where id='$ps_supplier[$i]'")->fetch(PDO::FETCH_ASSOC);$remark.="<p>PNR (".$pnr_id.") Supplier/P_Source Added <strong>".$gdsnew['name']."</strong></p>";}  				
					if($ps_topline[$i]!=""){ $remark.="<p>PNR (".$pnr_id.")  Topline Added <strong>".$ps_topline[$i]."</strong></p>";}   
					if($ps_cost[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Penalty Added <strong>".$ps_cost[$i]."</strong></p>"; }  				 
					if($ps_fare_diff[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Fare Diff Added <strong>".$ps_fare_diff[$i]."</strong></p>";} 				
					if($ps_isuance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Re-Issuance Added <strong>".$ps_isuance[$i]."</strong></p>"; } 
					if($ps_mco[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  SVC MCO Added <strong>".$ps_mco[$i]."</strong></p>"; } 
					if($ps_gst[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  GST Added <strong>".$ps_gst[$i]."</strong></p>"; } 
					if($ps_insurance[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Insurance/Other Added <strong>".$ps_insurance[$i]."</strong></p>";} 
					if($ps_bank_chrg[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Breaking Charge Added <strong>".$ps_bank_chrg[$i]."</strong></p>";} 				
					if($ps_pnr_departure[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Departure Date Added <strong>".$ps_pnr_departure[$i]."</strong></p>"; } 				
					if($ps_pnr_return[$i]!=""){  $remark.="<p>PNR (".$pnr_id.")  Return Date Added <strong>".$ps_pnr_return[$i]."</strong></p>"; } 	
					if($ps_pnr_st[$i]!=""){$pnr_status="Sent"; if($ps_pnr_st[$i]!='1'){$pnr_status="Not Sent";}$remark.="<p>PNR (".$pnr_id.") Status Added <strong>".$pnr_status."</strong></p>";} 
			}
		}
	}
	
     if(isset($_REQUEST['ps_pnrinfo']))
	 {
		foreach($ps_pnrinfo as $p)
		{
			$concern="concern".$p; $concern=$_REQUEST[$concern];if(!is_numeric($concern)){$concern="0";}
			$agent="agent".$p; $agent=$_REQUEST[$agent];
			$status="status".$p; $status=$_REQUEST[$status];
			$pnr="pnr".$p; $pnr=$_REQUEST[$pnr]; 
			$adult="adult".$p;$adult=$_REQUEST[$adult];if(!is_numeric($adult)){$adult="0";}
			$child="child".$p;$child=$_REQUEST[$child];if(!is_numeric($child)){$child="0";}
			$infant="infant".$p;$infant=$_REQUEST[$infant]; if(!is_numeric($infant)){$infant="0";}
			$airlines="airlines".$p;  $airlines=$_REQUEST[$airlines];
			$gds="gds".$p;$gds=$_REQUEST[$gds]; if(!is_numeric($gds)){$gds="0";}
			$supplier="supplier".$p;$supplier=$_REQUEST[$supplier]; if(!is_numeric($supplier)){$supplier="0";}
			$topline="topline".$p;$topline=$_REQUEST[$topline]; if(!is_numeric($topline)){$topline="0";}
			$cost="cost".$p;$cost=$_REQUEST[$cost];   if(!is_numeric($cost)){$cost="0";}
			$fare_diff="fare_diff".$p;$fare_diff=$_REQUEST[$fare_diff];   if(!is_numeric($fare_diff)){$fare_diff="0";}
			$isuance="isuance".$p;  $isuance=$_REQUEST[$isuance];if(!is_numeric($isuance)){$isuance="0";}
			$mco="mco".$p;$mco=$_REQUEST[$mco]; if(!is_numeric($mco)){$mco="0";}
			$gst="gst".$p;$gst=$_REQUEST[$gst]; if(!is_numeric($gst)){$gst="0";}
			$insurance="insurance".$p;$insurance=$_REQUEST[$insurance]; if(!is_numeric($insurance)){$insurance="0";}
			$bank_chrg="bank_chrg".$p;$bank_chrg=$_REQUEST[$bank_chrg];  if(!is_numeric($bank_chrg)){$bank_chrg="0";}
			$pnr_departure="pnr_departure".$p;$pnr_departure=$_REQUEST[$pnr_departure];   
			$pnr_return="pnr_return".$p;$pnr_return=$_REQUEST[$pnr_return];    
			$pnr_st="pnr_st".$p;$pnr_st=$_REQUEST[$pnr_st]; 
			$ps_date="ps_date".$p;$ps_date=$_REQUEST[$ps_date];  
			$odata=$conn->query("select * from tbl_pspnrinfo where id='$p'")->fetch(PDO::FETCH_ASSOC);  
			$cmt=0;
			 
			if($odata['concern']!=$concern)
			{ 			
			 $gdsold=$conn->query("select name from tbl_tag where id='$odata[concern]'")->fetch(PDO::FETCH_ASSOC); 
		     $gdsnew=$conn->query("select name from tbl_tag where id='$concern'")->fetch(PDO::FETCH_ASSOC); 
			 $remark.="<p>PNR (".$p.") Concern Changed from <strong>".$gdsold['name']."</strong> to <strong>".$gdsnew['name']."</strong></p>"; 	
			} 
			if($odata['status']!=$status)
			{ 			
			 $gdsold=$conn->query("select name from tbl_tag where id='$odata[status]'")->fetch(PDO::FETCH_ASSOC); 
		     $gdsnew=$conn->query("select name from tbl_tag where id='$status'")->fetch(PDO::FETCH_ASSOC); 
			 $remark.="<p>PNR (".$p.") Status Changed from <strong>".$gdsold['name']."</strong> to <strong>".$gdsnew['name']."</strong></p>"; 	
			}  
			if($odata['pnr']!=$pnr){  $remark.="<p>PNR (".$p.") Date Added <strong>".$ps_date[$i]."</strong></p>";} 
			if($odata['pnr']!=$pnr){  $remark.="<p>PNR (".$p.") PNR Changed from <strong>".$odata['pnr']."</strong> to <strong>".$pnr."</strong></p>";}  
			if($odata['adult']!=$adult){  $remark.="<p>PNR (".$p.") Adult Changed from <strong>".$odata['adult']."</strong> to <strong>".$adult."</strong></p>";}  
			if($odata['child']!=$child){  $remark.="<p>PNR (".$p.") Child Changed from <strong>".$odata['child']."</strong> to <strong>".$child."</strong></p>";}  
			if($odata['infant']!=$infant){  $remark.="<p>PNR (".$p.") Infant Changed from <strong>".$odata['infant']."</strong> to <strong>".$infant."</strong></p>";}  
			if($odata['airlines']!=$airlines){  $remark.="<p>PNR (".$p.") Airline Changed from <strong>".$odata['airlines']."</strong> to <strong>".$airlines."</strong></p>";} 			
			if($odata['gds']!=$gds)
			{ 
			
			 $gdsold=$conn->query("select name from tbl_tag where id='$odata[gds]'")->fetch(PDO::FETCH_ASSOC);    
		     $gdsnew=$conn->query("select name from tbl_tag where id='$gds'")->fetch(PDO::FETCH_ASSOC);  
			 $remark.="<p>PNR (".$p.") GDS Changed from <strong>".$gdsold['name']."</strong> to <strong>".$gdsnew['name']."</strong></p>"; 	
			}  
			if($odata['supplier']!=$supplier)
			{   
			 $gdsold=$conn->query("select name from tbl_tag where id='$odata[supplier]'")->fetch(PDO::FETCH_ASSOC);   
			 $gdsnew=$conn->query("select name from tbl_tag where id='$supplier'")->fetch(PDO::FETCH_ASSOC);     
			 $remark.="<p>PNR (".$p.") Supplier/P_Source Changed from <strong>".$gdsold['name']."</strong> to <strong>".$gdsnew['name']."</strong></p>"; 	
			}   						 		
			if($odata['topline']!=$topline){ $remark.="<p>PNR (".$p.")  Topline Changed from <strong>".$odata['topline']."</strong> to <strong>".$topline."</strong></p>";}  
			if($odata['cost']!=$cost){  $remark.="<p>PNR (".$p.")  Cost Changed from <strong>".$odata['cost']."</strong> to <strong>".$cost."</strong></p>";} 			  			
			if($odata['isuance']!=$isuance){  $remark.="<p>PNR (".$p.")  Re-Issuance Changed from <strong>".$odata['isuance']."</strong> to <strong>".$isuance."</strong></p>";} 
			if($odata['mco']!=$mco){  $remark.="<p>PNR (".$p.")  SVC MCO Changed from <strong>".$odata['mco']."</strong> to <strong>".$mco."</strong></p>";} 
			if($odata['gst']!=$gst){  $remark.="<p>PNR (".$p.")  GST Changed from <strong>".$odata['gst']."</strong> to <strong>".$gst."</strong></p>";} 
			if($odata['insurance']!=$insurance){  $remark.="<p>PNR (".$p.")  Insurance/Other Changed from <strong>".$odata['insurance']."</strong> to <strong>".$insurance."</strong></p>";}  		
			if(($odata['pnr_departure']!=$pnr_departure." 00:00:00") && $pnr_departure!=""){  $remark.="<p>PNR (".$p.")  Departure Date Changed from <strong>".substr($odata['pnr_departure'],0,10)."</strong> to <strong>".$pnr_departure."</strong></p>";} 			
			if(($odata['pnr_return']!=$pnr_return." 00:00:00" ) && $pnr_return!=""){  $remark.="<p>PNR (".$p.")  Return Date Changed from <strong>".substr($odata['pnr_return'],0,10)."</strong> to <strong>".$pnr_return."</strong></p>";} 	   
			  
			$sup1=$conn->query("select idc from tbl_tag where id='$supplier'")->fetch(PDO::FETCH_ASSOC);     
			$final_cost=$cost+$isuance+$mco+$gst+$fare_diff+$insurance+$bank_chrg;   
			$margin=$topline-$final_cost;  
			 
			 $pnr_info="UPDATE `tbl_pspnrinfo` SET `concern`='$concern',`agent`='$agent',`status`='$status',`ps_date`='$ps_date',`pnr`='$pnr',`airlines`='$airlines',`adult`='$adult',`child`='$child',`infant`='$infant',`gds`='$gds',`topline`='$topline' , `cost`='$cost',`final_cost`='$final_cost', `pnr_cur`='$sup1[idc]', `margin`='$margin', `supplier`='$supplier',`fare_diff`='$fare_diff',`isuance`='$isuance',`mco`='$mco',`gst`='$gst',`insurance`='$insurance',`bank_chrg`='$bank_chrg',`pnr_departure`='$pnr_departure',`pnr_return`='$pnr_return',`pnr_st`='$pnr_st', `added_on`='$status',`update_by`='$added_by',`update_on`='$added_on' where `id`='$p'";
			 $stmt =$conn->prepare($pnr_info);  
			 $stmt->execute();   
		}
	  
	  }
	  
	 if(isset($_FILES['ps_documents']))
	{
		foreach($_FILES['ps_documents']['tmp_name'] as $key => $tmp_name )
		{	
			$file_name=$_FILES['ps_documents']['name'][$key];		
			$file_size=$_FILES['ps_documents']['size'][$key];
			$file_tmp =$_FILES['ps_documents']['tmp_name'][$key];
			$file_type=$_FILES['ps_documents']['type'][$key];
			if($file_name!="")
			{
				$attach="INSERT into `tbl_attach` (`docket_id`,`file_name`,`file_type`,`file_size`,`added_by`,`added_on`,`uf`) VALUES('$docket_id','$file_name','$file_type','$file_size','$added_by','$added_on','1')";
				$desired_dir="attach/DID_".$docket_id;			 
				if(is_dir($desired_dir)==false){mkdir("$desired_dir", 0777);}				
				move_uploaded_file($file_tmp,"$desired_dir/".$file_name);  
				$stmt =$conn->prepare($attach);  
				$stmt->execute();  
			}
		}
	}	  
	  
    if($remark_data!=''){$remark.="<p><strong>Commented : </strong>".$remark_data."</p>";}
	 
	if($remark!="")
	{
	  $remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`,`added_on` ,`uf`) VALUES ('$docket_id', '".$remark."', '$added_by', '$added_on','1')";
       $stmt =$conn->prepare($remarks);	
	   $stmt->execute();  
	}
	 
    $docket_id=base64_encode($docket_id);
	$crm->alert_success("Docket Updated Successfully");  
	header("location:edit_docket.php?id=$docket_id&uf=1"); 
 
}

if(isset($_REQUEST['Add_News']))
{ 
    $query="INSERT INTO `tbl_news` (`news_title`,`news_content`,`news_type`,`pdf_link`,`added_by`, `updated_on`,`del`) VALUES ('$news_title', '$news_content','$news_type','','".$_SESSION['id']."','$updated_on','0')";
    $statement =$conn->prepare($query);  
 	if($statement->execute() )
   {   
	   if($_FILES['pdffile']['name']!="")
		{
				$pid=$conn->lastInsertId();
				$file_name="PID_".$pid."_".strtolower(trim($_FILES['pdffile']['name']));  
				$desired_dir="PDF";			 
				if(is_dir($desired_dir)==false){mkdir("$desired_dir", 0777);}				
				move_uploaded_file($_FILES['pdffile']['tmp_name'],"$desired_dir/".$file_name);
				$update="Update `tbl_news` Set `pdf_link`='$file_name'  where id='$pid'";
				$stmt =$conn->prepare($update);
				$stmt->execute();  
		}		
		$crm->alert_success("News Added Successfully.."); 
		header("location:add_news.php"); 
   } 
   else
   {  	
		 $crm->alert_danger("There is somthing wrong with server please try after some time.."); 
		 header("location:add_news.php");
   }  
}

if(isset($_REQUEST['GET_News']))
{
	$data=$conn->query("SELECT * FROM `tbl_news` where `id`='$ID'")->fetch(PDO::FETCH_ASSOC);
	echo $data['news_content'];
}
if(isset($_REQUEST['Update_News']))
{ 
   $query="UPDATE `tbl_news` SET `news_title`='$news_title',`news_content`='".$news_content."',`news_type`='$news_type', `updated_on`='$updated_on'  where id='$id' ";
   $statement =$conn->prepare($query); 
   if($statement->execute())
   {   
		if($_FILES['pdffile']['name']!="")
		{ 
			$file_name="PID_".$id."_".strtolower(trim($_FILES['pdffile']['name']));  
			$desired_dir="PDF";			 
			if(is_dir($desired_dir)==false){mkdir("$desired_dir", 0777);}				
			move_uploaded_file($_FILES['pdffile']['tmp_name'],"$desired_dir/".$file_name);
			$update="Update `tbl_news` Set `pdf_link`='$file_name'  where id='$id'";
			$stmt =$conn->prepare($update);
			$stmt->execute();
		}
		$crm->alert_success("News Updated Successfully.."); 
		header("location:edit_news.php?id=".base64_encode($id));
   } 
   else
   {  	
		$crm->alert_danger("There is somthing wrong with server please try after some time.."); 
		header("location:edit_news.php?id=".base64_encode($id));
   }  
}

if(isset($_REQUEST['Del_News']))
{ 
	$statement =$conn->prepare("delete from `tbl_news` where `id`='$ID'"); 
	$statement->execute();
    
}
	
if(isset($_REQUEST['Del_PNR']))
{
	$id=$_REQUEST['ID']; 
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$data=$conn->query("SELECT * FROM `tbl_pnrinfo` where id='$ID'")->fetch(PDO::FETCH_ASSOC); 
	$remark='<span class="text-danger">PNR Deleted <strong>ID:'.$data['id'].'  - PNR:'.$data['pnr'].'</strong></span>';
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`, `added_on`,`uf`) VALUES ('$data[docket_id]', '".$remark."', '$added_by', '$added_on','0')";
	$statement =$conn->prepare($remarks);
	$statement->execute();  
	$statement =$conn->prepare("delete from `tbl_pnrinfo`  where `id`='$ID'"); 
	$statement->execute();
}
if(isset($_REQUEST['Del_PSPNR']))
{
	$id=$_REQUEST['ID']; 
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$data=$conn->query("SELECT * FROM `tbl_pspnrinfo` where id='$ID'")->fetch(PDO::FETCH_ASSOC); 
	$remark='<span class="text-danger">PNR Deleted <strong>ID:'.$data['id'].'  - PNR:'.$data['pnr'].'</strong></span>';
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`, `added_on`,`uf`) VALUES ('$data[docket_id]', '".$remark."', '$added_by', '$added_on','1')";
	$statement =$conn->prepare($remarks);
	$statement->execute();  
	$statement =$conn->prepare("delete from `tbl_pspnrinfo`  where `id`='$ID'"); 
	$statement->execute();
}

if(isset($_REQUEST['Del_Attach']))
{
	$id=$_REQUEST['ID']; 
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$data=$conn->query("SELECT docket_id,file_name FROM `tbl_attach` where id='$id'")->fetch(PDO::FETCH_ASSOC); 
 	$remark='<span class="text-danger">Documents Deleted <strong>$data[file_name]</strong></span>';
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`, `added_on`,`uf`) VALUES ('$data[docket_id]', '".$remark."', '$added_by', '$added_on','0')";
	$statement =$conn->prepare($remarks);  
	$statement->execute();
	$statement =$conn->prepare("delete from `tbl_attach`  where `id`='$ID'");
	$statement->execute(); 
}

if(isset($_REQUEST['Del_PSAttach']))
{
	$id=$_REQUEST['ID']; 
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$data=$conn->query("SELECT docket_id,file_name FROM `tbl_attach` where id='$id'")->fetch(PDO::FETCH_ASSOC); 
 	$remark='<span class="text-danger">Documents Deleted <strong>$data[file_name]</strong></span>';
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`, `added_on`,`uf`) VALUES ('$data[docket_id]', '".$remark."', '$added_by', '$added_on','1')";
	$statement =$conn->prepare($remarks);  
	$statement->execute();
	$statement =$conn->prepare("delete from `tbl_attach`  where `id`='$ID'");
	$statement->execute(); 
}

if(isset($_REQUEST['Del_Passen']))
{
	$id=$_REQUEST['ID']; 
	$added_by=$_SESSION['id'];
	$added_on=date('Y-m-d H:i:s');
	$data=$conn->query("SELECT * FROM `tbl_passenger` where id='$id'")->fetch(PDO::FETCH_ASSOC); 
	$remark='<span class="text-danger">Passenger Deleted <strong>$data[first_name] $data[last_name]</strong></span>';
	$remarks="INSERT INTO `tbl_remark` (`docket_id`, `remark`, `added_by`, `added_on`,`uf`) VALUES ('$data[docket_id]', '".$remark."', '$added_by', '$added_on','0')";
	$statement =$conn->prepare($remarks);  
	$statement->execute();
	$statement =$conn->prepare("delete from `tbl_passenger`  where `id`='$id'"); 
	$statement->execute();
}
	
 
 