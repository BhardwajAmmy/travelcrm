<?php  include('../inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();$requestData= $_REQUEST;
$columns = array(  
	0 =>'added_on', 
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
$form_date=date('Y-m-d 00:00:00');
$upto_date=date('Y-m-d 23:59:59', strtotime('+7 days')); 
$sql="SELECT * FROM `tbl_docket`  where `del_status`='0' and `book_status`='30'"; 
if($crm->check_higher()==0){$sql.=" and `added_by`='".$_SESSION['id']."'";}  
$sql.=" and `id` in (select docket_id from tbl_pnrinfo where pnr_departure>='$form_date' and pnr_departure<='$upto_date')"; 

$totalData=$totalFiltered=$conn->query($sql)->rowCount();   
 
$sql = "SELECT *,(SELECT name from tbl_agent WHERE id=`tbl_docket`.`added_by`)admin,(SELECT name from tbl_tag WHERE id=`tbl_docket`.`book_status`)book_st,(SELECT GROUP_CONCAT(pnr) from tbl_pnrinfo WHERE tbl_pnrinfo.docket_id=tbl_docket.id )pnrs FROM `tbl_docket`  where `del_status`='0' and `book_status`='30'"; 
if($crm->check_higher()==0){$sql.=" and `added_by`='".$_SESSION['id']."'";}  
$sql.=" and `id` in (select docket_id from tbl_pnrinfo where pnr_departure>='$form_date' and pnr_departure<='$upto_date')"; 
if(!empty($requestData['fname'])){$sql.=" and `fname`  LIKE '%".$requestData['fname']."%'";}  
if(!empty($requestData['lname'])){$sql.=" and `lname`  LIKE '%".$requestData['lname']."%'";} 
if(!empty($requestData['email'])){$sql.=" and (`email1`  LIKE '%".$requestData['email']."%' or `email2`  LIKE '%".$requestData['email']."%' )";} 
if(!empty($requestData['phone'])){$sql.=" and (`phone1`  LIKE '%".$requestData['phone']."%' or `phone2`  LIKE '%".$requestData['phone']."%' or `phone3`  LIKE '%".$requestData['phone']."%')";} 
if(!empty($requestData['dep_date'])){$sql.=" and `dep_date`  LIKE '".$requestData['dep_date']." 00:00:00'";} 
if(!empty($requestData['ret_date'])){$sql.=" and `ret_date`  LIKE '".$requestData['ret_date']." 00:00:00'";} 
if(!empty($requestData['docket_id'])){$sql.=" and `id`='".$requestData['docket_id']."'";} 
if(!empty($requestData['pnr'])){$sql.="and `id` in (select docket_id from tbl_pnrinfo where `pnr` LIKE '%".$requestData['pnr']."%')";} 
if(!empty($requestData['book_status'])){$sql.=" and `book_status`='".$requestData['book_status']."'";}  
if(!empty($requestData['created_from'])){$sql.=" and `added_on` >='".$requestData['created_from']." 00:00:00'";}
if(!empty($requestData['created_upto'])){$sql.=" and `added_on` <='".$requestData['created_upto']." 23:59:59'";} 
if( !empty($requestData['search']['value']) )
 {   
	    $sql.=" AND ( ";
		$sql.="`id`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `fname`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `phone1`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `email1`  LIKE '%".$requestData['search']['value']."%'"; 
		$sql.=")"; 
}

$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."  LIMIT ".$requestData['start']." ,".$requestData['length']."   "; 
 
$stmt = $conn->prepare($sql);
$stmt->execute();   
$data = array();
while( $row = $stmt->fetch(PDO::FETCH_ASSOC)) 
 {    			  
	$nestedData=array();  
	$nestedData[] =$row['id']; 
	$nestedData[] =substr($row['added_on'],0,4)!="0000"?substr($row['added_on'],0,10):'';  
	$nestedData[] =$row['fname']. " ".$row['lname']; 
	$nestedData[] =$row['phone1']; 
	$nestedData[] =$row['email1']; 
	$nestedData[] =$row['book_origin']; 
	$nestedData[] =$row['book_desti']; 
	$nestedData[] =substr($row['dep_date'],0,4)!="0000"?substr($row['dep_date'],0,10):'';  
	$nestedData[] =substr($row['ret_date'],0,4)!="0000"?substr($row['ret_date'],0,10):'';  
	$nestedData[] =$row['pnrs'];  
	$nestedData[] =$row['admin']; 
	

	$status='<ul class="action" style="width:65px;"><li>';  
	if($row['book_status']=='30'){$status.='<button class="btn btn-outline-success btn-sm px-1 py-1">'.$row['book_st'].'</button>';}
	elseif($row['book_status']=='31'){$status.='<button class="btn btn-outline-warning btn-sm px-1 py-1">'.$row['book_st'].'</button>';}
	elseif($row['book_status']=='32'){$status.='<button class="btn btn-outline-danger btn-sm px-1 py-1">'.$row['book_st'].'</button>';}
	elseif($row['book_status']=='33'){$status.='<button class="btn btn-outline-primary btn-sm px-1 py-1">'.$row['book_st'].'</button>';}  
	else{$status.='<button class="btn btn-outline-info btn-sm px-1 py-1">'.$row['book_st'].'</button>';}  
	$nestedData[] ='<div>'.$status.'</div>';  
	
	$action='<div style="width:115px;">'; 
	$action.='<ul class="action">'; 
	$action.='<li class="v"> <a href="view_docket.php?id='.base64_encode($row['id']).'"><span class="iconbg bg-light-primary"><i class="fa fa-eye text-primary"></i></span></a></li>';
	$action.='<li class="e"> <a href="edit_docket.php?uf=0&id='.base64_encode($row['id']).'"><span class="iconbg bg-light-success"><i class="fa-regular fa-pen-to-square text-success"></i></span></a></li>';
	if($crm->check_higher()>0)
	{
		$action.='<li class="d"><a href="#" onclick="Del('.$row['id'].')"><span class="iconbg bg-light-danger"><i class="fa-solid fa-trash-can text-danger"></i></span></a></li>'; 
	}
	 $action.='</ul>'; 
	$action.='</div>'; 
	$nestedData[] =$action;	 
	$data[] = $nestedData; 
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 

?>
 