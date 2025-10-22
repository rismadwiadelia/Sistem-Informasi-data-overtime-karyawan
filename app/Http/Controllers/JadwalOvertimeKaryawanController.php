<?php

namespace App\Http\Controllers;
use App\Models\DataOvertime;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalOvertimeKaryawanController extends Controller
{
    //
    public function index()
    {
        $dataOvertime = DataOvertime::where('badge',Auth::user()->badge)->orderBy('tanggal','ASC')->get();
        return view('operator.jadwal-overtime-karyawan', compact('dataOvertime'));
    }
}
