<?php  include('inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();$requestData= $_REQUEST; 
include("phpexcel/Classes/PHPExcel.php");$requestData= $_REQUEST;  
if(isset($_REQUEST['Download_PostSale_Master']))
{	   
	$from_date=$requestData["from_date"];
	$to_date=$requestData["to_date"]; 
	$start= date('Y-m-d 00:00:00',strtotime($from_date));   
	$end=date('Y-m-d 23:59:59',strtotime($to_date));   
	$sadmin=$crm->check_higher();  
	if($sadmin==0)
	{ 
		$datediff = strtotime($to_date)- strtotime($from_date);
		$days=round($datediff / (60 * 60 * 24));
		if($days>8)
		{ 
			$start= date("Y-m-d 16:00:00", strtotime("-8 days")); 
			$end=date('Y-m-d 23:59:59',strtotime($to_date));
		}  
	} 
	$filename ="post_sale_master_". $from_date."_".$to_date.".csv";   
	header('Content-Type: text/csv; charset=utf-8');  
	header('Content-Disposition: attachment; filename='.$filename);  
	$output = fopen("php://output", "w");  
	$row=array(); 
	$row[]= 'Docket';
	$row[]= 'Date of sale';
	$row[]= 'CRM ID';
	$row[]= 'PNR ID'; 
	$row[]= 'PNR'; 
	$row[]= 'Airlines';
	$row[]= 'Added By';
	$row[]= 'Origin';
	$row[]= 'Destination';
	$row[]= 'Depart Date';
	$row[]= 'Return Date';
	$row[]= 'ADT';
	$row[]= 'CHD';
	$row[]= 'INF'; 
	$row[]= 'Supplier'; 
	$row[]= 'Topline';  
	$row[]= 'Penalty';
	$row[]= 'Fare Diff'; 
	$row[]= 'Re-Issuance';
	$row[]= 'SVC MCO';
	$row[]= 'GST'; 
	$row[]= 'Insurance/Others';
	$row[]= 'Breaking Charges'; 
	$row[]= 'Agent';
	$row[]= 'Agent GPM'; 
	$row[]= 'Ticket Status'; 
	$row[]= 'PNR Currency'; 
	$row[]= 'GPM';     
	fputcsv($output,$row); 
	$sql = "SELECT `t1`.`id`,`t1`.`fname`,`t1`.`lname`,`t1`.`email1`,`t1`.`phone1`,`t1`.`book_origin`,`t1`.`book_desti`,`t1`.`dep_date`,`t1`.`ret_date`,`t1`.`cust_type`,`t1`.`book_source`,`t1`.`book_status`,`t1`.`added_by`,`t1`.`added_on`,`t1`.`sale_date`,`t2`.`id` as pnr_id,`t2`.`pnr`, `t2`.`airlines`,`t2`.`adult`,`t2`.`child`,`t2`.`infant`,`t2`.`gst`,`t2`.`topline`,`t2`.`cost`,`t2`.`final_cost`,`t2`.`pnr_cur`,`t2`.`margin`,`t2`.`supplier`,`t2`.`fare_diff`,`t2`.`isuance`,`t2`.`mco`,`t2`.`gds`,`t2`.`insurance`,`t2`.`bank_chrg`,`t2`.`pnr_departure`,`t2`.`pnr_return`,`t2`.`pnr_st`,`t2`.`added_on` as `pnr_added_on`,`t2`.`update_by` as `pnr_update_by`,`t2`.`update_on` as `pnr_update_on`, (SELECT name from tbl_agent WHERE id=`t2`.`agent`)addedby,(SELECT name from tbl_tag WHERE id=`t2`.`supplier`)supplier_name,(SELECT name from tbl_tag WHERE id=`t2`.`pnr_cur`)currency FROM `tbl_docket` as `t1` JOIN `tbl_pspnrinfo` as `t2` ON `t1`.`id`=`t2`.`docket_id` WHERE `t2`.`status`='Close' ";  
	$sql .=" and `t1`.`sale_date` BETWEEN '$start' AND '$end' "; 
	$sql .=" order by `t1`.`sale_date`,`t1`.`id`"; 
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$tid='';   
	while( $myrow = $stmt->fetch(PDO::FETCH_ASSOC))  
	{	 
		$row=array(); 
		$docket="";if($tid!=$myrow['id']){$tid=$myrow['id'];$docket="1";}  
		$row[]= $docket; //'Docket')
		$row[]= substr($myrow['sale_date'],0,4)!='1970'?substr($myrow['sale_date'],0,10):'';     //'Date of sale')
		$row[]= $myrow['id']; //'CRM ID')
		$row[]= $myrow['pnr_id']; //'PNR ID') 
		$row[]= $myrow['pnr'];//'PNR') 
		$row[]= $myrow['airlines']; //'Airlines')
		$row[]= $myrow['addedby']; //'Added By')
		$row[]= strtoupper(substr($myrow['book_origin'],0,3)); //'Origin')
		$row[]= strtoupper(substr($myrow['book_desti'],0,3)); //'Destination')
		$row[]= substr($myrow['pnr_departure'],0,4)!='1970'?substr($myrow['pnr_departure'],0,10):'';   //'Depart Date')
		$row[]= substr($myrow['pnr_return'],0,4)!='0000'?substr($myrow['pnr_return'],0,10):'';  //'Return Date')
		$row[]= $myrow['adult']; //'ADT')
		$row[]= $myrow['child']; //'CHD')
		$row[]= $myrow['infant']; //'INF')
		$row[]= $myrow['supplier_name']; //'Supplier') 
		$row[]= $myrow['topline'];//'Topline')  
		$row[]= $myrow['cost']; //'Ticket Cost')
		$row[]= $myrow['fare_diff']; //'Issuance fees')
		$row[]= $myrow['isuance']; //'MCO charge')
		$row[]= $myrow['mco']; //'GST')
		$row[]= $myrow['gst']; //'Commission') 
		$row[]= $myrow['insurance']; //'Insurance/Others')
		$row[]= $myrow['bank_chrg']; //'Breaking Charges')
		$row[]= $myrow['addedby'];//'Agent 1') 
		$row[]= $myrow['margin']; 
		$ticket_status='Not Sent';if($myrow['pnr_st']=="1"){$ticket_status ="Sent";}
		$row[]= $ticket_status; //'Ticket Status')  
		$row[]= $myrow['currency']; 
		$row[]= $myrow['margin']; 
		fputcsv($output, $row);   
	} 
	fclose($output); 
 
}  

if(isset($_REQUEST['Download_Sale_Master']))
{	 
	$from_date=$requestData["from_date"];
	$to_date=$requestData["to_date"]; 
	$start= date('Y-m-d 00:00:00',strtotime($from_date));   
	$end=date('Y-m-d 23:59:59',strtotime($to_date));   
	$sadmin=$crm->check_higher();  
	if($sadmin==0)
	{ 
		$datediff = strtotime($to_date)- strtotime($from_date);
		$days=round($datediff / (60 * 60 * 24));
		if($days>8)
		{ 
			$start= date("Y-m-d 16:00:00", strtotime("-8 days")); 
			$end=date('Y-m-d 23:59:59',strtotime($to_date));
		}  
	} 
	$filename ="sale_master_". $from_date."_".$to_date.".csv";   
	header('Content-Type: text/csv; charset=utf-8');  
	header('Content-Disposition: attachment; filename='.$filename);  
	$output = fopen("php://output", "w");  
	$row=array(); 
	$row[]= 'Docket';
	$row[]= 'Date of sale';
	$row[]= 'CRM ID';
	$row[]= 'PNR ID'; 
	$row[]= 'PNR'; 
	$row[]= 'Airlines';
	$row[]= 'Added By';
	$row[]= 'Origin';
	$row[]= 'Destination';
	$row[]= 'Depart Date';
	$row[]= 'Return Date';
	$row[]= 'ADT';
	$row[]= 'CHD';
	$row[]= 'INF'; 
	$row[]= 'Supplier'; 
	$row[]= 'Topline';  
	$row[]= 'Ticket Cost';
	$row[]= 'Issuance fees';
	$row[]= 'MCO charge';
	$row[]= 'GST';
	$row[]= 'Commission';
	$row[]= 'Drop Net';
	$row[]= 'Insurance/Others';
	$row[]= 'Breaking Charges'; 
	$row[]= 'Agent';
	$row[]= 'Agent GPM'; 
	$row[]= 'Ticket Status'; 
	$row[]= 'PNR Currency'; 
	$row[]= 'GPM';   
	fputcsv($output,$row); 
	$sql = "SELECT `t1`.`id`,`t1`.`fname`,`t1`.`lname`,`t1`.`email1`,`t1`.`phone1`,`t1`.`book_origin`,`t1`.`book_desti`,`t1`.`dep_date`,`t1`.`ret_date`,`t1`.`cust_type`,`t1`.`book_source`,`t1`.`book_status`,`t1`.`added_by`,`t1`.`added_on`,`t1`.`sale_date`,`t2`.`id` as pnr_id,`t2`.`pnr`,`t2`.`pnr`,`t2`.`airlines`,`t2`.`adult`,`t2`.`child`,`t2`.`infant`,`t2`.`gds`,`t2`.`topline`,`t2`.`cost`,`t2`.`final_cost`,`t2`.`pnr_cur`,`t2`.`margin`,`t2`.`supplier`,`t2`.`mco`,`t2`.`gst`,`t2`.`isuance`,`t2`.`dopnet`,`t2`.`commi`,`t2`.`insurance`,`t2`.`bank_chrg`,`t2`.`pnr_departure`,`t2`.`pnr_return`,`t2`.`pnr_st`,`t2`.`added_on` as `pnr_added_on`,`t2`.`update_by` as `pnr_update_by`,`t2`.`update_on` as `pnr_update_on`,(SELECT name from tbl_agent WHERE id=`t1`.`added_by`)addedby,(SELECT name from tbl_tag WHERE id=`t2`.`supplier`)supplier_name,(SELECT name from tbl_tag WHERE id=`t2`.`pnr_cur`)currency FROM `tbl_docket` as `t1` JOIN `tbl_pnrinfo` as `t2` ON `t1`.`id`=`t2`.`docket_id`  WHERE `t1`.`book_status`='30' ";  
	$sql .=" and `t1`.`sale_date` BETWEEN '$start' AND '$end' "; 
	$sql .=" order by `t1`.`sale_date`,`t1`.`id`"; 
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$tid='';   
	while( $myrow = $stmt->fetch(PDO::FETCH_ASSOC))  
	{	 
		$row=array(); 
		$docket="";if($tid!=$myrow['id']){$tid=$myrow['id'];$docket="1";}  
		$row[]= $docket; //'Docket')
		$row[]= substr($myrow['sale_date'],0,4)!='1970'?substr($myrow['sale_date'],0,10):'';     //'Date of sale')
		$row[]=  $myrow['id']; //'CRM ID')
		$row[]= $myrow['pnr_id']; //'PNR ID') 
		$row[]= $myrow['pnr'];//'PNR') 
		$row[]= $myrow['airlines']; //'Airlines')
		$row[]= $myrow['addedby']; //'Added By')
		$row[]= strtoupper(substr($myrow['book_origin'],0,3)); //'Origin')
		$row[]= strtoupper(substr($myrow['book_desti'],0,3)); //'Destination')
		$row[]= substr($myrow['pnr_departure'],0,4)!='1970'?substr($myrow['pnr_departure'],0,10):'';   //'Depart Date')
		$row[]= substr($myrow['pnr_return'],0,4)!='0000'?substr($myrow['pnr_return'],0,10):'';  //'Return Date')
		$row[]= $myrow['adult']; //'ADT')
		$row[]= $myrow['child']; //'CHD')
		$row[]= $myrow['infant']; //'INF')
		$row[]= $myrow['supplier_name']; //'Supplier') 
		$row[]= $myrow['topline'];//'Topline')  
		$row[]= $myrow['cost']; //'Ticket Cost')
		$row[]= $myrow['isuance']; //'Issuance fees')
		$row[]= $myrow['mco']; //'MCO charge')
		$row[]= $myrow['gst']; //'GST')
		$row[]= $myrow['commi']; //'Commission')
		$row[]= $myrow['dopnet']; //'Drop Net')
		$row[]= $myrow['insurance']; //'Insurance/Others')
		$row[]= $myrow['bank_chrg']; //'Breaking Charges')
		$row[]= $myrow['addedby'];//'Agent 1') 
		$row[]= $myrow['margin']; 
		$ticket_status='Not Sent';if($myrow['pnr_st']=="1"){$ticket_status ="Sent";}
		$row[]= $ticket_status; //'Ticket Status')  
		$row[]= $myrow['currency']; 
		$row[]= $myrow['margin']; 
		fputcsv($output, $row);   
	} 
	fclose($output); 
 
}  
 
 