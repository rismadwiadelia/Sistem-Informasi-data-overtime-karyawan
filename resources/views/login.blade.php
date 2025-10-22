<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="/css/login.css" />
    <!--Bootstrap CSS-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
  </head>
  <body>
    <div class="split-screen">
      <div class="left">
        <section class="copy">
            <h2>Website Overtime Karyawan</h2>
            <h4>PT. Surya Teknologi Batam</h4>
        </section>
      </div>
      <div class="right">
          <form action="" method="POST">
              @csrf
              <section class="copy">
                <h4>Login</h4>
                </section>
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $item)
                        <li>
                            {{$item}}
                            @endforeach
                        </li>
                    </ul>
                </div>
                @endif
          <div class="input-container username">
            <label for="username">Username</label>
            <input id="username" value="{{ old('username')}}" name="username" type="text" />
          </div>
          <div class="input-container password" style="position: relative;">
  <label for="password">Password</label>
  <input id="password" name="password" type="password" style="padding-right: 40px;" />
  <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
</div>
          <button class="login-btn" type="submit">Login</button>
        </form>
      </div>
    </div>
     {{-- Script untuk toggle password --}}
    <script>
     const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
    const isPassword = password.type === 'password';
    password.type = isPassword ? 'text' : 'password';

    // Ganti ikon
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
  });
</script>
  </body>
</html>
