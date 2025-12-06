<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('RegistrationController::index') ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        data-status="<?= session()->getFlashdata('status') ?>"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Pendaftaran
    </h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-md-3">
        <div class="card">
          <div class="card-content">
            <img
              src="/data/photos/<?= $registrar['photo'] ?>"
              class="card-img-top img-fluid"
              alt="Photo"
              onerror="this.onerror=null;this.src='/assets/images/default.png'"
            />
            <div class="card-body">
              <h5 class="card-title"><?= $registrar['name'] ?></h5>
              <p class="card-text mb-1">
                <span
                  class="badge <?= match ($registrar['status']) { 'Review' => 'bg-primary', 'Diterima' => 'bg-success', 'Tidak Diterima' => 'bg-danger', } ?>"
                >
                  <?= $registrar['status'] ?>
                </span>
                <span class="d-block mt-3">Sertifikat :</span>
              </p>
              <a href="/data/certificates/<?= $registrar['moriest'] ?>" target="_blank"
                >MORIEST</a
              >
              <a
                href="/data/certificates/<?= $registrar['amt'] ?>"
                class="d-block"
                target="_blank"
                >AMT</a
              >
              <a href="/data/certificates/<?= $registrar['lkm'] ?>" target="_blank">LKM</a>
              <?php if ($registrar['status'] == 'Review'): ?>
                <h5 class="mt-3 mb-2">Seleksi</h5>
                <a
                  href="/dashboard/pendaftaran/seleksi?id=<?= $registrar['id'] ?>&status=1"
                  class="btn btn-success btn-sm mt-md-1 selection"
                  >Terima</a
                >
                <a
                  href="/dashboard/pendaftaran/seleksi?id=<?= $registrar['id'] ?>&status=0"
                  class="btn btn-danger btn-sm mt-md-1 selection"
                  >Tolak</a
                >
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-9">
        <div class="card">
          <div class="card-header d-flex justify-content-between">
            <h4>Data Pendaftar</h4>
            <a
              href="<?= url_to('RegistrationController::edit', $registrar['id']) ?>"
              class="btn btn-primary btn-sm"
              data-bs-toggle="tooltip"
              data-bs-title="Edit"
              ><i class="bi bi-pencil"></i
            ></a>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-borderless">
                <tr>
                  <td>NIM</td>
                  <td>:</td>
                  <td><?= $registrar['nim'] ?></td>
                </tr>
                <tr>
                  <td>Nama</td>
                  <td>:</td>
                  <td><?= $registrar['name'] ?></td>
                </tr>
                <tr>
                  <td>Kelas</td>
                  <td>:</td>
                  <td><?= $registrar['class'] ?></td>
                </tr>
                <tr>
                  <td>Jurusan</td>
                  <td>:</td>
                  <td><?= $registrar['majors'] ?></td>
                </tr>
                <tr>
                  <td>Jenis Kelamin</td>
                  <td>:</td>
                  <td><?= $registrar['gender'] ?></td>
                </tr>
                <tr>
                  <td>Tempat, Tanggal Lahir</td>
                  <td style="vertical-align: middle">:</td>
                  <td>
                    <?= $registrar['birthplace'] ?>,
                    <?= date('d-m-Y', strtotime($registrar['birthday'])) ?>
                  </td>
                </tr>
                <tr>
                  <td>Alamat</td>
                  <td>:</td>
                  <td><?= $registrar['address'] ?></td>
                </tr>
                <tr>
                  <td>No. Telepon</td>
                  <td>:</td>
                  <td><?= $registrar['phone'] ?></td>
                </tr>
                <tr>
                  <td>Email</td>
                  <td>:</td>
                  <td><?= $registrar['email'] ?></td>
                </tr>
                <tr>
                  <td>Bakat</td>
                  <td>:</td>
                  <td><?= $registrar['talent'] ?></td>
                </tr>
                <tr>
                  <td>Alasan</td>
                  <td>:</td>
                  <td><?= $registrar['reason'] ?></td>
                </tr>
                <tr>
                  <td>Minat Departemen</td>
                  <td style="vertical-align: middle">:</td>
                  <td><?= $registrar['department_name'] ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="/assets/js/pages/swal-flash.js"></script>
  <script src="/assets/js/pages/registration-show.js"></script>
<?= $this->endSection() ?>