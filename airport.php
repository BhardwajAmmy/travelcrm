<?php include('inc/lib.php'); $crm = new CRM_Library(); $conn=$crm->conn(); 
$request = $_POST["query"];
$tag=$conn->query("SELECT * FROM tbl_airport WHERE code LIKE '%".$request."%' or cityName LIKE '%".$request."%' order by code, name");
$data = array();
while($tag_row = $tag->fetch(PDO::FETCH_ASSOC))
{
  $data[] = $tag_row['code']." - ".$tag_row['cityName'].", ".$tag_row['name'];  
}
echo json_encode($data);
?>
