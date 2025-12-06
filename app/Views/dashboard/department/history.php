<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
				href="<?= url_to('DepartmentController::index') ?>"
				data-bs-toggle="tooltip"
				data-bs-title="Kembali"
        data-status="<?= session()->getFlashdata('status') ?>"
				><i class="bi bi-arrow-left-short"></i
			></a>
      Departemen
    </h3>
  </div>
  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-lg-9">
          <div class="card">
            <div
              class="card-header d-flex justify-content-between align-items-center"
            >
              <h4 class="card-title mb-0">Riwayat Departemen</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="table-responsive">
                  <?php if ($departments): ?>
                    <table class="table table-lg">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($departments as $i => $department): ?>
                          <tr>
                            <td class="text-bold-500"><?= ++$i ?></td>
                            <td><?= $department['name'] ?></td>
                            <td>
                              <form
                                action="<?= url_to('DepartmentController::update', $department['id']) ?>"
                                method="POST"
                                class="d-inline"
                              >
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="PUT" />
                                <input type="hidden" name="deleted_at" value="" />
                                <button
                                  class="badge bg-primary border-0"
                                  data-bs-toggle="tooltip"
                                  data-bs-title="Kembalikan"
                                >
                                  <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                              </form>
                            </td>
                          </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  <?php else: ?>
                    <p class="text-center">Tidak ada departemen</p>
                  <?php endif ?>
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
<?= $this->endSection() ?>