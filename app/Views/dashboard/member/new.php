<?= $this->extend('dashboard/layouts/main') ?>

<?= $this->section('content') ?>
	<div class="page-heading">
		<h3>
			<a
				href="<?= url_to('MemberController::index') ?>"
				data-bs-toggle="tooltip"
				data-bs-title="Kembali"
				><i class="bi bi-arrow-left-short"></i
			></a>
			Anggota
		</h3>
	</div>
	<div class="page-content">
		<section class="section">
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Tambah Anggota</h4>
				</div>
				<div class="card-content">
					<div class="card-body">
						<form
							class="form"
							method="POST"
							action="<?= url_to('MemberController::create') ?>"
							enctype="multipart/form-data"
						>
							<?= csrf_field() ?>
							<div class="row">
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
											<div class="invalid-feedback">
												<?= $errors['name'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-person"></i>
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
											<div class="invalid-feedback">
												<?= $errors['nim'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-123"></i>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 col-12">
									<div class="form-group has-icon-left">
										<label for="class">Kelas</label>
										<small class="text-muted ms-1"><i>Contoh : TI20R1/KA20</i></small>
										<div class="position-relative">
											<input
												type="text"
												class="form-control <?= isset($errors['class']) ? 'is-invalid' : '' ?>"
												placeholder="Kelas"
												id="class"
												name="class"
												value="<?= old('class') ?>"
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
													<option disabled selected value="">-- Pilih Jurusan --</option>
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
											<div class="invalid-feedback">
												<?= $errors['birthplace'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-house"></i>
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
											<div class="invalid-feedback">
												<?= $errors['birthday'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-calendar-check"></i>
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
										<div class="invalid-feedback mt-2">
											<?= $errors['gender'] ?? '' ?>
										</div>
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
											<div class="invalid-feedback">
												<?= $errors['address'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-geo-alt"></i>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 col-12">
									<div class="form-group has-icon-left">
										<label for="phone">No. Handphone</label>
										<small class="text-muted ms-1"><i>Contoh : 081234567891</i></small>
										<div class="position-relative">
											<input
												type="tel"
												id="phone"
												class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
												name="phone"
												placeholder="No. Handphone"
												value="<?= old('phone') ?>"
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
											<div class="invalid-feedback">
												<?= $errors['email'] ?? '' ?>
											</div>
											<div class="form-control-icon">
												<i class="bi bi-envelope"></i>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 col-12">
									<div class="form-group">
										<label for="photo">Foto</label>
										<small class="text-muted ms-1"><i>Ukuran maksimal file : 1MB</i></small>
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
								<div class="col-12 d-flex justify-content-end mt-4">
									<button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
									<button type="submit" class="btn btn-primary mb-1">Tambah</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</section>
	</div>
<?= $this->endSection() ?>
