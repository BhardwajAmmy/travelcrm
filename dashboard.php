<?php include('inc/lib.php'); $crm = new CRM_Library();$crm->auth();?>
<?php $crm->get_head('Dashboard'); $dash_data=$crm->GetDash();?>
<body>
<?php $crm->loader(); ?>
<div class="page-wrapper compact-wrapper" id="pageWrapper">
  <?php $crm->get_header();?>
  <div class="page-body-wrapper">
    <?php $crm->get_sidebar();?>
    <div class="page-body">
      <?php $crm->get_breadcrumb('Dashboard');?>
      <div class="container-fluid dashboard-09">
        <?php $crm->get_alert();?>
        <div class="row">
          <div class="col-xxl-12 box-col-12">
            <div class="row">
              <div class="col-md-3">
                <div class="card o-hidden crm-card">
                  <div class="card-body">
                    <h4 class="mb-3 mt-1 f-w-500 mb-0">Welcome Back.
                      <?php $user=$crm->get_user($_SESSION['id']); echo $user['name'];?>
                    </h4>
                    <p>Improved customer relationship management.</p>
                    <a href="new_docket.php">
                    <button class="btn btn-white f-w-500">Create Docket</button>
                    </a> </div>
                  <img class="crm-img" src="assets/images/dashboard-9/widget.svg" alt="search image"> </div>
              </div>
              <div class="col-sm-3">
                <div class="card widget-hover">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="sales-header">
                        <h5 class="m-0">Current Month GPM (USD)</h5>
                        <span class="c-o-light f-w-500">
                        <?php  echo date("M d, Y", strtotime(date('Y-m-01')))?>
                        -
                        <?php  echo date("M d, Y", strtotime(date('Y-m-d')))?>
                        </span> </div>
                      <div class="card-header-right-icon"><a class="btn btn-light-primary" href="sold_docket.php">See All </a></div>
                    </div>
                  </div>
                  <div class="card-body pt-0 main-sale">
                    <div class="sales-chart-wrap">
                      <div id="sales-chart_usd"></div>
                    </div>
                    <div class="sale-details">
                      <h4 class="mb-0"><i class="fa fa-usd"></i> <?php echo $dash_data['this_month_gpm_usd'];?></h4>
                      <span class="user-growth f-14 f-w-500"><i class="fa fa-hand-point-right text-info"></i><span class="user-text">LIFTIME USD</span> <span class="txt-success"><?php echo $dash_data['gpm_usd'];?></span></span> </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="card widget-hover">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="sales-header">
                        <h5 class="m-0">Current Month GPM (CAD)</h5>
                        <span class="c-o-light f-w-500">
                        <?php  echo date("M d, Y", strtotime(date('Y-m-01')))?>
                        -
                        <?php  echo date("M d, Y", strtotime(date('Y-m-d')))?>
                        </span> </div>
                      <div class="card-header-right-icon"><a class="btn btn-light-primary" href="sold_docket.php">See All </a></div>
                    </div>
                  </div>
                  <div class="card-body pt-0 main-sale">
                    <div class="sales-chart-wrap">
                      <div id="sales-chart_cad"></div>
                    </div>
                    <div class="sale-details">
                      <h4 class="mb-0"><i class="fa fa-usd"></i> <?php echo $dash_data['this_month_gpm_cad'];?></h4>
                      <span class="user-growth f-14 f-w-500"><i class="fa fa-hand-point-right text-info"></i><span class="user-text">LIFTIME CAD</span> <span class="txt-success"><?php echo $dash_data['gpm_cad'];?></span></span> </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="card widget-hover">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="sales-header">
                        <h5 class="m-0">Current Month GPM (INR)</h5>
                        <span class="c-o-light f-w-500">
                        <?php  echo date("M d, Y", strtotime(date('Y-m-01')))?>
                        -
                        <?php  echo date("M d, Y", strtotime(date('Y-m-d')))?>
                        </span> </div>
                      <div class="card-header-right-icon"><a class="btn btn-light-primary" href="sold_docket.php">See All </a></div>
                    </div>
                  </div>
                  <div class="card-body pt-0 main-sale">
                    <div class="sales-chart-wrap">
                      <div id="sales-chart_inr"></div>
                    </div>
                    <div class="sale-details">
                      <h4 class="mb-0"><i class="fa fa-inr"></i>  <?php echo $dash_data['this_month_gpm_inr'];?></h4>
                      <span class="user-growth f-14 f-w-500"><i class="fa fa-hand-point-right text-info"></i><span class="user-text">LIFTIME INR</span> <span class="txt-success"><?php echo $dash_data['gpm_inr'];?></span></span>
                     </div>
                  </div>
                </div>
              </div>
               <div class="col-sm-3">
                    <div class="card">
                      <div class="card-header card-no-border">
                        <div class="header-top">
                          <h5>Docket Status Wise</h5>
                          <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" id="pipelineDropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="pipelineDropdown"><a class="dropdown-item" href="#">Today</a><a class="dropdown-item" href="#">Yesterday</a><a class="dropdown-item" href="#">This week</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="card-body pt-0">
                        <div class="pipeline-data">
                          <div class="common-flex d-grid">
                            <div class="common-flex">
                              <div class="dotted-success"></div>
                              <span>SOLD: ( <?php echo $dash_data['all_sold'];?> )</span> </div>
                            <div class="common-flex">
                              <div class="dotted-warning"></div>
                              <span>HOLD: ( <?php echo $dash_data['all_hold'];?> )</span> </div>
                            <div class="common-flex">
                              <div class="dotted-danger"></div>
                              <span>LOST: ( <?php echo $dash_data['all_lost'];?> )</span> </div>
                          </div>
                          <div class="pipeline-chart-container">
                            <div id="pipeline-chart"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <div class="col-sm-3">
                <div class="card compare-order">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="compare-icon shadow-primary">
                        <svg class="fill-primary">
                          <use href="assets/svg/icon-sprite.svg#doller-return"></use>
                        </svg>
                      </div> 
                    </div>
                  </div>
                  <div class="card-body pt-0"> <span class="f-w-500 c-o-light">Last Month GPM (USD)</span>
                    <h4 class="mb-2"><i class="fa fa-usd"></i> <span class="counter" data-target="<?php echo $dash_data['last_month_gpm_usd'];?>">0</span></h4>
                    <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="58" aria-valuemin="0" aria-valuemax="100">
                      <div class="progress-bar bg-primary" style="width: 58%"></div>
                    </div>
                    <span class="user-growth f-16 f-w-500"><i class="fa fa-hand-point-right text-danger"></i><span class="user-text">LIFTIME USD GPM</span> <span class="txt-success"><?php echo $dash_data['gpm_usd'];?></span></span> </div>
                </div>
              </div>
                <div class="col-sm-3">
                <div class="card compare-order">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="compare-icon shadow-success">
                        <svg class="fill-success">
                          <use href="assets/svg/icon-sprite.svg#doller-return"></use>
                        </svg>
                      </div>
                       
                    </div>
                  </div>
                  <div class="card-body pt-0"> <span class="f-w-500 c-o-light">Last Month GPM (CAD)</span>
                    <h4 class="mb-2"><i class="fa fa-usd"></i> <span class="counter" data-target="<?php echo $dash_data['last_month_gpm_cad'];?>">0</span></h4>
                    <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="58" aria-valuemin="0" aria-valuemax="100">
                      <div class="progress-bar bg-success" style="width: 58%"></div>
                    </div>
                    <span class="user-growth f-16 f-w-500"><i class="fa fa-hand-point-right text-danger"></i><span class="user-text">LIFTIME CAD GPM</span> <span class="txt-success"><?php echo $dash_data['gpm_cad'];?></span></span> </div>
                </div>
              </div>
               <div class="col-sm-3">
                <div class="card compare-order">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div class="compare-icon shadow-warning">
                        <svg class="fill-warning">
                          <use href="assets/svg/icon-sprite.svg#doller-return"></use>
                        </svg>
                      </div>
                       
                    </div>
                  </div>
                  <div class="card-body pt-0"> <span class="f-w-500 c-o-light">Last Month GPM (INR)</span>
                    <h4 class="mb-2"><i class="fa fa-inr"></i> <span class="counter" data-target="<?php echo $dash_data['last_month_gpm_inr'];?>">0</span></h4>
                    <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="58" aria-valuemin="0" aria-valuemax="100">
                      <div class="progress-bar bg-warning" style="width: 58%"></div>
                    </div>
                     <span class="user-growth f-16 f-w-500"><i class="fa fa-hand-point-right text-danger"></i><span class="user-text">LIFTIME INR GPM</span> <span class="txt-success"><?php echo $dash_data['gpm_inr'];?></span></span></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-12 box-col-12">
            <div class="row">
              <div class="col-md-3">
                <div class="card">
                  <div class="card-header card-no-border">
                    <div class="header-top">
                      <div>
                        <h5>Last 6 Month Sold</h5>
                        <span class="f-w-500 c-o-light"><span class="c-o-light f-w-500">
                        <?php  echo date("M d, Y", strtotime(date("Y-m-01", strtotime("-6 months"))))?>
                        -
                        <?php  echo date("M d, Y", strtotime(date('Y-m-d')))?>
                        </span> </span> </div>
                      <div class="dropdown icon-dropdown">
                        <button class="btn dropdown-toggle" id="saleDropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button> 
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="sales-chart-wrapper">
                      <div id="sales-chart"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-9">
                 <div class="card">
              <div class="card-header card-no-border">
                <div class="header-top">
                  <h5>Sale Overview Last 12 Month</h5>
                  <div class="dropdown icon-dropdown">
                    <button class="btn dropdown-toggle" id="financeDropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="financeDropdown"><a class="dropdown-item" href="#">Today</a><a class="dropdown-item" href="#">Yesterday</a><a class="dropdown-item" href="#">This week</a></div>
                  </div>
                </div>
              </div>
              <div class="card-body finance-wrapper pt-0"> 
                <div class="finance-chart-wrapper">
                  <div id="finance-chart"></div>
                </div>
              </div>
            </div>
              </div>
            </div>
          </div>
           
        </div>
      </div>
    </div>
    <?php $crm->get_footer();?>
  </div>
