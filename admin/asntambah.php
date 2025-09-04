<section class="pcoded-main-container">
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Tambah Pegawai ASN</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Tambah Pegawai ASN</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tambah Pegawai ASN</h5>
                    </div>
                    <div class="card-body table-border-style">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-12 col-lg-12">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>Nama Pegawai</label>
                                                <input type="text" class="form-control" name="nama" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>NIP</label>
                                                <input type="number" class="form-control" name="nip" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label>Nama Jabatan</label>
                                                <input type="text" class="form-control" name="jabatan" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Disiplin</label>
                                                <input type="number" class="form-control" name="disiplin" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Pelayanan</label>
                                                <input type="number" class="form-control" name="pelayanan" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Inovatif</label>
                                                <input type="number" class="form-control" name="inovatif" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Penampilan</label>
                                                <input type="number" class="form-control" name="penampilan" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Kecakapan</label>
                                                <input type="number" class="form-control" name="kecakapan" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Kerjasama</label>
                                                <input type="number" class="form-control" name="kerjasama" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-6">
                                            <div class="form-group">
                                                <label>Tanggung Jawab</label>
                                                <input type="number" class="form-control" name="tanggungjawab" value="" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary float-right" name="simpan">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
if (isset($_POST['simpan'])) {
    // Ambil nilai inputan dari form
    $nama = $_POST['nama'];
    $nip = $_POST['nip'];
    $jabatan = $_POST['jabatan'];

    // Ambil nilai skor dari form
    $disiplin = $_POST['disiplin'];
    $pelayanan = $_POST['pelayanan'];
    $inovatif = $_POST['inovatif'];
    $penampilan = $_POST['penampilan'];
    $kecakapan = $_POST['kecakapan'];
    $kerjasama = $_POST['kerjasama'];
    $tanggungjawab = $_POST['tanggungjawab'];

    // Hitung total skor dengan bobot
    $totalSkor = ($disiplin * 0.2) + ($pelayanan * 0.15) + ($inovatif * 0.1) +
                 ($penampilan * 0.1) + ($kecakapan * 0.2) + ($kerjasama * 0.15) +
                 ($tanggungjawab * 0.1);

    // Simpan data ke dalam database
    $query = "INSERT INTO pegawai 
        (nama, nip, jabatan, disiplin, pelayanan, inovatif, penampilan, kecakapan, kerjasama, tanggungjawab, total_skor, tipepegawai) 
        VALUES ('$nama', '$nip', '$jabatan', '$disiplin', '$pelayanan', '$inovatif', '$penampilan', 
        '$kecakapan', '$kerjasama', '$tanggungjawab', '$totalSkor', 'ASN')";

    $koneksi->query($query);

    echo "<script>alert('Data Berhasil Disimpan');</script>";
    echo "<script> location ='index.php?halaman=asndaftar';</script>";
}
?>

