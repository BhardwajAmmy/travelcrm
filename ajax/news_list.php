<?php  include('../inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();$requestData= $_REQUEST;
$columns = array(0 =>'id', 1 =>'id');  
$sql="SELECT * FROM `tbl_news` where `del`='0' and `news_type`='".$requestData['uf']."'"; 
$totalData=$totalFiltered=$conn->query($sql)->rowCount();  
 
 
$sql = "SELECT DISTINCT CAST( updated_on AS DATE) as updated_on  FROM `tbl_news` where `del`='0' and `news_type`='".$requestData['uf']."'";  
if(!empty($requestData['search']['value']) )
 {   
	    $sql.=" AND ( ";
		$sql.="`id`  LIKE '%".$requestData['search']['value']."%'";
		$sql.=" or `news_title`  LIKE '%".$requestData['search']['value']."%'"; 
		$sql.=")"; 
}
$sql.=" ORDER BY `updated_on` DESC LIMIT 0,100 ";
$stmt = $conn->prepare($sql);
$stmt->execute(); 
$data = array();
while( $row = $stmt->fetch(PDO::FETCH_ASSOC)) 
 {  
	 $nestedData=array();  
	 $nestedData[] =substr($row['updated_on'],0,10);   
	 $news_data='<table class="table bordered-table mb-0 text-center" width="100%">'; 
	 $news_data.='<tbody>'; 
	 
	 $news_query=" SELECT *,(SELECT name from tbl_agent WHERE id=added_by)admin  FROM `tbl_news` where CAST( updated_on AS DATE)='".$row['updated_on']."' and `news_type`='".$requestData['uf']."' ORDER BY `updated_on` DESC";
	 $news_query = $conn->prepare($news_query);
	 $news_query->execute();  
	 $sr=1;
	  while( $news_row = $news_query->fetch(PDO::FETCH_ASSOC)) 
	 { 
		$news_data.='<tr>';
		$news_data.="<td align='left'><a  data-bs-toggle='modal' data-bs-target='#modal_theme_primary'>";
		$news_data.="<button class='btn btn-outline-primary btn-sm' title='".$news_row['news_title']."' title='Permisssion' onclick='Setting(".$news_row['id'].",\"".$news_row['news_title']."\")'>";
		$news_data.=$news_row['news_title']."</button></a></td>";
		$news_data.='<td width="100px">'.$news_row['admin'].'</td>';
		if($news_row['pdf_link']!='') 
		{ 
		
		$action='<div style="width:80px;">'; 
		$action.='<ul class="action">'; 
		$action.='<li class=""> <a href="PDF/'.$news_row['pdf_link'].'" target="_blank"><span class="iconbg bg-warning"><i class="fa fa-file-pdf"></i></span></a></li>'; 
		$action.='</ul>'; 
		$action.='</div>'; 
		
		
		$news_data.='<td width="100px">'.$action.'</td>';
		}
		else
		{
		$news_data.='<td width="100px"></td>';
		} 
		$check=$conn->prepare("SELECT id FROM `tbl_perm` WHERE `idm`='$_SESSION[id]' AND uf=1 and iduf in(9,10,15,17,18)");
 		$check->execute(); 
		if($check->rowCount()>0)
		{
		
		
		$action='<div style="width:80px;">'; 
		$action.='<ul class="action">'; 
		$action.='<li class="edit"> <a href="edit_news.php?id='.base64_encode($news_row['id']).'"><span class="iconbg bg-light-success"><i class="fa-regular fa-pen-to-square"></i></span></a></li>';
		$action.=' <li class="delete"><a href="#" onclick="Del('.$news_row['id'].')"><span class="iconbg bg-light-danger"><i class="fa-solid fa-trash-can"></i></span></a></li>';
		$action.='</ul>'; 
		$action.='</div>';  
	
		$news_data.='<td width="80px">'.$action.'</td>';
		} 
        $news_data.='</tr>';
     	$sr++;
	 } 
	 
     $news_data.='</tbody></table>'; 
	$nestedData[] =$news_data; 
	$data[] = $nestedData;
}
$json_data=array("draw"=> intval( $requestData['draw'] ),"recordsTotal"=> intval( $totalData ),"recordsFiltered" => intval( $totalFiltered ),"data"=> $data);
echo json_encode($json_data); 



?>

