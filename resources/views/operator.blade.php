@php
    $start = substr(Carbon\Carbon::now('GMT+7')->format('Y-m-d'),0,-2) . "01";
    $now = Carbon\Carbon::now('GMT+7')->format('Y-m-d');
@endphp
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
    <link
      href="https://fonts.googleapis.com/css?family=Poppins"
      rel="stylesheet"
    />
    <!--Link css-->
    <link rel="stylesheet" href="/css/dashboard.css"/>
    <title>Data Output</title>
  </head>
  <body>
    <div class="side-bar">
      <!--header section-->
      <header>
         <!--foto-->
         <img src="{{ url('../image/user.png.png') }}" alt="">
        <!--Nama &badge-->
        <h4>{{ auth()->user()->name}}</h4>
        <h4>{{ auth()->user()->badge}}</h4>
      </header>
      <!-- Menu Item -->
      <div class="menu">
        <!-- Menu 1 -->
        <div class="item">
          <a href="/admin/operator"><i class="fa-solid fa-chart-simple"></i>Data Output</a>
        </div>
        <!--Menu 2 -->
        <div class="item">
          <a class="sub-btn"
            ><i class="fa-solid fa-clock"></i>Overtime
            <i class="fas fa-angle-right dropdown"></i
          ></a>
          <div class="sub-menu">
            <a href="{{ route('jadwal-overtime-karyawan.index') }}" class="sub-item">
              <i class="fa-solid fa-calendar-days"></i>Jadwal Overtime</a
            >
            <a href="{{ route('upah-overtime-karyawan.index') }}" class="sub-item">
              <i class="fa-solid fa-money-check-dollar"></i>Upah Overtime</a
            >
          </div>
        </div>
        <!--Menu 3-->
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
          <div class="data-employed">
            <div class="title">
                <h3>DATA OUTPUT</h3>
            </div>
            <br />
            <!-- Button trigger modal -->
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#modalTambah"
            >
            <i class="fa-solid fa-user-plus"></i>Tambah Output
            </button>
        <table class="table table-striped table-hover mt-3 text-center table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Tanggal</th>
              <th>Model</th>
              <th>Work Order</th>
              <th>Jenis Pekerjaan</th>
              <th>Jumlah Output</th>
              <th>Catatan</th>
              <th>Qty Job</th>
              <th>Qty On Progress</th>
            </tr>
          </thead>
          <!-- Error-->
          <tbody id="data">
            @php
                $no = 1
            @endphp
            @foreach ($operator as $d)
            <tr>
                <td>{{ $no}}</td>
                <td>{{ $d->tanggal }}</td>
                <td>{{ $d->model_produk }}</td>
                <td>{{ $d->work_order }}</td>
                <td>{{ $d->jenis_pekerjaan }}</td>
                <td>{{ $d->jumlah_output }}</td>
                <td>{{ $d->catatan }}</td>
                <td>{{ $d->qty_job }}</td>
                <td>{{ $d->qty_onprogress }}</td>
            </tr>
                @php
                    $no = $no+1
                @endphp
            @endforeach
          </tbody>
        </table>

  <!-- Modal -->
  <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="ModalTambahLabel">Form Output</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="" method="POST">
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Tanggal</label>
                  <input type="date" class="form-control" placeholder="" name="date" id="date" value="{{$now}}">
                </div>
                <div class="mb-3">
                <label for="produk" class="form-label">Pilih Model Produk</label>
                <select name="model_produk" id="model_produk" class="form-select" required>
                    @foreach ($model_produk as $produk)
                        <option value="{{ $produk->id }}">{{ $produk->model_produk }}</option>
                    @endforeach
                </select>
            </div>
                <div class="mb-3">
                  <label class="form-label">Work Order</label>
                  <input type="text" class="form-control" placeholder="" value="{{$default_workorder}}" name="work_order" id="work_order">
                </div>
                <div class="mb-3" id="#">
                  <label class="form-label">Jenis Pekerjaan</label>
                  <select class="form-select" aria-label="Default select example" name="jenis_pekerjaan" id="jenis_pekerjaan">
                    <option value="Solder">Solder</option>
                    <option value="Prepare Material">Prepare Material</option>
                    <option value="Assembly">Assembly</option>
                    <option value="Testing">Testing</option>
                    <option value="Labeling">Labeling</option>
                    <option value="Cleaning">Cleaning</option>
                    <option value="Visual">Visual</option>
                    <option value="Packing">Packing</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Jumlah Output</label>
                  <input type="text" class="form-control" placeholder="" name="jumlah_output" id="jumlah_output">
                </div>
                <div class="mb-3">
                  <label class="form-label">Catatan</label>
                  <input type="text" class="form-control" placeholder="" name="catatan" id="catatan">
                </div>
                <div class="mb-3">
                  <label class="form-label">Qty Job</label>
                  <input type="number" class="form-control" placeholder="" name="qty_job" id="qty_job">
                </div>
                <div class="mb-3">
                  <label class="form-label">Qty On Progress</label>
                  <input type="number" class="form-control" placeholder="" name="qty_onprogress" id="qty_onprogress">
                </div>
              </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" id="btn-simpan" class="btn btn-primary">Simpan</button>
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
    // Ambil tanggal hari ini dalam format YYYY-MM-DD
        const today = new Date().toISOString().split('T')[0];
        document.getElementById("date").setAttribute("min", today);

    //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });

      let isChanging = false;

      $('#model_produk').on('change', function (){
          if(isChanging) return;  // prevent recursion
          isChanging = true;

          var model_produk = $('#model_produk').val();
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({
            url: "{{url('/getworkorder')}}",
            method: 'POST',
            data: { model_produk },
            success: function(data){
              $('#work_order').val(data);
              isChanging = false;
            },
            error: function(){
              isChanging = false;
            }
          });
      });

      $('#btn-simpan').click(function (){
        var tanggal = $('#date').val()
        var model_produk = $('#model_produk').val()
        var jenis_pekerjaan = $('#jenis_pekerjaan').val()
        var jumlah_output = $('#jumlah_output').val()
        var catatan = $('#catatan').val()
        var qty_job = $('#qty_job').val()
        var work_order = $('#work_order').val()
        var qty_onprogress = $('#qty_onprogress').val()
        if(jumlah_output == ''){
          alert('Mohon Isi Jumlah Output');
          return false
        }
        if(qty_job == ''){
          alert('Mohon Isi qty job');
          return false
        }
        if(qty_job == ''){
          alert('Mohon Isi qty onprogress');
          return false
        }
        console.log(jenis_pekerjaan)
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
          url: "{{url('/saveoutput')}}",
          method: 'POST',
          data:
              {
                  tanggal,
                  model_produk,
                  work_order,
                  jenis_pekerjaan,
                  jumlah_output,
                  catatan,
                  qty_job,
                  qty_onprogress,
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

      })
    </script>
  </body>
</html>

