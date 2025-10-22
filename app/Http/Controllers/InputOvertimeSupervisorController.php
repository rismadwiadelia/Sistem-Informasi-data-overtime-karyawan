<?php

namespace App\Http\Controllers;

use App\Models\Overtime;
use App\Models\User;
use App\Models\DataProduk;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InputOvertimeSupervisorController extends Controller
{
    /**
     *
     */
    public function index()
    {
        $overtime = Overtime::leftJoin('data_produk', 'data_produk.id', '=', 'data_overtime.model')->orderBy('tanggal','ASC')->get();
        $model_produk = DataProduk::get();
        return view('supervisor.overtime', compact('overtime','model_produk'));
    }

    public function create()
    {
        return view('supervisor.overtime');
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

    public function checkuser(Request $request){
        $user = User::find($request->id);
        if($user){
            return $user;
        }else{
            return 0;
        }
    }

    public function filterovertimesupervisor(Request $request){
        if(!isset($request->tanggal)){
            return Overtime::leftJoin('data_produk', 'data_produk.id', '=', 'data_overtime.model')->orderBy('tanggal','ASC')->get();

        }else{
            return Overtime::leftJoin('data_produk', 'data_produk.id', '=', 'data_overtime.model')->where('tanggal', '=',$request->tanggal)->get();
        }
     }
    
     public function findbadge(Request $request){
        $user = User::where('badge',$request->badge)->first();
        if(isset($user)){
            $data = [
                'nama' => $user->name,
                'departemen' => $user->departemen
            ];
        }else{
            $data = [
                'nama' => '',
                'departemen' => ''
            ];
        }
        return $data;
    }

    public function addovertime(Request $request){
        $data = [
            'tanggal' => $request->tanggal,
            'badge' => $request->badge,
            'name' => $request->nama,
            'departemen' => $request->departemen,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'jumlah_jam' => $request->jumlah_jam,
            'model' => $request->model,
            'deskripsi_overtime' => 'Dalam Pengajuan',
        ];
        Overtime::create($data);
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
