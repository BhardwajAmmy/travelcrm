<?php  include('inc/lib.php'); $crm = new CRM_Library();extract($_REQUEST);$conn=$crm->conn();   
$created=date('Y-m-d H:i:s'); 

if(isset($_SESSION['break_id']))
{ 
   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['break_id']."'")->fetch(PDO::FETCH_ASSOC);  
   $start_date =new DateTime($data['s_start']);
   $since_start = $start_date->diff(new DateTime($created));	
   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s;  
   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['break_id']."'");
   $statement->execute(); 
   unset($_SESSION["break_id"]);
}						 
if(isset($_SESSION['login_id']))
{
   $data = $conn->query("select * from `tbl_userlog` where `id`='".$_SESSION['login_id']."'")->fetch(PDO::FETCH_ASSOC);  
   $start_date =new DateTime($data['s_start']);
   $since_start = $start_date->diff(new DateTime($created));	
   $total= $since_start->h.':'.$since_start->i.':'.$since_start->s; 
   $statement =$conn->prepare("update `tbl_userlog` set `s_end`='$created',`total`='$total' where `id`='".$_SESSION['login_id']."'");
   $statement->execute();  
   unset($_SESSION["login_id"]);
} 	 
session_destroy();
header("location:index.php");