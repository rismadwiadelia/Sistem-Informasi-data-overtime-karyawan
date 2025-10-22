<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!--Link Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!--Link icon bootstrap-->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
    <!--Link Font-->
    <link
      href="https://fonts.googleapis.com/css?family=Poppins"
      rel="stylesheet"
    />
    <!--Link css-->
    <link rel="stylesheet" href="/css/dashboard.css"/>
    <title>Data Produk</title>
  </head>
  <body>
    <div class="side-bar">
      <!--header section-->
      <header>
        <!--foto-->
        <img src="{{ url('../image/user.png.png') }}" alt="">
        <!--Nama &badge-->
        <h4> {{ auth()->user()->name}}</h4>
        <h4>{{ auth()->user()->badge}}</h4>
      </header>
      <!-- Menu Item -->
      <div class="menu">
        <!-- menu1 -->
        <div class="item">
          <a href="/grafikchart"><i class="fas fa-desktop"></i>Dashboard</a>
        </div>
        <div class="item">
          <a href="/admin/supervisor"><i class="fas fa-desktop"></i>Data Produk</a>
        </div>
        <!--Menu 2-->
        <div class="item">
          <a href="{{ route('data-output.index') }}"><i class="fa-solid fa-chart-simple"></i>Data Output</a>
        </div>
         <!--Menu 3 -->
         <div class="item">
            <a href="{{ route('overtime.index') }}" class="sub-btn"
              ><i class="fa-solid fa-calendar-days"></i>Overtime</a>
          </div>
        <!--Menu 4-->
        <div class="item">
          <a href="/logout"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
      </div>
    </div>
      <div class="container">
        <div class="header">
          <div class="nav">
            <div class="search">
              <input type="text" placeholder="Search.." />
              <button type="submit">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="content">
            <div class="data-overtime">
              <div class="title">
                <h3>DATA PRODUK</h3>
              </div>
              <br />
               <!-- Button trigger modal -->
            <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalAddProduk">
          <i class="fa-solid fa-user-plus" ></i>Tambah Produk
          </button>
      <table class="table table-striped table-hover mt-3 text-center table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Jenis Produk</th>
            <th>Model</th>
            <th>Work Order</th>
            <th>Catatan</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @if($dataProduk->count() > 0 )
           @php
                $no = 1
            @endphp
            @foreach ($dataProduk as $d)
            <tr>
                <td>{{ $no}}</td>
                <td>{{ $d->nama_produk }}</td>
                <td>{{ $d->jenis_nama }}</td>
                <td>{{ $d->model_produk }}</td>
                <td>{{ $d->work_order }}</td>
                <td>{{ $d->catatan }}</td>
                <td>
                  <button class="btn btn-primary editproduk" value="{{$d->id}}">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button class="btn btn-danger deleteproduk" value="{{$d->id}}">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </td>
            </tr>
                @php
                    $no = $no+1
                @endphp
            @endforeach
          @else
          <td class="text-center" colspan="6">Data Tidak Ditemukan</td>
          @endif
        </tbody>
      </table>

