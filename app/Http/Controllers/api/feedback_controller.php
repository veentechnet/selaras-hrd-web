<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\feedback;
use App\Models\divisi;
use App\Models\user;
use Validator;
use DateTime;

class feedback_controller extends Controller
{
    public function getAllFeedback()
    {
        $sanctumUser = auth('sanctum')->user();
        $data;
        if($sanctumUser->role_aplikasi == 3){
            $data = feedback::where('id_user',$sanctumUser->id)->orderByRaw('created_at DESC')->get()->toArray();
        } else {
            $data = feedback::orderByRaw('created_at DESC')->get()->toArray();
        }
        $jumlah = count($data);
        for($i=0;$i<$jumlah;$i++){
            $user = user::find($data[$i]['id_user']); 
            $data[$i]['info_user'] = $user;
        }
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function create_feedback(Request $request)
    {
        $sanctumUser = auth('sanctum')->user();
        $now = new DateTime();
        $validator = Validator::make($request->all(),[
            'kritik' => 'required',
            'saran' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $addfeedback = feedback::create([
            'id_user' => $sanctumUser->id,
            'kritik' => $request->kritik,
            'ditujukan_kepada' => $request->ditujukan_kepada,
            'saran' => $request->saran,
            'created_at' => $now,
            'updated_at' => $now,
         ]);
         $divisi = divisi::find($addfeedback->ditujukan_kepada);
         $user = user::find($addfeedback->id_user); 
         $addfeedback->detail_divisi = $divisi;
         $addfeedback->info_user = $user;
        return response()
            ->json(['status'=>'success','data' => $addfeedback, ]);
    }
}
