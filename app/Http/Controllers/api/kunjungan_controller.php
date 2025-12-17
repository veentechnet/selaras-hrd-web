<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\kunjungan;
use App\Models\user;
use App\Models\customer;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class kunjungan_controller extends Controller
{
    public function getAllKunjungan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->mode_report == null){
            $data = kunjungan::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = kunjungan::where('mode_report',$request->mode_report)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){           
            $info_user = user::find($data[$i]['id_user']); 
            $info_cust = customer::find($data[$i]['id_customer']);                    
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
            $data[$i]['nama_perusahaan'] =  $info_cust->nama_perusahaan;
            $data[$i]['telepon'] =  $info_cust->telepon;
            $data[$i]['alamat_kantor'] =  $info_cust->alamat_kantor;
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanKunjungan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;       
        if($request->mode_report == null){
            $data = kunjungan::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = kunjungan::where('id_user',$sanctumUser->id)->where('mode_report',$request->mode_report)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){           
            $info_user = user::find($data[$i]['id_user']); 
            $info_cust = customer::find($data[$i]['id_customer']);                    
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
            $data[$i]['nama_perusahaan'] =  $info_cust->nama_perusahaan;
            $data[$i]['telepon'] =  $info_cust->telepon;
            $data[$i]['alamat_kantor'] =  $info_cust->alamat_kantor;
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function createKunjungan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'id_customer' => 'required',
                'tanggal' => 'required',   
                'mode_report' => 'required',             
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $foto_lampiran = $request->file('foto_lampiran');        
        $foto_ttd = $request->file('foto_ttd');  
        $file_foto_lampiran = '';
        $file_foto_ttd = '';
        if($foto_lampiran !=null && $foto_lampiran != ''){
            $file_name = $sanctumUser->id.'-'.$foto_lampiran->getClientOriginalName();
            $tujuan_upload = $sanctumUser->id.'/kunjungan';
            $foto_lampiran->move($tujuan_upload,$file_name);
            $file_foto_lampiran = $tujuan_upload.'/'.$file_name;
        }
        if($foto_ttd !=null && $foto_ttd != ''){
            $file_name = $sanctumUser->id.'-'.$foto_ttd->getClientOriginalName();
            $tujuan_upload = $sanctumUser->id.'/kunjungan';
            $foto_ttd->move($tujuan_upload,$file_name);
            $file_foto_ttd = $tujuan_upload.'/'.$file_name;
        }
        $addData = kunjungan::create([
            'id_user' => $sanctumUser->id,
            'id_customer' => $request->id_customer,
            'tanggal' => $request->tanggal,
            'mode_report' => $request->mode_report,
            'keterangan' => $request->keterangan,
            'prioritas' => $request->prioritas,
            'foto_lampiran' => $file_foto_lampiran,
            'foto_ttd' => $file_foto_ttd,
            'created_at' => $now,
            'updated_at' => $now,
         ]);        
        return response()
            ->json(['status'=>'success','data' => $addData,]);
    }

}
