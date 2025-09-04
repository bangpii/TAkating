<section class="pcoded-main-container">
	<div class="pcoded-content">
		<div class="page-header">
			<div class="page-block">
				<div class="row align-items-center">
					<div class="col-md-12">
						<div class="page-header-title">
							<h5 class="m-b-10">Data Pegawai Terbaik</h5>
						</div>
						<ul class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
							<li class="breadcrumb-item"><a href="#!">Data Pegawai Terbaik</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h5>Data Pegawai Terbaik</h5>
					</div>
					<div class="card-body table-border-style">
						<div class="table-responsive">
							<table class="table table-hover" id="tabel">
								<thead>
									<tr>
										<th>No</th>
										<th>Nama</th>
										<th>NIP</th>
										<th>Disiplin</th>
										<th>Pelayanan</th>
										<th>Inovatif</th>
										<th>Penampilan</th>
										<th>Kecakapan</th>
										<th>Kerjasama</th>
										<th>Tanggung Jawab</th>
										<th>Total Skor</th>
										<th>Sertifikat</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$Pegawai = $koneksi->query("SELECT * FROM pegawai ORDER BY total_skor DESC LIMIT 3");
									while ($data = $Pegawai->fetch_array()) {
									?>
										<tr>
											<td><?= $no; ?></td>
											<td><?= $data['nama']; ?></td>
											<td><?= $data['nip']; ?></td>
											<td><?= $data['disiplin']; ?></td>
											<td><?= $data['pelayanan']; ?></td>
											<td><?= $data['inovatif']; ?></td>
											<td><?= $data['penampilan']; ?></td>
											<td><?= $data['kecakapan']; ?></td>
											<td><?= $data['kerjasama']; ?></td>
											<td><?= $data['tanggungjawab']; ?></td>
											<td><?= $data['total_skor']; ?></td>
											<td>
												<a target="_blank" href="sertifikat.php?id=<?= $data['idpegawai'] ?>" class="btn btn-sm btn-primary m-1">Download Sertifikat</a>

											</td>
										</tr>
									<?php
										$no++;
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