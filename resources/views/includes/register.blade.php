@extends('includes.master')
@section('headerscript')
@parent
<!--<link rel="stylesheet" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css">-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"/>
 

<style>
  .select2-container--default .select2-selection--single .select2-selection__arrow {
      top: 12px;
      right: 4px;
    
  }
  span.select2-selection.select2-selection--multiple {
      height: 53px !important;
      border-left-width: 1px !important;
      border-right-width: 1px !important;
      border-top-width: 1px !important;
      padding-left: 6px !important;
      padding-right: 10px !important;
      border-radius: 10px !important;
      padding-top: 8px !important;
      border-color: rgba(0, 0, 0, 0.08) !important;
  }
  span.select2-selection.select2-selection--multiple {
      height: 55px !important;
  }
    .header{
        display:none;
    }
    #footer-bar{
        display:none;
    }
    .footer-card{
        bottom : 0px !important;
    }
    input[type="date"]{
   -webkit-appearance: none;
}

</style>
@endsection
@section('header')
@parent
@endsection
@section('content')

<div class="page-title page-title-small"> 
    <h2>{{ __('messages.reghead') }}</h2>
      <!--<a class=" float-end lan-btn btn changeLang" id="{{ __('messages.langid') }}" href="#" ><span>{{ __('messages.lang') }}</span></a>-->
    <!--<a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{url('public/images/avatars/5s.png') }}"></a>-->
</div>
<div class="card header-card shape-rounded" data-card-height="150">
    <div class="card-overlay bg-highlight opacity-95"></div>
    <div class="card-overlay dark-mode-tint"></div>
    <div class="card-bg preload-img" data-src="{{url('public/images/pictures/20s.jpg') }}"></div>
</div>

@if(Session::has('error'))

<div class="ms-3 me-3 mb-5 alert alert-small rounded-s shadow-xl bg-red-dark s-alrt" role="alert">
    <span><i class="fa fa-times"></i></span>
    <strong>{{ Session::get('error') }}</strong>
    <button type="button" class="close color-white opacity-60 font-16" data-bs-dismiss="alert" aria-label="Close">&times;</button>
</div>

@endif




@if(Session::has('success'))
    
   <div class="ms-3 me-3 mb-5 alert alert-small rounded-s shadow-xl bg-green-dark s-alrt" role="alert">
    <span><i class="fa fa-times"></i></span>
    <strong>{{ Session::get('success') }}</strong>
    <button type="button" class="close color-white opacity-60 font-16" data-bs-dismiss="alert" aria-label="Close">&times;</button>
</div>

@endif

    <div class="modal fade" id="onload" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
          <div class="row">
               <h5 class="text-center mb-2" id="staticBackdropLabel">Select Language</h5>
         <div class="col-6">
                            <a href="#" class="langids" id="en" data-bs-dismiss="modal">
                                <img class="me-3 mt-n1" width="20" src="{{ asset('images/flags/India.png')}}"><span class="color-black">English</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="langids" id="ka" data-bs-dismiss="modal">
                                <img class="me-3 mt-n1" width="20" src="{{ asset('images/flags/kannada.jpg')}}"><span class="color-black">Kannada</span>
                            </a>
                        </div>
                    </div>
      </div>
    </div>
  </div>
