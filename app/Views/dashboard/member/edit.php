<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
  <div class="page-heading">
    <h3>
      <a
        href="<?= url_to('MemberController::show', $member['id']) ?>"
        data-bs-toggle="tooltip"
        data-bs-title="Kembali"
        ><i class="bi bi-arrow-left-short"></i
      ></a>
      Detail Data Anggota
    </h3>
  </div>
  <div class="page-content">
    <section>
      <form
        class="form row"
        method="post"
        action="<?= url_to('MemberController::update', $member['id']) ?>"
        enctype="multipart/form-data"
      >
        <input type="hidden" name="_method" value="PUT" />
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
                src="/data/photos/<?= $member['photo'] ?>"
                class="card-img-top img-fluid"
                alt="Photo"
                id="photo"
                onerror="this.onerror=null;this.src='/assets/images/default.png'"
              />
              <input type="hidden" name="old_photo" value="<?= $member['photo'] ?>" />
              <div class="card-body">
                <h5 class="card-title"><?= $member['name'] ?></h5>
                <span
                  class="badge <?= $member['status'] == 'Aktif' ? 'bg-success' : 'bg-primary' ?>"
                >
                  <?= $member['status'] ?>
                </span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-9">
          <div class="card">
            <div class="card-header">
              <h4>Edit Data Anggota</h4>
            </div>
            <div class="card-content">
              <div class="card-body">
                <div class="form-body">
                  <div class="row">
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="name">Nama</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= old('name', $member['name']) ?>"
                            id="name"
                            name="name"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['name'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="nim">NIM</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
                            value="<?= old('nim', $member['nim']) ?>"
                            id="nim"
                            name="nim"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['nim'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-123"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="class">Kelas</label>
                        <small class="text-muted ms-1"><i>Contoh : SI20/MI20</i></small>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['class']) ? 'is-invalid' : '' ?>"
                            value="<?= old('class', $member['class']) ?>"
                            id="class"
                            name="class"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['class'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-layers-half"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="majors">Jurusan</label>
                        <div class="position-relative">
                          <fieldset class="form-group">
                            <select
                              class="form-select <?= isset($errors['majors']) ? 'is-invalid' : '' ?>"
                              id="majors"
                              name="majors"
                            >
                              <option
                                <?= old('majors', $member['majors']) == 'Teknik Informatika' ? 'selected' : '' ?>
                              >
                                Teknik Informatika
                              </option>
                              <option
                                <?= old('majors', $member['majors']) == 'Sistem Informasi' ? 'selected' : '' ?>
                              >
                                Sistem Informasi
                              </option>
                              <option
                                <?= old('majors', $member['majors']) == 'Manajemen Informatika' ? 'selected' : '' ?>
                              >
                                Manajemen Informatika
                              </option>
                              <option
                                <?= old('majors', $member['majors']) == 'Komputerisasi Akuntansi' ? 'selected' : '' ?>
                              >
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
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="birthPlace">Tempat Lahir</label>
                        <div class="position-relative">
                          <input
                            type="text"
                            class="form-control <?= isset($errors['birthplace']) ? 'is-invalid' : '' ?>"
                            value="<?= old('birthplace', $member['birthplace']) ?>"
                            id="birthPlace"
                            name="birthplace"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['birthplace'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-house"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="birthDay">Tanggal Lahir</label>
                        <div class="position-relative">
                          <input
                            type="date"
                            class="form-control <?= isset($errors['birthday']) ? 'is-invalid' : '' ?>"
                            id="birthDay"
                            name="birthday"
                            value="<?= old('birthday', $member['birthday']) ?>"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['birthday'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-calendar-check"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="address">Alamat</label>
                        <div class="position-relative">
                          <textarea
                            class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                            id="address"
                            rows="3"
                            name="address"
                          ><?= old('address', $member['address']) ?></textarea>
                          <div class="invalid-feedback">
                            <?= $errors['address'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-geo-alt"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <div class="form-group">
                          <label class="d-block pb-2">Jenis Kelamin</label>
                          <input
                            type="radio"
                            id="male"
                            class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            name="gender"
                            value="Laki-Laki"
                            <?= old('gender', $member['gender']) == 'Laki-Laki' ? 'checked' : '' ?>
                          />
                          <label for="male">Laki - Laki</label>
                          <input
                            type="radio"
                            id="female"
                            class="form-check-input ms-2 <?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
                            name="gender"
                            value="Perempuan"
                            <?= old('gender', $member['gender']) == 'Perempuan' ? 'checked' : '' ?>
                          />
                          <label for="female">Perempuan</label>
                          <div class="invalid-feedback">
                            <?= $errors['gender'] ?? '' ?>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="phone">No. Handphone</label>
                        <small class="text-muted ms-1"><i>Contoh : 081234567891</i></small>
                        <div class="position-relative">
                          <input
                            type="tel"
                            id="phone"
                            class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                            name="phone"
                            value="<?= old('phone', $member['phone']) ?>"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['phone'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-telephone"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 col-md-6">
                      <div class="form-group has-icon-left">
                        <label for="email">Email</label>
                        <div class="position-relative">
                          <input
                            type="email"
                            id="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            name="email"
                            value="<?= old('email', $member['email']) ?>"
                          />
                          <div class="invalid-feedback">
                            <?= $errors['email'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-envelope"></i>
                          </div>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-6">
                      <div class="form-group has-icon-left">
                        <label for="status">Status</label>
                        <div class="position-relative">
                          <fieldset class="form-group">
                            <select class="form-select" id="status" name="status">
                              <option
                                value="Aktif"
                                <?= old('status', $member['status']) == 'Aktif' ? 'selected' : '' ?>
                              >
                                Aktif
                              </option>
                              <option
                                value="Tidak Aktif"
                                <?= old('status', $member['status']) == 'Tidak Aktif' ? 'selected' : '' ?>
                              >
                                Tidak Aktif
                              </option>
                            </select>
                            <div class="invalid-feedback">
                              <?= $errors['status'] ?? '' ?>
                            </div>
                          </fieldset>
                        </div>
                      </div>
                    </div>
  
                    <div class="col-12 d-flex justify-content-end align-items-center">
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