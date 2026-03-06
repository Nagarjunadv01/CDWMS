<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Http\Requests;

use App\Models\Customer;

use Illuminate\Support\Facades\Hash;

use Session;

use Auth;

use Redirect;

use Stevebauman\Location\Facades\Location;

use Illuminate\Support\Facades\Crypt;

use Illuminate\Support\Str;

use GuzzleHttp\Client as Guzle;

use Carbon\Carbon;

use Response;

use Illuminate\Support\Facades\Http;

// use QrCode;

use Illuminate\Support\Facades\Storage;
use Location\Coordinate;
use Location\Polygon;


class Home extends Controller
{
    public function apitest($id){
        
        // if(Auth::guard('customer')->check())
        // {
        $dumpdet =  DB::table('dump')->where('id', $id)->first();
        $pickdet = DB::table('pick')->where('id', $dumpdet->pid)->first();
        $custdet = DB::table('customers')->where('id', $pickdet->cust_id)->first();
        
        //jhidetails
        $jhidet = DB::table('customers')->where('roles', 4)->where('zone',$dumpdet->zone)->where('division', $dumpdet->division)->where('ward',$dumpdet->ward)->first();
        if($jhidet){
            $jhiphn = $jhidet->phone;
        }
        else{
            $jhiphn = '';
        }
        //driver detail
        $dphn = $custdet->phone;
        $ophone = $custdet->ophone;
        
        
        $client = new Guzle();
        
        
        
        
$var = $dumpdet->uid;
  $username="Mobile_1-BBMPPT"; 
  $password="bbmppt@1234"; 
   $senderid="BBMPPT"; 
  $message="It is observed that your ".$var." has disposed ".$var." in an unauthorized/public place ".$var." on ".$var." ".$var.". The ".$var." is lifted from site ".$var.". You are liable to pay penalty of Rs.10,000/- per tonne using below link. This is an automated notice, kindly reach out to concerned authorities as below ".$var.". For any queries, contact BBMP SWM Cell- Division/Zone/BBMP.
-BBMPPT";     
 $mobileno= $jhiphn.','.$dphn.','.$ophone; 
  $deptSecureKey= "bec3a9cb-a431-4ea5-8e74-90136b52b806"; 
  $templateid="1107169164367068556";
  $encryp_password = sha1(trim($password));;


      $key=hash('sha512',trim($username).trim($senderid).trim($message).trim($deptSecureKey));        
       
             $url = 'http://smsmobileone.karnataka.gov.in/index.php/sendmsg';
             
             

    $data = [
        "username" => $username,
        "password" => $encryp_password,
        "senderid" => $senderid,
        "content" => $message,
        "smsservicetype" => "bulkmsg",
        "mobileno" => $mobileno,
        "key" => $key,
        "templateid" => $templateid,
    ];
    
    
        $response = $client->post($url, ['json' => $data, ]);
       $statusCode = $response->getStatusCode();
    
    if($statusCode ==200){
        
        
        return redirect()->route('login.history')->with('success', 'Added successfully!');

        
    }
    else{
         return redirect()->route('login.history')->with('success', 'Added successfully... But sms gateway not working, please contact with our team');
    }
        // }
        // else{
        //     return redirect()->route('login');
        // }
        
    }
    
