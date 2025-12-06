<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?> - Himpunan Mahasiswa Komputer dan Akuntansi</title>
  <link rel="stylesheet" href="/assets/css/main/app.css">
  <link rel="stylesheet" href="/assets/css/pages/login.css">
  <style>
    body {
      background: url(/assets/images/<?= $profile['hero'] ?>) center;
      background-size: cover;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row vh-100 justify-content-center align-items-center m-0">
      <div class="col-md-7 col-lg-5 col-10">
        <div class="card mb-0">
          <div class="card-body text-center">
            <a href="/"
              ><img
                src="/assets/images/<?= $profile['logo'] ?>"
                alt="Logo HAMKA"
                class="w-25"
            /></a>
            <p class="my-3 fs-5">HAMKA</span></p>
            <form action="<?= url_to('AuthController::login') ?>" method="POST">
              <?= csrf_field() ?>
              <div class="form-group position-relative has-icon-left mb-3">
                <input
                  type="text"
                  class="form-control <?= isset($error) ? 'is-invalid' : '' ?>"
                  name="username"
                  placeholder="Username"
                  value="<?= old('username') ?>"
                  <?= !old('username') ? 'autofocus' : '' ?>
                />
                <div class="form-control-icon">
                  <i class="bi bi-person"></i>
                </div>
              </div>
              <div class="form-group position-relative has-icon-left mb-3">
                <input
                  type="password"
                  class="form-control <?= isset($error) ? 'is-invalid' : '' ?>"
                  name="password"
                  placeholder="Password"
                  autofocus
                />
                <div class="invalid-feedback text-center mt-2"><?= $error ?? '' ?></div>
                <div class="form-control-icon">
                  <i class="bi bi-shield-lock"></i>
                </div>
              </div>
              <button class="btn btn-primary btn-block w-25 shadow-lg mt-3">Login</button>
            </form>
            <!-- <div class="text-center mt-4 text-lg fs-6">
              <p><a class="font-bold" href="/lupa-password">Lupa Password?</a></p>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    sessionStorage.clear();
  </script>
</body>

</html>