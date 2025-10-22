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
    <title>Data Overtime</title>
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
              <a href="{{ route('upah-overtime-karyawan.index') }}"  class="sub-item">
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
            <br />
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
                </div>
              </form>
            </div>
            <br />
            <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
        <table id="tableOvertime" class="table table-striped table-hover mt-3 text-center table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Badge</th>
              <th>Departemen</th>
              <th>Tanggal</th>
              <th>Jam Mulai</th>
              <th>Jam Selesai</th>
              <th>Jenis Overtime</th>
              <th>Jumlah jam</th>
            </tr>
          </thead>
          <tbody id="data">
            @php
                $no = 1
            @endphp
            @foreach ($dataOvertime as $d)
            <tr>
                <td>{{ $no}}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->badge }}</td>
                <td>{{ $d->departemen }}</td>
                <td>{{ $d->tanggal }}</td>
                <td>{{ $d->jam_mulai }}</td>
                <td>{{ $d->jam_selesai }}</td>
                <td>{{ $d->jenis_overtime}}</td>
                <td>{{ $d->jumlah_jam}}</td>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
      //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });
      $('#tampilkan').click(function (){
        var fromdate = $('#fromdate').val()
        var todate = $('#todate').val()
        var departemen = $('#departemen').val()
        if(todate == '' && fromdate != '' || fromdate == '' && todate != ''){
          alert('Masukkan Tanggal');
          return false;
        }
        console.log(fromdate,todate,departemen)
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({

          url: "{{url('/filterovertime')}}",
          method: 'POST',

          data:
              {
                fromdate,
                todate,
                departemen,
              },
          success: function(data){
            $('#tableOvertime tbody').remove();
            var tbody = $('<tbody></tbody>');
            var no = 1
            $.each(data, function(index, item) {
                var row = $('<tr></tr>');
                row.append($('<td></td>').text(no));
                row.append($('<td></td>').text(item.name));
                row.append($('<td></td>').text(item.badge));
                row.append($('<td></td>').text(item.departemen));
                row.append($('<td></td>').text(item.tanggal));
                row.append($('<td></td>').text(item.jam_mulai));
                row.append($('<td></td>').text(item.jam_selesai));
                row.append($('<td></td>').text(item.jenis_overtime));
                row.append($('<td></td>').text(item.jumlah_jam));
                tbody.append(row);
                no = no +1
            });

            $('#tableOvertime').append(tbody);

          }
        });
      })
    </script>
  </body>
</html>
