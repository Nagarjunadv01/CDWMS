<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Http\Requests;

use App\Models\User;

use App\Models\Zone;

use App\Models\Division;

use App\Models\Ward;

use Illuminate\Support\Facades\Hash;

use Session;

use Auth;

use Redirect;

use DataTables;

use Str;

class UserController extends Controller
{
    //app users
     public function manageusers()
    {
         $users = DB::table('customers')->where('roles','>',0)->get();
        return view('admin.manageuserslist',compact('users'));
        
    }
    public function addusers()
    {
         
        return view('admin.users');
        
    }
     public function users(Request $request)
    {
        $chkphone =  DB::table('customers')->where('phone', $request->input('phone'))->where('roles', $request->input('password'))->first();

    if(!empty($chkphone))
    {
        return back()->with('error','its already exist');
        
    }
    else{
        
        $data['username'] = $request->name;
        $data['roles'] = $request->roles;
        $data['zone'] = $request->zone;
        $data['division'] = $request->division;
        $data['ward'] = implode(",",$request->ward);
        $data['phone'] = $request->phone;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        $data['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
        $data['status'] = $request->status ? "1" : "0";
        
        if($request->file('image'))
        {
            $file= $request->file('image');
            $filename= date('YmdHis').$file->getClientOriginalName();
            $file-> move(public_path('uploads/profile'), $filename);
            $data['profile']= $filename;
        }

        $userresult = DB::table('customers')->insert($data);
      
        
        if(!empty($userresult))
        {
           return redirect()->route('adminusers')->with ('succes', 'Users added successfully');
        }
        else
        {
            return back()->with('error','something are wrong.');
        }
        
    }
        
        
    }
    public function editusers($id)
    {
        $user['det'] = DB::table('customers')->where('id', $id)->first();
        $roles = DB::table('roles')->where('status', 1)->get();
        $zones = Zone::where('status', 1)->get();
        $wards = Ward::where('status', 1)->get();
        $divisions = Division::where('status', 1)->get();
        return view('admin.editusers', compact('user','roles','zones','divisions','wards'));
    }
    public function updateusers(Request $request, $id)
    {
        
        $user['username'] =$request->name;
        $user['email'] = $request->email;
        $user['phone'] = $request->phone;
        $user['roles'] = $request->roles;
        $user['zone'] = $request->zone;
        $user['division'] = $request->division;
        $user['ward'] = implode(",",$request->ward);
        // $user['password'] = $request->password;
        $user['status'] = $request->status ? "1" : "0";
        $user['created_at'] = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
        
        
        if($request->file('image'))
        {
            $file= $request->file('image');
            $filename= date('YmdHis').$file->getClientOriginalName();
            $file-> move(public_path('uploads/profile'), $filename);
            $user['profile']= $filename;
        }
        
        
       $upded = DB::table('customers')->where('id', $id)->update($user);
       
         
        if(!empty($upded))
        {
          return redirect()->route('adminusers')->with ('succes', 'User updated successfully');
        }
        else
        {
            return back()->with('error','something are wrong.');
        }
        
        
    }
    public function deleteusers($id)
    {
        $deletd = DB::table('customers')->where('id', $id)->delete();
        if(!empty($deletd))
        {
           return redirect()->route('adminusers')->with ('succes', 'Users deleted successfully');
        }
        
    }
    public function viewusers($id)
    {
        $user = DB::table('customers')->where('id', $id)->first();
        if(!empty($user))
        {
            return view('admin.viewusers', compact('user'));
        }
        
    }
    
    
    public function manageuser()
    {
        $datas = User::Where('admin_id','>', 1)->get();
        if(request()->ajax()) {
            
    
            return DataTables::of($data)
        
            ->addColumn('id', function($data){
                
                if(empty($data)){
                    $id = $data->admin_id;
                }else{
                $id = $data->admin_id;
                }
                return $id;
            })
            
            ->addColumn('name',function($data){
                $name =  '<p class="text-capitalize">'.$data->name.'</p>';
                return $name;
            })
            ->addColumn('image', function($data){
                
                $image = '<img src="'.asset('uploads/profile/' . $data->image).'" class="rounded-circle" width="100" height="100">';
            
                return $image;
            })
            ->addColumn('status', function($data){
    
                    if($data->status != null){

                        if($data->status == 1){
                                $status = '<span class="badge badge-success"> Activated</span>';
            
                            }
                           
                            else{
                                $status = '<span class="badge badge-danger">Not Activated</span>';
                            }
            
                            return $status;

                    }
                    
                })
            ->addColumn('action', function($data){
                
               
                $button = '<div class = "">';
                 $rolid = session('admin.admin_id');
                $rol = DB::table('pwa_user_capabilities')->where('admin_id', $rolid)->first();
                $va = explode(',', $rol->name);
                  
                   foreach($va as $resd)
                   {
                       if($rolid > 1){
                       if($resd == "Edit")
                       {
                          $button .= '
                 <a href="'.url('admin/user/edit/' . $data->admin_id).'" class="btn btn-outline-primary-2x"><i class="icon-pencil-alt"></i></a>
                  
                  ';
                       }
                       if($resd == "Delete")
                       {
                           
                           $button .= '
                <a href="javascript:void(0)" data-id="'.$data->admin_id.'" class="btn btn-outline-danger-2x" id="show-delete" ><i class="icon-trash" data-id="'.$data->admin_id.'"></i></a>
                  ';
                       }
                      
                       }
                      else{
                          
                               if($resd == "Edit")
                               {
                                  $button .= '<a href="'.url('admin/user/edit/' . $data->admin_id).'" class="btn btn-outline-primary-2x"><i class="icon-pencil-alt"></i></a>';
                               }
                               if($resd == "Delete")
                               {
                               $button .= '<a href="javascript:void(0)" data-id="'.$data->admin_id.'" class="btn btn-outline-danger-2x" id="show-delete" ><i class="icon-trash" data-id="'.$data->admin_id.'"></i></a>';
                               }
                           
                      
                       }
                   }
                
                
                
                $button .= '</div>';
                return $button;
            })
           
            ->rawColumns(['action','status','image','name','id'])
            ->addIndexColumn()
            ->make(true);
                
        }
         
        return view('admin.manageuser', compact('datas'));
        
    }
    public function adduser()
    {
         
        return view('admin.user');
        
    }
     public function user(Request $request)
    {

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['password'] = $request->password;
        $data['status'] = $request->status ? "1" : "0";
        
        if($request->file('image'))
        {
            $file= $request->file('image');
            $filename= date('YmdHis').$file->getClientOriginalName();
            $file-> move(public_path('uploads/profile'), $filename);
            $data['image']= $filename;
        }

        $userresult = DB::table('pwa_admin')->insert($data);
        $adid =  DB::getPdo()->lastInsertId();
        
        //capabilities
        
        // if(!empty($request->capab))
        //     {
        //         $capab['admin_id'] = $adid;
        //         $capab['name'] = implode(",",$request->capab);
        //         DB::table('pwa_user_capabilities')->insert($capab);
        //     }
        
        // admin roles
        
        //  $re = $request->roles_id;
        //  foreach($re as $rolesdata){
        //     $rolesd['admin_id'] = $adid;
        //     $rolesd['roles_id'] = $rolesdata;
        //     DB::table('pwa_user_roles')->insert($rolesd);
        //  }
       
        
        
        
        if(!empty($userresult))
        {
           return redirect()->route('adminuser')->with ('succes', 'User added successfully');
        }
        else
        {
            return back()->with('error','something are wrong.');
        }
        
        
    }
    public function edituser($id)
    {
        $user['det'] = User::where('admin_id', $id)->first();
        return view('admin.edituser', compact('user'));
    }
    public function updateuser(Request $request, $id)
    {
        
        $user['name'] =$request->name;
        $user['email'] = $request->email;
        $user['password'] = $request->password;
        $user['status'] = $request->status ? "1" : "0";
        
        
        if($request->file('image'))
        {
            $file= $request->file('image');
            $filename= date('YmdHis').$file->getClientOriginalName();
            $file-> move(public_path('uploads/profile'), $filename);
            $user['image']= $filename;
        }
        
        
       $upded = DB::table('pwa_admin')->where('admin_id', $id)->update($user);
       
        // $adid =  $id;
        //  DB::table('pwa_user_capabilities')->where('admin_id', $adid)->delete();
        //   DB::table('pwa_user_roles')->where('admin_id', $adid)->delete();
          
        //capabilities
        
        // if(!empty($request->capab))
        //     {
        //         $capab['admin_id'] = $adid;
        //         $capab['name'] = implode(",",$request->capab);
        //         DB::table('pwa_user_capabilities')->insert($capab);
        //     }
            
        // admin roles
        
        //  $re = $request->roles_id;
        //  foreach($re as $rolesdata){
        //     $rolesd['admin_id'] = $adid;
        //     $rolesd['roles_id'] = $rolesdata;
        //     $al = DB::table('pwa_user_roles')->insert($rolesd);
        //  }
         
         
        if(!empty($upded))
        {
          return redirect()->route('adminuser')->with ('succes', 'User updated successfully');
        }
        else
        {
            return back()->with('error','something are wrong.');
        }
        
        
    }
    public function deleteuser($id)
    {
        $deletd = DB::table('pwa_admin')->where('admin_id', $id)->delete();
        if(!empty($deletd))
        {
           return redirect()->route('adminuser')->with ('succes', 'User deleted successfully');
        }
        
    }
    public function viewuser($id)
    {
        $user = DB::table('pwa_admin')->where('admin_id', $id)->first();
        if(!empty($user))
        {
            return view('admin.viewuser', compact('user'));
        }
        
    }
    public function modules()
    {
        $result = DB::table('pwa_admin_roles')->get();
         $response = $result;
        return response()->json($response); 
        
    }
}