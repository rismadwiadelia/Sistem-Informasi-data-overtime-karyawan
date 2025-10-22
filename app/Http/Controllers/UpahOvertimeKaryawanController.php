<?php

namespace App\Http\Controllers;
use App\Models\UpahOvertime;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpahOvertimeKaryawanController extends Controller
{
    //
    public function index()
    {
        $UpahOvertime = UpahOvertime::where('badge',Auth::user()->badge)->orderBy('tanggal','ASC')->get();
        return view('operator.upah-overtime-karyawan', compact('UpahOvertime'));
    }
}
