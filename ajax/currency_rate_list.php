<?php include('../inc/lib.php'); $crm = new CRM_Library();extract($_REQUEST);$crm->auth();$conn=$crm->conn();   
$requestData= $_REQUEST;
$columns = array(   
	0 =>'date'
);


$sql="SELECT * FROM `tbl_rate`  where `id`!='0'";
$check = $conn->prepare($sql);
$check->execute();
$totalData=$check->rowCount();   
$sql="SELECT * FROM `tbl_rate` where  `id`!='0'"; 
if( !empty($requestData['search']['value']) )
 {   
	    $sql.=" AND ( ";
		$sql.="`id`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `date`  LIKE '%".$requestData['search']['value']."%'"; 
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
	$nestedData[] =substr($row['date'],0,10);  
	$nestedData[] =$row['USD']; 
	$nestedData[] =$row['CAD']; 
	$nestedData[] =$row['INR'];
	$nestedData[] =$row['USD_DIFF']; 
	$nestedData[] =$row['CAD_DIFF']; 
	$nestedData[] =$row['INR_DIFF'];
	$nestedData[] =$row['USD_FINAL']; 
	$nestedData[] =$row['CAD_FINAL']; 
	$nestedData[] =$row['INR_FINAL']; 
	$data[] = $nestedData; 
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 

?>

