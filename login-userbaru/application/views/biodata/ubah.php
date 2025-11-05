<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Lihat Biodata</title>
	<?php $this->load->view('_partials/head.php'); ?>

</head>

<body>
	<div class="main-container">
		<div class="sidebar">
			<?php $this->load->view('_partials/side_nav'); ?>
		</div>

		<div class="content">
			<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<!-- <h1 class="h3 m-0 text-gray-800"><?= $title ?></h1> -->
					</div>
					<div class="float-right">
						<a href="<?= base_url('biodata') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-md-12">
						<div class="card shadow">
							<div class="card-header"><strong>Isi Form Dibawah Ini!</strong></div>
							<div class="card-body">
								<form action="<?= base_url('biodata/proses_ubah/' . $biodata->username) ?>" id="form-tambah" method="POST">
									<div class="form-row">
										<div class="form-group-ubah">
											<label for="satuan"><strong>Username</strong></label>
											<input type="text" name="username" placeholder="Masukkan Username baru" value='<?= $biodata->username ?>' autocomplete="off" value="" class="form-control" required>
											<label for="satuan"><strong>Nama</strong></label>
											<input type="text" name="nama" placeholder="Masukkan Nama baru" value='<?= $biodata->nama ?>' autocomplete="off" class="form-control" required>
											<label for="satuan"><strong>Tempat Lahir</strong></label>
											<input type="text" name="tmplahir" placeholder="Masukkan tempat lahir baru" value='<?= $biodata->tmplahir ?>' autocomplete="off" class="form-control" required>
											<label for="satuan"><strong>Tanggal Lahir</strong></label>
											<input type="date" name="tgllahir" placeholder="Masukkan tanggal lahir baru" value='<?= $biodata->tgllahir ?>' autocomplete="off" class="form-control" required>
										</div>
									</div>
									<hr>
									<div class="form-group">
										<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
										<button type="reset" class="btn btn-warning"><i class="fa fa-sync"></i>&nbsp;&nbsp;Reset</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			</table>
			<?php $this->load->view('_partials/footer.php') ?>
		</div>
	</div>

	<!-- <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script> -->

</body>

</html>