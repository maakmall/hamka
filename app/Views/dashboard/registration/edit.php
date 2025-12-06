<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('RegistrationController::show', $registrar['id']) ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Detail Data Pendaftar
    </h3>
  </div>

  <div class="page-content">
    <section>
      <form
        class="form row"
        action="<?= url_to('RegistrationController::update', $registrar['id']) ?>"
        method="POST"
        enctype="multipart/form-data"
      >
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="col-md-3">
          <div class="card">
            <div class="card-content">
              <label
                class="btn btn-primary btn-sm position-absolute <?= isset($errors['photo']) ? 'w-100' : '' ?>"
                data-bs-toggle="tooltip"
                data-bs-title="Edit Foto"
              >
                <input
                  type="file"
                  class="d-none <?= isset($errors['photo']) ? 'is-invalid' : '' ?>"
                  name="photo"
                  data-preview="photo"
                />
                <div class="invalid-feedback">
                  <?= $errors['photo'] ?? '' ?>
                </div>
                <i class="bi bi-person-bounding-box"></i>
              </label>
              <img
                src="/data/photos/<?= $registrar['photo'] ?>"
                class="card-img-top img-fluid"
                alt="photo"
                id="photo"
                onerror="this.onerror=null;this.src='/assets/images/default.png'"
              />
              <input
                type="hidden"
                name="recruitment_id"
                value="<?= $registrar['recruitment_id'] ?>"
              />
              <input
                type="hidden"
                name="old_photo"
                value="<?= $registrar['photo'] ?>"
              />
              <input
                type="hidden"
                name="old_moriest"
                value="<?= $registrar['moriest'] ?>"
              />
              <input
                type="hidden"
                name="old_amt"
                value="<?= $registrar['amt'] ?>"
              />
              <input
                type="hidden"
                name="old_lkm"
                value="<?= $registrar['lkm'] ?>"
              />
              <div class="card-body">
                <h5 class="card-title"><?= $registrar['name'] ?></h5>
                <p class="card-text mb-1">
                  <span
                    class="badge <?= match ($registrar['status']) { 'Review' => 'bg-primary', 'Diterima' => 'bg-success', 'Tidak Diterima' => 'bg-danger', } ?>"
                  >
                    <?= $registrar['status'] ?>
                  </span>
                  <span class="d-block mt-3">Sertifikat :</span>
                </p>
                
                <a href="/data/certificates/<?= $registrar['moriest'] ?>" target="_blank"
                  >MORIEST</a
                >
                <input
                  type="file"
                  name="moriest"
                  class="form-control form-control-sm mb-3"
                />

                <a href="/data/certificates/<?= $registrar['amt'] ?>" target="_blank">AMT</a>
                <input
                  type="file"
                  name="amt"
                  class="form-control form-control-sm mb-3"
                />

                <a href="/data/certificates/<?= $registrar['lkm'] ?>" target="_blank">LKM</a>
                <input
                  type="file"
                  name="lkm"
                  class="form-control form-control-sm"
                />
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-9">
          <div class="card">
            <div class="card-header">
              <h4>Edit Data Pendaftar</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="form-body">
                  <div class="row">
                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="name">Nama</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= old('name', $registrar['name']) ?>"
                            id="name"
                            name="name"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['name'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="nim">NIM</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
                            value="<?= old('nim', $registrar['nim']) ?>"
                            id="nim"
                            name="nim"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-123"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['nim'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="class">Kelas</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['class']) ? 'is-invalid' : '' ?>"
                            value="<?= old('class', $registrar['class']) ?>"
                            id="class"
                            name="class"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-layers-half"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['class'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="majors">Jurusan</label>
                        <div class="position-relative">
                          <fieldset class="form-group">
                            <select
                              class="form-select <?= isset($errors['majors']) ? 'is-invalid' : '' ?>"
                              id="majors"
                              name="majors"
                            >
                              <option <?= old('majors', $registrar['majors']) == 'Teknik Informatika' ? 'selected' : '' ?>>
                                Teknik Informatika
                              </option>
                              <option <?= old('majors', $registrar['majors']) == 'Sistem Informasi' ? 'selected' : '' ?>>
                                Sistem Informasi
                              </option>
                              <option <?= old('majors', $registrar['majors']) == 'Manajemen Informatika' ? 'selected' : '' ?>>
                                Manajemen Informatika
                              </option>
                              <option <?= old('majors', $registrar['majors']) == 'Komputerisasi Akuntansi' ? 'selected' : '' ?>>
                                Komputerisasi Akuntansi
                              </option>
                            </select>
                            <div class="invalid-feedback">
                              <?= $errors['majors'] ?? '' ?>
                            </div>
                          </fieldset>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="birthPlace">Tempat Lahir</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['birthplace']) ? 'is-invalid' : '' ?>"
                            value="<?= old('birthplace', $registrar['birthplace']) ?>"
                            id="birthPlace"
                            name="birthplace"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-house"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['birthplace'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="birthDay">Tanggal Lahir</label>
                        <div class="position-relative">
                          <input
                            type="date"
                            class="form-control <?= isset($errors['birthday']) ? 'is-invalid' : '' ?>"
                            id="birthDay"
                            name="birthday"
                            value="<?= old('birthday', $registrar['birthday']) ?>"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-calendar-check"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['birthday'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <div class="form-group">
                          <label class="d-block pb-2">Jenis Kelamin</label>
                          <input
                            type="radio"
                            id="male"
                            class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            name="gender"
                            value="Laki-Laki"
                            <?= old('gender', $registrar['gender']) == 'Laki-Laki' ? 'checked' : '' ?>
                          />
                          <label for="male">Laki - Laki</label>
                          <input
                            type="radio"
                            id="female"
                            class="form-check-input ms-2 <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            name="gender"
                            value="Perempuan"
                            <?= old('gender', $registrar['gender']) == 'Perempuan' ? 'checked' : '' ?>
                          />
                          <label for="female">Perempuan</label>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="address">Alamat</label>
                        <div class="position-relative">
                          <textarea
                            class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                            id="address"
                            rows="2"
                            name="address"
                          ><?= old('address', $registrar['address']) ?></textarea>
                          <div class="form-control-icon">
                            <i class="bi bi-geo-alt"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['address'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="phone">No. Handphone</label>
                        <div class="position-relative">
                          <input
                            type="tel"
                            id="phone"
                            class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                            name="phone"
                            value="<?= old('phone', $registrar['phone']) ?>"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-telephone"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['phone'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="email">Email</label>
                        <div class="position-relative">
                          <input
                            type="email"
                            id="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            name="email"
                            value="<?= old('email', $registrar['email']) ?>"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-envelope"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['email'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group">
                        <label for="motivation">Motivasi</label>
                        <textarea
                          class="form-control <?= isset($errors['reason']) ? 'is-invalid' : '' ?>"
                          id="motivation"
                          rows="3"
                          name="reason"
                        ><?= old('reason', $registrar['reason']) ?></textarea>
                        <div class="invalid-feedback">
                          <?= $errors['reason'] ?? '' ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="interestedDepartment">Departemen yang diminati</label>
                        <div class="position-relative">
                          <fieldset class="form-group">
                            <select
                              class="form-select <?= isset($errors['interested_department']) ? 'is-invalid' : '' ?>"
                              id="interestedDepartment"
                              name="interested_department"
                            >
                              <?php foreach ($departments as $department): ?>
                                <option
                                  value="<?= $department['id'] ?>"
                                  <?= $department['id'] == old('interested_department', $registrar['interested_department']) ? 'selected' : '' ?>
                                >
                                  <?= $department['name'] ?>
                                </option>
                              <?php endforeach ?>
                            </select>
                            <div class="invalid-feedback">
                              <?= $errors['interested_department'] ?? '' ?>
                            </div>
                          </fieldset>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="form-group has-icon-left">
                        <label for="talent">Bakat</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            id="talent"
                            class="form-control <?= isset($errors['talent']) ? 'is-invalid' : '' ?>"
                            name="talent"
                            value="<?= old('talent', $registrar['talent']) ?>"
                          />
                          <div class="form-control-icon">
                            <i class="bi bi-universal-access"></i>
                          </div>
                          <div class="invalid-feedback">
                            <?= $errors['talent'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-6">
                      <div class="form-group has-icon-left">
                        <label for="status">Status</label>
                        <div class="position-relative">
                          <fieldset class="form-group">
                            <select
                              class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>"
                              id="status"
                              name="status"
                            >
                              <option <?= old('status', $registrar['status']) == 'Diterima' ? 'selected' : '' ?>>
                                Diterima
                              </option>
                              <option <?= old('status', $registrar['status']) == 'Tidak Diterima' ? 'selected' : '' ?>>
                                Tidak Diterima
                              </option>
                              <option <?= old('status', $registrar['status']) == 'Review' ? 'selected' : '' ?>>
                                Review
                              </option>
                            </select>
                            <div class="invalid-feedback">
                              <?= $errors['status'] ?? '' ?>
                            </div>
                          </fieldset>
                        </div>
                      </div>
                    </div>

                    <div class="col-6 d-flex justify-content-end align-items-center">
                      <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </section>
  </div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
  <script src="/assets/js/pages/preview.js"></script>
<?= $this->endSection() ?>