<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\customer;
use App\Models\user;
use App\Models\notifikasi;
use DateTime;
use Validator;
use Carbon\Carbon;

class customer_controller extends Controller
{
    public function getAllCustomer(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();       
        $data;
        if($request->status == null){
            $data = customer::where('tipe_customer',$request->tipe_customer)->where('nama_perusahaan', 'LIKE','%'.$request->cari.'%')->orderByRaw('nama_perusahaan DESC')->get()->toArray();
        }else{
            $data = customer::where('status',$request->status)->where('tipe_customer',$request->tipe_customer)->where('nama_perusahaan', 'LIKE','%'.$request->cari.'%')->orderByRaw('nama_perusahaan DESC')->get()->toArray();
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function createCustomer(Request $request)
    {            
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
                'nama' => 'required',
                'nama_perusahaan' => 'required',                  
            ]);            
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }        
        $addData = customer::create([
            'nama' => $request->nama,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_kantor' => $request->alamat_kantor,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kode_pos' => $request->kode_pos,
            'negara' => $request->negara,
            'telepon' => $request->telepon,
            'fax' => $request->fax,
            'alamat_pabrik' => $request->alamat_pabrik,
            'kota_pabrik' => $request->kota_pabrik,
            'provinsi_pabrik' => $request->provinsi_pabrik,
            'kode_pos_pabrik' => $request->kode_pos_pabrik,
            'telepon_pabrik' => $request->telepon_pabrik,
            'fax_pabrik' => $request->fax_pabrik,
            'npwp_perusahaan' => $request->npwp_perusahaan,
            'nama_npwp_perusahaan' => $request->nama_npwp_perusahaan,
            'nomor_ktp_penanggung_jawab' => $request->nomor_ktp_penanggung_jawab,
            'nama_ktp_penanggung_jawab' => $request->nama_ktp_penanggung_jawab,
            'jenis_bisnis' => $request->jenis_bisnis,
            'bisnis_dibuka' => $request->bisnis_dibuka,
            'jumlah_karyawan' => $request->jumlah_karyawan,
            'penjualan_bulanan' => $request->penjualan_bulanan,
            'nama_kontak_penagihan' => $request->nama_kontak_penagihan, 
            'email_penagihan' => $request->email_penagihan,
            'telpon_penagihan' => $request->telpon_penagihan,
            'nama_kontak_pengiriman' => $request->nama_kontak_pengiriman,
            'jabatan_pengiriman' => $request->jabatan_pengiriman,
            'email_pengiriman' => $request->email_pengiriman,
            'telpon_pengiriman' => $request->telpon_pengiriman,
            'tipe_customer' => $request->tipe_customer,
            'status' => $request->status,            
            'created_at' => $now,
            'updated_at' => $now,
         ]);     
         
        $foto_perusahaan = $request->file('foto_perusahaan');
        $foto_ktp_penanggung_jawab = $request->file('foto_ktp_penanggung_jawab');
        $foto_npwp_perusahaan = $request->file('foto_npwp_perusahaan');
        $foto_ttd_customer = $request->file('foto_ttd_customer');    
        $file_foto_perusahaan;
        $file_foto_ktp_penanggung_jawab;
        $file_foto_npwp_perusahaan;
        $file_foto_ttd_customer;
        if($foto_perusahaan !=null){
            $file_name = $addData->id.'-'.$foto_perusahaan->getClientOriginalName();
            $tujuan_upload = 'customer/'.$addData->id;
            $foto_perusahaan->move($tujuan_upload,$file_name);
            $file_foto_perusahaan = $tujuan_upload.'/'.$file_name;
            $addData->foto_perusahaan = $file_foto_perusahaan;
        }
        if($foto_ktp_penanggung_jawab !=null){
            $file_name = $addData->id.'-'.$foto_ktp_penanggung_jawab->getClientOriginalName();
            $tujuan_upload = 'customer/'.$addData->id;
            $foto_ktp_penanggung_jawab->move($tujuan_upload,$file_name);
            $file_foto_ktp_penanggung_jawab = $tujuan_upload.'/'.$file_name;
            $addData->foto_ktp_penanggung_jawab = $file_foto_ktp_penanggung_jawab;
        }
        if($foto_npwp_perusahaan !=null){
            $file_name = $addData->id.'-'.$foto_npwp_perusahaan->getClientOriginalName();
            $tujuan_upload = 'customer/'.$addData->id;
            $foto_npwp_perusahaan->move($tujuan_upload,$file_name);
            $file_foto_npwp_perusahaan = $tujuan_upload.'/'.$file_name;
            $addData->foto_npwp_perusahaan = $file_foto_npwp_perusahaan;
        }
        if($foto_ttd_customer !=null){
            $file_name = $addData->id.'-'.$foto_ttd_customer->getClientOriginalName();
            $tujuan_upload = 'customer/'.$addData->id;
            $foto_ttd_customer->move($tujuan_upload,$file_name);
            $file_foto_ttd_customer = $tujuan_upload.'/'.$file_name;
            $addData->foto_ttd_customer = $file_foto_ttd_customer;
        }
                 
