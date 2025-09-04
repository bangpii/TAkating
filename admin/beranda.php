<?php
// Menghitung jumlah semua pegawai
$pegawai = $koneksi->query("SELECT * FROM pegawai");
$jumlahpegawai = $pegawai->num_rows;

// Menghitung jumlah pegawai ASN
$pegawai_asn = $koneksi->query("SELECT * FROM pegawai WHERE tipepegawai = 'ASN'");
$jumlah_asn = $pegawai_asn->num_rows;

// Menghitung jumlah pegawai Non-ASN
$pegawai_nonasn = $koneksi->query("SELECT * FROM pegawai WHERE tipepegawai = 'NONASN'");
$jumlah_nonasn = $pegawai_nonasn->num_rows;
?>

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Beranda</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Beranda</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gambar Welcome -->
        <div class="row">
            <div class="col-md-12">
                <div class="card flat-card widget-primary-card">
                    <img src="../foto/welcome.jpg" width="100%">
                </div>
            </div>
        </div>

        <!-- Menampilkan jumlah pegawai -->
        <div class="row">
            <!-- Total Pegawai -->
            <div class="col-md-4">
                <div class="card flat-card widget-primary-card">
                    <div class="row-table">
                        <div class="col-sm-3 card-body">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="col-sm-9">
                            <h4><?php echo $jumlahpegawai; ?></h4>
                            <h6>Total Pegawai</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pegawai ASN -->
            <div class="col-md-4">
                <div class="card flat-card widget-primary-card">
                    <div class="row-table">
                        <div class="col-sm-3 card-body">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="col-sm-9">
                            <h4><?php echo $jumlah_asn; ?></h4>
                            <h6>Pegawai ASN</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pegawai Non-ASN -->
            <div class="col-md-4">
                <div class="card flat-card widget-primary-card">
                    <div class="row-table">
                        <div class="col-sm-3 card-body">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="col-sm-9">
                            <h4><?php echo $jumlah_nonasn; ?></h4>
                            <h6>Pegawai Non-ASN</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
