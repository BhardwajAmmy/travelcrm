<?php     
require 'phpmailer/vendor/phpmailer/phpmailer/src/PHPMailer.php';  
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;  
require 'phpmailer/vendor/autoload.php';  
function OutlookSend($to,$to1,$to2,$subject,$body,$attach_name,$attach_file)
{     
	$mail = new PHPMailer(true);
	//$mail->charSet = "UTF-8";
	$mail->isSMTP();  
	$mail->SMTPDebug =false;
	$mail->Username = 'admin@omahafares.com';
	$mail->Password = 'oalknnvlbmooiveh';
	$mail->Host = 'smtp.gmail.com';
	$mail->Port = '587';
	$mail->SMTPSecure = 'tls';
	$mail->SMTPAuth = true;    
	$mail->setFrom('admin@omahafares.com', 'Omaha Fares'); 
	$mail->addReplyTo('admin@omahafares.com');
	if(!empty($to)){$mail->AddAddress($to);}
	if(!empty($to1)){$mail->AddAddress($to1);}
	if(!empty($to2)){$mail->AddAddress($to2);} 
	if(!empty($attach_name) && !empty($attach_file)){$mail->AddAttachment( $attach_file , $attach_name);}  
	$mail->Subject = $subject;
	$mail->Body    = $body;
	$mail->IsHTML(true);    
	$mail->AltBody = $body;  
	$mail->send(); 
}
 