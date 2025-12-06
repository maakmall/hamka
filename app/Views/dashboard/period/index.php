<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3><?= $title ?></h3>
  </div>
  <div class="page-content" data-status="<?= session()->getFlashdata('status') ?>">
    <section class="section">
      <div class="row">
        <div class="col">
          <div class="card">
            <div
              class="card-header d-flex justify-content-between align-items-center"
            >
              <h4 class="card-title mb-0"><?= $title ?> Kepengurusan</h4>
              <form
                action="<?= url_to('PeriodController::create') ?>"
                method="POST"
                id="addPeriod"
              >
                <?= csrf_field() ?>
                <input type="hidden" name="period" />
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="tooltip"
                  data-bs-title="Tambah"
                >
                  <i class="bi bi-plus"></i>
                </button>
              </form>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-lg" id="table" data-src="periode">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Periode</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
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
  <script src="/assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
	<script src="/assets/js/pages/simple-datatables.js"></script>
	<script src="/assets/js/pages/swal-flash.js"></script>
	<script src="/assets/js/pages/period.js"></script>
  <script>

  </script>
<?= $this->endSection() ?>

<?= $this->section('style') ?>
  <link rel="stylesheet" href="/assets/extensions/simple-datatables/style.css" />
  <link rel="stylesheet" href="/assets/css/pages/simple-datatables.css" />
<?= $this->endSection() ?>
