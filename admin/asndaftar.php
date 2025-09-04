<section class="pcoded-main-container">
	<div class="pcoded-content">
		<div class="page-header">
			<div class="page-block">
				<div class="row align-items-center">
					<div class="col-md-12">
						<div class="page-header-title">
							<h5 class="m-b-10">Data Pegawai ASN</h5>
						</div>
						<ul class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
							<li class="breadcrumb-item"><a href="#!">Data Pegawai ASN</a></li>
						</ul>
						<br><br>
						<a class="btn btn-primary" href="index.php?halaman=asntambah">Tambah Data Pegawai ASN</a>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h5>Data Pegawai ASN</h5>
					</div>
					<div class="card-body table-border-style">
						<div class="table-responsive">
							<table class="table table-hover" id="tabel">
								<thead>
									<tr>
										<th>No</th>
										<th>Nama</th>
										<th>NIP</th>
										<th>Jabatan</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$Pegawai = $koneksi->query("SELECT * FROM pegawai WHERE tipepegawai = 'ASN'");
									while ($data = $Pegawai->fetch_array()) {
									?>
										<tr>
											<td><?= $no; ?></td>
											<td><?= $data['nama']; ?></td>
											<td><?= $data['nip']; ?></td>
											<td><?= $data['jabatan']; ?></td>
											<td>
												<a class="btn btn-warning" href="index.php?halaman=asnedit&id=<?= $data['idpegawai']; ?>">Edit</a>
												<a class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" href="index.php?halaman=asnhapus&id=<?= $data['idpegawai']; ?>">Hapus</a>
											</td>
										</tr>
									<?php
										$no++; // Tambah nomor urut
									} ?>
								</tbody>
							</table>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>