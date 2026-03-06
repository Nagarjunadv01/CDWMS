<div class="footer card card-style mx-0 mb-0">
  <div class="content mb-4">
    <div class="row justify-content-center mb-1">
      <div class="col-12 ps-0 footernemusub1">
          @if(Auth::guard('customer')->check())
            <?php
           
                $upid = Auth::guard('customer')->user()->id;
                $imgdata = Auth::guard('customer')->user()->qrcode;
                
                $pickdet =  DB::table('pick')->where('cust_id', $upid)->where('status', 1)->orderBy('id', 'desc')->limit(2)->get();
                $dumpdet =  DB::table('dump')->where('cust_id', $upid)->where('status', 1)->orderBy('id', 'desc')->limit(2)->get();
                $resda[] = array();
               $details = '';
               foreach($pickdet as $pickt){
               foreach($dumpdet as $dumpt){
               
                $pdate = date('d-m-Y', strtotime($pickt->created_at));
                $ptime = date('h:i a', strtotime($pickt->created_at));
                
                $ddate = date('d-m-Y', strtotime($dumpt->created_at));
                $dtime = date('h:i a', strtotime($dumpt->created_at));
               
                $details.= "Collect Details";
                $details.= "\n";
                $details.= "Id - ".$pickt->uid;
                $details.= "\n";
                $details.= "Waste Type  - ".$pickt->waste;
                $details.= "\n";
                $details.= "Address  - ".$pickt->descp;
                $details.= "\n";
                $details.= "Phone  - ".$pickt->phone;
                $details.= "\n";
                $details.= "Location  - ".$pickt->latit;
                $details.= "\n";
                $details.= "Date  - ".$pdate;
                $details.= "\n";
                $details.= "Time  - ".$ptime;
                $details.= "\n";
                $details.= "\n";
                $details.= "Dispose Details";
                $details.= "\n";
                $details.= "Id - ".$dumpt->uid;
                $details.= "\n";
                $details.= "Details  - ".$dumpt->descp;
                $details.= "\n";
                $details.= "Location  - ".$dumpt->latit;
                $details.= "\n";
                $details.= "Date  - ".$ddate;
                $details.= "\n";
                $details.= "Time  - ".$dtime;
                $details.= "\n";
                $details.= "\n";
                // $resda = $details;
                // $resda[] = $details;
                
               }
               }
   
                if($details){
                    $resda = $details;
                }
                else{
                    $resda = "No details";
                }
               
            
                $qrCode = \QrCode::size(200)->format('png')->generate($upid);
            
                $qrCodeimg = base64_encode($qrCode);
            ?>
           <div class="text-center mb-3">
          <!--<img src="{{asset('uploads')}}/{{$imgdata}}" class="me-3" width="150">-->
          <img src="data:image/png;base64,{{$qrCodeimg}}" class="me-3" width="150" alt="QR Code">
          </div>

          @else
        <a href="#" class="footer-title pt-4">{{ __('messages.Pojecttitlefull') }}</a>
        <br>
        <div class="text-center mb-3">
          <a href="https://www.facebook.com/viprabusinessforum/" target="_blank" class="icon icon-xs rounded-sm shadow-l me-1 bg-facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" target="_blank" class="icon icon-xs rounded-sm shadow-l me-1 bg-twitter"><i class="fab fa-twitter"></i></a>
          <a href="https://wa.me/919066798311" target="_blank" class="a-green icon icon-xs rounded-sm shadow-l me-1 bg-whatsapp"><i class="fab fa-whatsapp"></i></a>
          <a href="#" target="_blank" class="icon icon-xs rounded-sm shadow-l me-1 bg-linkedin"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" target="_blank" class="icon icon-xs rounded-sm shadow-l me-1 bg-red-dark"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" class="back-to-top icon icon-xs rounded-sm shadow-l bg-highlight color-white"><i class="fa fa-arrow-up"></i></a>
          
        </div>
        <p class="boxed-text-l">For any technical support kindly contact through <br>WhatsApp message preferably <br> <a href="https://wa.me/919066798311" target="_blank">9066798311</a> </p>
     @endif
      </div>
      <!--<div class="col-6 ps-0">-->
      <!--  <img src="{{ url('public/images/avatars/noimage.png') }}" class="rounded-sm mx-auto mt-1" width="170" height="170">-->
      <!--</div>-->
    </div>
  </div>
  <p class="footer-copyright pb-3 mb-1">{{ __('messages.copyright') }} &copy; <a href="#" target="__blank">{{ __('messages.copyrightservice') }}</a> <span id="copyright-year">{{date('Y')}}</span>{{ __('messages.rights') }}</p>
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    @php
           $foot = DB::table('versions')->where('status', 1)
                ->orderBy('id', 'desc')->limit(1)
                ->first();
                
            @endphp
            @if(!empty($foot))
        <div class="text-center">
           
                                <a href="{{route('versions.home')}}" target="__blank" class="bg-highlight color-white p-1  icon icon-xs float-center m-0">Version.{{$foot->versions}}</a>
                            </div>
                           
             @endif 
  </div>
</div>
<div class="footer-card card shape-rounded " style="height:230px">
  <div class="card-overlay bg-highlight opacity-90"></div>
</div>


 