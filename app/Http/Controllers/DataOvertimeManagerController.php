<?php

namespace App\Http\Controllers;

use App\Models\DataOvertimeManager;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataOvertimeManagerController extends Controller
{
    /**
     *
     */
    public function index()
    {
        $dataovertimemanager = DataOvertimeManager::leftJoin('data_produk', 'data_produk.id', '=', 'data_overtime.model')
            ->select('data_overtime.*', 'data_produk.model_produk','data_produk.work_order') // tambahkan kolom spesifik dari data_produk jika diperlukan
            ->orderBy('tanggal', 'ASC')
            ->get();
        return view('manager.data-overtime-manager', compact('dataovertimemanager'));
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
