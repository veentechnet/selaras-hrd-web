<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jenis_kontrak;
use Validator;
use DateTime;

class jenis_kontrak_controller extends Controller
{
    public function getAllKontrak()
    {
        $data = jenis_kontrak::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_kontrak(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addJabatan = jenis_kontrak::create([
            'nama' => $request->nama,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }
}
