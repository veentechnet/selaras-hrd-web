<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class notifikasi_controller extends Controller
{
    public function getAllNotif(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            // if($sanctumUser->role_aplikasi == 3){
            //     $data = notifikasi::where('to_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            // } else{
            //     $data = notifikasi::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            // }
            $data = notifikasi::where('to_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            // if($sanctumUser->role_aplikasi == 3){
            //     $data = notifikasi::where('to_user',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            // } else {
            //     $data = notifikasi::where('kategori',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            // }
            $data = notifikasi::where('to_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    } 

    public function readNotif(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $validator = Validator::make($request->all(),[
            'id' => 'required',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = notifikasi::find($request->id);
        
        $obj_data->read = '1';
        $obj_data->save();
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }
}