        $addData->save();
        return response()
            ->json(['status'=>'success','data' => $addData,]);
    }

    public function updateCustomer(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[        
            'id' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = customer::find($request->id);
        $obj_data->nama = $request->nama;   
        $obj_data->nama_perusahaan = $request->nama_perusahaan;   
        $obj_data->alamat_kantor = $request->alamat_kantor;   
        $obj_data->kota = $request->kota;   
        $obj_data->provinsi = $request->provinsi;   
        $obj_data->kode_pos = $request->kode_pos;   
        $obj_data->negara = $request->negara;   
        $obj_data->telepon = $request->telepon;   
        $obj_data->fax = $request->fax;   
        $obj_data->alamat_pabrik = $request->alamat_pabrik;   
        $obj_data->kota_pabrik = $request->kota_pabrik;   
        $obj_data->provinsi_pabrik = $request->provinsi_pabrik;   
        $obj_data->kode_pos_pabrik = $request->kode_pos_pabrik;   
        $obj_data->telepon_pabrik = $request->telepon_pabrik;   
        $obj_data->fax_pabrik = $request->fax_pabrik;   
        $obj_data->npwp_perusahaan = $request->npwp_perusahaan;   
        $obj_data->nama_npwp_perusahaan = $request->nama_npwp_perusahaan;   
        $obj_data->nomor_ktp_penanggung_jawab = $request->nomor_ktp_penanggung_jawab;   
        $obj_data->nama_ktp_penanggung_jawab = $request->nama_ktp_penanggung_jawab;   
        $obj_data->jenis_bisnis = $request->jenis_bisnis;   
        $obj_data->bisnis_dibuka = $request->bisnis_dibuka;   
        $obj_data->jumlah_karyawan = $request->jumlah_karyawan;   
        $obj_data->penjualan_bulanan = $request->penjualan_bulanan;   
        $obj_data->nama_kontak_penagihan = $request->nama_kontak_penagihan;   
        $obj_data->email_penagihan = $request->email_penagihan;   
        $obj_data->telpon_penagihan = $request->telpon_penagihan;   
        $obj_data->nama_kontak_pengiriman = $request->nama_kontak_pengiriman;   
        $obj_data->jabatan_pengiriman = $request->jabatan_pengiriman;   
        $obj_data->email_pengiriman = $request->email_pengiriman;   
        $obj_data->telpon_pengiriman = $request->telpon_pengiriman;   
        $obj_data->tipe_customer = $request->tipe_customer; 
        $obj_data->status = $request->status; 
        $obj_data->updated_at = $now;   

        $foto_perusahaan = $request->file('foto_perusahaan');
        $foto_ktp_penanggung_jawab = $request->file('foto_ktp_penanggung_jawab');
        $foto_npwp_perusahaan = $request->file('foto_npwp_perusahaan');
        $foto_ttd_customer = $request->file('foto_ttd_customer');    
        $file_foto_perusahaan;
        $file_foto_ktp_penanggung_jawab;
        $file_foto_npwp_perusahaan;
        $file_foto_ttd_customer;
        if($foto_perusahaan !=null){
            $file_name = $obj_data->id.'-'.$foto_perusahaan->getClientOriginalName();
            $tujuan_upload = 'customer/'.$obj_data->id;
            $foto_perusahaan->move($tujuan_upload,$file_name);
            $file_foto_perusahaan = $tujuan_upload.'/'.$file_name;
            $obj_data->foto_perusahaan = $file_foto_perusahaan;
        }
        if($foto_ktp_penanggung_jawab !=null){
            $file_name = $obj_data->id.'-'.$foto_ktp_penanggung_jawab->getClientOriginalName();
            $tujuan_upload = 'customer/'.$obj_data->id;
            $foto_ktp_penanggung_jawab->move($tujuan_upload,$file_name);
            $file_foto_ktp_penanggung_jawab = $tujuan_upload.'/'.$file_name;
            $obj_data->foto_ktp_penanggung_jawab = $file_foto_ktp_penanggung_jawab;
        }
        if($foto_npwp_perusahaan !=null){
            $file_name = $obj_data->id.'-'.$foto_npwp_perusahaan->getClientOriginalName();
            $tujuan_upload = 'customer/'.$obj_data->id;
            $foto_npwp_perusahaan->move($tujuan_upload,$file_name);
            $file_foto_npwp_perusahaan = $tujuan_upload.'/'.$file_name;
            $obj_data->foto_npwp_perusahaan = $file_foto_npwp_perusahaan;
        }
        if($foto_ttd_customer !=null){
            $file_name = $obj_data->id.'-'.$foto_ttd_customer->getClientOriginalName();
            $tujuan_upload = 'customer/'.$obj_data->id;
            $foto_ttd_customer->move($tujuan_upload,$file_name);
            $file_foto_ttd_customer = $tujuan_upload.'/'.$file_name;
            $obj_data->foto_ttd_customer = $file_foto_ttd_customer;
        }
        $obj_data->save();    
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }

}
