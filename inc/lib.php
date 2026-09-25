<?php session_start();ob_start(); include('config.php'); date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class CRM_Library
{    
	public function conn() 
    { 
        $dsn = "mysql:host=".SERVER.";dbname=".DB.";charset=utf8mb4"; 
		$options = [
			PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES   => false,
		]; 
		try {
			$pdo = new PDO($dsn, USER, PASS, $options);
			return $pdo;
		} catch (PDOException $e) {
			echo "Database connection failed: " . $e->getMessage();
			return null;
		} 
	}
	
	public function auth()
    {   
		 if(!isset($_SESSION['id'])){header('location:index.php'); $this->alert_danger('Session Timeout!! Login Again!'); die();} 
		
	}
	
	public function check_higher()
    {   
		 $stmt=$this->conn()->prepare("SELECT id FROM `tbl_perm` WHERE `idm`='".$_SESSION['id']."' AND `uf`=1 and `iduf` in(SELECT `iduf` FROM `tbl_perm` WHERE `uf` ='3')");
		 $stmt->execute();
		 $count=$stmt->rowCount();
		 return $count; 
	} 
	
	public function check_costing_update()
    {   
		 $stmt=$this->conn()->prepare("SELECT id FROM `tbl_perm` WHERE `idm`='".$_SESSION['id']."' AND `uf`=1 and `iduf` in(SELECT `iduf` FROM `tbl_perm` WHERE `uf` ='4')");
		 $stmt->execute();
		 $count=$stmt->rowCount();
		 return $count; 
	} 
	
	public function get_user($id)
    {   
		 $data = $this->conn()->query("select * from `tbl_agent` where `id`='$id'")->fetch(PDO::FETCH_ASSOC); 
		 return $data;
	}	 
	public function get_head($title)
    {  
	    
		$txt='<!doctype html><html lang="en"><head>';	 
		$txt.='<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';	 
		$txt.='<meta http-equiv="X-UA-Compatible" content="IE=edge">';	 
		$txt.='<meta name="viewport" content="width=device-width, initial-scale=1.0">';	  
		$txt.='<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">';	 
		$txt.='<link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">';	 
	    $txt.='<title>'.$title.'</title>'; 
		$txt.='<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">';	 
		$txt.='<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/fontawesome.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/icofont.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/themify.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/flag-icon.css">';	  
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/feather-icon.css">';	  
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/slick.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/slick-theme.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/scrollbar.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/animate.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/jquery.dataTables.css">';	 
    	$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/dataTables.bootstrap5.css">'; 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/select.bootstrap5.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/bootstrap.css">';	  
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/style.css">';	 
		$txt.='<link id="color" rel="stylesheet" href="assets/css/color-1.css" media="screen">';	  
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/responsive.css">';	 
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/custom-style.css">';	 
		$txt.='<link rel="stylesheet" href="assets/select2/css/select2.min.css" />';	
		$txt.='<link rel="stylesheet" href="assets/select2/css/select2-bootstrap-5-theme.min.css" /> ';	
		$txt.='<link rel="stylesheet" type="text/css" href="assets/css/vendors/flatpickr/flatpickr.min.css">';	 
		$txt.='</head>';	 
	    echo $txt;  
	}	
	public function get_sidebar()
    { 
	    ?> 
        <div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
          <div>
            <div class="logo-wrapper"><a href="dashboard.php">
            <img class="img-fluid for-light" style="max-width:180px" src="assets/images/logo/omaha-fares.png" alt="">
            <img class="img-fluid for-dark" style="max-width:180px" src="assets/images/logo/omaha-fares.png" alt=""></a>
              <div class="back-btn"><i class="fa-solid fa-angle-left"></i></div>
              <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
            </div>
            <div class="logo-icon-wrapper"><a href="dashboard.php"><img class="img-fluid" style="max-width:45px"   src="assets/images/logo/omaha-fares.png" alt=""></a></div>
            <nav class="sidebar-main">
              <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
              <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                  <li class="back-btn"><a href="dashboard.php"><img class="img-fluid" style="max-width:45px" src="assets/images/logo/omaha-fares.png" alt=""></a>
                    <div class="mobile-back text-end"><span>Back</span><i class="fa-solid fa-angle-right ps-2" aria-hidden="true"></i></div>
                  </li>
                  
                  <?php
				     $sidebar=''; 
					// $sidebar.='<li class="pin-title sidebar-main-title"><div><h6>Pinned</h6></div></li>';
				     $primary = $this->conn()->prepare("select id,name,page,icon from tbl_menu WHERE idm=0 and del_status=0 and id in(SELECT idm from tbl_perm WHERE uf=2 and iduf in(SELECT iduf from tbl_perm WHERE uf=1 AND idm='".$_SESSION['id']."')) ORDER BY ord asc");
			         $primary->execute(); 
			         while( $primary_row = $primary->fetch(PDO::FETCH_ASSOC)) 
					 {  
							$secondary= $this->conn()->prepare("select id,name,page,icon from tbl_menu WHERE idm='".$primary_row['id']."' and del_status=0 and id in(SELECT idm from tbl_perm WHERE uf=2 and iduf in(SELECT iduf from tbl_perm WHERE uf=1 AND idm='".$_SESSION['id']."')) ORDER BY ord asc"); 
							$secondary->execute(); 
							if($secondary->rowCount()>0)
							{ 	 
								$sidebar.='<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i>';
								$sidebar.=' <a class="sidebar-link sidebar-title" href="#">';
								$sidebar.='<svg class="stroke-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.=' <svg class="fill-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.=' <span class="lan_new-'.$primary_row['id'].'">'.$primary_row['name'].'</span>';
								$sidebar.=' </a>';
								$secondary->execute();
								$sidebar.='<ul class="sidebar-submenu">';
								while($secondary_row= $secondary->fetch(PDO::FETCH_ASSOC))
								{
								$sidebar.='<li> <a href="'.$secondary_row['page'].'"><i class="bi bi-arrow-right-short"></i>'.$secondary_row['name'].'</a> </li>'; 
								} 
								$sidebar.='</ul></li> ';  
							}
							elseif($primary_row['id']==21)
							{ 
								$sidebar.='<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i>';
								$sidebar.='<a class="sidebar-link sidebar-title link-nav b-l-warning b-r-warning border-4 " href="'.$primary_row['page'].'" style="background: #eebf5f1c;">';
								$sidebar.='<svg class="stroke-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.='<svg class="fill-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg><span class="text-warning">'.$primary_row['name'].'</span>';
								$sidebar.='</a></li>'; 
							}
							elseif($primary_row['id']==22)
							{ 
								$sidebar.='<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i>';
								$sidebar.='<a class="sidebar-link sidebar-title link-nav b-l-success  b-r-success border-4" href="'.$primary_row['page'].'" style="background: #65c15c24;">';
								$sidebar.='<svg class="stroke-icon text-success"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.='<svg class="fill-icon text-success"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg><span class="text-success">'.$primary_row['name'].'</span>';
								$sidebar.='</a></li>'; 
							}
							elseif($primary_row['id']==23)
							{ 
								$sidebar.='<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i>';
								$sidebar.='<a class="sidebar-link sidebar-title link-nav b-l-danger  b-r-danger border-4" href="'.$primary_row['page'].'" style="background: #fc564a17;">';
								$sidebar.='<svg class="stroke-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.='<svg class="fill-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg><span class="text-danger">'.$primary_row['name'].'</span>';
								$sidebar.='</a></li>'; 
							}
							else
							{
								$sidebar.='<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i>';
								$sidebar.='<a class="sidebar-link sidebar-title link-nav" href="'.$primary_row['page'].'">';
								$sidebar.='<svg class="stroke-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg>';
								$sidebar.='<svg class="fill-icon"><use href="assets/svg/icon-sprite.svg#'.$primary_row['icon'].'"></use></svg><span>'.$primary_row['name'].'</span>';
								$sidebar.='</a></li>'; 
							} 
			
					} 
					echo $sidebar;
				  ?>  
                </ul>
              </div>
              <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
            </nav>
          </div>
        </div>
        
        <?php
	}	
	public function get_header()
    {  
	     $user=$this->get_user($_SESSION['id']);
		?><div class="page-header">
  <div class="header-wrapper row m-0">
    <form class="form-inline search-full col" action="search_docket.php" method="get">
      <div class="form-group w-100">
        <div class="Typeahead Typeahead--twitterUsers">
          <div class="u-posRelative">
            <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Anything Here..." name="q" title="" autofocus>
            <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div>
            <i class="close-search" data-feather="x"></i> </div>
          <div class="Typeahead-menu"></div>
        </div>
      </div>
    </form>
    <div class="header-logo-wrapper col-auto p-0">
      <div class="logo-wrapper"><a href="dashboard.php"> <img  class="img-fluid for-light" style="max-width:180px;" src="assets/images/logo/omaha-fares.png" alt=""> <img class="img-fluid for-dark" style="max-width:180px;"  src="assets/images/logo/omaha-fares.png" alt=""></a></div>
      <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i></div>
    </div>
    <div class="left-header col-8 p-0">
    <div class="row" style="margin-left: 0;margin-right: 0;margin-bottom: 0;max-width:100%">
          <div class="col-1" style="background-color: red;color: #fff;height: 28px;vertical-align: middle !important;line-height: 30px;font-weight: 700;">UPDATES</div>
          <div class="col-11" style="border: 2px solid #fff;">
            <marquee onmouseover="this.stop();" onmouseout="this.start();" behavior="scroll" direction="left">
            <?php $sr=1;
               $stmt = $this->conn()->prepare("SELECT id,news_title FROM `tbl_news` ORDER BY `tbl_news`.`updated_on` DESC LIMIT 0,5");
			  $stmt->execute(); 
			  while( $row = $stmt->fetch(PDO::FETCH_ASSOC))
         { 
             //echo '<span class="sr_n">'.$sr.'.</span> <img src="assets/images/giftools.gif" alt="gif"> ' .$row['news_title']; 
			  echo '<img  src="assets/images/giftools.gif" alt="gif"> ' .$row['news_title'].'<span style="margin-right:20px;"></span>'; 
            $sr++;
         } 
         ?>
            </marquee>
          </div>
        </div>
        
      <!--<div class="notification-slider"> 
       
       <?php   
			  $stmt = $this->conn()->prepare("SELECT id,news_title FROM `tbl_news` ORDER BY `tbl_news`.`updated_on` DESC LIMIT 0,5");
			  $stmt->execute(); 
			  while( $row = $stmt->fetch(PDO::FETCH_ASSOC))
 				{?> 
        <div class="d-flex h-100"><img src="assets/images/giftools.gif" alt="gif">
          <h6 class="mb-0 f-w-400"><span class="f-light"><?php echo $row['news_title'];?></span></h6>
          <a class="ms-1" href="#" target="_blank">View More.. !</a> </div>
          <?php }?>
      </div>-->
    </div>
    <div class="nav-right col-4 pull-right right-header p-0 ms-auto">
      <ul class="nav-menus">
        <li class="onhover-dropdown">
          <div class="notification-box">
            <svg>
              <use href="assets/svg/icon-sprite.svg#clock"> <span id="in_time"> <?php echo date('H:i:s A');?></span></use>
            </svg>
           
          </div>
          <div class="onhover-show-div notification-dropdown" >  
          <ul id="other_time"></ul> 
           </div>
        </li>
        <li> <span class="header-search">
          <svg>
            <use href="assets/svg/icon-sprite.svg#search"></use>
          </svg>
          </span></li>
        <li class="onhover-dropdown">
          <div class="notification-box">
            <svg>
              <use href="assets/svg/icon-sprite.svg#notification"></use>
            </svg>
            <span class="badge rounded-pill badge-success">0 </span> </div>
          <div class="onhover-show-div notification-dropdown">
            <h6 class="f-18 mb-0 dropdown-title">Notifications</h6>
          </div>
        </li>
        <li class="profile-nav onhover-dropdown pe-0 py-0">
          <div class="d-flex profile-media"><img class="b-r-10" src="assets/images/user/user1.png" alt="">
            <div class="flex-grow-1"><span><?php echo $user['name'];?></span>
              <p class="mb-0"><?php echo $user['name'];?> <i class="middle fa-solid fa-angle-down"></i></p>
            </div>
          </div>
          <ul class="profile-dropdown onhover-show-div">
            <li><a href="my_account.php"><i data-feather="user"></i><span>Account </span></a></li>
            <li><a href="logout.php"><i data-feather="log-in"> </i><span>Log out</span></a></li>
          </ul>
        </li>
      </ul>
    </div>
    <script class="result-template" type="text/x-handlebars-template">
            <div class="ProfileCard u-cf">                        
            <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
            <div class="ProfileCard-details">
            <div class="ProfileCard-realName">{{name}}</div>
            </div>
            </div>
          </script>
    <script class="empty-template" type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
  </div>
</div>
 <?php 
	} 
	public function loader()
	{?>
	<div class="loader-wrapper">
      <div class="loader-index"> <span></span></div>
      <svg>
        <defs></defs>
        <filter id="goo">
          <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
          <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="goo"> </fecolormatrix>
        </filter>
      </svg>
    </div>
      <div class="tap-top"><i data-feather="chevrons-up"></i></div> 
	<?php }
	public function get_breadcrumb($title)
	{
		$txt='<div class="container-fluid">';
		  $txt.='<div class="page-title">';
		  $txt.='<div class="row">';
		  $txt.='<div class="col-sm-6">';
		  $txt.='<h3>'.$title.'</h3>';
		  $txt.='</div>';
		  $txt.='<div class="col-sm-6">';
		  $txt.='<ol class="breadcrumb">';
		  $txt.='<li class="breadcrumb-item"><a href="dashboard.php">    ';                                   
		  $txt.='<svg class="stroke-icon">';
		  $txt.='<use href="assets/svg/icon-sprite.svg#stroke-home"></use>';
		  $txt.='</svg></a></li> ';
		  $txt.='<li class="breadcrumb-item active">'.$title.'</li>';
		  $txt.='</ol>';
		  $txt.='</div>';
		  $txt.='</div>';
		  $txt.='</div>';
		  $txt.='</div>';  
	   echo $txt; 
	 }
	 public function get_footer()
	 {
	  
		$txt=' <footer class="footer">';  
		$txt.='<div class="container-fluid">';  
		$txt.='<div class="row">';  
		$txt.='<div class="col-md-12 footer-copyright text-center">';  
		$txt.='<p class="mb-0">Copyright <span class="year-update"> </span> &copy; www.omahafares.com  </p>';  
		$txt.='</div>';  
		$txt.=' </div>';  
		$txt.=' </div>';  
		$txt.='</footer>';  
		echo $txt; 
    }
        
	public function get_footer_script()
    {  
		
		$txt='<script src="assets/js/jquery.min.js"></script>';  
		$txt.='<script src="assets/js/bootstrap/bootstrap.bundle.min.js"></script>';  
		$txt.=' <script src="assets/js/icons/feather-icon/feather.min.js"></script>';  
		$txt.='<script src="assets/js/icons/feather-icon/feather-icon.js"></script>';  
		$txt.='<script src="assets/js/scrollbar/simplebar.min.js"></script>';  
		$txt.='<script src="assets/js/scrollbar/custom.js"></script>';  
		$txt.='<script src="assets/js/config.js"></script>';  
		$txt.=' <script src="assets/js/sidebar-menu.js"></script>';  
		$txt.='<script src="assets/js/sidebar-pin.js"></script>';  
		$txt.=' <script src="assets/js/slick/slick.min.js"></script>';  
		$txt.=' <script src="assets/js/slick/slick.js"></script>';  
		$txt.='<script src="assets/js/header-slick.js"></script>';  
		$txt.='<script src="assets/js/chart/apex-chart/apex-chart.js"></script>';  
		$txt.='<script src="assets/js/chart/apex-chart/stock-prices.js"></script>';  
		$txt.=' <script src="assets/js/chart/apex-chart/moment.min.js"></script>';  
		$txt.='<script src="assets/js/counter/counter-custom.js"></script>';  
		$txt.='<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>';   
    	$txt.='<script src="assets/js/datatable/datatables/dataTables1.js"></script>'; 
    	$txt.='<script src="assets/js/datatable/datatables/dataTables.bootstrap5.js"></script>'; 
    	$txt.='<script src="assets/js/datatable/datatables/datatable.custom2.js"></script> '; 
        $txt.='<script src="assets/js/datatable/datatables/select.bootstrap5.js"></script>';  
		$txt.='<script src="assets/js/datatable/datatables/dataTables.fixedColumns.js"></script>';    
		$txt.='<script src="assets/js/script.js"></script>';  
		$txt.='<script src="assets/js/script1.js"></script>'; 
		$txt.='<script src="assets/js/datetime.js"></script>';    
		$txt.='<script src="assets/select2/js/select2.min.js"></script>';	 
		$txt.='<script src="assets/js/typeahead.js"></script>';
		$txt.='<script src="assets/js/flat-pickr/flatpickr.js"></script>';  
		$txt.='<script>$(document).ready(function(){setInterval(timestamp, 1000);}); function timestamp(){$.ajax({url: "timestamp.php",success: function(data) { var myArray = data.split("/DIVIDE/");$("#in_time").html(myArray[0]);$("#other_time").html(myArray[1]);}});}</script>';  
		$txt.="<script>$( '.single-select' ).select2( {  theme: 'bootstrap-5'} );</script>";	
		$txt.='<script> flatpickr(".single_date",{minDate: "2020",dateFormat: "Y-m-d"});</script>';
		$txt.='<script> flatpickr(".single_date_current",{minDate: "today",dateFormat: "Y-m-d"});</script>';				
		echo $txt; 
		//$this->get_alert();
		?>
       
        <?php
	} 
	
	
	public function alert_success($msg)
    {  
	   $txt='<div class="alert txt-success border-success outline-2x alert-dismissible fade show alert-icons" role="alert"><i data-feather="thumbs-up"></i>'; 
       $txt.='<p><b class="txt-success">'.$msg.'</b>.</p>'; 
       $txt.='<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>'; 
       $txt.='</div>'; 
	   $_SESSION['alert']=$txt;   
	
	}	
	public function alert_danger($msg)
    {  
	   $txt='<div class="alert txt-danger border-danger outline-2x alert-dismissible fade show alert-icons" role="alert"><i data-feather="alert-octagon"></i>'; 
       $txt.='<p><b class="txt-danger">'.$msg.'</b>.</p>'; 
       $txt.='<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>'; 
       $txt.='</div>'; 
	   $_SESSION['alert']=$txt;  
	}	
	
	public function get_alert()
    {  
	  if(isset($_SESSION['alert']))
	  { 
	   $txt=$_SESSION['alert']; 
	   echo $txt;  
	   unset($_SESSION['alert']);
	  } 
	}
	
	 public function GetPrice($idc,$amount,$added_date,$currency) 
	 {
	
		 $return='0.00';  
		 // IDC 8 = INR 3
		 // IDC 6 = USD  1
		 // IDC 7 = CAD  2 
		 // IDC 64 = AUD  2 
		 if($idc=="8" && $currency=="INR")
		 { 
			$return=round($amount,2);
		 }
		 elseif($idc=="6" && $currency=="INR") 
		 {
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$return=round(($amount*$data['rate']),2);  
		 }
		 elseif($idc=="7" && $currency=="INR")
		 {
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$return=round(($amount*$data['rate']),2);  
		 }
		 elseif($idc=="64" && $currency=="INR")
		 {
		 	$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$return=round(($amount*$data['rate']),2);  
		 }
		  if($idc=="8" && $currency=="AUD")
		 { 
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);    
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$return=round(($amount*$data['rate']),2);  
		 }
		 elseif($idc=="6" && $currency=="AUD")
		 {
			$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$return=round(($amount*$data['rate']),2);   
		 }
		 elseif($idc=="7" && $currency=="AUD")
		 {
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);    
			$return=round(($amount*$data['rate']),2);   
		 }
		 elseif($idc=="64" && $currency=="AUD")
		 {
			$return=round($amount,2);
		 }
		 elseif($idc=="8" && $currency=="USD")
		 { 
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);    
			$return=round(($amount/$data['rate']),2);  
		 }
		 elseif($idc=="6" && $currency=="USD")
		 {
			$return=round($amount,2);
		 }
		 elseif($idc=="7" && $currency=="USD")
		 {
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$return=round(($amount/$data['rate']),2);  
		 }
		 elseif($idc=="64" && $currency=="USD")
		 {
			$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);    
			$return=round(($amount/$data['rate']),2);  
		 }
		 elseif($idc=="8" && $currency=="CAD")
		 { 
			$data= $this->conn()->query("SELECT INR as rate FROM `tbl_rate`  where INR!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$return=round(($amount*$data['rate']),2); 
		 }
		 elseif($idc=="6" && $currency=="CAD")
		 {
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$return=round(($amount*$data['rate']),2);  
		 }
		 elseif($idc=="7" && $currency=="CAD")
		 {
			$return=round($amount,2);
		 } 
		 elseif($idc=="64" && $currency=="CAD")
		 { 
			$data= $this->conn()->query("SELECT AUD as rate FROM `tbl_rate`  where AUD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);  
			$amount=round(($amount/$data['rate']),2);
			$data= $this->conn()->query("SELECT CAD as rate FROM `tbl_rate`  where CAD!='0.00' and `date`<='$added_date' order by date desc limit 0,1")->fetch(PDO::FETCH_ASSOC);   
			$return=round(($amount*$data['rate']),2); 
		 }
		 return $return;
	 }
	 
	  public function GetDash() 
	 {
		$conn=$this->conn(); 
		if($this->check_higher()>0)
		{
			$data=array();
			//Current Month GPM  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='6' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_usd']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='6'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_usd']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_cad']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_cad']=$docket_data['gpmval']; 
			
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_inr']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_inr']=$docket_data['gpmval']; 
			
			
			//Last Month GPM   
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='6' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_usd']=$docket_data['gpmval'];  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_cad']=$docket_data['gpmval'];  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_inr']=$docket_data['gpmval']; 
			 
		 
			//Current Month SOLD    
			$query= "SELECT COUNT(*)as all_sold,
			(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day)this_month_sold,
			(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `sale_date` BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month))last_month_sold,
			(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31')all_hold ,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32')all_lost
			FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!=''";   
			
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC); 
			$data['this_month_sold']=$docket_data['this_month_sold'];  
			$data['last_month_sold']=$docket_data['last_month_sold'];  
			$data['all_sold']=$docket_data['all_sold'];  
			$data['all_hold']=$docket_data['all_hold'];
			$data['all_lost']=$docket_data['all_lost']; 
		} 
		else 
		{
			
			
			
			$data=array();
			//Current Month GPM  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!=''  and t2.pnr_cur='6' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_usd']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='6' and `t1`.`added_by`='$_SESSION[id]'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_usd']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_cad']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7' and `t1`.`added_by`='$_SESSION[id]'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_cad']=$docket_data['gpmval']; 
			
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['this_month_gpm_inr']=$docket_data['gpmval']; 
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8' and `t1`.`added_by`='$_SESSION[id]'";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['gpm_inr']=$docket_data['gpmval']; 
			
			
			//Last Month GPM   
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='6' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_usd']=$docket_data['gpmval'];  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='7' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_cad']=$docket_data['gpmval'];  
			
			$query= "SELECT IFNULL(round(SUM(t2.margin),2), 0)gpmval FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and t2.pnr_cur='8' and `t1`.`added_by`='$_SESSION[id]' and t1.sale_date  BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month)";  
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC);  
			$data['last_month_gpm_inr']=$docket_data['gpmval']; 
			 
		 
			//Current Month SOLD    
			$query= "SELECT COUNT(*)as all_sold,
		(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `added_by`='$_SESSION[id]' and `sale_date` BETWEEN last_day(curdate()-interval 1 month)+ interval 1 day AND last_day(curdate()) + interval 1 day)this_month_sold,
		(SELECT COUNT(id) AS this_month_sold FROM tbl_docket WHERE `book_status`='30' and `added_by`='$_SESSION[id]' and `sale_date` BETWEEN last_day(curdate()-interval 2 month)+ interval 1 day AND  last_day(curdate()-interval 1 month))last_month_sold,
		(SELECT COUNT(id) AS all_hold FROM tbl_docket WHERE `book_status`='31' and `added_by`='$_SESSION[id]')all_hold ,(SELECT COUNT(id) AS all_lost FROM tbl_docket WHERE `book_status`='32' and `added_by`='$_SESSION[id]')all_lost FROM tbl_docket as t1 JOIN tbl_pnrinfo as t2 on t2.docket_id=t1.id WHERE t1.book_status=30 and t2.pnr!='' and `added_by`='$_SESSION[id]'"; 
			
			$docket_data=$conn->query($query)->fetch(PDO::FETCH_ASSOC); 
			$data['this_month_sold']=$docket_data['this_month_sold'];  
			$data['last_month_sold']=$docket_data['last_month_sold'];  
			$data['all_sold']=$docket_data['all_sold'];  
			$data['all_hold']=$docket_data['all_hold'];
			$data['all_lost']=$docket_data['all_lost'];  
		    
		}
		
		return $data;
	 
	 }
}