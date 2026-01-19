<aside class="main-sidebar">
    <section class="sidebar">
        <div class="user-panel">
            <div class="logo" align="center">
                <img src="<?php echo base_url() ?>media/img/tutwuri.png" width="50" height="auto" class="img-responsive" alt="Logo" style="margin-top: -5px;margin-bottom: 10px;">
            </div>
        </div>
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MENU NAVIGATION</li>
            
            <!-- Tulis Surat - Semua bisa tulis -->
            <li><a href="#modal-surat" data-toggle="modal"><i class="fas fa-plus-square"></i> <span> Tulis Surat</span></a></li>

            <!-- Menu untuk Admin dan Petugas -->
            <li class="<?= ($this->uri->segment(1) == 'Dashboard' || $this->uri->segment(1) == 'admin' || $this->uri->segment(1) == '') ? 'active' : '' ?>"><a href="<?php echo base_url('admin/Dashboard') ?>"><i class="fas fa-home"></i> <span>Beranda</span></a></li>
            <li class="<?= ($this->uri->segment(1) == 'Inbox') ? 'active' : '' ?>"><a href="<?php echo base_url('Inbox') ?>"><i class="fas fa-envelope "></i> <span>Surat Masuk</span></a></li>
            <li class="<?= ($this->uri->segment(1) == 'Send') ? 'active' : '' ?>"><a href="<?php echo base_url('Send') ?>"><i class="fas fa-envelope-open"></i> <span>Surat Keluar</span></a></li>
            <li class="<?= ($this->uri->segment(1) == 'Arsip') ? 'active' : '' ?>"><a href="<?php echo base_url('Arsip') ?>"><i class="fas fa-archive "></i> <span>Log Arsip</span></a></li>
            
            <?php if($this->session->userdata('level') == "Admin"){ ?>
                <!-- Menu khusus Admin -->
                <li class="<?= ($this->uri->segment(1) == 'Master' && $this->uri->segment(2) == 'users') ? 'active' : '' ?>"><a href="<?php echo base_url('Master/users') ?>"><i class="fas fa-users"></i> <span>Data Pengguna</span></a></li>
                <li class="<?= ($this->uri->segment(1) == 'Sekolah') ? 'active' : '' ?>"><a href="<?php echo base_url('Sekolah/update/'.'1') ?>"><i class="fas fa-school"></i> <span>Profil Sekolah</span></a></li>
            <?php } ?>
        </ul>
    </section>
</aside>

<!-- Modal Tulis Surat -->
<form action="<?php echo base_url('Send/add') ?>" method="post" enctype="multipart/form-data" class="form-horizontal">
<div class="modal fade" id="modal-surat" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-envelope"></i> Tulis Surat</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        	<div class="form-group">
        		<label for="tanggal" class="control-label col-md-3">Tanggal Surat :</label>
        		<div class="col-md-9">
        			<input type="text" class="form-control tanggal" name="tanggal" id="tanggal" placeholder="Tanggal" autocomplete="off" required>
        		</div>
        	</div>
        	<div class="form-group">
        		<label for="nomor" class="control-label col-md-3">Nomor Surat :</label>
        		<div class="col-md-9">
        			<input type="text" class="form-control" name="nomor" id="nomor" placeholder="Nomor Surat" autocomplete="off" required>
        		</div>
        	</div>
        	<div class="form-group">
        		<label for="pengirim" class="control-label col-md-3">Pengirim :</label>
        		<div class="col-md-9">
        			<input type="text" class="form-control" name="pengirim" id="pengirim" placeholder="Pengirim" autocomplete="off" value="<?php echo $this->session->userdata('username') ?>" readonly>
        		</div>
        	</div>
			<div class="form-group">
				<label for="tertuju" class="control-label col-md-3">Tujuan :</label>
				<div class="col-md-9">
					<select name="tertuju" id="tertuju" class="form-control" required>
						<option value="">-- Pilih Tujuan --</option>
						<option value="Admin">Admin</option>
						<option value="Petugas">Petugas</option>
						<?php if(isset($tujuan_sekolah)) { ?>
						<?php foreach ($tujuan_sekolah as $key => $row) {?>
							<option value="<?php echo $row->username ?>"><?php echo $row->full_name ?> | <?php echo $row->level ?></option>
						<?php } ?>
						<?php } ?>
					</select>
        		</div>
			</div>
        	<div class="form-group">
        		<label for="perihal" class="control-label col-md-3">Perihal :</label>
        		<div class="col-md-9">
        			<input type="text" class="form-control" name="perihal" id="perihal" placeholder="Perihal" autocomplete="off" required>
        		</div>
        	</div>
        	<div class="form-group">
        		<label for="isi_disposisi" class="control-label col-md-3">Keterangan :</label>
        		<div class="col-md-9">
        			<input type="text" class="form-control" name="isi_disposisi" id="isi_disposisi" placeholder="Keterangan" autocomplete="off" required>
        		</div>
        	</div>
        	<div class="form-group">
        		<label for="berkas" class="control-label col-md-3">Upload Surat :</label>
        		<div class="col-md-9">
        			<input type="file" class="form-control" name="berkas" id="berkas" required>
        		</div>
        	</div>
      </div>
      <div class="modal-footer">
        <input type="hidden" name="is_approved" value="1">
        <input type="hidden" name="alamat" value="">
        <input type="hidden" name="disposisi" value="">
        <button type="submit" name="submit" class="btn btn-flat btn-primary"><i class="fas fa-save"></i> KIRIM</button>
      </div>
    </div>
  </div>
</div>
</form>
