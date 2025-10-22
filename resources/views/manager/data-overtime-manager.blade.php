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
            <a href="/admin/manager"
              ><i class="fas fa-desktop"></i>Dashboard</a
            >
          </div>
          <!--Menu 2-->
          {{-- <div class="item">
            <a href="{{ route('data-output-manager.index') }}"><i class="fa-solid fa-chart-simple"></i>Data Output</a>
          </div> --}}
          <div class="item">
            <a class="sub-btn"
              ><i class="fa-solid fa-clock"></i>Output
              <i class="fas fa-angle-right dropdown"></i
            ></a>
            <div class="sub-menu">
              <a href="{{ route('data-output-manager.index') }}" class="sub-item"
                ><i class="fa-solid fa-calendar-days"></i>Data Output</a
              >
              <a href="/grafikchart-manager"  class="sub-item">
              <i class="fa-solid fa-chart-simple"></i>Grafik Output</a>
            </div>
          </div>
          <!--Menu 3 -->
          <div class="item">
            <a href="{{ route('data-overtime-manager.index') }}"><i class="fa-solid fa-calendar-days"></i>Overtime</a>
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
                <div class="col-6 col-md-4">
                  <label>Departemen</label>
                  <select class="form-select" aria-label="Default select example" name="model" id="modek">
                    <option value="#">-Pilih-</option>
                   <option value="SMT">SMT</option>
                        <option value="BackEnd">BackEnd</option>
                        <option value="COSL">COSL</option>
                        <option value="Halliburton">Halliburton</option>
                        <option value="Class3">Class3</option>
                        <option value="RMA">RMA</option>
                        <option value="HigherAssembly">HigherAssembly</option>
                        <option value="Testing">Testing</option>
                        <option value="WireHarnes">WireHarnes</option>
                        <option value="Eutech">Eutech</option>
                        <option value="EQM">EQM</option>
                        <option value="Packing">Packing</option>
                        <option value="Store">Store</option>
                        <option value="QualityControl">Quality Control</option>
                    </select>
                    </div>
                </div>
            </div>
        </form>
    </br>
    <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
        <table id="" class="table table-striped table-hover mt-3 text-center table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Badge</th>
            <th>Nama</th>
            <th>Model</th>
            <th>Jenis Overtime</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Jumlah Jam</th>
            <th>Status Pengajuan</th>
          </tr>
        </thead>
        <tbody id="data">
          @php
              $no = 1
          @endphp
          @foreach ($dataovertimemanager as $d)
          <tr>
              <td>{{ $no}}</td>
              <td>{{ $d->tanggal }}</td>
              <td>{{ $d->badge }}</td>
              <td>{{ $d->name }}</td>
              <td>{{ $d->model_produk }}-{{$d->work_order}}</td>
              <td>{{ $d->jenis_overtime}}</td>
              <td>{{ $d->jam_mulai }}</td>
              <td>{{ $d->jam_selesai }}</td>
              <td>{{ $d->jumlah_jam}}</td>
              <td>
                @if ($d->deskripsi_overtime == 'Dalam Pengajuan')
                    <button value="{{$d->id}}" class="btn btn-sm btn-success btnconfirm">
                        <i class="fa-solid fa-check"></i>
                    </button>
                    <button value="{{$d->id}}" class="btn btn-sm btn-danger btncancel">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                @elseif ($d->deskripsi_overtime == 'Pengajuan Diterima')
                    Pengajuan Diterima
                @elseif ($d->deskripsi_overtime == 'Pengajuan Ditolak')
                    Pengajuan Ditolak
                @endif
              </td>
          </tr>
              @php
                  $no = $no+1
              @endphp
          @endforeach
        </tbody>
        </table>
    </div>
    </div>
    </div>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
    // jquery for toggle sub menus
        $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
    });
    // pengaturan tanggal
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("fromdate").setAttribute("min", today);

      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
      // jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });
      //jquery for button confrim and cancel
      $(".btnconfirm").click(function () {
        console.log('ini confirm',$(this).val())
        var id = $(this).val();
        $.ajax({
            url: "{{url('/confirmpengajuan')}}",
            method: 'POST',
            data:{id},
            success: function(data){
              if(data == 2){
                alert('Badge Tidak Ditemukan');
              }else if(data == 1){
                alert('Berhasil Menerima Pengajuan')
                location.reload();
              }
            }
        });
      });
      $(".btncancel").click(function () {
        console.log('ini cancel',$(this).val())
        var id = $(this).val();
        $.ajax({
            url: "{{url('/cancelpengajuan')}}",
            method: 'POST',
            data:{id},
            success: function(data){
              alert('Berhasil Menolak Pengajuan')
              location.reload();
            }
        });
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </body>
</html>
