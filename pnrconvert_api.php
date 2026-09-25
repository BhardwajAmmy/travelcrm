<?php include('inc/lib.php'); $crm = new CRM_Library(); extract($_REQUEST);error_reporting(E_ERROR | E_PARSE);
if(isset($_REQUEST['PNR_Converter']))
{

    $curl = curl_init(); 
	curl_setopt_array($curl, array(
	  CURLOPT_URL => "https://api.pnrconverter.com/api",
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => "",
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 30,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => "POST",
	  CURLOPT_POSTFIELDS => "pnr=".str_replace(" ","%20",str_replace("+","%2B",$PNR))."",
	  CURLOPT_HTTPHEADER => array(
		"cache-control: no-cache",
		"content-type: application/x-www-form-urlencoded",
		"postman-token: 17ab97a6-7d2e-fded-9d0f-cd884e15de1d",
		//"private_app_key: WwMwh6eE07Eyv5zPWzCKJ7lKp466bsfNptj",
		//"public_app_key: c58bc64ce054ccc0f5620ff2b9add6c21623c22e8f614f30fba6286f55efcb9e"
	  ),
	));  
	$response = curl_exec($curl);
	$err = curl_error($curl);
	curl_close($curl);	
	if ($err)
	{
	  echo "cURL Error #:" . $err;
	} 
	else 
	{
	   
	   //-------------API END----------------
	    $decodedText = html_entity_decode($response); 
		$myArray = json_decode($decodedText, true);
		$names=$myArray['flightData']['names'];
		$myArray = $myArray['flightData']['flights']; 
		$result='<div id="selectable">';
		$resulttable='<div id="select_table">';
		if(!empty($names))
		{
		$result.='<div class="names-box"><b>Itinerary For:</b>';
		$resulttable.='<div class=""><b>Itinerary For:</b>'; 
		foreach($names as $pname){$result.='<p>'.$pname['fullName'].'</p>'; $resulttable.='<p>'.$pname['fullName'].'</p>';} 
		$result.='</div>';
		$resulttable.='</div>';
		}
		 
		$resulttable.='<table cellpadding="10" cellspacing="10" border="1" width="100%" class="display table-striped border"><thead>';
		$resulttable.='<tr><th class="hd_1">Icon</th>';
		$resulttable.='<th class="hd_2">Date</th>';
		$resulttable.='<th class="hd_3">Airline</th>';
		$resulttable.='<th class="hd_4">Flight_No</th>';
		$resulttable.='<th class="hd_5"><span class="cabin">Cabin</span><span class="fltclass"> Class</span></th>'; 
		$resulttable.='<th class="hd_6">Depart</th>';
		$resulttable.='<th class="hd_7">From</th>';
		$resulttable.='<th class="hd_8">Arrive</th>';
		$resulttable.='<th class="hd_9">At</th>';
		$resulttable.='<th class="hd_10">Duration</th>';
		$resulttable.='<th class="hd_11">Distance</th>';
		$resulttable.='<th class="hd_12">Transit</th>';
		$resulttable.='</tr></thead><tbody>';


		foreach($myArray as $flightData)
		{
				
				$dep=$flightData['dep'];
				$arr=$flightData['arr'];
				$flt=$flightData['flt'];
				$departure=$flt['departure'];
				$arrival=$flt['arrival'];
				$transit_time=$flt['transit_time'];
				$duration=$flt['duration'];
				$distance=$flt['distance'];
				$co2=$flt['co2'];
				$logo=$flt['png-logo-low-res']; 
				$logo="assets/airlines/".str_replace("https://www.pnrconverter.com/images/airlines/png/150/","",$logo); 		
				$result.='<div class="row">';
				$result.='<div class="main-content">'; 
				$result.='<div class="image-container logoimage"><img src="'.$logo.'" alt="airline logo" width="75"></div>';
				$result.='<div class="result-text">';
				$result.='<p class="lineOne">'.date("D, d M", strtotime($departure['string']));
				$result.='<span class="airlinename"> - '.$flt['name'].'</span><span class="airlinenamealt"> - '.$flt['iatacode'].'</span> <span class="airlineno">'.$flt['flightNo'].'</span>';
				$result.='<span class="cabin"> - '.$flt['cabin'].'</span><span class="fltclass"> - '.$flt['class'].'</span>';
				$result.='<span class="duration"> - '.$duration['hours'].'h '.$duration['minutes'].'m </span>';
				$result.='<span class="km"> - '.$distance['km'].' KM</span><span class="miles"> - '.$distance['miles'].' Miles</span>';
				$result.='</p>';
				$result.='<div>';
				$result.='<p>Departing: '.$dep['airportname'].' ('.$dep['airportcode'].') at ';
				$result.='<span class="ahour12"> - '.date("h:i a", strtotime($departure['string'])).'</span><span class="ahour24"> - '.date("H:i", strtotime($departure['string'])).'</span><br>';
				$result.='Arriving: '.$arr['airportname'].' ('.$arr['airportcode'].') at ';
				$result.='<span class="dhour12"> - '.date("h:i a", strtotime($arrival['string'])).'</span><span class="dhour24"> - '.date("H:i", strtotime($arrival['string'])).'</span>';
				$result.='(on the '.date("d M", strtotime($arrival['string'])).')</p>';
				$result.='</div>';
				$result.='<div class="transit left-margin-75">';
				if($transit_time['days']>0 || $transit_time['months']>0 || empty($transit_time))
				{
				$result.='<div class="trnsit_time">--------<span class="transitwarning"></span>------------------------------------------------------------------------------------------</div>';
				}
				else
				{
				$result.='<div class="trnsit_time">--------<span class="transitwarning"></span>--Transit Time: '.$transit_time['hours'].'h '.$transit_time['minutes'].'m--------</div>';
				}
				
				$result.='</div>';
				$result.='</div>';
				
				$result.='</div>';
				$result.='</div>';	
				 
				$resulttable.='<tr><td class="hd_1"><div class="image-container logoimage"><img src="'.$logo.'" alt="airline logo" width="75"></div></td>';
				$resulttable.='<td class="hd_2">'.date("D, d M", strtotime($departure['string'])).'</td>';

				$resulttable.='<td class="hd_3">'.$flt['name'].'</td>';
				$resulttable.='<td class="hd_4"><span class="airlineno">'.$flt['flightNo'].'</span></td>';
				$resulttable.='<td class="hd_5"><span class="cabin">'.$flt['cabin'].'</span><span class="fltclass">'.$flt['class'].'</span></td>'; 
				$resulttable.='<td class="hd_6"><span class="ahour12">'.date("h:i a", strtotime($departure['string'])).'</span><span class="ahour24">'.date("H:i", strtotime($departure['string'])).'</span></td>';
				$resulttable.='<td class="hd_7">'.$dep['airportname'].' ('.$dep['airportcode'].')</td>';
				$resulttable.='<td class="hd_8"><span class="dhour12">'.date("h:i a", strtotime($arrival['string'])).'</span><span class="dhour24">'.date("H:i", strtotime($arrival['string'])).'</span></td>';
				$resulttable.='<td class="hd_9">'.$arr['airportname'].' ('.$arr['airportcode'].')</td>';
				$resulttable.='<td class="hd_10"><span class="duration">'.$duration['hours'].'h '.$duration['minutes'].'m </span></td>';
				$resulttable.='<td class="hd_11"><span class="km">'.$distance['km'].' KM</span><span class="miles">'.$distance['miles'].' Miles</span></td>';
				if($transit_time['days']>0 || empty($transit_time))
				{
					$resulttable.='<td class="hd_12">-</td>';
				 
				}
				else
				{
					$resulttable.='<td class="hd_12">'.$transit_time['hours'].'h '.$transit_time['minutes'].'m</td>';
				}
				
				$resulttable.='</tr>';
				
			 
				
		}
		$result.='<div class="fare-summary fare-adult"></div>';
	    $result.='</div>';
		
		$resulttable.=' </tbody></table><div class="fare-summary fare-adult"></div>';
	    $resulttable.='</div>';
		
		echo  $result.$resulttable;
		 
	} 	
}

?>