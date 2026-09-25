<?php session_start(); 
date_default_timezone_set('Asia/Kolkata');    
$data=date('H:i:s A');
$data.='/DIVIDE/<li class="b-l-primary border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">';
$data.='<div class="d-flex justify-content-between"><div class="toast-body"><p>'."<strong>IST</strong> : " . date('H:i:s A').'</p></div></div></li>';
 
date_default_timezone_set('America/New_York');  
$data.='<li class="b-l-success border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">';
$data.='<div class="d-flex justify-content-between"><div class="toast-body"><p>'."<strong>EST</strong> : " . date('H:i:s A').'</p></div></div></li>';

date_default_timezone_set('America/Chicago');    
$data.='<li class="b-l-secondary border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">';
$data.='<div class="d-flex justify-content-between"><div class="toast-body"><p>'."<strong>CST</strong> : " . date('H:i:s A').'</p></div></div></li>';

date_default_timezone_set('America/Los_Angeles');    
$data.='<li class="b-l-warning border-4 toast default-show-toast align-items-center text-light border-0 fade show" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">';
$data.='<div class="d-flex justify-content-between"><div class="toast-body"><p>'."<strong>PST</strong> : " . date('H:i:s A').'</p></div></div></li>';
 
date_default_timezone_set('Asia/Calcutta'); 
echo $data;
