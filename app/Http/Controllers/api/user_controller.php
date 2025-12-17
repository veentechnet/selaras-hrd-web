<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\jabatan;
use App\Models\divisi;
use App\Models\area;
use App\Models\detail_user;
use App\Models\jenis_kontrak;
use App\Models\jadwal;
use App\Models\shift;
use App\Models\resign;
use Auth;
use Validator;
use DateTime;

class user_controller extends Controller
{

    public function getStaffDivisi()
    {
        $sanctumUser = auth('sanctum')->user();
        $data = user::where('id_divisi',$sanctumUser->id_divisi)->where('status_persetujuan',1)->get()->toArray();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getUserPending()
    {
        $data = user::where('status_persetujuan',0)->get()->toArray();
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function getUserAll()
    {
        $data = user::where('status_persetujuan',1||2)->get()->toArray();
        $count = count($data);
        for($i=0;$i<$count;$i++){
            $detail = detail_user::where('id_user',$data[$i]['id'])->get()->toArray();
            $divisi = divisi::find($data[$i]['id_divisi']);
            $jabatan = jabatan::find($data[$i]['id_jabatan']);
            if($detail != null) {
                $data[$i]['tgl_aktif'] = $detail[0]['tgl_aktif'];
            } else {
                $data[$i]['tgl_aktif'] = null;
            }
            $data[$i]['jabatan'] = $jabatan->nama;
            $data[$i]['divisi'] = $divisi->nama;
        }
        
        return response()->json(['status'=>'success','data'=>$data]);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'tanggal_lahir' => 'required',
        ]);
        $sanctumUser = auth('sanctum')->user();
        $file = $request->file('url_profile');
        $tujuan_upload = $sanctumUser->id.'/profile';
        $file_name ='';
        if($file !=null){
            $file_name = $sanctumUser->id.'-'.$file->getClientOriginalName();
            $file->move($tujuan_upload,$file_name);
        }
        $data = user::find($sanctumUser->id);
        $data->nama = $request->nama;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->alamat = $request->alamat;
        $data->no_hp = $request->no_hp;
        $data->tgl_lahir = $request->tanggal_lahir;
        if($file !=null){
            $data->url_image = $file_name;
        }
        $data->save();
        if($data->url_image!=null){
            $data->url_image = $data->id.'/'.'profile/'.$data->url_image;
        }
        $user = $data;
        $divisi = divisi::find($user->id_divisi);
        $jabatan = jabatan::find($user->id_jabatan);
        $detail =detail_user::where('id_user',$user->id)->get()->toArray();
        $jenis_kontrak = jenis_kontrak::find($detail[0]['id_kontrak']);
        $area = area::find($detail[0]['id_area']);
        $jenis_jadwal =jadwal::where('id',$detail[0]['id_jadwal'])->get()->toArray();
        $jenis_shift = shift::where('id',$jenis_jadwal[0]['id_shift'])->get()->toArray();
        return response()->json(['status'=>'success','info_user' => [
            'nama' => $user->nama,
            'divisi' => $divisi,
            'jabatan' => $jabatan,
            'no_hp' => $user->no_hp,
            'email' => $user->email,
            'alamat' => $user->alamat,
            'tgl_lahir' => $user->tgl_lahir,
            'jenis_kelamin' => $user->jenis_kelamin,
            'jatah_cuti' => $user->jatah_cuti,
            'role_aplikasi' => $user->role_aplikasi,
            'tanggal_aktif' => $detail[0]['tgl_aktif'],
            'lama_kontrak' => $detail[0]['lama_kontrak'],
            'gaji_pokok' => $detail[0]['gaji_pokok'],
            'no_rekening' => $detail[0]['no_rekening'],
            'nama_rekening' => $detail[0]['nama_rekening'],
            'nip' => $detail[0]['nip'],
            'nik' => $detail[0]['nik'],
            'npwp' => $detail[0]['npwp'],
            'area' => $area,
            'jadwal' => $jenis_jadwal[0],
            'shift' => $jenis_shift[0],
            'jenis_kontrak' => $jenis_kontrak,
            'url_image' => $user->url_image,
         ]]);
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'password_lama' => 'required',
            'password_baru' => 'required',
        ]);
        $sanctumUser = auth('sanctum')->user();
        // if(Hash::make($request->password_lama) == $sanctumUser->password){
            $data = user::find($sanctumUser->id);
            $data->password = Hash::make($request->password_baru);
            $data->save();
            return response()->json(['status'=>'success','data'=>$data]);
        // }else{
        //     return response()->json(['status'=>'failed','message'=>'Password lama tidak sesuai']);
        // }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|string|email|max:100|unique:tb_user',
            'password' => 'required|string',
            'nama' => 'required',
        ]);

        if($validator->fails()){
            return response()->json(['status'=>'failed','message'=>$validator->errors()]);       
        }

        $user = User::create([
            'nama' => $request->nama,
            'id_divisi' => $request->id_divisi,
            'id_jabatan' => $request->id_jabatan,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status_persetujuan' => '0'
         ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        $divisi = divisi::find($request->id_divisi);
        $jabatan = jabatan::find($request->id_jabatan);
        return response()
            ->json(['status'=>'success','message' => 'Pengajuan sudah berhasil dibuat, menunggu konfirmasi admin untuk dapat digunakan login', ]);
    }

    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password')))
        {
            if($request['email']!=null){
                $user = User::where('email', $request['email'])->first();
                if($user !=null ){
                    return response()
                    ->json(['status'=>'failed','message' => 'Password salah'], 200);
                }else{
                    return response()
                    ->json(['status'=>'failed','message' => 'Unauthorized'], 401);
                }
            }else{
                return response()
                ->json(['status'=>'failed','message' => 'Unauthorized'], 401);
            }
        }

        $user = User::where('email', $request['email'])->firstOrFail();
        if($user->status_persetujuan == 1){
            $divisi = divisi::find($user->id_divisi);
            $jabatan = jabatan::find($user->id_jabatan);
            $detail =detail_user::where('id_user',$user->id)->get()->toArray();
            $jenis_kontrak = jenis_kontrak::find($detail[0]['id_kontrak']);
            $area = area::find($detail[0]['id_area']);
            $jenis_jadwal =jadwal::where('id',$detail[0]['id_jadwal'])->get()->toArray();
            $jenis_shift = shift::where('id',$jenis_jadwal[0]['id_shift'])->get()->toArray();
    
            $token = $user->createToken('auth_token')->plainTextToken;

            if($user->url_image!=null){
                $user->url_image = $user->id.'/'.'profile/'.$user->url_image;
            }
    
            return response()
                ->json(['status'=>'success','info_user' => [
                    'id' => $user->id,
                    'nama' => $user->nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'no_hp' => $user->no_hp,
                    'email' => $user->email,
                    'alamat' => $user->alamat,
                    'tgl_lahir' => $user->tgl_lahir,
                    'jenis_kelamin' => $user->jenis_kelamin,
                    'jatah_cuti' => $user->jatah_cuti,
                    'role_aplikasi' => $user->role_aplikasi,
                    'tanggal_aktif' => $detail[0]['tgl_aktif'],
                    'lama_kontrak' => $detail[0]['lama_kontrak'],
                    'gaji_pokok' => $detail[0]['gaji_pokok'],
                    'no_rekening' => $detail[0]['no_rekening'],
                    'nama_rekening' => $detail[0]['nama_rekening'],
                    'nip' => $detail[0]['nip'],
                    'nik' => $detail[0]['nik'],
                    'npwp' => $detail[0]['npwp'],
                    'area' => $area,
                    'jadwal' => $jenis_jadwal[0],
                    'shift' => $jenis_shift[0],
                    'jenis_kontrak' => $jenis_kontrak,
                    'url_image' => $user->url_image,
                 ],'access_token' => $token, 'token_type' => 'Bearer', ]);
        }else{
            return response()
            ->json(['status'=>'failed','message' => 'User belum di approve oleh admin',]);
        }
    }
}
