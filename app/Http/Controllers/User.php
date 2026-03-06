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


class User extends Controller
{
    public function apitest2($id){
        
        
        // if(Auth::guard('customer')->check())
        // {
        $dumpdet =  DB::table('dump')->where('id', $id)->first();
        $pickdet = DB::table('pick')->where('id', $dumpdet->pid)->first();
        $custdet = DB::table('customers')->where('id', $pickdet->cust_id)->first();
        
        $var = $dumpdet->uid;
        // echo $var;die;
        
        // $cstid = Auth::guard('customer')->user()->id;
        
        //jhidetails
        
        // $jhidet = DB::table('customers')->where('id', $cstid)->where('roles', 4)->first();
        // if($jhidet){
        //     $jhiphn = $jhidet->phone;
        // }
        // else{
        //     $jhiphn = '';
        // }
        
        //driver detail
        $dphn = $custdet->phone;
        $ophone = $custdet->ophone;
        
        
        $client = new Guzle();
        
        
    
        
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
   $mobileno= $dphn.','.$ophone; 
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

 $statusCode = $response->getStatusCode();
if($statusCode ==200)
{
         return redirect()->route('user.dump')->with('success', 'Verified successfully!!!');
}
else{
     return redirect()->route('user.dump')->with('success', 'Verified successfully...But sms gateway not working, please contact with our team');
}
        
   
        // }
        // else{
        //     return redirect()->route('login');
        // }
        
    }
    public function notice()
    {
        if(Auth::guard('customer')->check())
        {
         $custid = Auth::guard('customer')->user()->id;
        //     $division = Auth::guard('customer')->user()->division;
            $ward = Auth::guard('customer')->user()->ward;
            $imp = explode(',',$ward);
            $data =  DB::table('dump')
                    ->select('dump.*','cdverify.status as vstatus')
                    ->join('cdverify','dump.id','=','cdverify.did')
                    // ->where('dump.zone',$zone)
                    // ->where('dump.division', $division)
                    ->whereIn('dump.ward',$imp)
                    ->where('cdverify.cust_id',$custid)
                    ->where('cdverify.status',2)
                    ->get();
        
        
        return view('includes.user.notice', compact('data')); 
        }
        else{
            return redirect()->route('user.login');
        }
   
    }
     public function history()
    {
        if(Auth::guard('customer')->check())
        {
            // $zone = Auth::guard('customer')->user()->zone;
            // $division = Auth::guard('customer')->user()->division;
            $ward = Auth::guard('customer')->user()->ward;
            $custid = Auth::guard('customer')->user()->id;
            
            
             $imp = explode(',',$ward);
             
             
            $data =  DB::table('dump')
                    ->select('dump.*','cdverify.status as vstatus')
                    ->join('cdverify','dump.id','=','cdverify.did')
                    // ->where('dump.zone',$zone)
                    // ->where('dump.division', $division)
                    ->whereIn('dump.ward',$imp)
                    ->where('cdverify.cust_id',$custid)
                    ->where('cdverify.status',1)
                    ->get();
        
        
        return view('includes.user.history', compact('data')); 
        }
        else{
            return redirect()->route('user.login');
        }
   
    }
    public function historydetails($id)
    {
        if(Auth::guard('customer')->check())
        {
            
        $datadetails =  DB::table('dump')->where('id', $id)->first();
          return view('includes.user.historydetails', compact('datadetails')); 
        }
        else{
            return redirect()->route('user.login');
        }
        
    }
    public function verifystore(Request $request)
    {
        
        if(Auth::guard('customer')->check())
        {
            if($request->has('verify')) 
            {
                $data['did'] = $request->input('did');
                $data['dstatus'] = $request->input('dstatus');
                $data['comments'] = $request->input('descp');
                $data['latit'] = $request->input('latit');
                $data['status'] = 1;
                $data['cust_id'] = Auth::guard('customer')->id();
                 $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                
                if($request->file('image'))
                    {
                        $file= $request->file('image');
                        $filename= uniqid().$file->getClientOriginalName();
                        $file-> move(public_path('uploads/verify'), $filename);
                        $data['image']= $filename;
                    }
               
                $result =  DB::table('cdverify')->insert($data);
                
                if(!empty($result))
            {
                return redirect()->route('user.dump');
               
            }
            else{
                return redirect()->back()->with('error','Invalid inputs'); 
            }
            
            
            }
            else{
                $data['did'] = $request->input('did');
                $data['dstatus'] = $request->input('dstatus');
                $data['comments'] = $request->input('descp');
                $data['status'] = 2;
                $data['cust_id'] = Auth::guard('customer')->id();
                 $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
                
                if($request->file('image'))
                    {
                        $file= $request->file('image');
                        $filename= uniqid().$file->getClientOriginalName();
                        $file-> move(public_path('uploads/verify'), $filename);
                        $data['image']= $filename;
                    }
               
                $result =  DB::table('cdverify')->insert($data);
                
                
                if(!empty($result))
            {
                
                return redirect()->route('apitest2',['id'=>$data['did']]);
                // return redirect()->route('user.dump');
            }
            else{
                return redirect()->back()->with('error','Invalid inputs'); 
            }
                
            }
            
        }
        else{
            return redirect()->route('user.login');
        }
    }
    public function loginverify($id)
    {
        if(Auth::guard('customer')->check())
        {
            return view('includes.user.cdverify', compact('id')); 
            
        }
        else{
            return redirect()->route('user.login');
        }
    }
    
