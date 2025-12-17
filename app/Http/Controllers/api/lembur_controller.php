<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\lembur;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class lembur_controller extends Controller
{
    public function getAllLembur(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 3){
                $data = lembur::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else{
                $data = lembur::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }else{
            if($sanctumUser->role_aplikasi == 3){
                $data = lembur::where('id_user',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = lembur::where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab']);
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanLembur(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            $data = lembur::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{           
            $data = lembur::where('id_user',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();            
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_penanggung_jawab = user::find($data[$i]['penanggung_jawab']);
            $info_user = user::find($data[$i]['id_user']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_user'] =  $info_user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_lembur(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tgl' => 'required',
                'jam_mulai' => 'required',
                'jam_akhir' => 'required',
                'catatan' => 'required',
                'deskripsi' => 'required',
                'penanggung_jawab' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $addJabatan = lembur::create([
            'id_user' =>  $sanctumUser->id,
            'tgl' => $request->tgl,
            'deskripsi' => $request->deskripsi,
            'jam_mulai' => $request->jam_mulai,
            'jam_akhir' => $request->jam_akhir,
            'status' => '0',
            'penanggung_jawab' => $request->penanggung_jawab,
            'catatan' => $request->catatan,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
         $jumlah_data = count($data);
         for($p=0;$p<$jumlah_data;$p++){
             notifikasi::create([
                'id_user' => $sanctumUser->id,
                'kategori' => '3',
                'keterangan' => $sanctumUser->nama.' mengajukan lembur dimulai jam '.$request->jam_mulai.' sampai '.$request->jam_akhir,
                'created_at' => $now,
                'updated_at' => $now,
                 'to_user' => $data[$p]['id'],
                 'read' => '0',
             ]);
         }
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }

    public function update_lembur(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_lembur' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = lembur::find($request->id_lembur);
        $obj_data->status = $request->status;
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        $detail_penanggung_jawab = user::find($obj_data->penanggung_jawab);
        $info_user = user::find($obj_data->id_user);
        $obj_data->info_penanggung_jawab =  $detail_penanggung_jawab;
        $obj_data->info_user =  $info_user;
        if($request->status == '2'){
            $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
            $jumlah_data = count($data);
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '3',
                    'keterangan' => $sanctumUser->nama.' mengajukan lembur dimulai jam '.$obj_data->jam_mulai.' sampai '.$obj_data->jam_akhir.' tidak disetujui oleh '.$detail_penanggung_jawab->nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                ]);
            }
        }else if($request->status == '3'){
            $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
            $jumlah_data = count($data);
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '3',
                    'keterangan' => $sanctumUser->nama.' mengajukan lembur dimulai jam '.$obj_data->jam_mulai.' sampai '.$obj_data->jam_akhir.' disetujui oleh '.$detail_penanggung_jawab->nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'to_user' => $data[$p]['id'],
                    'read' => '0',
                ]);
            }
        }else{
            $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
            $jumlah_data = count($data);
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '3',
                    'keterangan' => $sanctumUser->nama.' mengajukan lembur dimulai jam '.$obj_data->jam_mulai.' sampai '.$obj_data->jam_akhir.' dibatalkan',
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
