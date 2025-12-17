<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\area;
use Validator;
use DateTime;

class area_controller extends Controller
{
    public function getAllArea()
    {
        $data = area::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_area(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
            'alamat' => 'required',
            'lang' => 'required',
            'lat' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addDivisi = area::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'lang' => $request->lang,
            'lat' => $request->lat,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addDivisi, ]);
    }
}
