<?php
if($this->session->userdata('level') == "Admin"){
?>
<div class="content-wrapper">
	<!-- Welcome Section -->
	<section class="content-header">
		<h1>
			Dashboard
			<small>Selamat Datang, <?php echo $this->session->userdata('full_name') ?></small>
		</h1>
	</section>

	<section class="content container-fluid">
		<!-- Info Boxes Row 1 -->
	<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo $inbox ?></h3>
					<p>Total Surat Masuk</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope"></i>
				</div>
				<a href="<?php echo base_url('Inbox') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-green">
				<div class="inner">
					<h3><?php echo $send ?></h3>
					<p>Total Surat Keluar</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope-open"></i>
				</div>
				<a href="<?php echo base_url('Send') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Info Boxes Row 2 -->
	<div class="row">
		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="small-box bg-yellow">
				<div class="inner">
					<h3><?php echo $ijazah ?></h3>
					<p>Total Ijazah & SKHUN</p>
				</div>
				<div class="icon">
					<i class="fas fa-certificate"></i>
				</div>
				<a href="<?php echo base_url('Ijazah') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="small-box bg-red">
				<div class="inner">
					<h3><?php echo $nilai ?></h3>
					<p>Total Nilai Siswa</p>
				</div>
				<div class="icon">
					<i class="fas fa-clipboard-list"></i>
				</div>
				<a href="<?php echo base_url('Nilai') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-4 col-sm-6 col-xs-12">
			<div class="small-box bg-maroon">
				<div class="inner">
					<h3><?php echo $soal ?></h3>
					<p>Total Bank Soal</p>
				</div>
				<div class="icon">
					<i class="fas fa-file-alt"></i>
				</div>
				<a href="<?php echo base_url('Soal') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Quick Actions -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-bolt"></i> Akses Cepat</h3>
					</div>
					<div class="box-body">
						<div class="row">
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Inbox') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope"></i> Surat Masuk
								</a>
							</div>
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Send') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope-open"></i> Surat Keluar
								</a>
							</div>
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Arsip') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-archive"></i> Arsip
								</a>
							</div>
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Ijazah') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-certificate"></i> Ijazah
								</a>
							</div>
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Nilai') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-clipboard-list"></i> Nilai
								</a>
							</div>
							<div class="col-md-2 col-sm-6">
								<a href="<?php echo base_url('Soal') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-file-alt"></i> Bank Soal
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Info Panel -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-info-circle"></i> Informasi Sistem</h3>
					</div>
					<div class="box-body">
						<p><i class="fas fa-check-circle text-green"></i> Sistem E-Arsip Surat berfungsi dengan baik</p>
						<p><i class="fas fa-calendar"></i> Tanggal: <strong><?php echo date('d F Y') ?></strong></p>
						<p><i class="fas fa-user"></i> Login sebagai: <strong><?php echo $this->session->userdata('level') ?></strong></p>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
<?php } ?>
<?php
if($this->session->userdata('level') == "Murid"){
?>
<div class="content-wrapper">
	<!-- Welcome Section -->
	<section class="content-header">
		<h1>
			Dashboard
			<small>Selamat Datang, <?php echo $this->session->userdata('full_name') ?></small>
		</h1>
	</section>

	<section class="content container-fluid">
		<!-- Info Boxes -->
	<div class="row">
		<div class="col-md-8 col-md-offset-2 col-sm-12">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo $inbox ?></h3>
					<p>Total Surat Masuk</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope"></i>
				</div>
				<a href="<?php echo base_url('Inbox') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Quick Actions -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-bolt"></i> Akses Cepat</h3>
					</div>
					<div class="box-body">
						<div class="row">
							<div class="col-md-4 col-md-offset-2 col-sm-6">
								<a href="<?php echo base_url('Inbox') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope"></i> Surat Masuk
								</a>
							</div>
							<div class="col-md-4 col-sm-6">
								<a href="<?php echo base_url('Send') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope-open"></i> Surat Keluar
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Info Panel -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-info-circle"></i> Informasi</h3>
					</div>
					<div class="box-body">
						<p><i class="fas fa-calendar"></i> Tanggal: <strong><?php echo date('d F Y') ?></strong></p>
						<p><i class="fas fa-user"></i> Login sebagai: <strong><?php echo $this->session->userdata('level') ?></strong></p>
						<p><i class="fas fa-envelope"></i> Anda memiliki <strong><?php echo $inbox ?></strong> surat masuk</p>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<?php } ?>
