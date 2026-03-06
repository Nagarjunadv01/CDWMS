@extends('includes.user.master')

@section('headerscript')
@parent
@endsection

@section('header')
@parent
@endsection

@section('content')

<div class="page-title page-title-small">
    <h2><a href="#" data-back-button><i class="fa fa-arrow-left"></i></a>Verify rr</h2>
      <!--<a class=" float-end lan-btn btn changeLang" id="{{ __('messages.langid') }}" href="#" ><span>{{ __('messages.lang') }}</span></a>-->
       @if(Auth::guard('customer')->user()->profile)
      <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{asset('uploads/profile')}}/{{Auth::guard('customer')->user()->profile}}"></a>
        
        @else
         <a href="#" data-menu="menu-main" class="bg-fade-highlight-light shadow-xl preload-img" data-src="{{asset('images/avatars/5s.png')}}"></a>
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


 <div class="row mt-2 mb-0">
        @php $cnt = 0;
        @endphp
         @foreach($data as $res)
        
  
    
    @if($cnt%2==0)

     <div class="col-6 pe-0">
                <div class="card card-style me-2">
                    <a  data-card-height="150" class="card preload-img mb-3" data-src="{{asset('uploads/dump') }}/{{$res->image_data}}"  href="{{route('user.history.detail',['id' => $res->id])}}">
                        <div class="card-bottom mb-2">
                            
                        </div>
                        <div class="card-overlay  rounded-0"></div>
                    </a>
                        <div class="d-flex justify-content-between">
                            <div class="p-2 bd-highlight">
                            <span class="color-black"><b>{{$res->uid}}</b></span><br>
<span class="color-black">{!! date('d-m-Y ', strtotime($res->created_at)) !!}</span><br>
<span class="color-black">{!! date('h:i a', strtotime($res->created_at)) !!}</span>
</div>
  <div class="p-2 bd-highlight mt-1">
      <div class=" text-center"><a href="{{route('user.verify', ['id' => $res->id])}}" class="badge bg-warning ">Verify</a></div>
      <div class=" text-center">
         
            @if($res->latit)
            
          <a target="_blank" href="https://www.google.com/maps?q=<?=$res->latit;?>" class="badge bg-highlight "><i class="fa fa-location-arrow fa-2x" aria-hidden="true"></i></a>
            @endif
    </div>
  </div>




  
                        </div>
                </div>
            </div>
            
          
             @elseif($cnt%2<>0)
             
             
            <div class="col-6 ps-0">
                <div class="card card-style ms-2">
                    <a  data-card-height="150" class="card preload-img mb-3" data-src="{{url('public/uploads/dump') }}/{{$res->image_data}}"  href="{{route('user.history.detail',['id' => $res->id])}}">
                        <div class="card-bottom mb-2">
                            
                        </div>
                        <div class="card-overlay  rounded-0"></div>
                    </a>
                     <div class="d-flex justify-content-between">
                            <div class="p-2 bd-highlight">
                            <span class="color-black"><b>{{$res->uid}}</b></span><br>
<span class="color-black">{!! date('d-m-Y ', strtotime($res->created_at)) !!}</span><br>
<span class="color-black">{!! date('h:i a', strtotime($res->created_at)) !!}</span>
</div>
  <div class="p-2 bd-highlight mt-1">
      <div class=" text-center"><a href="{{route('user.verify', ['id' => $res->id])}}" class="badge bg-warning ">Verify</a></div>
      <div class=" text-center">
         
            @if($res->latit)
            
          <a target="_blank" href="https://www.google.com/maps?q=<?=$res->latit;?>" class="badge bg-highlight "><i class="fa fa-location-arrow fa-2x" aria-hidden="true"></i></a>
            @endif
    </div>
  </div>




  
                        </div>
                </div>
            </div>
    
   @endif
   
  

      
    @php 
    $cnt++;   
    @endphp
    @endforeach
    </div>
    



@endsection

@section('footer')
@parent
@endsection

@section('footerscript')
@parent
@endsection