<?php include('lib.php'); $crm = new CRM_Library();$conn=$crm->conn();extract($_REQUEST);   
 
	if(isset($_REQUEST['MenuPerm']))
	{
	    $IDUF=$_REQUEST['IDUF']; 
		$IDM=$_REQUEST['IDM'];   
	    $UF=$_REQUEST['UF'];  
		
		$check=$conn->prepare("select id from tbl_perm where idm='".$IDM."' and iduf='".$IDUF."' and uf='".$UF."'");
 		$check->execute(); 
		if($check->rowCount()>0)
		{
			$statement =$conn->prepare("delete from tbl_perm where idm='".$IDM."' and iduf='".$IDUF."' and uf='".$UF."'");
 			$statement->execute();   
		    echo "Pemission Removed Successfully";
		}
		else
		{
			$statement =$conn->prepare("insert into tbl_perm(`idm`,`iduf`,`uf`) values ('".$IDM."','".$IDUF."','".$UF."')");
 			$statement->execute();    
		    echo "Pemission Assigned Successfully";
		}
	}
	
	if(isset($_REQUEST['USERPOS']))
	{
	    $IDU=$_REQUEST['IDU']; 
		$IDP=$_REQUEST['IDP'];   
	    $UF=$_REQUEST['UF'];  
		$check=$conn->prepare("select id from tbl_perm where idm='".$IDU."' and iduf='".$IDP."' and uf='".$UF."'");
 		$check->execute(); 
		if($check->rowCount()>0)
		{
			$statement =$conn->prepare("delete from tbl_perm where idm='".$IDU."' and iduf='".$IDP."' and uf='".$UF."'");
 			$statement->execute();   
			echo "Pemission Removed Successfully"; 
		}
		else
		{
			$statement =$conn->prepare("insert into tbl_perm(`idm`,`iduf`,`uf`) values ('".$IDU."','".$IDP."','".$UF."')");
 			$statement->execute();  
			echo "Pemission Assigned Successfully";  
		}
		 
	}
	
	if(isset($_REQUEST['Dashboard']))
	{   
	     $check=$conn->prepare("SELECT id FROM `tbl_perm` WHERE `idm`='$_SESSION[id]' AND uf=1 and iduf in(9,10,15,17,18)");
 		 $check->execute(); 
		 if($check->rowCount()>0)
		 {
	 
		  //Current Month GPM  
		   $query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.sale_date BETWEEN '".date('Y-m-01 00:00:00')."' AND '".date('Y-m-d H:i:s')."' and t1.`added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1')";
		 // $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.sale_date BETWEEN '".date('Y-m-01 00:00:00')."' AND '".date('Y-m-d H:i:s')."'";
		  $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  $data=$docket_data['gpmval'];	  
	
		 //Last Month GPM 
	
		  $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.sale_date BETWEEN '".date('Y-m-d 00:00:00', strtotime('first day of last month'))."' AND '".date('Y-m-d 23:59:59', strtotime('last day of last month'))."' and t1.`added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1')"; 
		 $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  
		  $data.="=,=".$docket_data['gpmval'];  
		  
		   //Current Month SOLD  
		  $query="SELECT * from ( SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN '".date('Y-m-01 00:00:00')."' AND '".date('Y-m-d H:i:s')."' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))this_month_sold,(SELECT COUNT(id) AS last_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN '".date('Y-m-d 00:00:00', strtotime('first day of last month'))."' AND '".date('Y-m-d 23:59:59', strtotime('last day of last month'))."' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))last_month_sold  FROM tbl_docket WHERE book_status='30' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))as t";
	      $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));
	 	  $data.="=,=".$docket_data['this_month_sold'];  
		  $data.="=,=".$docket_data['last_month_sold'];  
		  $data.="=,=".$docket_data['all_sold'];   
		  
		   //Full GPM  
		  $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.`added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1')";
		  $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  $data.="=,=".$docket_data['gpmval'];	   
		  
		 } 
		 else 
		 {
	
		  //Current Month GPM  
		  $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.sale_date BETWEEN '".date('Y-m-01 00:00:00')."' AND '".date('Y-m-d H:i:s')."' and `t1`.`added_by`='$_SESSION[id]'";
		  $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  $data=$docket_data['gpmval'];	  
	
		 //Last Month GPM 
	
		  $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t1.sale_date BETWEEN '".date('Y-m-d 00:00:00', strtotime('first day of last month'))."' AND '".date('Y-m-d 23:59:59', strtotime('last day of last month'))."' and `t1`.`added_by`='$_SESSION[id]'"; 
		 $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  
		  $data.="=,=".$docket_data['gpmval'];  
		  
		   //Current Month SOLD  
		  $query="SELECT * from ( SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN '".date('Y-m-01 00:00:00')."' AND '".date('Y-m-d H:i:s')."' and `added_by`='$_SESSION[id]')this_month_sold,(SELECT COUNT(id) AS last_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN '".date('Y-m-d 00:00:00', strtotime('first day of last month'))."' AND '".date('Y-m-d 23:59:59', strtotime('last day of last month'))."' and `added_by`='$_SESSION[id]')last_month_sold  FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]')as t";
	      $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));
	 	  $data.="=,=".$docket_data['this_month_sold'];  
		  $data.="=,=".$docket_data['last_month_sold'];  
		  $data.="=,=".$docket_data['all_sold'];   
		  
		   //Full GPM  
		  $query="SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and `t1`.`added_by`='$_SESSION[id]'";
		  $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));  
		  $data.="=,=".$docket_data['gpmval'];	
		 }
	
		   echo $data;
	
	}
	if(isset($_REQUEST['Dashboard_Full_Graph']))
	{ 
	     
		 $check=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM `tbl_perm` WHERE `idm`='$_SESSION[id]' AND uf=1 and iduf in(9,10,15,17,18)"));
		 if($check>0)
		 {
		 
		  $query="SELECT * from ( SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))all_lost,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='33' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1'))all_follow  FROM tbl_docket WHERE book_status='30' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1') )as t";
	      $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));
	 	  $data =$docket_data['all_sold'];  
		  $data.="=,=".$docket_data['all_hold'];  
		  $data.="=,=".$docket_data['all_lost'];   
		  $data.="=,=".$docket_data['all_follow']; 
		 }
		 else
		 {
		   $query="SELECT * from ( SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by`='$_SESSION[id]')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by`='$_SESSION[id]' )all_lost,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='33' and `added_by`='$_SESSION[id]')all_follow  FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]')as t";
	      $docket_data=mysqli_fetch_assoc(mysqli_query($conn,$query));
	 	  $data =$docket_data['all_sold'];  
		  $data.="=,=".$docket_data['all_hold'];  
		  $data.="=,=".$docket_data['all_lost'];   
		  $data.="=,=".$docket_data['all_follow']; 
		 }
		  echo $data; 
	}
	
	if(isset($_REQUEST['Dashboard_Full_Chart']))
	{ 
	      $year=date('Y');
		   $check=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM `tbl_perm` WHERE `idm`='$_SESSION[id]' AND uf=1 and iduf in(9,10,15,17,18)"));
		  if($check>0)
		  {
		  $query=mysqli_query($conn,"select year(added_on),month(added_on) as mo,count(id) as sold,book_status from tbl_docket WHERE book_status=32 and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1')  AND year(added_on)='$year' group by year(added_on),month(added_on) order by month(added_on) asc ");
		  }
		  else
		  {
			 $query=mysqli_query($conn,"select year(added_on),month(added_on) as mo,added_by,count(id) as sold,book_status from tbl_docket WHERE book_status=32 and `added_by`='$_SESSION[id]' AND year(added_on)='$year' group by year(added_on),month(added_on) order by month(added_on) asc "); 
		   }
		  $jan=0;
		  $feb=0;
		  $mar=0;
		  $apr=0;
		  $may=0;
		  $jun=0;
		  $jul=0;
		  $aug=0;
		  $sep=0;
		  $oct=0;
		  $nov=0;
		  $dec=0;
		  while($row=mysqli_fetch_assoc($query))
		  {
			  if($row['mo']==1){$jan=$row['sold'];}
			  if($row['mo']==2){$feb=$row['sold'];}
			  if($row['mo']==3){$mar=$row['sold'];}
			  if($row['mo']==4){$apr=$row['sold'];}
			  if($row['mo']==5){$may=$row['sold'];}
			  if($row['mo']==6){$jun=$row['sold'];}
			  if($row['mo']==7){$jul=$row['sold'];}
			  if($row['mo']==8){$aug=$row['sold'];}
			  if($row['mo']==9){$sep=$row['sold'];}
			  if($row['mo']==10){$oct=$row['sold'];}
			  if($row['mo']==11){$nov=$row['sold'];}
			  if($row['mo']==12){$dec=$row['sold'];} 
			  
		  } 
	 	  $data =$jan."=,=".$feb."=,=".$mar."=,=".$apr."=,=".$may."=,=".$jun."=,=".$jul."=,=".$aug."=,=".$sep."=,=".$oct."=,=".$nov."=,=".$dec;  
		  
		  if($check>0)
		  {
		  $query=mysqli_query($conn,"select year(added_on),month(added_on) as mo,count(id) as sold,book_status from tbl_docket WHERE book_status='30' and `added_by` in (SELECT idm from tbl_perm WHERE iduf in(SELECT iduf from tbl_perm WHERE idm='".$_SESSION['id']."' and iduf in(67,68) and uf='1' ) and uf='1')  AND year(added_on)='$year' group by year(added_on),month(added_on) order by month(added_on) asc ");
			}
		  else
		  {
			 $query=mysqli_query($conn,"select year(added_on),month(added_on) as mo,added_by,count(id) as sold,book_status from tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]' AND year(added_on)='$year' group by year(added_on),month(added_on) order by month(added_on) asc "); 
		   }
		  $jan=0;
		  $feb=0;
		  $mar=0;
		  $apr=0;
		  $may=0;
		  $jun=0;
		  $jul=0;
		  $aug=0;
		  $sep=0;
		  $oct=0;
		  $nov=0;
		  $dec=0;
		  while($row=mysqli_fetch_assoc($query))
		  {
			  if($row['mo']==1){$jan=$row['sold'];}
			  if($row['mo']==2){$feb=$row['sold'];}
			  if($row['mo']==3){$mar=$row['sold'];}
			  if($row['mo']==4){$apr=$row['sold'];}
			  if($row['mo']==5){$may=$row['sold'];}
			  if($row['mo']==6){$jun=$row['sold'];}
			  if($row['mo']==7){$jul=$row['sold'];}
			  if($row['mo']==8){$aug=$row['sold'];}
			  if($row['mo']==9){$sep=$row['sold'];}
			  if($row['mo']==10){$oct=$row['sold'];}
			  if($row['mo']==11){$nov=$row['sold'];}
			  if($row['mo']==12){$dec=$row['sold'];} 
			  
		  } 
		  $data.="=,=".$jan."=,=".$feb."=,=".$mar."=,=".$apr."=,=".$may."=,=".$jun."=,=".$jul."=,=".$aug."=,=".$sep."=,=".$oct."=,=".$nov."=,=".$dec;  
		  echo $data; 
	}
	