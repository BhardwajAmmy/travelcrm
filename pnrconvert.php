<?php session_start();ob_start();  include("inc/function.php");include("inc/config.php"); if(!isset($_SESSION['uid'])){header("location:index.php");}?>
<?php  gethead("PNR Converter","common",$con);?>
<script src="global_assets/js/plugins/visualization/echarts/echarts.min.js"></script>
<?php getheader($con);?>
<style>
#dataInput {
	display: flex;
	justify-content: space-evenly;
	font-family: "Montserrat", sans-serif;
	background-color: black;
	flex-wrap: wrap;
	align-items: stretch;
	background-color: #0C70AF75;
	padding: 10px;
	border: 2px solid #0c70af;
	border-radius: 5px;
}
#dataInputTextArea {
	box-sizing: border-box;
	resize: none;
	flex: 5;
	clear: both;
	outline: none;
	min-height: 120px;
	background-color: white;
	border-radius: 5px 0px 0px 5px;
}
.dataInputChild {
	padding: 5px;
	height: 30px;
	color: #000000;
	flex: 1;
	min-width: 150px;
	font-size: 12px;
	margin: 0px;
}
#convertButton {
	cursor: pointer;
	flex: 1;
	background-color: #0c70af;
	height: 119px;
	border-radius: 0px 5px 5px 0px;
	border-width: 1px 1px 1px 1px;
	border-style: solid;
	text-align: center;
	display: flex;
	flex-direction: column;
	justify-content: center;
}
.dataInputChild {
	padding: 5px;
	height: 30px;
	color: #000000;
	flex: 1;
	min-width: 150px;
	font-size: 12px;
	margin: 0px;
}
#convertButton img {
	transform: rotate(0deg);
	transition: 0.2s;
}
#convertButtonImage {
	height: 50px;
	width: 50px;
	margin-left: auto;
	margin-right: auto;
}
.resultsbox {
	width: 100%;
	box-sizing: border-box;
	resize: none;
	-webkit-flex: 5 1;
	flex: 5 1;
	clear: both;
	outline: none;
	background-color: #fff;
	border: 2px solid #0c70af;
	padding: 10px;
	border-radius: 5px 5px 5px 5px;
}
#selectable {
	margin-top: 0;
}
.names-box {
	border-bottom: 2px dashed #0c70af;
}
.main-content {
	display: flex;
	margin: 10px 20px;
}
.image-container {
	margin-right: 10px;
	display: -webkit-flex;
	display: flex;
	-webkit-align-items: center;
	align-items: center;
	margin-bottom: 16px;
	float:left;
}
.image-container img {
	object-fit: scale-down;
	width: 75px;
	max-height: 35px;
}
.result-text {
	text-align: left;
}
.transit {
	text-align: left;
	color: #888;
}
.transit {
	font-size: 12px;
	line-height: 16px;
}
.transitwarning {
	color: red;
	font-weight: 600;
}
.result-text p {
	margin: 0;
	padding: 0;
}
.lineOne {
	font-weight: 600;
}
span.operatedBy {
	text-transform: capitalize;
}
.selectbutton {
	border-radius: 5px 5px 0 0;
	padding: 5px;
	max-width: 50%;
	border: solid #ff715b;
	border-width: 4px 4px 0;
	cursor: pointer;
	background-color: #ff715b;
	color: #fff;
}
/*---sidebar filter---*/

