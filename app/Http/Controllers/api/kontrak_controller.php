<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\kontrak;
use App\Models\jenis_kontrak;
use App\Models\user;
use App\Models\detail_user;
use App\Models\divisi;
use App\Models\jabatan;
use App\Models\area;
use DateTime;
use Validator;
use Carbon\Carbon;

class kontrak_controller extends Controller
{
    public function getAllKontrak(Request $request)
    {
        $data = kontrak::orderByRaw('created_at DESC')->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $user = user::find($data[$i]['id_user']);  
            $detail_user = detail_user::where('id_user',$data[$i]['id_user'])->get()->toArray();
            $detail_pengirim = user::find($data[$i]['id_pengirim']); 
            $detail_penerima = user::find($data[$i]['id_penerima']);            
            $divisi = divisi::find($user->id_divisi);
            $jabatan = jabatan::find($user->id_jabatan);
            $jenis_kontrak = jenis_kontrak::find($data[$i]['id_kontrak']);
            if($detail_user != null) {
                $area_kerja = area::find($detail_user[0]['id_area']);
                $data[$i]['area_kerja'] = $area_kerja->nama;
                $data[$i]['tgl_aktif'] = $detail_user[0]['tgl_aktif'];
            } else {
                $data[$i]['area_kerja'] = null;
                $data[$i]['tgl_aktif'] = null;
            }
            $data[$i]['nama_user'] =  $user->nama;
            $data[$i]['jenis_kontrak'] = $jenis_kontrak->nama;
            $data[$i]['jabatan'] = $jabatan->nama;
            $data[$i]['divisi'] = $divisi->nama;            
            $data[$i]['pengirim'] =  $detail_pengirim->nama;
            $data[$i]['penerima'] =  $detail_penerima->nama;
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function update_kontrak(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_kontrak' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = kontrak::find($request->id_kontrak);
        $obj_data->status = $request->status;
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        if($request->status == 3){
            $detail_user = detail_user::where('id_user',$obj_data->id_user)->first();
            if($detail_user != null) {
                $detail_user->id_kontrak = $obj_data->id_kontrak;
                $detail_user->lama_kontrak = $obj_data->lama_kontrak;
                $detail_user->gaji_pokok = $obj_data->gaji_pokok;
                $detail_user->lain_lain = $obj_data->lain_lain;
                $detail_user->save();
            }
        }
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }
}