<?php
use Illuminate\Support\Facades\DB;

date_default_timezone_set("Asia/Kolkata");
$todayzDate = date("Y-m-d");


$pickUpCountsArr = array();
$dumpCountsArr = array();
//$zonesArr = array();

foreach($zoneWiseWastePickUpCounts as $wpcnt)
{
    $pickUpCounts = array_push($pickUpCountsArr, $wpcnt->waste_pick_up_counts_in_all_active_zones);
}

$pickUpCounts = implode(",", $pickUpCountsArr);

//echo "<script type='text/javascript'>alert('Pickup counts = $pickUpCounts')</script>";



foreach($zoneWiseWasteDumpCounts as $wdcnt)
{
    $dumpCounts = array_push($dumpCountsArr, $wdcnt->waste_dump_counts_in_all_active_zones);
}

$dumpCounts = implode(",", $dumpCountsArr);

//echo "<script type='text/javascript'>alert('Dump counts = $dumpCounts')</script>";


/*foreach($zones as $zoneCnt)
{
    $zoneNames = array_push($zonesArr, $zoneCnt->title);
}

$zoneNames = implode(",", $zonesArr);*/
//echo "<script>alert('$zoneNames'); </script>";

//echo "<script type='text/javascript'>alert('$todayzDate')</script>";


/*function getTotNumComplaints()
{
  $totComplaints = DB::table("complaints")->count();

  return $totComplaints;
}


function getTotNumComplaintsToday($today)
{
  $totComplaintsToday = DB::table("complaints")->where("raised_on", $today)->count();

  return $totComplaintsToday;
}*/



function getTotNumCandDWastePickedUp()
{
  $totCandDWastePicked = DB::table("pick")->count();

  return $totCandDWastePicked;
}

function getTotNumCandDWastePickedUpToday($today)
{
    $pickUpStart = "";
    $pickUpEnd = "";
    
    $sql1 = DB::select("Select created_at FROM pick");
    if($sql1){
    foreach($sql1 as $pickupdate)
    {
        $pickedOnArr = $pickupdate->created_at;
        
        $pickUp = explode(" ", $pickedOnArr);
        $pickUpDate = $pickUp[0];
        
        //echo "<script type='text/javascript'>alert('Waste Pickup date = $pickUpDate')</script>";    
    }
    
    if($pickUpDate == $today)
    {
        $pickUpStart = $pickUpDate." "."00:00:00";
        $pickUpEnd = $pickUpDate." "."23:59:59";
    }
    
        
    $totCandDWastePickedToday = DB::table("pick")->whereBetween('created_at', [$pickUpStart, $pickUpEnd])->count();
    
    //$totCandDWastePickedToday = DB::table("pick")->where('created_at', '>=', $pickUpStart)->where('created_at', '<=', $pickUpEnd)->count();
    return $totCandDWastePickedToday;
}
}

function getTotNumCandDWasteDumped()
{
  $totCandDWasteDumped = DB::table("dump")->count();

  return $totCandDWasteDumped;
}

function getTotNumCandDWasteDumpedToday($today)
{
    $dumpStart = "";
    $dumpEnd = "";
    
    $sql2 = DB::select("Select created_at FROM dump");
    if($sql2){
    foreach($sql2 as $dumpdate)
    {
        $dumpedOnArr = $dumpdate->created_at;
        
        $dump = explode(" ", $dumpedOnArr);
        $dumpDate = $dump[0];
        
        //echo "<script type='text/javascript'>alert('Waste Dump date = $dumpDate')</script>";    
    }
    
    if($dumpDate == $today)
    {
        $dumpStart = $dumpDate." "."00:00:00";
        $dumpEnd = $dumpDate." "."23:59:59";
    }
        
    $totCandDWasteDumpedToday = DB::table("dump")->whereBetween('created_at', [$dumpStart, $dumpEnd])->count();
    
    //$totCandDWasteDumpedToday = DB::table("dump")->where('created_at', '>=', $dumpStart)->where('created_at', '<=', $dumpEnd)->count();
    return $totCandDWasteDumpedToday;
}
}


function getTotNumCandDWasteUndumped()
{
    $totCandDWastePickedUp = DB::table("pick")->count();
    $totCandDWasteDumped = DB::table("dump")->count();
    
    $totWasteUndumped = $totCandDWastePickedUp-$totCandDWasteDumped;
    $retws = str_replace('-', '', $totWasteUndumped);
    
    return $retws;
}


function getTotNumCandDWasteUndumpedToday($today)
{
    $totCandDWastePickedUpToday = getTotNumCandDWastePickedUpToday($today);   
    $totCandDWasteDumpedUpToday = getTotNumCandDWasteDumpedToday($today);
    
    $totCandDWasteUndumpedToday = abs($totCandDWastePickedUpToday-$totCandDWasteDumpedUpToday);
    
    return $totCandDWasteUndumpedToday;
}


function getTotNumRegVehs()
{
  $totRegVehs = DB::table("customers")->where("status", 1)->count();

  return $totRegVehs;
}


function getTotNumRegVehsToday($today)
{
    $vehRegdStart = "";
    $vehRegdEnd = "";
    
    $sql3 = DB::select("Select created_at FROM customers where status=1");
    foreach($sql3 as $vehRegdDate)
    {
        $vehRegdOnArr = $vehRegdDate->created_at;
        
        $reg = explode(" ", $vehRegdOnArr);
        $vehRegdDate = $reg[0];
        
        //echo "<script type='text/javascript'>alert('Vehicle registered date = $vehRegdDate')</script>";    
    }
    
    if($vehRegdDate == $today)
    {
        $vehRegdStart = $vehRegdDate." "."00:00:00";
        $vehRegdEnd = $vehRegdDate." "."23:59:59";
    }
        
    $totVehsRegdToday = DB::table("customers")->whereBetween('created_at', [$vehRegdStart, $vehRegdEnd])->count();
    
    //$totVehsRegdToday = DB::table("customers")->where('created_at', '>=', $vehRegdStart)->where('created_at', '<=', $vehRegdEnd)->count();
    return $totVehsRegdToday;
}


function getTotActiveVehicles()
{
    //Select c.vno from customers c inner join pick p on c.id=p.cust_id GROUP by c.vno order by c.id asc
    
    $totActiveVehs = DB::table('customers')->join('pick', 'customers.id', '=', 'pick.cust_id')->get(['customers.vno'])->count();

    return $totActiveVehs;
}