<?php
if($this->session->userdata('level') == "Alumni" or $this->session->userdata('level') == "Wali Murid" or $this->session->userdata('level') == "Komite"){
?>
<div class="content-wrapper">
	<!-- Welcome Section -->
	<section class="content-header">
		<h1>
			Dashboard
			<small>Selamat Datang, <?php echo $this->session->userdata('full_name') ?></small>
		</h1>
	</section>

	<section class="content container-fluid">
		<!-- Info Boxes -->
	<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo $inbox ?></h3>
					<p>Total Surat Masuk</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope"></i>
				</div>
				<a href="<?php echo base_url('Inbox') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-green">
				<div class="inner">
					<h3><?php echo $send ?></h3>
					<p>Total Surat Keluar</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope-open"></i>
				</div>
				<a href="<?php echo base_url('Send') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Quick Actions -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-bolt"></i> Akses Cepat</h3>
					</div>
					<div class="box-body">
						<div class="row">
							<div class="col-md-4 col-md-offset-2 col-sm-6">
								<a href="<?php echo base_url('Inbox') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope"></i> Surat Masuk
								</a>
							</div>
							<div class="col-md-4 col-sm-6">
								<a href="<?php echo base_url('Send') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope-open"></i> Surat Keluar
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Info Panel -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-info-circle"></i> Informasi</h3>
					</div>
					<div class="box-body">
						<p><i class="fas fa-calendar"></i> Tanggal: <strong><?php echo date('d F Y') ?></strong></p>
						<p><i class="fas fa-user"></i> Login sebagai: <strong><?php echo $this->session->userdata('level') ?></strong></p>
						<p><i class="fas fa-envelope"></i> Surat Masuk: <strong><?php echo $inbox ?></strong> | Surat Keluar: <strong><?php echo $send ?></strong></p>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<?php } ?>
<?php
if($this->session->userdata('level') == "Guru"){
?>
<div class="content-wrapper">
	<!-- Welcome Section -->
	<section class="content-header">
		<h1>
			Dashboard
			<small>Selamat Datang, <?php echo $this->session->userdata('full_name') ?></small>
		</h1>
	</section>

	<section class="content container-fluid">
		<!-- Info Boxes Row 1 -->
	<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo $inbox ?></h3>
					<p>Total Surat Masuk</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope"></i>
				</div>
				<a href="<?php echo base_url('Inbox') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-green">
				<div class="inner">
					<h3><?php echo $send ?></h3>
					<p>Total Surat Keluar</p>
				</div>
				<div class="icon">
					<i class="fas fa-envelope-open"></i>
				</div>
				<a href="<?php echo base_url('Send') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Info Boxes Row 2 -->
	<div class="row">
		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-red">
				<div class="inner">
					<h3><?php echo $nilai ?></h3>
					<p>Total Nilai Siswa</p>
				</div>
				<div class="icon">
					<i class="fas fa-graduation-cap"></i>
				</div>
				<a href="<?php echo base_url('Nilai') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>

		<div class="col-md-6 col-sm-6 col-xs-12">
			<div class="small-box bg-maroon">
				<div class="inner">
					<h3><?php echo $soal ?></h3>
					<p>Total Bank Soal</p>
				</div>
				<div class="icon">
					<i class="fas fa-file-alt"></i>
				</div>
				<a href="<?php echo base_url('Soal') ?>" class="small-box-footer">
					More info <i class="fa fa-arrow-circle-right"></i>
				</a>
			</div>
		</div>
	</div>

		<!-- Quick Actions -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-bolt"></i> Akses Cepat</h3>
					</div>
					<div class="box-body">
						<div class="row">
							<div class="col-md-3 col-sm-6">
								<a href="<?php echo base_url('Inbox') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope"></i> Surat Masuk
								</a>
							</div>
							<div class="col-md-3 col-sm-6">
								<a href="<?php echo base_url('Send') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-envelope-open"></i> Surat Keluar
								</a>
							</div>
							<div class="col-md-3 col-sm-6">
								<a href="<?php echo base_url('guru/Nilai') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-graduation-cap"></i> Nilai Siswa
								</a>
							</div>
							<div class="col-md-3 col-sm-6">
								<a href="<?php echo base_url('guru/Soal') ?>" class="btn btn-app" style="width: 100%;">
									<i class="fas fa-file-alt"></i> Bank Soal
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Info Panel -->
		<div class="row">
			<div class="col-md-12">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fas fa-info-circle"></i> Informasi</h3>
					</div>
					<div class="box-body">
						<p><i class="fas fa-calendar"></i> Tanggal: <strong><?php echo date('d F Y') ?></strong></p>
						<p><i class="fas fa-user"></i> Login sebagai: <strong><?php echo $this->session->userdata('level') ?></strong></p>
						<p><i class="fas fa-envelope"></i> Surat Masuk: <strong><?php echo $inbox ?></strong> | Surat Keluar: <strong><?php echo $send ?></strong></p>
						<p><i class="fas fa-graduation-cap"></i> Total Nilai: <strong><?php echo $nilai ?></strong> | Total Soal: <strong><?php echo $soal ?></strong></p>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<?php } ?>
