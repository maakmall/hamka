<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
	<div class="page-heading">
		<h3>
			<a
				href="<?= url_to('MemberController::index') ?>"
				data-bs-toggle="tooltip"
				data-bs-title="Kembali"
				data-status="<?= session()->getFlashdata('status') ?>"
				><i class="bi bi-arrow-left-short"></i
			></a>
			Anggota
		</h3>
	</div>
	<div class="page-content">
		<section class="row">
			<div class="col-md-3">
				<div class="card">
					<div class="card-content">
						<img
							src="/data/photos/<?= $member['photo'] ?>"
							class="card-img-top img-fluid"
							alt="photo"
							onerror="this.onerror=null;this.src='/assets/images/default.png'"
						/>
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
				<div class="card">
					<div class="card-content">
						<div class="card-header pb-3">
							<h5 class="mb-0">Jabatan</h5>
						</div>
						<ul class="list-group list-group-flush">
							<?php foreach($positions as $position): ?>
								<li class="list-group-item d-flex justify-content-between align-items-center">
									<span><?= $position['position'] . " " . $position['department'] ?></span>
									<span><?= $position['period'] ?></span>
								</li>
							<?php endforeach ?>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-9">
				<div class="card">
					<div class="card-header d-flex justify-content-between">
						<h4>Data Anggota</h4>
						<div>
							<form
								action="<?= url_to('MemberController::delete', $member['id']) ?>"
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
							<a
								href="<?= url_to('MemberController::edit', $member['id']) ?>"
								class="btn btn-primary btn-sm"
								data-bs-toggle="tooltip"
								data-bs-title="Edit"
								><i class="bi bi-pencil"></i
							></a>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-borderless">
								<tr>
									<td>NIM</td>
									<td>:</td>
									<td><?= $member['nim'] ?></td>
								</tr>
								<tr>
									<td>Nama</td>
									<td>:</td>
									<td><?= $member['name'] ?></td>
								</tr>
								<tr>
									<td>Kelas</td>
									<td>:</td>
									<td><?= $member['class'] ?></td>
								</tr>
								<tr>
									<td>Jurusan</td>
									<td>:</td>
									<td><?= $member['majors'] ?></td>
								</tr>
								<tr>
									<td>Jenis Kelamin</td>
									<td>:</td>
									<td><?= $member['gender'] ?></td>
								</tr>
								<tr>
									<td>Tempat, Tanggal Lahir</td>
									<td style="vertical-align: middle">:</td>
									<td>
										<?= $member['birthplace'] ?>,
										<?= date('d-m-Y', strtotime($member['birthday'])) ?>
									</td>
								</tr>
								<tr>
									<td>Alamat</td>
									<td>:</td>
									<td><?= $member['address'] ?></td>
								</tr>
								<tr>
									<td>No. Telepon</td>
									<td>:</td>
									<td><?= $member['phone'] ?></td>
								</tr>
								<tr>
									<td>Email</td>
									<td>:</td>
									<td><?= $member['email'] ?></td>
								</tr>
							</table>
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
	<script src="/assets/js/pages/member-show.js"></script>
<?= $this->endSection() ?>
