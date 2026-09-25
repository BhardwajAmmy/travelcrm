<?php  include('../inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();$requestData= $_REQUEST;
$columns = array(  
	0 =>'id', 
	1 =>'name', 
	2 =>'name', 
	3 =>'name',  
	4 =>'name',
	5 =>'id',  
	6 =>'id',  
);

$sql="SELECT * FROM `tbl_menu` where `del_status`='0'";
if( !empty($requestData['uf'])){if($requestData['uf']==1){$sql.=" and `idm`='0'";}else{$sql.=" and `idm`!='0'";}} 
if( !empty($requestData['idm'])){ $sql.=" and `idm`='".$requestData['idm']."'"; } 
$totalData=$totalFiltered=$conn->query($sql)->rowCount();  

$sql="SELECT *,(SELECT name from tbl_menu as t2 WHERE t2.id=t1.idm)primarym,(SELECT name from tbl_agent WHERE id=added_by)admin FROM `tbl_menu` as t1 where `del_status`='0' ";
if( !empty($requestData['uf'])){ if($requestData['uf']==1){$sql.=" and `idm`='0'";}else{$sql.=" and `idm`!='0'";}}  
if( !empty($requestData['idm'])){ $sql.=" and `idm`='".$requestData['idm']."'"; } 
if( !empty($requestData['search']['value']) )
{   
	    $sql.=" AND ( ";
		$sql.="`id`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `name`  LIKE '%".$requestData['search']['value']."%'"; 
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
	if($requestData['uf']==1)
	{
		$nestedData[] =$row['name'];  
		$nestedData[] =$row['page']; 
		$nestedData[] =$row['ord']; 
		$nestedData[] =$row['icon']; 
		$nestedData[] =$row['admin'];   
	}
	else
	{
		$nestedData[] =$row['primarym']; 
		$nestedData[] =$row['name'];   
		$nestedData[] =$row['page']; 
		$nestedData[] =$row['ord'];  
		$nestedData[] =$row['admin'];   
	}
	
	$action='<div style="width:80px;">'; 
	$action.='<ul class="action">'; 
	$action.='<li class="edit"> <a href="manu_list.php?uf='.$requestData['uf'].'&idm='.base64_encode($row['id']).'"><span class="iconbg bg-light-success"><i class="fa-regular fa-pen-to-square"></i></span></a></li>';
	$action.='<li class="delete"><a href="#" onclick="Del('.$row['id'].')"><span class="iconbg bg-light-danger"><i class="fa-solid fa-trash-can"></i></span></a></li>'; 
    $action.='</ul>'; 
	$action.='</div>';  
	$nestedData[] =$action;	 
	$data[] = $nestedData; 
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 

?>
