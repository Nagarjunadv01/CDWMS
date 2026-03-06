@extends('includes.master')

@section('headerscript')
@parent

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    video
    {
    width: -webkit-fill-available;
}
</style>
@endsection

@section('header')
@parent
@endsection

@section('content')

<div class="page-title page-title-small">
    <h2><a href="#" data-back-button><i class="fa fa-arrow-left"></i></a>{{ __('messages.regformtitle1') }}</h2>
      <!--<a class=" float-end lan-btn btn changeLang" id="{{ __('messages.langid') }}" href="#" ><span>{{ __('messages.lang') }}</span></a>-->
       @if(Auth::guard('customer')->user()->profile)
      <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{asset('uploads/customer')}}/{{Auth::guard('customer')->user()->profile}}"></a>
        
        @else
         <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{url('public/images/avatars/5s.png')}}"></a>
        @endif
</div>
<div class="card header-card shape-rounded" data-card-height="150">
    <div class="card-overlay bg-highlight opacity-95"></div>
    <div class="card-overlay dark-mode-tint"></div>
    <div class="card-bg preload-img" data-src="{{url('public/images/pictures/20s.jpg') }}"></div>
</div>

@if(Session::has('success'))

<div class="ms-3 me-3 alert alert-small rounded-s shadow-xl bg-green-dark s-alrt" role="alert">
    <span><i class="fa fa-check"></i></span>
    <strong>{{ Session::get('success') }}</strong>
    <button type="button" class="close color-white opacity-60 font-16" data-bs-dismiss="alert" aria-label="Close">&times;</button>
</div>

@endif

   <div class="card card-style" style="margin-bottom: 80px!important;">
            <div class="content mb-0" >
                
                
                <form method="post" action="{{route('login.pickstore')}}" enctype='multipart/form-data'>
            @csrf
<div class="row mb-4">
                    <div class="col-12 mb-4">
                        <div id="camera-container"></div>
                        
                        <div class="text-center">
         <a href="#" class="btn btn-primary" id="capture-btn"><i class="fa fa-camera" aria-hidden="true"></i> Capture</a> 
            </div>
         </div>
        <div class="col-12 mb-4">
             <canvas id="capture-canvas"></canvas>
        </div>
                <input type="hidden" name="image_data" id="image-data-input">       
                   
                  
                <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">
                <input type="" class="form-control validate-text latit" id="latit" placeholder="name" name="latit" readonly >
                <label for="latit" class="color-highlight ">Latitude/ Longitude</label>
                </div>
                
        <!--       <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">-->
        <!--    <input type="text" class="form-control validate-text latit" id="zone_name" placeholder="Zone Name" name="zone_name" readonly value="{{ $zone ?? 'N/A' }}">-->
        <!--    <label for="zone_name" class="color-highlight">Zone Name</label>-->
        <!--</div>-->

       
        <!--<div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">-->
        <!--    <input type="text" class="form-control validate-text latit" id="division_name" placeholder="Division Name" name="division_name" readonly value="{{ $division ?? 'N/A' }}">-->
        <!--    <label for="division_name" class="color-highlight">Division Name</label>-->
        <!--</div>-->

       
        <!--<div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">-->
        <!--    <input type="text" class="form-control validate-text latit" id="ward_name" placeholder="Ward Name" name="ward_name" readonly value="{{ $ward ?? 'N/A' }}">-->
        <!--    <label for="ward_name" class="color-highlight">Ward Name</label>-->
        <!--</div>-->
              
              
              
              
              
              
              
              
                <!-- <div class="col-md-12 input-style-always-active has-borders no-icon mb-4" style="position: relative;margin-bottom: 15px !important;">
                <label for="zone" class="color-highlight profess-tag">Zone*</label>
                <select  class="form-select zone profess-tag-1" id="zone" name="zone" data-placeholder="{{ __('messages.regselect') }}"  style="border-color: rgba(0, 0, 0, 0.08) !important;" >
                
                
                </select>

            </div> -->
            <!-- <div class="col-md-12 input-style-always-active has-borders no-icon mb-4 ddiv" style="position: relative;margin-bottom: 15px !important;">
                <label for="division" class="color-highlight profess-tag">Division*</label>
                <select  class="form-select division profess-tag-1" id="division" name="division" data-placeholder="{{ __('messages.regselect') }}"  style="border-color: rgba(0, 0, 0, 0.08) !important;" >
                
                
                </select>

            </div> -->
            <!-- <div class="col-md-12 input-style-always-active has-borders no-icon mb-4 wdiv" style="position: relative;margin-bottom: 15px !important;">
                <label for="ward" class="color-highlight profess-tag">Ward*</label>
                <select  class="form-select ward profess-tag-1" id="ward" name="ward" data-placeholder="{{ __('messages.regselect') }}"  style="border-color: rgba(0, 0, 0, 0.08) !important;" >
                
                
                </select>

            </div> -->
           <div class="col-md-12 input-style-always-active has-borders no-icon mb-4" style="position: relative;margin-bottom: 15px !important;">
                <label for="waste" class="color-highlight profess-tag">Type of Waste*</label>
                <select  required class="form-select waste profess-tag-1" id="waste" name="waste" data-placeholder="{{ __('messages.regselect') }}"  style="border-color: rgba(0, 0, 0, 0.08) !important;">
                    <option label='Please Select' value=''>Select any one</option>
                    <option value="Excavated Mud">Excavated Mud</option>
                    <option value="Brick">Brick</option>
                    <option value="Concrete">Concrete</option>
                    <option value="Steel">Steel</option>
                    <option value="Wood">Wood</option>
                    <option value="Others">Others</option>
                </select>

            </div>
               
             <div class="input-style input-style-always-active has-borders no-icon mb-4">
                <textarea id="descp" class="form-control descp" placeholder="Owner / Information" name="descp" required></textarea>
                <label for="descp" class="color-highlight">Waste generated House/ Site owner</label>
                <i class="fa fa-times disabled invalid color-red-dark"></i>
                <i class="fa fa-check disabled valid color-green-dark"></i>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">
                <input type="number" class="form-control validate-text phone" id="phone" placeholder="phone" name="phone" required>
                <label for="phone" class="color-highlight phonelabel">Waste generated House/ Site owner Mobile number</label>
                
            </div>
            
               
            
              <center>
            <input type="submit" class="sbt btn btn-m btn-full rounded-sm shadow-l bg-green-dark text-uppercase font-700 mt-4" value="Submit">
            </center>
            
            </div>
            
                </form>


            </div>
        </div>
                
                
               
                
               
                