.floatRight {
	display: block;
	-webkit-flex: 1 1;
	flex: 1 1;
}
.formOptions {
	min-width: 100%;
	min-height: 400px;
	border: 2px solid #0c70af;
	background-color: hsla(0, 0%, 100%, .8);
	margin-left: 10px;
	float: right;
	font-family: Poppins, sans-serif;
	border-radius: 5px;
	padding: 0 10px 10px;
}
.displayOption {
	display: -webkit-flex;
	display: flex;
}
input[type="checkbox"], input[type="radio"] {
	position: absolute;
	left: -9999px;
}
.displayOption input[type="checkbox"]:checked + label, .displayOption input[type="radio"]:checked + label {
	width: 100%;
	margin-left: auto;
	margin-right: auto;
	background-color: #0c70af;
	font-size: 12px;
	margin-top: 3px;
	cursor: pointer;
	display: inline-block;
	text-align: center;
	color: #fff;
	line-height: 18px;
	font-weight: 600;
	border-radius: 5px;
}
.displayOption input[type="checkbox"] + label, .displayOption input[type="radio"] + label {
	padding: 5px;
	width: 100%;
	margin-left: auto;
	margin-right: auto;
	font-size: 12px;
	margin-top: 3px;
	cursor: pointer;
	display: inline-block;
	text-align: center;
	line-height: 18px;
	font-weight: 600;
	border-radius: 5px;
	border: 1px solid #444;
}
.displayOption label {
	position: relative;
}
.displayOption label::before {
 content: "";
 display: inline-block;
 height: 12px;
 width: 12px;
 background-color: #fff;
 border: 1px solid;
 margin-right: 5px;
 margin-bottom: -3px;
 border-radius: 0;
 position: absolute;
 left: 5px;
 top: 7px;
}
.displayOption input[type="checkbox"]:checked + label::after, .displayOption input[type="radio"]:checked + label::after {
 content: "";
}
.displayOption input[type="checkbox"] + label::after, .displayOption input[type="radio"] + label::after {
 content: none;
}
.displayOption label::after {
 content: "";
 display: inline-block;
 height: 4px;
 width: 8px;
 border-left: 2px solid;
 border-bottom: 2px solid;
 color: #ff715b;
 -webkit-transform: rotate(-45deg);
 transform: rotate(-45deg);
 position: absolute;
 left: 7px;
 top: 10px;
}
.displayOption input[type="checkbox"]:checked + label, .displayOption input[type="radio"]:checked + label {
	font-size: 12px;
	cursor: pointer;
	text-align: center;
	color: #fff;
	line-height: 18px;
	font-weight: 600;
}
.displayOption input[type="checkbox"] + label, .displayOption input[type="radio"] + label {
	font-size: 12px;
	cursor: pointer;
	text-align: center;
	line-height: 18px;
	font-weight: 600;
}
fieldset {
	border: 0;
	margin: 0;
	padding: 0;
}
.multioptionscontainer {
	font-family: Open Sans, sans-serif;
	font-size: 12px;
	cursor: pointer;
	text-align: center;
}
.fieldset input[type="radio"] + label {
	border: 1px solid #444;
	padding: 5px;
	margin: 5px;
	cursor: pointer;
	border-radius: 5px;
}
.displayOption input[type="checkbox"] + label:hover, .displayOption input[type="radio"] + label:hover, .fieldset input[type="radio"] + label:hover {
	background-color: #06d6a0;
 -webkit-transition: .2s;
 transition: .2s;
}
.fieldset input[type="radio"]:checked + label {
	border: 1px solid #444;
	padding: 5px;
	background-color: #0c70af;
	color: #fff;
	border-radius: 5px;
}
th {
	font-weight: 500;
	background: #0c70af4f;
	padding: 5px;
	text-align: center;
}
td {
	padding: 3px;
	text-align: center;
	vertical-align: middle;
}
</style>
<script defer src="assets/frontend.js"></script>
<div class="page-container">
  <div class="page-content">
    <?php getsidebar($con);?>
    <div class="content-wrapper">
      <?php breadcrumb("Home","PNR Converter","dashboard",$con);?>
      <div class="content">
        <?php get_msg();?>
        <div class="panel panel-flat">
          <div class="panel-heading">
            <h5 class="panel-title">Enter PNR</h5>
            <div class="heading-elements">
              <ul class="icons-list">
                <li><a data-action="collapse"></a></li>
                <li><a data-action="reload" onclick="refr();"></a></li>
                <li><a data-action="close"></a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="row mt-20">
              <div class="col-lg-9 main_con">
                <div class="row">
                  <div class="col-lg-12 ">
                    <div id="dataInput">
                      <textarea name="dataInput" class="dataInputChild" id="dataInputTextArea" placeholder="Copy and paste Galileo, Smartpoint, Amadeus or Sabre itinerary here..."
                        onfocus="this.placeholder = ''"></textarea>
                      <div class="dataInputChild" id="convertButton" onClick="PNRConverter();">
                        <h4>Convert</h4>
                        <img id="convertButtonImage" src="assets/convert.svg" height="50" width="50"> </div>
                    </div>
                  </div>
                </div>
                <div class="row mt-20" style="padding:0px 10px">
                  <div class="col-lg-12 resultsbox" id="pnr_result" > </div>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="floatRight">
                  <div class="formOptions">
                    <h3>Display Options</h3>
                    <div class="displayOption" id="showAirLineName">
                      <input type="checkbox" name="airlineName" id="airlinenameInput" checked="" onclick="Check_Filter();">
                      <label for="airlinenameInput">Show Airline Name</label>
                    </div>
                     <div class="displayOption" id="showAirLineNo">
                      <input type="checkbox" name="airlineNo" id="airlinenoInput" checked="" onclick="Check_Filter();">
                      <label for="airlinenoInput">Show Flight No</label>
                    </div>
                    <div class="displayOption" id="showDuration">
                      <input type="checkbox" name="duration" id="durationInput" checked="" onclick="Check_Filter();">
                      <label for="durationInput">Show Duration</label>
                    </div>
                    <div class="displayOption" id="showLogo">
                      <input type="checkbox" name="logo" id="showlogoInput" checked="" onclick="Check_Filter();">
                      <label for="showlogoInput">Show Airline Logo</label>
                    </div>
                    <div class="multioptionscontainer">
                      <h4>Show Cabin</h4>
                      <div class="controlbreak multioptionsbreak"></div>
                      <fieldset id="cabinfieldset" class="fieldset" name="distance">
                      <input id="cabinoff" type="radio" name="cabinradio" value="off" onclick="Check_Filter();">
                      <label for="cabinoff">Off</label>
                      <input id="cabinclassName" type="radio" name="cabinradio"  value="className" onclick="Check_Filter();">
                      <label for="cabinclassName">Class</label>
                      <input id="cabincabin" type="radio" name="cabinradio" checked="" value="cabin" onclick="Check_Filter();">
                      <label for="cabincabin"> Cabin</label>
                      </fieldset>
                    </div>
                    <div class="displayOption" id="transitTime">
                      <input type="checkbox" name="transit" id="transittimeInput" checked="" onclick="Check_Filter();">
                      <label for="transittimeInput">Transit Time</label>
                    </div>
                    <div class="multioptionscontainer">
                      <h4>Show Distance</h4>
                      <div class="controlbreak multioptionsbreak"></div>
                      <fieldset id="distancefieldset" class="fieldset" name="distance">
                      <input type="radio" id="distanceoff" name="distanceradio" value="off" checked="" onclick="Check_Filter();">
                      <label for="distanceoff">Off</label>
                      <input type="radio" id="distancekm" name="distanceradio" value="km" onclick="Check_Filter();">
                      <label for="distancekm">KM</label>
                      <input type="radio" id="distancemiles" name="distanceradio" value="miles" onclick="Check_Filter();">
                      <label for="distancemiles"> Miles</label>
                      </fieldset>
                    </div>
                    <div class="displayOption" id="hourClock">
                      <input type="checkbox" name="twelveClock" id="timeformatInput" checked="" onclick="Check_Filter();">
                      <label for="timeformatInput">12 Hour Clock</label>
                    </div>
                    <div id="resultsFormat">
                      <h4 style="text-align:center">Results Format</h4>
                      <div class="displayOption" id="threelines">
                        <input type="radio" name="resultformat" id="resultformat_2" value="threelines" checked="" onclick="Check_Filter();">
                        <label for="resultformat_2"> Three Lines</label>
                      </div>
                      <div class="displayOption" id="tableoutput">
                        <input type="radio" name="resultformat" id="resultformat_4" value="tableoutput" onclick="Check_Filter();">
                        <label for="resultformat_4">Table</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php getfooter("main",$con);?>
    </div>
  </div>
