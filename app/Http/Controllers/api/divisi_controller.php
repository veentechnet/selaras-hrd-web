<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\divisi;
use Validator;
use DateTime;

class divisi_controller extends Controller
{
    public function getAllDivisi()
    {
        $data = divisi::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_divisi(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addDivisi = divisi::create([
            'nama' => $request->nama,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addDivisi, ]);
    }
}