function getTotNumActiveVehsToday($today)
{
    $activeVehStart = "";
    $activeVehEnd = "";
    
    $sql4 = DB::select("Select created_at FROM pick where status=1");
    if($sql4){
    foreach($sql4 as $activeVehDate)
    {
        $activeVehArr = $activeVehDate->created_at;
        
        $akt = explode(" ", $activeVehArr);
        $actVehPickDate = $akt[0];
        
        //echo "<script type='text/javascript'>alert('Vehicle registered date = $vehRegdDate')</script>";    
    }
    
    if($actVehPickDate == $today)
    {
        $activeVehStart = $actVehPickDate." "."00:00:00";
        $activeVehEnd = $actVehPickDate." "."23:59:59";
    }
        
    $totActiveVehsToday = DB::table("customers")->join('pick', 'customers.id', '=', 'pick.cust_id')->whereBetween('pick.created_at', [$activeVehStart, $activeVehEnd])->count();
    
    //$totActiveVehsToday = DB::table("customers")->join('pick', 'customers.id', '=', 'pick.cust_id')->where('pick.created_at', '>=', $activeVehStart)->where('pick.created_at', '<=', $activeVehEnd)->count();
    return $totActiveVehsToday;
    }
}
?>

@extends('admin.main')

@section('menubar_script')
@parent

 <link
      rel="stylesheet"
      href="https://js.arcgis.com/4.21/esri/themes/light/main.css"
    />

    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/vendors/chartist.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/vendors/owlcarousel.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/vendors/prism.css') }}">
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    
    <style>
        div.dt-buttons {
position: relative;
float: right;
margin-bottom: 10px;
}

 #viewDiv {
        padding: 0;
        margin: 0;
        height: 350px;
        width: 100%;
      }
    </style>
@endsection

@section('menubar')
@parent
@endsection

@section('leftmenu')
@parent


@endsection

