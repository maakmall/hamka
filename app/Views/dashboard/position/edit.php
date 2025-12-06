<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('PositionController::index') ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Jabatan
    </h3>
  </div>
  <div class="page-content">
    <section class="section">
      <div class="row">
        <div class="col-12 col-md-7">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title mb-0">Edit Jabatan</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <form
                  action="<?= url_to('PositionController::update', $position['id']) ?>"
                  method="POST"
                >
                  <input type="hidden" name="_method" value="PUT" />
                  <?= csrf_field() ?>
                  <div class="form-body">
                    <div class="row align-items-end">
                      <div class="col-12">
                        <div class="form-group has-icon-left">
                          <label for="name">Nama</label>
                          <div class="position-relative">
                            <input
                              type="text"
                              class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                              id="name"
                              placeholder="Nama Jabatan"
                              name="name"
                              value="<?= old('name', $position['name']) ?>"
                            />
                            <div class="invalid-feedback">
                              <?= $errors['name'] ?? '' ?>
                            </div>
                            <div class="form-control-icon">
                              <i class="bi bi-geo-fill"></i>
                            </div>
                          </div>
                        </div>
                        <div class="form-check">
                          <div class="checkbox">
                            <input
                              type="checkbox"
                              id="checkBph"
                              class="form-check-input"
                              name="is_bph"
                              value="1"
                              <?= $position['is_bph'] ? 'checked' : '' ?>
                            />
                            <label for="checkBph">Badan Pengurus Harian</label>
                          </div>
                        </div>
                        <div class="form-check">
                          <div class="checkbox">
                            <input
                              type="checkbox"
                              id="checkOnlyOne"
                              class="form-check-input"
                              name="is_only_one"
                              value="1"
                              <?= $position['is_only_one'] ? 'checked' : '' ?>
                            />
                            <label for="checkOnlyOne"
                              >Hanya 1 di setiap divisi/kepengurusan</label
                            >
                          </div>
                        </div>
                        <button
                          type="submit"
                          class="btn btn-primary mt-3 float-end"
                        >
                          Simpan
                        </button>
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
