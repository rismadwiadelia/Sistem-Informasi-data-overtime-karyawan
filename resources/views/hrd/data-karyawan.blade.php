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
    <title>Data User</title>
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
          <div class="data-employed">
            <div class="title">
              <h3>DATA USER</h3>
            </div>
            <table
            class="table table-striped table-hover mt-3 text-center table-bordered"
            >
            <br />
            <!-- Button trigger modal -->
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#ModalTambah"
            >
            <i class="fa-solid fa-user-plus"></i>Tambah User
            </button>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Badge</th>
                  <th>Tanggal Join</th>
                  <th>Dept</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if($DataUser->count() > 0 )
                <tr>
              @foreach($DataUser as $User)
                <td>{{ $loop->iteration }}</td>
                <td>{{ $User->name}}</td>
                <td>{{ $User->username}}</td>
                <td>{{ $User->role}}</td>
                <td>{{ $User->badge}}</td>
                <td>{{ $User->tanggal_join}}</td>
                <td>{{ $User->departemen }}</td>
                <td>
                  <button class="btn btn-primary edituser" value="{{$User->id}}">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button class="btn btn-danger deleteuser" value="{{$User->id}}">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td class="text-center" colspan="7">Data Tidak Ditemukan</td>
                </tr>
                @endif
              </tbody>
            </table>

            <!-- Modal -->
            <div
              class="modal fade"
              id="ModalTambah"
              data-bs-backdrop="static"
              data-bs-keyboard="false"
              tabindex="-1"
              aria-labelledby="ModalTambahLabel"
              aria-hidden="true"
            >
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ModalTambahLabel">
                      Form Data User
                    </h1>
                    <button
                      type="button"
                      class="btn-close"
                      data-bs-dismiss="modal"
                      aria-label="Close"
                      id="tutupmodal"
                    ></button>
                  </div>
                  <form action="" method="POST">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Nama Lengkap</label>
                      <input type="text" class="form-control" placeholder="" name="name" id="name">
                      <input type="text" class="form-control" placeholder="" name="id" id="id" hidden>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" placeholder="" name="email" id="email">
                        <input type="text" class="form-control" placeholder="" name="id" id="id" hidden>
                      </div>
                    <div class="mb-3" id="passworduser">
                      <label class="form-label">Password</label>
                      <input type="text" class="form-control" placeholder="" name="password" id="password">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Badge</label>
                      <input type="text" class="form-control" placeholder="" name="badge" id="badge">
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Role</label>
                      <select class="form-select" aria-label="Default select example" name="role" id="role">
                        <option value="operator">Operator</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="manager">Manager</option>
                        <option value="hrd">HRD</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Date Join</label>
                      <input type="date" class="form-control" placeholder="" name="tanggal_join" id="tanggal_join" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Departemen</label>
                      <select class="form-select" aria-label="Default select example" name="departemen" id="departemen">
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
                  </form>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" name="bsimpan" id="bsimpan">
                      Simpan
                    </button>
                    <button type="button" class="btn btn-primary" name="bedit" id="bedit" hidden>
                      Ubah
                    </button>
                    <button
                      type="button"
                      class="btn btn-danger"
                      data-bs-dismiss="modal"
                      id="tutupmodal"
                    >
                      Tutup
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <!--Akhir Modal-->
          </div>
        </div>
      </div>
    </div>
  </body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
      //jquery for toggle sub menus
      $(".sub-btn").click(function () {
        $(this).next(".sub-menu").slideToggle();
        $(this).find(".dropdown").toggleClass("rotate");
      });
        // Pengaturan tanggal
        $(document).ready(function() {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById("tanggal_join").setAttribute("min", today);
        ;
      });
      $('#bsimpan').click(function(){
        var simbol = /[!@#$%^&*(),.?":{}|<>]/;
        var capital = /[A-Z]/;
        var number = /[0-9]/;
        if($('#tanggal_join').val() == ''){
          alert('Date Join Empty!');
          return false;
        }
        var password = $('#password').val()
        if(password.length < 8){
            alert("Masukan Password 8 Karakter")
            return false;
        }else if(!simbol.test(password)){
            alert("Masukan Simbol Pada Password")
            return false;
        }else if(!capital.test(password)){
            alert("Masukan Huruf Kapital Pada Password")
            return false;
        }else if(!number.test(password)){
            alert("Masukan Angka Pada Password")
            return false;
        }
        var name = $('#name').val();
        if($('#name').val() == ''){
          alert('Masukan Nama Lengkap!');
          return false;
        }
        var email = $('#email').val();
        if($('#email').val() == ''){
          alert('Masukan Email Karyawan!');
          return false;
        }
        var badge = $('#badge').val();
        if($('#badge').val() == ''){
          alert('Masukan Badge Karyawan!');
          return false;
        }
        var tanggal_join = $('#tanggal_join').val();
        if($('#tanggal_join').val() == ''){
          alert('Masukan Tanggal Join Karyawan!');
          return false;
        }
        var role = $('#role').val();
        var departemen = $('#departemen').val();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({

          url: "{{url('/checkuserbadge')}}",
          method: 'POST',

          data:
              {
                  badge,
              },
          success: function(data){
            if(data == 1){
              alert('Badge Sudah Dipakai')
              return false;
            }else{
              $.ajax({
                url: "{{url('/saveuser')}}",
                method: 'POST',
                data:
                    {
                        name,
                        email,
                        password,
                        badge,
                        tanggal_join,
                        role,
                        departemen,
                    },
                success: function(data){
                  if(data == '1'){
                    alert('Data Berhasil Disimpan')
                    location.reload();
                  }else if(data == '0'){
                    alert('Username Sudah Ada !')
                    return false;
                  }
                }
                });
            }
          }
          });
      });

      $('.deleteuser').click(function(e){
        e.preventDefault()
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({

          url: "{{url('/deleteuser')}}",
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
              alert('Username Sudah Ada !')
              return false;
            }
          }
          });
      });

      $('.edituser').click(function(e){
            e.preventDefault()
            $('#ModalTambah').modal('show');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{url('/checkuser')}}",
                method: 'POST',
                data: {id : $(this).attr('value')},
                success: function(response){
                  $('#name').val(response.name);
                  $('#email').val(response.email);
                  $('#id').val(response.id);
                  $('#badge').val(response.badge);
                  $('#tanggal_join').val(response.tanggal_join);
                  $('#role').val(response.role);
                  $('#departemen').val(response.departemen);
                  $('#passworduser').attr('hidden',true);
                  $('#bedit').attr('hidden',false);
                  $('#bsimpan').attr('hidden',true);

                },
            });
        });

        $('#bedit').click(function(e){
          e.preventDefault()
          if($('#tanggal_join').val() == ''){
            alert('Date Join Empty!');
            return false;
          }
          var id = $('#id').val();
          var name = $('#name').val();
          var email = $('#email').val();
          var badge = $('#badge').val();
          var tanggal_join = $('#tanggal_join').val();
          var role = $('#role').val();
          var departemen = $('#departemen').val();
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({

            url: "{{url('/edituser')}}",
            method: 'POST',

            data:
                {
                    id,
                    name,
                    email,
                    badge,
                    tanggal_join,
                    role,
                    departemen,
                },
            success: function(response){
              if(response == '1'){
                alert('Data Berhasil Diubah')
                location.reload();
              }else if(response == '0'){
                alert('Username Sudah Ada !')
                return false;
              }
            }
            });
        });

      document.addEventListener('DOMContentLoaded', (event) => {
        document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(button => {
          button.addEventListener('click', function (e) {
            $('#bedit').attr('hidden',true);
            $('#bsimpan').attr('hidden',false);
            $('#passworduser').attr('hidden',false);
            $('#name').val('');
            $('#email').val('');
            $('#id').val('');
            $('#badge').val('');
            $('#tanggal_join').val('');
            $('#role option:first').prop('selected', true);
            $('#departemen option:first').prop('selected', true);
          });
        });
      });


    </script>
  </body>
</html>