</div>
<?php $crm->get_footer_script();?> 



<script> 

function Sixmonth_Sales_Chart()
{
		$.ajax({
			type: "POST",
			data: {Sixmonth_Sales_Chart: 'Sixmonth_Sales_Chart'},
			url: "dash_ajax.php",
			dataType: "html",
			async: false,
			success: function (data) 
			{   
			 // Sales Chart
			  var ab = data.split("=,="); 
			  var saleChart = {
				series: [
				  {
					name: "Sold",
					data: [ab[6],ab[7],ab[8],ab[9],ab[10],ab[11]],
				  },
				  {
					name: "Hold",
					data: [ab[12],ab[13],ab[14],ab[15],ab[16],ab[17]],
				  },
				  {
					name: "Lost",
					data: [ab[18],ab[19],ab[20],ab[21],ab[22],ab[23]],
				  }, 
				],
				chart: {
				  height: 282,
				  type: "radar",
				  toolbar: {
					show: false,
				  },
				},
				title: {
				  text: undefined,
				},
				fill: {
				  opacity: 0.1,
				},
				markers: {
				  size: 0,
				},
				fill: {
				  type: "solid",
				  colors: ["var(--success-70)", "var(--primary-70)", "var(--warning-70)"],
				},
				stroke: {
				  show: true,
				  width: 2,
				  colors: ["var(--success-70)", "var(--primary-70)", "var(--warning-70)"],
				  curve: "smooth",
				},
				xaxis: {
				  categories: [ab[0],ab[1],ab[2],ab[3],ab[4],ab[5]],
				  labels: {
					show: true,
					style: {
					  colors: "rgba($badge-light-color,0.8)",
					  fontSize: "12px",
					},
				  },
				},
				yaxis: {
				  show: false,
				  tickAmount: 5,
				  tickPlacement: "between",
				},
				legend: {
				  show: true,
				  position: "bottom",
				  horizontalAlign: "center",
				  labels: {
					colors: "rgba(82, 82, 108, 0.8)",
				  },
				  markers: {
					fillColors: ["var(--success-70)", "var(--primary-70)", "var(--warning-70)"],
				  },
				},
				plotOptions: {
				  radar: {
					polygons: {
					  strokeColors: ["#e8e8e8"],
					  strokeDashArray: 2,
					},
				  },
				},
				responsive: [
				  {
					breakpoint: 1538,
					options: {
					  chart: {
						height: 300,
					  },
					},
				  },
				  {
					breakpoint: 1520,
					options: {
					  legend: {
						markers: {
						  strokeWidth: 1,
						},
					  },
					},
				  },
				  {
					breakpoint: 1400,
					options: {
					  chart: {
						height: 295,
					  },
					},
				  },
				  {
					breakpoint: 768,
					options: {
					  chart: {
						offsetY: -20,
					  },
					},
				  },
				],
			  }; 
			  var saleChart = new ApexCharts(document.querySelector("#sales-chart"), saleChart);
			  saleChart.render();
			}  
		 });
}

