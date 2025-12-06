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
    <section class="section">
      <div class="row">
        <div class="col-12 col-lg-4">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Buka Pendaftaran</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <form
                  action="<?= url_to('RecruitmentController::create') ?>"
                  method="POST"
                >
                  <?= csrf_field() ?>
                  <div class="form-body">
                    <div class="row align-items-end">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-3">
                            <label class="col-form-label" for="open">Mulai</label>
                          </div>
                          <div class="col-9">
                            <input
                              type="datetime-local"
                              id="open"
                              class="form-control <?= isset($errors['open']) ? 'is-invalid' : '' ?>"
                              name="open"
                              value="<?= old('open') ?>"
                            />
                            <div class="invalid-feedback">
                              <?= $errors['open'] ?? '' ?>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-3">
                            <label class="col-form-label" for="close"
                              >Sampai</label
                            >
                          </div>
                          <div class="col-9">
                            <input
                              type="datetime-local"
                              id="close"
                              class="form-control <?= isset($errors['close']) ? 'is-invalid' : '' ?>"
                              name="close"
                              value="<?= old('close') ?>"
                            />
                            <div class="invalid-feedback">
                              <?= $errors['close'] ?? '' ?>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-12">
                            <button type="submit" class="btn btn-primary float-end mt-3">Buka</button>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-8">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Riwayat Open Recruitment</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="table-responsive">
                  <?php if ($recruitments): ?>
                    <table class="table table-lg">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Buka</th>
                          <th>Tutup</th>
                          <th>Status</th>
                          <th>Detail</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($recruitments as $i => $recruitment): ?>
                          <tr>
                            <td class="text-bold-500"><?= ++$i ?></td>
                            <td><?= $recruitment['open'] ?></td>
                            <td><?= $recruitment['close'] ?></td>
                            <td>
                              <span
                                class="badge <?= $recruitment['status'] == 'Ditutup' ? 'bg-danger' : 'bg-success' ?>"
                                ><?= $recruitment['status'] ?></span
                              >
                            </td>
                            <td class="text-center">
                              <a
                                href="<?= url_to('RecruitmentController::show', $recruitment['id']) ?>"
                                data-bs-toggle="tooltip"
                                data-bs-title="Detail"
                              >
                                <i class="bi bi-eye"></i>
                              </a>
                            </td>
                          </tr>
                        <?php endforeach ?>
                      </tbody>
                    </table>
                  <?php else : ?>
                    <p class="text-center">Tidak ada riwayat</p>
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