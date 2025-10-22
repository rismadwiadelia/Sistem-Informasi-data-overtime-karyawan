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
    <title>Data Output Karyawan</title>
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
            <a href="/grafikchart"
              ><i class="fas fa-desktop"></i>Dashboard</a
            >
          </div>
          <div class="item">
            <a href="/admin/supervisor"
              ><i class="fas fa-desktop"></i>Data Produk</a
            >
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
                <h3>DATA OUTPUT</h3>
              </div>
              <br />
               <!-- Button trigger modal -->
               <div class="form-group">
                <form>
                  <div class="row">
                    <div class="col">
                      <label>Dari Tanggal</label>
                      <input type="date" id="fromdate" class="form-control" />
                    </div>
                    <div class="col">
                      <label>Sampai Tanggal</label>
                      <input type="date" id="todate" class="form-control" />
                    </div>
                    <div class="col">
                      <label>Model</label>
                      <br>
                      <select class="form-select" aria-label="Default select example" name="model" id="model">
                        <option value="">-Pilih-</option>
                        @foreach ($model_produk as $item)
                            <option value="{{ $item->id }}">{{ ucfirst($item->model_produk) }}-{{$item->work_order}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </form>
              </div>
              <br />
              <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
        <table id="tableOvertime" class="table table-striped table-hover mt-3 text-center table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Badge</th>
            <th>Nama</th>
            <th>Model</th>
            <th>Work Order</th>
            <th>Jenis Pekerjaan</th>
            <th>Output</th>
          </tr>
        </thead>
        <tbody id="data">
          @php
              $no = 1
          @endphp
          @foreach ($dataoutput as $d)
          <tr>
              <td>{{ $no}}</td>
              <td>{{ $d->tanggal }}</td>
              <td>{{ $d->badge }}</td>
              <td>{{ $d->nama }}</td>
              <td>{{ $d->model_produk }}</td>
              <td>{{ $d->work_order }}</td>
              <td>{{ $d->jenis_pekerjaan }}</td>
              <td>{{ $d->jumlah_output }}</td>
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
       $(document).ready(function() {
        var today = new Date().toISOString().split('T')[0];
        $('#fromdate').val(today);
        $('#todate').val(today);
      });
      //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });
      $('#tampilkan').click(function (){
        var fromdate = $('#fromdate').val()
        var todate = $('#todate').val()
        var model = $('#model').val()
        console.log(fromdate,todate,model)
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({

          url: "{{url('/filteroutputsupervisor')}}",
          method: 'POST',

          data:
              {
                fromdate,
                todate,
                model,
              },
          success: function(data){
            $('#tableOvertime tbody').remove();
            var tbody = $('<tbody></tbody>');
            var no = 1
            $.each(data, function(index, item) {
                var row = $('<tr></tr>');
                row.append($('<td></td>').text(no));
                row.append($('<td></td>').text(item.tanggal));
                row.append($('<td></td>').text(item.badge));
                row.append($('<td></td>').text(item.nama));
                row.append($('<td></td>').text(item.nama_produk));
                row.append($('<td></td>').text(item.jenis_pekerjaan));
                row.append($('<td></td>').text(item.jumlah_output));
                tbody.append(row);
                no = no +1
            });

            $('#tableOvertime').append(tbody);

          }
        });
      })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </body>
</html>