</div>                
<div class="card card-style">
    <div class="content mb-2 mt-3">
        
       
        <form method="post" action="{{route('register.api')}}" enctype='multipart/form-data'>
            @csrf
            
           
            
             <input type="hidden" id="langidst" name="lang" value="" readonly >
              
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">
                <input type="text" class="form-control validate-text vno" id="vno" placeholder="{{ __('messages.vehicle') }} {{ __('messages.number') }}" name="vno" required>
                <label for="vno" class="color-highlight">{{ __('messages.vehicle') }} {{ __('messages.number') }}*</label>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="file" class="form-control validate-text vimage file-lt" id="vimage" placeholder="{{ __('messages.regform4') }}" name="vimage" accept="image/*">
                <label for="vimage" class="color-highlight">{{ __('messages.vehicle') }} {{ __('messages.regform4') }}</label>
            </div>
            <div class="input-style-always-active has-borders no-icon validate-field mb-4" style="position: relative;margin-bottom: 15px !important;">
                <label for="ward" class="color-highlight profess-tag ">{{ __('messages.Type of vehicle') }}*</label>
                <select  required class="form-control select2 profess-tag-1" id="vehicle_type" name="vehicle_type" data-placeholder="Select"  style="border-color: rgba(0, 0, 0, 0.08) !important;">
                  <option value="" selected disabled>{{ __('messages.Type of vehicle') }}</option>
                  <option value="Autotipper">Autotipper</option>
                  <option value="Compactor">Compactor</option>
                  <option value="Truck">Truck</option>
                  <option value="JCB/Hitachi">JCB/Hitachi</option>
                  <option value="Tractor">Tractor</option>
                </select>
            </div>
            <div class="input-style-always-active has-borders no-icon validate-field mb-4" style="position: relative;margin-bottom: 15px !important;">
                <label for="ward" class="color-highlight profess-tag ">{{ __('messages.Capacity of vehicle') }}*</label>
                <select  required class="form-control select2 profess-tag-1" id="vehicle_capacity" name="vehicle_capacity" data-placeholder="Select"  style="border-color: rgba(0, 0, 0, 0.08) !important;">
                  <option value="" selected disabled>{{ __('messages.Capacity of vehicle') }}</option>
                  <option value="10 tons">10 tons</option>
                  <option value="20 tons">20 tons</option>
                  <option value="30 tons">30 tons</option>
                  <option value="40 tons">40 tons</option>
                  <option value="50 tons">50 tons</option>
                </select>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input required type="file" class="form-control validate-text vimage file-lt" id="vehicle_rc" placeholder="{{ __('messages.regform4') }}" name="vehicle_rc" accept="image/*, application/pdf">
                <label for="vimage" class="color-highlight">{{ __('messages.RC Photo/Pdf') }} </label>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input required type="file" class="form-control validate-text vimage file-lt" id="fitness_cerificate" placeholder="{{ __('messages.regform4') }}" name="fitness_cerificate" accept="image/*, application/pdf">
                <label for="vimage" class="color-highlight">{{ __('messages.Fitness certificate') }} </label>
            </div>
            <div class="mb-4 pb-2 mb-3">
                <h5 class="float-start font-19 font-600 mb-3 ps-1">{{ __('messages.vehicle') }} {{ __('messages.owner') }} {{ __('messages.details') }}</h5>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-2">
                <input type="text" class="form-control validate-text oname" id="oname" placeholder=" {{ __('messages.regform1') }}" name="oname" required>
                <label for="oname" class="color-highlight">{{ __('messages.regform1') }}*</label>
            </div>
            
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="number" class="form-control validate-text ophone" id="ophone" min="999999999" max="9999999999" placeholder="{{ __('messages.regform23') }}" name="phone" value=""  required>
                <label for="ophone" class="color-highlight">{{ __('messages.regform2') }}*</label>
              
            </div>
            
             <div class="input-style input-style-always-active has-borders no-icon mb-4 mt-3">
                <textarea id="address" class="form-control address" placeholder="{{ __('messages.regform7') }}" name="oaddress" required></textarea>
                <label for="address" class="color-highlight">{{ __('messages.regform7') }}</label>
            </div>
            
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="file" class="form-control validate-text oimage file-lt" id="oimage" placeholder="{{ __('messages.regform4') }}" name="oimage" accept="image/*">
                <label for="oimage" class="color-highlight">{{ __('messages.regform4') }}</label>
            </div>
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="text" class="form-control validate-text oadr" id="oadr" placeholder="{{ __('messages.regform26') }}" name="oadr" >
                <label for="oadr" class="color-highlight">{{ __('messages.regform26') }}</label>
                <span class="oadr-error mb-4" style="color: red;"></span>
            </div>
            
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="file" class="form-control validate-text oadrimage file-lt" id="oadrimage" placeholder="{{ __('messages.regform27') }}" name="oadrimage" >
                <label for="oadrimage" class="color-highlight">{{ __('messages.regform27') }}</label>
                 <span class="text-danger">Max. upload size 1MB</span>
            </div>
            
            <div class="mb-4 pb-2 mb-4">
                <h5 class="float-start font-19 font-600 mb-3 ps-1">{{ __('messages.driver') }} {{ __('messages.details') }}</h5>
            </div>
            <div class="col-6 mb-3">

