<?php include('inc/lib.php'); include_once("mail_function.php"); $crm = new CRM_Library();$conn=$crm->conn();extract($_REQUEST);   
require_once("geoplugin.class.php");  
$geoplugin = new geoPlugin();  
$date=date('Y-m-d 00:00:00'); 
$USD=1;
$geoplugin->locate("23.17.255.255");
$CAD=round($geoplugin->currencyConverter,2); 

$geoplugin->locate("49.47.255.255"); 
$INR=round($geoplugin->currencyConverter,2);

if( $INR!=="" && $CAD!=="")
{
	$check="select * from `tbl_rate` where `date`='$date'";
	$check = $conn->prepare($check);
	$check->execute();  
	if($check->rowCount()==0) 
	{
		$data=$conn->query("SELECT *  FROM `tbl_rate` where  `id`='1'")->fetch(PDO::FETCH_ASSOC);
		$USD_DIFF=$data['USD_DIFF'];
		$CAD_DIFF=$data['CAD_DIFF'];
		$INR_DIFF=$data['INR_DIFF']; 
		$USD_FINAL=round(($USD+$USD_DIFF),2);
		$CAD_FINAL=round(($CAD+$CAD_DIFF),2);
		$INR_FINAL=round(($INR+$INR_DIFF),2); 
	    $query="INSERT INTO `tbl_rate` (`date`, `USD`,`CAD`,`INR`,`USD_DIFF`,`CAD_DIFF`,`INR_DIFF`,`USD_FINAL`,`CAD_FINAL`,`INR_FINAL`) VALUES ('$date', '$USD', '$CAD', '$INR', '$USD_DIFF', '$CAD_DIFF', '$INR_DIFF', '$USD_FINAL', '$CAD_FINAL', '$INR_FINAL')"; 		$statement =$conn->prepare($query);
	    $statement->execute();   
	} 
}



 ?>