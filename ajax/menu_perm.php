<?php  include('../inc/lib.php');$crm = new CRM_Library();$crm->auth();$conn=$crm->conn();extract($_REQUEST);
$ID= $_REQUEST['ID']; 

$data="<div class='row'>";  
$tag=$conn->query("SELECT id,name FROM tbl_menu where idm='0' and del_status='0' order by ord asc");
while($row= $tag->fetch(PDO::FETCH_ASSOC)) 
{ 
	$data = $data . "<div class='col-sm-6'><fieldset class='content-group mt-15 pl-20 pr-20'>"; 
	$query="select id from tbl_perm where uf=2 and idm='$row[id]' and iduf='$ID'";
	$check = $conn->prepare($query);
	$check->execute();  
	if($check->rowCount()>0) 
	{
	$data = $data . "<legend class='text-bold'><label><input class='form-check-input' checked='' onclick='updateperm(".$ID.",".$row['id'].",2);'  type='checkbox'> $row[name] </label> </legend>";
	}
	else
	{
	$data = $data . "<legend class='text-bold'><label><input class='form-check-input' onclick='updateperm(".$ID.",".$row['id'].",2);'  type='checkbox'> $row[name] </label> </legend>";
	}
	$data = $data . "<div class='row'>";
	$query1=$conn->query("SELECT id,name FROM tbl_menu where idm='$row[id]' and del_status='0' order by ord asc");
	while($row1= $query1->fetch(PDO::FETCH_ASSOC)) 
	{ 
	$data = $data ."<div class='col-lg-4'>";  
	$query="select id from tbl_perm where uf=2 and idm='$row1[id]' and iduf='$ID'";
	$check = $conn->prepare($query);
	$check->execute();  
	if($check->rowCount()>0) 
	{
	$data = $data . "<label><input class='form-check-input' checked='' onclick='updateperm(".$ID.",".$row1['id'].",2);'  type='checkbox'> $row1[name] </label>"; 
	}
	else
	{
	$data = $data . "<label><input class='form-check-input' onclick='updateperm(".$ID.",".$row1['id'].",2);'  type='checkbox'> $row1[name] </label> ";
	}
	$data = $data ."</div>";
	}
	$data = $data ."</div></div>";
	$data = $data ."</fieldset>";
}

echo $data.='</div>';

?> 