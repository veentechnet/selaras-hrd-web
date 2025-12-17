<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgendaSales;
use DateTime;
use Validator;
use Carbon\Carbon;

class agenda_controller extends Controller{

    public function getAgenda(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $start_date = Carbon::parse($request->start_date)->toDateTimeString();
        $end_date = Carbon::parse($request->end_date)->toDateTimeString();
        $data;
        if($request->prioritas == null){
            $data = AgendaSales::where('id_user',$sanctumUser->id)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at ASC')->get()->toArray();
        }else{           
            $data = AgendaSales::where('id_user',$sanctumUser->id)->where('prioritas',$request->prioritas)->whereBetween('created_at',[$start_date,$end_date])->orderByRaw('created_at ASC')->get()->toArray();            
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_agenda(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
            $now = new DateTime();
            $validator = Validator::make($request->all(),[
                'nama' => 'required',
                'tanggal' => 'required',
                'jam_mulai' => 'required',
                'jam_akhir' => 'required',
                'kirim_melalui' => 'required',
            ]);
        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }
        $add_data = AgendaSales::create([
            'id_user' =>  $sanctumUser->id,
            'nama' => $request->nama,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_akhir' => $request->jam_akhir,
            'kirim_melalui' => $request->kirim_melalui,
            'catatan' => $request->catatan,
            'prioritas' => $request->prioritas,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
        return response()
            ->json(['status'=>'success','data' => $add_data, ]);
    }
}