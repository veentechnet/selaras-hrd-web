<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\gaji;
use App\Models\User;
use App\Models\detail_user;
use App\Models\jabatan;
use App\Models\area;
use DateTime;
use Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class gaji_controller extends Controller
{

    public function salaryInvoiceExport($gajiID)
    {
        try {
            $salary = gaji::find($gajiID)->toArray();
            $user = User::find($salary['id_user'])->toArray();
            $jabatan = jabatan::find($user['id_jabatan'])->toArray();

            $salary['karyawan'] = $user['nama'];
            $salary['jabatan'] = $jabatan['nama'];

            $pdf = Pdf::loadView('export.slipgaji', $salary);
            return $pdf->download('Slip Gaji '.$user['nama'].' - Selaras Husada.pdf');
        } catch (e) {
            return response()->json(['status'=>'failed','message'=>'Slip tidak ditemukan']);
        }
    }

    public function getSlipGaji(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->kategori == null){
            if($sanctumUser->role_aplikasi == 2){
                $data = gaji::whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = gaji::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        } else {
            if($sanctumUser->role_aplikasi == 2){
                $data = gaji::where('status', $request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            } else {
                $data = gaji::where('id_user',$sanctumUser->id)->where('status', $request->kategori)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at DESC')->get()->toArray();
            }
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $user = User::find($data[$i]['id_user']);  
            $detail_user = detail_user::where('id_user',$data[$i]['id_user'])->get()->toArray();                       
            $jabatan = jabatan::find($user->id_jabatan);
            if($detail_user != null) {
                $data[$i]['no_rekening'] = $detail_user[0]['no_rekening'];
                $area = area::find($detail_user[0]['id_area']);
                $data[$i]['kantor'] = $area->nama;
                $data[$i]['alamat_kantor'] = $area->alamat;
            } else {
                $data[$i]['no_rekening'] = null;  
                $data[$i]['kantor'] = $area->nama;      
                $data[$i]['alamat_kantor'] = null;
            }
            $data[$i]['nama_user'] =  $user->nama;
            $data[$i]['jabatan'] = $jabatan->nama;                   
            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function update_slip_gaji(Request $request){
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'status' => 'required',
            'id_slip_gaji' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors());       
        }

        $obj_data = gaji::find($request->id_slip_gaji);
        $obj_data->status = $request->status;
        if($request->alasan_ditolak != null){
            $obj_data->alasan_ditolak = $request->alasan_ditolak;
        }
        $obj_data->save();
        return response()->json(['status'=>'success','data'=>$obj_data]);
    }
}