     public function dump()
    {
        if(Auth::guard('customer')->check())
        {
            
            // $zone = Auth::guard('customer')->user()->zone;
            // $division = Auth::guard('customer')->user()->division;
             $ward = Auth::guard('customer')->user()->ward;
            $imp = explode(',',$ward);
            // echo"<br>";
            // print_r($imp);
            // echo"<br>";
            $data =  DB::table('dump')
                        ->select('dump.*')
                        ->join('cdverify','dump.id','=','cdverify.did','left')
                        ->whereNull('cdverify.did')
                        // ->where('zone',$zone)
                        // ->where('division', $division)
                        ->whereIn('dump.ward',$imp)
                        ->get();
        //  dd($data);   
        return view('includes.user.listdump', compact('data')); 
        }
        else{
            return redirect()->route('user.login');
        }
   
    }
    public function qrcode()
    {
        if(Auth::guard('customer')->check())
        {
            
            
        return view('includes.user.qrcode'); 
        }
        else{
            return redirect()->route('user.login');
        }
   
    }
    
    public function loginind()
    {
        
            return view('includes.user.login'); 
        
    }
    
    public function login(Request $request)
    {
    $chkphone =  DB::table('customers')->where('phone', $request->input('phone'))->where('roles','!=',0)->where('password', Hash::check('plain-text', $request->input('password')))->first();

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
                
                return redirect()->route('user.login.dashboard')->with('success','Your account has been logged in successfully!');
                
            }
            else
            {
                return redirect()->route('user.login');
            } 
        }
        else
        {
            return redirect()->route('user.login')->with('error','Incorrect password');
        }
    }
    else
    {
        return redirect()->route('user.login')->with('error','Invalid Credentials'); 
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
        
            return view('includes.user.dashboard', compact('data')); 
                
            
            
            
        }
        else{
            return redirect()->route('user.login');
        }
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
        return redirect()->route('user.login')->with('success','You account has been logged out successfully!');
    }


    public function scanner($id)
    {
      
        if($id){
            $datadetails =  DB::table('pick')->where('cust_id', $id)->where('id', $id)->first();
        echo json_encode($datadetails);
        // return redirect()->route('user.detail', ['id'=>$id]); 
        }
        else{
            $datadetails = "Wrong data";
            echo json_encode($datadetails);
        }
   
    }
    
    public function details($id)
    {
        $datadetail =  DB::table('pick')->where('cust_id', $id)->get();
       
        
        return view('includes.user.details', compact('datadetail')); 
   
    }
    
    
    
}