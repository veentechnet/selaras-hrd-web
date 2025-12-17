<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\pinjaman;
use App\Models\bayar_pinjaman;
use App\Models\user;
use App\Models\divisi;
use App\Models\penundaan;
use DateTime;
use Validator;
use Carbon\Carbon;

class pinjaman_controller extends Controller
{

    public function list_penundaan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $obj_data = penundaan::latest()->get()->toArray();
        $jumlah = count($obj_data);
        for($i=0;$i<$jumlah;$i++){
            $obj_data[$i]['detail_penundaan'] = bayar_pinjaman::where('id',$obj_data[$i]['id_pembayaran_pinjaman'])->orderByRaw('jatuh_tempo asc')->get()->toArray();
            $info_user = user::find($obj_data[$i]['id_user']);
            $obj_data[$i]['info_user'] = $info_user;
        }
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }

    public function list_penundaan_perStaff(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $obj_data = penundaan::where('id_user',  $sanctumUser->id)->get()->toArray();
        $jumlah = count($obj_data);
        for($i=0;$i<$jumlah;$i++){
            $obj_data[$i]['detail_penundaan'] = bayar_pinjaman::where('id',$obj_data[$i]['id_pembayaran_pinjaman'])->orderByRaw('jatuh_tempo asc')->get()->toArray();
            $info_user = user::find($obj_data[$i]['id_user']);
            $obj_data[$i]['info_user'] = $info_user;
        }
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }

    public function create_penundaan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tgl_penundaan' => 'required',
                'id_pembayaran_pinjaman' => 'required',
                'alasan_penundaan' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $date = date('Y-m-d H:i:s');
        $newDate = Carbon::createFromFormat('Y-m-d H:i:s', $date)
                    ->format('YmdHis');
        $addJabatan = penundaan::create([
            'tgl_penundaan' => $request->tgl_penundaan,
            'id_pembayaran_pinjaman' => $request->id_pembayaran_pinjaman,
            'alasan_penundaan' => $request->alasan_penundaan,
            'id_user' => $sanctumUser->id,
            'status'=>0,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }

    public function update_penundaan(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_penundaan' => 'required',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        if($request->status == '2' || $request->status == '3'){
            if($sanctumUser->role_aplikasi == null){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 'null'){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 3){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }
        }

        $obj_data = penundaan::find($request->id_penundaan);
        if($request->status == 1||$request->status =='1'){
            if($sanctumUser->role_aplikasi == 1){
                $obj_data->acc_manager = 1;
            }else if($sanctumUser->role_aplikasi == 0 || $sanctumUser->role_aplikasi == 2){
                $obj_data->acc_direksi = 1;
            }
        }else{
            if($request->alasan_ditolak==null){
                return response()
            ->json(['status'=>'failed','message' => 'Masukkan penjelasan mengapa ditolak']);
            }else{
                $obj_data->acc_manager = 0;
                $obj_data->acc_direksi = 0;
                $obj_data->alasan_ditolak = $request->alasan_ditolak;
            }
        }
        $obj_data->status = $request->status;
        $obj_data->save();
        if($obj_data->status == 1 && $obj_data->acc_manager == 1&& $obj_data->acc_direksi == 1){
            $data = bayar_pinjaman::find($obj_data->id_pembayaran_pinjaman);
            $data->jatuh_tempo = $obj_data->tgl_penundaan;
            $data->save();
        }
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }

    public function create_pinjaman(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tanggal' => 'required',
                'jumlah_pinjaman' => 'required',
                'lama_cicilan' => 'required',
                'untuk_pembayaran' => 'required',
                'pengawas1' => 'required',
                'pengawas2' => 'required',
                'pengawas3' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $date = date('Y-m-d H:i:s');
        $newDate = Carbon::createFromFormat('Y-m-d H:i:s', $date)
                    ->format('YmdHis');
        $addJabatan = pinjaman::create([
            'id_user' =>  $sanctumUser->id,
            'tanggal' => $request->tanggal,
            'jumlah_pinjaman' => $request->jumlah_pinjaman,
            'no_pinjaman' => $request->no_pinjaman,
            'lama_cicilan' => $request->lama_cicilan,
            'status' => '0',
            'no_pinjaman' => $sanctumUser->id.'-'.$newDate,
            'untuk_pembayaran' => $request->untuk_pembayaran,
            'pengawas_1' => $request->pengawas1,
            'pengawas_2' => $request->pengawas2,
            'pengawas_3' => $request->pengawas3,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $addJabatan->detail_pengawas1 = divisi::find($request->pengawas1);
         $addJabatan->detail_pengawas2 = divisi::find($request->pengawas2);
         $addJabatan->detail_pengawas3 = divisi::find($request->pengawas3);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }

    public function update_pinjaman(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_pinjaman' => 'required',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        if($request->status == '2' || $request->status == '3'){
            if($sanctumUser->role_aplikasi == null){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 'null'){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }else if($sanctumUser->role_aplikasi == 3){
                return response()->json(['status'=>'failed','Message'=>'Anda tidak memiliki wewenang untuk menolak/menetujui']);
            }
        }

        $obj_data = pinjaman::find($request->id_pinjaman);
        if($request->status == 1||$request->status =='1'){
            if($sanctumUser->role_aplikasi == 1){
                $obj_data->acc_hrd = 1;
            }else if($sanctumUser->role_aplikasi == 0 || $sanctumUser->role_aplikasi == 2){
                $obj_data->acc_direksi = 1;
            }
            for($i=0;$i<$obj_data->lama_cicilan;$i++){
                $now = new DateTime();
                $day = '20';
                $month = Carbon::now()->addMonth($i+1)->format('Y-m');
                bayar_pinjaman::create([
                    'id_pinjaman' =>  $obj_data->id,
                    'nominal_cicilan' => $obj_data->jumlah_pinjaman/$obj_data->lama_cicilan,
                    'jatuh_tempo' => $month.'-'.$day,
                    'status' => '0',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }else{
            if($request->alasan_ditolak==null){
                return response()
            ->json(['status'=>'failed','message' => 'Masukkan penjelasan mengapa ditolak']);
            }else{
                $obj_data->acc_hrd = 0;
                $obj_data->acc_direksi = 0;
                $obj_data->alasan_ditolak = $request->alasan_ditolak;
            }
        }
        $obj_data->status = $request->status;
        $obj_data->penanggung_jawab_id = $sanctumUser->id;
        $obj_data->save();
        $data = bayar_pinjaman::where('id_pinjaman',$obj_data->id)->orderByRaw('jatuh_tempo asc')->get()->toArray();
        return response()
            ->json(['status'=>'success','data' => $obj_data,'list_pembayaran'=>$data]);
    }

    public function list_pinjaman(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $obj_data = pinjaman::latest()->get()->toArray();
        $jumlah = count($obj_data);
        for($i=0;$i<$jumlah;$i++){
            $obj_data[$i]['list_pembayaran'] = bayar_pinjaman::where('id_pinjaman',$obj_data[$i]['id'])->orderByRaw('jatuh_tempo asc')->get()->toArray();
            $info_user = user::find($obj_data[$i]['id_user']);
            $obj_data[$i]['info_user'] = $info_user;
        }
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }

    public function list_pinjaman_perStaff(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $obj_data = pinjaman::where('id_user',  $sanctumUser->id)->get()->toArray();
        $jumlah = count($obj_data);
        for($i=0;$i<$jumlah;$i++){
            $obj_data[$i]['list_pembayaran'] = bayar_pinjaman::where('id_pinjaman',$obj_data[$i]['id'])->orderByRaw('jatuh_tempo asc')->get()->toArray();
            $info_user = user::find($obj_data[$i]['id_user']);
            $obj_data[$i]['info_user'] = $info_user;
        }
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }

    public function bayar_pinjaman(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $validator = Validator::make($request->all(),[
            'id_cicilan' => 'required',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = bayar_pinjaman::find($request->id_cicilan);
        $obj_data->status = '1';
        $obj_data->save();
        return response()
            ->json(['status'=>'success','data' => $obj_data]);
    }
}
