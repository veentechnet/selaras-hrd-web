<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\job;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class job_controller extends Controller
{
    public function getAllJob(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 2){
                $data = job::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = job::where('id_pembuat',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }else{
            if($sanctumUser->role_aplikasi == 2){
                $data = job::where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = job::where('id_pembuat',$sanctumUser->id)->where('status',$request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $detail_penanggung_jawab = user::find($data[$i]['id_penanggung_jawab']);
            $data[$i]['info_penanggung_jawab'] =  $detail_penanggung_jawab;
            $data[$i]['info_user'] =  $sanctumUser;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_job(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'posisi' => 'required',
                'jumlah' => 'required',
                'alasan' => 'required',
                'tgl_dibutuhkan' => 'required',
                'umur' => 'required',
                'pendidikan' => 'required',
                'hardskill' => 'required',
                'softskill' => 'required',
                'kemampuan_bahasa' => 'required',
                'uraian_pekerjaan' => 'required',
                'ruang_lingkup' => 'required',
                'id_penanggung_jawab' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $addJabatan = job::create([
            'id_pembuat' =>  $sanctumUser->id,
            'posisi' => $request->posisi,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'tgl_dibutuhkan' => $request->tgl_dibutuhkan,
            'umur' => $request->umur,
            'pendidikan' => $request->pendidikan,
            'pengalaman' => $request->pengalaman,
            'hardskill' => $request->hardskill,
            'softskill' => $request->softskill,
            'kemampuan_bahasa' => $request->kemampuan_bahasa,
            'uraian_pekerjaan' => $request->uraian_pekerjaan,
            'ruang_lingkup' => $request->ruang_lingkup,
            'status' => '0',
            'id_penanggung_jawab' => $request->id_penanggung_jawab,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
         $jumlah_data = count($data);
         for($p=0;$p<$jumlah_data;$p++){
            notifikasi::create([
                'id_user' => $sanctumUser->id,
                'kategori' => '4',
                'keterangan' => $sanctumUser->nama.' mengajukan penambahan tenaga kerja pada posisi '.$request->posisi.' sebanyak '.$request->jumlah.' orang',
                'created_at' => $now,
                'updated_at' => $now,
                'to_user' => $data[$p]['id'],
                'read' => '0',
             ]);
         }
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }

    public function update_job(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_job' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = job::find($request->id_job);
        $obj_data->status = $request->status;
        $obj_data->alasan_ditolak = $request->alasan_ditolak;
        $obj_data->save();
        $detail_penanggung_jawab = user::find($obj_data->penanggung_jawab);
        $obj_data->info_penanggung_jawab =  $detail_penanggung_jawab;
        $obj_data->info_user =  $sanctumUser;
        if($request->status == '2'){
            $data = user::where('id_divisi',$sanctumUser->id_divisi)->orderByRaw('created_at DESC')->get()->toArray();
            $jumlah_data = count($data);
            for($p=0;$p<$jumlah_data;$p++){
                notifikasi::create([
                    'id_user' => $sanctumUser->id,
                    'kategori' => '4',
                    'keterangan' => $sanctumUser->nama.' mengajukan penambahan tenaga kerja pada posisi '.$obj_data->posisi.' sebanyak '.$obj_data->jumlah.' tidak disetujui oleh '.$detail_penanggung_jawab->nama,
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
                    'kategori' => '4',
                    'keterangan' => $sanctumUser->nama.' mengajukan penambahan tenaga kerja pada posisi '.$obj_data->posisi.' sebanyak '.$obj_data->jumlah.' disetujui oleh '.$detail_penanggung_jawab->nama,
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
                    'kategori' => '4',
                    'keterangan' => $sanctumUser->nama.' mengajukan penambahan tenaga kerja pada posisi '.$obj_data->posisi.' sebanyak '.$obj_data->jumlah.' dibatalkan',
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
