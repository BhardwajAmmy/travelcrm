<?php  include('../inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();$requestData= $_REQUEST;
$columns = array(  
	0 =>'sale_date', 
	1 =>'added_on', 
	2 =>'lname', 
	3 =>'email',  
	4 =>'mobile',
	5 =>'id',  
	6 =>'id', 
	7 =>'id',  
	8 =>'id',  
	9 =>'id',  
	10 =>'id',  
	11 =>'id',   
);

$sql = "SELECT t1.id FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!=''";
 if(!empty($requestData['from_date'])){$sql.=" and t1.`sale_date` >='".$requestData['from_date']." 00:00:00'";}
 if(!empty($requestData['to_date'])){$sql.=" and t1.`sale_date` <='".$requestData['to_date']." 23:59:59'";}  
$totalData=$totalFiltered=$conn->query($sql)->rowCount();  
$sql = "SELECT `t1`.`id`,`t1`.`fname`,`t1`.`lname`,`t1`.`email1`,`t1`.`phone1`,`t1`.`book_origin`,`t1`.`book_desti`,`t1`.`dep_date`,`t1`.`ret_date`,`t1`.`cust_type`,`t1`.`book_source`,`t1`.`book_status`,`t1`.`added_by`,`t1`.`added_on`,`t1`.`sale_date`,`t2`.`docket_id` as pnr_id,`t2`.`pnr`,`t2`.`pnr`,`t2`.`airlines`,`t2`.`adult`,`t2`.`child`,`t2`.`infant`,`t2`.`gds`,`t2`.`topline`,`t2`.`cost`,`t2`.`final_cost`,`t2`.`pnr_cur`,`t2`.`margin`,`t2`.`supplier`,`t2`.`mco`,`t2`.`gst`,`t2`.`isuance`,`t2`.`dopnet`,`t2`.`commi`,`t2`.`insurance`,`t2`.`bank_chrg`,`t2`.`pnr_departure`,`t2`.`pnr_return`,`t2`.`pnr_st`,`t2`.`added_on` as `pnr_added_on`,`t2`.`update_by` as `pnr_update_by`,`t2`.`update_on` as `pnr_update_on`,
(SELECT name from tbl_agent WHERE id=`t1`.`added_by`)admin,(SELECT name from tbl_tag WHERE id=`t2`.`supplier`)supplier_name  FROM `tbl_docket` as `t1` JOIN `tbl_pnrinfo` as `t2` ON `t1`.`id`=`t2`.`docket_id`  WHERE `t1`.`book_status`='30'"; 
if(!empty($requestData['from_date'])){$sql.=" and t1.`sale_date` >='".$requestData['from_date']." 00:00:00'";}
if(!empty($requestData['to_date'])){$sql.=" and t1.`sale_date` <='".$requestData['to_date']." 23:59:59'";}    
    $sql.=" ORDER BY `t1`.`sale_date` DESC  ";  
$stmt = $conn->prepare($sql);
$stmt->execute();   
$data = array();
while( $row = $stmt->fetch(PDO::FETCH_ASSOC)) 
 {    			  
	//$by=mysqli_fetch_assoc(mysqli_query($conn,"select name,(SELECT name FROM tbl_tag where id in (SELECT iduf from tbl_perm WHERE idm='".$row['added_by']."' AND iduf in(67,68) and uf=1) limit 0,1)process from tbl_agent where id='".$row['added_by']."'")); 
	//$sup=mysqli_fetch_assoc(mysqli_query($conn,"select name from tbl_tag where id='".$row['supplier']."'")); 
 	$nestedData=array();  
	$nestedData[] =$row['id']; 
	$nestedData[] =substr($row['sale_date'],0,4)!="0000"?substr($row['sale_date'],0,10):''; 
	$nestedData[] =$row['airlines']; 
	$nestedData[] =$row['admin'];  
	$nestedData[] =substr($row['book_origin'],0,3); 
	$nestedData[] =substr($row['book_desti'],0,3);  
	$nestedData[] =substr($row['dep_date'],0,4)!="0000"?substr($row['dep_date'],0,10):'';  
	$nestedData[] =substr($row['ret_date'],0,4)!="1970"?substr($row['ret_date'],0,10):'';  
	$nestedData[] =$row['adult'];  
	$nestedData[] =$row['child'];  
	$nestedData[] =$row['infant'];  
	$nestedData[] =$row['supplier_name'];  
    $nestedData[] =$row['margin'];   
	$data[] = $nestedData; 
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 

?>
