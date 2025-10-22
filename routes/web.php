<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DataOutputController;
use App\Http\Controllers\DataOutputManagerController;
use App\Http\Controllers\DataOvertimeController;
use App\Http\Controllers\DataOvertimeManagerController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\InputOvertimeController;
use App\Http\Controllers\InputOvertimeSupervisorController;
use App\Http\Controllers\JadwalOvertimeKaryawanController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\UpahOvertimeController;
use App\Http\Controllers\UpahOvertimeKaryawanController;
use App\Http\Controllers\DataProdukController;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::middleware(['guest'])->group(function(){
    Route::get('/',[SesiController::class,'index']);
    Route::post('/',[SesiController::class,'login']);

});
Route::get('/home',function(){
    return redirect('/admin');
});
Route::middleware(['auth'])->Group(function(){
    Route::get('/admin',[AdminController::class,'index']);
    Route::get('admin/operator',[AdminController::class,'operator'])->middleware('userAkses:operator');
    Route::get('admin/supervisor',[AdminController::class,'supervisor'])->middleware('userAkses:supervisor');
    Route::get('admin/manager',[AdminController::class,'manager'])->middleware('userAkses:manager');
    Route::get('admin/hrd',[AdminController::class,'hrd'])->middleware('userAkses:hrd');
    Route::get('/logout',[SesiController::class, 'logout']);
});
Route::resource('data-karyawan',DataUserController::class);
Route::get('grafikchart',[DataOutputController::class,'grafikChartSupervisor']);
Route::get('grafikchart-manager',[DataOutputController::class,'grafikChartManager']);
Route::get('getalldataoutput',[DataOutputController::class,'getalldataoutput']);
Route::post("/saveuser", [DataUserController::class, 'saveuser']);
Route::post("/checkuserbadge", [DataUserController::class, 'checkuserbadge']);
Route::post("/deleteuser", [DataUserController::class, 'deleteuser']);
Route::post("/checkuser", [DataUserController::class, 'checkuser']);
Route::post("/edituser", [DataUserController::class, 'edituser']);


Route::resource('input-overtime',InputOvertimeController::class);
Route::resource('jadwal-overtime-karyawan',JadwalOvertimeKaryawanController::class);


//OVERTIME
Route::post("/filterovertime", [DataOvertimeController::class, 'filterovertime']);
Route::resource('data-overtime',DataOvertimeController::class);
Route::post("/cancelpengajuan", [DataOvertimeController::class, 'cancelpengajuan']);
Route::post("/confirmpengajuan", [DataOvertimeController::class, 'confirmpengajuan']);

//UPAH OVERTIME
Route::resource('upah-overtime',UpahOvertimeController::class);
Route::resource('upah-overtime-karyawan',UpahOvertimeKaryawanController::class);
Route::post("/filterupahovertime", [UpahOvertimeController::class, 'filterupahovertime']);

//PENGATURAN UPAH OVERTIME
Route::post("/editupahovertimeinput", [InputOvertimeController::class, 'editupahovertimeinput']);

Route::resource('operator',OperatorController::class);

//SUPERVISOR
Route::resource('data-output', DataOutputController::class);
Route::resource('overtime', InputOvertimeSupervisorController::class);
Route::post("/filterovertimesupervisor", [InputOvertimeSupervisorController::class, 'filterovertimesupervisor']);
Route::post("/addovertime", [InputOvertimeSupervisorController::class, 'addovertime']);
Route::get("/findbadge", [InputOvertimeSupervisorController::class, 'findbadge']);

//MANAGER
Route::resource('data-output-manager', DataOutputManagerController::class);
Route::resource('data-overtime-manager', DataOvertimeManagerController::class);
Route::post("/tampilkangrafik", [DataOutputController::class, 'tampilkangrafik']);

//OUTPUT
Route::post("/saveoutput", [DataOutputController::class, 'saveoutput']);
Route::post("/getworkorder", [DataOutputController::class, 'getworkorder']);
Route::post("/filteroutputsupervisor", [DataOutputController::class, 'filteroutputsupervisor']);
Route::post("/filteroutputmanager", [DataOutputController::class, 'filteroutputmanager']);



//PRODUK
Route::post("/saveproduk", [DataProdukController::class, 'saveproduk']);
Route::post("/deleteproduk", [DataProdukController::class, 'deleteproduk']);
Route::post("/checkproduk", [DataProdukController::class, 'checkproduk']);
Route::post("/editproduk", [DataProdukController::class, 'editproduk']);
Route::get('/operator', [DataProdukController::class, 'index']);


