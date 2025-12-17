<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\kategoriIzin;
use DateTime;
use Validator;

class kategoriIzin_controller extends Controller
{
    public function getAllKetegori()
    {
        $data = kategoriIzin::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_kategoriIzin(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addJabatan = kategoriIzin::create([
            'nama' => $request->nama,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }
}
