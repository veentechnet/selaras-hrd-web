<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\penilaian;
use App\Models\user;
use App\Models\detail_user;
use App\Models\jabatan;
use DateTime;
use Validator;
use Carbon\Carbon;

class penilaian_controller extends Controller
{
    public function getPenilaianKaryawan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();           
        $data = penilaian::orderByRaw('created_at DESC')->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $user = user::find($data[$i]['id_user']);  
            $detail_user = detail_user::where('id_user',$data[$i]['id_user'])->get()->toArray();                       
            $jabatan = jabatan::find($user->id_jabatan);
            $data[$i]['nama'] =  $user->nama;
            $data[$i]['jabatan'] = $jabatan->nama; 
            if($detail_user != null) {
                $data[$i]['nik'] = $detail_user[0]['nik'];                
                $data[$i]['tgl_aktif'] = $detail_user[0]['tgl_aktif'];   
            } else {
                $data[$i]['nik'] = null;  
                $data[$i]['tgl_aktif'] = null;                      
            }
            $pengirim = user::find($data[$i]['id_pengirim']); 
            $penerima = jabatan::find($data[$i]['penanggung_jawab']);
            $data[$i]['pengirim'] = $pengirim->nama;
            $data[$i]['nama_penanggung_jawab'] = $penerima->nama;                                            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function update_penilaian_karyawan(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_penilaian' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = penilaian::find($request->id_penilaian);
        $obj_data->status = $request->status;
        $obj_data->save();
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }
}