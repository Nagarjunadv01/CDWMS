<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WastePickup;
use DataTables;
use Illuminate\Support\Facades\DB;

class WastePickupController extends Controller
{
    public function openPickupsFetchPage()
    {
        $datas = WastePickup::all();
        return view('admin.wastepickups', compact('datas'));
    }
    
    public function fetchAllPickUps()
    {
        
        
        if(request()->ajax()) {
            $data = WastePickup::all();

        return DataTables::of($data)
    
        ->addColumn('id', function($data){
                
            if(empty($data)){
                $id = $data->id;
            }else{
            $id = $data->id;
            }
            return $id;
        })

        ->addColumn('uid', function($data){
            $userID = '<p>'.$data->uid.'</p>';
            return $userID;
        })
        ->addColumn('cust_id', function($data){
            $customerName = '<p>'.$this->getCustomerName($data->cust_id).'</p>';
            return $customerName;
        })
        ->addColumn('waste', function($data){
            $waste = '<p>'.$data->waste.'</p>';
            return $waste;
        })
        ->addColumn('image_data', function($data){
                
            if(!empty($data->image_data))    
                $wastePickUpImg = '<img src="'.asset('uploads/pick/' . $data->image_data).'" class="rounded-circle" width="100" height="100" alt="No image">';
        
            else
                $wastePickUpImg = '<img alt="Image not found">';
            
            return $wastePickUpImg;
        })
        ->addColumn('zone', function($data){
            
            if($data->zone){
            $rol = DB::table('zone')->where('id', $data->zone)->first();
            $zone = '<p>'.$rol->title.'</p>';
            }
            else{
            $zone = "Not available";
            }
            return $zone;
        })
         ->addColumn('division', function($data){
            
            if($data->division){
            $rol = DB::table('division')->where('id', $data->division)->first();
            $division = '<p>'.$rol->name.'</p>';
            }
            else{
            $division = "Not available";
            }
            return $division;
        })
         ->addColumn('ward', function($data){
            
            if($data->ward){
            $rol = DB::table('ward')->where('id', $data->ward)->first();
            $ward = '<p>'.$rol->name.'</p>';
            }
            else{
            $ward = "Not available";
            }
            return $ward;
        })
        ->addColumn('descp', function($data){
            
            if(!empty($data->descp))  
            $descr = '<p>'.$data->descp.'</p>';
            
            else
            $descr = "Not available";
            
            return $descr;
        })
        ->addColumn('phone', function($data){
            
            if(!empty($data->phone))  
            $phoneNum = '<p>'.$data->phone.'</p>';
            
            else
            $phoneNum = "Not available";
            
            return $phoneNum;
        })
        
        
        ->addColumn('created_at', function($data){
            
            $pickUpTSArr = explode(" ", $data->created_at);
            $pickUpDate = $pickUpTSArr[0];
            
            $pickUpDateDDMMYYYY = '<p>'.date("d/m/Y", strtotime($pickUpDate)).'</p>';
            return $pickUpDateDDMMYYYY;
        })
        
        /*->addColumn('status', function($data){

            if($data->status != null){

                if($data->status == 1){
                    $status = '<span>Progress</span>';    
                }

                else if($data->status == 2){
                    $status = '<span>Picked Up</span>';    
                }
                    
                else{
                    $status = '<span>Dropped</span>';
                }
    
                return $status;
            } 
        })
        ->addColumn('action', function($data){

            $button = '<div class = "">';
            
            $button .= ' <a href="'.url('admin/wasteInfo/view/' . $data->id).'" class="btn btn-outline-success-2x"><i class="fa fa-dot-circle-o"></i></a>';
                    
            $button .= '</div>';
            return $button;
        })*/
           
        /*->rawColumns(['action', 'status', 'dropped_on', 'picked_on', 'waste_type', 'vehicle_num', "id"])*/
        
        ->rawColumns(["id", "uid", "cust_id",'image_data', 'waste', "zone", "division", "ward", "phone", 'descp', "created_at"])
        ->addIndexColumn()
        ->make(true);  
        }
         
        return view('admin.wastepickups');
    }
    
    
    function getCustomerName($custID)
    {
        $custData = DB::select("Select oname FROM customers where id=$custID");

        foreach($custData as $cu)
            $custName = $cu->oname;
    
        return $custName;
    }
}
?>