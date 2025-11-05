<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Pendaftaran Biodata</title>
	<?php $this->load->view('_partials/head.php'); ?>
	<?php $this->load->view('_partials/side_nav.php'); ?>
</head>

<body>


	<div class="kotak">
		<form class="daftar" method="post" action="<?php echo base_url('Auth/proses_daftar') ?>">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<h1>Sign Up</h1>
			<p>Silahkan daftarkan diri anda !</p>
			<label for="username">Username :</label>
			<input type="text" name="username" placeholder="Masukan Username anda">

			<label for="password">Password :</label>
			<input type="password" name="password" placeholder="Masukkan Password anda">

			<label for="nama">Nama :</label>
			<input type="text" name="nama" placeholder="Masukkan Nama anda">

			<label for="tmplahir">Tempat Lahir :</label>
			<input type="text" name="tmplahir" placeholder="Masukkan Tempat Lahir anda ">

			<label for="tgllahir">Tanggal Lahir :</label>
			<input type="date" name="tgllahir">

			<div class="button-container">
				<button type="submit" class="btn-daftar">Daftar</button>
				<a href="<?php echo base_url('Auth/login') ?>">
					<button type="button" class="btn-login">Login</button>
				</a>
			</div>
		</form>
	</div>
	<?php $this->load->view('_partials/footer.php'); ?>
</body>

</html>