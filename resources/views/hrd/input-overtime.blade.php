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
    <title>Input Pengaturan Overtime</title>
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
        <!-- menu1 -->
        <div class="item">
          <a href="/admin/hrd"
            ><i class="fas fa-desktop"></i>Dashboard</a
          >
        </div>
        <!--Menu 2-->
        <div class="item">
          <a href="{{ route('data-karyawan.index') }}"
            ><i class="fa-solid fa-users-rectangle"></i>Data User</a
          >
        </div>
        <!--Menu 3 -->
        <div class="item">
          <a class="sub-btn"
            ><i class="fa-solid fa-clock"></i>Overtime
            <i class="fas fa-angle-right dropdown"></i
          ></a>
           <div class="sub-menu">
            <a href="{{ route('data-overtime.index') }}" class="sub-item"
              ><i class="fa-solid fa-calendar-days"></i>Data Overtime</a
            >
            <a href="{{ route('input-overtime.index') }}" class="sub-item">
              <i class="fa-solid fa-chart-simple"></i>Pengaturan Upah</a
            >
            <a href="{{ route('upah-overtime.index') }}" class="sub-item"
              ><i class="fa-solid fa-money-check-dollar"></i>Upah Overtime</a
            >
          </div>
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
              <h3>Pengaturan Upah Overtime</h3>
            </div>
            <br />
            <div class="form-group"></div>
        <table class="table table-striped table-hover mt-3 text-center table-bordered" id="pengaturanOvertime">
          <thead>
            <tr>
              <th>No</th>
              <th>Jenis Overtime</th>
              <th>Upah overtime / jam</th>
              <th>Aksi</th>
            </tr>
          </thead>
              <tbody id="data">
                @php
                    $no = 1
                @endphp
                @foreach ($PengaturanUpah as $d)
                <tr>
                    <td>{{ $no}}</td>
                    <td>{{ $d->jenis_overtime }}</td>
                    <td>Rp {{ number_format($d->upah_overtime, 2, ',', '.') }}</td>
                    <td>
                        <button type="button" class="btn btn-primary" value="{{ $d->id }}" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                          <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                      </td>
                </tr>
                    @php
                        $no = $no+1
                    @endphp
                @endforeach
              </tbody>
        </table>
        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Upah Overtime</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
            <div class="modal-body">
                <form action="" method="POST">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Masukan Upah Overtime</label>
                      <input type="text" class="form-control" placeholder="" name="" id="upahovertime">
                      <input type="text" class="form-control" placeholder="" name="idupah" id="idupah" hidden>
                    </div>
                  </form>
        </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn btn-primary" id="simpan">Simpan</button>
            </div>
        </div>
    </div>
  </div>
  <!--Akhir Modal-->
      </div>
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
        function formatNumber(value) {
            return value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function unformatNumber(value) {
            return value.replace(/\./g, '');
        }

        $('#upahovertime').on('input', function() {
            var value = $(this).val();
            var numericValue = value.replace(/[^0-9]/g, '');
            $(this).val(numericValue);
            var input = $(this).val();
            var unformattedValue = unformatNumber(input);
            var formattedValue = formatNumber(unformattedValue);
            $(this).val(formattedValue);
        });
        $("#simpan").click(function () {
            var id = $('#idupah').val()
            var upah = unformatNumber($('#upahovertime').val())
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({

            url: "{{url('/editupahovertimeinput')}}",
            method: 'POST',

            data:
                {
                    upah,
                    id,
                },
            success: function(data){
                if(data == '1'){
                    alert('Upah Berhasil Diubah');
                    location.reload();
                }
            }
            });
        });
        $('#staticBackdrop').on('show.bs.modal', function(event) {
            // Get the button that triggered the modal
            var button = $(event.relatedTarget);
            // Extract value from button
            var value = button.val();
            // Set the value into the modal's input fields
            $('#idupah').val(value);
        });
    </script>
  </body>
</html>
