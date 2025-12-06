<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
  <link rel="stylesheet" href="/assets/css/pages/management.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('ManagementController::index') ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        data-status="<?= session()->getFlashdata('status') ?>"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Kepengurusan
    </h3>
  </div>

  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-lg-6">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Edit Kepengurusan</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <form
                  action="<?= url_to('ManagementController::update', $management['id']) ?>"
                  method="POST"
                  autocomplete="off"
                >
                  <input type="hidden" name="_method" value="PUT">
                  <?= csrf_field() ?>
                  <input
                    type="hidden"
                    name="member"
                    value="<?= old('member', $management['member_id']) ?>"
                  />
                  <input
                    type="hidden"
                    name="is_bph"
                    value="<?= old('is_bph', $management['is_bph']) ?>"
                  />
                  <input
                    type="hidden"
                    name="is_only_one"
                    value="<?= old('is_only_one', $management['is_only_one']) ?>"
                  />
                  <div class="form-body">
                    <div class="row align-items-end">
                      <div class="col-md-12">
                        <div class="form-group row align-items-start">
                          <div class="col-4">
                            <label class="col-form-label" for="member">Anggota</label>
                          </div>
                          <div class="col-8">
                            <div class="position-relative d-inline-block w-100">
                              <input
                                type="text"
                                class="form-control <?= isset($errors['member_id']) ? 'is-invalid' : '' ?>"
                                id="member"
                                name="member_name"
                                value="<?= old('member_name', $management['member_name']) ?>"
                              />
                              <div class="invalid-feedback">
                                <?= $errors['member_id'] ?? '' ?>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row align-items-start">
                          <div class="col-4">
                            <label class="col-form-label" for="position">Jabatan</label>
                          </div>
                          <div class="col-8">
                            <fieldset>
                              <select
                                class="form-select <?= isset($errors['position_id']) ? 'is-invalid' : '' ?>"
                                id="position"
                                name="position"
                              >
                                <option value="" disabled selected>-- Pilih Jabatan --</option>
                                <?php foreach ($positions as $position): ?>
                                  <option
                                    value="<?= $position['id'] ?>"
                                    data-bph="<?= $position['is_bph'] ?>"
                                    data-is-only-one="<?= $position['is_only_one'] ?>"
                                    <?= old('position', $management['position_id']) == $position['id'] ? 'selected' : '' ?>
                                  >
                                    <?= $position['name'] ?>
                                  </option>
                                <?php endforeach ?>
                              </select>
                              <div class="invalid-feedback">
                                <?= $errors['position_id'] ?? '' ?>
                              </div>
                            </fieldset>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row align-items-start">
                          <div class="col-4">
                            <label class="col-form-label" for="department">Departemen</label>
                          </div>
                          <div class="col-8">
                            <fieldset>
                              <select
                                class="form-select <?= isset($errors['department_id']) ? 'is-invalid' : '' ?>"
                                id="department"
                                name="department"
                                <?= old('is_bph', $management['is_bph']) ? 'disabled' : '' ?>
                              >
                                <option value="" disabled selected> -- Pilih Departemen -- </option>
                                <?php foreach ($departments as $department): ?>
                                  <option
                                    value="<?= $department['id'] ?>"
                                    <?= old('department', $management['department_id']) == $department['id'] ? 'selected' : '' ?>
                                  >
                                    <?= $department['name'] ?>
                                  </option>
                                <?php endforeach ?>
                              </select>
                              <div class="invalid-feedback">
                                <?= $errors['department_id'] ?? '' ?>
                              </div>
                            </fieldset>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row align-items-start">
                          <div class="col-4">
                            <label class="col-form-label" for="period">Periode</label>
                          </div>
                          <div class="col-8">
                            <fieldset>
                              <select
                                class="form-select <?= isset($errors['period_id']) ? 'is-invalid' : '' ?>"
                                id="period"
                                name="period"
                              >
                                <option value="" disabled selected> -- Pilih Periode -- </option>
                                <?php foreach ($periods as $period): ?>
                                  <option
                                    value="<?= $period['id'] ?>"
                                    <?= old('period', $management['period_id']) == $period['id'] ? 'selected' : '' ?>
                                  >
                                    <?= $period['period'] ?>
                                  </option>
                                <?php endforeach ?>
                              </select>
                              <div class="invalid-feedback">
                                <?= $errors['period_id'] ?? '' ?>
                              </div>
                            </fieldset>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-12">
                            <button type="submit" class="btn btn-primary float-end mt-3">
                              Simpan
                            </button>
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
      </div>
    </section>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="/assets/js/pages/swal-flash.js"></script>
  <script src="/assets/js/pages/management.js"></script>
<?= $this->endSection() ?>