    public function test3($id){
        
    
    
   }
   public function test2(){
        $var ="HBR";
        
        $mes1="It is observed that your ".$var." has disposed ".$var." in an unauthorized/public place ".$var." on ".$var." ".$var.". The ".$var." is lifted from site ".$var.". You are liable to pay penalty of Rs.10,000/- per tonne using below link. This is an automated notice, kindly reach out to concerned authorities as below ".$var.". For any queries, contact BBMP SWM Cell- Division/Zone/BBMP.
-BBMPPT";

$mes2="It is observed that ".$var." lifted ".$var." from your site ".$var." and disposed in an unauthorized/public place ".$var." on ".$var." at ".$var." which is a clear violation of rules/laws. Copy of Notice is sent to registered mobile number and email ID. You are liable to pay penalty of Rs.10,000/- per tonne using below link. This is an automated notice, kindly reach out to concerned authorities as below ".$var.". For any queries, contact BBMP SWM Cell- Division/Zone/BBMP.
-BBMPPT";
// dd($mese);

       
        $client = new Guzle();
        // foreach($mese as $msg){
            
             $username="Mobile_1-BBMPPT"; 
  $password="bbmppt@1234"; 
   $senderid="BBMPPT"; 
  $message= $mes1;     
//   $mobileno="9731291617"; 
  $mobileno="9633355366,9500508692,7978089897"; 
  $deptSecureKey= "bec3a9cb-a431-4ea5-8e74-90136b52b806"; 
  $templateid="1107169164367068556";
  $encryp_password = sha1(trim($password));;


      $key=hash('sha512',trim($username).trim($senderid).trim($message).trim($deptSecureKey));        
       
             $url = 'http://smsmobileone.karnataka.gov.in/index.php/sendmsg';
             
             

    $data = [
        "username" => $username,
        "password" => $encryp_password,
        "senderid" => $senderid,
        "content" => $message,
        "smsservicetype" => "bulkmsg",
        "mobileno" => $mobileno,
        "key" => $key,
        "templateid" => $templateid,
    ];
    
    
    
    
   
        
       
        
        
        $response = $client->post($url, [
    'json' => $data, 
    
]);

 $statusCode = $response->getStatusCode();
 $id = 1;
    
    if($statusCode ==200){
        // return redirect()->route('testad',['id'=>$id]);
    $var ="HBR";
        
       
$mes2="It is observed that ".$var." lifted ".$var." from your site ".$var." and disposed in an unauthorized/public place ".$var." on ".$var." at ".$var." which is a clear violation of rules/laws. Copy of Notice is sent to registered mobile number and email ID. You are liable to pay penalty of Rs.10,000/- per tonne using below link. This is an automated notice, kindly reach out to concerned authorities as below ".$var.". For any queries, contact BBMP SWM Cell- Division/Zone/BBMP.
-BBMPPT";
// dd($mese);

       
        // $client = new Guzle();
        // foreach($mese as $msg){
            
             $username="Mobile_1-BBMPPT"; 
  $password="bbmppt@1234"; 
   $senderid="BBMPPT"; 
  $message= $mes2;     
//   $mobileno="9731291617"; 
  $mobileno="9633355366,9500508692,7978089897"; 
  $deptSecureKey= "bec3a9cb-a431-4ea5-8e74-90136b52b806"; 
  $templateid="1107169164360388385";
  $encryp_password = sha1(trim($password));;


      $key=hash('sha512',trim($username).trim($senderid).trim($message).trim($deptSecureKey));        
       
             $url = 'http://smsmobileone.karnataka.gov.in/index.php/sendmsg';
             
             

    $data = [
        "username" => $username,
        "password" => $encryp_password,
        "senderid" => $senderid,
        "content" => $message,
        "smsservicetype" => "bulkmsg",
        "mobileno" => $mobileno,
        "key" => $key,
        "templateid" => $templateid,
    ];
    
    
    
    
   
        
       
        
        
        $response = $client->post($url, [
    'json' => $data, 
    
]);

 
  
    echo "sucesssmm";die;



}
        
        
         
  
    echo "sucesss";die;
    
    
   }
   public function test(){
       
        $client = new Guzle();
        
        
         $var ="HBR";
  $username="Mobile_1-BBMPPT"; 
  $password="bbmppt@1234"; 
   $senderid="BBMPPT"; 
  $message="It is observed that your {#var#} has disposed {#var#} in an unauthorized/public place {#var#} on {#var#} {#var#}. The {#var#} is lifted from site {#var#}. You are liable to pay penalty of Rs.10,000/- per tonne using below link. This is an automated notice, kindly reach out to concerned authorities as below {#var#}. For any queries, contact BBMP SWM Cell- Division/Zone/BBMP.
-BBMPPT";     
  $mobileno="9731291617"; 
  $deptSecureKey= "bec3a9cb-a431-4ea5-8e74-90136b52b806"; 
  $templateid="1107169164367068556";
  $encryp_password = sha1(trim($password));;


      $key=hash('sha512',trim($username).trim($senderid).trim($message).trim($deptSecureKey));        
       
             $url = 'http://smsmobileone.karnataka.gov.in/index.php/sendmsg';
             
             

    $data = [
        "username" => $username,
        "password" => $encryp_password,
        "senderid" => $senderid,
        "content" => $message,
        "smsservicetype" => "singlemsg",
        "mobileno" => $mobileno,
        "key" => $key,
        "templateid" => $templateid,
    ];
    
    
    
    
   
        
       
        
        
        $response = $client->post($url, [
    'json' => $data, 
    
]);
      echo $statusCode = $response->getStatusCode();
    //   echo $headers = $response->getHeaders();
        echo $body = $response->getBody()->getContents(); 
    die;
    
    if ($response->successful()) {
        return $response->body(); // Successful response
    } else {
        return $response->status(); // HTTP error status code
    }
   }
    public function datas()
    {
         $upid = Auth::guard('customer')->user()->id;
            $pick =  DB::table('pick')->where('cust_id', $upid)->where('created_at','LIke', \Carbon\Carbon::today()->format('Y-m-d').'%')->where('status', 1)->count();
            $dump =  DB::table('dump')->where('cust_id', $upid)->where('created_at','LIke', \Carbon\Carbon::today()->format('Y-m-d').'%')->where('status', 1)->count();
    //   echo  $res = $pick + $dump;die;
       
    }
    public function logindumplist()
    {
        if(Auth::guard('customer')->check())
        {
             $upid = Auth::guard('customer')->user()->id;
             $data =  DB::table('pick')->where('cust_id', $upid)->where('status', 1)->get();
            return view('includes.listdump', compact('data')); 
            
        }
        else{
            return redirect()->route('login');
        }
    }
    public function historydetails($id)
    {
        if(Auth::guard('customer')->check())
        {
        $upid = Auth::guard('customer')->user()->id;
        $datadetails =  DB::table('pick')->where('cust_id', $upid)->where('id', $id)->first();
        $verifydetails = DB::table('cdverify')->join('dump', 'cdverify.did', '=', 'dump.id')->where('cdverify.cust_id', $upid)->first();
      //   dd($verifydetails);
          return view('includes.historydetails', compact('datadetails','verifydetails')); 
        }
        else{
            return redirect()->route('login');
        }
        
    }
    public function loginhistory()
    {
        if(Auth::guard('customer')->check())
        {
             $upid = Auth::guard('customer')->user()->id;
        
             $data =  DB::table('pick')->where('cust_id', $upid)->where('status', 1)->get();
            return view('includes.history', compact('data')); 
            
        }
        else{
            return redirect()->route('login');
        }
    }
    public function dumpstore(Request $request)
    {
        
      
         if(Auth::guard('customer')->check())
        {
        $nme = \Carbon\Carbon::now()->format('YmdHis');
        $imageData = $request->input('image_data');
        if(!empty($imageData)){
            
        $imageName = $nme.'.png'; // Provide a desired name for the uploaded image
        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageData = base64_decode($imageData);
        // dd($imageData);
        
        // Save the image to the desired location
        file_put_contents(public_path('uploads/dump/' . $imageName), $imageData);
        
        $data['image_data'] = $imageName;
        }
        $data['pid'] = $request->input('pid')? $request->input('pid') : '';
        $latlong = explode(',',$request->latit);
        $wards = DB::table('ward')->where('x_min','<=',$latlong[0])->where('x_max','>=',$latlong[0])
                  ->where('y_min','<=',$latlong[1])->where('y_max','>=',$latlong[1])->get();
        $ward = '';
        foreach($wards as $_ward){
          $geofence = new Polygon();
          $boundry_points = explode('|',$_ward->boundry);
          foreach($boundry_points as $point){
            $_latlong = explode(',',$point);
            $_lat = (float) $_latlong[0];
            $_long = (float) $_latlong[1];
            $geofence->addPoint(new Coordinate($_lat,$_long));
          }
          $location = new Coordinate((float)$latlong[0], (float)$latlong[1]);
          if($geofence->contains($location)){
            $ward = $_ward;
            break;
          }
        }
        if(!$ward){
          return redirect()->route('login.dump')->with('error', 'Something wrong & invalid');
        }
        $zone_id = DB::table('division')->where('id', $ward->division_id)->value('zone_id');
        // $data['zone'] = $request->input('zone');
        // $data['division'] = $request->input('division');
        // $data['ward'] = $request->input('ward');
        $data['zone'] = $zone_id;
        $data['division'] = $ward->division_id;
        $data['ward'] = $ward->id;
        $data['latit'] = $request->input('latit');
        $data['descp'] = $request->input('descp');
        $data['dstatus'] = $request->input('dstatus');
        $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
        $uid = Str::random(4, '1234567890');
        $data['uid'] = "CDWMS".$uid;
        $data['cust_id'] = Auth::guard('customer')->id();
        
        
    //      $jhidet = DB::table('customers')->where('roles', 4)->where('zone',$data['zone'])->where('division', $dumpdet->division)->where('ward',$dumpdet->ward)->first();
       
    //   dd($data);
        $result =  DB::table('dump')->insert($data);
        $did = DB::getPdo()->lastInsertId();
        if(!empty($result))
        {
            // return redirect()->route('apitest',['id'=>$did]);
            return redirect()->route('login.history')->with('success', 'Added successfully!');
        }
        else
        {
            return redirect()->route('login.dump')->with('error', 'Something wrong & invalid');
        }
        }
        else{
            return redirect()->route('login');
        }
    
    }
    public function pickstore(Request $request)
    {
         if(Auth::guard('customer')->check())
        {
            
          //  dd($request->all());

            
        $nme = \Carbon\Carbon::now()->format('YmdHis');
        $imageData = $request->input('image_data');
        $imageName = $nme.'.png'; // Provide a desired name for the uploaded image
        if(!empty($imageData))
        {
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageData = base64_decode($imageData);
            // Save the image to the desired location
            file_put_contents(public_path('uploads/pick/' . $imageName), $imageData);
    
            $data['image_data'] = $imageName;
        }
        $data['waste'] = $request->input('waste');
        $latlong = explode(',',$request->latit);
        $wards = DB::table('ward')->where('x_min','<=',$latlong[0])->where('x_max','>=',$latlong[0])
                  ->where('y_min','<=',$latlong[1])->where('y_max','>=',$latlong[1])->get();
        $ward = '';
        foreach($wards as $_ward){
          $geofence = new Polygon();
          $boundry_points = explode('|',$_ward->boundry);
          foreach($boundry_points as $point){
            $_latlong = explode(',',$point);
            $_lat = (float) $_latlong[0];
            $_long = (float) $_latlong[1];
            $geofence->addPoint(new Coordinate($_lat,$_long));
          }
          $location = new Coordinate((float)$latlong[0], (float)$latlong[1]);
          if($geofence->contains($location)){
            $ward = $_ward;
            break;
          }
        }
        if(!$ward){
          return redirect()->route('login.pick')->with('error', 'Something wrong & invalid');
        }
        $zone_id = DB::table('division')->where('id', $ward->division_id)->value('zone_id');
        
     
        // $data['zone'] = $request->input('zone');
        // $data['division'] = $request->input('division');
        // $data['ward'] = $request->input('ward');
        $data['zone'] = $zone_id;
        $data['division'] = $ward->division_id;
        $data['ward'] = $ward->id;
        $data['latit'] = $request->input('latit');
        $data['descp'] = $request->input('descp');
        $data['phone'] = $request->input('phone');
        $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
        $uid = Str::random(4, '1234567890');
        $data['uid'] = "CDWMS".$uid;
        $data['cust_id'] = Auth::guard('customer')->id();
       
        $result =  DB::table('pick')->insert($data);
        $sid = DB::getPdo()->lastInsertId();
        $request->session()->put('sts' , $sid);
        

        
        if(!empty($result))
        {
            
            return redirect()->route('login.dump.list')->with('success', 'Added successfully!');
        }
        else
        {
            return redirect()->route('login.pick')->with('error', 'Something wrong & invalid');
        }
        
        }
        else{
            return redirect()->route('login');
        }
    
    }
     public function loginpick()
    {
        if(Auth::guard('customer')->check())
        {
            return view('includes.pick'); 
            
        }
        else{
            return redirect()->route('login');
        }
    }
    public function logindump()
    {
        if(Auth::guard('customer')->check())
        {
            
                return view('includes.dump'); 
            
             
        }
        else{
            return redirect()->route('login');
        }
    }
    public function logindum($id)
    {
        if(Auth::guard('customer')->check())
        {
            if($id){
                return view('includes.dump', compact('id')); 
            }
              
        }
        else{
            return redirect()->route('login');
        }
    }
    public function languagestore(Request $request){
        
       
            $lang = encrypt($request->lang);
            // return view('includes.otplogin', compact('lang'));
            return redirect()->route('register',['id'=>$lang]);
        
    }
    public function listlanguage(){
        
        return view('includes.listlanguage');
    }
   