@section('content')

 <div class="page-body">

 <div class="container-fluid">
          <div class="row pt-4">
            <!--<div class="col-xl-2 col-md-12 box-col-12">-->
            <!--  <div class="form-group">-->
            <!--    <label for="exampleFormControlSelect1" style="font-size:17px;"><b>Zone</b></label>-->
            <!--    <select class="form-control" style="background:#fff;box-shadow: rgba(0, 0, 0, 0.35) 0px 2px 5px;" name="zone" id="chosen_zone">-->
            <!--      <option value="">Select...</option>-->
            <!--      -->
            <!--          $zoneData = DB::select("Select id, title FROM zone where status=1");                                                -->

            <!--          foreach($zoneData as $zd)-->
            <!--          {-->
            <!--              $zoneID = $zd->id;-->
            <!--              $zoneTitle = $zd->title;-->

            <!--              ?>-->

           
            <!--              -->
            <!--          }-->
            <!--      ?>-->
            <!--    </select>-->
            <!--  </div>-->
            <!--</div>-->


            <!--<div class="col-xl-2 col-md-12 box-col-12">-->
            <!--  <div class="form-group">-->
            <!--    <label for="exampleFormControlSelect1" style="font-size:17px;"><b>Division</b></label>-->
            <!--    <select class="form-control" style="background:#fff;box-shadow: rgba(0, 0, 0, 0.35) 0px 2px 5px;" name="mlac" id="chosen_mlac">-->
            <!--      <option value="">Select...</option>-->
            <!--    </select>-->
            <!--  </div>-->
            <!--</div>-->

            <!--<div class="col-xl-2 col-md-12 box-col-12">-->
            <!--  <div class="form-group">-->
            <!--    <label for="exampleFormControlSelect1" style="font-size:17px;"><b>Ward</b></label>-->
            <!--    <select class="form-control" style="background:#fff;box-shadow: rgba(0, 0, 0, 0.35) 0px 2px 5px;" name="ward" id="chosen_ward">-->
            <!--      <option value="">Select...</option>                  -->
            <!--    </select>-->
            <!--  </div>-->
            <!--</div>-->


            <!--<div class="col-xl-2 col-md-12 box-col-12">
              <div class="form-group">
                <label for="exampleFormControlInput1" style="font-size:17px;"><b>Date</b></label>
                <input type="date" class="form-control" style="background:#fff;box-shadow: rgba(0, 0, 0, 0.35) 0px 2px 5px;" id="chosen_date">
              </div>
            </div>-->
            
            <!--<div class="col-xl-4 col-md-12 box-col-12 text-end" style="margin-left: 172px; margin-top: 8px">-->
            <!--  <button type="button" class="btn btn-lg btn-success mt-4" id="download_report"><i class="fa-solid fa-file-lines"></i>  Report</button>-->
            <!--</div>-->
          </div>

            <!-- Chart widget top Start-->
            <div class="row pt-4">
            <div class="col-xl-3 col-sm-6 box-col-4">
                <div class="card social-widget-card">
                  <div class="card-body">
                    <div class="media">
                      <div class="social-font"><img class="img-fluid" style="height:40px;width:40px;" src="{{ asset('admin/assets/images/logo/waste1.avif') }}" alt=""> </div>
                      <div class="media-body">
                        <h4>C&D Waste Picked</h4>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col text-center">
                      <h5 class="counter mb-0 font-roboto font-primary mt-1" id="totWastePickedITZ" style="font-size:25px;">{{ getTotNumCandDWastePickedUp() }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Total</h6>   
                      </div>
                      <div class="col text-center">
                        <h5 class="counter mb-0 font-roboto font-primary mt-1" id='totWastePickedITZToday' style="font-size:25px;">{{ getTotNumCandDWastePickedUpToday($todayzDate) }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Today</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 box-col-4">
                <div class="card social-widget-card">
                  <div class="card-body">
                    <div class="media">
                      <div class="social-font"><img class="img-fluid" style="height:40px;width:40px;" src="{{ asset('admin/assets/images/logo/waste1.avif') }}" alt=""> </div>
                      <div class="media-body">
                        <h4>C&D Waste Dumped</h4>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col text-center">
                      <h5 class="counter mb-0 font-roboto font-primary mt-1" id="totWasteDumpedITZ" style="font-size:25px;">{{ getTotNumCandDWasteDumped() }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Total</h6>   
                      </div>
                      <div class="col text-center">
                        <h5 class="counter mb-0 font-roboto font-primary mt-1" id='totWasteDumpedITZToday' style="font-size:25px;">{{ getTotNumCandDWasteDumpedToday($todayzDate) }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Today</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 box-col-4">
                <div class="card social-widget-card">
                  <div class="card-body">
                    <div class="media">
                      <div class="social-font"><img class="img-fluid" style="height:40px;width:40px;" src="{{ asset('admin/assets/images/logo/waste1.avif') }}" alt=""> </div>
                      <div class="media-body">
                        <h4>C&D Waste Undumped</h4>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col text-center">
                      <h5 class="counter mb-0 font-roboto font-primary mt-1" id="totWasteUndumpedITZ" style="font-size:25px;">{{ getTotNumCandDWasteUndumped() }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Total</h6>   
                      </div>
                      <div class="col text-center">
                        <h5 class="counter mb-0 font-roboto font-primary mt-1" id="totWasteUndumpedITZToday" style="font-size:25px;">{{ getTotNumCandDWasteUndumpedToday($todayzDate) }}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Today</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              
              <div class="col-xl-3 col-sm-6 box-col-4">
                <div class="card social-widget-card">
                  <div class="card-body">
                    <div class="media">
                      <div class="social-font"><img class="img-fluid" style="height:40px;width:40px;" src="{{ asset('admin/assets/images/logo/comp.png') }}" alt=""> </div>
                      <div class="media-body">
                        <h4>C&D Waste</h4>
                      </div>
                    </div>
                  </div>
                  @php
                  $vfy = DB::table('cdverify')->select('id')->where('status', 1)->count();
                     $not = DB::table('cdverify')->select('id')->where('status', 2)->count();         
                  @endphp
                  <div class="card-footer">
                    <div class="row">
                      <div class="col text-center">
                      <h5 class="counter mb-0 font-roboto font-primary mt-1" style="font-size:25px;">{{$vfy}}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Verified</h6>   
                      </div>
                      <div class="col text-center">
                        <h5 class="counter mb-0 font-roboto font-primary mt-1"style="font-size:25px;">{{$not}}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Noticed</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              
            </div>

            <div class="row">
              <div class="col-xl-9 col-md-12 box-col-12">
                <div class="card" style=" box-shadow: rgba(0, 0, 0, 0.35) 0px 2px 5px;">
                  <div class="chart-widget-top">
                    <div class="card-body p-2" style="min-height:324px;">
                      <div id="map" style="min-height:310px;border-radius: 15px">
                      </div>
                        <!-- <div id="viewDiv"></div> -->
                    <!--  <div class="row">   
                      <div> 
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d31105.88030556827!2d77.54462225!3d12.956806499999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1685962388351!5m2!1sen!2sin" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                      </div>
                      </div> -->
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-md-12 box-col-12"> 
                <!--<div class="card social-widget-card" style="margin-top: -170px">-->
                
                <div class="card social-widget-card">
                  <div class="card-body">
                    <div class="media">
                      <div class="social-font"><img class="img-fluid" style="height:45px;width:45px;" src="{{ asset('admin/assets/images/logo/vehicle.png') }}" alt=""> </div>
                      <div class="media-body">
                        <h4>Vehicles</h4>
                      </div>
                    </div>
                  </div>
                  <div class="card-footer">
                    <div class="row">
                      <div class="col text-center">
                      <h5 class="counter mb-0 font-roboto font-primary mt-1" style="font-size:25px;">{{getTotNumRegVehs()}}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Registered</h6>   
                      </div>
                      <div class="col text-center">
                        <h5 class="counter mb-0 font-roboto font-primary mt-1"style="font-size:25px;">{{getTotActiveVehicles()}}</h5>
                        <h6 class="font-roboto" style="font-weight:600px;font-size:18px;">Active</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->

          <div class="row">
              <div class="col-xl-7 col-md-12 box-col-12">
                <div class="card o-hidden">
                  <div class="card-header pb-0">
                    <div class="media">
                      <div class="media-body">
                        <h5>Zone Wise Pickup and Dump Comparison</h5>
                      </div>
                       <div class="d-flex p-2">
                        <span class="btn-sm btn-success">Picked</span>&emsp;
                        <span class="btn-sm btn-danger">Dumped</span>
                      </div>
                      <!--<div class="icon-box onhover-dropdown"><i data-feather="more-horizontal"></i>
                        <div class="icon-box-show onhover-show-div">
                          <ul> 
                            <li> <a>
                                 Done</a></li>
                            <li> <a>
                                 Pending</a></li>
                            <li> <a>
                                 Rejected</a></li>
                            <li> <a>In Progress</a></li>
                          </ul>
                        </div>
                      </div>-->
                    </div>
                  </div>
                  <div class="bar-chart-widget">
                    <div class="bottom-content card-body">
                      <div class="row">
                        <div class="col-12">
                          <div id="chart-widget4"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xl-5 col-md-12 box-col-12">
                  <div class="card revenue-category">
                  <div class="card-header card-no-border">
                    <div class="media">
                      <div class="media-body"> 
                        <h5 class="mb-0">Zone wise Comparison</h5>
                      </div>
                      <!--<div class="icon-box onhover-dropdown"><i data-feather="more-horizontal"></i>
                        <div class="icon-box-show onhover-show-div">
                          <ul> 
                            <li> <a>
                                 Done</a></li>
                            <li> <a>
                                 Pending</a></li>
                          </ul>
                        </div>
                      </div>-->
                    </div>
                  </div>
                  <div class="card-body p-5" style="height:370px">
                    <div class="donut-inner">
                      <h5>874</h5>
                      <h6>241 in pending</h6>
                    </div>
                    <div id="revenue-chart"> </div>
                  </div>
                
                </div>
              </div>
              <div class="col-sm-12 col-xl-12 box-col-6">
                <div class="card">
                  <div class="card-header pb-0">
                    <h5>Daily Trend C&D Waste</h5>
                  </div>
                  <div class="card-body">
                    <div id="basic-apex"></div>
                  </div>
                </div>
              </div>
          </div>


        </div>


          </div>


      @if(\Session::get('succes'))
         <div class="position-fixed top-25 end-0 p-3 " style="z-index:1;">
                      <div class="toast defaul-show-toast align-items-center text-white bg-success position-relative" aria-live="assertive" data-bs-autohide="true" aria-atomic="false">
                      <div class="toast-body">{{ \Session::get('succes') }}   
                        <button class="btn-close btn-close-white position-absolute top-50 end-0 translate-middle" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
                      </div>
                    </div>
                    </div>
        @endif
    {{ \Session::forget('succes') }}   
        
        </div>

@endsection

@section('footerbar')
@parent
@endsection


@section('footerbar_script')
@parent



  
    
       
    
<script>
    $(document).ready(function () {
     $('#dtBasicExample').DataTable();
     $('.dataTables_length').addClass('bs-select');

    
     var optionscolumnchart = {
        series: [{
          name: 'Picked',
          data: [{{$pickUpCounts}}]
        }, {
          name: 'Dumped',
          data: [{{$dumpCounts}}]
        }],
        
    legend: {
        show: false
    },
     chart: {
          type: 'bar',
          height: 380
        },
    plotOptions: {
        bar: {
            radius: 10,
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded',
        }
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        colors: ['transparent'],
        curve: 'smooth',
        lineCap: 'butt'
    },
    grid: {
        show: false,
        padding: {
            left: 0,
            right: 0
        }
    },
    xaxis: {
        
        categories: ['Bommanahalli', 'Dasarahalli', 'East', 'Mahadevapura', 'R.R.Nagar', 'South', 'West', 'Yelahanka'],
    },
    yaxis: {
        title: {
            text: 'C&D Waste'
        }
    },
    fill: {
        colors:[zetaAdminConfig.success, zetaAdminConfig.danger, '#51bb25'],
        type: 'gradient',
        gradient: {
            shade: 'light',
            type: 'vertical',
            shadeIntensity: 0.1,
            inverseColors: false,
            opacityFrom: 1,
            opacityTo: 0.9,
            stops: [0, 100]
        }
    },

    tooltip: {
        y: {
            formatter: function (val) {
                return val;
            }
        }
    }
    };


  var chartcolumnchart = new ApexCharts(
      document.querySelector("#chart-widget4"),
      optionscolumnchart
  );
  chartcolumnchart.render();

     $('#chosen_zone').on('change', function() 
    {
        var zone_num = this.value;
        $("#chosen_mlac").html('');
        $('#chosen_ward').html('');

        $.ajax({
            url:"{{url('get-divisions')}}",
            type: "GET",

            data: 
            {
                zoneNum: zone_num,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {
                $('#chosen_mlac').html('<option value="">Select...</option>'); 
                $("#chosen_ward").html('<option value="">Select...</option>');
                
                $.each(result.divisions,function(key,value)
                {
                    $("#chosen_mlac").append('<option value="'+value.id+'">'+value.name+'</option>');
                }); 
            }
        });
        
        
        getWastePickedTotalCntInThisZone();
        getWastePickedCntInThisZoneToday();
        
        getWasteDumpedTotalCntInThisZone();
        getWasteDumpedCntInThisZoneToday();
        
        getWasteUndumpedTotalCntInThisZone();
        getWasteUndumpedCntInThisZoneToday();
    }); 


    $('#chosen_mlac').on('change', function() 
    {
        var mlac_num = this.value;        
        $("#chosen_ward").html('');

        $.ajax({
            url:"{{url('get-wards')}}",
            type: "GET",

            data: 
            {
                divisionNum: mlac_num,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#chosen_ward').html('<option value="">Select...</option>'); 
                
                $.each(result.wards,function(key,value)
                {
                    $("#chosen_ward").append('<option value="'+value.id+'">'+value.name+'</option>');
                });
            }            
        });
        
        getWastePickedTotalCntInThisZoneAndDivision();
        getWastePickedCntInThisZoneAndDivisionToday();
        
        getWasteDumpedTotalCntInThisZoneAndDivision();
        getWasteDumpedCntInThisZoneAndDivisionToday();
        
        getWasteUndumpedTotalCntInThisZoneAndDivision();
        getWasteUndumpedCntInThisZoneAndDivisionToday();
    });
    
    
    
    $('#chosen_ward').on('change', function()
    {
        getWastePickedTotalCntInThisZoneDivisionAndWard();
        getWastePickedCntInThisZoneDivisionAndWardToday();
        
        getWasteDumpedTotalCntInThisZoneDivisionAndWard();
        getWasteDumpedCntInThisZoneDivisionAndWardToday();
        
        getWasteUndumpedTotalCntInThisZoneDivisionAndWard();
        getWasteUndumpedCntInThisZoneDivisionAndWardToday();
    });
    
    $('#chosen_date').on('change', function()
    {
        var zone = $('#chosen_zone').val();
        var division = $('#chosen_mlac').val();
        var ward = $('#chosen_ward').val();
        var selectDate = $('#chosen_date').val();
        
        if(zone != "" && division != "" && ward != "" && selectDate != "")
        {
            getWastePickedTotalCntInThisZoneDivisionWardAndDateChosen();
            getWastePickedCntInThisZoneDivisionWardAndDateChosenToday();
            
            getWasteDumpedTotalCntInThisZoneDivisionWardAndDate();
            getWasteDumpedCntInThisZoneDivisionWardAndDateToday();
            
            getWasteUndumpedTotalCntInThisZoneDivisionWardAndDate();
            getWasteUndumpedCntInThisZoneDivisionWardAndDateToday();   
        }
        
        else
        {
            getWastePickedTotalCntForDateChosen();
            getWastePickedCntForDateChosenToday();
            
            getWasteDumpedTotalCntForDateChosen();
            getWasteDumpedCntForDateChosenToday();
            
            getWasteUndumpedTotalCntForDateChosen();
            getWasteUndumpedCntForDateChosenToday();
        }
    });
    
    
    $('#download_report').click(function() {
       
       /*var inp1 = $("#chosen_zone").val();
       var inp2 = $('#chosen_mlac').val();
       var inp3 = $('#chosen_ward').val();
       var dayte = $("#chosen_date").val();
       
       if(inp1 == "")
       {
           alert("Please select a zone");
           document.getElementById("chosen_zone").focus();
           return false;
       }
       
       else
           alert("Selected zone = "+inp1+"\nSelected division = "+inp2+"\nSelected ward = "+inp3+"\nSelected date = "+dayte);*/
       
    });    


     });
  </script>
  
  
<script>
  //Only Zone
  
  function getWastePickedTotalCntInThisZone()
  {
      var i1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDPickedCntsInThisZone') }}",
            type: "GET",

            data: 
            {
                zone : i1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWastePickedITZ").html(result.wasteTotalPckITZCnt);
            }            
      });
  }
  
  
  function getWastePickedCntInThisZoneToday()
  {
      var r1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getCandDPickedCntInThisZoneToday') }}",
            type: "GET",

            data: 
            {
                zone : r1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWastePickedITZToday').html(result.wastePckITZCntToday);
            }            
      });
  }
  
  function getWasteDumpedTotalCntInThisZone()
  {
      var i1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDDumpedCntsInThisZone') }}",
            type: "GET",

            data: 
            {
                dumpingzone : i1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWasteDumpedITZ").html(result.wasteTotalDmpITZCnt);
            }            
      });
  }
  
  function getWasteDumpedCntInThisZoneToday()
  {
      var r1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getCandDDumpedCntInThisZoneToday') }}",
            type: "GET",

            data: 
            {
                dumpingzone : r1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteDumpedITZToday').html(result.wasteTotalDmpITZCntToday);
            }            
      });
  }
  
  function getWasteUndumpedTotalCntInThisZone()
  {
      var r1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDUndumpedCntInThisZone') }}",
            type: "GET",

            data: 
            {
                zone : r1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZ').html(result.wasteTotalUndumpedITZCnt);
            }            
      });
  }
  
  function getWasteUndumpedCntInThisZoneToday()
  {
      var r1 = $("#chosen_zone").val();
      
      $.ajax({
            url:"{{ url('/getCandDUndumpedCntInThisZoneToday') }}",
            type: "GET",

            data: 
            {
                zone : r1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZToday').html(result.wasteUndumpedITZCntToday);
            }            
      });
  }
  
  
  //Zone and Division
  
  function getWastePickedTotalCntInThisZoneAndDivision()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDPickedCntsInThisZoneAndDivision') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWastePickedITZ").html(result.wasteTotalPckITZnDCnt);
            }            
      });
  }
  
  function getWastePickedCntInThisZoneAndDivisionToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getCandDPickedCntInThisZoneAndDivisionToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWastePickedITZToday').html(result.wastePckITZnDCntToday);
            }            
      });
  }
  
  
  function getWasteDumpedTotalCntInThisZoneAndDivision()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDDumpedCntsInThisZoneAndDivision') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWasteDumpedITZ").html(result.wasteTotalDmpITZnDCnt);
            }            
      });
  }
  
  function getWasteDumpedCntInThisZoneAndDivisionToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getCandDDumpedCntInThisZoneAndDivisionToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteDumpedITZToday').html(result.wasteDmpITZnDCntToday);
            }            
      });
  }
  
  function getWasteUndumpedTotalCntInThisZoneAndDivision()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDUndumpedCntInThisZoneAndDivision') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZ').html(result.wasteTotalUndumpedITZCnt);
            }            
      });
  }
  
  function getWasteUndumpedCntInThisZoneAndDivisionToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      
      $.ajax({
            url:"{{ url('/getCandDUndumpedCntInThisZoneAndDivisionToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZToday').html(result.wasteUndumpedITZCntToday);
            }            
      });
  }
  
  
  
  //Zone, Division and Ward
  
  function getWastePickedTotalCntInThisZoneDivisionAndWard()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDPickedCntsInThisZoneDivisionAndWard') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWastePickedITZ").html(result.wasteTotalPckITZDnWCnt);
            }            
      });
  }
  
  
  function getWastePickedCntInThisZoneDivisionAndWardToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getCandDPickedCntInThisZoneDivisionAndWardToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWastePickedITZToday').html(result.wastePckITZDnWCntToday);
            }            
      });
  }
  
  function getWasteDumpedTotalCntInThisZoneDivisionAndWard()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDDumpedCntsInThisZoneDivisionAndWard') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWasteDumpedITZ").html(result.wasteTotalDmpITZDnWCnt);
            }            
      });
  }
  
  function getWasteDumpedCntInThisZoneDivisionAndWardToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getCandDDumpedCntInThisZoneDivisionAndWardToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteDumpedITZToday').html(result.wasteTotalDmpITZDnWCntToday);
            }            
      });
  }
  
  function getWasteUndumpedTotalCntInThisZoneDivisionAndWard()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDUndumpedCntInThisZoneDivisionAndWard') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZ').html(result.wasteTotalUndumpedITZDnWCnt);
            }            
      });
  }
  
  function getWasteUndumpedCntInThisZoneDivisionAndWardToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      
      $.ajax({
            url:"{{ url('/getCandDUndumpedCntInThisZoneDivisionAndWardToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZToday').html(result.wasteUndumpedITZDnWCntToday);
            }            
      });
  }
  
  
  //Zone, Division, Ward and Date selection filters
  
  function getWastePickedTotalCntInThisZoneDivisionWardAndDateChosen()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDPickedCntsInThisZoneDivisionWardAndDate') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWastePickedITZ").html(result.wasteTotalPckITZDWnDateCnt);
            }            
      });
  }
  
  
  function getWastePickedCntInThisZoneDivisionWardAndDateChosenToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      //alert("Zone ID = "+zoneInp1+"\nDivision ID = "+diviInp2+"\nWard ID = "+wardInp3+"\nSelected date = "+dateInp4);
      
      $.ajax({
            url:"{{ url('/getCandDPickedCntInThisZoneDivisionWardAndDateToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWastePickedITZToday').html(result.wastePckITZDWnDateCntToday);
            }            
      });
  }
  
  function getWasteDumpedTotalCntInThisZoneDivisionWardAndDate()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDDumpedCntsInThisZoneDivisionWardAndDate') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWasteDumpedITZ").html(result.wasteTotalDmpITZDWnDateCnt);
            }            
      });
  }
  
  function getWasteDumpedCntInThisZoneDivisionWardAndDateToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      //alert("Zone ID = "+zoneInp1+"\nDivision ID = "+diviInp2+"\nWard ID = "+wardInp3+"\nSelected date = "+dateInp4);
      
      $.ajax({
            url:"{{ url('/getCandDDumpedCntInThisZoneDivisionWardAndDateToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteDumpedITZToday').html(result.wasteTotalDmpITZDWnDateCntToday);
            }            
      });
  }
  
  function getWasteUndumpedTotalCntInThisZoneDivisionWardAndDate()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDUndumpedCntInThisZoneDivisionWardAndDate') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZ').html(result.wasteTotalUndumpedITZDWnDateCnt);
            }            
      });
  }
  
  function getWasteUndumpedCntInThisZoneDivisionWardAndDateToday()
  {
      var zoneInp1 = $("#chosen_zone").val();
      var diviInp2 = $("#chosen_mlac").val();
      var wardInp3 = $("#chosen_ward").val();
      var dateInp4 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getCandDUndumpedCntInThisZoneDivisionWardAndDateToday') }}",
            type: "GET",

            data: 
            {
                zone : zoneInp1,
                mlacons : diviInp2,
                ward : wardInp3,
                selectDate : dateInp4,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZToday').html(result.wasteUndumpedITZDWnDateCntToday);
            }            
      });
  }
  
  //Only Date filter
  
  function getWastePickedTotalCntForDateChosen()
  {
      var dateInp1 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDPickedCntsForThisDate') }}",
            type: "GET",

            data: 
            {
                chosenDate : dateInp1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWastePickedITZ").html(result.wasteTotalPckFTDCnt);
            }            
      });
  }
  
  function getWastePickedCntForDateChosenToday()
  {
      $.ajax({
            url:"{{ url('/getCandDPickedCntForTodayzDate') }}",
            type: "GET",

            data: 
            {
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWastePickedITZToday').html(result.wastePckForTodayCnt);
            }            
      });
  }
  
  function getWasteDumpedTotalCntForDateChosen()
  {
      var dateInp1 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDDumpedCntsForThisDate') }}",
            type: "GET",

            data: 
            {
                chosenDumpDate : dateInp1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $("#totWasteDumpedITZ").html(result.wasteTotalDmpFTDCnt);
            }            
      });
  }
  
  function getWasteDumpedCntForDateChosenToday()
  {
      $.ajax({
            url:"{{ url('/getCandDDumpedCntForTodayzDate') }}",
            type: "GET",

            data: 
            {
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteDumpedITZToday').html(result.wasteDmpForTodayCnt);
            }            
      });
  }
  
  function getWasteUndumpedTotalCntForDateChosen()
  {
      var dateInp1 = $('#chosen_date').val();
      
      $.ajax({
            url:"{{ url('/getTotalCandDUndumpedCntForThisDate') }}",
            type: "GET",

            data: 
            {
                undumpDate : dateInp1,
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZ').html(result.wasteTotalUndumpedFTDCnt);
            }            
      });
  }
  
  function getWasteUndumpedCntForDateChosenToday()
  {
      $.ajax({
            url:"{{ url('/getCandDUndumpedCntForTodayzDate') }}",
            type: "GET",

            data: 
            {
                _token: '{{csrf_token()}}' 
            },

            dataType : 'json',

            success: function(result)
            {                 
                $('#totWasteUndumpedITZToday').html(result.wasteUndumpedForTodayCnt);
            }            
      });
  }
