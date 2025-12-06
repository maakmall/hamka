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
              <h4 class="card-title mb-0">Tambah Kepengurusan</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <form
                  action="<?= url_to('ManagementController::create') ?>"
                  method="POST"
                  autocomplete="off"
                >
                  <?= csrf_field() ?>
                  <input
                    type="hidden"
                    name="member"
                    value="<?= old('member') ?>"
                  />
                  <input
                    type="hidden"
                    name="is_bph"
                    value="<?= old('is_bph') ?>"
                  />
                  <input
                    type="hidden"
                    name="is_only_one"
                    value="<?= old('is_only_one') ?>"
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
                                value="<?= old('member_name') ?>"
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
                                    <?= old('position') == $position['id'] ? 'selected' : '' ?>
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
                                <?= old('is_bph') == '1' ? 'disabled' : '' ?>
                              >
                                <option value="" disabled selected> -- Pilih Departemen -- </option>
                                <?php foreach ($departments as $department): ?>
                                  <option
                                    value="<?= $department['id'] ?>"
                                    <?= old('department') == $department['id'] ? 'selected' : '' ?>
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
                                <?php foreach ($periods as $i => $period): ?>
                                  <option
                                    value="<?= $period['id'] ?>"
                                    <?= old('period') == $period['id'] ? 'selected' : '' ?>
                                    <?= ($i == count($periods) - 1 && !old('period')) ? 'selected' : '' ?>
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
                              Tambah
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