@endsection

@section('footer')
@parent
@endsection

@section('footerscript')
@parent


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>
        // Function to display the latitude and longitude
        function displayLocation(latitude, longitude) {
            // document.getElementById('latitude').textContent = latitude;
            // document.getElementById('longitude').textContent = longitude;
             document.getElementById('latit').value = latitude+","+longitude;
        }

        // Function to fetch the location using the Geolocation API
        function fetchLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    displayLocation(latitude, longitude);
                });
            } else {
                console.error('Geolocation is not supported by this browser.');
            }
        }

        // Call the fetchLocation function on page load
        window.onload = fetchLocation;
        
        setInterval(fetchLocation, 1000);
        
    </script>
 <script>
        let videoStream; // Variable to store the camera stream
        const captureCanvas = document.getElementById('capture-canvas');
        const captureBtn = document.getElementById('capture-btn');
        const imageDataInput = document.getElementById('image-data-input');
        
        
        // Function to open the camera stream
        function openCamera() {
            
            // Check if the browser supports the necessary APIs
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                // Access the camera
                const facingMode = { exact: 'environment' };
                navigator.mediaDevices.getUserMedia({ video: { facingMode } })
                    .then(stream => {
                        // Create a video element and attach the camera stream to it
                        const video = document.createElement('video');
                        video.srcObject = stream;
                        video.autoplay = true;

                        // Append the video element to the camera container
                        const cameraContainer = document.getElementById('camera-container');
                        cameraContainer.appendChild(video);

                        // Store the camera stream in the videoStream variable
                        videoStream = stream;
                    })
                    .catch(error => {
                        console.error('Error accessing camera:', error);
                    });
            } else {
                console.error('Camera access not supported by the browser.');
            }
        }

        // Function to capture an image from the camera stream
        function captureImage() {
            const videoElement = document.querySelector('video');
            const canvas = document.getElementById('capture-canvas');
            const context = canvas.getContext('2d');

            // Draw the current frame of the video onto the canvas
            context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);

            // Get the base64 representation of the captured image
            const imageData = canvas.toDataURL('image/png');
            
            // Set the captured image data as the value of the hidden input field
            imageDataInput.value = imageData;
            
            
        }

        document.addEventListener("DOMContentLoaded", function () {
            openCamera();
        });
        
        // Event listener for the capture button click
        captureBtn.addEventListener('click', captureImage);
        
        
</script>

<script type="text/javascript">

    $(document).ready(function(){
        
var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');


$(".form-select").select2({
          placeholder : "Placeholder",
          tags: true,
           minimumResultsForSearch: Infinity

      });
      
      //zone
// $.ajax({
//             url: '{{route('zone.list')}}',
//             type: 'GET',
//             dataType: 'JSON',
//             success: function (data) 
//             { 
//                 if(data == '')
//                 {
//                 }
//                 else
//                 {
//                     $(".zone").append("<option label='Please Select' value=''>Select any one</option>");
//                     $.each(data, function(i, item)
//                     {
//                         $(".zone").append("<option value="+item.id+">"+item.title+"</option>");      
//                     });
//                 }
//             }
//         }); 
       
       $(".ddiv").hide();
       //divisions
        $('.zone').on('change', function()
        {

                $.ajax({
                    url: '{{route('division.list')}}',
                    type: 'POST',
                    data: {_token: CSRF_TOKEN, zone:$(this).val()},
                    dataType: 'JSON',
                    success: function (data) 
                    { 
                        if(data == '')
                        {
                            $(".ddiv").hide();
                            
                        }
                        else
                        {
                            $(".ddiv").show();
                            $(".division").html('');
                            $(".division").append("<option label='Please Select' value=''>Select any one</option>");
                            $.each(data, function(i, item)
                            {
                                $(".division").append("<option value="+item.id+">"+item.name+"</option>");      
                            });
                        }
                    }
                });
        }); 
        
        $(".wdiv").hide();
        //wards
        $('.division').on('change', function()
        {

                $.ajax({
                    url: '{{route('ward.list')}}',
                    type: 'POST',
                    data: {_token: CSRF_TOKEN, division:$(this).val()},
                    dataType: 'JSON',
                    success: function (data) 
                    { 
                        if(data == '')
                        {
                             $(".wdiv").hide();
                            
                        }
                        else
                        {
                             $(".wdiv").show();
                            $(".ward").html('');
                            $(".ward").append("<option label='Please Select' value=''>Select </option>");
                            $.each(data, function(i, item)
                            {
                                $(".ward").append("<option value="+item.id+">"+item.name+"</option>");      
                            });
                        }
                    }
                });
        });

});





    
</script>
@endsection