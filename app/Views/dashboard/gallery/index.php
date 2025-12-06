<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
  <style>
    .zoom {
      object-fit: cover;
      max-height: 220px;
      width: 100%;
      transition: .7s;
    }

    .zoom:hover {
      transform: scale(1.2);
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="page-heading">
		<h3>Galeri</h3>
	</div>
	<div class="page-content">
		<section class="section">
			<div class="card">
				<div class="card-header d-flex justify-content-between mb-4">
					<h4 class="card-title">Foto Galeri</h4>
					<a
						href="<?= url_to('GalleryController::new') ?>"
						class="btn btn-primary btn-sm"
						data-bs-toggle="tooltip"
						data-bs-title="Tambah"
						data-status="<?= session()->getFlashdata('status') ?>"
					>
            <i class="bi bi-file-earmark-plus"></i>
					</a>
				</div>
        <div class="card-body">
          <?php if ($galleries): ?>
            <?php foreach($galleries as $gallery): ?>
              <div class="card mb-3 shadow overflow-hidden">
                <div class="row g-0">
                  <div class="col-md-4 overflow-hidden">
                    <img
                      src="/assets/images/galleries/<?= $gallery['image'] ?>"
                      class="img-fluid h-100 rounded-start zoom"
                      alt="..."
                    />
                  </div>
                  <div class="col-md-8">
                    <div class="card-body">
                      <h5 class="card-title"><?= $gallery['department'] ?></h5>
                      <p class="card-text"><?= $gallery['description'] ?></p>
                      <p class="card-text">
                        <small class="text-body-secondary">
                          <?= date('d-m-Y', strtotime($gallery['created_at'])) ?>
                        </small>
                      </p>
                      <a
                        href="<?= url_to('GalleryController::edit', $gallery['id']) ?>"
                        class="btn btn-primary btn-sm"
                        data-bs-toggle="tooltip"
                        data-bs-title="Edit"
                      >
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form
                        action="<?= url_to('GalleryController::delete', $gallery['id']) ?>"
                        method="POST"
                        class="d-inline delete"
                      >
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE" />
                        <button
                          class="btn btn-danger btn-sm"
                          data-bs-toggle="tooltip"
                          data-bs-title="Hapus"
                        >
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach ?>
          <?php else: ?>
            <p class="card-text text-center">Tidak ada foto</p>
          <?php endif ?>
        </div>
			</div>
		</section>
	</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="/assets/js/pages/swal-flash.js"></script>
  <script>
    const deleteButtons = document.querySelectorAll(".delete");
    deleteButtons.forEach((button) => {
      button.addEventListener("submit", function (e) {
        e.preventDefault();
        Swal.fire({
          title: "Apakah anda yakin?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#435ebe",
          cancelButtonColor: "#7c8db5",
          confirmButtonText: "Ya, Hapus",
          cancelButtonText: "Batal",
        }).then((result) => {
          if (result.isConfirmed) {
            e.target.submit();
          }
        });
      });
    });
  </script>
<?= $this->endSection() ?>