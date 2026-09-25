<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth(); $conn=$crm->conn();

if(isset($_REQUEST['Sixmonth_Sales_Chart']))
{ 
	     $months='';$sold='';$hold='';$lost='';
		 for ($i = 0; $i<6; $i++)  
		 {
			$months.=date('M Y', strtotime("-$i month")).'=,=';
			$start=date('Y-m-01 00:00:00', strtotime("-$i month"));
			$end=date('Y-m-t 23:59:59', strtotime("-$i month")); 
			if($crm->check_higher()>0)
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_on` between '$start' and '$end')all_lost FROM tbl_docket WHERE book_status='30' and `added_on` between '$start' and '$end')as t";  
			}
			else
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_lost FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')as t";  
			}
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC); 
			$sold.=$docket_data['all_sold'].'=,=';
			$hold.=$docket_data['all_hold'].'=,=';
			$lost.=$docket_data['all_lost'].'=,='; 
		 }
		 $months=substr($months, 0, -3);
		 $sold=substr($sold, 0, -3);
		 $hold=substr($hold, 0, -3);
		 $lost=substr($lost, 0, -3); 
		 echo $months."=,=".$sold."=,=".$hold."=,=".$lost; 
}
if(isset($_REQUEST['Sale_Overview']))
{ 
	     $months='';$sold='';$hold='';$lost='';
		 for ($i = 0; $i<12; $i++)  
		 {
			$months.=date('M Y', strtotime("-$i month")).'=,=';
			$start=date('Y-m-01 00:00:00', strtotime("-$i month"));
			$end=date('Y-m-t 23:59:59', strtotime("-$i month")); 
			if($crm->check_higher()>0)
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_on` between '$start' and '$end')all_lost FROM tbl_docket WHERE book_status='30' and `added_on` between '$start' and '$end')as t";  
			}
			else
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_lost FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')as t";  
			}
			 
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$sold.=$docket_data['all_sold'].'=,=';
			$hold.=$docket_data['all_hold'].'=,=';
			$lost.=$docket_data['all_lost'].'=,='; 
		 }
		 $months=substr($months, 0, -3);
		 $sold=substr($sold, 0, -3);
		 $hold=substr($hold, 0, -3);
		 $lost=substr($lost, 0, -3); 
		 echo $months."=,=".$sold."=,=".$hold."=,=".$lost; 
}

if(isset($_REQUEST['Revenue_Growth']))
{ 
	        $sold='';$hold='';$lost='';$follow=''; 
			$start=date('Y-m-d 00:00:00');
			$end=date('Y-m-d 23:59:59'); 
			if($crm->check_higher()>0)
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_on` between '$start' and '$end')all_lost,(SELECT COUNT(id) AS all_follow FROM tbl_docket WHERE `book_status`='33' and `added_on` between '$start' and '$end')all_follow FROM tbl_docket WHERE book_status='30' and `added_on` between '$start' and '$end')as t";  
			}
			else
			{
				$query= "SELECT * from (SELECT COUNT(id)as all_sold,(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_hold,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_lost,(SELECT COUNT(id) AS all_follow FROM tbl_docket WHERE `book_status`='33' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')all_follow FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end')as t";  
			} 
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$sold.=$docket_data['all_sold'];
			$hold.=$docket_data['all_hold'];
			$lost.=$docket_data['all_lost']; 
			$follow.=$docket_data['all_follow']; 
		  
		 echo  $sold."=,=".$hold."=,=".$lost."=,=".$follow; 
}


if(isset($_REQUEST['Current_Month_GPM']))
{ 
	     $sold=''; 
		 for ($i = 1; $i<=date('t'); $i++)  
		 {
			 if($i<10){$i='0'.$i;}
			$start=date('2024-m-'.$i.' 00:00:00'); 
			$end=date('2024-m-'.$i.' 23:59:59'); 
			if($crm->check_higher()>0)
			{
				$query= "SELECT COUNT(id)as all_sold FROM tbl_docket WHERE book_status='30' and `added_on` between '$start' and '$end'";  
			}
			else
			{
				$query= "SELECT COUNT(id)as all_sold FROM tbl_docket WHERE book_status='30' and `added_by`='$_SESSION[id]' and `added_on` between '$start' and '$end'";  
			}
			// echo $query."<br>";
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$sold.=$docket_data['all_sold'].'=,='; 
		 }
		 
		 $sold=substr($sold, 0, -3); 
		 echo  $sold; 
}
	
 
?>