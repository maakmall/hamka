<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('style') ?>
	<link rel="stylesheet" href="/assets/extensions/simple-datatables/style.css" />
  <link rel="stylesheet" href="/assets/css/pages/simple-datatables.css" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<div class="page-heading">
		<h3>Anggota</h3>
	</div>
	<div class="page-content">
		<section class="section">
			<div class="card">
				<div class="card-header d-flex justify-content-between">
					<h4 class="card-title">Daftar Anggota</h4>
					<a
						href="<?= url_to('MemberController::new') ?>"
						class="btn btn-primary btn-sm"
						data-bs-toggle="tooltip"
						data-bs-title="Tambah"
						data-status="<?= session()->getFlashdata("status") ?>"
					>
						<i class="bi bi-person-plus-fill"></i>
					</a>
				</div>
				<div class="card-body">
					<?php if ($members): ?>
						<table class="table table-lg" id="table1">
							<thead>
								<tr>
									<th>No &nbsp;&nbsp;&nbsp;</th>
									<th>NIM</th>
									<th>Nama</th>
									<th>Status</th>
									<th data-sortable="false">Detail</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($members as $i => $member): ?>
									<tr>
										<td><?= ++$i ?></td>
										<td><?= $member['nim'] ?></td>
										<td><?= $member['name'] ?></td>
										<td>
											<span
												class="badge <?= $member['status'] == 'Aktif' ? 'bg-success' : 'bg-primary' ?>"
											>
												<?= $member['status'] ?>
											</span>
										</td>
										<td class="text-center">
											<a
												href="<?= url_to('MemberController::show', $member['id']) ?>"
												data-bs-toggle="tooltip"
												data-bs-title="Detail"
												><i class="bi bi-eye"></i
											></a>
										</td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					<?php else: ?>
						<p class="text-center">Tidak ada anggota</p>
					<?php endif ?>
				</div>
			</div>
		</section>
	</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="/assets/js/pages/swal-flash.js"></script>
	<script src="/assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
	<script src="/assets/js/pages/simple-datatables.js"></script>
<?= $this->endSection() ?>
