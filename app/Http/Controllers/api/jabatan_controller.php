<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jabatan;
use Validator;
use DateTime;

class jabatan_controller extends Controller
{
    public function getAllJabatan()
    {
        $data = jabatan::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_jabatan(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addJabatan = jabatan::create([
            'nama' => $request->nama,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }
}
