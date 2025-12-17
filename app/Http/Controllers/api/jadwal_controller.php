<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jadwal;
use Validator;
use DateTime;

class jadwal_controller extends Controller
{
    public function getAllJadwal()
    {
        $data = jadwal::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_jadwal(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'senin_clock_in' => 'required',
            'selasa_clock_in' => 'required',
            'rabu_clock_in' => 'required',
            'kamis_clock_in' => 'required',
            'jumat_clock_in' => 'required',
            'sabtu_clock_in' => 'required',
            'minggu_clock_in' => 'required',
            'id_shift' => 'required',
            'senin_clock_out' => 'required',
            'selasa_clock_out' => 'required',
            'rabu_clock_out' => 'required',
            'kamis_clock_out' => 'required',
            'jumat_clock_out' => 'required',
            'sabtu_clock_out' => 'required',
            'minggu_clock_out' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addjadwal = jadwal::create([
            'senin_clock_in' => $request->senin_clock_in,
            'selasa_clock_in' => $request->selasa_clock_in,
            'rabu_clock_in' => $request->rabu_clock_in,
            'kamis_clock_in' => $request->kamis_clock_in,
            'jumat_clock_in' => $request->jumat_clock_in,
            'sabtu_clock_in' => $request->sabtu_clock_in,
            'minggu_clock_in' => $request->minggu_clock_in,
            'id_shift' => $request->id_shift,
            'senin_clock_out' => $request->senin_clock_out,
            'selasa_clock_out' => $request->selasa_clock_out,
            'rabu_clock_out' => $request->rabu_clock_out,
            'kamis_clock_out' => $request->kamis_clock_out,
            'jumat_clock_out' => $request->jumat_clock_out,
            'sabtu_clock_out' => $request->sabtu_clock_out,
            'minggu_clock_out' => $request->minggu_clock_out,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addjadwal, ]);
    }
}