</div>
<?php $months="";
  $dp=new DatePeriod(date_create(),DateInterval::createFromDateString('last month'),2);
  foreach($dp as $dt) $months.=",".$dt->format("M");  ?>
<input type="hidden" id="months" value="<?php echo substr($months,1);?>" />
<script> 

function Check_Filter()
{
	if($("input[type='radio'][name='distanceradio']:checked").val()=="off")
	{
		$('.km').hide();$('.miles').hide();$('.hd_11').hide();
	}
	
	if($("input[type='radio'][name='distanceradio']:checked").val()=="km")
	{
		$('.km').show();$('.miles').hide();$('.hd_11').show();
	}
	
	if($("input[type='radio'][name='distanceradio']:checked").val()=="miles")
	{
		$('.km').hide();$('.miles').show();$('.hd_11').show();
	}
	
	if($("input[type='radio'][name='cabinradio']:checked").val()=="off")
	{
		$('.cabin').hide();$('.fltclass').hide();$('.hd_5').hide();
	}
	
	if($("input[type='radio'][name='cabinradio']:checked").val()=="className")
	{
		$('.cabin').hide();$('.fltclass').show();$('.hd_5').show();
	}
	
	if($("input[type='radio'][name='cabinradio']:checked").val()=="cabin")
	{
		$('.cabin').show();$('.fltclass').hide(); $('.hd_5').show();
	}
	
	if($('#airlinenameInput').is(':checked')==true){ $('.airlinename').show();$('.airlinenamealt').hide(); $('.hd_3').show();}else{$('.airlinename').hide();$('.airlinenamealt').show(); $('.hd_3').hide();}
	if($('#durationInput').is(':checked')==true){ $('.duration').show();  $('.hd_10').show();}else{$('.duration').hide(); $('.hd_10').hide();}
	if($('#showlogoInput').is(':checked')==true){ $('.logoimage').show();$('.hd_1').show();}else{$('.logoimage').hide();$('.hd_1').hide();}
	if($('#transittimeInput').is(':checked')==true){ $('.trnsit_time').show(); $('.hd_12').show();}else{$('.trnsit_time').hide(); $('.hd_12').hide();}
    if($('#timeformatInput').is(':checked')==true){ $('.dhour12').show();$('.ahour12').show();$('.ahour24').hide();$('.dhour24').hide();}else{$('.dhour12').hide();$('.ahour12').hide();$('.ahour24').show();$('.dhour24').show();}
	
	if($('#resultformat_2').is(':checked')==true){ $('#selectable').show();  $('#select_table').hide();} 
	if($('#resultformat_4').is(':checked')==true){ $('#selectable').hide();  $('#select_table').show();} 
	if($('#airlinenoInput').is(':checked')==true){ $('.hd_4').show();$('.airlineno').show(); } else{$('.hd_4').hide();$('.airlineno').hide();}
 }


function PNRConverter()
{
	var PNR=$("#dataInputTextArea").val();	
	$("#pnr_result").html("<h3 style='text-align: center;padding: 0px 0px 23px 0px;color: tomato;'><i class='fa fa-spinner fa-pulse fa-fw fa-lg'></i> Please Wait..</h3>");
	 $.ajax({
		type: "POST",
		data: {PNR_Converter: 'PNR_Converter',PNR:PNR,},
		url: "pnrconvert_api.php",
		dataType: "html",
		async: false,
		success: function (data) {$("#pnr_result").html(data);Check_Filter();$("#dataInputTextArea").val('');}
	 }); 

} 
 </script>
</body></html>