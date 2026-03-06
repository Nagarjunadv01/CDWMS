@extends('includes.master')

@section('headerscript')
@parent
@endsection

@section('header')
@parent
@endsection

@section('content')

<div class="page-title page-title-small">
    <h2><a href="#" data-back-button><i class="fa fa-arrow-left"></i></a>History Details</h2>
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
<div class="card card-style">
<div data-card-height="400" class="card preload-img mb-3" style="height: 400px;"  data-src="{{asset('uploads/pick')}}/<?=$datadetails->image_data;?>">
<div class="card-bottom ms-3">
<!--<p class="color-white font-10 opacity-80 mb-n1"><i class="far fa-calendar"></i> August 28 <i class="ms-3 far fa-clock"></i> 09:00 PM</p>-->
<!--<p class="color-white font-10 opacity-80 mb-2"><i class="fa fa-map-marker-alt"></i> Melbourne, Victoria, Australia Collins Street</p>-->
</div>
<div class="card-overlay "></div>
</div>
<div class="content mb-0">
    <h1 class="text-center">Collect Details</h1>
    <div class="divider mb-0"></div>
<div class="p-2">
<span class="">{{$datadetails->uid}}</span><br>
<span class=""> {{$datadetails->waste}}</span><br>
<span class="">{{$datadetails->descp}}</span><br>
<span class="">{{$datadetails->phone}}</span><br>
@php
$zdetails =  DB::table('zone')->where('id', $datadetails->zone)->first();
$ddetails =  DB::table('division')->where('id', $datadetails->division)->first();
$wdetails =  DB::table('ward')->where('id', $datadetails->ward)->first();
@endphp
@if(!empty($zdetails))
<span class="">{{$zdetails->title}}</span><br>
@endif
@if(!empty($ddetails))
<span class="">{{$ddetails->name}}</span><br>
@endif
@if(!empty($wdetails))
<span class="">{{$wdetails->name}}</span><br>
@endif

<span class="">{!! date('d-m-Y', strtotime($datadetails->created_at)) !!}</span><br>
<span class="">{!! date('h:i a', strtotime($datadetails->created_at)) !!}</span>

</div>
</div>
</div>


@php
    $dumpdetails =  DB::table('dump')->where('pid', $datadetails->id)->first();
    @endphp
    @if($dumpdetails)
<div class="card card-style">
<div data-card-height="400" class="card preload-img mb-3" style="height: 400px;"  data-src="{{asset('uploads/dump')}}/<?=$dumpdetails->image_data;?>">
<div class="card-bottom ms-3">
<!--<p class="color-white font-10 opacity-80 mb-n1"><i class="far fa-calendar"></i> August 28 <i class="ms-3 far fa-clock"></i> 09:00 PM</p>-->
<!--<p class="color-white font-10 opacity-80 mb-2"><i class="fa fa-map-marker-alt"></i> Melbourne, Victoria, Australia Collins Street</p>-->
</div>
<div class="card-overlay "></div>
</div>
<div class="content mb-0">
    <h1 class="text-center">Dispose Details</h1>
    <div class="divider mb-0"></div>
<div class="p-2">
<span class="">{{$dumpdetails->uid}}</span><br>
@php
$zdetails =  DB::table('zone')->where('id', $dumpdetails->zone)->first();
$ddetails =  DB::table('division')->where('id', $dumpdetails->division)->first();
$wdetails =  DB::table('ward')->where('id', $dumpdetails->ward)->first();
@endphp
@if(!empty($zdetails))
<span class="">{{$zdetails->title}}</span><br>
@endif
@if(!empty($ddetails))
<span class="">{{$ddetails->name}}</span><br>
@endif
@if(!empty($wdetails))
<span class="">{{$wdetails->name}}</span><br>
@endif
<span class="">{{$dumpdetails->descp}}</span><br>
<span class="">{!! date('d-m-Y', strtotime($dumpdetails->created_at)) !!}</span><br>
<span class="">{!! date('h:i a', strtotime($dumpdetails->created_at)) !!}</span>
   
</div>
</div>
</div>
@endif
                

@php
    $verifydetails =  DB::table('cdverify')->where('did', $dumpdetails->id)->first();
    @endphp
    @if($verifydetails)
<div class="card card-style">
<div data-card-height="400" class="card preload-img mb-3" style="height: 400px;"  data-src="{{asset('uploads/verify')}}/<?=$verifydetails->image;?>">
<div class="card-bottom ms-3">
<!--<p class="color-white font-10 opacity-80 mb-n1"><i class="far fa-calendar"></i> August 28 <i class="ms-3 far fa-clock"></i> 09:00 PM</p>-->
<!--<p class="color-white font-10 opacity-80 mb-2"><i class="fa fa-map-marker-alt"></i> Melbourne, Victoria, Australia Collins Street</p>-->
</div>
<div class="card-overlay "></div>
</div>
<div class="content mb-0">
    <h1 class="text-center">Verified Details</h1>
    <div class="divider mb-0"></div>
<div class="p-2">
<span class="">{{$verifydetails->dstatus}}</span><br>
<span class="">{{$verifydetails->comments}}</span><br>
<span class="">{!! date('d-m-Y', strtotime($verifydetails->created_at)) !!}</span><br>
<span class="">{!! date('h:i a', strtotime($verifydetails->created_at)) !!}</span>
   
</div>
</div>
</div>
@endif

               
                
               
                
@endsection

@section('footer')
@parent
@endsection

@section('footerscript')
@parent

<script type="text/javascript">

    $(document).ready(function(){
        
var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

$('.momres').hide();

$('.momdiv').on('click',function(){
    // alert($(this).html());
    $('.momres').toggle();
});

});
    
</script>
@endsection