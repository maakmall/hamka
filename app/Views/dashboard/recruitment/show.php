<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('RecruitmentController::index') ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        data-status="<?= session()->getFlashdata('status') ?>"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Open Recruitment
    </h3>
  </div>

  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-3">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Detail Recruitment</h4>
            </div>
            <div class="card-content">
              <div class="card-body pt-0">
                <span
                  class="badge <?= $recruitment['status'] == 'Ditutup' ? 'bg-danger' : 'bg-success' ?> mb-4"
                  ><?= $recruitment['status'] ?></span
                >
                <button
                  class="badge bg-primary border-0"
                  data-bs-toggle="modal"
                  data-bs-target="#editForm"
                >
                  Edit
                </button>
                <h5 class="card-subtitle fs-6">Mulai</h5>
                <p><?= $recruitment['open'] ?></p>
                <h5 class="card-subtitle fs-6">Sampai</h5>
                <p><?= $recruitment['close'] ?></p>
                <p>
                  Jumlah Pendaftar : <strong><?= count($registrars) ?></strong>
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-9">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Pendaftar</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="table-responsive">
                  <?php if ($registrars) : ?>
                    <table class="table table-lg">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama</th>
                          <th>Kelas</th>
                          <th>Minat Departemen</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($registrars as $i => $registrar): ?>
                          <tr>
                            <td class="text-bold-500"><?= ++$i ?></td>
                            <td>
                              <a href="<?= url_to('RegistrationController::show', $registrar['id']) ?>"
                                ><?= $registrar['name'] ?></a
                              >
                            </td>
                            <td><?= $registrar['class'] ?></td>
                            <td><?= $registrar['interested_department'] ?></td>
                            <td>
                              <span
                                class="badge <?= match ($registrar['status']) { 'Review' => 'bg-primary', 'Diterima' => 'bg-success', 'Tidak Diterima' => 'bg-danger', } ?>"
                              >
                                <?= $registrar['status'] ?>
                              </span>
                            </td>
                          </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  <?php else : ?>
                    <p class="text-center">Tidak ada pendaftar</p>
                  <?php endif ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>


  <!--form Modal -->
  <div
    class="modal fade text-left modal-borderless"
    id="editForm"
    tabindex="-1"
    role="dialog"
    aria-labelledby="myModalLabel33"
    aria-hidden="true"
  >
    <div
      class="modal-dialog modal-sm modal-dialog-centered modal-dialog-scrollable"
      role="document"
    >
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel33">Edit Recruitment</h4>
          <button
            type="button"
            class="close"
            data-bs-dismiss="modal"
            aria-label="Close"
          >
            <i data-feather="x"></i>
          </button>
        </div>
        <form
          action="<?= url_to('RecruitmentController::update', $recruitment['id']) ?>"
          method="POST"
        >
          <?= csrf_field() ?>
          <input type="hidden" name="_method" value="PUT" />
          <div class="modal-body">
            <label for="open" class="fw-bold">Mulai : </label>
            <div class="form-group">
              <input
                type="datetime-local"
                class="form-control"
                name="open"
                id="open"
                value="<?= old('open', $recruitment['open_edit']) ?>"
              />
            </div>
            <label for="close" class="fw-bold">Sampai : </label>
            <div class="form-group">
              <input
                type="datetime-local"
                class="form-control"
                name="close"
                id="close"
                value="<?= old('close', $recruitment['close_edit']) ?>"
              />
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-light-secondary"
              data-bs-dismiss="modal"
            >
              <i class="bx bx-x d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Close</span>
            </button>
            <button
              type="submit"
              class="btn btn-primary ml-1"
              data-bs-dismiss="modal"
            >
              <i class="bx bx-check d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Simpan</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="/assets/js/pages/swal-flash.js"></script>
<?= $this->endSection() ?>