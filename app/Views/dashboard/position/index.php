<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>Jabatan</h3>
  </div>
  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-lg-9">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="card-title mb-0">Jabatan</h4>
              <a
                href="<?= url_to('PositionController::new') ?>"
                class="btn btn-primary btn-sm"
                data-bs-toggle="tooltip"
                data-bs-title="Tambah"
                data-status="<?= session()->getFlashdata('status') ?>"
              >
                <i class="bi bi-plus"></i>
              </a>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="table-responsive">
                  <?php if ($positions): ?>
                    <table class="table table-lg">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($positions as $i => $position): ?>
                          <tr>
                            <td class="text-bold-500"><?= ++$i ?></td>
                            <td><?= $position['name'] ?></td>
                            <td>
                              <a
                                href="<?= url_to('PositionController::edit', $position['id']) ?>"
                                class="badge bg-primary"
                                data-bs-toggle="tooltip"
                                data-bs-title="Edit"
                                ><i class="bi bi-pencil"></i
                              ></a>
                              <form
                                action="<?= url_to('PositionController::delete', $position['id']) ?>"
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
                    <p class="text-center">Tidak ada jabatan</p>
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
	<script src="/assets/js/pages/position.js"></script>
<?= $this->endSection() ?>