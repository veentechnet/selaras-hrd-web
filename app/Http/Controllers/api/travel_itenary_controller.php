<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\travel_itenary;
use App\Models\penerbangan;
use App\Models\hotel;
use App\Models\sewa_kendaraan;
use App\Models\acara_pertemuan;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class travel_itenary_controller extends Controller
{
    public function getAllTravelItenary(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->status == null){
            $data = travel_itenary::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = travel_itenary::where('status',$request->status)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){           
            $info_user = user::find($data[$i]['id_user']); 
            $penerbangan = penerbangan::where('id_travel_itenary', $data[$i]['id'])->get();     
            $hotel = hotel::where('id_travel_itenary', $data[$i]['id'])->get();   
            $sewa_kendaraan = sewa_kendaraan::where('id_travel_itenary', $data[$i]['id'])->get();
            $acara_pertemuan = acara_pertemuan::where('id_travel_itenary', $data[$i]['id'])->get();               
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
            $data[$i]['penerbangan'] = $penerbangan;
            $data[$i]['hotel'] = $hotel;
            $data[$i]['sewa_kendaraan'] = $sewa_kendaraan;
            $data[$i]['acara_pertemuan'] = $acara_pertemuan;
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getPengajuanTravelItenary(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->status == null){
            $data = travel_itenary::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }else{
            $data = travel_itenary::where('id_user',$sanctumUser->id)->where('status',$request->status)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){           
            $info_user = user::find($data[$i]['id_user']); 
            $penerbangan = penerbangan::where('id_travel_itenary', $data[$i]['id'])->get();     
            $hotel = hotel::where('id_travel_itenary', $data[$i]['id'])->get();   
            $sewa_kendaraan = sewa_kendaraan::where('id_travel_itenary', $data[$i]['id'])->get();
            $acara_pertemuan = acara_pertemuan::where('id_travel_itenary', $data[$i]['id'])->get();               
            $data[$i]['nama_user'] =  $info_user->nama;
            $data[$i]['email_user'] =  $info_user->email;
            if($info_user->url_image != null){
                $data[$i]['image_user'] =  $info_user->id."/profile/".$info_user->url_image;
            } else {
                $data[$i]['image_user'] =  null;
            }
            $data[$i]['penerbangan'] = $penerbangan;
            $data[$i]['hotel'] = $hotel;
            $data[$i]['sewa_kendaraan'] = $sewa_kendaraan;
            $data[$i]['acara_pertemuan'] = $acara_pertemuan;
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }    

    public function createrTravelItenary(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'tujuan' => 'required',
                'alamat_tujuan' => 'required',                       
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }        
        $addData = travel_itenary::create([
            'id_user' => $sanctumUser->id,
            'tujuan' => $request->tujuan,
            'alamat_tujuan' => $request->alamat_tujuan,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'status' => 0,            
            'created_at' => $now,
            'updated_at' => $now,
         ]);   

         $penerbangan = json_decode($request->penerbangan, true); 
         for ($i=0;$i<count($penerbangan);$i++) {
            $addPenerbangan = penerbangan::create([
                'id_travel_itenary' => $addData->id,
                'tanggal_berangkat' => $penerbangan[$i]['tanggal_berangkat'],
                'zona_waktu' => $penerbangan[$i]['zona_waktu'],
                'maskapai_penerbangan' => $penerbangan[$i]['maskapai_penerbangan'],
                'no_penerbangan' => $penerbangan[$i]['no_penerbangan'],
                'jam_kedatangan' => $penerbangan[$i]['jam_kedatangan'],
                'zona_waktu_kedatangan' => $penerbangan[$i]['zona_waktu_kedatangan'],
                'tanggal_kedatangan' => $penerbangan[$i]['tanggal_kedatangan'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
         }         

         $hotel = json_decode($request->hotel, true); 
         for ($i=0;$i<count($hotel);$i++) {
            $addHotel = hotel::create([
                'id_travel_itenary' => $addData->id,
                'tanggal' => $hotel[$i]['tanggal'],
                'nama_hotel' => $hotel[$i]['nama_hotel'],
                'no_konfirmasi' => $hotel[$i]['no_konfirmasi'],
                'alamat' => $hotel[$i]['alamat'],
                'kota' => $hotel[$i]['kota'],
                'room' => $hotel[$i]['room'],
                'check_out' => $hotel[$i]['check_out'],
                'tarif' => $hotel[$i]['tarif'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
         }         

         $sewa_kendaraan = json_decode($request->sewa_kendaraan, true); 
         for ($i=0;$i<count($hotel);$i++) {
            $addSewaKendaraan = sewa_kendaraan::create([
                'id_travel_itenary' => $addData->id,
                'tanggal' => $sewa_kendaraan[$i]['tanggal'],
                'jam' => $sewa_kendaraan[$i]['jam'],
                'lokasi' => $sewa_kendaraan[$i]['lokasi'],
                'perusahaan_sewa' => $sewa_kendaraan[$i]['perusahaan_sewa'],
                'informasi_lainnya' => $sewa_kendaraan[$i]['informasi_lainnya'],                
                'created_at' => $now,
                'updated_at' => $now,
            ]);
         }
         
         $acara_pertemuan = json_decode($request->acara_pertemuan, true); 
         for ($i=0;$i<count($hotel);$i++) {
            $addAcaraPertemuan = acara_pertemuan::create([
                'id_travel_itenary' => $addData->id,
                'tanggal' => $acara_pertemuan[$i]['tanggal'],
                'jam_mulai' => $acara_pertemuan[$i]['jam_mulai'],
                'alamat' => $acara_pertemuan[$i]['alamat'],
                'tempat' => $acara_pertemuan[$i]['tempat'],
                'kota' => $acara_pertemuan[$i]['kota'],     
                'topik' => $acara_pertemuan[$i]['topik'],     
                'created_at' => $now,
                'updated_at' => $now,
            ]);
         }         
         
        $addData->penerbangan = $penerbangan;
        $addData->hotel = $hotel;
        $addData->sewa_kendaraan = $sewa_kendaraan;
        $addData->acara_pertemuan = $acara_pertemuan;

        return response()
            ->json(['status'=>'success','data' => $addData,]);
    }


    public function updateTravelItenary(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = travel_itenary::find($request->id);
        $obj_data->status = $request->status;    
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();    
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }

}
