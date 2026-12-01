<?php
// $data berasal dari Pasien_model->info_pasien($id) di controller.
// Bisa berupa array of object (result()) atau satu object (row()), keduanya ditangani di sini.
$row = null;
if (!empty($data)) {
    $row = is_array($data) ? $data[0] : $data;
}
?>
<div class="row">
<div class="col-md-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">
<h3 align="left" style="color:red;">Halaman Edit Pasien<br></h3>
<p align="left" style="color:black;">Edit Data Pasien - BelajarAplikasi.com<br></p>
<hr>
<?php if ($row) { ?>
<form method="post" action="<?php echo base_url() ?>pasien/edit/<?php echo $kd_pasien; ?>">
    <div class="form-group">
        <label for="kd_pasien">Kode Pasien</label>
        <input type="text" class="form-control" id="kd_pasien" name="kd_pasien" value="<?php echo $row->kd_pasien; ?>" readonly>
    </div>
    <div class="form-group">
        <label for="nm_pasien">Nama Pasien</label>
        <input type="text" class="form-control" id="nm_pasien" name="nm_pasien" value="<?php echo $row->nm_pasien; ?>" placeholder="Nama Pasien" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $row->email; ?>" placeholder="Email" required>
    </div>
    <div class="form-group">
        <label for="kota">Kota</label>
        <input type="text" class="form-control" id="kota" name="kota" value="<?php echo $row->kota; ?>" placeholder="Kota" required>
    </div>
    <div class="form-group">
        <label for="propinsi">Propinsi</label>
        <input type="text" class="form-control" id="propinsi" name="propinsi" value="<?php echo $row->propinsi; ?>" placeholder="Propinsi" required>
    </div>

    <input type="submit" name="submit" class="btn btn-gradient-primary mr-2" value="Update">
    <a href="<?php echo base_url() ?>pasien" class="btn btn-light">Batal</a>
</form>
<?php } else { ?>
<p>Data pasien tidak ditemukan.</p>
<a href="<?php echo base_url() ?>pasien" class="btn btn-light">Kembali</a>
<?php } ?>
</div>
</div>
</div>
</div>