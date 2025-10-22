<?php

namespace App\Http\Controllers;

use App\Models\DataOutput;
use App\Models\DataProduk;
use App\Models\JenisProduk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function index(){
        return view('admin');
    }
    function operator(){
        $operator = DataOutput::leftjoin('data_produk','data_produk.id','=','output_karyawan.model_produk')->where('badge',Auth::user()->badge)->get();
        $model_produk = DataProduk::get();
        $default_workorder = DataProduk::first()->work_order;
        return view('operator',compact('operator','model_produk','default_workorder'));
    }

    function supervisor(){
        // dd('ini');
        $dataProduk = DataProduk::leftJoin('jenis_produk', 'jenis_produk.id_jenis', '=', 'data_produk.jenis_produk')->get();
        $jenisproduk = JenisProduk::all();
        return view('supervisor',compact('dataProduk','jenisproduk'));
    }
    function manager(){
        $hrdCount = User::where('role', 'hrd')->count();
        $supervisorCount = User::where('role', 'supervisor')->count();
        $operatorCount = User::where('role', 'operator')->count();
        $managerCount = User::where('role', 'manager')->count();
        $users = User::orderBy('tanggal_join', 'desc')->get();
        // dd($users);
        return view('manager',compact('hrdCount','supervisorCount','operatorCount','managerCount','users'));
        // return view('manager');
    }
    function hrd(){
        $hrdCount = User::where('role', 'hrd')->count();
        $supervisorCount = User::where('role', 'supervisor')->count();
        $operatorCount = User::where('role', 'operator')->count();
        $managerCount = User::where('role', 'manager')->count();
        $users = User::orderBy('tanggal_join', 'desc')->get();
        // dd($users);
        return view('admin',compact('hrdCount','supervisorCount','operatorCount','managerCount','users'));
    }
}
