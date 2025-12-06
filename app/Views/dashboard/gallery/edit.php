<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a href="<?= url_to('GalleryController::index') ?>" data-bs-toggle="tooltip" data-bs-title="Kembali"><i class="bi bi-arrow-left-short"></i></a>
      Galeri
    </h3>
  </div>
  <div class="page-content">
    <section class="section">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Foto Galeri</h4>
        </div>
        <div class="card-content">
          <div class="card-body">
            <form
              class="form form-vertical row"
              action="<?= url_to('GalleryController::update', $gallery['id']) ?>"
              method="POST"
              enctype="multipart/form-data"
            >
              <?= csrf_field() ?>
              <input type="hidden" name="_method" value="PUT">
              <div class="form-body col-8">
                <div class="row">
                  <div class="col-12">
                    <img
                      src="/assets/images/galleries/<?= $gallery['image'] ?>"
                      class="img-fluid img-thumbnail mb-2"
                      alt="Preview gallery"
                      id="image"
                      onerror="this.onerror=null;this.src='/assets/images/error-load-image.jpg'"
                    />
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <input type="hidden" name="old_image" value="<?= $gallery['image'] ?>">
                      <input
                        type="file"
                        class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>"
                        name="image"
                        data-preview="image"
                      />
                      <div class="invalid-feedback">
												<?= $errors['image'] ?? '' ?>
											</div>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <label for="department">Departemen</label>
                      <fieldset class="form-group">
                        <select class="form-select <?= isset($errors['department']) ? 'is-invalid' : '' ?>" id="department" name="department">
                          <option value="" selected disabled>-- Pilih Departemen --</option>
                          <?php foreach($departments as $department): ?>
                            <option
                              value="<?= $department['id'] ?>"
                              <?= old('department', $gallery['department']) == $department['id'] ? 'selected' : '' ?>
                            >
                              <?= $department['name'] ?>
                            </option>
                          <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback">
                          <?= $errors['department'] ?? '' ?>
                        </div>
                      </fieldset>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <label for="description">Deskripsi</label>
                      <textarea
                        class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                        name="description"
                        id="description"
                        rows="3"
                      ><?= old('description', $gallery['description']) ?></textarea>
                      <div class="invalid-feedback">
												<?= $errors['description'] ?? '' ?>
											</div>
                    </div>
                  </div>
                  <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary me-1 mb-1">Simpan</button>
                    <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="/assets/js/pages/preview.js"></script>
<?= $this->endSection() ?>