    public function form(){
        
        return view('includes.otplogin');
    }
    public function generate($id)
    {
        $to = decrypt($id);
        $otp = mt_rand(100000, 999999);
        $smsServiceUrl = env('SMS_SERVICE_URL');
        
        $response = Http::post($smsServiceUrl, [
        'api_key' => config('app.sms_api_key'),
        'message' => "Your OTP is: $otp",
        'to' => $to,
    ]);
    
     if ($response->failed()) {
        $statusCode = $response->status();
        $responseBody = $response->body();
        // Log or display the error information for debugging
        return "Request failed with status $statusCode. Response: $responseBody";
    }
    echo $status_code = $response->getStatusCode();
       

        dd($response);


        
        // $content = $response->getBody()->getContents();
        
        $status_code = $response->getStatusCode();
        if($status_code == '200'){
            
            //check otp pending
            // DB::table('customer_otp')->where('cust_id', $user->id)->delete();
            
            $upd['cust_id'] = $to;
            $upd['otp'] = $otp;
            $upd['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
            
            $userOtp = DB::table('customer_otp')->insertGetId($upd);
            
            return redirect()->route('otp.verify', ['id' => encrypt($userOtp)]); 
            
            
        }
        else
        {
            return redirect()->back()->with('error', 'Sms Gateway is not working');    
        }
            
   
        
        
    }
    public function logincalenderdetails($id)
    {
        $find = "EVENTS";
        $chkval = Str::contains($id, $find);
        if($chkval){
            //events
            $events =  DB::table('pwa_events')->where('eid', $id)->first();
            return redirect()->route('login.events.detail', ['id'=>$events->events_id]);
        }
        else{
            //meetings
            $meetings =  DB::table('pwa_meetings')->where('eid', $id)->first();
            return redirect()->route('login.meetings.detail', ['id'=>$meetings->id]);
        } 
        
    }
    
    public function enquirystore(Request $request)
    {
        $data['cust_id'] = Auth::guard('customer')->id();
        $data['opportunitytype'] = $request->input('opportunitytype');
        $data['referalstatus'] = $request->input('referalstatus');
        $data['referencetype'] = $request->input('referencetype');
        $data['descp'] = $request->input('descp');
        $data['phone'] = $request->input('phone');
        $data['name'] = $request->input('name');
        $data['member'] = $request->input('member');
        $data['created_at'] = date('Y-m-d H:i:s');
        // dd($data);
        if(Auth::guard('customer')->user()->roles == 1){
           
        // $data['chapter'] = Auth::guard('customer')->user()->category;
        $data['status'] = 2;
        }
        else if(Auth::guard('customer')->user()->roles == 2)
        {
            
            if($request->input('opportunitytype') == 4)
            {
                $data['category'] = NULL;
                $data['member'] = NULL;
                $data['status'] = 2;
                
            }
            // else
            // {
            //     $data['chapter'] = $request->input('chapter');
            // }
            
        }
       
        // dd($data);
        $result =  DB::table('opportunity')->insert($data);

        if(!empty($result))
        {
            return redirect()->route('login.media.list')->with('success', 'Your requiremnt is noted, Our registered member will reach you soon');
        }
        else
        {
            return redirect()->route('login.enquiry.add')->with('error', 'Something wrong & invalid');
        }
    
    }
    public function enquiryadd($id)
    {
        if(Auth::guard('customer')->check())
        {
        $enquiry =  DB::table('customers')->where('id', $id)->first();
        // dd($enquiry);
            return view('includes.addenquiry', compact('enquiry')); 
        }
        else{
            return redirect()->route('login');
        }
    }
   
    public function terms()
    {
        return view('includes.terms');
    }

    public function verifymobile(Request $request)
    {

        $details =  DB::table('customers')->where('phone', $request->input('phone'))->get();
        
        return view('includes.checkstatus', compact('details'));

        // if(!empty($chkexist))
        // {
        //     return redirect()->route('checkstatus')->with('error', 'Already Registered');
        // }
        // else
        // {
        //     return redirect()->route('checkstatus')->with('success', 'It is not registered, Kindly register');
        // }
    }
    
    public function checkstatus()
    {
        return view('includes.checkstatus');  
    }

    public function index()
    {
        if(Auth::guard('customer')->check())
        {
        return redirect()->route('login');
        $dash['banner'] = DB::table('pwa_banner')->select('*')->where('status',1)->get();
        $dash['news'] = DB::table('pwa_news')->select('*')->where('status',1)->get();
        $dash['activities'] = DB::table('pwa_activities')->select('*')->where('status',1)->get();
        $dash['updates'] = DB::table('pwa_updates')->select('*')->where('status',1)->get();
        $dash['events'] = DB::table('pwa_events')->select('*')->where('status',1)->limit('1')->first();
        $dash['scheme'] = DB::table('pwa_scheme')->select('*')->where('status',1)->get();
        $dash['about'] = DB::table('pwa_about')->select('*')->where('status',1)->get();
        $dash['content'] = DB::table('pwa_content')->select('*')->where('status',1)->limit('1')->first();
        $dash['services'] = DB::table('pwa_services')->select('*')->where('status',1)->get();
        
         $dash['past'] =  DB::table('pwa_meetings')
         ->where('date','<', \Carbon\Carbon::today()->format('m/d/Y'))
        //  ->where('time','<', \Carbon\Carbon::today()->format('H:i'))
         ->where('status', 1)->get();
            $dash['new'] =  DB::table('pwa_meetings')
            ->where('date','=', \Carbon\Carbon::today()->format('m/d/Y'))
            // ->where('time','>=', \Carbon\Carbon::today()->format('H:i'))
            ->where('status', 1)
            ->get();
            $dash['upcoming'] =  DB::table('pwa_meetings')
            ->where('date','>', \Carbon\Carbon::today()->format('m/d/Y'))
            // ->where('time','>', \Carbon\Carbon::today()->format('H:i'))
            ->where('status', 1)->get();
            
            // echo \Carbon\Carbon::today()->format('H:i');
            // dd( $dash['new']);
            
        return view('includes.index', compact('dash'));
        }
        else{
            return view('includes.login'); 
        }
    }

    // public function register($id)
    // {
        
    //     $lang = decrypt($id);
        
    //     return view('includes.register', compact('lang'));
        
    // }
    public function register()
    {
        
        
        return view('includes.register');
    }

    public function registerstore(Request $request)
    {
            //registration
            
            $chkexist =  DB::table('customers')->where('phone', $request->input('phone'))->first();
            
            
    
            if(!empty($chkexist))
            {
               
                return redirect()->back()->with('error', 'Owner number already registered');
            }
            else
            {
                $data['lang'] = $request->input('lang');
                $data['phone'] = $request->input('dphone');
                $data['vno'] = $request->input('vno');
                $data['oname'] = $request->input('oname');
                $data['ophone'] = $request->input('ophone');
                $data['address'] = $request->input('oaddress');
                $data['oadr'] = $request->input('oadr');
                $data['oname'] = $request->input('oname');
                $data['dname'] = $request->input('dname');
                $data['dphone'] = $request->input('dphone');
                $data['daddress'] = $request->input('daddress');
                $data['lcno'] = $request->input('lcno');
                $data['dadr'] = $request->input('dadr');
                $data['vehicle_type'] = $request->input('vehicle_type');
                $data['vehicle_capacity'] = $request->input('vehicle_capacity');
                
                $data['password'] = Hash::make($request->password);
                $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                $data['updated_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                $data['status'] = '1';
                
                if($request->file('vimage'))
                {
                    $file= $request->file('vimage');
                   
                     $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['vimage']= $filename;
                }
                
                
                if($request->file('oimage'))
                {
                    $file= $request->file('oimage');
                    $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['oimage']= $filename;
                }
                if($request->file('oadrimage'))
                {
                    $file= $request->file('oadrimage');
                    $filename=  uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['oadrimage']= $filename;
                }
                if($request->file('lcimage'))
                {
                    $file= $request->file('lcimage');
                    $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['lcimage']= $filename;
                }
                if($request->file('dadrimage'))
                {
                    $file= $request->file('dadrimage');
                    $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['dadrimage']= $filename;
                }
                if($request->file('vehicle_rc'))
                {
                    $file= $request->file('vehicle_rc');
                    $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['vehicle_rc']= $filename;
                }
                if($request->file('fitness_cerificate'))
                {
                    $file= $request->file('fitness_cerificate');
                    $filename= uniqid().$file->getClientOriginalName();
                    $file-> move(public_path('uploads/customer'), $filename);
                    $data['fitness_cerificate']= $filename;
                }
                
                
                $cstresult = DB::table('customers')->insert($data);
                 
                
                $v =  DB::getPdo()->lastInsertId();
                $upd['reg_id'] = "CDWMS00".$v;
                
                $url = $v;
                // $qrCode = QrCode::format('png')->size(250)->margin(2)->generate($url); 
                // $flname = date("dmyhis").".png";
                // Storage::disk('img')->put($flname, $qrCode);
                // $upd['qrcode'] = $flname;
                
                DB::table('customers')->where('id', $v)->update($upd);
                
                if($cstresult)
                {
                    return redirect()->route('login')->with('success','Registered successfully!!');
                 
                }
                else
                {
                    return redirect()->back()->with('error', 'Invalid inputs you entered');
                }
            
        
        }

    }

    public function dashboard()
    {
        $dashactive1 = "active-nav";
        return view('includes.index', compact('dashactive1')); 
    }

    public function maintanence()
    {
        return view('includes.maintanence');
    }

    public function logout()
    {
        Auth::logout();
       
        $upid = Auth::guard('customer')->user()->id;
        $user = DB::table('customers_logs')->where('custid', $upid)->first();
        if(!empty($user)){
        
            $updata['logout'] = date('Y-m-d H:i:s');
            DB::table('customers_logs')->where('custid',$upid)->update($updata);
        }
        Auth::guard('customer')->logout();
        return redirect()->route('login')->with('success','You account has been logged out successfully!');
    }

    public function forgotpassword()
    {
        return view('includes.forgot-password');  
    }
    
    public function forgotpasswordstore(Request $request)
    {
        $chkphone =  DB::table('customers')->where('phone', $request->input('phone'))->first();
        if(!empty($chkphone))
        {
            $phone = $request->input('phone');
            
            return view('includes.confirm-password', compact('phone'));  
            
        }
        else
        {
            return redirect()->route('forgot-password')->with('error', 'You entered phone number not registered');
        }
    }
    public function forgotverify(Request $request , $id){
        
        $details['id'] = decrypt($id);
        
        if ($request->session()->has('error')) {
            
            $value = $request->session()->get('error');
            return view('includes.forgotverify', compact('details'))->with('error', $value);
        }
        
        return view('includes.forgotverify', compact('details'));
    }
    public function forgotverifyOtp(Request $request)
{
    
    $code = $request->otp;
    $id = $request->id;
    
    $result = DB::table('customer_otp')->where('id', $id)->where('otp', $code)->first();
    
    
    
    
    if(!empty($result)) {
        $phone = $result->cust_id;
        
        return view('includes.confirm-password', compact('phone'));  
        
            
    } else {
        
        return redirect()->route('otp.forgotverify', ['id' => encrypt($id)])->with('error', 'Invalid OTP');
    }
}
    
    public function confirmpasswordstore(Request $request)
    {
       $data['password'] = Hash::make($request->password);
       DB::table('customers')->where('phone', $request->input('phone'))->update($data);
       
       return redirect()->route('login')->with('success', 'Password Changed');
       
   }
   
    public function loginind()
    {
        
            return view('includes.login'); 
        
    }
    
    public function login(Request $request)
    {
    $chkphone =  DB::table('customers')->where('roles','=', 0)->where('phone', $request->input('phone'))->where('password', Hash::check('plain-text', $request->input('password')))->first();

    if(!empty($chkphone))
    {

        if(Hash::check($request->input('password'),$chkphone->password))
        {
            $credentials = $request->only('phone', 'password');
            // dd($credentials);
            if(Auth::guard('customer')->attempt($credentials))
            {
                //customer login session
                $dat = Auth::guard('customer')->user();
                $request->session()->put('customers' , $dat);
                $request->session()->save();
                
                //customer logs
                $updata['custid'] = Auth::guard('customer')->user()->id;
                $updata['login'] = date('Y-m-d H:i:s');
                $updata['ip'] = $request->ip();
                DB::table('customers_logs')->insert($updata);
                
                return redirect()->route('login.dashboard')->with('success','Your account has been logged in successfully!');
                
            }
            else
            {
                return redirect()->route('login');
            } 
        }
        else
        {
            return redirect()->route('login')->with('error','Incorrect password');
        }
    }
    else
    {
        return redirect()->route('login')->with('error','Invalid Credentials'); 
    }

}
    
    public function logindashboard()
    {
        if(Auth::guard('customer')->check())
        {
            // dd(Auth::guard('customer')->user()->roles);
            // return redirect()->route('dashboard');
            
                 $id = Auth::guard('customer')->id();
                 $chap = Auth::guard('customer')->user()->category;
                 $data['given'] = DB::table('opportunity')->select('opportunity.*')
        ->where('opportunity.cust_id',$id)
        // ->where('opportunity.category', $chap)
        ->where('opportunity.status', 1)
        ->count();
        
        
        
        
        $data['received'] = DB::table('opportunity')->select('opportunity.*')
        ->where('opportunity.cust_id','!=',$id)
        ->where('opportunity.category', $chap)
        ->orWhere('opportunity.member', '=', $id)
        ->where('opportunity.status', 1)
        ->count();
        
        $data['total'] = DB::table('pwa_meetings')
        ->where('status', 1)
        ->count();
        
        $data['attended'] = DB::table('pwa_meetings_attendance')->where('custid', $id)
        ->where('status', 1)
        ->count();
        
            return view('includes.dashboard', compact('data')); 
                
            
            
            
        }
        else{
            return redirect()->route('login');
        }
    }
    public function loginevents()
    {
        if(Auth::guard('customer')->check())
        {
            $events =  DB::table('pwa_events')->where('status', 1)->get();
        
        return view('includes.events', compact('events')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function logineventsdetails($id)
    {
        if(Auth::guard('customer')->check())
        {
            $events =  DB::table('pwa_events')->where('events_id', $id)->first();
            return view('includes.eventsdetail', compact('events')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function loginmeetings()
    {
        if(Auth::guard('customer')->check())
        {
           
           
            $meetings['past'] =  DB::table('pwa_meetings')->where('date','<', \Carbon\Carbon::today()->format('m/d/Y'))->where('status', 1)->get();
            $meetings['new'] =  DB::table('pwa_meetings')->where('date','=', \Carbon\Carbon::today()->format('m/d/Y'))->where('status', 1)->get();
            $meetings['upcoming'] =  DB::table('pwa_meetings')->where('date','>', \Carbon\Carbon::today()->format('m/d/Y'))->where('status', 1)->get();
           
        
        return view('includes.meetings', compact('meetings')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function loginmeetingsdetails($id)
    {
        if(Auth::guard('customer')->check())
        {
            $meetings =  DB::table('pwa_meetings')->where('id', $id)->first();
            return view('includes.meetingsdetail', compact('meetings')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function loginnews()
    {
        if(Auth::guard('customer')->check())
        {
             $news =  DB::table('pwa_news')->where('status', 1)->get();
        return view('includes.news', compact('news')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function loginnewsdetail($id)
    {
        if(Auth::guard('customer')->check())
        {
            $news =  DB::table('pwa_news')->where('news_id', $id)->first();
            return view('includes.newsdetail', compact('news')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function logincalender()
    {
        if(Auth::guard('customer')->check())
        {
             $calender =  DB::table('calender')->where('status', 1)->get();
            //  $calender = DB::table('calender')
            //  ->select('pwa_meetings.id as meetid','pwa_events.events_id as eveid', 'calender.*')
            //  ->join('pwa_meetings', 'pwa_meetings.eid', '=', 'calender.eid')
            //  ->join('pwa_events', 'pwa_events.eid', '=', 'calender.eid')
            //  ->where('calender.status', 1)
            //  ->get();
            // dd($calender);
    
            return view('includes.calender', compact('calender')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function loginprofile()
    {
        if(Auth::guard('customer')->check())
        {
        return view('includes.profile'); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function logingallery()
    {
        if(Auth::guard('customer')->check())
        {
            $gallery =  DB::table('pwa_gallery')->where('status', 1)->get();
        return view('includes.gallery', compact('gallery'));  
        }
    }
    
    public function loginsupport()
    {
        if(Auth::guard('customer')->check())
        {
        return view('includes.maintanence'); 
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function listmembers()
    {
        if(Auth::guard('customer')->check())
        {
        $members = Customer::select('customers.*', 'pwa_category.name as catname', 'pwa_subcategory.name as subcatname')
        ->join('pwa_category','customers.category','=', 'pwa_category.id','left')
        ->join('pwa_subcategory','customers.subcategory','=', 'pwa_subcategory.id','left')
        ->where('customers.roles', 2)
        ->where('customers.status', 1)->get();
        // $members = Customer::all();
        return view('includes.listmembers', compact('members'));  
    }
        else{
            return view('includes.login'); 
        }
    }
    
    public function memberdetails($id)
    {
        $memberdetails = Customer::select('customers.*')
        
    //    $memberdetails = Customer::select('customers.*', 'pwa_category.name as catname', 'pwa_subcategory.name as subcatname', 'pwa_chapter.name as chaptername', 'pwa_country.name as countryname', 'pwa_state.name as statename')
        // ->join('pwa_category','customers.category','=', 'pwa_category.id')
        // ->join('pwa_subcategory','customers.subcategory','=', 'pwa_subcategory.id')
        // ->join('pwa_chapter','customers.chapter','=', 'pwa_chapter.id')
        // ->join('pwa_country','customers.country','=', 'pwa_country.id')
        // ->join('pwa_state','customers.state','=', 'pwa_state.id')
        ->where('customers.id', $id)->where('customers.status', 1)->first();
        
        return view('includes.memberdetails', compact('memberdetails'));  
    }
    
    public function opportunitylist()
    {
        if(Auth::guard('customer')->check())
        {
            $id = Auth::guard('customer')->id();
            $chap = Auth::guard('customer')->user()->category;
            
           $data['given'] = DB::table('opportunity')->select('opportunity.*')
        ->where('opportunity.cust_id',$id)
        // ->where('opportunity.category', $chap)
        ->where('opportunity.status', 1)
        ->orderBy('id', 'desc')
        ->get();
        
        
        
        
        $data['received'] = DB::table('opportunity')->select('opportunity.*')
        ->where('opportunity.cust_id','!=',$id)
        ->where('opportunity.category', $chap)
        ->orWhere('opportunity.member', '=', $id)
        ->where('opportunity.status', 1)
        ->orderBy('id', 'desc')
        ->get();
        
      
            
            
            
            return view('includes.listopportunity', compact('data')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function opportunitystore(Request $request)
    {
        $data['uid'] = "REQ".uniqid();
        $data['cust_id'] = Auth::guard('customer')->id();
        $data['opportunitytype'] = $request->input('opportunitytype');
        $data['opportunityto'] = $request->input('opportunityto');
        $data['referalstatus'] = $request->input('referalstatus');
        $data['referencetype'] = $request->input('referencetype');
        $data['descp'] = $request->input('descp');
        $data['phone'] = $request->input('phone');
        $data['name'] = $request->input('name');
        $data['member'] = $request->input('member');
        $data['category'] = $request->input('category');
        $data['subcategory'] = $request->input('subcategory');
        $data['created_at'] = date('Y-m-d H:i:s');
        // dd($data);
        if(Auth::guard('customer')->user()->roles == 1){
           
        // $data['chapter'] = Auth::guard('customer')->user()->category;
        $data['status'] = 2;
        }
        else if(Auth::guard('customer')->user()->roles == 2)
        {
            
            if($request->input('opportunitytype') == 4)
            {
                $data['category'] = NULL;
                $data['member'] = NULL;
                $data['status'] = 2;
                
            }
            // else
            // {
            //     $data['chapter'] = $request->input('chapter');
            // }
            
        }
       
        // dd($data);
        $result =  DB::table('opportunity')->insert($data);

        if(!empty($result))
        {
            
            $otp = mt_rand(100000, 999999);
                $client = new Guzle();
                $workingKey = 'Ab03e3e01101171ea663244197610958f';
                $sender = 'VBFSMS';
                $to = Auth::guard('customer')->user()->phone;
                $message = 'Your requirement has been posted. Our members from particular category will contact you shortly. For any details call back Vipra Business Forum on 9606274007';
                $templateid = '1207168343809077877';
                
                $url = 'http://map-alerts.smsalerts.biz/api/web2sms.php';
                $params = [
                'query' => [
                'workingkey' => $workingKey,
                'sender' => $sender,
                'to' => $to,
                'message' => $message,
                'template id' => $templateid
                ]
                ];
                $response = $client->get($url, $params);
                
                $status_code = $response->getStatusCode();
                if($status_code == '200')
                {
                    return redirect()->route('login.opportunity.list')->with('success', 'Your requiremnt is noted, Our registered member will reach you soon');
                }
                else{
                    return redirect()->route('login.opportunity.add')->with('error', 'Sms gateway invalid now!!!');
                }
        }
        else
        {
            return redirect()->route('login.opportunity.add')->with('error', 'Something wrong & invalid');
        }
    
    }
    public function opportunityadd()
    {
        if(Auth::guard('customer')->check())
        {
        return view('includes.addopportunity'); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function opportunitydetails($id)
    {
       
        $list = DB::table('opportunity')
        ->select('opportunity.name as opname','opportunity.descp as descpname','opportunity.phone','customers.username as custname', 'opportunity.created_at as dat', 'pwa_referencetype.name as refname', 'pwa_opportunitytype.name as optname', 'pwa_referalstatus.name as referalname', 'pwa_opportunityconnect.name as conname')
        ->join('customers','opportunity.cust_id','=', 'customers.id', 'left')
        ->join('pwa_referencetype','opportunity.referencetype','=', 'pwa_referencetype.id', 'left')
        ->join('pwa_opportunitytype','opportunity.opportunitytype','=', 'pwa_opportunitytype.id', 'left')
        ->join('pwa_referalstatus','opportunity.referalstatus','=', 'pwa_referalstatus.id', 'left')
        ->join('pwa_opportunityconnect','opportunity.opportunityto','=', 'pwa_opportunityconnect.id', 'left')
        ->where('opportunity.id', $id)->first();
        
        return view('includes.opportunitydetails', compact('list'));  
    }
     public function allmedia()
    {
        if(Auth::guard('customer')->check())
        {
            
            //checking expiry of business post
                $dae = \Carbon\Carbon::today()->subDay(7);  /*after one week expiry*/
                $items = DB::table('media')->select('*')->where('created_at', '<=', $dae)->where('status', 1)->get();
                // dd($items);
                if($items){
                    foreach($items as $item)
                    {
                        $daa['status'] = 4;
                        $res =  DB::table('media')->where('id', $item->id)->update($daa);
                    }
                }
                
                
                
         $data =  DB::table('media')->orderBy('id', 'desc')->where('status',1)->get();
            return view('includes.listmedia', compact('data')); 
        }
        else{
            return redirect()->route('login');
        }
    }
    public function allmediaposts($id)
    {
        if(Auth::guard('customer')->check())
        {
            $media =  DB::table('media')->where('id', $id)->first();
            return view('includes.listmediaposts', compact('media')); 
        }
        else
        {
            return redirect()->route('login');
        }
    }
    public function addmedia()
    {
        if(Auth::guard('customer')->check())
        {
            
        return view('includes.addmedia'); 
        }
        else{
            return redirect()->route('login');
        }
    }
     public function addmediastore(Request $request)
    {
        if(Auth::guard('customer')->check())
        {
          
            //validation for daily once
            $chkmedia =  DB::table('media')
            ->where('cust_id','=' , Auth::guard('customer')->id())
            // ->where('created_at','LIke', date('Y-m-d').'%')
            ->where('created_at','LIKE', \Carbon\Carbon::today()->format('Y-m-d').'%')
            ->first();
            if(!empty($chkmedia))
            {
                return redirect()->route('login.media.add')->with('error', 'Business Posting is limited! You can add only one per day');
            }
            else{
                
                
                //validation for weekly twice 
                $weekmedia =  DB::table('media')
            ->where('cust_id','=' , Auth::guard('customer')->id())
            ->whereBetween('created_at', [\Carbon\Carbon::today()->startOfWeek(), \Carbon\Carbon::today()->endOfWeek()])
            ->count();
            
            if($weekmedia >= 2)
            {
                return redirect()->route('login.media.add')->with('error', 'Business Posting is limited! You can add only weekly twice');
            }
            
            
            $data['cust_id'] = Auth::guard('customer')->id();
            $data['title'] = $request->input('title');
            $data['category'] = $request->input('category');
            $data['uid'] = "BP".uniqid();
            $data['descp'] = $request->input('descp');
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['status'] = 2;
            
            if($request->file('image'))
        {
            $file= $request->file('image');
            $filename= date('YmdHis').$file->getClientOriginalName();
            $file-> move(public_path('uploads/media'), $filename);
            $data['image']= $filename;
        }
            
           
            
            $result =  DB::table('media')->insert($data);
    
            if(!empty($result))
            {
                return redirect()->route('login.media.list')->with('success', 'New Business Posted');
            }
            else
            {
                return redirect()->route('login.media.add')->with('error', 'Something wrong & invalid');
            }
        }
        }
        else{
            return redirect()->route('login');
        }
    
    }


}