<span></span>
<div class="fac fac-radio "><span></span>
<input class="padd" id="padd" type="radio" >
<label for="padd">Same as {{ __('messages.owner') }}</label>
</div>

</div>


            
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 mt-4">
                <input type="text" class="form-control validate-text dname" id="dname" placeholder=" {{ __('messages.regform1') }}" name="dname" required>
                <label for="dname" class="color-highlight">{{ __('messages.regform1') }}*</label>
            </div>
            
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="number" class="form-control validate-text dphone" id="dphone" min="999999999" max="9999999999" placeholder="{{ __('messages.regform23') }}" name="dphone" value=""  required>
                <label for="dphone" class="color-highlight">{{ __('messages.regform2') }}*</label>
              
            </div>
            
            <div class="input-style input-style-always-active has-borders no-icon mb-4">
                <textarea id="paddress" class="form-control paddress" placeholder="{{ __('messages.regform7') }}" name="daddress" required></textarea>
                <label for="paddress" class="color-highlight">{{ __('messages.regform7') }}*</label>
              
            </div>
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 ">
                <input type="text" class="form-control validate-text lcno" id="lcno" placeholder="{{ __('messages.regform30') }}" name="lcno"  required>
                <label for="lcno" class="color-highlight">{{ __('messages.regform30') }}</label>
                 <span class="lcno-error mb-4" style="color: red;"></span>
            </div>
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="file" class="form-control validate-text lcimage file-lt" id="lcimage" placeholder="{{ __('messages.regform31') }}" name="lcimage" accept="image/*" required>
                <label for="lcimage" class="color-highlight">{{ __('messages.regform31') }}</label>
                <span class="text-danger">Max. upload size 1MB</span>
            </div>
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4 ">
                <input type="text" class="form-control validate-text dadr" id="dadr" placeholder="{{ __('messages.regform26') }}" name="dadr" >
                <label for="dadr" class="color-highlight">{{ __('messages.regform26') }}</label>
                <span class="dadr-error mb-4" style="color: red;"></span>
            </div>
             <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="file" class="form-control validate-text dadrimage file-lt" id="dadrimage" placeholder="{{ __('messages.regform27') }}" name="dadrimage" accept="image/*">
                <label for="dadrimage" class="color-highlight">{{ __('messages.regform27') }}</label>
                 <span class="text-danger">Max. upload size 1MB</span>
            </div>
            
            
            <div class="input-style input-style-always-active has-borders no-icon validate-field mb-4">
                <input type="text" class="form-control validate-text password" id="password" placeholder="Enter the Password" value="" name="password" required>
                <label for="password" class="color-highlight">Password*</label>
                
            </div>
             
            <div class="col-md-12 input-style-always-active has-borders no-icon mb-4">
                <div class="form-check icon-check">
 <input class="form-check-input" type="checkbox" value="1" id="check3" checked="" required>
<label class="form-check-label" for="check3">I Accept all <a href="{{route('terms.conditions')}}" target="_blank" class="color-highlight">Terms & Conditions</a></label>
<i class="icon-check-1 far fa-square color-gray-dark font-16"></i>
<i class="icon-check-2 far fa-check-square font-16 color-highlight"></i>
</div>
                
            </div>
            <center>
            <input type="submit" class="btn btn-m btn-full rounded-sm shadow-l bg-green-dark text-uppercase font-700 mt-4" value="{{ __('messages.regformsubmit') }}">
            </center>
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
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" ></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" ></script>
<script type="text/javascript">


    // window.onload = () => {
    //     $('#onload').modal('show');
    // }
    
    
    // 	$('body').on('click', '.langids', function () {
    	    
    // 	    var lang = $(this).attr('id');
    	    
    // 	    document.getElementById('langidst').value = lang;
               
    //     });

function OnFileValidation() {

    var image = document.getElementsByTagName("input[type='file']");

    if (typeof (image.files) != "undefined") {

        var size = parseFloat(image.files[0].size / 1024).toFixed(2); 

        if(size > 2) {

            alert('Please select image size less than 1 MB');

        }else{

            alert('success');

        }

    } else {

        alert("This browser does not support HTML5.");

    }

}
 
