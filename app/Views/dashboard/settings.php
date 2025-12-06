<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
<link href="//cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="//cdn.quilljs.com/1.3.6/quill.bubble.css" rel="stylesheet">
<style>
  [data-bs-title="Edit Logo"] {
    cursor: pointer;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-heading">
  <h3>Pengaturan</h3>
</div>
<div class="page-content">
  <section class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Pengaturan</h4>
        </div>
        <div class="card-body">
          <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
              <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true" data-status="<?= session()->getFlashdata('status') ?>">Home</a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profil</a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="management-tab" data-bs-toggle="tab" href="#management" role="tab" aria-controls="management" aria-selected="false">Kepengurusan</a>
            </li>
          </ul>

          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
              <form class="form row form-vertical mt-4" method="POST" action="<?= url_to('DashboardController::profile') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" value="<?= $profile['id'] ?>">
                <div class="col-12 mb-3">
                  <h5>Hero Image</h5>
                  <label class="btn btn-primary btn-sm position-absolute <?= isset($errors['hero']) ? 'w-auto' : '' ?>" data-bs-toggle="tooltip" data-bs-title="Edit Gambar">
                    <input type="hidden" name="old_hero" value="<?= $profile['hero'] ?>" />
                    <input type="file" class="d-none <?= isset($errors['hero']) ? 'is-invalid' : '' ?>" name="hero" data-preview="hero" />
                    <div class="invalid-feedback">
                      <?= $errors['hero'] ?? '' ?>
                    </div>
                    <i class="bi bi-pencil"></i>
                  </label>
                  <figure class="figure">
                    <img src="/assets/images/<?= $profile['hero'] ?>" class="figure-img img-thumbnail" id="hero" alt="Hero Image" onerror="this.onerror=null;this.src='/assets/images/error-load-image.jpg'" />
                    <figcaption class="figure-caption text-end">Gambar ini akan ditampilkan di halaman depan dan halaman login website</figcaption>
                  </figure>
                </div>

                <div class="col-12">
                  <h5>Profil</h5>
                </div>

                <div class="col-md-3 mb-5 mt-3 text-center">
                  <label class="btn btn-primary btn-sm position-absolute <?= isset($errors['logo']) ? 'w-auto' : '' ?>" data-bs-toggle="tooltip" data-bs-title="Edit Logo">
                    <input type="hidden" name="old_logo" value="<?= $profile['logo'] ?>" />
                    <input type="file" class="d-none <?= isset($errors['logo']) ? 'is-invalid' : '' ?>" name="logo" data-preview="logo" />
                    <div class="invalid-feedback">
                      <?= $errors['logo'] ?? '' ?>
                    </div>
                    <i class="bi bi-pencil"></i>
                  </label>
                  <img src="/assets/images/<?= $profile['logo'] ?>" class="img-thumbnail w-75" alt="Logo" id="logo" onerror="this.onerror=null;this.src='/assets/images/error-load-image.jpg'" />
                </div>

                <div class="col-md-9 fs-5">
                  <div class="form-body">
                    <div class="row">
                      <div class="col-12">
                        <div class="form-group">
                          <label for="description">Deskripsi :</label>
                          <textarea class="d-none <?= isset($errors['description']) ? 'is-invalid' : '' ?>" name="description"><?= old('description', $profile['description']) ?></textarea>
                          <div id="description" class="fs-6">
                            <?= old('description', $profile['description'], false) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="form-group">
                          <label for="vision">Visi :</label>
                          <textarea class="d-none <?= isset($errors['vision']) ? 'is-invalid' : '' ?>" name="vision"><?= old('vision', $profile['vision']) ?></textarea>
                          <div id="vision" class="fs-6">
                            <?= old('vision', $profile['vision'], false) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="form-group">
                          <label for="mision">Misi :</label>
                          <textarea class="d-none <?= isset($errors['mission']) ? 'is-invalid' : '' ?>" name="mission"><?= old('mission', $profile['mission']) ?></textarea>
                          <div id="mission" class="fs-6">
                            <?= old('mission', $profile['mission'], false) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <h5>Kontak</h5>
                  <div class="row mt-3">
                    <div class="col-md-3">
                      <label class="col-form-label" for="email">Email</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= old('email', $profile['email']) ?>" />
                          <div class="invalid-feedback">
                            <?= $errors['email'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-envelope"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label class="col-form-label" for="phone">No. Telepon</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= old('phone', $profile['phone']) ?>" />
                          <div class="invalid-feedback">
                            <?= $errors['phone'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-phone"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label class="col-form-label" for="instagram">Instagram</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="text" class="form-control <?= isset($errors['instagram']) ? 'is-invalid' : '' ?>" id="instagram" name="instagram" value="<?= old('instagram', $profile['instagram']) ?>" />
                          <div class="invalid-feedback">
                            <?= $errors['instagram'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-instagram"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary me-1 mb-1 mt-3">Simpan</button>
                </div>
              </form>
            </div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
              <form class="form form-horizontal mt-4" method="POST" action="<?= url_to('DashboardController::user') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="form-body">
                  <div class="row mb-3">
                    <div class="col-md-3">
                      <label class="col-form-label" for="username">Username</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="text" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" id="username" name="username" value="<?= old('username', $user['username']) ?>" />
                          <div class="invalid-feedback">
                            <?= $errors['username'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- <div class="row">
                      <div class="col-md-3">
                        <label class="col-form-label" for="password">Password</label>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group has-icon-left">
                          <div class="position-relative">
                            <input
                              type="password"
                              class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                              id="password"
                              name="password"
                              placeholder="Password saat ini"
                            />
                            <div class="invalid-feedback">
                              <?= $errors['password'] ?? '' ?>
                            </div>
                            <div class="form-control-icon">
                              <i class="bi bi-lock"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div> -->

                  <div class="row">
                    <div class="col-md-3">
                      <label class="col-form-label" for="newPassword">Password Baru</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="password" class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" name="new_password" id="newPassword" placeholder="Password baru" value="<?= old('new_password') ?>" />
                          <div class="form-control-icon">
                            <i class="bi bi-lock"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <label class="col-form-label" for="repeatPassword">Konfirmasi Password Baru</label>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group has-icon-left">
                        <div class="position-relative">
                          <input type="password" class="form-control <?= isset($errors['repeat_password']) ? 'is-invalid' : '' ?>" name="repeat_password" id="repeatPassword" placeholder="Konfirmasi password baru" />
                          <div class="invalid-feedback">
                            <?= $errors['repeat_password'] ?? '' ?>
                          </div>
                          <div class="form-control-icon">
                            <i class="bi bi-lock"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row mt-3">
                    <div class="col-7 d-flex justify-content-end">
                      <button type="submit" class="btn btn-primary me-1 mb-1">Simpan</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>

            <div class="tab-pane fade" id="management" role="tabpanel" aria-labelledby="management-tab">
              <button class="btn btn-primary btn-sm my-4">Tambah</button>
              <div class="row g-3">
                <?php if ($structurals): ?>
                  <?php foreach ($structurals as $structural) : ?>
                    <div class="col-lg-3">
                      <a href="#" data-bs-toggle="modal" data-bs-target="#modalManagement">
                        <img src="/assets/images/structurals/<?= $structural['image'] ?>" class="img-fluid rounded" alt="">
                      </a>
                    </div>
                  <?php endforeach ?>
                <?php else: ?>
                  <p class="text-center">Tidak ada gambar</p>
                <?php endif ?>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal -->
<div class="modal fade modal-borderless" id="modalManagement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail</h5>
        <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
          <i data-feather="x"></i>
        </button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <form action="" method="POST" class="d-inline position-absolute">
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
          <img src="" class="img-fluid" id="imageManagement"/>
        </div>
        <form action="" method="POST">
          <div class="form-group">
            <label for="image">Edit Gambar</label>
            <input type="file" name="image" id="image" class="form-control form-control-sm" data-preview="imageManagement">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary ml-1" data-bs-dismiss="modal">
            <i class="bx bx-check d-block d-sm-none"></i>
            <span class="d-none d-sm-block">Simpan</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="//cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/assets/js/pages/quill.js"></script>
<script src="/assets/js/pages/preview.js"></script>
<script src="/assets/js/pages/swal-flash.js"></script>
<script>
  // simpan id tab aktif ke dalam sessionStorage saat diubah
  const tabLinks = document.querySelectorAll('a[data-bs-toggle="tab"]');
  tabLinks.forEach((tabLink) => {
    tabLink.addEventListener('shown.bs.tab', function(event) {
      const activeTabId = event.target.getAttribute('href');
      sessionStorage.setItem('activeTabId', activeTabId);
    });
  });

  // tampilkan tab terakhir saat halaman dimuat
  const activeTabId = sessionStorage.getItem('activeTabId');
  if (activeTabId) {
    const tabs = document.querySelectorAll('.tab-pane');
    tabs.forEach((tab) => {
      if (tab.id === activeTabId.substring(1)) {
        tab.classList.add('show', 'active');
        const activeTabLink = document.querySelector(`a[href="${activeTabId}"]`);
        activeTabLink.classList.add('active');
      } else {
        tab.classList.remove('show', 'active');
        const tabLink = document.querySelector(`a[href="#${tab.id}"]`);
        tabLink.classList.remove('active');
      }
    });
  }

  // Modal
  const myModal = document.getElementById('modalManagement');
  myModal.addEventListener('show.bs.modal', function(e) {
    const imageSrc = e.relatedTarget.children[0].src;
    myModal.querySelector('img').setAttribute('src', imageSrc);
  });

  myModal.addEventListener('hidden.bs.modal', function() {
    myModal.querySelector('img').setAttribute('src', '');
    myModal.querySelector('input[type="file"]').value = '';
  });
</script>
<?= $this->endSection() ?>