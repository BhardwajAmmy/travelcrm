<?php   
	    include_once("mail_function.php");  
		$login_otp=rand(100000,900000);   
	    $txt = '<html><head>';
		$txt .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
		$txt .= '<title>Omaha Fares</title></head><body>'; 
		$txt .= '<div name="Compose message area" style="width:100%;">'; 
		$txt .= '<div style="BACKGROUND:none transparent scroll repeat 0% 0%;FONT-FAMILY:Arial,Helvetica,sans-serif">';
		$txt .= '<div style="float:left;width:500px;border: 2px double #eb1b23;padding: 10px;">';
		$txt .= '<div style="BACKGROUND:#fff;width: 100%;float: left;box-sizing: border-box;border-bottom: 2px dotted #eb1b23;">';
		$txt .= '<div style="WIDTH:100%;float: left;text-align: center;padding: 10px 0px;">';
		$txt .= '<img style="width: 100%;max-width: 190px" src="https://omahafares.com/wp-content/uploads/2023/05/omaha-fares.png"></div></div>';
		$txt .= '<div style="BACKGROUND:#fcfcfc;">';
		$txt .= '<div style="padding: 20px 0px;min-height:200px;float: left;width: 100%;"><strong>Dear Ajay</strong> <br>';  
		$txt .= '<div style="padding-top: 30px;"><p style="font-size: 14px;">Login OTP for your OmahaFares Protal is below.</p></div>';
		$txt .= '<div style="PADDING-BOTTOM:20px;COLOR:#35363f;font-size:16px;">';
		$txt .= '<h2 style="color:#3CC7F3;text-align: center;padding: 20px 0px;">'.$login_otp.'</h2></div></div>';  
        $txt .= '<p style="font-size: 14px;;line-height: 20px;"><br><br>Thank You,<br><strong>Omaha Fares</strong></p>'; 
		$txt .= '</div>';
		$txt .= '<div style="padding-top: 7px;float: left;width: 100%;">';
		$txt .= '<img style="width: 100%;max-width: 140px" src="https://omahafares.com/wp-content/uploads/2023/05/omaha-fares.png">';
		$txt .= '<p style="font-size:12px;width: 100%;float: left;">www.omahafares.com';
		$txt .= '<br>Date : '.date('Y-m-d H:i:s').'</p>';
		echo $txt .= '</div></div></div></div></div></body></html>';   
		$subject="Your Login OTP For Omaha Fares"; 
		// OutlookSend('test@gmail.com','','',$subject,$txt,'',''); 

	 
	 ?>