function Current_Month_GPM_USD()
{
	$.ajax({
			type: "POST",
			data: {Current_Month_GPM: 'Current_Month_GPM'},
			url: "dash_ajax.php",
			dataType: "html",
			async: false,
			success: function (data) 
			{   
			 // Sales Chart
			  var ab = data.split("=,="); 
				var salesChart1 = {
				series: [
				  {
					name: "Sales",
					data: [ab[0],ab[1],ab[2],ab[3],ab[4],ab[5],ab[6],ab[7],ab[8],ab[9],ab[10],ab[11],ab[12],ab[13],ab[14],ab[15],ab[16],ab[17],ab[18],ab[19],ab[20],ab[21],ab[22],ab[23],ab[24],ab[25],ab[26],ab[27],ab[28],ab[29],ab[30]],
				  },
				],
				chart: {
				  height: 90,
				  type: "line",
				  zoom: {
					enabled: false,
				  },
				  offsetY: -20,
				  offsetX: -20,
				  toolbar: {
					show: false,
				  },
				  dropShadow: {
					enabled: true,
					top: 8,
					left: 0,
					blur: 3,
					color: "#54BA4A",
					opacity: 0.2,
				  },
				},
				dataLabels: {
				  enabled: false,
				},
				stroke: {
				  curve: "smooth",
				  width: 2,
				},
				grid: {
				  show: false,
				},
				tooltip: {
				  x: {
					show: false,
				  },
				  z: {
					show: false,
				  },
				},
				colors: ["#54BA4A"],
				fill: {
				  opacity: 1,
				  type: "solid",
				  gradient: {
					shade: "light",
					type: "vertical",
					shadeIntensity: 1,
					opacityFrom: 0.95,
					opacityTo: 1,
					colorStops: [
					  {
						offset: 0,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					  {
						offset: 30,
						color: "#54BA4A",
						opacity: 0.8,
					  },
					  {
						offset: 80,
						color: "#54BA4A",
						opacity: 1,
					  },
					  {
						offset: 100,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					],
				  },
				},
				markers: {
				  discrete: [
					{
					  seriesIndex: 0,
					  dataPointIndex: 11,
					  fillColor: "#65c15c",
					  strokeColor: "var(--white)",
					  size: 5,
					  sizeOffset: 3,
					},
				  ],
				  hover: {
					size: 5,
					sizeOffset: 0,
				  },
				},
				xaxis: {
				  categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				  tooltip: {
					enabled: false,
				  },
				},
				yaxis: {
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				},
				responsive: [
				  {
					breakpoint: 1684,
					options: {
					  chart: {
						width: 280,
					  },
					},
				  },
				  {
					breakpoint: 1582,
					options: {
					  chart: {
						width: 240,
					  },
					},
				  },
				  {
					breakpoint: 1421,
					options: {
					  chart: {
						width: 225,
					  },
					},
				  },
				  {
					breakpoint: 1400,
					options: {
					  chart: {
						width: "100%",
					  },
					},
				  },
				  {
					breakpoint: 716,
					options: {
					  chart: {
						height: 50,
					  },
					},
				  },
				],
				}; 
				var salesChart1 = new ApexCharts(document.querySelector("#sales-chart_usd"), salesChart1);
				salesChart1.render();
		}  
		 });

}
function Current_Month_GPM_CAD()
{
	$.ajax({
			type: "POST",
			data: {Current_Month_GPM: 'Current_Month_GPM'},
			url: "dash_ajax.php",
			dataType: "html",
			async: false,
			success: function (data) 
			{   
			 // Sales Chart
			  var ab = data.split("=,="); 
				var salesChart1 = {
				series: [
				  {
					name: "Sales",
					data: [ab[0],ab[1],ab[2],ab[3],ab[4],ab[5],ab[6],ab[7],ab[8],ab[9],ab[10],ab[11],ab[12],ab[13],ab[14],ab[15],ab[16],ab[17],ab[18],ab[19],ab[20],ab[21],ab[22],ab[23],ab[24],ab[25],ab[26],ab[27],ab[28],ab[29],ab[30]],
				  },
				],
				chart: {
				  height: 90,
				  type: "line",
				  zoom: {
					enabled: false,
				  },
				  offsetY: -20,
				  offsetX: -20,
				  toolbar: {
					show: false,
				  },
				  dropShadow: {
					enabled: true,
					top: 8,
					left: 0,
					blur: 3,
					color: "#54BA4A",
					opacity: 0.2,
				  },
				},
				dataLabels: {
				  enabled: false,
				},
				stroke: {
				  curve: "smooth",
				  width: 2,
				},
				grid: {
				  show: false,
				},
				tooltip: {
				  x: {
					show: false,
				  },
				  z: {
					show: false,
				  },
				},
				colors: ["#54BA4A"],
				fill: {
				  opacity: 1,
				  type: "solid",
				  gradient: {
					shade: "light",
					type: "vertical",
					shadeIntensity: 1,
					opacityFrom: 0.95,
					opacityTo: 1,
					colorStops: [
					  {
						offset: 0,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					  {
						offset: 30,
						color: "#54BA4A",
						opacity: 0.8,
					  },
					  {
						offset: 80,
						color: "#54BA4A",
						opacity: 1,
					  },
					  {
						offset: 100,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					],
				  },
				},
				markers: {
				  discrete: [
					{
					  seriesIndex: 0,
					  dataPointIndex: 11,
					  fillColor: "#65c15c",
					  strokeColor: "var(--white)",
					  size: 5,
					  sizeOffset: 3,
					},
				  ],
				  hover: {
					size: 5,
					sizeOffset: 0,
				  },
				},
				xaxis: {
				  categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				  tooltip: {
					enabled: false,
				  },
				},
				yaxis: {
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				},
				responsive: [
				  {
					breakpoint: 1684,
					options: {
					  chart: {
						width: 280,
					  },
					},
				  },
				  {
					breakpoint: 1582,
					options: {
					  chart: {
						width: 240,
					  },
					},
				  },
				  {
					breakpoint: 1421,
					options: {
					  chart: {
						width: 225,
					  },
					},
				  },
				  {
					breakpoint: 1400,
					options: {
					  chart: {
						width: "100%",
					  },
					},
				  },
				  {
					breakpoint: 716,
					options: {
					  chart: {
						height: 75,
					  },
					},
				  },
				],
				}; 
				var salesChart1 = new ApexCharts(document.querySelector("#sales-chart_cad"), salesChart1);
				salesChart1.render();
		}  
		 });

}
function Current_Month_GPM_INR()
{
	$.ajax({
			type: "POST",
			data: {Current_Month_GPM: 'Current_Month_GPM'},
			url: "dash_ajax.php",
			dataType: "html",
			async: false,
			success: function (data) 
			{   
			 // Sales Chart
			  var ab = data.split("=,="); 
				var salesChart1 = {
				series: [
				  {
					name: "Sales",
					data: [ab[0],ab[1],ab[2],ab[3],ab[4],ab[5],ab[6],ab[7],ab[8],ab[9],ab[10],ab[11],ab[12],ab[13],ab[14],ab[15],ab[16],ab[17],ab[18],ab[19],ab[20],ab[21],ab[22],ab[23],ab[24],ab[25],ab[26],ab[27],ab[28],ab[29],ab[30]],
				  },
				],
				chart: {
				  height: 90,
				  type: "line",
				  zoom: {
					enabled: false,
				  },
				  offsetY: -20,
				  offsetX: -20,
				  toolbar: {
					show: false,
				  },
				  dropShadow: {
					enabled: true,
					top: 8,
					left: 0,
					blur: 3,
					color: "#54BA4A",
					opacity: 0.2,
				  },
				},
				dataLabels: {
				  enabled: false,
				},
				stroke: {
				  curve: "smooth",
				  width: 2,
				},
				grid: {
				  show: false,
				},
				tooltip: {
				  x: {
					show: false,
				  },
				  z: {
					show: false,
				  },
				},
				colors: ["#54BA4A"],
				fill: {
				  opacity: 1,
				  type: "solid",
				  gradient: {
					shade: "light",
					type: "vertical",
					shadeIntensity: 1,
					opacityFrom: 0.95,
					opacityTo: 1,
					colorStops: [
					  {
						offset: 0,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					  {
						offset: 30,
						color: "#54BA4A",
						opacity: 0.8,
					  },
					  {
						offset: 80,
						color: "#54BA4A",
						opacity: 1,
					  },
					  {
						offset: 100,
						color: "#54BA4A",
						opacity: 0.1,
					  },
					],
				  },
				},
				markers: {
				  discrete: [
					{
					  seriesIndex: 0,
					  dataPointIndex: 11,
					  fillColor: "#65c15c",
					  strokeColor: "var(--white)",
					  size: 5,
					  sizeOffset: 3,
					},
				  ],
				  hover: {
					size: 5,
					sizeOffset: 0,
				  },
				},
				xaxis: {
				  categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				  tooltip: {
					enabled: false,
				  },
				},
				yaxis: {
				  labels: {
					show: false,
				  },
				  axisBorder: {
					show: false,
				  },
				  axisTicks: {
					show: false,
				  },
				},
				responsive: [
				  {
					breakpoint: 1684,
					options: {
					  chart: {
						width: 280,
					  },
					},
				  },
				  {
					breakpoint: 1582,
					options: {
					  chart: {
						width: 240,
					  },
					},
				  },
				  {
					breakpoint: 1421,
					options: {
					  chart: {
						width: 225,
					  },
					},
				  },
				  {
					breakpoint: 1400,
					options: {
					  chart: {
						width: "100%",
					  },
					},
				  },
				  {
					breakpoint: 716,
					options: {
					  chart: {
						height: 75,
					  },
					},
				  },
				],
				}; 
				var salesChart1 = new ApexCharts(document.querySelector("#sales-chart_inr"), salesChart1);
				salesChart1.render();
		}  
		 });

}

 
function Docket_Status_Wise()
{ 
  
	var options_pipeline = {
	  series: [<?php echo $dash_data['all_lost'];?>, <?php echo $dash_data['all_hold'];?>, <?php echo $dash_data['all_sold'];?>],
	  labels: ["LOST", "HOLD", "SOLD"],
	  chart: {
		width: 140,
		height: 158,
		type: "donut",
	  },
	  plotOptions: {
		pie: {
		  expandOnClick: false,
		  donut: {
			labels: {
			  show: true,
			  name: {
				show: false,
			  },
			  total: {
				show: true,
				fontSize: "14px",
				fontWeight: 500,
				fontFamily: "Rubik, sans-serif",
				formatter: () => "100%",
			  },
			},
		  },
		},
	  },
	  dataLabels: {
		enabled: false,
	  },
	  colors: ["#fc564a", "#ffb829", "#65c15c"],
	  fill: {
		type: "solid",
	  },
	  legend: {
		show: false,
	  },
	  stroke: {
		width: 0,
	  },
	  responsive: [
		{
		  breakpoint: 1700,
		  options: {
			chart: {
			  height: 155,
			  offsetX: 10,
			},
		  },
		},
		{
		  breakpoint: 1618,
		  options: {
			chart: {
			  height: 150,
			  offsetX: 10,
			},
		  },
		},
		{
		  breakpoint: 1537,
		  options: {
			chart: {
			  height: 170,
			  offsetX: 0,
			},
		  },
		},
		{
		  breakpoint: 992,
		  options: {
			chart: {
			  height: 158,
			  offsetX: 0,
			},
		  },
		},
		{
		  breakpoint: 768,
		  options: {
			chart: {
			  height: 140,
			  offsetX: 0,
			},
		  },
		},
		{
		  breakpoint: 591,
		  options: {
			chart: {
			  height: 130,
			  offsetX: -10,
			},
		  },
		},
		{
		  breakpoint: 480,
		  options: {
			chart: {
			  width: 200,
			},
			legend: {
			  position: "bottom",
			},
		  },
		},
	  ],
	}; 
	var chart_pipeline = new ApexCharts(document.querySelector("#pipeline-chart"), options_pipeline);
	chart_pipeline.render();
 
}

function Sale_Overview()
{
	$.ajax({
			type: "POST",
			data: {Sale_Overview: 'Sale_Overview'},
			url: "dash_ajax.php",
			dataType: "html",
			async: false,
			success: function (data) 
			{   
			 // Sales Chart
			  var ab = data.split("=,="); 
			  
			  var financeChart1 = {
			  series: [
				{
				  name: "Sold",
				  data: [ab[12],ab[13],ab[14],ab[15],ab[16],ab[17],ab[18],ab[19],ab[20],ab[21],ab[22],ab[23]],
				},
				{
				  name: "Hold",
				  data: [ab[24],ab[25],ab[26],ab[27],ab[28],ab[29],ab[30],ab[31],ab[32],ab[33],ab[34],ab[35]],
				},
				{
				  name: "Lost",
				  data: [ab[36],ab[37],ab[38],ab[39],ab[40],ab[41],ab[42],ab[43],ab[44],ab[45],ab[46],ab[47]],
				},
			  ],
			  chart: {
				type: "bar",
				height: 230,
				stacked: true,
				toolbar: {
				  show: false,
				},
			  },
			  plotOptions: {
				bar: {
				  horizontal: false,
				  columnWidth: "50%",
				  borderRadius: 0,
				},
			  },
			  grid: {
				show: false,
				yaxis: {
				  lines: {
					show: true,
				  },
				},
			  },
			  dataLabels: {
				enabled: false,
			  },
			  stroke: {
				width: 2,
				dashArray: 0,
				lineCap: "butt",
				colors: "#fff",
			  },
			  fill: {
				opacity: 1,
			  },
			  legend: {
				show: false,
			  },
			
			  colors: ["#4ca832","#cfbd21","#db482e"],
			  yaxis: {
				min: 0,
				max: 100,
				tickAmount: 4,
				tickPlacement: "on",
				axisBorder: {
				  show: false,
				},
				axisTicks: {
				  show: false,
				},
			  },
			  xaxis: {
				categories: [ab[0],ab[1],ab[2],ab[3],ab[4],ab[5],ab[6],ab[7],ab[8],ab[9],ab[10],ab[11]],
				labels: {
				  style: {
					fontFamily: "Rubik, sans-serif",
				  },
				},
				axisBorder: {
				  show: false,
				},
				axisTicks: {
				  show: false,
				},
			  },
			  responsive: [
				{
				  breakpoint: 1200,
				  options: {
					chart: {
					  height: 235,
					},
				  },
				},
				{
				  breakpoint: 875,
				  options: {
					xaxis: {
					  tickAmount: 6,
					  tickPlacement: "between",
					},
				  },
				},
				{
				  breakpoint: 767,
				  options: {
					plotOptions: {
					  bar: {
						columnWidth: "15px",
					  },
					},
				  },
				},
				{
				  breakpoint: 576,
				  options: {
					plotOptions: {
					  bar: {
						columnWidth: "8px",
					  },
					},
				  },
				},
				{
				  breakpoint: 400,
				  options: {
					plotOptions: {
					  bar: {
						columnWidth: "6px",
					  },
					},
				  },
				},
			  ],
			}; 
			var financeChart1 = new ApexCharts(document.querySelector("#finance-chart"), financeChart1);
			financeChart1.render();  
		}  
		 });

}
$(document).ready(function ()  
{
	(function () 
	{ 
		Current_Month_GPM_INR();
		Current_Month_GPM_CAD();
		Current_Month_GPM_USD();
		Sixmonth_Sales_Chart(); 
		Docket_Status_Wise();
		Sale_Overview();
	})();
});
  

</script>
</body>
</html>