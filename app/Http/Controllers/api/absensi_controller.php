<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\absensi;
use App\Models\jadwal;
use App\Models\shift;
use App\Models\detail_user;
use Validator;
use DateTime;
use Carbon\Carbon;

class absensi_controller extends Controller
{

    public function getAllAbsensi()
    {
        $sanctumUser = auth('sanctum')->user();
        $data = absensi::where('id_user',$sanctumUser->id)->orderByRaw('clock_in DESC')->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            if($data[$i]['url_image_in']!=null){
                $data[$i]['url_image_in'] = $data[$i]['id_user'].'/'.'absensi_login/'.$data[$i]['url_image_in'];
            }
            if($data[$i]['url_image_out']!=null){
                $data[$i]['url_image_out'] = $data[$i]['id_user'].'/'.'absensi_logout/'.$data[$i]['url_image_out'];
            }
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getRingkasanKehadiran(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $data = absensi::where('clock_in','LIKE','%'.$request->tanggal_filter.'%')->where('id_user',$sanctumUser->id)->orderByRaw('clock_in DESC')->get()->toArray();
        $jumlah = count($data);
        $sangat_baik =0;
        $baik =0;
        $cukup =0;
        $kurang =0;
        for($i=0;$i<$jumlah;$i++){
            if($data[$i]['kategori']=='Sangat Baik'){
                $sangat_baik += 1;
            }else if($data[$i]['kategori']=='Baik'){
                $baik += 1;
            }else if($data[$i]['kategori']=='Cukup'){
                $cukup +=1;
            }else{
                $kurang+=1;
            }
        }
        if($jumlah>0){
            $data_akhir = (['sangat_baik'=>($sangat_baik/$jumlah)*100,'baik'=>($baik/$jumlah)*100,'cukup'=>($cukup/$jumlah)*100,'kurang'=>($kurang/$jumlah)*100]);

            return response()->json(['status'=>'success','data'=>$data_akhir]);
        }else{
            $data_akhir = (['sangat_baik'=>0,'baik'=>0,'cukup'=>0,'kurang'=>0]);

            return response()->json(['status'=>'success','data'=>$data_akhir]);
        }
    }

    public function getAllAbsensiByDate(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 3){
                $data = absensi::where('id_user',$sanctumUser->id)->whereBetween('clock_in',[$start_date,$end_date])->orderByRaw('clock_in DESC')->get()->toArray();
            } else {
                $data = absensi::whereBetween('clock_in',[$start_date,$end_date])->orderByRaw('clock_in DESC')->get()->toArray();
            }
            $jumlah = count($data);
            for($i=0;$i<$jumlah;$i++){
                if($data[$i]['url_image_in']!=null){
                    $data[$i]['url_image_in'] = $data[$i]['id_user'].'/'.'absensi_login/'.$data[$i]['url_image_in'];
                }
                if($data[$i]['url_image_out']!=null){
                    $data[$i]['url_image_out'] = $data[$i]['id_user'].'/'.'absensi_logout/'.$data[$i]['url_image_out'];
                }
            }
            return response()->json(['status'=>'success','data'=>$data]);
        }else{
            if($sanctumUser->role_aplikasi == 3){
                $data = absensi::where('id_user',$sanctumUser->id)->where('kategori',$request->kategori)->whereBetween('clock_in',[$start_date,$end_date])->orderByRaw('clock_in DESC')->get()->toArray();
            } else {
                $data = absensi::where('kategori',$request->kategori)->whereBetween('clock_in',[$start_date,$end_date])->orderByRaw('clock_in DESC')->get()->toArray();
            }
            $jumlah = count($data);
            for($i=0;$i<$jumlah;$i++){
                if($data[$i]['url_image_in']!=null){
                    $data[$i]['url_image_in'] = $data[$i]['id_user'].'/'.'absensi_login/'.$data[$i]['url_image_in'];
                }
                if($data[$i]['url_image_out']!=null){
                    $data[$i]['url_image_out'] = $data[$i]['id_user'].'/'.'absensi_logout/'.$data[$i]['url_image_out'];
                }
            }
            return response()->json(['status'=>'success','data'=>$data]);
        }
    }

    public function cekAbsensiAktif()
    {
        $sanctumUser = auth('sanctum')->user();
        $data = absensi::where('id_user',$sanctumUser->id)->where('clock_out',null)->orderByRaw('clock_in DESC')->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            if($data[$i]['url_image_in']!=null){
                $data[$i]['url_image_in'] = $data[$i]['id_user'].'/'.'absensi_login/'.$data[$i]['url_image_in'];
            }
            if($data[$i]['url_image_out']!=null){
                $data[$i]['url_image_out'] = $data[$i]['id_user'].'/'.'absensi_logout/'.$data[$i]['url_image_out'];
            }
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function clockIn(Request $request)
    {
        try{
            $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'url_image_in' => 'required',
                'clock_in' => 'required',
            ]);

            if($validator->fails()){
                return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
            }

            $tgl = explode(' ',$request->clock_in);

            $sudah_login = absensi::where('clock_in','LIKE','%'.$tgl[0].'%')->where('id_user',$sanctumUser->id)->orderByRaw('clock_in DESC')->get()->toArray();
            if($sudah_login!=null){
                return response()->json(['status'=>'failed','message'=>'Absensi hari ini sudah dilakukan']);
            }else{
                $file = $request->file('url_image_in');
                $date_sekarang = Carbon::now();
                $day = date('D', strtotime($date_sekarang));
                $dayList = array(
                    'Sun' => 'minggu_clock_in',
                    'Mon' => 'senin_clock_in',
                    'Tue' => 'selasa_clock_in',
                    'Wed' => 'rabu_clock_in',
                    'Thu' => 'kamis_clock_in',
                    'Fri' => 'jumat_clock_in',
                    'Sat' => 'sabtu_clock_in'
                );
                $tujuan_upload = $sanctumUser->id.'/absensi_login';
                $detail = detail_user::where('id_user',$sanctumUser->id)->get()->toArray();
                $jenis_jadwal =jadwal::where('id',$detail[0]['id_jadwal'])->get()->toArray();
                $jenis_shift = shift::where('id',$jenis_jadwal[0]['id_shift'])->get()->toArray();
                $jam_masuk = (int)str_replace(":","",substr($tgl[1],0,5));
                $jam_masuk_jadwal = (int)str_replace(":","",substr($jenis_jadwal[0][$dayList[$day]],0,5));
                $kategori = '';
                if($jam_masuk_jadwal-$jam_masuk > 0){
                    $kategori = 'Sangat baik';
                }else if($jam_masuk_jadwal-$jam_masuk == 0){
                    $kategori = 'Baik';
                }else if($jam_masuk_jadwal-$jam_masuk >= -10){
                    $kategori = 'Cukup';
                }else{
                    $kategori = 'Kurang';
                }
                $addLogin = absensi::create([
                    'id_user' => $sanctumUser->id,
                    'clock_in' =>$request->clock_in,
                    'long_in' =>$request->long_in,
                    'lat_in' =>$request->lat_in,
                    'lokasi_alamat_in' =>$request->lokasi_alamat_in,
                    'kategori' => $kategori,
                    'sumber_absensi' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                if($file !=null){
                    $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
                    $file->move($tujuan_upload,$file_name);
                    $addLogin->url_image_in = $file_name;
                    $addLogin->save();
                }
                if($addLogin->url_image_in!=null){
                    $addLogin->url_image_in = $addLogin->id_user.'/'.'absensi_login/'.$addLogin->url_image_in;
                }
                if($addLogin->url_image_out!=null){
                    $addLogin->url_image_out = $addLogin->id_user.'/'.'absensi_logout/'.$addLogin->url_image_out;
                }
                return response()
                    ->json(['status'=>'success','data' => $addLogin, ]);
            }
        }catch(e){
            return response()->json(['status'=>'failed']);
        }
    }

    public function clockOut(Request $request)
    {
        try{
            $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[            
                'id' => 'required',                
                'url_image_out' => 'required',
                'clock_out' => 'required',            
            ]);

            if($validator->fails()){
                return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
            }

            $dataClock = absensi::find($request->id);
        
            if($dataClock==null){
                return response()->json(['status'=>'failed','message'=>'Data absensi tidak ditemukan']);
            }else{
                $file = $request->file('url_image_out');
                $tujuan_upload = $sanctumUser->id.'/absensi_logout';
                $dataClock->clock_out = $request->clock_out;
                $dataClock->long_out = $request->long_out;
                $dataClock->lat_out = $request->lat_out;
                $dataClock->lokasi_alamat_out = $request->lokasi_alamat_out;
                if($file !=null){
                    $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
                    $file->move($tujuan_upload,$file_name);
                    $dataClock->url_image_out = $file_name;
                    $dataClock->save();
                }else{
                    return response()->json(['status'=>'failed','message'=>'image tidak ditemukan']);
                }
                if($dataClock->url_image_in!=null){
                    $dataClock->url_image_in = $dataClock->id_user.'/'.'absensi_login/'.$dataClock->url_image_in;
                }
                if($dataClock->url_image_out!=null){
                    $dataClock->url_image_out = $dataClock->id_user.'/'.'absensi_logout/'.$dataClock->url_image_out;
                }
                return response()
                    ->json(['status'=>'success','data' => $dataClock, ]);
            }
        }catch(e){
            return response()->json(['status'=>'failed']);
        }
    }
}
