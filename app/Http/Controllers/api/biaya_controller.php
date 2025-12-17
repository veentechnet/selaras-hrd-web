<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\biaya;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class biaya_controller extends Controller
{
    public function getAllBiaya(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->status == null){
            $data = biaya::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = biaya::where('status',$request->status)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){           
            $info_user = user::find($data[$i]['id_user']);                    
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanBiaya(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->status == null){
            $data = biaya::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();        
        }else{           
            $data = biaya::where('id_user',$sanctumUser->id)->where('status',$request->status)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();        
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function createBiaya(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'nominal' => 'required',
                'alasan' => 'required',                
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $file = $request->file('foto_lampiran');
        $tujuan_upload = $sanctumUser->id.'/biaya';
        $file_name ='';
        if($file !=null){
            $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
            $file->move($tujuan_upload,$file_name);
        }
        $addData = biaya::create([
            'id_user' => $sanctumUser->id,
            'nominal' => $request->nominal,
            'alasan' => $request->alasan,
            'status' => '0',
            'foto_lampiran' => $tujuan_upload.'/'.$file_name,
            'created_at' => $now,
            'updated_at' => $now,
         ]);        
        return response()
            ->json(['status'=>'success','data' => $addData,]);
    }

    public function updateBiaya(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = biaya::find($request->id);
        $obj_data->status = $request->status;    
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();    
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }

}
