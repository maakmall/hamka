<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
  <link rel="stylesheet" href="/assets/extensions/simple-datatables/style.css" />
  <link rel="stylesheet" href="/assets/css/pages/simple-datatables.css" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="page-heading d-flex justify-content-between align-items-center">
    <h3 class="d-flex justify-content-center">
      Pendaftaran
      <a
        href="<?= url_to('RecruitmentController::index') ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Open Recruitment"
        class="ms-3 fs-4"
      >
        <i class="bi bi-calendar-check"></i>
      </a>
    </h3>

    <span
      class="badge <?= $status === 'Dibuka' ? 'bg-success' : 'bg-danger' ?> badge-sm ms-2"
    >
      Pendaftaran
      <?= $status ?>
    </span>
  </div>

  <div class="page-content">
    <section class="section">
      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <h4 class="card-title">Pendaftar</h4>
          <a
            href="<?= url_to('RegistrationController::new') ?>"
            class="btn btn-primary btn-sm"
            data-bs-toggle="tooltip"
            data-bs-title="Tambah"
            data-status="<?= session()->getFlashdata('status') ?>"
          >
            <i class="bi bi-person-plus-fill"></i>
          </a>
        </div>
        <div class="card-body">
          <table class="table table-lg" id="table1">
            <thead>
              <tr>
                <th>No&nbsp;&nbsp;&nbsp;</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Minat Departemen</th>
                <th>Status</th>
                <th data-sortable="false">Seleksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($registrars as $i => $registrar): ?>
                <tr>
                  <td><?= ++$i ?></td>
                  <td><?= $registrar['name'] ?></td>
                  <td><?= $registrar['class'] ?></td>
                  <td><?= $registrar['interested_department'] ?></td>
                  <td>
                    <span
                      class="badge <?= match ($registrar['status']) { 'Review' => 'bg-primary', 'Diterima' => 'bg-success', 'Tidak Diterima' => 'bg-danger', } ?>"
                    >
                      <?= $registrar['status'] ?>
                    </span>
                  </td>
                  <td class="text-center">
                    <a
                      href="<?= url_to('RegistrationController::show', $registrar['id']) ?>"
                      data-bs-toggle="tooltip"
                      data-bs-title="Seleksi"
                      ><i class="bi bi-eye"></i
                    ></a>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="/assets/js/pages/swal-flash.js"></script>
  <script src="/assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
  <script src="/assets/js/pages/simple-datatables.js"></script>
<?= $this->endSection() ?>
