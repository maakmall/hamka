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
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Tambah Pendaftar</h4>
        </div>
        <div class="card-content">
          <div class="card-body">
            <form
              class="form"
              method="POST"
              action="<?= url_to('RegistrationController::create') ?>"
              enctype="multipart/form-data"
            >
              <?= csrf_field() ?>
              <div class="row">
                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="recruitment">Recruitment</label>
                    <div class="position-relative">
                      <fieldset class="form-group">
                        <select
                          class="form-select <?= isset($errors['recruitment_id']) ? 'is-invalid' : '' ?>"
                          id="recruitment"
                          name="recruitment_id"
                        >
                          <option value="" selected disabled>
                            -- Pilih Tanggal Open Recruitment --
                          </option>
                          <?php foreach ($recruitments as $i => $recruitment) : ?>
                            <option
                              value="<?= $recruitment['id'] ?>"
                              <?= old('recruitment_id') == $recruitment['id'] ? 'selected' : '' ?>
                              <?= ($i == count($recruitments) - 1 && !old('recruitment_id')) ? 'selected' : '' ?>
                            >
                              <?= $recruitment['open'] . ' --- ' . $recruitment['close'] ?>
                            </option>
                          <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback">
                          <?= $errors['recruitment_id'] ?? '' ?>
                        </div>
                      </fieldset>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="name">Nama</label>
                    <div class="position-relative">
                      <input
                        type="text"
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        placeholder="Nama Lengkap"
                        id="name"
                        name="name"
                        value="<?= old('name') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="nim">NIM</label>
                    <div class="position-relative">
                      <input
                        type="text"
                        class="form-control <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
                        placeholder="Nomor Induk Mahasiswa"
                        id="nim"
                        name="nim"
                        value="<?= old('nim') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="class">Kelas</label>
                    <div class="position-relative">
                      <input
                        type="text"
                        class="form-control <?= isset($errors['class']) ? 'is-invalid' : '' ?>"
                        placeholder="Kelas"
                        id="class"
                        name="class"
                        value="<?= old('class') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="majors">Jurusan</label>
                    <div class="position-relative">
                      <fieldset class="form-group">
                        <select
                          class="form-select <?= isset($errors['majors']) ? 'is-invalid' : '' ?>"
                          id="majors"
                          name="majors"
                        >
                          <option value="" selected disabled>-- Pilih Jurusan --</option>
                          <option <?= old('majors') == 'Teknik Informatika' ? 'selected' : '' ?>>
                            Teknik Informatika
                          </option>
                          <option <?= old('majors') == 'Sistem Informasi' ? 'selected' : '' ?>>
                            Sistem Informasi
                          </option>
                          <option <?= old('majors') == 'Manajemen Informatika' ? 'selected' : '' ?>>
                            Manajemen Informatika
                          </option>
                          <option <?= old('majors') == 'Komputerisasi Akuntansi' ? 'selected' : '' ?>>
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="birthPlace">Tempat Lahir</label>
                    <div class="position-relative">
                      <input
                        type="text"
                        class="form-control <?= isset($errors['birthplace']) ? 'is-invalid' : '' ?>"
                        placeholder="Tempat Lahir"
                        id="birthPlace"
                        name="birthplace"
                        value="<?= old('birthplace') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="birthDay">Tanggal Lahir</label>
                    <div class="position-relative">
                      <input
                        type="date"
                        class="form-control <?= isset($errors['birthday']) ? 'is-invalid' : '' ?>"
                        id="birthDay"
                        name="birthday"
                        value="<?= old('birthday') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label class="d-block pb-2">Jenis Kelamin</label>
                    <input
                      type="radio"
                      id="male"
                      class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                      name="gender"
                      value="Laki-Laki"
                      <?= old('gender') == 'Laki-Laki' ? 'checked' : '' ?>
                    />
                    <label for="male">Laki - Laki</label>
                    <input
                      type="radio"
                      id="female"
                      class="form-check-input ms-2 <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                      name="gender"
                      value="Perempuan"
                      <?= old('gender') == 'Perempuan' ? 'checked' : '' ?>
                    />
                    <label for="female">Perempuan</label>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="address">Alamat</label>
                    <div class="position-relative">
                      <textarea
                        class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                        id="address"
                        rows="2"
                        placeholder="Alamat"
                        name="address"
                      ><?= old('address') ?></textarea>
                      <div class="form-control-icon">
                        <i class="bi bi-geo-alt"></i>
                      </div>
                      <div class="invalid-feedback">
                        <?= $errors['address'] ?? '' ?>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="phone">No. Handphone</label>
                    <div class="position-relative">
                      <input
                        type="tel"
                        id="phone"
                        class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                        name="phone"
                        placeholder="No. Handphone"
                        value="<?= old('phone') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="email">Email</label>
                    <div class="position-relative">
                      <input
                        type="email"
                        id="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        name="email"
                        placeholder="Email"
                        value="<?= old('email') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label for="reason">Motivasi</label>
                    <textarea
                      class="form-control <?= isset($errors['reason']) ? 'is-invalid' : '' ?>"
                      id="reason"
                      rows="3"
                      placeholder="Kenapa masuk HAMKA ?"
                      name="reason"
                    ><?= old('reason') ?></textarea>
                    <div class="invalid-feedback">
                      <?= $errors['reason'] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="interestedDepartment">Departemen yang diminati</label>
                    <div class="position-relative">
                      <fieldset class="form-group">
                        <select
                          class="form-select <?= isset($errors['interested_department']) ? 'is-invalid' : '' ?>"
                          id="interestedDepartment"
                          name="interested_department"
                        >
                          <option value="" selected disabled>-- Pilih Departemen --</option>
                          <?php foreach ($departments as $department) : ?>
                            <option
                              value="<?= $department['id'] ?>"
                              <?= (old('interested_department') == $department['id']) ? 'selected' : '' ?>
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

                <div class="col-md-6 col-12">
                  <div class="form-group has-icon-left">
                    <label for="talent">Bakat</label>
                    <div class="position-relative">
                      <input
                        type="text"
                        id="talent"
                        class="form-control <?= isset($errors['talent']) ? 'is-invalid' : '' ?>"
                        name="talent"
                        placeholder="Bakat yang dimiliki ?"
                        value="<?= old('talent') ?>"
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

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label for="photo">Pas Foto</label>
                    <input
                      type="file"
                      class="form-control <?= isset($errors['photo']) ? 'is-invalid' : '' ?>"
                      id="photo"
                      name="photo"
                    />
                    <div class="invalid-feedback">
                      <?= $errors['photo'] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label for="moriest">Sertifikat MORIEST</label>
                    <input
                      type="file"
                      class="form-control <?= isset($errors['moriest']) ? 'is-invalid' : '' ?>"
                      id="moriest"
                      name="moriest"
                    />
                    <div class="invalid-feedback">
                      <?= $errors['moriest'] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label for="amt">Sertifikat AMT</label>
                    <input
                      type="file"
                      class="form-control <?= isset($errors['amt']) ? 'is-invalid' : '' ?>"
                      id="amt"
                      name="amt"
                    />
                    <div class="invalid-feedback">
                      <?= $errors['amt'] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group">
                    <label for="lkm">Sertifikat LKM</label>
                    <input
                      type="file"
                      class="form-control <?= isset($errors['lkm']) ? 'is-invalid' : '' ?>"
                      id="lkm"
                      name="lkm"
                    />
                    <div class="invalid-feedback">
                      <?= $errors['lkm'] ?? '' ?>
                    </div>
                  </div>
                </div>

                <div class="col-12 d-flex justify-content-end mt-3">
                  <button type="reset" class="btn btn-light-secondary me-2">Reset</button>
                  <button type="submit" class="btn btn-primary">Daftar</button>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </div>
<?= $this->endSection() ?>
