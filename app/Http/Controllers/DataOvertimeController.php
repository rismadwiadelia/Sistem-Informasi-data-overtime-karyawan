<?php

namespace App\Http\Controllers;

use App\Models\DataOvertime;
use App\Models\DataProduk;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\UpahOvertime;
use App\Models\PengaturanUpahOvertime;

class DataOvertimeController extends Controller
{
    /**
     *
     */
    public function index()
    {
        $dataOvertime = DataOvertime::leftJoin('data_produk','data_produk.id','=','data_overtime.model')->where('deskripsi_overtime','Pengajuan Diterima')->orderBy('tanggal','ASC')->get();
        // dd($dataOvertime);
        return view('hrd.data-overtime', compact('dataOvertime'));
    }

    public function filterovertime(Request $request){
       if($request->departemen != ''){
           $dataOvertime = DataOvertime::leftJoin('data_produk','data_produk.id','=','data_overtime.model')->where('tanggal', '<=',$request->todate)->where('tanggal','>=',$request->fromdate)->where('departemen',$request->departemen)->get();
        }else{
           $dataOvertime = DataOvertime::leftJoin('data_produk','data_produk.id','=','data_overtime.model')->where('tanggal', '<=',$request->todate)->where('tanggal','>=',$request->fromdate)->get();
       }
       return $dataOvertime;
    }

    /**
     *
     */
    public function create()
    {
        return view('hrd.data-overtime');
    }

    /**
     *
     *
     */

    public function saveuser(Request $request){
        $username = $request->badge.'.'.$request->name;
        $cekdata = User::where('username',$request->username)->get();
        if(count($cekdata) > 1){
            return 0;
        }else{
            $user = [
                'name' => $request->name,
                'username' => $username,
                'password' => Hash::make($request->password),
                'role' =>  $request->role,
                'badge' => $request->badge,
                'tanggal_join' => $request->tanggal_join,
                'departemen' => $request->departemen
            ];
            User::create($user);
            return 1;
        }
    }

    public function deleteuser(Request $request){
        $user = User::find($request->id);
        if($user){
            $user->delete();
            return 1;
        }else{
            return 0;
        }
    }
    
    public function cancelpengajuan(Request $request){
        $user = DataOvertime::find($request->id);
        if($user){
            $user->deskripsi_overtime = 'Pengajuan Ditolak';
            $user->save();
            return 1;
        }else{
            return 0;
        }
    }
    
    public function confirmpengajuan(Request $request){
        $user = DataOvertime::find($request->id);
        if($user){
            $user->deskripsi_overtime = 'Pengajuan Diterima';
            $jabatan = User::where('badge',$user->badge)->first();
            if(!$jabatan){
                return 2;
            }
            $upah = PengaturanUpahOvertime::where('jenis_overtime',$user->jenis_overtime)->first();
            $data = [
                'badge' => $user->badge,
                'name' => $user->name,
                'tanggal' => $user->tanggal,
                'jabatan' => $jabatan->role,
                'departemen' => $user->departemen,
                'jumlah_overtime' => $user->jumlah_jam,
                'jenis_overtime' => $user->jenis_overtime,
                'upah_overtime' => $user->jumlah_jam * $upah->upah_overtime,
            ];
            UpahOvertime::create($data);
            $user->save();
            return 1;
        }else{
            return 0;
        }
    }

    public function checkuser(Request $request){
        $user = User::find($request->id);
        if($user){
            return $user;
        }else{
            return 0;
        }
    }

    public function edituser(Request $request){
        $user = User::find($request->id);
        $username = $request->badge.'.'.$request->name;
        $data = [
            'name' => $request->name,
            'username' => $username,
            'role' =>  $request->role,
            'badge' => $request->badge,
            'tanggal_join' => $request->tanggal_join,
            'departemen' => $request->departemen
        ];
        $user->update($data);
        return 1;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
