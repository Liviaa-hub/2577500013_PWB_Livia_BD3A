<div class="row">
<div class="col-md-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">
<h3 align="left" style="color:red;">Halaman Tambah Pasien<br></h3>
<p align="left" style="color:black;">Tambah Data Pasien - BelajarAplikasi.com<br></p>
<hr>
<form method="post" action="<?php echo base_url() ?>pasien/tambah_pasien">
    <div class="form-group">
        <label for="kd_pasien">Kode Pasien</label>
        <input type="text" class="form-control" id="kd_pasien" name="kd_pasien" placeholder="Kode Pasien" required>
    </div>
    <div class="form-group">
        <label for="nm_pasien">Nama Pasien</label>
        <input type="text" class="form-control" id="nm_pasien" name="nm_pasien" placeholder="Nama Pasien" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
    </div>
    <div class="form-group">
        <label for="kota">Kota</label>
        <input type="text" class="form-control" id="kota" name="kota" placeholder="Kota" required>
    </div>
    <div class="form-group">
        <label for="propinsi">Propinsi</label>
        <input type="text" class="form-control" id="propinsi" name="propinsi" placeholder="Propinsi" required>
    </div>

    <input type="submit" name="submit" class="btn btn-gradient-primary mr-2" value="Simpan">
    <a href="<?php echo base_url() ?>pasien" class="btn btn-light">Batal</a>
</form>
</div>
</div>
</div>
</div>