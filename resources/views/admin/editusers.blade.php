@extends('admin.main')

@section('menubar_script')
@parent
<!--<link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/vendors/select2.css')}}">-->
<link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/vendors/dropzone.css')}}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.9.2/ckeditor.js"></script>
 <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/vendors/select2.css')}}">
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
  <div class="container-fluid">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-sm-6">
          <h3>User</h3>
        </div>
        <div class="col-12 col-sm-6">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="{{route('admindashboard')}}">                                       
                <i data-feather="home"></i>
              </a>
            </li>
            <li class="breadcrumb-item">User</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- Container-fluid starts-->
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header pb-0">
            <h5>Edit User</h5>
          </div>
          <div class="card-body add-post">
            <form class="row needs-validation " novalidate="" method="post" action="{{route('admin.users.update', ["id"=>$user['det']->id])}}" enctype='multipart/form-data'>
                 @csrf
                @method('PUT')
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="name">Name</label>
                  <input class="form-control" id="name" type="text" name="name" placeholder="Add User name" required="" value="{{$user['det']->username}}">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="phone">Phone</label>
                  <input class="form-control" id="phone" type="phone" name="phone" placeholder="please enter phone" required="" value="{{$user['det']->phone}}">
                </div>
                <div class="col-md-6 mb-3">
                  <label for="email">Email</label>
                  <input class="form-control" id="email" type="email" name="email" placeholder="please enter email" required="" value="{{$user['det']->email}}">
                </div>
                <div class="col-md-6 mb-3">
                          <label class="form-label" for="roles">Roles</label>
                          <select  class="form-select roles" id="roles" name="roles" required="">
                              @foreach($roles as $role)
                              <option value="{{$role->id}}" <?php if($role->id == $user['det']->roles) echo "selected"; ?>>{{$role->name}}</option>
                              @endforeach
                          </select>
                          <div class="invalid-feedback">Please select a role</div>
                        </div>
                   
                        
                        
                        
                        <div class="col-md-6 mb-3">
                          <label class="form-label" for="validationCustom04">Ward</label>
                          <select multiple class="form-select ward" id="ward" name="ward[]" required>
                            <option value="">Select</option>
                            
                            @foreach($wards as $submodules)
                             @php
                               $imp = explode(',',$user['det']->ward);
                              @endphp
                            
                            <option value="{{$submodules->id}}"
                            
                            <?php
                  foreach($imp as $impval){
                    
                       
                      if($impval == $submodules->id)
                      {  
                      echo "selected";
                      }
                  }
                  ?>
                            
                            
                            
                            
                            >{{$submodules->name}}</option>
                            @endforeach
                          </select>
                        </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label" for="fileInput">Image</label>
                  <input type="file" class="form-control" id="fileInput" name="image"   accept="image/*"  >
                </div>
                <div class="col-md-6 mb-3">
                    <figure class="col-md-3 col-6 img-hover hover-1" itemprop="associatedMedia" itemscope="">
                        <a href="{{asset('uploads/profile')}}/<?=$user['det']->profile;?>" itemprop="contentUrl" data-size="1600x950" target="_blank">
                          <div>
                              <img src="{{asset('uploads/profile')}}/<?=$user['det']->profile;?>" itemprop="thumbnail" alt="Image description" class="img-thumbnail" width="150" height="90">
                              </div>
                        </a>
                        <figcaption itemprop="caption description"><?=$user['det']->profile;?></figcaption>
                    </figure>
                      <div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
              <!--
              Background of PhotoSwipe.
              It's a separate element, as animating opacity is faster than rgba().
              -->
              <div class="pswp__bg"></div>
              <!-- Slides wrapper with overflow:hidden.-->
              <div class="pswp__scroll-wrap">
                <!-- Container that holds slides. PhotoSwipe keeps only 3 slides in DOM to save memory.-->
                <!-- don't modify these 3 pswp__item elements, data is added later on.-->
                <div class="pswp__container">
                  <div class="pswp__item"></div>
                  <div class="pswp__item"></div>
                  <div class="pswp__item"></div>
                </div>
                <!-- Default (PhotoSwipeUI_Default) interface on top of sliding area. Can be changed.-->
                <div class="pswp__ui pswp__ui--hidden">
                  <div class="pswp__top-bar">
                    <!-- Controls are self-explanatory. Order can be changed.-->
                    <div class="pswp__counter"></div>
                    <button class="pswp__button pswp__button--close" title="Close (Esc)"></button>
                    <button class="pswp__button pswp__button--share" title="Share"></button>
                    <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>
                    <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
                    <!-- Preloader demo https://codepen.io/dimsemenov/pen/yyBWoR-->
                    <!-- element will get class pswp__preloader--active when preloader is running-->
                    <div class="pswp__preloader">
                      <div class="pswp__preloader__icn">
                        <div class="pswp__preloader__cut">
                          <div class="pswp__preloader__donut"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                    <div class="pswp__share-tooltip"></div>
                  </div>
                  <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button>
                  <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button>
                  <div class="pswp__caption">
                    <div class="pswp__caption__center"></div>
                  </div>
                </div>
              </div>
            </div>
                </div>
               
                <div class="mb-3">
                  <div class="media">
                    <label class="col-form-label">Status</label>
                    <div class="media-body text-end">
                      <label class="switch">
                          @php
                          $chk = $user['det']->status == '1' ? "checked" : " ";
                          @endphp
                          
                          <input type='checkbox' name='status' <?=$chk;?> >
                         
                        <span class="switch-state"></span>
                      </label>
                    </div>
                  </div>
                </div>    
              </div>
              <div class="btn-showcase text-end">
                <input class="btn btn-primary" type="submit" value="Submit">
                <input class="btn btn-light" type="reset" value="Cancel">
              </div>
            </form>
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

