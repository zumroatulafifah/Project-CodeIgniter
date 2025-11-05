<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Welcome !</title>
</head>

<body>
	<?php $this->load->view('_partials/side_nav'); ?>
	<a href="<?php echo base_url('Biodata') ?>">Biodata</a>
	<a href="<?php echo base_url('Auth/Login') ?>">Login</a>
	<a href="<?php echo base_url('Auth/Daftar') ?>">Daftar</a>
</body>

</html>