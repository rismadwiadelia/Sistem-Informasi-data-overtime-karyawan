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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <h3>Grafik Output</h3>
              </div>
              <div class="form-group">
                <form>
                  <div class="row">
                    <div class="col-6 col-md-4">
                      <label>Tanggal</label>
                      <input type="date" id="fromdate" class="form-control" />
                    </div>
                    <div class="col-6 col-md-4">
                      <label>Departemen</label>
                      <select class="form-select" aria-label="Default select example" name="departemen" id="departemen">
                        <option value="">-Pilih-</option>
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
                        <div class="col-6 col-md-4">
                            <label>Model</label>
                            <select class="form-select" aria-label="Default select example" name="model" id="model">
                              <option value="">-Pilih-</option>
                              @foreach ($model_produk as $produk)
                                  <option value="{{ $produk->id }}">{{ $produk->model_produk }}</option>
                              @endforeach
                              </select>
                        </div>
                    </div>
                </div>
            </form>
        </br>
        <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
              <br />
              <div style="width:60%; margin: auto;">
                <canvas id="myChart"></canvas>
              </div>
                <div class="form-group">
    </div>
    </div>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
      let myChart = null;
      $(document).ready(function () {
        function createChart(labels, datasets) {
          const ctx = document.getElementById('myChart').getContext('2d');
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: datasets
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        }

        $.ajax({
          url: '/getalldataoutput',
          method: 'GET',
          dataType: 'json',
          success: function (response) {
            const labels = response.labels;
            const datasets = [
              {
                label: 'Qty Job',
                data: response.qty_job,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
              },
              {
                label: 'Qty On Progress',
                data: response.qty_onprogress,
                backgroundColor: 'rgba(255, 159, 64, 0.2)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
              }
            ];

            createOrUpdateChart(labels, datasets);
          },
          error: function (xhr, status, error) {
            console.error('Error fetching data:', error);
          }
        });
      });


      // Inisialisasi chart
      $('#tampilkan').on('click', function(){
        if($('#fromdate').val() == ''){
          alert('Mohon Isi Tanggal')
          return false;
        }
        var fromdate = $('#fromdate').val()
        var departemen = $('#departemen').val()
        var model = $('#model').val()
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
          url: "{{url('/tampilkangrafik')}}",
          method: 'POST',
          data:
              {
                  fromdate,
                  departemen,
                  model,
              },
          success: function(response){
            const labels = response.labels;
            const datasets = [
              {
                label: 'Qty Job',
                data: response.qty_job,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
              },
              {
                label: 'Qty On Progress',
                data: response.qty_onprogress,
                backgroundColor: 'rgba(255, 159, 64, 0.2)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
              }
            ];

            createOrUpdateChart(labels, datasets);
          }
        });
      })

      function createOrUpdateChart(labels, datasets) {
        const ctx = document.getElementById('myChart').getContext('2d');
        console.log(myChart);

        if (myChart !== null) {
          myChart.destroy();
      }
      myChart = new Chart(ctx, {
          type: 'bar',
          data: {
              labels: labels,
              datasets: datasets
          },
          options: {
              responsive: true,
              scales: {
                  y: {
                      beginAtZero: true
                  }
              }
          }
      });
    }

      // const myChart = new Chart(
      //   document.getElementById('myChart'),
      // );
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
        if($('#nama_produk').val() == '' || $('#jenis_produk').val() == '#' || $('#jenis_produk').val() == '' || $('#model_produk').val() == '' || $('#work_order').val() == ''){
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
          console.log('eaaa')
          if($('#nama_produk').val() == '' || $('#jenis_produk').val() == '#' || $('#jenis_produk').val() == '' || $('#model_produk').val() == '' || $('#work_order').val() == ''){
            alert('Mohon Mengisi Data yang Kosong ');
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