</script>
   <script src="{{ asset('admin/assets/js/chart/chartjs/chart.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/chart/chartist/chartist.js') }}"></script>
    <script src="{{ asset('admin/assets/js/chart/chartist/chartist-plugin-tooltip.js') }}"></script>
    <script src="{{ asset('admin/assets/js/chart/apex-chart/apex-chart.js') }}"></script>
    <script src="{{ asset('admin/assets/js/chart/apex-chart/stock-prices.js') }}"></script>
    <script src="{{ asset('admin/assets/js/prism/prism.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/counter/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/counter/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/counter/counter-custom.js') }}"></script>
    <script src="{{ asset('admin/assets/js/owlcarousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('admin/assets/js/owlcarousel/owl-custom.js') }}"></script>
    <script src="{{ asset('admin/assets/js/dashboard/dashboard_2.js') }}"></script>
    <!--<script src="{{ asset('admin/assets/js/chart-widget.js') }}"></script>-->
    <script src="{{ asset('admin/assets/js/chart/apex-chart/apex-chart.js')}}"></script>
    <script src="{{ asset('admin/assets/js/chart/apex-chart/stock-prices.js')}}"></script>
    <script src="{{ asset('admin/assets/js/chart/apex-chart/chart-custom.js')}}"></script>
    


    <script src="{{ asset('admin/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.autoFill.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.select.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.keyTable.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.colReorder.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.fixedHeader.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.rowReorder.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/datatable/datatable-extension/dataTables.scroller.min.js') }}"></script>
  <script src="{{ asset('admin/assets/js/datatable/datatable-extension/custom.js') }}"></script>
    

