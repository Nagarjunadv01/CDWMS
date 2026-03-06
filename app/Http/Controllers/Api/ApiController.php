<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Http\Requests;

use App\Models\Customer;

use Carbon\Carbon;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage;

use Response;

use Validator,Redirect;

use App;

use Session;

use Auth;

use Crypt;


class ApiController extends Controller
{
    
    public function listdumps()
    {
        $datas = DB::table('dump')
        ->select('zone.id as zoneid', 'zone.title as zone','zone.lat as lattitude','zone.log as longitude', DB::raw('COUNT(dump.id) as count'))
        ->join('zone', 'dump.zone', '=', 'zone.id','right')
        ->groupBy('zone.id', 'zone.title','zone.lat','zone.log')
        ->get();
        
       
        
        if($datas){
         
      $gridata['CODE'] = 1;
      $gridata['CODEMESSAGE'] = 'Datas Found';
      $gridata['result'] = $datas;
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }
    else
    {
      $gridata['CODE']   =   0;
      $gridata['CODEMESSAGE']    =   'Datas not found';
      $gridata['result'] = array();
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }  
    }
    public function listpicks()
    {
        
        $datas = DB::table('pick')
        ->select('zone.id as zoneid', 'zone.title as zone','zone.lat as lattitude','zone.log as longitude', DB::raw('COUNT(pick.id) as count'))
        ->join('zone', 'pick.zone', '=', 'zone.id','right')
        ->groupBy('zone.id', 'zone.title')
        ->get();
       
     if($datas){
         
      $gridata['CODE'] = 1;
      $gridata['CODEMESSAGE'] = 'Datas Found';
      $gridata['result'] = $datas;
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }
    else
    {
      $gridata['CODE']   =   0;
      $gridata['CODEMESSAGE']    =   'Datas not found';
      $gridata['result'] = array();
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }  
  }
   public function listlocations()
    {
        $datas = DB::table('pick')
        ->select(DB::raw("CASE  WHEN pick.status = '1' THEN 'picked'
            ELSE 'not picked'
        END as pick"),
        DB::raw("CASE  WHEN dump.status = '1' THEN 'disposed'
            ELSE 'not dumped'
        END as dump"), 'zone.latitude', 'zone.longitude', 'zone.title as zone', 'division.name as division', 'ward.name as ward')
        ->join('dump', 'pick.id', '=', 'dump.pid' ,'left')
         ->join('zone', 'pick.zone', '=', 'zone.id' ,'left')
        ->join('division', 'pick.id', '=', 'division.id' ,'left')
        ->join('ward', 'pick.id', '=', 'ward.id' ,'left')
       
        ->get();
         
     
     if($datas){
         
      $gridata['CODE'] = 1;
      $gridata['CODEMESSAGE'] = 'Datas Found';
      $gridata['result'] = $datas;
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }
    else
    {
      $gridata['CODE']   =   0;
      $gridata['CODEMESSAGE']    =   'Datas not found';
      $gridata['result'] = array();
      return Response::json($gridata, JSON_NUMERIC_CHECK | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)->header('Content-Type', 'application/json');
    }  
  }


}
