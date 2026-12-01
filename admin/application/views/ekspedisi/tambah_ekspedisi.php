<div class="row">
<div class="col-md-12 grid-margin stretch-card">
<div class="card">
<div class="card-body">
<h3 align="left" style="color:red;">Halaman Tambah Ekspedisi<br></h3>
<p align="left" style="color:black;">Tambah Data Ekspedisi - BelajarAplikasi.com<br></p>
<hr>
<form method="post" action="<?php echo base_url() ?>ekspedisi/tambah_ekspedisi">
    <div class="form-group">
        <label for="kd_ekspedisi">Kode Ekspedisi</label>
        <input type="text" class="form-control" id="kd_ekspedisi" name="kd_ekspedisi" placeholder="Kode Ekspedisi" required>
    </div>
    <div class="form-group">
        <label for="nama_ekspedisi">Nama Ekspedisi</label>
        <input type="text" class="form-control" id="nama_ekspedisi" name="nama_ekspedisi" placeholder="Nama Ekspedisi" required>
    </div>
    <div class="form-group">
        <label for="tujuan">Tujuan</label>
        <input type="text" class="form-control" id="tujuan" name="tujuan" placeholder="Tujuan" required>
    </div>
    <div class="form-group">
        <label for="ongkir">Ongkir</label>
        <input type="number" class="form-control" id="ongkir" name="ongkir" placeholder="Ongkir" required>
    </div>

    <input type="submit" name="submit" class="btn btn-gradient-primary mr-2" value="Simpan">
    <a href="<?php echo base_url() ?>ekspedisi" class="btn btn-light">Batal</a>
</form>
</div>
</div>
</div>
</div>