<script>(g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});
  var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));
  e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);
  a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));
  a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));
  d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})
  ({key: "AIzaSyAzhEbRtsoayqY94uOYInJIPCJp5Y6e7cY", v: "weekly"});
</script>
<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>

<script>
    var geodata = [];
    @foreach($picks as $location)
      @if($location->latit)        
        geodata.push({lat:{{explode(',', $location->latit)[0]}},
                      lng:{{explode(',', $location->latit)[1]}},
                      dark: '#FEBE10',
                      light: '#FFFF00',
                      date: '{{$location->created_at}}',
                      waste: '{{$location->waste}}',
                      phone: '{{$location->phone}}',
                      descp: '{{$location->descp}}',
                      zone: '{{$location->zone_name}}',
                      division: '{{$location->division_name}}',
                      ward: '{{$location->ward_name}}',
                      img: '{{$location->img}}',
                      type:'pick'
        });
      @endif
    @endforeach
    @foreach($dumps as $location)
      @if($location->latit)        
      geodata.push({lat:{{explode(',', $location->latit)[0]}},
                    lng:{{explode(',', $location->latit)[1]}},
                    dark: '{{$location->dark}}',
                    light:'{{$location->light}}',
                    date: '{{$location->created_at}}',
                    descp: '{{$location->descp}}',
                    status: '{{$location->dstatus}}',
                    zone: '{{$location->zone_name}}',
                    division: '{{$location->division_name}}',
                    ward: '{{$location->ward_name}}',
                    img: '{{$location->img}}',
                    type: 'dump'
      });
      @endif
    @endforeach
    async function initMap() {
      const { Map, InfoWindow } = await google.maps.importLibrary("maps");
      const { AdvancedMarkerElement, PinElement } = await google.maps.importLibrary(
        "marker",
      );
      const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 10, 
        center: { lat: 12.9716, lng: 77.5946 },
        mapId: "ZONE_SERVEY_MAP",
      });
      const infoWindow = new google.maps.InfoWindow({
        content: "",
        disableAutoPan: true,
      });

      const markers = geodata.map((data, i) => {
        const pinGlyph = new google.maps.marker.PinElement({
          // glyph: ,
          background: data.light,
          borderColor: data.dark,
          glyphColor: data.dark,
        });
        const marker = new google.maps.marker.AdvancedMarkerElement({
          position: { lat: data.lat, lng: data.lng },
          content: pinGlyph.element,
        });
        // open info window when marker is clicked
        let content = '';
        marker.addListener("click", () => {
          content = '<div><img src="'+data.img+'" /></div>'+
                    '<div><b>Date & Time:</b>'+data.date+'</div>'+
                    '<div><b>Zone:</b>'+data.zone+'</div>'+
                    '<div><b>Division:</b>'+data.division+'</div>'+
                    '<div><b>Ward:</b>'+data.ward+'</div>';
          if(data.type == 'pick'){
            content = '<h3>Pick Up Information</h3>' + content + '<div><b>House/Site Owner:</b>'+data.descp+'</div>'+
                                '<div><b>Mobile Number:</b>'+data.phone+'</div>'+
                                '<div><b>Waste Type:</b>'+data.waste+'</div>';
          }
          if(data.type == 'dump'){
            content = '<h3>Dump Information</h3>' + content + '<div><b>Owner Address:</b>'+data.descp+'</div>'+
                                '<div><b>Status:</b>'+data.status+'</div>';
          }
          infoWindow.setContent(content);
          infoWindow.open(map, marker);
        }); 
          return marker;
      });
      new markerClusterer.MarkerClusterer({ markers, map });

    let areaPolygon = [];
    let Coords = '';
    let bermudaTriangle = '';
    let random_color = '#FF0000';
    @foreach($zones as $key => $zone)
      areaPolygon = [];
        @php 
          $boundries = explode('|', $zone->boundry);
        @endphp
        @foreach($boundries as $boundry)
          @php
            $cords = explode(',',$boundry);
          @endphp
          Coords = {lat: {{$cords[0]}}, lng: {{$cords[1]}}};
          areaPolygon.push(Coords);
        @endforeach
      random_color = "{{$zone->color??'#FF0000'}}";
      bermudaTriangle = new google.maps.Polygon({
        paths: areaPolygon,
        strokeColor: random_color,
        strokeOpacity: 1,
        strokeWeight: 2,
        fillColor: random_color,
        fillOpacity: 0.2,
      });
      bermudaTriangle.setMap(map);
    @endforeach

    }

    initMap();
  </script>


