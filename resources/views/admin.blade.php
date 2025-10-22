<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Dashboard</title>
    <!--CSS File-->
    <link rel="stylesheet" href="/css/dashboard.css"/>
    <!--icon style-->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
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
          <a href="/admin/hrd"><i class="fas fa-desktop"></i>Dashboard</a>
        </div>
        <!--Menu 2-->
        <div class="item">
          <a href="{{ route('data-karyawan.index') }}">
            <i class="fa-solid fa-users-rectangle"></i>Data User</a
          >
        </div>
        <!--Menu 4 -->
        <div class="item">
          <a class="sub-btn"
            ><i class="fa-solid fa-clock"></i>Overtime
            <i class="fas fa-angle-right dropdown"></i
          ></a>
          <div class="sub-menu">
            <a href="{{ route('data-overtime.index') }}" class="sub-item"
              ><i class="fa-solid fa-calendar-days"></i>Data Overtime</a
            >
            <a href="{{ route('input-overtime.index') }}"  class="sub-item">
            <i class="fa-solid fa-chart-simple"></i>Pengaturan Upah</a>
            <a href="{{ route('upah-overtime.index') }}" class="sub-item"
            ><i class="fa-solid fa-money-check-dollar"></i>Upah Overtime</a
          >
          </div>
        </div>
        <!--Menu 5-->
        <div class="item">
          <a href="/logout"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="header">
        <div class="nav">
          {{-- <div class="search">
            <input type="text" placeholder="Search.." />
            <button type="submit">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </div> --}}
        </div>
      </div>
      <div class="content">
        <div class="cards">
          <div class="card">
            <div class="box">
              <h1>{{$operatorCount}}</h1>
              <h3>Operator</h3>
            </div>
            <div class="icon-case">
              <h1><i class="fa-solid fa-users"></i></h1>
            </div>
          </div>
          <div class="card">
            <div class="box">
              <h1>{{$supervisorCount}}</h1>
              <h3>Supervisor</h3>
            </div>
            <div class="icon-case">
              <h1><i class="fa-solid fa-user-group"></i></h1>
            </div>
          </div>
          <div class="card">
            <div class="box">
              <h1>{{$hrdCount}}</h1>
              <h3>HRD</h3>
            </div>
            <div class="icon-case">
              <h1><i class="fa-solid fa-user-tie"></i></h1>
            </div>
          </div>
          <div class="card">
            <div class="box">
              <h1>{{$managerCount}}</h1>
              <h3>Manager</h3>
            </div>
            <div class="icon-case">
              <h1><i class="fa-solid fa-user-tie"></i></h1>
            </div>
          </div>
        </div>
        <div class="content-2">
          <div class="new-employed">
            <div class="title">
              <h3>New User</h3>
            </div>
            <table>
              <tr>
                <th>Nama</th>
                <th>Badge</th>
                <th>Tanggal Join</th>
                <th>Departemen</th>
                <th>Role</th>
              </tr>
              @foreach ($users as $user)
              <tr>
                <td>{{$user->name}}</td>
                <td>{{$user->badge}}</td>
                <td>{{$user->tanggal_join}}</td>
                <td>{{$user->departemen}}</td>
                <td>{{$user->role}}</td>
              </tr>
              @endforeach
            </table>
          </div>
          {{-- <div class="departemen">
            <div class="title">
              <h3>Departmen</h3>
            </div>
            <table>
              <tr>
                <th>Departemen</th>
                <th>Operator</th>
                <th>Staff</th>
              </tr>
            </table>
          </div> --}}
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
    </script>
  </body>
</html>
