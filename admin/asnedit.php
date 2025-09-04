<?php
include '../koneksi.php'; 

$id = $_GET['id'];

$query = "SELECT * FROM pegawai WHERE idpegawai = '$id'";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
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

    // Update data ke dalam database
    $query = "UPDATE pegawai SET 
        nama='$nama', nip='$nip', jabatan='$jabatan', disiplin='$disiplin', pelayanan='$pelayanan', 
        inovatif='$inovatif', penampilan='$penampilan', kecakapan='$kecakapan', 
        kerjasama='$kerjasama', tanggungjawab='$tanggungjawab', total_skor='$totalSkor' 
        WHERE idpegawai='$id'";

    $koneksi->query($query);
    echo "<script>alert('Data Berhasil Diperbarui');</script>";
    echo "<script> location ='index.php?halaman=asndaftar';</script>";
}
?>

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Edit Pegawai ASN</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">Edit Pegawai ASN</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Pegawai ASN</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Nama Pegawai</label>
                                        <input type="text" class="form-control" name="nama" value="<?= $data['nama']; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>NIP</label>
                                        <input type="number" class="form-control" name="nip" value="<?= $data['nip']; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Nama Jabatan</label>
                                        <input type="text" class="form-control" name="jabatan" value="<?= $data['jabatan']; ?>" required>
                                    </div>
                                </div>
                               
                                <!-- Input Skor Penilaian -->
                                <div class="col-md-12">
                                    <h5>Penilaian Pegawai</h5>
                                    <div class="form-group">
                                        <label>Disiplin</label>
                                        <input type="number" class="form-control" name="disiplin" value="<?= $data['disiplin']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="number" class="form-control" name="pelayanan" value="<?= $data['pelayanan']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Inovatif</label>
                                        <input type="number" class="form-control" name="inovatif" value="<?= $data['inovatif']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Penampilan</label>
                                        <input type="number" class="form-control" name="penampilan" value="<?= $data['penampilan']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Kecakapan</label>
                                        <input type="number" class="form-control" name="kecakapan" value="<?= $data['kecakapan']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Kerjasama</label>
                                        <input type="number" class="form-control" name="kerjasama" value="<?= $data['kerjasama']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tanggung Jawab</label>
                                        <input type="number" class="form-control" name="tanggungjawab" value="<?= $data['tanggungjawab']; ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary float-right" name="update">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>