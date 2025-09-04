<?php
include('../koneksi.php');
include 'function.php';

$idpegawai = $koneksi->query("SELECT * FROM pegawai WHERE idpegawai = '$_GET[id]'");
$data = $idpegawai->fetch_assoc();
?>

<html>

<head>
    <title>Tanda Terima</title>
    <link rel="icon" href="foto/logo.png">
    <style>
        table {
            border-style: double;
            border-width: 3px;
            border-color: white;
        }

        table tr .text2 {
            text-align: right;
            font-size: 20px;
        }

        table tr .text {
            text-align: center;
            font-size: 20px;
        }

        table tr td {
            font-size: 20px;
            padding: 7px;
        }

        @media print {
            @page {
                size: 4.5in 2.5in;
                size: landscape;
                margin: 10px;
            }
        }
    </style>
</head>

<body style='font-family:tahoma;'>
    <div style="padding-left:50px;padding-top:25px">
        <center>
        <h2 class="judul" style="color:#0463fa">SERTIFIKAT</h2>
        </center>
        <table class="table table-hover table-striped table-bordered" width="100%">
            <tbody>
                <tr style="background-color: #f2f2f2;">
                    <td>Nama </td>
                    <td><?= $data['nama']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td>NIP</td>
                    <td><?= $data['nip']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Disiplin</td>
                    <td><?= $data['disiplin']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td>Pelayanan</td>
                    <td><?= $data['pelayanan']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td>Inovatif</td>
                    <td><?= $data['inovatif']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Penampilan</td>
                    <td><?= $data['penampilan']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Kecakapan</td>
                    <td><?= $data['kecakapan']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Kerjasama</td>
                    <td><?= $data['kerjasama']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Tanggung Jawab</td>
                    <td><?= $data['tanggungjawab']; ?></td>

                </tr>
                <tr style="background-color: #f2f2f2;">
                    <td width="35%">Total Skor</td>
                    <td><strong><?= $data['total_skor']; ?></strong></td>

                </tr>
            </tbody>
        </table>
        <br><br>
    </div>
</body>

</html>
<script>
    window.print();
</script>