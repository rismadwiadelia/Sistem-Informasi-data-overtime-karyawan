<?php

namespace App\Http\Controllers;

use App\Models\DataOutput;
use App\Models\DataProduk;
use App\Models\JenisProduk;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DataOutputController extends Controller
{
    /**
     *
     */
    public function index()
    {
        $departemen = Auth::user()->departemen;
        $dataoutput = DataOutput::leftJoin('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->orderBy('tanggal','ASC')->where('departemen',$departemen)->get();
        $model_produk = DataProduk::get();

        return view('supervisor.data-output', compact('dataoutput','model_produk'));
    }

    public function getworkorder(Request $request){
        $workorder = DataProduk::find($request->model_produk);
        
        if($workorder){
            return $workorder->work_order;
        }else{
            return "";
        }
    }

    public function create()
    {
        return view('supervisor.data-output');
    }

    function grafikchart(){
        $jenisproduk = JenisProduk::get();
        return view('grafikchart',compact('jenisproduk'));
    }
    function grafikChartManager(){
        $model_produk = DataProduk::all();
        // dd($model_produk);
        return view('grafikchartmanager',compact('model_produk'));
    }
    function grafikChartSupervisor(){
        $model_produk = DataProduk::all();
        // dd($model_produk);
        return view('grafikchart',compact('model_produk'));
    }
    
    function getalldataoutput(Request $request){
        $dataoutput = DataOutput::all();
        $groupedData = $dataoutput->groupBy('model')->map(function ($items, $model) {
            return [
                'model' => $model,
                'qty_job' => $items->sum('qty_job'),
                'qty_onprogress' => $items->sum('qty_onprogress')
            ];
        });
        $labels = $groupedData->pluck('model');
        $qtyJob = $groupedData->pluck('qty_job');
        $qtyOnProgress = $groupedData->pluck('qty_onprogress');
        return response()->json([
            'labels' => $labels,
            'qty_job' => $qtyJob,
            'qty_onprogress' => $qtyOnProgress
        ]);
    }

    public function tampilkangrafik(Request $request)
    {
        $fromdate   = $request->fromdate;
        $departemen = $request->departemen ?? null;
        $model      = $request->model ?? null;
        $query = DataOutput::join('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->where('tanggal', $fromdate);

        if (!empty($departemen)) {
            $query->where('departemen', $departemen);
        }

        if (!empty($model)) {
            $query->where('output_karyawan.model_produk', $model);
        }
        $data = $query->get();

        $labels = [];
        $qtyJob = [];
        $qtyOnProgress = [];
        foreach ($data as $row) {
            $labels[] = $row->model_produk  ?? 'Mesin Tidak Diketahui';
            $qtyJob[] = $row->qty_job ?? 0;
            $qtyOnProgress[] = $row->qty_onprogress ?? 0;
        }

        return response()->json([
            'labels'        => $labels,
            'qty_job'       => $qtyJob,
            'qty_onprogress'=> $qtyOnProgress
        ]);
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

    public function saveoutput(Request $request){
        $badge = Auth::user();
        $data = [
            'badge' => $badge->badge,
            'nama' => $badge->name,
            'jabatan' => $badge->role,
            'departemen' => $badge->departemen,
            'tanggal' => $request->tanggal,
            'model_produk' => $request->model_produk,
            'work_order' => $request->work_order,
            'jenis_pekerjaan' => $request->jenis_pekerjaan,
            'jumlah_output' => $request->jumlah_output,
            'catatan' => $request->catatan,
            'qty_job' => $request->qty_job,
            'qty_onprogress' => $request->qty_onprogress,
        ];
        DataOutput::create($data);
        return 1;
    }

    public function filteroutputsupervisor(Request $request){
        if(isset($request->model)){
            $data = DataOutput::leftJoin('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->where('tanggal','>=',$request->fromdate)->where('tanggal','<=',$request->todate)->where('output_karyawan.model_produk',$request->model)->get();
        }else{
            $data = DataOutput::leftJoin('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->where('tanggal','>=',$request->fromdate)->where('tanggal','<=',$request->todate)->get();
        }
        return $data;
    }

    public function filteroutputmanager(Request $request){
        if(isset($request->departemen)){
            $data = DataOutput::leftJoin('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->where('tanggal','>=',$request->fromdate)->where('tanggal','<=',$request->todate)->where('departemen',$request->departemen)->get();
        }else{
            $data = DataOutput::leftJoin('data_produk', 'data_produk.id', '=', 'output_karyawan.model_produk')->where('tanggal','>=',$request->fromdate)->where('tanggal','<=',$request->todate)->get();
        }
        return $data;
    }

}

