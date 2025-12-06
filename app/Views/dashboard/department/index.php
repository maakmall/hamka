<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>Departemen</h3>
  </div>
  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-lg-9">
          <div class="card">
            <div
              class="card-header d-flex justify-content-between align-items-center"
            >
              <h4 class="card-title mb-0">Departemen</h4>
              <form
                action="<?= url_to('DepartmentController::create') ?>"
                method="POST"
                id="addDepartment"
              >
                <?= csrf_field() ?>
                <input type="hidden" name="name" />
                <a
                  href="<?= url_to('DepartmentController::history') ?>"
                  class="btn btn-info btn-sm"
                  data-bs-toggle="tooltip"
                  data-bs-title="Riwayat Departemen"
                >
                  <i class="bi bi-clock-history"></i>
                </a>
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="tooltip"
                  data-bs-title="Tambah"
                  data-status="<?= session()->getFlashdata('status') ?>"
                >
                  <i class="bi bi-plus"></i>
                </button>
              </form>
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
                                class="d-inline edit"
                                data-id="<?= $department['id'] ?>"
                              >
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="PUT" />
                                <input type="hidden" name="name" />
                                <button
                                  class="badge bg-primary border-0"
                                  data-bs-toggle="tooltip"
                                  data-bs-title="Edit"
                                >
                                  <i class="bi bi-pencil"></i>
                                </button>
                              </form>
                              <form
                                action="<?= url_to('DepartmentController::delete', $department['id']) ?>"
                                method="POST"
                                class="d-inline delete"
                              >
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE" />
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
	<script src="/assets/js/pages/department.js"></script>
<?= $this->endSection() ?>