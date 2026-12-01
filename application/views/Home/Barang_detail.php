<?php
// Jika barang tidak ditemukan
if (empty($data)) {
    echo '<div class="container-fluid py-5"><p class="text-center">Barang tidak ditemukan.</p></div>';
    return;
}
?>
<div class="container-fluid py-5">
    <div class="row px-xl-5">

        <!-- Kolom gambar barang -->
        <div class="col-lg-5 pb-5">
            <div id="product-carousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner border">
                    <div class="carousel-item active">
                        <img class="w-100 h-100" src="<?php echo base_url() . "gambar/" . $data->gambar; ?>" alt="<?php echo $data->nama_barang; ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom informasi barang -->
        <div class="col-lg-7 pb-5">
            <h3 class="font-weight-semi-bold"><?php echo $data->nama_barang; ?></h3>

            <div class="d-flex mb-3">
                <div class="text-primary mr-2">
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star-half-alt"></small>
                    <small class="far fa-star"></small>
                </div>
                <small class="pt-1"></small>
            </div>

            <h3 class="font-weight-semi-bold mb-4"><?php echo "Rp. " . number_format($data->harga, 0, ",", "."); ?></h3>
            <p class="mb-4"><?php echo $data->keterangan; ?></p>

            <div class="d-flex mb-3">
                <p class="text-dark font-weight-medium mb-0 mr-3">Satuan : <?php echo $data->satuan; ?></p>
            </div>

            <div class="d-flex align-items-center mb-4 pt-2">
                <h6 class="qty2"> Jumlah : <br></h6>
                <div class="row-centered">
                    <center>&nbsp;&nbsp;<input type="number" name="quantity" data-min="1" data-max="100" value="1" style="text-align: center;" class="qty2"></center>
                </div>
            </div>

            <br>
            <div class="d-flex align-items-center mb-4 pt-2">
                <button class="btn btn-primary px-3"><i class="fa fa-shopping-cart mr-1"></i> Masukkan Ke Keranjang</button>
            </div>
        </div>

    </div>
</div>