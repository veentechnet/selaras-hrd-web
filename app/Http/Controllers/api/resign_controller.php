<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\resign;
use App\Models\user;
use App\Models\detail_user;
use App\Models\jabatan;
use App\Models\divisi;
use DateTime;
use Validator;
use Carbon\Carbon;

class resign_controller extends Controller
{
    public function getAllResign()
    {
        $sanctumUser = auth('sanctum')->user();
        $data = resign::orderByRaw('created_at DESC')->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_pengganti = user::find($data[$i]['id_pengganti']);
            $divisi_pengganti = '{}';
            if($detail_pengganti!=null){
                try{
                    $divisi_pengganti = divisi::find($detail_pengganti->id_divisi);
                }catch(e){
                    $divisi_pengganti = '{}';
                }
            }else{
                $divisi_pengganti = '{}';
            }
            $jabatan_pengganti = '{}';
            if($detail_pengganti!=null){
                try{
                    $jabatan_pengganti = jabatan::find($detail_pengganti->id_jabatan);
                }catch(e){
                    $jabatan_pengganti = '{}';
                }
            }else{
                $jabatan_pengganti = '{}';
            }
            $info_user = user::find($data[$i]['id_user']);
            $detail_user = detail_user::where('id_user',$info_user->id)->get()->toArray();
            $divisi = divisi::find($info_user->id_divisi);
            $jabatan = jabatan::find($info_user->id_jabatan);
            if(count($detail_user)> 0){
                $info_user->tgl_aktif = $detail_user[0]['tgl_aktif'];
            }
            $info_user->jabatan = $jabatan->nama;
            $info_user->divisi = $divisi->nama;
            if($detail_pengganti!=null){
                $detail_pengganti->jabatan = $jabatan_pengganti->nama;
                $detail_pengganti->divisi = $divisi_pengganti->nama;
            }
            $data[$i]['info_pengganti'] =  $detail_pengganti;
            $data[$i]['info_user'] =  $info_user;    
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_resign(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tgl_resign' => 'required',
                'alasan_resign' => 'required'
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $file = $request->file('url_lampiran');
        $tujuan_upload = $sanctumUser->id.'/resign';
        $file_name ='';
        if($file !=null){
            $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
            $file->move($tujuan_upload,$file_name);
        }        
        $result = resign::create([
            'id_user' => $sanctumUser->id,
            'tgl' => $request->tgl_resign,
            'alasan' => $request->alasan_resign,
            'fasilitas_dikembalikan' => $request->fasilitas_dikembalikan,
            'status' => '0',
            'id_pengganti' => $request->id_pengganti,
            'url_surat_pengunduran' => $file_name,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $detail_pengganti;
         if($request->id_pengganti != null){
            $detail_pengganti = user::find($request->id_pengganti);
         }
         $result->info_pengganti = $detail_pengganti;
        return response()
            ->json(['status'=>'success','data' => $result,]);
    }

    public function update_resign(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_resign' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = resign::find($request->id_resign);
        $obj_data->status = $request->status;
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        $divisi_pengganti = '{}';
        if($obj_data->id_pengganti!=null){
            try{
                $detail_pengganti = user::find($obj_data->id_pengganti);
            }catch(e){
                $detail_pengganti = '{}';
            }
        }else{
            $detail_pengganti = '{}';
        }
        $obj_data->info_pengganti =  $detail_pengganti;
        $obj_data->info_user =  user::find($obj_data->id_user);
        if($request->status == 3){
            $user_resign = user::find($sanctumUser->id);
            $user_resign->status_persetujuan = 2;
            $user_resign->save();
        }
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }

}
