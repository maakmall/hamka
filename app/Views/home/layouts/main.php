<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $title ?></title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="/assets/extensions/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

  <!-- Main CSS File -->
  <link href="/assets/css/style.css" rel="stylesheet">
  <style>
    #home {
      width: 100%;
      height: 100vh;
      background: url("/assets/images/<?= $profile['hero'] ?>") center no-repeat;
      background-size: cover;
      position: relative;
    }
  </style>
</head>

<body>
  <?= $this->include('home/layouts/navbar') ?>

  <?= $this->renderSection('content') ?>

  <footer id="footer">
    <div class="container">
      <h3>HAMKA</h3>
      <p>
        Himpunan Mahasiswa Komputer dan Akuntansi <br>
        <a href="https://www.insan-unggul.ac.id">Sekolah Tinggi Teknologi Ilmu Komputer Insan Unggul Cilegon</a>
      </p>
      <div class="social-links">
        <a href="https://www.instagram.com/<?= $profile['instagram'] ?>" class="instagram"
          ><i class="bx bxl-instagram"></i
        ></a>
        <a href="mailto:<?= $profile['email'] ?>" class="google-plus"
          ><i class="bx bxl-gmail"></i
        ></a>
        <a href="https://wa.me/<?= $profile['phone'] ?>" class="google-plus"
          ><i class="bx bxl-whatsapp"></i
        ></a>
      </div>
      <div class="copyright">
        Copyright <strong><span>HAMKA SIU</span></strong>. Built with &hearts; by Departemen Penelitian dan Pengembangan
      </div>
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS -->
  <script src="https://cdn.jsdelivr.net/npm/@srexi/purecounterjs/dist/purecounter_vanilla.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
  <script src="/assets/extensions/glightbox/js/glightbox.min.js"></script>
  <script src="/assets/extensions/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
  <script src="/assets/extensions/waypoints/noframework.waypoints.js"></script>
  <script src="/assets/extensions/php-email-form/validate.js"></script>

  <!-- Main JS File -->
  <script src="/assets/js/main.js"></script>

</body>

</html>