{{--
<script src="https://cdnjs.cloudflare.com/ajax/libs/gl-matrix/2.8.1/gl-matrix.js"></script>
<script src="https://js.arcgis.com/4.21/"></script>
<script>
      require([
      "esri/config",
    "esri/Map",
    "esri/portal/Portal", 
    "esri/core/watchUtils",
    "esri/core/promiseUtils",
    "esri/views/SceneView",
    "esri/views/MapView",
    "esri/Graphic",
    "esri/layers/GroupLayer",
    "esri/layers/FeatureLayer",
    "esri/widgets/LayerList", 
    "esri/widgets/Search",
    "esri/widgets/Search/SearchSource",
    "esri/geometry/geometryEngine",
    "esri/widgets/BasemapGallery", 
    "esri/layers/KMLLayer",
    "esri/layers/GeoJSONLayer",
    "esri/layers/support/LabelClass",
    "esri/smartMapping/statistics/uniqueValues",
    "esri/Basemap",
    "esri/layers/GraphicsLayer",
    "esri/views/2d/layers/BaseLayerViewGL2D",
    "esri/request",
    "esri/geometry/Point",
    "esri/symbols/PictureMarkerSymbol",
    "esri/symbols/IconSymbol3DLayer",
    "esri/geometry/support/webMercatorUtils",
    "esri/widgets/ScaleBar",
    "esri/widgets/Legend",
    "esri/widgets/Expand",
    "esri/widgets/Fullscreen",
    "esri/widgets/Home"
      ], (esriConfig,
      Map,
      Portal,
      watchUtils,
      promiseUtils,
      SceneView,
      MapView,
      Graphic, 
      GroupLayer,
      FeatureLayer,
      LayerList,
      Search,
      SearchSource,
      geometryEngine,
      BasemapGallery,
      KMLLayer,
      GeoJSONLayer,
      LabelClass,
      uniqueValues,
      Basemap,
      GraphicsLayer,
      BaseLayerViewGL2D,
      esriRequest,
      Point,
      PictureMarkerSymbol,
      IconSymbol3DLayer,
      webMercatorUtils,
      ScaleBar,
      Legend,
      Expand,
      Fullscreen,
      Home) => {
        esriConfig.apiKey = "AAPK0c32d8dcba504927b1f369d7b7dee4855iLJ5rRL-0KMwyaQMYYSGvLGwP_B-uNu6h1ud4vHx-z8mXc_aeJjnDjBT93iTZYg";
        esriConfig.portalUrl = "https://jsapi.maps.arcgis.com";
        let pointType = "number";
        const alldata = new GraphicsLayer({
                title: "Data",
              });
       const initialGraphicsCoordinates = [
          
          ];
        const initialGraphics = initialGraphicsCoordinates.map(
          (coordinates) => {
            return new Graphic({
              geometry: {
                type: "point",
                latitude: coordinates[0],
                longitude: coordinates[1]
              },
              symbol: {
                type: "cim",
                data: {
                  type: "CIMSymbolReference",
                  symbol: getPointSymbolData(temp)
                }
              }
            });
          }
        );

        
        const graphicsLayer = new GraphicsLayer({
          graphics: initialGraphics,
          title: "Zone Wise Dump",
        });
      

        const map = new Map({
          basemap: "streets-navigation-vector",
          //layers: [layer]
        });

        const view = new MapView({
          container: "viewDiv",
          center: [77.5946,12.9716],
          zoom: 10,
          map: map
        });

        const scalebar = new ScaleBar({
          view: view
        });
        view.ui.add(scalebar, "bottom-left");
        
    function createFillSymbol(value, color) {
      return {
        "value": value,
        "symbol": {
          "color": color,
          "type": "simple-fill",
          "style": "solid",
          "outline": {
            "width": 1,
            "color": "black",
          }
        },
        "label": value
      };
    }
    const openzoneRenderer = {
      type: "unique-value",
      field: "ZONE",
      uniqueValueInfos: [
        createFillSymbol("Dasarahalli", "#708090"),
        createFillSymbol("West", "#8FBC8F"),
        createFillSymbol("South", "#814CA7"),	
        createFillSymbol("Bommanahalli", "#FF7F50"),
        createFillSymbol("East", "#BC8F8F"),
        createFillSymbol("RR Nagara", "#4169E1"),
        createFillSymbol("Mahadevapura", "#3CB371"),
        createFillSymbol("Yelahanka", "#20B2AA"),
      ]
    };
        const zoneboundaryLayer = new FeatureLayer({
          url:
            "https://services7.arcgis.com/PVhiR1dVuMSOD2an/arcgis/rest/services/Bangalore_Zones/FeatureServer/0",
          renderer: openzoneRenderer,
          opacity:0.5,
          title: "ZONE Boundary",
          labelsVisible:true,
          popupTemplate: {
            // autocasts as new PopupTemplate()
            title: "{ZONE}",
            content: '<a>{Active} Cases</a>',
            fieldInfos: [
              {
                fieldName: "Active",
                format: {
                  digitSeparator: true,
                  places: 0
                }
              },
              {
                fieldName: "populationToPolygonSizeRating",
                format: {
                  digitSeparator: true,
                  places: 0
                }
              }
            ]
          }
        });

      //  map.add(zoneboundaryLayer);
      const apiurl = "{{url('/')}}/api/location/all";
      const zonelayer = new KMLLayer({
        
        url: "https://gist.githubusercontent.com/Rajithraju/81b3abe6c6522bb4d51707b0c37f82a5/raw/039f821d3429195dd892b27a11b376ba3f2f95bf/zonemap.kml",
        title: "Wards",
      });
        map.add(zonelayer)
        

     // zonecount(apiurl)


      
      var countone
      var pointGraphiccases
      var points
      var status
      
      loaddata(apiurl)

      function loaddata(url){
              $.getJSON(url, {
              tags: "cdwms",
              tagmode: "any",
              format: "json"
              }).done(function(data) {
                 countone = data.result.length;
                 $.each(data.result, function (key, value) {
                        if(value.latitude && value.longitude){
                          var latitude = value.latitude.replace(/["']/g, "");;
                            var longitude = value.longitude.replace(/["']/g, "");;
                            manurlone="http://maps.google.com/mapfiles/kml/paddle/blu-circle.png";
                            status = "Picked";
                           /*  if(value.pick == "picked" && value.dump == "not dumped"){
                              manurlone="http://maps.google.com/mapfiles/kml/paddle/blu-circle.png";
                              status = "Picked";
                            }
                            else if(value.pick == "picked" && value.dump == "disposed"){
                              manurlone ="http://maps.google.com/mapfiles/kml/paddle/ylw-circle.png";
                              status = "Disposed";
                            }  */
                           /*  else if(value.patient_status == "Unattended"){
                              manurlone ="https://img.icons8.com/ios-filled/50/E74C3C/standing-man.png";
                            }
                            else{
                              manurlone ="https://img.icons8.com/ios-filled/50/4a90e2/standing-man.png";
                            } */
                            console.log(latitude+","+longitude)
                            points = {
                              type: "point",  // autocasts as new Point()
                              longitude: longitude,
                              latitude: latitude
                            };
                            var lineAtt;
                            addcases(key,points,value,manurlone,status);
                        
                           
                        }

                  });

              });
            }
            
      function addcases(key,point,value,url,status){
        
                const wstsymbol = {
                    type: "picture-marker",  // autocasts as new PictureMarkerSymbol()
                    url: url,
                    width: "22px",
                    height: "22px"
                  };
                  
                  var lineAtt = {
                  "Status": status,
                  "Zone": value.zone,
                  "Division": value.division,
                  "Ward": value.ward,
                };
                popuptemp ={
                    title: "{Status}",
                    content: [
                      {
                        type: "fields",
                        fieldInfos: [
                          {
                            fieldName: "Status"
                          },
                          {
                            fieldName: "Zone"
                          },
                          {
                            fieldName: "Division"
                          },
                          {
                            fieldName: "Ward"
                          }
                        ]
                      }
                    ]
                  }
                  pointGraphiccases = new Graphic({
                              geometry: points,
                              attributes:lineAtt,
                              symbol: wstsymbol,
                             popupTemplate: popuptemp
                            });
                alldata.add(pointGraphiccases);
                  if (key+1 === countone) {
                    map.add(alldata)
                  }
              
              }
              alldata.visible = false;


              

              //--------ZONE COUNT-------



    const countapiurl = "{{url('/')}}/api/dump/all";
     zonecount(countapiurl);

      function zonecount(apiurl) {
              
              $.getJSON(apiurl, {
              tags: "mount rainier",
              tagmode: "any",
              format: "json"
            }).done(function(data) {
              var response=Object.values(data.result);
              var len = response.length -1;
              var largest =0;
              var resp
              console.log(response)
              /* for (var i=0; i< len ;i++){
                 resp= response[i].positive_cases;
                if (parseInt(resp)>largest) {
                      largest=parseInt(resp);
                       larg = largest;
                  }
              } */
              
              $.each(response, function (key, value) { 
                console.log(value)
                outlinecolor = [127, 255, 212, 255];
               /*  countpercentage = (parseInt(value.positive_cases)*100)/larg;
                if(countpercentage >= 90){
                  outlinecolor = [240, 0, 0, 255];
                }
                else if(countpercentage < 90 && countpercentage > 30){
                  outlinecolor = [255, 165, 0, 255];
                }
                else{
                  outlinecolor = [127, 255, 212, 255];
                } */
                var res = value.lattitude
                var restwo = value.longitude
                 point = {
                  type: "point",  // autocasts as new Point()
                  longitude: restwo,
                  latitude:res
                };
                symbcolor = [39, 129, 153, 255],
                addmarker("cases",point,value.count,outlinecolor,symbcolor)
            });
              });
        
            }


      function addmarker(type,point,count,outlinecolor,colorone){
              var casescount = count;

              console.log(count,outlinecolor,colorone)
              const cimSymbol = {
                type: "cim",
                // gets JSON data defining CIMPointSymbol
                data: {
                  type: "CIMSymbolReference",
                  symbol: getPointSymbolData(count,outlinecolor,colorone)
                }
              };

              let pointGraphic = new Graphic({
              geometry: point,
              symbol: cimSymbol
            });
           
              graphicsLayer.add(pointGraphic);
         
           
            }


      function getPointSymbolData(count,color,smcolor) {
          return {
            type: "CIMPointSymbol",
            symbolLayers: [
              {
                type: "CIMVectorMarker",
                enable: true,
                size: 32,
                colorLocked: true,
                anchorPointUnits: "Relative",
                frame: { xmin: -5, ymin: -5, xmax: 5, ymax: 5 },
                markerGraphics: [
                  {
                    type: "CIMMarkerGraphic",
                    geometry: { x: 0, y: 0 },
                    symbol: {
                      type: "CIMTextSymbol",
                      fontFamilyName: "Arial",
                      fontStyleName: "Bold",
                      height: 4,
                      horizontalAlignment: "Center",
                      offsetX: 0,
                      offsetY: 5.5,
                      symbol: {
                        type: "CIMPolygonSymbol",
                        symbolLayers: [
                          {
                            type: "CIMSolidFill",
                            enable: true,
                            color: [255, 255, 255, 255]
                          }
                        ]
                      },
                      verticalAlignment: "Center"
                    },
                    textString: pointType === "number" ? String(count): String.fromCharCode(64 + letterIndex++)
                  }
                ],
                scaleSymbolsProportionally: true,
                respectFrame: true
              },
              {
                type: "CIMVectorMarker",
                enable: true,
                anchorPoint: { x: 0, y: -0.5 },
                anchorPointUnits: "Relative",
                size: 36.8,
                frame: { xmin: 0.0, ymin: 0.0, xmax: 17.0, ymax: 17.0 },
                markerGraphics: [
                  {
                    type: "CIMMarkerGraphic",
                    geometry: {
                      rings: [
                        [
                          [8.5, 0.2],
                          [7.06, 0.33],
                          [5.66, 0.7],
                          [4.35, 1.31],
                          [3.16, 2.14],
                          [2.14, 3.16],
                          [1.31, 4.35],
                          [0.7, 5.66],
                          [0.33, 7.06],
                          [0.2, 8.5],
                          [0.33, 9.94],
                          [0.7, 11.34],
                          [1.31, 12.65],
                          [2.14, 13.84],
                          [3.16, 14.86],
                          [4.35, 15.69],
                          [5.66, 16.3],
                          [7.06, 16.67],
                          [8.5, 16.8],
                          [9.94, 16.67],
                          [11.34, 16.3],
                          [12.65, 15.69],
                          [13.84, 14.86],
                          [14.86, 13.84],
                          [15.69, 12.65],
                          [16.3, 11.34],
                          [16.67, 9.94],
                          [16.8, 8.5],
                          [16.67, 7.06],
                          [16.3, 5.66],
                          [15.69, 4.35],
                          [14.86, 3.16],
                          [13.84, 2.14],
                          [12.65, 1.31],
                          [11.34, 0.7],
                          [9.94, 0.33],
                          [8.5, 0.2]
                        ]
                      ]
                    },
                    symbol: {
                      type: "CIMPolygonSymbol",
                      symbolLayers: [
                      {
                          type: "CIMSolidStroke", // outlines the polygon
                          enable: "true",
                          width: 1,
                          color: color
                        },
                        {
                          type: "CIMSolidFill",
                          enable: true,
                          color: smcolor,
                        }
                      ]
                    }
                  }
                ],
                scaleSymbolsProportionally: true,
                respectFrame: true
              },
            
            ]
          };
        }

        map.add(graphicsLayer);              
             
            

        // Add the widget to the top-right corner of the view
        



        view.watch("zoom", (value) => {
          console.log(value)
          if(value > 12 && value < 14){
            zonelayer.visible = false;
            alldata.visible = true;
            graphicsLayer.visible = false;
          }else if (value < 12){
            zonelayer.visible = true;
            alldata.visible = false;
            graphicsLayer.visible = true;
          }
        })

      });


      
            
</script>
--}} 
 
@endsection