<script src="{{asset('admin/assets/js/dropzone/dropzone.js')}}"></script>
<script src="{{asset('admin/assets/js/dropzone/dropzone-script.js')}}"></script>
<script src="{{asset('admin/assets/js/select2/select2.full.min.js')}}"></script>
<script src="{{asset('admin/assets/js/select2/select2-custom.js')}}"></script>
<script src="{{asset('admin/assets/js/email-app.js')}}"></script>
<script src="{{asset('admin/assets/js/form-validation-custom.js')}}"></script>


 <script src="{{asset('admin/assets/js/select2/select2.full.min.js')}}"></script>
<script type="text/javascript">

    $(document).ready(function(){
        
        $('#checkbox').on('change', function(){
        $('#password').attr('type',$('#checkbox').prop('checked')==true?"text":"password"); 
    });
        
        $(".roles").select2({
                placeholder: "Select"
            });
            $(".ward").select2({
                placeholder: "Select"
            });
             var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            
    //   $.ajax({
    //         url: '{{route('zone.list')}}',
    //         type: 'GET',
    //         dataType: 'JSON',
    //         success: function (data) 
    //         { 
    //             if(data == '')
    //             {
    //             }
    //             else
    //             {
    //                 $(".zone").append("<option label='Please Select' value=''>Select any one</option>");
    //                 $.each(data, function(i, item)
    //                 {
    //                     $(".zone").append("<option value="+item.id+">"+item.title+"</option>");      
    //                 });
    //             }
    //         }
    //     }); 
        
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
                            
                            
                        }
                        else
                        {
                            $(".division").html('');
                            $(".division").append("<option label='Please Select' value=''>Select </option>");
                            $.each(data, function(i, item)
                            {
                                $(".division").append("<option value="+item.id+">"+item.name+"</option>");      
                            });
                        }
                    }
                });
        });
        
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
                        $(".ward").html('');
                        $(".ward").append("<option label='Please Select' value=''>Select a Ward</option>");
                        
                        
                        
                        if(data == '')
                        {
                            
                            
                        }
                        else
                        {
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