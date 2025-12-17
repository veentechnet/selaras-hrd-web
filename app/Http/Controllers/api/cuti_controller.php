<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cuti;
use App\Models\user;
use App\Models\kategoriCuti;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class cuti_controller extends Controller
{
    public function getAllCuti(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 3){
                $data = cuti::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = cuti::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }else{
            $data = cuti::where('id_user',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $info_user = user::find($data[$i]['id_user']);
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab_id']);
            $detail_pengganti = user::find($data[$i]['id_user_pengganti']);
            $detail_info_kategori = kategoriCuti::find($data[$i]['id_kategori_cuti']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_kategori_cuti'] =  $detail_info_kategori;
            $data[$i]['info_user_pengganti'] =  $detail_pengganti;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanCuti(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            $data = cuti::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = cuti::where('id_user',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $info_user = user::find($data[$i]['id_user']);
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab_id']);
            $detail_pengganti = user::find($data[$i]['id_user_pengganti']);
            $detail_info_kategori = kategoriCuti::find($data[$i]['id_kategori_cuti']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_kategori_cuti'] =  $detail_info_kategori;
            $data[$i]['info_user_pengganti'] =  $detail_pengganti;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_cuti(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tgl_mulai' => 'required',
                'lama_cuti' => 'required',
                'alasan_cuti' => 'required',
                'id_kategori_cuti' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $file = $request->file('url_lampiran');
        $tujuan_upload = $sanctumUser->id.'/cuti';
        $file_name ='';
        if($file !=null){
            $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
            $file->move($tujuan_upload,$file_name);
        }
        $addJabatan = cuti::create([
            'id_user' => $sanctumUser->id,
            'tanggal_mulai' => $request->tgl_mulai,
            'lama_cuti' => $request->lama_cuti,
            'catatan' => $request->alasan_cuti,
            'status' => '0',
            'penanggung_jawab_id' => $request->penanggung_jawab,
            'id_user_pengganti' => $request->user_pengganti,
            'id_kategori_cuti' => $request->id_kategori_cuti,
            'url_lampiran' => $file_name,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $detail_penanggung_jawab = user::find($request->penanggung_jawab);
         $detail_pengganti = user::find($request->user_pengganti);
         $detail_info_kategori = kategoriCuti::find($addJabatan->id_kategori_cuti);
         $addJabatan->info_penanggung_jawab = $detail_penanggung_jawab;
         $addJabatan->info_kategori_cuti = $detail_info_kategori;
         $addJabatan->info_user_pengganti = $detail_pengganti;
         $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
         $jumlah_data = count($data);
         for($p=0;$p<$jumlah_data;$p++){
            notifikasi::create([
                'id_user' => $sanctumUser->id,
                'kategori' => '1',
                'keterangan' => $sanctumUser->nama.' mengajukan cuti dimulai tanggal '.$request->tgl_mulai.' selama '.$request->lama_cuti.' hari',
                'created_at' => $now,
                'updated_at' => $now,
                'to_user' => $data[$p]['id'],
                'read' => '0',
             ]);
         }
        return response()
            ->json(['status'=>'success','data' => $addJabatan,]);
    }

    public function update_cuti(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_cuti' => 'required'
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

        $obj_data = cuti::find($request->id_cuti);
        if($request->status == '3'){
            $data_cuti = cuti::where('id_user',$obj_data->id_user)->where('id_kategori_cuti',$obj_data->id_kategori_cuti)->where('status','3')->orderByRaw('created_at DESC')->get()->toArray();
            $tmp_terpakai = count($data_cuti);
            $jumlah_terpakai = 0;
            for($j=0;$j<$tmp_terpakai;$j++){
                $jumlah_terpakai+=$data_cuti[$j]['lama_cuti'];
            }
            $jumlah_terpakai += $obj_data->lama_cuti;
            $detail_info_kategori = kategoriCuti::find($obj_data->id_kategori_cuti);
            if($jumlah_terpakai > $detail_info_kategori->jatah_cuti){
                return response()->json(['status'=>'failed','message'=>'Jatah cuti tidak mencukupi']);
            }
        }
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
        $obj_data->status = $request->status;
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        $detail_penanggung_jawab = user::find($obj_data->penanggung_jawab_id);
        $info_user = user::find($obj_data->id_user);
        $obj_data->info_penanggung_jawab =  $detail_penanggung_jawab;
        $obj_data->info_user =  $info_user;
        $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
        $jumlah_data = count($data);
        if($request->status == '2'){
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '1',
                    'keterangan' => $info_user->nama.' mengajukan cuti dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$obj_data->lama_cuti.' hari tidak disetujui oleh '.$sanctumUser->nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                 ]);
             }
        }else if($request->status == '3'){
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '1',
                    'keterangan' => $info_user->nama.' mengajukan cuti dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$obj_data->lama_cuti.' hari disetujui oleh '.$sanctumUser->nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                 ]);
             }
        }else{
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '1',
                    'keterangan' => $info_user->nama.' mengajukan cuti dimulai tanggal '.$obj_data->tgl_mulai.' selama '.$sanctumUser->lama_cuti.' dibatalkan',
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
