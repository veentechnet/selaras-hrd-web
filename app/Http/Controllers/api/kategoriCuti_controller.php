<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\kategoriCuti;
use App\Models\cuti;
use DateTime;
use Validator;

class kategoriCuti_controller extends Controller
{
    public function getAllKetegori()
    {
        $data = kategoriCuti::latest()->get();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getAllKetegoriDetail()
    {
        $sanctumUser = auth('sanctum')->user();
        $data = kategoriCuti::latest()->get()->toArray();
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $data_cuti = cuti::where('id_user',$sanctumUser->id)->where('id_kategori_cuti',$data[$i]['id'])->where('status','3')->orderByRaw('created_at DESC')->get()->toArray();
            $tmp_terpakai = count($data_cuti);
            $jumlah_terpakai = 0;
            for($j=0;$j<$tmp_terpakai;$j++){
                $jumlah_terpakai+=$data_cuti[$j]['lama_cuti'];
            }
            $data[$i]['cuti_terpakai'] = $jumlah_terpakai;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_kategoriCuti(Request $request)
    {
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
            'jatah_cuti' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addJabatan = kategoriCuti::create([
            'nama' => $request->nama,
            'jatah_cuti' => $request->jatah_cuti,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $addJabatan, ]);
    }
}
