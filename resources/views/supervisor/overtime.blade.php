<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!--Link Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    />
    <!--Link icon bootstrap-->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
    <!--Link Font-->
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet"/>

    <!--Link css-->
    <link rel="stylesheet" href="/css/dashboard.css"/>
    <title>Input Overtime</title>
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
            <a href="{{ route('overtime.index') }}"><i class="fa-solid fa-calendar-days"></i>Overtime</a>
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
                <h3>DATA OVERTIME</h3>
              </div>
        <!-- Button trigger modal -->
        <div class="form-group">
            <form>
              <div class="row">
                <div class="col-6 col-md-4">
                  <label>Tanggal</label>
                  <input type="date" id="fromdate" class="form-control" />
                </div>
                <div class="col-6 col-md-4 mt-4">
                  <button type="button" id="resetdate" class="btn btn-info">Reset</button>
                </div>
            </div>
        </form>
    </br>
    <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus" ></i>Tambah Pengajuan </button>
        <table id="ovetimeSupervisor" class="table table-striped table-hover mt-3 text-center table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Badge</th>
            <th>Nama</th>
            <th>Model</th>
            <th>Jenis Pekerjaan</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Jumlah Jam</th>
            <th>Status Pengajuan</th>
          </tr>
        </thead>
        <tbody>
          @if($overtime->count() > 0 )
          @php
               $no = 1
           @endphp
           @foreach ($overtime as $d)
           <tr>
               <td>{{ $no}}</td>
               <td>{{ $d->tanggal }}</td>
               <td>{{ $d->badge }}</td>
               <td>{{ $d->name }}</td>
               <td>{{ $d->model_produk }}</td>
               <td>{{ $d->jenis_overtime }}</td>
               <td>{{ $d->jam_mulai }}</td>
               <td>{{ $d->jam_selesai }}</td>
               <td>{{ $d->jumlah_jam }}</td>
               <td>{{ $d->deskripsi_overtime }}</td>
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
    </div>
    </div>
    <!-- Modal -->
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="ModalTambahLabel">Form Pengajuan overtime</h1>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <form action="" method="POST">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" placeholder="" name="tanggal" id="tanggal">
            </div>
            <div class="mb-3">
                <label class="form-label">Badge</label>
                <input type="text" class="form-control" placeholder="" name="badge" id="badge">
            </div>
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" placeholder="" name="nama" id="nama">
            </div>
            <div class="mb-3" id="#">
                <label class="form-label">Departemen</label>
                <select class="form-select" aria-label="Default select example" name="departemen" id="departemen">
                  <option value="">Pilih</option>
                  <option value="EQM">EQM</option>
                  <option value="Eutech">Eutech</option>
                  <option value="SMT">SMT</option>
                  <option value="WireHarnes">WireHarnes</option>
                  <option value="BackEnd">BackEnd</option>
                  <option value="OSCL">OSCL</option>
                  <option value="Halliburton">Halliburton</option>
                  <option value="Packing">Packing</option>
                  <option value="Store">Store</option>
                  <option value="Quality">Quality</option>
                  <option value="HigherAssembly">HigherAssembly</option>
                  <option value="Staff">Staff</option>
                </select>
            </div>
            <div class="mb-3" id="#">
              <label class="form-label">Jam Mulai</label>
              <input type="time" class="form-control" placeholder="" name="jam_mulai" id="jam_mulai" >
            </div>
            <div class="mb-3" id="#">
              <label class="form-label">Jam Selesai</label>
              <input type="time" class="form-control" placeholder="" name="jam_selesai" id="jam_selesai">
            </div>
            <div class="mb-3" id="#">
              <label class="form-label">Jumlah Jam</label>
              <input type="text" class="form-control" placeholder="" name="jumlah_jam" id="jumlah_jam" disabled>
            </div>
            <div class="mb-3" id="#">
              <label class="form-label">Model</label>
              <select class="form-select" aria-label="Default select example" name="model" id="model">
                @foreach ($model_produk as $produk)
                    <option value="{{ $produk->id }}">{{ $produk->model_produk }}-{{$produk->work_order}}</option>
                @endforeach
              </select>
          </div>
          </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="button" id="btnsimpan" class="btn btn-primary">Simpan</button>
        </div>
        </div>
        </div>
        </div>
    <!--Akhir Modal-->
    </div>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        // Pengaturan tanggal
      $(document).ready(function() {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById("tanggal").setAttribute("min", today);
        ;
      });
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
      //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });

      $('#badge').on('keypress', function(e) {
        if (e.which === 13) {
            var badge = $(this).val();
            $.ajax({
              url: "{{url('/findbadge')}}",
              method: 'GET',
              data:
                  {
                    badge,
                  },
              success: function(data){
                $('#nama').val(data.nama)
                $('#departemen').val(data.departemen)
              }
            });
            e.preventDefault();
        }
    });

      $("#resetdate").click(function () {
        $('#fromdate').val('')
        $('#tampilkan').click()
      });

      $("#btnsimpan").click(function () {
        var tanggal = $('#tanggal').val()
        var badge = $('#badge').val()
        var nama = $('#nama').val()
        var departemen = $('#departemen').val()
        var jam_mulai = $('#jam_mulai').val()
        var jam_selesai = $('#jam_selesai').val()
        var jumlah_jam = $('#jumlah_jam').val()
        var model = $('#model').val()
        console.log('asd',tanggal,badge,nama,departemen,jam_mulai,jam_selesai,jumlah_jam,model);
        $.ajax({
            url: "{{url('/addovertime')}}",
            method: 'POST',
            data:
                {
                  tanggal,
                  badge,
                  nama,
                  departemen,
                  jam_mulai,
                  jam_selesai,
                  jumlah_jam,
                  model,
                },
            success: function(data){
              if(data == '1'){
                alert('Data Berhasil Ditambahkan')
                location.reload()
              }
            }
          });

      });

      function calculateJumlahJam() {
          var jamMulai = $('#jam_mulai').val();
          var jamSelesai = $('#jam_selesai').val();

          if (jamMulai && jamSelesai) {
              var mulai = new Date(`01/01/2000 ${jamMulai}`);
              var selesai = new Date(`01/01/2000 ${jamSelesai}`);

              var difference = selesai - mulai;
              var hours = difference / (1000 * 60 * 60);

              if (hours < 0) {
                  hours += 24;
              }

              hours = Math.round(hours);

              $('#jumlah_jam').val(hours);
          } else {
              $('#jumlah_jam').val('');
          }
      }

      $('#jam_mulai, #jam_selesai').on('change', calculateJumlahJam);


      $("#tampilkan").click(function () {
        var tanggal = $('#fromdate').val()
        $.ajax({

          url: "{{url('/filterovertimesupervisor')}}",
          method: 'POST',

          data:
              {
                tanggal,
              },
          success: function(data){
            $('#ovetimeSupervisor tbody').remove();
            var tbody = $('<tbody></tbody>');
            var no = 1
            $.each(data, function(index, item) {
                var row = $('<tr></tr>');
                row.append($('<td></td>').text(no));
                row.append($('<td></td>').text(item.tanggal));
                row.append($('<td></td>').text(item.badge));
                row.append($('<td></td>').text(item.name));
                row.append($('<td></td>').text(item.model_produk));
                row.append($('<td></td>').text(item.jenis_overtime));
                row.append($('<td></td>').text(item.jam_mulai));
                row.append($('<td></td>').text(item.jam_selesai));
                row.append($('<td></td>').text(item.jumlah_jam));
                row.append($('<td></td>').text(item.deskripsi_overtime));
                tbody.append(row);
                no = no +1
            });

            $('#ovetimeSupervisor').append(tbody);

          }
        });
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </body>
</html>