<!-- Modal -->
<div class="modal fade" id="modalAddProduk" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
    <h1 class="modal-title fs-5" id="modalAddProdukLabel">Form Input Produk</h1>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <form action="" method="POST">
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Produk</label>
          <input type="hidden" class="form-control" placeholder="" name="id" id="id">
          <input type="text" class="form-control" placeholder="" name="nama_produk" id="nama_produk">
        </div>
        <div class="mb-3" id="#">
            <label class="form-label">Jenis Produk</label>
            <select class="form-select" aria-label="Default select example" name="jenis_produk" id="jenis_produk" placeholder="">
                @foreach ($jenisproduk as $item)
                    <option value="{{ $item->id_jenis }}">{{ ucfirst($item->jenis_nama) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3" id="#">
            <label class="form-label">Model Produk</label>
            <input type="text" class="form-control" placeholder="" name="model_produk" id="model_produk">
          </div>
          <div class="mb-3">
            <label class="form-label">Work Order</label>
            <input type="text" class="form-control" placeholder="" name="work_order" id="work_order">
          </div>
        <div class="mb-3">
          <label class="form-label">Catatan</label>
          <input type="text" class="form-control" placeholder="" name="catatan" id="catatan">
        </div>
      </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="simpanProdukButton">Simpan</button>
        <button type="button" class="btn btn-primary" id="editProdukButton" hidden>Ubah</button>
    </div>
    </div>
    </div>
    </div>
<!--Akhir Modal-->
    </div>
    </div>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
      //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });

      $("#simpanProdukButton").click(function () {
        console.log('ini simpan data')
        var nama_produk = $('#nama_produk').val()
        var model_produk = $('#model_produk').val()
        var jenis_produk = $('#jenis_produk').val()
        var work_order = $('#work_order').val()
        var catatan = $('#catatan').val()
        if($('#nama_produk').val() == '' || $('#jenis_produk').val() == '#' || $('#jenis_produk').val() == '' || $('#model_produk').val() == '' || $('#work_order').val() == '' || $('#catatan').val() == ''){
            alert('Mohon Mengisi Data yang Kosong ');
            return false;
          }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
          url: "{{url('/saveproduk')}}",
          method: 'POST',
          data:
              {
                  nama_produk,
                  jenis_produk,
                  model_produk,
                  work_order,
                  catatan,
              },
          success: function(data){
            if(data == '1'){
              alert('Data Berhasil Disimpan')
              location.reload();
            }else if(data == '0'){
              alert('Data Gagal Disimpan !')
              return false;
            }
          }
          });
      });

      $('.deleteproduk').click(function(e){
        e.preventDefault()
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({

          url: "{{url('/deleteproduk')}}",
          method: 'POST',

          data:
              {
                id : $(this).attr('value'),
              },
          success: function(response){
            if(response == '1'){
              alert('Data Berhasil Dihapus')
              location.reload();
            }else if(response == '0'){
              alert('Gagal Menghapus Data !')
              return false;
            }
          }
          });
          }else{
            return false;
          }
      });

      $('.editproduk').click(function(e){
            e.preventDefault()
            $('#modalAddProduk').modal('show');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{url('/checkproduk')}}",
                method: 'POST',
                data: {id : $(this).attr('value')},
                success: function(response){
                  $('#nama_produk').val(response.nama_produk);
                  $('#id').val(response.id);
                  $('#jenis_produk').val(response.jenis_produk);
                  console.log(response.jenis_produk);
                  // if(response.jenis_produk == ''){
                  //   $('#jenis_produk').val('#');
                  // }
                  $('#model_produk').val(response.model_produk);
                  $('#work_order').val(response.work_order);
                  $('#catatan').val(response.catatan);
                  $('#editProdukButton').attr('hidden',false);
                  $('#simpanProdukButton').attr('hidden',true);

                },
            });
        });

        $('#editProdukButton').click(function(e){
          e.preventDefault()
          if($('#nama_produk').val() == '' || $('#jenis_produk').val() == '#' || $('#jenis_produk').val() == '' || $('#model_produk').val() == '' || $('#work_order').val() == ''){
            alert('Mohon Mengisi Data yang Kosong ')
            return false;
          }
          var id = $('#id').val();
          var nama_produk = $('#nama_produk').val()
          var model_produk = $('#model_produk').val()
          var jenis_produk = $('#jenis_produk').val()
          var work_order = $('#work_order').val()
          var catatan = $('#catatan').val()
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({

            url: "{{url('/editproduk')}}",
            method: 'POST',

            data:
                {
                    id,
                    nama_produk,
                    model_produk,
                    jenis_produk,
                    work_order,
                    catatan,
                },
            success: function(response){
              if(response == '1'){
                alert('Data Berhasil Diubah')
                location.reload();
              }else if(response == '0'){
                alert('Gagal Mengubah Data !')
                return false;
              }
            }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </body>
</html>
