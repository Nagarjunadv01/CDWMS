@extends('admin.main')

@section('menubar_script')
@parent

 <style>
      .card .card-body {
          padding:30px!important;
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
    
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-12 col-sm-6">
                  <h3>Users</h3>
                </div>
                <div class="col-12 col-sm-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admindashboard')}}">     <i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item">Users</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
        
          
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="blog-single">
                  <div class="blog-box blog-details">
                   
                    <div class="card">
                      <div class="card-body">
                        <div class="blog-details">
                            <div class="pl-2">
                                <img class="img-thumbnail" width="80" height="80" src="{{asset('uploads/profile')}}/{{$user->profile}}" alt="blog-main">
                            </div>
                            <div class="details">
                                <h4>{{$user->username}}</h4>
                                <h6> Phone - {{$user->phone}}</h6>
                                <h6> Email - {{$user->email}}</h6>
                           
                            @if($user->roles)
                            
                              <h6>Role
                              
                                  @php
                              $res = DB::table('roles')->where('id', $user->roles)->first();
                              
                              @endphp
                              - {{$res->name}} 
                              
                              
                              
                              </h6>
                            
                            @endif
                            @if($user->zone)
                            
                              <h6>Zone
                              
                                  @php
                              $res = DB::table('zone')->where('id', $user->zone)->first();
                              
                              @endphp
                              - {{$res->title}} 
                              
                             
                              
                              </h6>
                            
                            @endif
                            @if($user->division)
                            
                              <h6>Division
                              
                                  @php
                              $res = DB::table('division')->where('id', $user->division)->first();
                              
                              @endphp
                              - {{$res->name}} 
                              
                             
                              
                              </h6>
                            
                            @endif
                            @if($user->ward)
                            
                              <h6>Ward</h6>
                              <ol>
                            @php
                               $imp = explode(',',$user->ward);
                            @endphp
                                  
                                       
                  @foreach($imp as $impval)
                    
                       @php
                       $res = DB::table('ward')->where('id', $impval)->first();
                       @endphp
                       <li> {{$res->name}}  </li>
                  @endforeach
                  
                                      
                                     
                                      
                                 
                              </ol>
                                 
                              
                            
                            @endif
                            
                             </div>
                            <hr>
                          
                          
                          <ul class="blog-social text-end">
                            <li><i class="fa fa-clock-o"></i><?=$user->status== '1' ? "Activated" : "Not-Activated";?></li>
                          </ul>
                          
                        </div>
                      </div>
                    </div>
                  </div>
                 
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>

@endsection

@section('footerbar')
@parent
@endsection


@section('footerbar_script')
@parent
 
@endsection