$(document).ready(function(){
  $(".select2").select2({
          placeholder : "Placeholder",
          tags: true,
           minimumResultsForSearch: Infinity

      });
    
    //aadhar validation
    
    $('.oadr').keyup(function () {
                var aadharNumber = $(this).val();
                var aadharRegex = /^[0-9]{12}$/; // Regular expression for 12-digit Aadhar number

                if (aadharRegex.test(aadharNumber)) {
                    $('.oadr-error').text('');
                } else {
                    $('.oadr-error').text('Please enter a valid 12-digit Aadhar number.');
                }
            });
            
    $('.dadr').keyup(function () {
                var aadharNumber = $(this).val();
                var aadharRegex = /^[0-9]{12}$/; // Regular expression for 12-digit Aadhar number

                if (aadharRegex.test(aadharNumber)) {
                    $('.dadr-error').text('');
                } else {
                    $('.dadr-error').text('Please enter a valid 12-digit Aadhar number.');
                }
            });
            
            
            //License Validation
            $('.lcno').keyup(function () {
                var licenseNumber = $(this).val();
                var licenseRegex = /^[A-Z]{3}-\d{4}$/; // Regular expression for license format (e.g., AAA-1234)

                if (licenseRegex.test(licenseNumber)) {
                    $('.lcno-error').text('');
                } else {
                    $('.lcno-error').text('Please enter a valid license number (e.g., AAA-1234).');
                }
            });
    
    
    
    
    
    
    // $("input[type='file']").change(function() {
    //     fileSize = this.files[0].size;
    //     if (fileSize > MAX_FILE_SIZE) {
    //         this.setCustomValidity("File must not exceed 1 MB!");
    //         this.reportValidity();
    //     } 
    // });

        
         $('.mdiv').hide();
         
       
         
         $('[name=martial]').on('click', function(){
              if($(this).val() == 1 ){
                  
                  $('.mdiv').show();
                  $("input[name='martial_date']").prop('required',true);
                  
              }
              else{
                  $('.mdiv').hide();
                   $("input[name='martial_date']").prop('required',false);
              }
          });
         
         
        if($(".rolesec").val() == 1){
               
        $('.moredetails').show();
     }
     else {
        $('.moredetails').hide();
     }
        
         var regExp = /[a-zA-Z]/i;
//   $('#gotra').on('keydown keyup', function(e) {
       $( ".gotra" ).keypress(function(e) {
      var key = e.keyCode;
                    if (key >= 48 && key <= 57) {
                        e.preventDefault();
                    }
                    
  });
        
        $('#paas').on('change', function(){
        $('#password').attr('type',$('#paas').prop('checked')==true?"text":"password"); 
    });
    
    $('body').on('click', '.padd', function () {
        
            // alert('clicked');
            if(($('#address').val()) || ($('#oname').val())  || ($('#phone').val()) || ($('#oadr').val()))
            {
                $('#paddress').val($('#address').val()!= '' ? $('#address').val() : '');
                $('#dname').val($('#oname').val()!= '' ? $('#oname').val() : '');
                $('#dphone').val($('#ophone').val()!= '' ? $('#ophone').val() : '');
                $('#dadr').val($('#oadr').val()!= '' ? $('#oadr').val() : '');
                
            }
            else{
                $('.padd').prop('checked', false);
            }
        
        
    });
        
        
        
        $("#martial_date").datepicker();

        $("#dob").datepicker();
        $("#bdate").datepicker();

         $(".form-select").select2({
          placeholder : "Placeholder",
          tags: true,
           minimumResultsForSearch: Infinity

      });

        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        
        //Designation
        
         $.ajax({
            url: '{{route('registerdesignation.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                if(data == '')
                {
                }
                else
                {
                    $(".nature").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".nature").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                }
            }
        }); 
        
        //Nature
        
         $.ajax({
            url: '{{route('registernature.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                if(data == '')
                {
                }
                else
                {
                    $(".designation_id").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".designation_id").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                }
            }
        }); 
        
        //Member Category
        
         $.ajax({
            url: '{{route('membercategory.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                if(data == '')
                {
                }
                else
                {
                    $(".others").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".others").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                }
            }
        }); 
        
        //roles
        
        $.ajax({
            url: '{{route('roles.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                if(data == '')
                {
                }
                else
                {
                    $(".roles").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".roles").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                }
            }
        }); 
        
        //roles conditions
        
        $('.roles').on('change', function() 
        {
            if($(this).val() == 2)
            {
                $('.moredetails').show();
                $("input[type='text']").prop('required',true);
                $("input[type='email']").prop('required',true);
                $("input[type='file']").prop('required',true);
                $("input[type='date']").prop('required',true);
                $("input[type='radio']").prop('required',true);
                $("select").prop('required',true);
                $("textarea").prop('required',true);
                
                $("input[name='profile']").prop('required',false);
            }
            else if($(this).val() == 1)
            {
                $('.moredetails').hide();
                
                $("input[type='text']").prop('required',false);
                $("input[type='email']").prop('required',false);
                $("input[type='file']").prop('required',false);
                $("input[type='date']").prop('required',false);
                $("input[type='radio']").prop('required',false);
                $("select").prop('required',false);
                $("textarea").prop('required',false);
                
                
                $("input[name='name']").prop('required',true);
                $("input[name='email']").prop('required',true);
                $("input[name='phone']").prop('required',true);
                $("input[name='password']").prop('required',true);
                $("input[name='profile']").prop('required',false);
                $("input[name='city']").prop('required',true);
                 $("select[name='state']").prop('required',true);
                 $("select[name='country']").prop('required',true);
                 $("select[name='chapter']").prop('required',true);
                 $("select[name='category']").prop('required',true);
                 $("select[name='subcategory']").prop('required',true);
                $("textarea[name='descp']").prop('required',true);
                 $("textarea[name='keyword']").prop('required',true);
            }
            else{
                $('.moredetails').hide();
                $('.passw').hide();
            }
                 
        });
        
        
        //category
        
         $.ajax({
            url: '{{route('registercategory.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                if(data == '')
                {
                }
                else
                {
                    $(".category").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".category").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                }
            }
        }); 
        
        //subcategory
        
        $('.category').on('change', function()
        {
                $.ajax({
                    url: '{{route('registersubcategory.list')}}',
                    type: 'POST',
                    data: {_token: CSRF_TOKEN, category:$(this).val()},
                    dataType: 'JSON',
                    success: function (data) 
                    {
                        if(data.length > 0)
                        {
                             $(".subcatdivreg").show();
                              $(".subcategory").attr('required',true);
                           $(".subcategory").html('');
                            $(".subcategory").append("<option label='Please Select' value=''>Select any one</option>");
                            $.each(data, function(i, item)
                            {
                                $(".subcategory").append("<option value="+item.id+">"+item.name+"</option>");      
                            });
                        }
                        else
                        {
                        //   alert('err'); 
                           $(".subcatdivreg").hide();
                            $(".subcategory").attr('required',false);
                           
                            
                        }
                    }
                });
        });
        
        //chapter

        $.ajax({
            url: '{{route('registerchapter.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                
                    $(".chapter").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".chapter").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                
            }
        }); 
        
        //state
        $.ajax({
            url: '{{route('registerstate.list')}}',
            type: 'GET',
            dataType: 'JSON',
            success: function (data) 
            { 
                
                    $(".state").append("<option label='Please Select' value=''>Select any one</option>");
                    $.each(data, function(i, item)
                    {
                        $(".state").append("<option value="+item.id+">"+item.name+"</option>");      
                    });
                
            }
        }); 

        //country
        $('.state').on('change', function() 
        {
                 $.ajax({
                    url: '{{route('registercountry.list')}}',
                    type: 'POST',
                    data: {_token: CSRF_TOKEN, state:$(this).val()},
                    dataType: 'JSON',
                    success: function (data) 
                    { 
                            
                            $(".country").html(" ");

                            $(".country").append("<option label='Please Select' value=''>Select any one</option>");
                            $.each(data, function(i, item)
                            {
                                $(".country").append("<option value="+item.id+">"+item.name+"</option>");      
                            });
                        
                    }
                });
        });


    });
</script>


@endsection 