<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
	<link rel="stylesheet" href="/assets/extensions/simple-datatables/style.css" />
  <link rel="stylesheet" href="/assets/css/pages/simple-datatables.css" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-heading">
  <h3>Kepengurusan</h3>
</div>
<div class="page-content" data-status="<?= session()->getFlashdata('status') ?>">
  <section class="section">
    <div class="row">
      <div class="col">
        <div class="card">
          <div class="card-content">
            <div class="card-header d-flex justify-content-between">
              <h4 class="card-title">Kepengurusan</h4>
              <a
                href="<?= url_to('ManagementController::new') ?>"
                class="btn btn-primary btn-sm"
                data-bs-toggle="tooltip"
                data-bs-title="Tambah Pengurus"
                data-status="<?= session()->getFlashdata('status') ?>"
              >
                <i class="bi bi-person-plus-fill"></i>
              </a>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-lg" id="table1">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Nama</th>
                      <th>Jabatan</th>
                      <th>Periode</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($managements as $i => $management): ?>
                      <tr>
                        <td><?= ++$i ?></td>
                        <td><?= $management['member'] ?></td>
                        <td>
                          <?= $management['position'] . " " . $management['department'] ?? '' ?>
                        </td>
                        <td><?= $management['period'] ?></td>
                        <td>
                          <a
                            href="<?= url_to('ManagementController::edit', $management['id']) ?>"
                            class="badge bg-primary"
                            data-bs-toggle="tooltip"
                            data-bs-title="Edit"
                          >
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form
                            action="<?= url_to('ManagementController::delete', $management['id']) ?>"
                            method="post"
                            class="d-inline delete"
                          >
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                              class="badge bg-danger border-0"
                              data-bs-toggle="tooltip"
                              data-bs-title="Hapus"
                            >
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach ?>
                  </tbody>
                </table>
              </div>
            </div>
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
  <script src="/assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
	<script src="/assets/js/pages/simple-datatables.js"></script>
  <script>
    const deleteButtons = document.querySelectorAll(".delete");
    deleteButtons.forEach((button) => {
      button.addEventListener("submit", function (e) {
        e.preventDefault();
        Swal.fire({
          title: "Apakah anda yakin?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#435ebe",
          cancelButtonColor: "#7c8db5",
          confirmButtonText: "Ya, Hapus",
          cancelButtonText: "Batal",
        }).then((result) => {
          if (result.isConfirmed) {
            e.target.submit();
          }
        });
      });
    });
  </script>
<?= $this->endSection() ?>