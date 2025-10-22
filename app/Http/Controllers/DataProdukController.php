<?php

namespace App\Http\Controllers;

use App\Models\DataProduk;
use App\Models\User;
use App\Models\DataOutput;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DataProdukController extends Controller
{
    public function saveproduk(Request $request){
        $data = [
            'nama_produk' => $request->nama_produk,
            'jenis_produk' => $request->jenis_produk,
            'model_produk' => $request->model_produk,
            'work_order' => $request->work_order,
            'catatan' => $request->catatan,
        ];
        DataProduk::create($data);
        return 1;
    }

    public function deleteproduk(Request $request){
        $produk = DataProduk::find($request->id);
        if($produk){
            $produk->delete();
            return 1;
        }else{
            return 0;
        }
    }

    public function checkproduk(Request $request){
        $produk = DataProduk::find($request->id);
        if($produk){
            return $produk;
        }else{
            return 0;
        }
    }

    public function editproduk(Request $request){
        $produk = DataProduk::find($request->id);
        $data = [
            'nama_produk' => $request->nama_produk,
            'jenis_produk' => $request->jenis_produk,
            'model_produk' => $request->model_produk,
            'work_order' => $request->work_order,
            'catatan' => $request->catatan,
        ];
        $produk->update($data);
        return 1;
    }
}
