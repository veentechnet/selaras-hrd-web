<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\izin;
use App\Models\user;
use App\Models\kategoriIzin;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class izin_controller extends Controller
{
    public function getAllIzin(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 3){
                $data = izin::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = izin::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }else{
            if($sanctumUser->role_aplikasi == 3){
                $data = izin::where('id_user',$sanctumUser->id)->where('status_izin',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = izin::where('status_izin',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->orderByRaw('created_at DESC')->get()->toArray();
            }
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab']);
            $detail_info_kategori = kategoriIzin::find($data[$i]['id_kategori_izin']);
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_kategori_izin'] =  $detail_info_kategori;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanIzin(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            $data = izin::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();        
        }else{           
            $data = izin::where('id_user',$sanctumUser->id)->where('status_izin',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->orderByRaw('created_at DESC')->get()->toArray();        
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab']);
            $detail_info_kategori = kategoriIzin::find($data[$i]['id_kategori_izin']);
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_kategori_izin'] =  $detail_info_kategori;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_izin(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tgl_mulai' => 'required',
                'lama_izin' => 'required',
                'alasan_izin' => 'required',
                'id_kategori_izin' => 'required',
                'penanggung_jawab' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $file = $request->file('url_lampiran');
        $tujuan_upload = $sanctumUser->id.'/izin';
        $file_name ='';
        if($file !=null){
            $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
            $file->move($tujuan_upload,$file_name);
        }
        $addJabatan = izin::create([
            'id_user' => $sanctumUser->id,
            'tgl_mulai' => $request->tgl_mulai,
            'lama_izin' => $request->lama_izin,
            'alasan_izin' => $request->alasan_izin,
            'status_izin' => '0',
            'penanggung_jawab' => $request->penanggung_jawab,
            'id_kategori_izin' => $request->id_kategori_izin,
            'url_lampiran' => $file_name,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $detail_penanggung_jawab = user::find($request->penanggung_jawab);
         $detail_info_kategori = kategoriIzin::find($addJabatan->id_kategori_izin);
         $addJabatan->info_penanggung_jawab = $detail_penanggung_jawab;
         $addJabatan->info_kategori_izin = $detail_info_kategori;
         $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
         $jumlah_data = count($data);
         for($p=0;$p<$jumlah_data;$p++){
            notifikasi::create([
                'id_user' => $sanctumUser->id,
                'kategori' => '2',
                'keterangan' => $sanctumUser->nama.' mengajukan izin dimulai tanggal '.$request->tgl_mulai.' selama '.$request->lama_izin.' hari',
                'created_at' => $now,
                'updated_at' => $now,
                'to_user' => $data[$p]['id'],
                'read' => '0',
             ]);
         }
        return response()
            ->json(['status'=>'success','data' => $addJabatan,]);
    }

    public function update_izin(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status_izin' => 'required',
            'id_izin' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        if($request->status == '3'){
            if($sanctumUser->role_aplikasi == null){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 'null'){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 3){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }
        }

        $obj_data = izin::find($request->id_izin);
        $obj_data->status_izin = $request->status_izin;
        if($request->status == '2'){
            $obj_data->acc_hrd = 0;
            $obj_data->acc_direksi = 0;
        }else{
            if($sanctumUser->role_aplikasi == 1){
                $obj_data->acc_hrd = 1;
            }else if($sanctumUser->role_aplikasi == 0 || $sanctumUser->role_aplikasi == 2){
                $obj_data->acc_direksi = 1;
            }
        }
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        $detail_penanggung_jawab = user::find($obj_data->penanggung_jawab);
        $info_user = user::find($obj_data->id_user);
        $obj_data->info_penanggung_jawab =  $detail_penanggung_jawab;
        $obj_data->info_user =  $info_user;
        $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
        $jumlah_data = count($data);
        if($request->status == '2'){
         for($p=0;$p<$jumlah_data;$p++){
            notifikasi::create([
                'id_user' => $info_user->id,
                'kategori' => '2',
                'keterangan' => $info_user->nama.' mengajukan izin dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$obj_data->lama_izin.' hari tidak disetujui oleh '.$sanctumUser->nama,
                'created_at' => $now,
                'updated_at' => $now,
                'to_user' => $data[$p]['id'],
                'read' => '0',
             ]);
         }
        }else if($request->status == '3'){
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $info_user->id,
                    'kategori' => '2',
                    'keterangan' => $info_user->nama.' mengajukan izin dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$obj_data->lama_izin.' hari disetujui oleh '.$sanctumUser->nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                 ]);
             }
        }else{
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $info_user->id,
                    'kategori' => '2',
                    'keterangan' => $info_user->nama.' mengajukan izin dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$obj_data->lama_izin.' dibatalkan',
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                 ]);
             }
        }
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }

}
