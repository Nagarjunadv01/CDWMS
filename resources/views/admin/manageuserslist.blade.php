@extends('admin.main')

@section('menubar_script')
@parent
<link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/vendors/datatables.css')}}">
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
            <li class="breadcrumb-item"><a href="{{route('admindashboard')}}">                                       <i data-feather="home"></i></a></li>
            <li class="breadcrumb-item">Users</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid default-dash">
    <div class="row"> 
      <div class="col-sm-6 col-xl-3 col-lg-6">
        <div class="card o-hidden">
          <div class="card-body">
            <div class="media static-widget">
              <div class="media-body">
                <h6 class="font-roboto">Users</h6>
                @php
                $total = DB::table('customers')->where('roles','>',0)->count();
                @endphp
                <h4 class="mb-0 counter">{{$total}}</h4>
              </div>
              <!--<i class="fa fa-users fa-3x"></i>-->
            </div>
            <div class="progress-widget">
              <div class="progress sm-progress-bar progress-animate">
                <div class="progress-gradient-secondary" role="progressbar" style="width:100%" aria-valuenow="{{$total}}" aria-valuemin="0" aria-valuemax="{{$total}}"><span class="animate-circle"></span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid starts-->
  <div class="container-fluid">
    <div class="row">
      <!-- Server Side Processing start-->
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header pb-0">
            <h5>Users</h5>
            
                         <div class="mb-3 text-end">
              <a href="{{route('adminusers.add')}}">
                <button class="btn btn-square btn-primary" type="button" data-bs-original-title="" title="">Add Users</button>
              </a>
            </div>
            
          </div>
          <div class="card-body">
            <div class="table-responsive">
              
              <table class="display" id="users" style="width:100%">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Users</th>
                    <th>Roles</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                    @php
                    $i = 1;
                    @endphp
                    @foreach($users as $user)
                    <tr>
                        <td>{{$i}}</td>
                        <td>{{$user->username}}</td>
                        <td>
                           @if($user->roles)
                           @php
                           $ols = DB::table('roles')->where('id', $user->roles)->first();
                           @endphp
                           {{$ols->name}}
                           @endif
                        </td>
                        <td>
                            <img class="img-fluid" width="80" height="80" src="{{ asset('uploads/profile') }}/{{$user->profile}}" alt=""> 
                        </td>
                        <td>
                            @if($user->status == 1)
                            
                                <span class="badge badge-success"> Activated</span>
                            @else
                                <span class="badge badge-danger">Not Activated</span>
                            @endif
                        </td>
                        <td>
                            
                <div class = "">
                 <a href="{{route('admin.users.edit',['id'=>$user->id])}}" class="btn btn-outline-primary-2x"><i class="icon-pencil-alt"></i></a>
                <a href="{{route('admin.users.delete',['id'=>$user->id])}}" class="btn btn-outline-danger-2x"><i class="icon-trash"></i></a>
                 <a href="{{route('admin.users.view',['id'=>$user->id])}}" class="btn btn-outline-success-2x"><i class="fa fa-dot-circle-o" aria-hidden="true"></i></a>
                               </div>
                        </td>
                        @php
                        $i++;
                        @endphp
                    </tr>
                    @endforeach
                </tbody>
                
              </table>
              
              
              
              
            </div>
          </div>
        </div>
      </div>
      <!-- Server Side Processing end-->
      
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

<script src="{{asset('admin/assets/js/datatable/datatables/jquery.dataTables.min.js')}}"></script>

<script type="text/javascript">
  
  "use strict";
  
  $(document).ready(function(){
    
    // Variables
    var SITEURL = '{{url('')}}';
    
    // Csrf Field
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    
    var table = $('#users').DataTable();
    
    
    
  });
  
</script>




@endsection