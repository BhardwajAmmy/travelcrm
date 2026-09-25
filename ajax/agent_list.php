<?php include('../inc/lib.php'); $crm = new CRM_Library();extract($_REQUEST);$crm->auth();$conn=$crm->conn();   
$requestData= $_REQUEST;
$columns = array(   
	0 =>'id', 
	1 =>'name', 
	2 =>'email', 
	3 =>'phone',  
	4 =>'id',  
	5 =>'id'  
);


$sql="SELECT * FROM `tbl_agent`  where `del_status`='0' and `id`!='1'";
$check = $conn->prepare($sql);
$check->execute();
$totalData=$check->rowCount();  



$sql="SELECT *,(SELECT name from tbl_agent as t1 WHERE t1.id=tbl_agent.added_by)admin,(SELECT GROUP_CONCAT(name) from tbl_tag WHERE tbl_tag.id in(SELECT iduf FROM `tbl_perm` WHERE `idm`=`tbl_agent`.`id` AND `uf`='1'))pos FROM `tbl_agent` where `del_status`='0' and `id`!='1'"; 
if( !empty($requestData['search']['value']) )
 {   
	    $sql.=" AND ( ";
		$sql.="`id`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `name`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `email`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `email`  LIKE '%".$requestData['search']['value']."%'"; 
		$sql.=")"; 
}

$check = $conn->prepare($sql);
$check->execute();
$totalFiltered=$check->rowCount();   

$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."  LIMIT ".$requestData['start']." ,".$requestData['length']."";
$stmt = $crm->conn()->prepare($sql);
$stmt->execute();  
$data = array();
while( $row = $stmt->fetch(PDO::FETCH_ASSOC))
 {         			  
	$nestedData=array();  
	$nestedData[] =$row['id']; 
	$nestedData[] =$row['name'];  
	$nestedData[] =$row['email']; 
	$nestedData[] =$row['mobile']; 
	$position='';
	if(!empty($row['pos']))
	{
		$pos=explode(",",$row['pos']);
		$position.='<div class="target-content"><div class="common-box"><ul class="common-flex">';
		foreach($pos as $p)
		{
		$position.='<li><span class=" badge badge-light-info">'.$p.'</span></li>';
		}                
		$position.=' </ul></div></div>';
	} 	
	$nestedData[] =$position; 
	$nestedData[] =$row['admin'];   
    $action='<div style="width:80px;">'; 
	$action.='<ul class="action">'; 
	$action.='<li class="edit"> <a href="edit_agent.php?id='.base64_encode($row['id']).'"><span class="iconbg bg-light-success"><i class="fa-regular fa-pen-to-square"></i></span></a></li>';
	$action.=' <li class="delete"><a href="#" onclick="Del('.$row['id'].')"><span class="iconbg bg-light-danger"><i class="fa-solid fa-trash-can"></i></span></a></li>';  
    $action.='</ul>'; 
	$action.='</div>'; 
	$nestedData[] =$action;	 
	$data[] = $nestedData; 
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 

?>

